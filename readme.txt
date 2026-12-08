=== Dragon Content Decay ===
Contributors: dragoncoreltd
Tags: analytics, content, seo, ga4, traffic
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 8.2
Stable tag: 1.0.19
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Identify content losing traffic over time by connecting to Google Analytics 4. Prioritize which posts to refresh.

== Description ==

Dragon Content Decay helps you identify blog posts and pages that are losing traffic over time, so you can prioritize content refreshes and maintain your site's organic visibility.

**Key Features:**

* **Google Analytics 4 Integration** - Connect directly to GA4 to fetch real traffic data
* **Decay Detection** - Automatically identifies posts with declining traffic
* **Visual Dashboard** - See all your content performance at a glance
* **Post List Integration** - Decay scores appear right in your posts list, coloured by your threshold, with a View Analytics link to that post's figures
* **Email Digests** - Weekly (Mondays) or monthly (every 30 days) reports of content needing attention, sent through your site's normal mailer
* **Customizable Thresholds** - Set your own decay threshold percentage

**How It Works:**

1. Connect your Google Analytics 4 property
2. The plugin compares your content's traffic over configurable time periods
3. Posts with significant traffic drops are flagged as "decaying"
4. Use the dashboard to prioritize which content to refresh first

**Why Content Decay Matters:**

Search engines favor fresh, updated content. Posts that haven't been refreshed may gradually lose rankings and traffic. By identifying decaying content early, you can:

* Maintain search rankings
* Keep content accurate and relevant
* Maximize ROI from existing content
* Prioritize your content calendar

== External services ==

This plugin connects to Google Analytics 4 to read the traffic figures it needs
to detect declining content. It is not usable without that connection, and you
supply your own Google Cloud OAuth credentials - the plugin does not proxy
anything through Dragon Core.

Every request goes to Google, at these addresses:

