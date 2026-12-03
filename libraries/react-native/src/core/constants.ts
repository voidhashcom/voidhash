// A named import, so a bundler keeps just the version, not the whole manifest.
import { version } from "../../package.json";

/** The published package version, reported as `x-sdk-version` and `$sdk_version`. */
export const SDK_VERSION: string = version;
