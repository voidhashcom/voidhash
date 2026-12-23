/* oxlint-disable effect/prefer-option-over-null -- These signatures mirror wasm-bindgen's Option ABI. */
/** Per-presentation bindings. The generated module is a lazy asset. */
export interface WebSurface {
  free(): void;
  load(bytes: Uint8Array): boolean;
  viewport(
    width: number,
    height: number,
    scale: number,
    safe: Float32Array,
    keyboard: number,
  ): void;
  post(message: string): void;
  frame(seconds: number): number;
  wake(): number | undefined;
  operations(): Uint8Array;
  resync(): boolean;
  message(): string | undefined;
  loaded(url: string): void;
  fonts_changed(): void;
  begin_edit?(id: number): boolean;
  accept_edit?(id: number): boolean;
  sample_time?(seconds: number): void;
  captured?(handler: number): boolean | undefined;
  /** The dragged layer a contact on scroll view `id` may go to: `[handler, first, start, end]`. */
  dragAround?(id: number): Uint32Array | undefined;
  /** The movements of a contact on view `id` that a layer takes: 1 along x, 2 along y, 4 every, 8 as it lands. */
  contactAxes?(id: number): number;
  /**
   * Gives the layer behind `handler` a contact a scroll view had. `points` is where it landed
   * and where it is, in that layer's own pixels.
   */
  handOver?(handler: number, id: number, points: Float64Array): boolean;
  /** What the core does with a contact: 0 ended, 1 undecided, 2 a layer has it, 3 free. */
  closedContact?(id: number): number;
  scroll?(id: number, x: number, y: number, fraction: number, key: number): boolean;
  /** Text measurement: `measure(text, size, weight)` answers `[width, ascent, descent]`. */
  setTextShaper(measure: (text: string, size: number, weight: number) => number[]): void;
  /** Opens the attempt journal for a JSON scope; await it before loading a
   * flow that needs one. */
  prepareJournal(scope: string): Promise<void>;
  /** The endpoints the page provides to the next flow. */
  setEndpoints(ids: string[]): void;
  /** Ends every contact in progress. */
  cancelContacts(): void;
  press(handler: number): void;
  pointer(handler: number, id: number, phase: number, x: number, y: number): boolean;
  action(handler: number, action: string): void;
  arrow?(node: number, key: string): number | undefined;
  closed(id: number): void;
  focus(id: number, focused: boolean): void;
  submit(id: number, action: string): boolean;
  edit(id: number, text: string, selection: Uint32Array, composing: boolean, user: boolean): bigint;
}
export interface Bindings {
  capability(name: string): number;
  /** Whether the package's flow records an attempt. False for bytes `load` refuses. */
  needsJournal(bytes: Uint8Array): boolean;
  WebSurface: new (
    measure: (request: string) => [number, number],
    register: (family: string, bytes: Uint8Array, weight?: number) => void,
  ) => WebSurface;
  drawing: (bytes: Uint8Array, imageCount: number) => Uint32Array;
}
export function createBindings(signal: AbortSignal, url?: URL): Promise<Bindings>;
