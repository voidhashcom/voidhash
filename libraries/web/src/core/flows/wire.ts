/* oxlint-disable effect/imperative-loops, effect/prefer-match-over-switch, effect/prefer-option-over-null, effect/prefer-effect-is -- The binary protocol includes null and undefined. Decode its tags directly in the frame loop. */
/** A rejected batch must never be partially applied. */
export function check(valid: unknown): asserts valid {
  if (!valid) throw new DOMException("Invalid flow data");
}

export type Value = string | number | boolean | null | undefined | Value[] | Props;
export type Props = { [name: string]: Value };

export function isObject(value: Value): value is Props {
  return typeof value === "object" && value !== null && !Array.isArray(value);
}
export function object(value: Value): Props {
  return isObject(value) ? value : {};
}
export function string(value: Value, fallback = "") {
  return typeof value === "string" ? value : fallback;
}
export function number(value: Value, fallback = 0) {
  return typeof value === "number" ? value : fallback;
}
export function list(value: Value) {
  return Array.isArray(value) ? value : [];
}
export function color(value: Value) {
  return typeof value === "number" ? "#" + (value >>> 0).toString(16).padStart(8, "0") : "";
}

const utf8 = new TextDecoder("utf-8", { fatal: true, ignoreBOM: true });

/** A little-endian reader confined to one operation or section. */
export class Reader {
  readonly view: DataView;
  at = 0;
  constructor(readonly bytes: Uint8Array) {
    this.view = new DataView(bytes.buffer, bytes.byteOffset, bytes.byteLength);
  }
  get remaining() {
    return this.bytes.length - this.at;
  }
  private advance(count: number) {
    const start = this.at;
    this.at += count;
    return start;
  }
  u8() {
    return this.view.getUint8(this.at++);
  }
  u16() {
    return this.view.getUint16(this.advance(2), true);
  }
  u32() {
    return this.view.getUint32(this.advance(4), true);
  }
  u64() {
    return this.view.getBigUint64(this.advance(8), true);
  }
  f32() {
    return this.view.getFloat32(this.advance(4), true);
  }
  take(length = this.u32()) {
    check(length <= this.remaining);
    const start = this.at;
    this.at += length;
    return this.bytes.subarray(start, this.at);
  }
  text(length = this.u32()) {
    return utf8.decode(this.take(length));
  }
  array<T>(read: () => T) {
    const count = this.u32();
    check(count <= this.remaining);
    const values: T[] = [];
    for (let i = 0; i < count; i++) values.push(read());
    return values;
  }
  // Package metadata omits the undefined tag and interns strings. Only
  // read it after the engine has admitted the package and its work limits.
  value(pool?: string[], depth = 0): Value {
    check(depth <= 64);
    const readString = () => {
      if (!pool) return this.text();
      const value = pool[this.u32()];
      check(value !== undefined);
      return value;
    };
    switch (this.u8() + (pool ? 1 : 0)) {
      case 0:
        return undefined;
      case 1:
        return null;
      case 2:
        return false;
      case 3:
        return true;
      case 4: {
        const n = this.view.getFloat64(this.advance(8), true);
        check(Number.isFinite(n));
        return n;
      }
      case 5:
        return readString();
      case 6:
        return this.array(() => this.value(pool, depth + 1));
      case 7: {
        const obj: Props = Object.create(null);
        const count = this.u32();
        check(count <= this.remaining / 5);
        for (let i = 0; i < count; i++) {
          const key = readString();
          check(!Object.hasOwn(obj, key));
          obj[key] = this.value(pool, depth + 1);
        }
        return obj;
      }
      default:
        throw new DOMException("Unknown value");
    }
  }
}
