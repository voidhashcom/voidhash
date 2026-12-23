//! What [`EventCaptureApi::capture_error`](crate::EventCaptureApi::capture_error)
//! sends of an error, and how often.

use std::collections::HashMap;
use std::panic::Location;
use std::sync::{Mutex, PoisonError};
use std::time::{Duration, Instant};

use serde_json::{json, Map, Value};

const MAX_CAUSES: usize = 3;
/// The distinct id of an error nobody is named for. It makes no person.
const UNKNOWN_PERSON: &str = "vh_anon_unknown";

/// How bad an error is.
#[derive(Clone, Copy, Debug, Default, PartialEq, Eq)]
pub enum ErrorLevel {
    /// It did not stop what the program was doing.
    Warning,
    #[default]
    Error,
    /// It ended the program.
    Fatal,
}

/// Says about an error what the error itself does not.
///
/// ```
/// let options = voidhash::CaptureErrorOptions::new()
///     .distinct_id("user-123")
///     .app_version("2.4.0")
///     .property("step", "pay");
/// ```
#[derive(Clone, Debug, Default)]
pub struct CaptureErrorOptions {
    /// The person it happened to. Without one the error counts for nobody.
    pub distinct_id: Option<String>,
    /// Sent with the error, as with any event. Leave personal data out.
    pub properties: Map<String, Value>,
    /// [`ErrorLevel::Error`] by default.
    pub level: ErrorLevel,
    /// Groups the error with every other of the same fingerprint, for errors
    /// Voidhash groups too finely or too coarsely.
    pub fingerprint: Option<String>,
    /// The release of your backend that runs. Studio lists an error's versions
    /// by it, and a resolved error opens again when it comes back in a newer
    /// one.
    pub app_version: Option<String>,
}

impl CaptureErrorOptions {
    pub fn new() -> Self {
        Self::default()
    }

    /// Names the person the error happened to.
    pub fn distinct_id(mut self, distinct_id: impl Into<String>) -> Self {
        self.distinct_id = Some(distinct_id.into());
        self
    }

    /// Adds one property.
    pub fn property(mut self, key: impl Into<String>, value: impl Into<Value>) -> Self {
        self.properties.insert(key.into(), value.into());
        self
    }

    /// Sets how bad the error is.
    pub fn level(mut self, level: ErrorLevel) -> Self {
        self.level = level;
        self
    }

    /// Groups the error with every other of the same fingerprint.
    pub fn fingerprint(mut self, fingerprint: impl Into<String>) -> Self {
        self.fingerprint = Some(fingerprint.into());
        self
    }

    /// Names the release of your backend that runs.
    pub fn app_version(mut self, app_version: impl Into<String>) -> Self {
        self.app_version = Some(app_version.into());
        self
    }
}

/// The `$error` event for `error`, or `None` when `limiter` leaves it out.
pub(crate) fn error_event<E: std::error::Error + ?Sized>(
    error: &E,
    options: CaptureErrorOptions,
    reported_at: &Location<'_>,
    limiter: &ErrorLimiter,
) -> Option<crate::Event> {
    let error_type = std::any::type_name::<E>();
    let key = options
        .fingerprint
        .clone()
        .unwrap_or_else(|| format!("{error_type}\n{reported_at}"));
    let omitted = limiter.admit(key, Instant::now())?;

    let causes: Vec<Value> = std::iter::successors(error.source(), |cause| cause.source())
        .take(MAX_CAUSES)
        // Rust tells nobody the type of a source.
        .map(|cause| json!({ "type": "Error", "message": cause.to_string() }))
        .collect();
    let mut properties = options.properties;
    let mut set = |name: &str, value: Value| properties.insert(name.to_string(), value);
    set("$error_type", error_type.into());
    set("$error_message", error.to_string().into());
    set(
        "$error_level",
        match options.level {
            ErrorLevel::Warning => "warning",
            ErrorLevel::Error => "error",
            ErrorLevel::Fatal => "fatal",
        }
        .into(),
    );
    set("$error_mechanism", "reported".into());
    set(
        "$error_stack",
        json!([{
            "file": reported_at.file(),
            "line": reported_at.line(),
            "column": reported_at.column(),
        }]),
    );
    if !causes.is_empty() {
        set("$error_causes", causes.into());
    }
    if let Some(fingerprint) = options.fingerprint {
        set("$error_fingerprint", fingerprint.into());
    }
    if omitted > 0 {
        set("$error_omitted", omitted.into());
    }
    if let Some(app_version) = options.app_version {
        set("$app_version", app_version.into());
    }
    let distinct_id = options.distinct_id.unwrap_or_else(|| {
        set("$process_person_profile", false.into());
        UNKNOWN_PERSON.to_string()
    });
    Some(crate::Event::new("$error", distinct_id, chrono::Utc::now()).properties(properties))
}

