> **Superseded** by the [DIR3 team contract](TEAM_CONTRACT.md). Archived scope only.

# يعمل دون إنترنت — planned offline behavior
The manifest is linked. Icons, service worker, offline shell and install prompts are pending. P0 offline access does not require installing the PWA.

1. Build on HTTPS or localhost with Vite dev server stopped. Generate `/sw.js` with a release digest and explicit paths from Vite's manifest, including imported chunks, CSS, Tajawal subsets, bundled Lucide and public versioned JSON (rules, trees and rights). Include manifest, approved icons when available, static Arabic fallback and a dedicated public shell with no cookies, CSRF token or personalized HTML.
2. Register from app.js after load. During install fetch all allowlisted same-origin static GETs into `dir3-public-<digest>`. Reject failed, opaque, redirected or unexpected responses. Never cache ordinary Laravel session pages. Show جارٍ تجهيز المحتوى until the active worker confirms the full set. Offer retry on partial download. Retain prior working cache on failure.
3. Serve hashed assets cache-first. For root navigation use the matching precached shell, then static fallback تعذّر فتح المحتوى دون اتصال. Use fragment navigation for P0. Unlisted routes, query-bearing requests, admin, report forms with tokens, tracking, private APIs and every non-GET bypass caches. No generic runtime caching.
4. Check for revisions online. Offer تحديث المحتوى after successful staging. Allow waiting worker to activate after old clients close. Remove only obsolete DIR3 caches at activation. Keep content and engines on the same version. Show review date and suppress expired referrals.
5. Browser online/offline events are hints. Confirm reachability via an uncached same-origin health request with timeout. Show دون إنترنت, تعذّر الاتصال or متصل. Never interrupt local analysis. No automatic sync or background submission. Fetch fresh CSRF state online before submission. Preserve failed form data only in active memory until clear/exit. [Retry semantics](SECURITY_AND_PRIVACY.md).

## Device test
Load once online, await readiness and close the tab. Enable airplane mode, reopen scope, navigate and reload analyzer, both decision branches and article. Verify fonts/icons, zero remote dependencies and blocked reporting. Reconnect and verify manual retry. Inspect Cache Storage for private data. Test failed install, cache eviction, first visit offline and interrupted update. A first offline visit or evicted cache cannot guarantee access.
