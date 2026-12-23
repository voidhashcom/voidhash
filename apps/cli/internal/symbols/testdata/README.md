# Fixtures

Real output of real tools, made from a few lines of an invented app.

- `web/site/assets`: esbuild 0.28, minified with a hash in its name. `web/stack.txt` is what V8 printed when it ran.
- `react-native`: Metro 0.83 with Terser, compiled to bytecode by Hermes 0.13 and composed with `compose-source-maps.js`. `stack.txt` is what Hermes printed when it ran the bytecode. The paths were shortened and the source text of libraries left out.
- `android/mapping.txt`: R8 9.6. `stack.txt` is what the JVM printed when it ran the result.
- `apple/Habits.app.dSYM`: `Checkout.swift` compiled for iOS on arm64 and for the simulator on x86_64 by Swift 6.1 on Linux, linked with LLVM's `ld64.lld`, and `dsymutil`. Both are in one universal file.

`voidhash/libraries/test-fixtures/symbols` holds the tables made from them, which the server's tests read. After a change to the format, write them again with `UPDATE=1 go test ./internal/symbols -run TestTables`.
