import * as Option from "effect/Option";
import * as P from "effect/Predicate";
import React from "react";

import { errorReporters } from "../core/errors/client-reporters";
import { VoidhashReactContext } from "./provider";

/** What a fallback of {@link VoidhashErrorBoundary} is given. */
export interface VoidhashErrorBoundaryFallback {
  readonly error: unknown;
  /** Renders the children again, for a button such as "Try again". */
  readonly retry: () => void;
}

export interface VoidhashErrorBoundaryProps {
  readonly children?: React.ReactNode;
  /** Shown in place of the children after one of them threw while rendering. Nothing by default. */
  readonly fallback?:
    | React.ReactNode
    | ((fallback: VoidhashErrorBoundaryFallback) => React.ReactNode);
}

/** The error is wrapped, since a component may throw `undefined`. */
interface VoidhashErrorBoundaryState {
  readonly caught?: { readonly error: unknown };
}

/**
 * Shows a fallback when a component inside it throws while rendering, and reports the error. Put
 * it inside `VoidhashProvider`; outside of one it shows the fallback and reports nothing. Errors
 * in event handlers and promises do not reach error boundaries: see the `errors` option.
 */
export class VoidhashErrorBoundary extends React.Component<
  VoidhashErrorBoundaryProps,
  VoidhashErrorBoundaryState
> {
  static override readonly contextType = VoidhashReactContext;
  declare context: React.ContextType<typeof VoidhashReactContext>;

  override state: VoidhashErrorBoundaryState = {};

  static getDerivedStateFromError(error: unknown): VoidhashErrorBoundaryState {
    return { caught: { error } };
  }

  override componentDidCatch(error: unknown): void {
    if (Option.isNone(this.context)) return;
    errorReporters.get(this.context.value.client)?.report(error, {}, "error_boundary");
  }

  private readonly retry = () => {
    this.setState({ caught: undefined });
  };

  override render(): React.ReactNode {
    const { caught } = this.state;
    if (caught === undefined) return this.props.children;
    const { fallback } = this.props;
    return P.isFunction(fallback) ? fallback({ error: caught.error, retry: this.retry }) : fallback;
  }
}
