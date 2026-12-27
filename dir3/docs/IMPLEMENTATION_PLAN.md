> **Superseded** by the [DIR3 team contract](TEAM_CONTRACT.md). Archived scope only.

# 150-minute delivery budget
Rebase on actual remaining time. Reserve the last 15 minutes for testing and rehearsal. [Scope cuts](MVP.md) · [Status](PROGRESS.md)

|Minutes|Priority and dependency|Exit check|
|---|---|---|
|0–15|Foundation, toolchain and contracts|SQLite migrations, tests, tokens, Vite and local HTTP pass|
|15–35|Next authorized Figma phase using [brief](FIGMA_BRIEF.md). Start with P0 components and frames. Request legal review of demo copy.|Approve RTL hierarchy, decisions and result states before UI code|
|35–55|P0 Blade shell and Vite interactions from approved components|Tab navigation, keyboard focus, 360/390 widths, no external assets|
|55–80|P0 analyzer from [fixtures](ANALYSIS_ENGINE.md)|All four outcomes, negation and markup tests via Node test runner, clear and retry|
|80–100|P0 trees and rights using [contracts](LEGAL_ENGINE.md)|Reachable outcomes, backtracking, category navigation, reviewed or demo-labeled copy|
|100–120|P0 generate worker against production assets|Offline cold reload after readiness, analyze, branch and read with network disabled|
|120–135|Fix P0 first. If green, prioritize verified directory or install assets. Only attempt reports and tracking together if privacy controls and tests fit.|No dead controls. No live case collection. Defer unfinished P1.|
|135–150|Freeze, verify, rehearse [Arabic demo](HACKATHON_DEMO.md)|Pint, PHPUnit, JS fixtures, build, phone airplane mode, recovery and three-minute run|

P1 reporting depends on approved handling policy, schema migration, validation, throttling, idempotent receipt and private lookup. Test invalid credentials, duplicate retries and failures before enabling. P2 administration and integrations stay outside this timebox.
