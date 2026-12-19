=== Toocheke Companion ===
Author: LeeToo
Contributors: toocheke
Tags: webcomic, comic, webtoon, manga
Requires at least: 5.3
Tested up to: 7.2
Stable tag: 2.45
Text Domain: toocheke-companion
Donate link: https://www.patreon.com/toocheke
License: GPLv3 or later
License URI: http://www.gnu.org/licenses/gpl-3.0.html

Transform your WordPress theme into a platform for publishing your webcomics.


== Description ==

**Toocheke Companion Website:** [Toocheke Companion](https://leetoo.net/toocheke-companion/ "Toocheke Companion - Plugin for publishing your webcomic")

Looking to publish your comics or manga on your WordPress website? **Toocheke Companion** extends your WordPress theme with the ability to create, manage, and display comic and manga posts. While it works best with the **[Toocheke WordPress theme](https://www.toocheke.com/)**, it is compatible with most modern WordPress themes.

Comics published with Toocheke Companion can also be discovered through **[ComicScout](https://www.thecomicscout.com/)** — a curated discovery platform built specifically for independent comic websites designed to help readers discover new comics and drive traffic back to creators' sites.

### Key Features

- Display comics and manga in nearly any WordPress theme
- Includes shortcodes for flexible comic layouts
- Easy customization with color schemes and layout options
- **New: Dedicated Manga layout support** — organize and display manga with series, volumes, and chapters
- Responsive layout optimized for mobile and desktop
- Dual-version responsive comic support (desktop/mobile)
- Webtoon-style vertical scrolling support
- Thumbnail-based archive navigation
- Organize comics into series, chapters, collections and character/location tags
- Built-in social sharing, likes, bookmarks, and age verification
- Top ten comics based on post views
- Infinite scroll for archive display
- Bilingual/multilingual comic and manga support
- Optimize your comic images by reducing file sizes, saving server space, and improving page load times.
- Automatically share comic and manga chapter posts to Bluesky when they're published, with optional random archive re-posting for older comics. Includes card or text+image post formats, a customizable message template, and connection setup under Toocheke → Options → Bluesky.
- ⭐ **ComicScout integration** — get your comic listed on [ComicScout](https://www.thecomicscout.com/), a curated discovery platform built specifically for independent comic websites to help readers discover new comics

== Installation == 

1. Go to **Plugins > Add New** in your WordPress admin dashboard.
2. Search for **Toocheke Companion**.
3. Click **Install Now** and then **Activate**.

== Usage ==

Toocheke Companion enables you to display comics using either shortcodes or the WordPress Block Editor. Create a page or post and insert the desired block or shortcode.

### Available Shortcodes

1. **Toocheke All Series**  
   `[toocheke-all-series comics_order="ASC/DESC" link_to="series/comic"]`

2. **Toocheke All Chapters**  
   `[toocheke-all-chapters sid="####"]`

3. **Toocheke Latest Chapters**  
   `[toocheke-latest-chapters sid="####"]`

4. **Toocheke First Comic**  
   `[toocheke-first-comic]` or `[toocheke-first-comic sid="####"]`

5. **Toocheke Latest Comic**  
   `[toocheke-latest-comic]` or `[toocheke-latest-comic sid="####"]`

6. **Toocheke Latest Comics**  
   `[toocheke-latest-comics]`, `[toocheke-latest-comics sid="####"]`, `[toocheke-latest-comics limit="####"]`

7. **Toocheke Top Ten Comics**  
   `[toocheke-top-ten-comics]`

8. **Toocheke Scheduled Comics**  
   `[toocheke-scheduled-comics]`

9. **Toocheke Comic Archive**  
   `[toocheke-comic-archive]` or `[toocheke-comic-archive sid="####"]`

10. **Toocheke Collection Archive**  
    `[toocheke-collection-archive term="collection-slug"]`

11. **Toocheke Chapter Archive**  
    `[toocheke-chapter-archive term="chapter-slug"]`

12. **Toocheke Tag Archive**  
    `[toocheke-tag-archive term="comic-tag-slug"]`

13. **Toocheke Location Archive**  
    `[toocheke-location-archive term="location-slug"]`

14. **Toocheke Character Archive**  
    `[toocheke-character-archive term="character-slug"]`

15. **Toocheke Characters**  
    `[toocheke-characters]`

You can also display Manga features with the following shortcodes

1. **All Manga Series**  
    `[toocheke-all-manga-series]` or `[toocheke-all-manga-series title="Your Title Here"]`

2. **All Manga Volumes**  
    `[toocheke-all-manga-volumes]`, `[toocheke-all-manga-volumes title="Your Title Here"]`, or `[toocheke-all-manga-volumes sid="####"]` (`sid` filters to volumes belonging to a specific Manga Series ID)

3. **All Manga Chapters**  
    `[toocheke-all-manga-chapters]`, `[toocheke-all-manga-chapters title="Your Title Here"]`, `[toocheke-all-manga-chapters sid="####"]`, or `[toocheke-all-manga-chapters sid="####" vid="####"]` (`sid` filters to chapters belonging to a Manga Series ID, `vid` further filters to a specific Manga Volume ID)

4. **Popular Manga Series**  
    `[toocheke-popular-manga-series]` or `[toocheke-popular-manga-series title="Your Title Here"]`

5. **Popular Manga Volumes**  
    `[toocheke-popular-manga-volumes]` or `[toocheke-popular-manga-volumes title="Your Title Here"]`

6. **Popular Manga Chapters**  
    `[toocheke-popular-manga-chapters]` or `[toocheke-popular-manga-chapters title="Your Title Here"]`
    
7. **First Manga Series**  
    `[toocheke-first-manga-series]`

8. **Latest Manga Series**  
    `[toocheke-latest-manga-series]`

9. **First Manga Volume**  
    `[toocheke-first-manga-volume]` or `[toocheke-first-manga-volume sid="####"]`

10. **Latest Manga Volume**  
    `[toocheke-latest-manga-volume]` or `[toocheke-latest-manga-volume sid="####"]`

== Frequently Asked Questions ==

= The comic permalinks are not working. How do I fix them? =

Go to **Settings → Permalinks** and click **Save**. This will refresh your permalink settings.

= What images should I upload for ComicScout listings? =

To optimize how your comic appears on ComicScout, upload the following images when publishing a comic post:

* Comic Thumbnail – Recommended size: 1200 × 630 px. This image is used for social sharing and general previews.
* ComicScout Thumbnail – Recommended size: 1000 × 1500 px. This vertical image is used for ComicScout listings.

= My Manga Chapter updates are not appearing on ComicScout. What should I do? =

This usually means ComicScout cannot access your Manga Chapter updates.

After installing or updating the Toocheke Companion plugin, you may need to refresh your permalink settings.

To fix this:

1. Go to **Settings → Permalinks** in your WordPress dashboard.
2. Click the **Save Changes** button.

This will flush your permalink rules and allow ComicScout to correctly detect your manga chapter updates.

= Where can I get support? =

Visit [https://leetoo.net/contact/](https://leetoo.net/contact/) for assistance.


== Changelog ==

= 2.45 =
* NEW: Option to use the series slug in comic URLs (e.g. /series-slug/comic-slug) under Options > Navigation > Permalinks.

= 2.44 =
* FIX: Comic and series editor fields no longer corrupt HTML quotes on save (WordPress 7.2).

= 2.43 =
* NEW: Manga reader remembers your one-page or two-page choice.
* NEW: Manga reader shows an exit button in fullscreen mode.

= 2.42 =
* TWEAK: Updated scripts for jQuery 4 compatibility.
* Tested with WordPress 7.2.

= 2.41 =
* NEW: Added analytics dashboard widget.

= 2.40 =
* SECURITY: Improved sanitization and escaping of comic and series fields.

= 2.39 =
* SECURITY: Improved permission checks for importers to help prevent unauthorized actions.

= 2.38 =
* FIX: Bulk Upload now schedules any number of pages per day instead of stopping at 10.
* NEW: Bulk Upload shows a notice when image protection is on for scheduled comics.

= 2.37 =
* NEW: Bulk Upload lets you upload many comic pages and schedule, backdate, or save them as drafts in one go, with undo.
* FIX: Manga readers now show a spinner while a page loads and preload the next pages for faster page turns.
* FIX: The 2 pages button now works when the default is set to 1 page.

= 2.36 =
* FIX: Manga chapter and volume readers now load pages as you read, preventing crashes on long chapters.

= 2.35 =
* FIX: Scheduled comics now appear in all comic archive layouts when early access is enabled.

= 2.34 =
* FIX: Scheduled comics in the [toocheke-latest-comics] list now only appear when early access is enabled.

= 2.33 =
* FIX: Fixed the adjacent comic helper functions, which generated invalid SQL.

= 2.32 =
* NEW: Added a series filter to the Chapters admin screen.
* FIX: Scheduled comics in comic lists now link to early access comics.
* NEW: Comics locked by Patreon now show a locked thumbnail in comic lists.
* NEW: The [toocheke-latest-comics] shortcode now lists scheduled comics.
* NEW: Added an email notification option to send a comic's featured image instead of its full content.
* NEW: Webtoons import now supports all seven Webtoons languages (en, es, fr, id, de, th, zh-hant).

= 2.31 =
* NEW: Added WordPress Dashboard widgets.

= 2.30 =
* NEW: The characters list can now be filtered by series using ?sid=SERIES_ID.

= 2.29 =
* NEW: Added an option under Toocheke → Options → Discussion to restrict comments to patrons on paywalled comic posts only (Toocheke Premium). 
* NEW: The Series Information and Volume Information sections on manga templates now only display when there is information to show.

= 2.28 =
* NEW: Added ability to import comic series from Webtoons. Access it under Toocheke → Import: Webtoons.

= 2.27 =
* FIX: Fixed an edge-case duplicate-image bug that could still happen on a slow connection.
* FIX: A single image that failed to download no longer gets silently left out of an episode — it's retried automatically.
* NEW: If an image still can't be downloaded, that episode is now flagged with a "Repair" button on the import page to update with any missing images.

= 2.26 =
* FIX: Fixed a bug where importing a large Tapas episode could sometimes create duplicate images if the import was interrupted partway through and had to retry.
* NEW: Added a "Start a series over" option to the Tapas import page. If an import for a series ever goes wrong, this lets you delete that series (and all its images) with one click, so you can cleanly re-import it from scratch.

= 2.25 =
* UPDATE: Refactoring and code cleanup.

= 2.24 =
* NEW: The Tapas import now requires confirming you have the legal right to import the comics before it will start.

= 2.23 =
* NEW: Added ability to import comic series from Tapas.io. Access it under Toocheke → Import: Tapas.

= 2.22 =
* UPDATE: Changed the positioning of the Chapter list on the Manga Volume page.

= 2.21 =
* UPDATE: For the latest comic shortocode, clicking the comic image now correctly navigates to the next comic.

= 2.20 =
* UPDATE: Added an option for minimal comic navigation above the comic.
* UPDATE: Improved the performance of comic numbering sorting.
* FIX: Clicking the comic image now correctly navigates to the next comic.

= 2.19 =
* UPDATE: Added importing of comments for the Webcomic plugin
* NEW: Manga reader now uses the image's alternative text (if set in the Media Library) for the alt attribute on each page, falling back to "Page X of [Chapter/Volume Title]" when none is set — improving screen reader support.
* UPDATE: Enabled Swiper's accessibility module in the manga reader, adding page-position announcements and proper ARIA labeling for screen reader navigation.

= 2.18 =
* NEW: Added a "Preferred Image Format" option under image optimization settings, letting you force AVIF-only or WebP-only output instead of the automatic AVIF-with-WebP-fallback behavior.

= 2.17 =
* NEW: Added "Series Before Comic" and "Series After Comic" fields to the Series edit screen, letting you add custom content — ad banners, social links, promos — that displays before or after every comic in that series.

= 2.16 =
* FIX: Restored Manga slider progressbar indicator which was corrupted in bundled Swiper library.

= 2.15 =
* FIX: PHP warning in excerpt length filter when no post is in context, which could bloat error_log files over time.

= 2.14 =
* UPDATE: Overall code optmization

= 2.13 =
* FIX: Resolved a fatal error ("Traits cannot have constants") that could occur on PHP versions older than 8.2.

= 2.12 =
* SECURITY: Fixed a stored cross-site scripting vulnerability (CVE-2026-15604) where the series background color field was saved without sanitization and could be exploited by a Contributor-level account.

= 2.11 =
* NEW: Added `[toocheke-all-manga-volumes]` and `[toocheke-all-manga-chapters]` shortcodes, so you can display a grid of manga volumes or chapters anywhere on your site, with optional filtering by series (and by volume, for chapters).
* UPDATE: General security and code-quality improvements throughout the plugin — safer handling of displayed content, more consistent data validation on saved settings, and translation-readiness cleanup.

= 2.10 =
* UPDATE: Changed layout for email subscription form

= 2.9 =
* NEW: Added thumbnail list related options for the comic archive page.

= 2.8 =
* UPDATE: Email notifications for Patreon-locked posts (**Premium only**) no longer include the post's content.
* NEW: Added a Permalinks tab under Navigation, letting you customize the URL slugs used for comics, series, manga, and their taxonomies.

= 2.7 =
* UPDATE: Added filtering options for Bluesky posts — choose exactly which series, collections, chapters, manga series, or manga volumes get auto-posted or included in random archive re-posts.
* UPDATE: Reorganized the Options menu with new sub-tabs for a cleaner, faster experience, especially on pages with lots of settings.

= 2.6 =
* UPDATE: Added comic's blog post to the content of the email.
* NEW: Added placeholders for Bluesky post.

= 2.5 =
* NEW: Added Email notification feature (**Premium only**). 

= 2.4 =
* FIX: Bluesky posts for comics assigned to a series now include the series ID in the link.
* FIX: Reduced server load from the /random/ comic URL (used as a compatibility fallback for non-Toocheke themes).

= 2.3 =
* NEW: Automatically share comic and manga chapter posts to Bluesky when they're published, with optional random archive re-posting for older comics. Includes card or text+image post formats, a customizable message template, and connection setup under Toocheke → Options → Bluesky.
* NEW: Streamlined the options page navigation on smaller screens — the tab row now automatically collapses into a menu button once there are too many tabs to fit, instead of wrapping awkwardly.

= 2.2 =
* FIX: Optimized hiding of meta fields on comic posts.

= 2.1 =
* FIX: Resolved an issue where readers browsing many comics in one session could eventually see "431 Request Header Fields Too Large" errors.
* NEW - Comic Chapters Dropdown template part now supports linking chapters to their archive page
* PERFORMANCE: The "all chapters" shortcode no longer fetches every comic ID in a series (or site-wide) on every page view. That list is now cached and only recomputed when a comic is actually added, edited, trashed, restored, or deleted -- which matters most for sites with a large back catalog of comics.

= 2.0 =
* The plugin's code has been substantially refactored and reorganized for long-term maintainability and performance. This is an internal change only -- existing settings, shortcodes, and behavior are unchanged. Highlights: repetitive code was consolidated into shared functions, admin-only features no longer load on every front-end page view (improving front-end performance), and the codebase was reorganized into smaller, clearly-named files grouped by feature area. A few small bugs were also fixed along the way.
* FIX: Using Quick Edit on a Collection, Chapter, or Character term was deleting its image. This was a long-standing bug, Quick Edit was stripping out saved image. This is now resolved.

= 1.222 =
* NEW: Helpful tip boxes (shown above image upload fields for Comics, Series, and ComicScout settings) can now be dismissed with one click and will stay hidden for that user going forward.
* IMPROVED: When Bilingual Display is turned off in Options > Language, the extra second-language fields no longer appear when adding or editing a comic, keeping the editor screen cleaner.
* IMPROVED: When the two-version (Desktop/Mobile) comic layout option is turned off in Options > Display, the extra Desktop Comic Editor fields no longer appear when adding or editing a comic.
* FIX - Corrected thumbnail grid layouts (used by Chapters, Series, Collections, etc.) so columns are evenly sized instead of stretching unevenly when image dimensions varied slightly.
* NEW: Added "Chapter Navigation" and "Collection Navigation" sections (Options > Navigation) with options to link chapter and collection thumbnails to their archive page instead of the first/latest comic.
* IMPROVED: The `[toocheke-all-chapters]` and `[toocheke-latest-chapters]` shortcodes were also updated to respect the new Chapter Navigation option (there's no equivalent shortcode for collections).

= 1.221 =
* FIX: Resolved an issue where activating Toocheke Companion caused WordPress core admin menu items (such as Comments) to disappear. Core WordPress menus are now fully preserved regardless of the Toocheke menu ordering.
* IMPROVED: Hub pages for Comics, Series, Manga Series and the Toocheke Dashboard are now built directly into the plugin, removing the dependency on external hub template files. This makes the plugin more self-contained and easier to maintain.

= 1.220 =
* NEW: Added top-level menus for Toocheke Premium

= 1.219 =
* FIX: Resolved an issue where other plugins could interrupt the Toocheke admin menus, causing them to appear out of order in the WordPress sidebar. Toocheke menus now always appear grouped together directly below the Dashboard, regardless of what other plugins are installed.

= 1.218 =
* FIX: Resolved an issue where clicking on taxonomy pages (Collections, Chapters, Tags, Locations, Characters under Comics and Genres, Tags under Series) was incorrectly expanding the Toocheke menu instead of keeping the correct parent menu open and highlighted.

= 1.217 =
* IMPROVED: Streamlined the WordPress admin menu — Comics, Series, Manga Series, Manga Volumes, and Manga Chapters now each have their own dedicated top-level menu, making it faster to navigate between content types without extra clicks.
* NEW: Added admin list filters for Comics — filter by series, collections, chapters, tags, locations, and characters directly from the All Comics screen.
* NEW: Added admin list filters for Manga Series — filter by genre and publisher from the All Manga Series screen.
* NEW: Added admin list filters for Manga Volumes — filter by manga series from the All Manga Volumes screen.
* NEW: Added admin list filters for Manga Chapters — filter by manga series and manga volume from the All Manga Chapters screen.

= 1.216 =
* UPDATE: Add sort by series filter in all comics page in the WordPress dashboard

= 1.215 =
* FIX: Genre and publisher tag links now automatically apply filters when clicked, eliminating the need to manually click the Filter button after selecting from a tag.
* IMPROVED: Filter state is now preserved in the URL, making filtered manga series views shareable and bookmarkable.

= 1.214 =
* NEW: Added a per-series Comic Ordering override metabox on the Series post type. 
  When set, this overrides the global "How would you like to order your comics?" 
  option for that specific series. Leave set to "Use Global Setting" to inherit 
  the default ordering.
* NEW: Added a manga series-specific feed (`/manga_series/{series-slug}/feed/`) that shows chapters from just that manga series, including images, thumbnails, and creator notes.
  
  = 1.213 =
* FIX: Chapters in the All Chapters shortcode are now correctly ordered by their chapter order number.

= 1.212 =
* NEW: Comic links in feeds now include a series reference, so readers open comics in the correct series.
* NEW: Added a series-specific feed (`/series/{series-slug}/feed/`) that shows updates from just that series, including images, thumbnails, and creator notes.

= 1.211 =
* FIX: Resolved an issue where RTL manga reader could not be swiped past the second page on mobile devices.

= 1.210 =
* IMPROVEMENT: Enhanced image optimization for better performance.
* FIX: Resolved an issue with image protection not working as expected.

= 1.209 =
* NEW: Added an **Image Optimization on Upload** option that converts uploaded images to AVIF when supported, or WebP as a fallback, reducing file sizes, saving server space, and improving page load times.

= 1.208 =
* NEW: Added a **Default ComicScout Social Share Image** setting for defining a fallback image used when ComicScout promotes comic updates and no post-specific image is provided.

= 1.207 =
* NEW: Added a **ComicScout Social Share Image** field for comic posts, allowing creators to define the image used when ComicScout promotes comic updates on social media.
* UPDATE: Enhanced the comic RSS feed with ComicScout discovery thumbnails, social share images, and additional image metadata.

= 1.206 =
* NEW: Added a ComicScout Thumbnail Image field for comic posts, allowing creators to upload a vertical thumbnail optimized for ComicScout listings (recommended 1000×1500).
* UPDATE: Improved the comic RSS feed to include both the featured image and ComicScout Thumbnail Image

= 1.205 =
* UPDATE: Thumbnails now have a fixed size, regardless of the original image dimensions. This ensures consistency in layout across your site.
* NEW: Added an option to include featured images as enclosures in RSS feeds

= 1.204 =
* UPDATE: Added image protection option for comics scheduled in the future.

= 1.203 =
* UPDATE: Updated series archive layouts so comic navigation is now restricted to the current series.
* NEW: Added two new archive layout options for collections.

= 1.202 =
* UPDATE: Enabled navigation within a collection when using the [toocheke-collection-archive] shortcode

= 1.201 =
* NEW: Added shortcodes to display first and latest Manga Series:
  * [toocheke-first-manga-series]
  * [toocheke-latest-manga-series]
* NEW: Added shortcodes to display first and latest Manga Volume:
  * [toocheke-first-manga-volume]
  * [toocheke-latest-manga-volume]
* FIX: Resolved layout issues affecting the Manga Series grid display.

= 1.200 =
* UPDATE: Added infinite scroll support for manga series.

= 1.199 =
* UPDATE: Added loading functionality for manga filtering

= 1.198 =
* FIX: Mobile layout for manga series filter

= 1.197 =
* NEW: Image protection for comic posts (prevents direct access and hotlinking). Enable via Toocheke → Options → Images.

= 1.196 =
* NEW: Added optional `title` attribute to manga archive shortcodes. Section headings can now be overridden via shortcode while still falling back to Customizer settings.

= 1.195 =
* SECURITY: Fixed Cross-Site Scripting (XSS) vulnerability in Patreon Level functionality. Added input sanitization and output escaping to prevent malicious code injection. Thanks to the security researchers for responsible disclosure.

= 1.194 =
* FIX: Resolved comic navigation for collections when using non-Toocheke themes.

= 1.193 =
* UPDATE: Added support for social sharing buttons when using non-Toocheke themes.

= 1.192 =
* FIX: Improved handling of Series IDs in chapter navigation buttons.
* FIX: Added additional bot-detection safeguards to prevent automated crawling from inflating like counts.

= 1.191 =
* UPDATE: Comic blog post fields now support embedded YouTube videos with secure iframe handling

= 1.190 =
* UPDATE: Added the ability to set "Buy Comic" pricing directly on individual comic posts, in addition to the existing global pricing options. This allows per-comic pricing. **Premium only**.

= 1.189 =
* UPDATE: Confirmed compatibility with WordPress 6.9.

= 1.188 =
* UPDATE: Added support for right-to-left (RTL) reading, enabling proper layout for languages such as Japanese.

= 1.187 =
* FIX: Resolved an issue where the comic list was not displaying correctly.

= 1.186 =
* UPDATE: Added option to set the default manga page view (single page or two-page spread).

= 1.185 =
* NEW. Added zoom functionality for a better manga reading experience on mobile devices. Now you can easily zoom in and out for improved readability and navigation.
* UPDATE. Made strings on manga-related pages translatable, enabling better localization support for different languages.

= 1.184 =
* FIX. Minor styling and performance improvements.

= 1.183 =
* NEW. Added full Manga layout support, including dedicated series, volume, and chapter pages and support for Patreon and ChamaWP.
* FIX. Minor styling and performance improvements.

= 1.181 =
* UPDATE. Added option to decide whether to always show comic navigation buttons, even if there isn’t a first, previous, next, or last comic available.

= 1.180 =
* UPDATE. Added shortcode support for displaying the current year.

= 1.179 =
* UPDATE: Enhanced the Webcomic plugin import process — comics are now only assigned to a series when multiple series/collections exist, preventing unnecessary series assignment for comics that may disrupt comic navigation.

= 1.178 =
* NEW: Added ability to import comics from the Webcomic plugin

= 1.177 =
* FIX: Alt hover effect for desktop version of comic

= 1.176 =
* FIX: Fixed an issue where the alt hover effect was not being applied correctly.

= 1.175 =
* FIX: Resolved alt hover issue not working on 3rd party themes.

= 1.174 =
* ENHANCEMENT: Introduced full Gutenberg block editor support.
* Added 15 custom blocks for displaying series, chapters, comic posts, characters, archives, and more.

= 1.173 =
* UPDATE. Added support for blocks

= 1.172 =
* UPDATE. Enhanced like feature with bot check

= 1.171 =
* FIX. Authors could not add comic posts. Added capability support for authors.

= 1.170 =
* UPDATE. Added support for hover text.

= 1.169 =
* UPDATE. Added support for sponsoring a comic.

= 1.168 =
* UPDATE. Added shortcodes for displaying comic taxonomy archives.

= 1.167 =
* FIX. Security fix for saving editor meta fields for comics

= 1.166 =
* UPDATE. Added option to scroll past header when navigating through comic posts
* UPDATE. Added option to consolidate comic posts and regular blog posts into main feed.

= 1.165 =
* UPDATE. Replaced Twitter icon with X icon for the social sharing button.

= 1.164 =
* FIX. Removed content display for age verification popup

= 1.163 =
* FIX. Reset of comic post variable from traditional navigation buttons to prevent chapters navigation conflict

= 1.162 =
* FIX. Layout issues for comic archive shortcode

= 1.161 =
* FIX. Display of comic archive

= 1.160 =
* FIX. Formatting of paragraphs in comic blog post.

= 1.159 =
* UPDATE. Added age verification support for individual comics and series.

= 1.158 =
* FIX. Paragraph spacing for Rich text editors.

= 1.157 =
* UPDATE. Expanded the default search results to include comic posts.

= 1.156 =
* UPDATE. Added "limit" option for the latest comics shortcode.

= 1.155 =
* UPDATE. Replaced sharing button images with fontawesome icons.

= 1.154 =
* FIX. toocheke-latest-comic shortcode - comments and blog posts were not being displayed. Post conflict with chapter dropdown.

= 1.153 =
* UPDATE. WhatsApp and LinkedIn social media share buttons

= 1.152 =
* UPDATE. Bluesky and threads social media share buttons

= 1.151 =
* UPDATE. Add short code link parameter for "toocheke-all-series"

= 1.150 =
* FIX. Warning messages for sorting comics

= 1.149 =
* FIX. Kofi link for support links.

= 1.148 =
* UPDATE. Added sidebar override for series.

= 1.147 =
* FIX. Paging for all chapters shortcode.

= 1.146 =
* FIX. Bug in sort function for comics.

= 1.145 =
* FIX. Ordering of likes and views in comics admin.

= 1.144 =
* UPDATE. Added series filtering to chapters shortcode

= 1.143 =
* FIX. Chapters navigation

= 1.142 =
* UPDATE. Added comic archive navigation button

= 1.141 =
* FIX. Getting the correct URL for the comic page for social medial sharing

= 1.140 =
* UPDATE. Added support buttons

= 1.139 =
* UPDATE. Added yearly archive options

= 1.138 =
* FIX. Import error for comics

= 1.137 =
* FIX. Import error for comics

= 1.136 =
* UPDATE. Optimized import process for Comic Easel

= 1.135 =
* UPDATE. Transcript meta

= 1.134 =
* UPDATE. Added transcript field

= 1.133 =
* UPDATE. Add parameter for ordering comics for the "toocheke-all-series" shortcode

= 1.132 =
* UPDATE. Added locations/tags/characters to import process from Comic Easel. Optimized process for importing from Comic Easel

= 1.131 =
* FIX. Displaying comments on the latest comic shortcode.

= 1.130 =
* FIX. Adding option to delete audio file(for Premium only).

= 1.129 =
* UPDATE. Changed function for handling random comic navigation.

= 1.128 =
* FIX. Handling cacheing for random comic navigation.

= 1.127 =
* UPDATE. Added meta data for comic's blog post.

= 1.126 =
* UPDATE. Fixed layout for comic's blog post.

= 1.125 =
* UPDATE. Displaying comic's blog post irrespective of theme.

= 1.124 =
* UPDATE. Added display of analytics (views,comments,likes) irrespective of theme.

= 1.123 =
* FIX. Counting comic post views irrespective of theme.

= 1.122 =
* FIX. Added a workaround to handle age verification with caching enabled.

= 1.121 =
* UPDATE. Added option to setup commenting behind a paywall.

= 1.120 =
* FIX. Handling of age verification with cache plugin installed.

= 1.119 =
* ADDITION. Archive options for displaying archives segmented by series

= 1.118 =
* ADDITION. Archive options for displaying archives segmented by chapters

= 1.117 =
* UPDATE. Option to support navigation to future comic posts(Premium only).

= 1.116 =
* UPDATE. Option to choose which series is displayed on the home page of a traditional layout.

= 1.115 =
* UPDATE. Added option for buying original art and print copies of a comic(Premium only).

= 1.114 =
* FIX. Add check for posted custom fields.

= 1.113 =
* Fixed saving of empty comic custom fields

= 1.112 =
* Fixed ordering of comic characters

= 1.111 =
* Updated copy link url

= 1.110 =
* Updated code for copy link

= 1.109 =
* Added shortcode support for ordering characters

= 1.108 =
* Added ordering for characters.

= 1.107 =
* Added scheduled comics shortcode.

= 1.106 =
* Updated name of enqueued font awesome font to prevent conflict

= 1.105 =
* Removed deprecated get_page_by_title().

= 1.104 =
* Fixed chapter navigation

= 1.103 =
* Added missing files.

= 1.102 =
* Fixed chapter navigation error.

= 1.101 =
* Added option to disable keyboard navigation.

= 1.100 =
* Changed description on ordering option.

= 1.99 =
* Added support for chapter navigation

= 1.98 =
* Added option for displaying comic's blog post on webtoon layouts.

= 1.97 =
* Fixed bulk edit of Patreon level.

= 1.96 =
* Fixed shortcodes parameters.

= 1.95 =
* Thumbnail archive fix.

= 1.94 =
* Fix for comic navigation for latest comic shortcode.

= 1.93 =
* Added shortcode support for series navigation.

= 1.92 =
* Added shortcode for displaying first comic.

= 1.91 =
* WordPress update compatibility.

= 1.90 =
* Fixed call to function error.

= 1.89 =
* Added  mobile device image option for series posts

= 1.88 =
* Renaming of functions

= 1.87 =
* Added support for displaying comic posts in any theme.

= 1.86 =
* Added taxonomy cloud support for Comic tags, locations & characters.

= 1.85 =
* Added ordering option for Collections

= 1.84 =
* Handling empty string for audio metabox

= 1.83 =
* Added ordering option for the comic slider navigation.

= 1.82 =
* Infinite scroll of comic archive on home page.

= 1.81 =
* Added notice for ComicPress to Comic Easel migration.

= 1.80 =
* Added support for post views.

= 1.79 =
* Added option to enable blog post listing on series landing page.

= 1.78 =
* Added option to allow discussion on comic posts on the home page.
* Streamlined option menu by adding tabs.

= 1.77 =
* Update to functionality for clicking to the next comic.

= 1.76 =
* Added support for navigating to the next comic on clicking a comic's image

= 1.75 =
* Support for background image on series page template
* Support for background color on series page template

= 1.74 =
* Add publicize support on comic posts for JetPack

= 1.73 =
* Setting the first comic order for chapter links

= 1.72 =
* Ordering of comic series

= 1.71 =
* Fixed bookmark nav function

= 1.70 =
* Copy update on options page

= 1.69 =
* Added support for comic navigation buttons above the comic(traditional layouts)
* Added bookmark menu item for navigation bar

= 1.68 =
* Fixed missing toocheke_image_click_message function

= 1.67 =
* Added support for bilingual comic

= 1.66 =
* Updated hide/display blog feature

= 1.65 =
* Added option to hide or display blog posts

= 1.64 =
* Added support for keyboard navigation of comics

= 1.63 =
* Fixed thumbnail image column in admin

= 1.62 =
* Added option to display/hide comic analytics
* Added featured image column
* Added likes feature

= 1.61 =
* Fixed Comic Archive Layout option dropdown

= 1.60 =
* Add feature to allow for disabling of the click to enlarge image on comic images.

= 1.59 =
* Fixed age verification bug.

= 1.58 =
* Changed image link filtering to comic pages only.

= 1.57 =
* Support for editing patreon in bulk.
* Removing image link from comic images.

= 1.56 =
* Age verification for NSFW comics.

= 1.55 =
* Added option to display list of all comics on multiple series home page.

= 1.54 =
* Support for custom social buttons
* Ability to hide/show random button

= 1.53 =
* Fixed comic's blog post editor to allow for paragraphs.

= 1.52 =
* Changed positioning of desktop comic and blog editor fields

= 1.51 =
* Adding series to quick and bulk edit

= 1.50 =
* Removed comic paragraph

= 1.49 =
* Added support for swipe navigation like Instagram

= 1.48 =
* Updated comments form

= 1.47 =
* Updated icons

= 1.46 =
* Fixed comments URL

= 1.45 =
* Making menu visible to editor roles

= 1.44 =
* Added new files

= 1.43 =
* Added series feature
* Centralized all Toocheke menus under one main menu

= 1.42 =
* Changed input type for chapter order

= 1.41 =
* Validation of collections and chapters

= 1.40 =
* Removed old navigation icons

= 1.39 =
* Changed default image for comic navigation

= 1.38 =
* Setting default comic navigation option

= 1.37 =
* Added media js

= 1.36 =
* Added functionality for changing comic navigation

= 1.35 =
* Updated icon

= 1.34 =
* Updated icon

= 1.33 =
* Updated icon

= 1.32 =
* Fixed resources path

= 1.31 =
* Added some plugin options
* Consolidated option pages into one
* Added plugin icon

= 1.30 =
* Fixed enqueue character image script bug

= 1.29 =
* Updated enqueue character image script

= 1.28 =
* Fixed character image bug

= 1.27 =
* Added character image

= 1.26 =
* Added character page

= 1.25 =
* Changed description field to WYSIWYG taxonomy
* Added comic sorting option

= 1.24 =
* Fixed audio save bug

= 1.23 =
* Added audio to comic post type.

= 1.22 =
* Comic Blog Editor

= 1.21 =
* Comic Easel bulk import - fixed variable declaration.

= 1.20 =
* Comic Easel bulk import - fixed SQL query.

= 1.19 =
* Comic Easel bulk import - switched from WP function to SQL query.

= 1.18 =
* Fixed Comic Easel bulk import.

= 1.17 =
* Updated Comic Easel fixed bulk import.

= 1.16 =
* Updated Comic Easel import functionality incase it fails during bulk import.

= 1.15 =
* Updated Comic Easel import functionality

= 1.14 =
* Added option for adding a blog post within the comic

= 1.13 =
* Added option for two versions of the comic on each post

= 1.12 =
* Fixed saving bug for collections and chapters

= 1.11 =
* Added comic collections taxonomy

= 1.10 =
* Added social share sub-menu to comics main menu

= 1.9 =
* Added instructions for comic easel import

= 1.8 =
* Fix imported comic layout

= 1.7 =
* Added import for comic easel

= 1.6 =
* Updated post type for comic

= 1.5 =
* Changed post type for comic

= 1.4 =
* Added default image settings
* Updating comic number

= 1.3 =
* Added social sharing for comic pages

= 1.2 =
* Bug fix for toocheke_rewrite_flush

== Licenses & Credits ==

* Font Awesome Free 7.3.1 by @fontawesome is licensed under (Icons: CC BY 4.0, Fonts: SIL OFL 1.1, Code: MIT License) https://fontawesome.com/license/free
* Gamajo_Template_Loader by Gary Jones licensed to use under the GPL-2.0 and later license (https://github.com/GaryJones/Gamajo-Template-Loader)
* jQuery Fullscreen 0.6.0 Copyright (c) 2016 Vladimir Zhuravlev are licensed under MIT (https://github.com/private-face/jquery.fullscreen/blob/master/LICENSE)
* Swiper 11.2.10 Copyright 2014-2025 Vladimir Kharlampidi are licensed under MIT (https://github.com/nolimits4web/swiper/blob/master/LICENSE)



