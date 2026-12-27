> **Superseded** by the [DIR3 team contract](TEAM_CONTRACT.md). Archived scope only.

# Mohammed • execute now on feature/frontend

Start implementing inside dir3 immediately. Read docs/MVP_EXECUTION.md for the binding interface, inspect existing files and use connected Figma MCP get_design_context and screenshots for each assigned frame. Continue to functional MVP. No new plan, packages, tests, refactors or extra docs. User prioritizes only build and manual smoke. Preserve other work.

[DIR3 source](https://www.figma.com/design/w6LzXe9UNPI2XCNv5wEaO8) • page 1:5, components 1:4, logo 1:56, header 3:86, bottom 3:215, buttons 3:34, risk 4:528. Use docs/FIGMA_PROGRESS.md for alternate states. Use exact Arabic, local vectors, Tajawal, existing tokens, RTL, 20px gutters, 48px targets, scroll content between header and tabs. Match 390×844 and compact 360×800 (7:7434). No redesign.

Edit only resources/views/{welcome.blade.php,layouts/app.blade.php,components/**,pages/**}, resources/css/{app,tokens}.css, resources/js/{app.js,ui/**}, public/images/** and routes/web.php if required. Preserve reports.php include. Freeze config and dependencies. Never edit B's code.

- [ ] 0–40 min. Build contract components and hash shell. Register Alpine dir3 before Alpine.start(). Home 4:17, analyzer 4:146 and 4:225, results 4:304, 6:1062, 6:1145, 7:2767. Use named imports analyzeMessage, getCategories, getStep, content, registerOffline from ./ui/mock.js using exact contract fixtures. Support manual paste if clipboard fails. Count, clear, sample, escaped reasons, actions and follow-up. Never persist input or show scores.
- [ ] 40–65. Categories 5:291 → 5:408 → 5:475 → 5:542 or 5:613. Wire branching, back and request 5:684. P1 contact variant 5:767, explicit unchecked consent, submit contract, receipt 6:1669 only on 201. Omit tracking and credentials. No real case data during demo.
- [ ] 65–80. Offline 6:2013, unsent 7:2648, unknown 7:2708. Use browser events. Leave GET / free of session-specific HTML. P1 rights 5:1122, article 6:1228, directory 6:1857 and empty 6:1952. Hide unfinished P1.
- [ ] 80–90. Integrate, change ./ui/mock.js to ./index.js and remove your mock. Run npm run build. Manually check the contract journey, warning negation and offline reload with Vite dev stopped. Fix blockers only.

From parent main after sharing foundation, run git switch -c feature/frontend. Commit only owned files (git add -- dir3/resources/views dir3/resources/css dir3/resources/js/app.js plus your created paths). After B sends /tmp/dir3-logic.bundle, from parent root
```sh
git fetch /tmp/dir3-logic.bundle feature/logic:feature/logic
git merge --no-edit feature/logic
cd dir3
# Switch import and remove your mock now. Stage only the integration edits.
git add -u -- resources/js
git commit -m "Connect DIR3 UI to local engines"
php artisan migrate
npm run build
php artisan serve
# After smoke check, stop server and return to parent
cd ..
git switch main
git merge --ff-only feature/frontend
```
Never push, force, reset or stage unrelated files.