/// One error is sent this often at once, then once a minute.
const PER_ERROR: u32 = 5;
/// All errors together are sent this often at once, then once a minute.
const OVERALL: u32 = 30;
/// How many different errors are counted at once; the longest unseen is
/// forgotten first.
const MAX_COUNTED: usize = 50;
const MINUTE: Duration = Duration::from_secs(60);

struct Bucket {
    left: u32,
    refilled_at: Instant,
    seen_at: Instant,
    /// Errors like this one left out since the last that was sent.
    omitted: u32,
}

impl Bucket {
    fn new(left: u32, now: Instant) -> Self {
        Self {
            left,
            refilled_at: now,
            seen_at: now,
            omitted: 0,
        }
    }

    /// Gives one send back for every minute that has passed, up to `most`.
    fn refill(&mut self, most: u32, now: Instant) {
        let passed = now.saturating_duration_since(self.refilled_at).as_secs() / MINUTE.as_secs();
        let minutes = u32::try_from(passed).unwrap_or(u32::MAX);
        self.left = self.left.saturating_add(minutes).min(most);
        self.refilled_at += MINUTE * minutes;
        self.seen_at = now;
    }
}

/// Decides which errors are sent, so that one returned in a loop floods neither
/// the network nor the project's events.
#[derive(Default)]
pub(crate) struct ErrorLimiter {
    buckets: Mutex<(Option<Bucket>, HashMap<String, Bucket>)>,
}

impl ErrorLimiter {
    /// How many errors like this one were left out since the last that was
    /// sent, or `None` to leave this one out too.
    fn admit(&self, key: String, now: Instant) -> Option<u32> {
        let mut buckets = self.buckets.lock().unwrap_or_else(PoisonError::into_inner);
        let (overall, counted) = &mut *buckets;
        let overall = overall.get_or_insert_with(|| Bucket::new(OVERALL, now));
        if counted.len() >= MAX_COUNTED && !counted.contains_key(&key) {
            let oldest = counted
                .iter()
                .min_by_key(|(_, bucket)| bucket.seen_at)
                .map(|(key, _)| key.clone());
            oldest.and_then(|oldest| counted.remove(&oldest));
        }
        let bucket = counted
            .entry(key)
            .or_insert_with(|| Bucket::new(PER_ERROR, now));
        overall.refill(OVERALL, now);
        bucket.refill(PER_ERROR, now);
        if overall.left == 0 || bucket.left == 0 {
            bucket.omitted = bucket.omitted.saturating_add(1);
            return None;
        }
        overall.left -= 1;
        bucket.left -= 1;
        Some(std::mem::take(&mut bucket.omitted))
    }
}

#[cfg(test)]
mod tests {
    use super::*;

    fn sent(limiter: &ErrorLimiter, name: &str, now: Instant) -> usize {
        (0..100)
            .filter(|error| limiter.admit(format!("{name} {error}"), now).is_some())
            .count()
    }

    #[test]
    fn an_error_that_repeats_is_sent_five_times_then_once_a_minute() {
        let limiter = ErrorLimiter::default();
        let start = Instant::now();
        let at_once = (0..100)
            .filter(|_| limiter.admit("a".to_string(), start).is_some())
            .count();

        assert_eq!(at_once, 5);
        let admit = |seconds| limiter.admit("a".to_string(), start + Duration::from_secs(seconds));
        assert_eq!(admit(59), None);
        assert_eq!(admit(60), Some(96));
        assert_eq!(admit(60), None);
        assert_eq!(admit(120), Some(1));
    }

    #[test]
    fn different_errors_are_sent_thirty_times_then_once_a_minute() {
        let limiter = ErrorLimiter::default();
        let start = Instant::now();

        assert_eq!(sent(&limiter, "first", start), 30);
        assert_eq!(sent(&limiter, "later", start + MINUTE), 1);
        assert_eq!(limiter.buckets.lock().unwrap().1.len(), MAX_COUNTED);
    }
}