* **accounts.google.com** (Google's sign-in and consent screen). When you
  click Connect, your browser is sent to
  https://accounts.google.com/o/oauth2/v2/auth with your client ID, your
  site's admin address as the return address, the access being asked for and a
  one-time check value. The plugin asks for read-only Analytics access, plus
  read-only Search Console access only if you turn the Search Console option
  on. This happens only when you click Connect.
* **oauth2.googleapis.com/token** (Google's token service). Right after you
  approve access, the plugin sends the one-time code Google returned, with your
  client ID and secret, and receives the access and refresh tokens, which are
  stored encrypted in your own database. Later, your client ID, secret and
  refresh token are sent here to get a fresh access token: when a sync runs and
  when the connection is used on the plugin's own screens, never on visitor
  page loads.
* **oauth2.googleapis.com/revoke** (Google's token revocation). When you click
  Disconnect and a connection is saved, the saved token is sent here so Google
  withdraws the plugin's access. Nothing is sent when no connection is saved.
* **analyticsdata.googleapis.com** (Google Analytics Data API). When a sync
  runs (once a day, or when you press Sync now), the plugin requests a report
  for the GA4 property you entered. Each request contains that property ID, a date
  range, the page path dimension, the page views, sessions and average session
  duration metrics, the sort order and paging, together with your access token.
  Google returns the page paths and traffic figures already recorded in your
  own Analytics property.
* **searchconsole.googleapis.com** (Google Search Console API, optional).
  Nothing is sent here unless you turn the Search Console option on in
  Settings. Once it is on, the Settings screen lists your verified Search
  Console properties so you can pick one (a request carrying only your access
  token), and each sync queries search analytics for the property you chose.
  Each sync request contains that property, a start and end date for the
  current and previous comparison periods, the "page" dimension, a row limit
  and an offset, together with your access token. Google returns the per-page
  clicks, impressions and average position already recorded in your own Search
  Console property.

Beyond the credentials themselves - your client ID and secret, the resulting
tokens, and your site's admin URL as the OAuth return address - no post
content, site content or WordPress user data is sent to Google by this plugin,
and nothing is sent to Dragon Core.

Google terms of service: https://policies.google.com/terms
Google privacy policy: https://policies.google.com/privacy
Google APIs terms of service: https://developers.google.com/terms
Google API Services user data policy: https://developers.google.com/terms/api-services-user-data-policy

= Bundled libraries =

The plugin ships the Google API PHP client (google/apiclient,
google/analytics-data) and its dependencies in its `vendor/` directory. These
are used only for the Google requests described above and are distributed
under GPL-compatible licences (Apache-2.0, MIT and BSD-3-Clause); each
package's licence file is included alongside its source.

== Installation ==

1. Upload the plugin files to `/wp-content/plugins/dragon-content-decay/`
2. Activate the plugin through the 'Plugins' screen in WordPress
3. Go to Tools → Content Decay → Settings to configure
4. Set up Google Cloud credentials and connect to GA4
5. Optionally turn on Search Console in Settings and reconnect to add search clicks and impressions
6. View your content decay dashboard!

**Google Cloud Setup (about 10-15 minutes):**

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select existing
3. Enable the Google Analytics Data API (and the Google Search Console API if you want the optional Search Console signal)
4. Configure the OAuth consent screen: choose External as the user type (Internal if you use Google Workspace and connect with an account in that organisation) and fill in the app name and your email
5. A new External app starts in Testing, where only listed test users can sign in and Google expires their sign-in after 7 days: publish the app so the connection lasts, or add the Google account you will connect with as a test user
6. Create OAuth 2.0 credentials (Web application)
7. Add the redirect URI shown in plugin settings
8. Copy Client ID and Secret to plugin settings, save, then connect (if Google says the app is unverified, choose Advanced and continue: it is your own app)

== Frequently Asked Questions ==

= What Google Analytics version do I need? =

This plugin works with Google Analytics 4 (GA4) only. Universal Analytics is not supported.

= How is decay calculated? =

Decay score is the percentage change in pageviews between the current period and the previous period of equal length. For example, with a 30-day comparison period, we compare the 30 full days ending yesterday (in your site's timezone) to the 30 days before that. A post's page views are added up across every address Google Analytics reports for it, leaving out its feed, embed, AMP, comment-page and paged addresses.

= What's a good decay threshold? =

The default is -20%, meaning posts that lost 20% or more of their traffic will be flagged. You can adjust this in settings based on your site's traffic patterns. The dashboard, the posts list and the email digest all apply the current setting straight away, without waiting for the next sync.

= Does this work with custom post types? =

Yes! You can select which post types to track in the settings.

= How often does data sync? =

Data syncs automatically once a day. You can also press Sync now on the dashboard at any time. Only the email digest frequency is configurable.

= What happens if a sync cannot reach Google Analytics? =

The sync stops without changing any scores, and the dashboard says why (for example, the connection was revoked or the request failed). If Google no longer accepts the saved sign-in, the Settings tab asks you to connect again.

== Changelog ==

= 1.0.19 =
* Fixed: Disconnect no longer sends a request to Google when no connection is saved. With a connection saved, it still asks Google to withdraw the plugin's access.
* Changed: a focused field is outlined in your admin colour scheme instead of red, which looked like an error.
* Changed: translations are loaded by WordPress itself; the plugin no longer loads its languages folder separately.
* Changed: activating or deactivating the plugin no longer resets the site's permalink rules, which the plugin never changed.
* Readme: the External services section now lists every Google address the plugin contacts, including the token revocation on Disconnect, with what is sent and when.

= 1.0.18 =
* Changed: sync errors, and the message shown when a sync is still matching pages, now appear as a notice at the top of the screen (announced to screen readers) instead of a browser pop-up.

= 1.0.17 =
* Changed: requires PHP 8.2. The bundled Google client already needed it, so on PHP 8.0 or 8.1 the plugin could not run; WordPress now says so before installing or updating.
* Fixed: a post with no views in either period no longer keeps its old score, so the dashboard, the Decaying count and the email digest stop showing declines that are over. Scores are kept when Google returned only part of a report.
* Fixed: views of a short address such as /pricing are no longer added to a post with the same slug that lives at a longer address (date-based or prefixed permalinks), and drafts and private posts are never credited.
* Fixed: the Decay column on the posts list is now coloured by trend.
* Fixed: if the scores table could not be created or upgraded, the plugin tries again on the next page load instead of reporting failed syncs until it is reactivated.
* Fixed: when Search Console properties cannot be listed, the Settings screen says why instead of "No Search Console properties were found".
* Changed: posts with the same score are listed with the one that had more views first.
* Changed: settings from versions before 1.0.1 are moved once instead of being looked up on every page load, and uninstall removes only this plugin's own old settings.
* Fixed: a Google client secret is saved exactly as entered. Characters such as %, < or a double space inside it are no longer removed.
* Changed: the Connect and Disconnect links and Google's sign-in reply each verify the request themselves before doing anything, and every submitted value is checked before use.
* Changed: a sign-in reply from Google with an unreadable code is refused instead of being cleaned up and sent on.

= 1.0.16 =
* Fixed: uninstall deletes data only when the opt-in is clearly on (1, true, yes or on), not for a value set to "false" or "no".

= 1.0.15 =
* A post's score adds up all its Analytics addresses, so paged and feed views no longer overwrite it.
* Sites installed in a subfolder are matched correctly.
* Only the post types you track are scored and shown, over full days ending yesterday.
* Posts scored from partial Analytics data are marked, and an unfinished manual sync carries on instead of reporting success.
* Setup steps include the Google consent screen, and errors are shown in plain language.
* The daily sync reschedules itself if it goes missing, on every site of a network.

= 1.0.14 =
* Fixed: the monthly digest is sent.
* Fixed: a failed Google Analytics or Search Console request no longer scores posts against zero; the sync stops and shows the reason.
* Large sites: Analytics and Search Console results are read in pages instead of being cut off.
* Token refresh backs off after a failure and never runs on visitor page loads.
* Digest emails have working edit links, show your site name correctly and no longer set their own sender address.

= 1.0.13 =
* Fixed: connecting, disconnecting and the Google sign-in callback now redirect correctly.
* A failed or cancelled Google sign-in now shows a message instead of returning silently.
* Every screen, email and alert is now translatable, and translations bundled in the plugin's languages folder now load. Counts use proper plural forms, and numbers and dates follow your site's language.

= 1.0.12 =
* Fixed: Search Console figures for a page were being overwritten when the same page appeared under more than one address (for example www and non-www, or http and https, as a Domain property reports). Clicks and impressions from all of a page's addresses are now added together, and the average position is weighted by impressions.
* Fixed: only Search Console rows for this site's own domain are counted (www and non-www both count as this site); other subdomains in a Domain property no longer leak into the figures. The new `dragoncontentdecay_gsc_site_hosts` filter lets you add a property host that differs from your WordPress home URL.
* Fixed: Search Console data was not matched to a post when GA4 and Search Console reported the same page with a different trailing slash or URL encoding, leaving the Search Clicks column at 0 for pages that do have clicks. Both sources are now matched on the same normalised path, and GA4 rows that only differ in this way are added together instead of counted separately.
* Fixed: a sync that could not save some decay scores (for example a database error) was still reported as complete. The dashboard and the Sync Now button now say how many posts could not be saved, and the sync is recorded as partial or failed.

= 1.0.11 =
* Readme: the external services section now also covers the optional Google Search Console API calls (when they happen and what is sent), states that syncs run once a day, and lists the bundled Google client libraries and their licences. No code changes.

= 1.0.10 =
* New: Google Search Console integration. Turn on "Search Console" under Settings, reconnect to Google to grant read-only access, and pick your verified property; the plugin then pulls per-page search clicks and impressions (current vs previous period) alongside GA4 pageviews, and the decaying-content dashboard gains a Search Clicks column. GA4 remains the decay driver; this is an additional signal, and existing GA4-only setups are untouched until you opt in.
* Note: this needs the Search Console API enabled in your Google Cloud project, and a reconnect to grant the new scope. GA4-only users are never prompted to reconnect.

= 1.0.9 =
* Fixed: clicking "Sync Now" while a sync is already in progress (for example during the daily run) now shows a clear "already running" message instead of a misleading "Sync complete. Analyzed 0 posts."

= 1.0.8 =
* Improved: the analysis sync now runs within a time budget and works through your content across runs, so very large sites no longer risk the sync timing out mid-way.
* Improved: overlapping syncs (the daily job and a manual sync) can no longer run at the same time.
* Fixed: the "View Dashboard" and "Manage notification settings" links in the digest email now open the correct page.
* Housekeeping: removed an unused internal database table.

= 1.0.6 =
* Compatibility: tested up to WordPress 7.1.
* Fix: the first-run guidance panel now shows its intended styling.
* Housekeeping: corrected the contributor name in the plugin readme.

= 1.0.5 =
* Documentation: full external-services disclosure for the Google Analytics connection.
* New: "Delete data on uninstall" checkbox in settings.
* Fix: debug messages no longer written to the server error log unless WP_DEBUG is on.

= 1.0.4 =
* Fixed: the Google Analytics data client library was missing from the plugin package, so connecting and running reports could fail with a fatal error. It is now bundled correctly.
* Under the hood: the bundled Google libraries were slimmed from ~170MB to ~17MB (faster install and updates) and updated to close published security advisories in HTTP/JWT dependencies.
* New: a clearer get-started panel when Google Analytics is not yet connected.

= 1.0.3 =
* New look: the Dragon design system arrives: a consistent Dragon Core header, cleaner tables, and unified status colours. Purely visual; no behaviour changes.

= 1.0.2 =
* Fix: the GA4 Property ID and Google connection are now carried safely on update (they could be lost on a deactivate then reactivate cycle).

= 1.0.1 =
* Renamed all option, hook, function and constant prefixes to the unique `dragoncontentdecay_` / `DRAGONCONTENTDECAY_` prefix. Existing settings, the Google connection and sync/digest schedules are migrated automatically on update; cached analytics data is unaffected.

= 1.0.0 =
* Initial release
* Google Analytics 4 integration
* Decay detection algorithm
* Admin dashboard
* Email digest notifications
* Post list integration

== Privacy Policy ==

Dragon Content Decay connects to Google Analytics 4 to retrieve traffic data for your content, and optionally to Google Search Console for search clicks and impressions. This requires OAuth authentication with your Google account.

**Data Accessed:**
* Page views, sessions, and traffic metrics for your site's content
* Analytics property information
* Search Console property list and per-page clicks, impressions and position (only if you enable Search Console)

**Data Storage:**
* OAuth tokens are stored locally in your WordPress database (encrypted)
* Analytics data is cached locally for performance
* No data is sent to Dragon Core or any third parties besides Google

**Third-Party Services:**
This plugin uses the [Google Analytics Data API](https://developers.google.com/analytics/devguides/reporting/data/v1) to retrieve analytics data and, if enabled, the [Google Search Console API](https://developers.google.com/webmaster-tools) to retrieve search performance data. Your use of these APIs is subject to [Google's Privacy Policy](https://policies.google.com/privacy) and [Terms of Service](https://policies.google.com/terms).

For more information, visit [Dragon Core](https://dragoncore.ltd/).

== Upgrade Notice ==

= 1.0.19 =
Disconnect no longer contacts Google when nothing is connected, and the readme lists every Google address the plugin uses.

= 1.0.17 =
Requires PHP 8.2. Stale scores of posts that stopped getting views are cleared, and views are matched to posts more precisely.

= 1.0.16 =
Uninstall deletes data only when the opt-in is clearly on.

= 1.0.15 =
Scores add up every address of a post, and subfolder installs work.

= 1.0.14 =
More reliable syncing and digests.

= 1.0.13 =
Connecting and disconnecting Google now works reliably.

= 1.0.12 =
Fixes Search Console figures being overwritten across www/non-www addresses and not matching posts on trailing-slash differences. Run a sync after updating.

= 1.0.11 =
Documentation-only update: fuller disclosure of the Google Analytics and optional Search Console connections. No behaviour changes.

= 1.0.0 =
Initial release. Set up your Google Analytics connection to start tracking content decay.
