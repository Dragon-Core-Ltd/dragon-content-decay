=== Dragon Content Decay - Content Audit & Traffic Drop Report ===

# Post-approval listing plan: Dragon Content Decay

For the first release after WordPress.org approves the plugin. The line above is the readme title that release uses (58 characters). Only the readme title changes; the main file's `Plugin Name:` stays the bare "Dragon Content Decay". Written 2026-12-05.

## Why this descriptor

The name already covers "content decay". The descriptor adds what people search for when they want this job done, and stays clear of trademarks (no Google, Google Analytics, GA4 or Search Console in the title). WordPress.org API, 2026-12-05 (`query_plugins`, `curl -4`):

- "content audit": 3,227 results. It is the tag the content-decay newcomers use most (Namdar Content Decay Checker, N.C Decay Scanner, Fresh Plugins Content Audit, Tidy SEO AI Refresh, Stalemender, Content Performance Analyzer); page 1 is otherwise security and activity-log audits, so a content tool stands out.
- "traffic drop": 1,055 results, page 1 all large general plugins (no tool that reports a drop per post), which is the gap this plugin fills.
- "content decay": 78 results, every dedicated tool at under 10 installs.
- Rejected: "content refresh" (5,003 results, page 1 is page-reload and cache plugins), "declining traffic" (34 results, too rare), "outdated content" (the plugin measures traffic, not age).

No trademark, no "plugin", no "WordPress", hyphens only.

## 1. Review prompt

Stamp the module from `tools/review-prompt/` (never hand-edit the copy):

```
tools/review-prompt/generate.sh dragon-content-decay DragonContentDecay dragoncontentdecay_ "Dragon Content Decay" "'dragoncontentdecay_sync_finished'"
```

The defaults fit: the screen is a Tools submenu (`add_management_page`), so screen `tools_page_dragon-content-decay`, parent `tools.php`, capability `manage_options`. Require `includes/class-review-prompt.php` from the main file and boot it the way the other WordPress.org frees do.

The plugin fires no actions today, so add the value hook in the same release: `do_action( 'dragoncontentdecay_sync_finished' )` in the two callers of `Scheduler::sync()` (`run_daily_sync()` and `handle_manual_sync()`, includes/class-scheduler.php), after `sync()` has returned, so after its lock is released. Fire it only for a sync that scored posts: the result has no `error`, no `skipped` and no `pending` key, and `analyzed` is above 0. In `handle_manual_sync()` fire it before the `wp_send_json_*` call.

## 2. Translations

Plugin Check warns on `load_plugin_textdomain()` for WordPress.org-hosted plugins, but `tools/i18n-check.sh` (part of the gate) requires the call from every slug missing from its `WPORG=` list. So: remove `dragoncontentdecay_load_textdomain()` and its `init` hook from the main file only if `tools/i18n-check.sh` already lists `dragon-content-decay` in `WPORG=`. Otherwise keep the call in this release and leave it as a follow-up for Rich on the MacBook, where `tools/` lives (it is not in this repo): add `dragon-content-decay` to `WPORG=` in `tools/i18n-check.sh` and to `WPORG_STRICT` in `tools/fleet-check.sh`, then remove the call in the next release. The plugin ships only a `.pot` in `languages/`, so no bundled translation is lost.

## 3. Credits

No `== Credits ==` section is needed today: neither the UI nor the current listing icon uses Lucide glyphs. If a per-plugin animated icon in the fleet family (white Lucide glyph on red, `tools/animated-icon/`) is adopted, add the fleet's Lucide credit before `== Changelog ==`, copied from `dragon-speed-doctor/readme.txt`.

## 4. Listing art

`wporg-assets/dragon-content-decay/` holds the August 2026 banners (772x250, 1544x500) and the shared Dragon roundel icon PNGs (the same file as eight other slugs). The approval finisher uploads whatever is there. A per-plugin GIF icon or new banners need Rich's yes before they go in that folder; a GIF icon must not sit beside the PNG icons (WordPress.org would serve the PNG). No screenshots exist yet.

## 5. Store row

Set `wporg_slug` = `dragon-content-decay` on the store's product row so `dragoncore release` chains to SVN (the approval finisher sets it and checks it). Releases after that go through `dragoncore release` from the workspace root. The ZIP keeps shipping `vendor/` (production install from `composer.lock`) and `composer.json`; `tools/build-zip.sh` already does both.

## 6. Readme fix for the same release

The External services section lists three kinds of request but not the fourth: Disconnect asks Google to revoke the tokens (POST https://oauth2.googleapis.com/revoke, sending the token). Add it, and name the token host (oauth2.googleapis.com) under "Signing in".
