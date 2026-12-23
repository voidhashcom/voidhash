// Built without the standard library, so that Swift for Linux can compile it for
// iOS. The names and the inlining are what matters here.
public struct Plan {
  let limits: Builtin.RawPointer
}

public struct Checkout {
  let currency: Builtin.Int64

  @inline(never)
  public func renewPlan(_ plan: Plan) -> Builtin.Int64 {
    let limit = allowedLimit(of: plan)
    return Builtin.xor_Int64(limit, currency)
  }

  @inline(__always)
  func allowedLimit(of plan: Plan) -> Builtin.Int64 {
    let limit = readLimit(plan)
    return Builtin.or_Int64(limit, currency)
  }

  @inline(__always)
  func readLimit(_ plan: Plan) -> Builtin.Int64 {
    return Builtin.loadRaw(plan.limits)
  }
}

@inline(never)
public func startCheckout(_ checkout: Checkout, _ plan: Plan) -> Builtin.Int64 {
  let total = checkout.renewPlan(plan)
  return Builtin.xor_Int64(total, total)
}
