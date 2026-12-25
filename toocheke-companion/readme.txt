=== Toocheke Companion ===
Author: LeeToo
Contributors: toocheke
Tags: webcomic, comic, webtoon, manga
Requires at least: 5.8
Tested up to: 7.2
Stable tag: 2.48
Text Domain: toocheke-companion
Donate link: https://www.patreon.com/toocheke
License: GPLv3 or later
License URI: http://www.gnu.org/licenses/gpl-3.0.html

Publish webcomics, webtoons and manga on WordPress with almost any modern theme.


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
- Panel-by-panel reading for comics and manga chapters, with a built-in panel editor and auto-detect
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

Toocheke Companion lets you add comic and manga chapter features to any page or post, using either shortcodes or the WordPress Block Editor.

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

16. **All Manga Series**  
    `[toocheke-all-manga-series]` or `[toocheke-all-manga-series title="Your Title Here"]`

17. **All Manga Volumes**  
    `[toocheke-all-manga-volumes]`, `[toocheke-all-manga-volumes title="Your Title Here"]`, or `[toocheke-all-manga-volumes sid="####"]` (`sid` filters to volumes belonging to a specific Manga Series ID)

18. **All Manga Chapters**  
    `[toocheke-all-manga-chapters]`, `[toocheke-all-manga-chapters title="Your Title Here"]`, `[toocheke-all-manga-chapters sid="####"]`, or `[toocheke-all-manga-chapters sid="####" vid="####"]` (`sid` filters to chapters belonging to a Manga Series ID, `vid` further filters to a specific Manga Volume ID)

19. **Popular Manga Series**  
    `[toocheke-popular-manga-series]` or `[toocheke-popular-manga-series title="Your Title Here"]`

20. **Popular Manga Volumes**  
    `[toocheke-popular-manga-volumes]` or `[toocheke-popular-manga-volumes title="Your Title Here"]`

21. **Popular Manga Chapters**  
    `[toocheke-popular-manga-chapters]` or `[toocheke-popular-manga-chapters title="Your Title Here"]`
    
22. **First Manga Series**  
    `[toocheke-first-manga-series]`

23. **Latest Manga Series**  
    `[toocheke-latest-manga-series]`

24. **First Manga Volume**  
    `[toocheke-first-manga-volume]` or `[toocheke-first-manga-volume sid="####"]`

25. **Latest Manga Volume**  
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

= 2.48 =
* NEW: Panel-by-panel reading for comics and manga chapters, with a panel editor. Turn it on by going to Toocheke → Options → Images.

For older versions, see the [full changelog](https://plugins.svn.wordpress.org/toocheke-companion/trunk/changelog.txt).

== Licenses & Credits ==

* Font Awesome Free 7.3.1 by @fontawesome is licensed under (Icons: CC BY 4.0, Fonts: SIL OFL 1.1, Code: MIT License) https://fontawesome.com/license/free
* Gamajo_Template_Loader by Gary Jones licensed to use under the GPL-2.0 and later license (https://github.com/GaryJones/Gamajo-Template-Loader)
* jQuery Fullscreen 0.6.0 Copyright (c) 2016 Vladimir Zhuravlev are licensed under MIT (https://github.com/private-face/jquery.fullscreen/blob/master/LICENSE)
* Swiper 11.2.10 Copyright 2014-2025 Vladimir Kharlampidi are licensed under MIT (https://github.com/nolimits4web/swiper/blob/master/LICENSE)



