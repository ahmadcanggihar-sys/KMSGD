# Environment blocker evidence and safe remediation

## Current state

The workstation blocks unsigned native PHP/Vite binaries through Windows Application Control. The approved local workaround is the working PHP 8.6 runtime plus the official Rollup WASM package; no Windows security feature was disabled.

| Component | Blocked path | Result |
|---|---|---|
| PHP 8.4 CLI | `C:\PHP\php.exe` | Blocked by Code Integrity/Smart App Control |
| Native Rollup binding | `node_modules/@rollup/rollup-win32-x64-msvc/rollup.win32-x64-msvc.node` | Blocked by Application Control |
| PHP 8.6 CLI | `%LOCALAPPDATA%\Programs\PHP\8.6.0\ts\x64\php.exe` | Runs with project `.tools/php.ini` |
| Rollup WASM | `@rollup/wasm-node` 4.70.1 | Runs without the blocked native binding |

## Safe rule

Do not disable Defender, Smart App Control, Application Control, Code Integrity or AppLocker globally. If native tools are required, the device administrator must approve a signed/allowlisted toolchain. The current build does not need that exception because it uses the official WASM fallback.
