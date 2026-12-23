import * as Option from "effect/Option";
import * as P from "effect/Predicate";
import React from "react";

import type { VoidhashClient } from "../../client";
import { errorReporters } from "../../core/errors/client-reporters";
import { ActiveVoidhashClientContext } from "./active-client-context";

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

interface ReportingBoundaryProps extends VoidhashErrorBoundaryProps {
  readonly client: Option.Option<VoidhashClient>;
}

/** The error is wrapped, since a component may throw `undefined`. */
interface ReportingBoundaryState {
  readonly caught?: { readonly error: unknown };
}

class ReportingBoundary extends React.Component<ReportingBoundaryProps, ReportingBoundaryState> {
  override state: ReportingBoundaryState = {};

  static getDerivedStateFromError(error: unknown): ReportingBoundaryState {
    return { caught: { error } };
  }

  override componentDidCatch(error: unknown): void {
    Option.map(this.props.client, (client) =>
      errorReporters.get(client)?.report(error, {}, "error_boundary"),
    );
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

/**
 * Shows a fallback when a component inside it throws while rendering, and reports the error. Put
 * it inside the client's `Provider`; outside of one it shows the fallback and reports nothing.
 * Render errors reach no other hook of the app, so `errors.captureUnhandled` alone misses them.
 * Errors in event handlers and promises do not reach error boundaries.
 */
export function VoidhashErrorBoundary(props: VoidhashErrorBoundaryProps) {
  const client = React.useContext(ActiveVoidhashClientContext);
  return <ReportingBoundary {...props} client={client} />;
}
