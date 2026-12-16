import * as Option from "effect/Option";
import * as P from "effect/Predicate";
import { isBooleanRecord } from "../json";

type Answer = readonly [sharing: boolean, personalization: boolean];
interface TCData {
  readonly listenerId?: number;
  readonly gdprApplies?: boolean;
  readonly eventStatus?: string;
  readonly purpose?: { readonly consents?: unknown };
}

/** A CMP may answer synchronously, install a stub, or load after the SDK. */
export const observeTcf = (changed: (answer?: Answer) => void) => {
  let timer = 0;
  let retries = 20;
  let stopped = false;
  let remove = () => {};
  const currentApi = (): unknown => Reflect.get(window, "__tcfapi");
  const listen = Option.liftThrowable(() => {
    const api = currentApi();
    if (!P.isFunction(api)) {
      if (retries-- > 0) timer = window.setTimeout(listen, 100);
      return;
    }
    api("addEventListener", 2, (data: TCData, success: boolean) => {
      const id = data?.listenerId;
      if (P.isNumber(id)) {
        remove = Option.liftThrowable(() => {
          // A real CMP can replace the stub that accepted the subscription.
          const current = currentApi();
          (P.isFunction(current) ? current : api)("removeEventListener", 2, () => {}, id);
        });
        if (stopped) return remove();
      }
      if (
        stopped ||
        success !== true ||
        (data?.eventStatus !== "tcloaded" && data?.eventStatus !== "useractioncomplete")
      )
        return;
      const p = data.purpose?.consents;
      if (data.gdprApplies !== true || !isBooleanRecord(p)) return changed();
      changed([!!(p[1] && p[7]), !!(p[1] && p[3] && p[4])]);
    });
  });
  listen();
  return () => {
    stopped = true;
    window.clearTimeout(timer);
    remove();
  };
};
