/** The card messengers and social apps show for a link. */
export interface LinkPreview {
  /** Up to 255 characters. */
  readonly title: string;
  /** Up to 1000 characters. */
  readonly description?: string;
  /** Address of a picture, beginning with `https://` or `http://`. */
  readonly imageUrl?: string;
}

/** What a link created in the app opens and says. */
export interface CreateLinkOptions {
  /**
   * The path to open in your app, beginning with a single slash, without a query or fragment. Read
   * it back as `link.path` in `onDeepLink()`.
   */
  readonly path: string;
  /**
   * Values your app gets back with the path as `link.data`, up to 32 and 8 KB in all. Anyone with
   * the link can read them.
   */
  readonly data?: Readonly<Record<string, string>>;
  /** A name for this kind of sharing, such as `recipe_share`, by which reports group installs. */
  readonly campaign?: string;
  /** Where the person shares it, such as `messages`. */
  readonly channel?: string;
  /** Without it, messengers show the page the link leads to. */
  readonly preview?: LinkPreview;
}

/** A short link of the person using the app. */
export interface VoidhashLink {
  readonly id: string;
  /** The address to share. */
  readonly url: string;
}
