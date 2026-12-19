<?php
/**
 * Toocheke Companion — Custom Permalink Slugs.
 *
 * Lets the site owner change the URL slug used for each of Toocheke
 * Companion's post types and taxonomies (Series, Comic, Manga Series,
 * Manga Volume, Manga Chapter, Genres, Series Tags, Collections, Chapters,
 * Manga Genre, Manga Publisher) from Toocheke > Options > Navigation >
 * Permalinks.
 *
 * Each submitted value is sanitized, and rejected (falling back to
 * whatever was previously saved, or the default) if it's empty,
 * duplicates another one of these 11 fields, matches a WordPress-
 * reserved term, or collides with another registered post type/
 * taxonomy — a bad slug should never take the site offline.
 *
 * Actual slug resolution happens via toocheke_permalinks_get_slug(),
 * called from class-toocheke-companion-cpt-taxonomy.php with each
 * former hardcoded slug as its default, so a site that never visits
 * this tab sees no change in behavior.
 */

if (! defined('ABSPATH')) {
    exit;
}

trait Toocheke_Companion_Permalinks
{
    // Computed once per request and reused across all 11 fields'
    // sanitize callbacks, since they all need the same cross-field view.
    private $toocheke_permalinks_conflict_cache = null;

    public function toocheke_permalinks_register_hooks()
    {
        // Deferred, one-time flush — see toocheke_permalinks_maybe_flush_rewrite_rules().
        add_action('admin_init', [$this, 'toocheke_permalinks_maybe_flush_rewrite_rules']);

        add_action('init', [$this, 'toocheke_permalinks_register_series_rewrite'], 20);
        add_filter('query_vars', [$this, 'toocheke_permalinks_add_query_var']);
        add_filter('request', [$this, 'toocheke_permalinks_filter_request']);
        add_filter('post_type_link', [$this, 'toocheke_permalinks_filter_comic_link'], 10, 4);
        add_action('template_redirect', [$this, 'toocheke_permalinks_redirect_comic'], 1);
        add_action('transition_post_status', [$this, 'toocheke_permalinks_series_status_changed'], 10, 3);
        add_action('deleted_post', [$this, 'toocheke_permalinks_series_deleted'], 10, 2);
    }

    private function toocheke_permalinks_series_in_url_enabled()
    {
        return (bool) get_option('toocheke-permalink-series-in-url', 0) && (bool) get_option('permalink_structure');
    }

    private function toocheke_permalinks_collect_series()
    {
        $eligible = [];
        $skipped  = [];
        $blocked  = $this->toocheke_permalinks_get_blocked_series_slugs();
        $ids      = get_posts([
            'post_type'      => 'series',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'orderby'        => 'ID',
            'order'          => 'ASC',
            'no_found_rows'  => true,
        ]);

        foreach ($ids as $id) {
            $slug = (string) get_post_field('post_name', $id);
            if ('' === $slug) {
                continue;
            }
            if (in_array($slug, $blocked, true) || in_array($slug, $eligible, true)) {
                $skipped[$id] = $slug;
                continue;
            }
            $eligible[$id] = $slug;
        }

        return ['eligible' => $eligible, 'skipped' => $skipped];
    }

    private function toocheke_permalinks_get_blocked_series_slugs()
    {
        $blocked = $this->toocheke_permalinks_get_reserved_slugs();

        foreach ($this->toocheke_permalinks_get_field_definitions() as $key => $def) {
            $blocked[] = $this->toocheke_permalinks_get_slug($key, $def['default']);
        }

        $blocked = array_merge($blocked, array_keys(get_post_types()), array_keys(get_taxonomies()));

        foreach (get_post_types([], 'objects') as $type) {
            if (is_array($type->rewrite) && ! empty($type->rewrite['slug'])) {
                $blocked[] = strtok(trim($type->rewrite['slug'], '/'), '/');
            }
        }
        foreach (get_taxonomies([], 'objects') as $tax) {
            if (is_array($tax->rewrite) && ! empty($tax->rewrite['slug'])) {
                $blocked[] = strtok(trim($tax->rewrite['slug'], '/'), '/');
            }
        }

        return array_values(array_unique(array_filter($blocked)));
    }

    private function toocheke_permalinks_get_series_map()
    {
        $map = get_option('toocheke_permalinks_series_map', []);
        return is_array($map) ? $map : [];
    }

    private function toocheke_permalinks_refresh_series_map()
    {
        $collected = $this->toocheke_permalinks_collect_series();

        if ($collected['eligible'] !== $this->toocheke_permalinks_get_series_map()) {
            update_option('toocheke_permalinks_series_map', $collected['eligible']);
            update_option('toocheke_permalinks_flush_needed', 1);
        }
    }

    public function toocheke_permalinks_series_status_changed($new_status, $old_status, $post)
    {
        if ($post && 'series' === $post->post_type && $this->toocheke_permalinks_series_in_url_enabled()) {
            $this->toocheke_permalinks_refresh_series_map();
        }
    }

    public function toocheke_permalinks_series_deleted($post_id, $post = null)
    {
        $post = $post ? $post : get_post($post_id);
        if ($post && 'series' === $post->post_type && $this->toocheke_permalinks_series_in_url_enabled()) {
            $this->toocheke_permalinks_refresh_series_map();
        }
    }

    private function toocheke_permalinks_find_comic($slug)
    {
        $found = get_posts([
            'post_type'      => 'comic',
            'post_status'    => 'any',
            'name'           => $slug,
            'posts_per_page' => 1,
            'no_found_rows'  => true,
        ]);

        return $found ? $found[0] : null;
    }

    public function toocheke_permalinks_add_query_var($vars)
    {
        $vars[] = 'toocheke_series_slug';
        return $vars;
    }

    public function toocheke_permalinks_register_series_rewrite()
    {
        if (! $this->toocheke_permalinks_series_in_url_enabled()) {
            return;
        }

        $slugs = array_values($this->toocheke_permalinks_get_series_map());
        if (! $slugs) {
            return;
        }

        $series = '(' . implode('|', array_map(function ($slug) {
            return preg_quote($slug, '#');
        }, $slugs)) . ')';
        $query  = 'index.php?comic=$matches[2]&toocheke_series_slug=$matches[1]';

        add_rewrite_rule('^' . $series . '/([^/]+)/comment-page-([0-9]{1,})/?$', $query . '&cpage=$matches[3]', 'top');
        add_rewrite_rule('^' . $series . '/([^/]+)/(feed|rdf|rss|rss2|atom)/?$', $query . '&feed=$matches[3]', 'top');
        add_rewrite_rule('^' . $series . '/([^/]+)(?:/([0-9]+))?/?$', $query . '&page=$matches[3]', 'top');
    }

    public function toocheke_permalinks_filter_request($query_vars)
    {
        if (empty($query_vars['toocheke_series_slug']) || empty($query_vars['comic'])) {
            return $query_vars;
        }

        if ($this->toocheke_permalinks_find_comic($query_vars['comic'])) {
            return $query_vars;
        }

        $path = $query_vars['toocheke_series_slug'] . '/' . $query_vars['comic'];
        unset($query_vars['comic'], $query_vars['toocheke_series_slug'], $query_vars['post_type'], $query_vars['name']);
        $query_vars['pagename'] = $path;

        return $query_vars;
    }

    public function toocheke_permalinks_filter_comic_link($post_link, $post, $leavename = false, $sample = false)
    {
        global $wp_rewrite;

        if (! $post || 'comic' !== $post->post_type || ! $post->post_parent || false !== strpos($post_link, '?') || ! $this->toocheke_permalinks_series_in_url_enabled()) {
            return $post_link;
        }

        $map = $this->toocheke_permalinks_get_series_map();
        if (empty($map[$post->post_parent])) {
            return $post_link;
        }

        $name = $leavename ? '%comic%' : $post->post_name;

        return home_url(user_trailingslashit($wp_rewrite->root . $map[$post->post_parent] . '/' . $name));
    }

    public function toocheke_permalinks_redirect_comic()
    {
        global $wp;

        if (! $this->toocheke_permalinks_series_in_url_enabled() || is_feed() || is_embed() || is_preview() || get_query_var('p') || get_query_var('cpage')) {
            return;
        }

        if (is_404()) {
            $parts = explode('/', trim((string) $wp->request, '/'));
            if (2 !== count($parts)) {
                return;
            }
            $comic = $this->toocheke_permalinks_find_comic($parts[1]);
            if ($comic && 'publish' === $comic->post_status && ! empty($this->toocheke_permalinks_get_series_map()[$comic->post_parent])) {
                $target = get_permalink($comic);
                if ($target) {
                    wp_safe_redirect($target, 301);
                    exit;
                }
            }
            return;
        }

        if (! is_singular('comic')) {
            return;
        }

        $comic = get_queried_object();
        $map   = $this->toocheke_permalinks_get_series_map();
        $want  = ($comic && ! empty($map[$comic->post_parent])) ? $map[$comic->post_parent] : '';

        if ($want === (string) get_query_var('toocheke_series_slug')) {
            return;
        }

        $target = get_permalink($comic);
        if (! $target || false !== strpos($target, '?')) {
            return;
        }

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $args = map_deep(wp_unslash($_GET), 'sanitize_text_field');
        wp_safe_redirect($args ? add_query_arg($args, $target) : $target, 301);
        exit;
    }

    // Single source of truth for all 11 customizable slugs — label and
    // default (each default matches the former hardcoded slug in
    // class-toocheke-companion-cpt-taxonomy.php).
    private function toocheke_permalinks_get_field_definitions()
    {
        return [
            'series'          => ['label' => __('Series', 'toocheke-companion'), 'default' => 'series'],
            'comic'           => ['label' => __('Comic', 'toocheke-companion'), 'default' => 'comic'],
            'manga_series'    => ['label' => __('Manga Series', 'toocheke-companion'), 'default' => 'manga_series'],
            'manga_volume'    => ['label' => __('Manga Volume', 'toocheke-companion'), 'default' => 'manga_volume'],
            'manga_chapter'   => ['label' => __('Manga Chapter', 'toocheke-companion'), 'default' => 'manga'],
            'genres'          => ['label' => __('Genres (Series taxonomy)', 'toocheke-companion'), 'default' => 'genre'],
            'series_tags'     => ['label' => __('Series Tags', 'toocheke-companion'), 'default' => 'series-tag'],
            'collections'     => ['label' => __('Collections', 'toocheke-companion'), 'default' => 'collection'],
            'chapters'        => ['label' => __('Chapters', 'toocheke-companion'), 'default' => 'chapter'],
            'manga_genre'     => ['label' => __('Manga Genre', 'toocheke-companion'), 'default' => 'manga-genre'],
            'manga_publisher' => ['label' => __('Manga Publisher', 'toocheke-companion'), 'default' => 'manga-publisher'],
        ];
    }

    // The one place any CPT/taxonomy registration should get one of
    // these slugs from — never a bare get_option() — so it always
    // falls back to something valid even if the option is empty.
    public function toocheke_permalinks_get_slug($key, $default)
    {
        $value = sanitize_title(get_option("toocheke-permalink-{$key}", $default));
        return ('' !== $value) ? $value : $default;
    }

    public function toocheke_permalinks_register_settings_fields()
    {
        add_settings_section(
            'toocheke_permalinks_section',
            'Permalinks',
            [$this, 'toocheke_permalinks_section_message'],
            'toocheke-options-page'
        );

        add_settings_field(
            'toocheke-permalink-series-in-url',
            __('Series in comic URLs', 'toocheke-companion'),
            [$this, 'toocheke_permalinks_series_in_url_field'],
            'toocheke-options-page',
            'toocheke_permalinks_section'
        );

        register_setting('toocheke-settings', 'toocheke-permalink-series-in-url', [
            'sanitize_callback' => [$this, 'toocheke_permalinks_sanitize_series_in_url'],
            'default'           => 0,
        ]);

        foreach ($this->toocheke_permalinks_get_field_definitions() as $key => $def) {
            $option_name = "toocheke-permalink-{$key}";

            add_settings_field(
                $option_name,
                $def['label'],
                [$this, 'toocheke_permalinks_slug_field'],
                'toocheke-options-page',
                'toocheke_permalinks_section',
                ['key' => $key, 'default' => $def['default'], 'label' => $def['label']]
            );

            register_setting('toocheke-settings', $option_name, [
                'sanitize_callback' => [$this, 'toocheke_permalinks_sanitize_slug'],
                'default'           => $def['default'],
            ]);
        }
    }

    public function toocheke_permalinks_section_message()
    {
        $notice_html = '<p>'
            . '🚨 <strong>' . esc_html__('IMPORTANT', 'toocheke-companion') . '</strong> 🚨 — '
            . esc_html__('If you change any of the settings on this page from the default, go to', 'toocheke-companion')
            . ' <strong>' . esc_html__('Settings → Permalinks', 'toocheke-companion') . '</strong> '
            . esc_html__('and click', 'toocheke-companion') . ' <strong>' . esc_html__('Save Changes', 'toocheke-companion') . '</strong> '
            . esc_html__('so that the new permalink structure can be recognized by WordPress.', 'toocheke-companion')
            . '</p>'
            . '<p>' . esc_html__('This plugin already flushes the rewrite rules on its own after you save changes here, so existing links should keep working — but visiting Settings → Permalinks and saving is still the most reliable way to make sure WordPress and any caching/security plugin on your site are fully in sync with the new URLs.', 'toocheke-companion') . '</p>'
            . '<p>' . esc_html__('Customize the URL slugs used for Toocheke Companion\'s post types and taxonomies below. Each slug must be unique — two items here can never share the same slug, and a slug should never match a WordPress-reserved term (like "page" or "feed") or something another plugin is already using. If a value you enter conflicts with anything, it\'s automatically rejected and your previous value is kept instead, so a mistake here can\'t take your site offline or cause 404 errors.', 'toocheke-companion') . '</p>'
            . '<p>' . esc_html__('The same applies to series slugs when "Series in comic URLs" is on: a series whose slug matches any of these is skipped, and its comics keep the regular URL.', 'toocheke-companion') . '</p>';

        $this->toocheke_render_dismissible_info('toocheke_permalinks_flush_notice', $notice_html);
    }

    public function toocheke_permalinks_series_in_url_field()
    {
        $enabled   = (bool) get_option('toocheke-permalink-series-in-url', 0);
        $collected = $this->toocheke_permalinks_collect_series();
        ?>
        <label for="toocheke-permalink-series-in-url">
            <input type="checkbox" id="toocheke-permalink-series-in-url" name="toocheke-permalink-series-in-url" value="1" <?php checked($enabled); ?> />
            <?php esc_html_e('Use the series slug in the URL of comics that belong to a series', 'toocheke-companion'); ?>
        </label>
        <p class="description">
            <?php
            printf(
                /* translators: 1: example URL with series, 2: example URL without series */
                esc_html__('Comics in a series use %1$s. Comics without a series keep the regular structure, e.g. %2$s. Old comic URLs redirect to the new ones.', 'toocheke-companion'),
                '<code>' . esc_html(home_url('/series-slug/comic-slug/')) . '</code>',
                '<code>' . esc_html(home_url('/' . $this->toocheke_permalinks_get_slug('comic', 'comic') . '/comic-slug/')) . '</code>'
            );
            ?>
        </p>
        <?php if ($collected['eligible']) : ?>
            <p class="description">
                <?php
                echo esc_html(sprintf(
                    /* translators: %s: comma-separated series slugs */
                    __('Series that will use this structure: %s', 'toocheke-companion'),
                    implode(', ', $collected['eligible'])
                ));
                ?>
            </p>
        <?php endif; ?>
        <?php if ($collected['skipped']) : ?>
            <p class="description">
                <?php
                echo esc_html(sprintf(
                    /* translators: %s: comma-separated series slugs */
                    __('Skipped because the slug conflicts with a reserved term, another post type or taxonomy, or another series: %s. Their comics keep the regular structure.', 'toocheke-companion'),
                    implode(', ', $collected['skipped'])
                ));
                ?>
            </p>
        <?php endif; ?>
        <?php
    }

    public function toocheke_permalinks_sanitize_series_in_url($value)
    {
        $new = empty($value) ? 0 : 1;
        $old = (int) get_option('toocheke-permalink-series-in-url', 0);

        if ($new) {
            $this->toocheke_permalinks_refresh_series_map();

            $skipped = $this->toocheke_permalinks_collect_series()['skipped'];
            if ($skipped) {
                add_settings_error(
                    'toocheke-settings',
                    'toocheke-permalink-series-in-url-skipped',
                    sprintf(
                        /* translators: %s: comma-separated series slugs */
                        __('These series were skipped because their slug conflicts with a reserved term, another post type or taxonomy, or another series: %s. Their comics keep the regular URL structure. Rename the series slug to fix this.', 'toocheke-companion'),
                        implode(', ', $skipped)
                    ),
                    'warning'
                );
            }
        }

        if ($new !== $old) {
            update_option('toocheke_permalinks_flush_needed', 1);
            add_settings_error(
                'toocheke-settings',
                'toocheke-permalink-series-in-url-updated',
                $new
                    ? __('Series in comic URLs enabled.', 'toocheke-companion')
                    : __('Series in comic URLs disabled.', 'toocheke-companion'),
                'success'
            );
        }

        return $new;
    }

    public function toocheke_permalinks_slug_field($args)
    {
        $option_name = "toocheke-permalink-{$args['key']}";
        $value       = get_option($option_name, $args['default']);
        ?>
        <input type="text" id="<?php echo esc_attr($option_name); ?>" name="<?php echo esc_attr($option_name); ?>" value="<?php echo esc_attr($value); ?>" class="regular-text" />
        <p class="description">
            <?php
            printf(
                /* translators: %s: this field's default slug value */
                esc_html__('Default: "%s". Changing this will modify the permalink for how this is addressed in the URL. Lowercase letters, numbers, and hyphens only — no spaces or slashes.', 'toocheke-companion'),
                esc_html($args['default'])
            );
            ?>
        </p>
        <?php
    }

    // Shared sanitize_callback for all 11 fields — current_filter()
    // returns e.g. 'sanitize_option_toocheke-permalink-comic', so one
    // method can serve all 11 without near-identical copies.
    public function toocheke_permalinks_sanitize_slug($value)
    {
        $key         = $this->toocheke_permalinks_key_from_current_filter();
        $definitions = $this->toocheke_permalinks_get_field_definitions();

        if (! $key || ! isset($definitions[$key])) {
            // Shouldn't happen — defensive fallback only.
            return sanitize_title($value);
        }

        $option_name = "toocheke-permalink-{$key}";
        $default     = $definitions[$key]['default'];
        $current     = get_option($option_name, $default);

        $conflicts = $this->toocheke_permalinks_compute_conflicts();

        if (isset($conflicts[$key])) {
            // A field can be "in conflict" either because it was just
            // changed to a colliding value, or because it was never
            // touched and another field's new value collides with its
            // existing one — only the first case is worth an error.
            if (sanitize_title($value) !== $current) {
                add_settings_error(
                    'toocheke-settings',
                    "{$option_name}-conflict",
                    sprintf(
                        /* translators: 1: field label, 2: reason the value was rejected */
                        __('"%1$s" was not changed: %2$s Your previous value was kept.', 'toocheke-companion'),
                        $definitions[$key]['label'],
                        $conflicts[$key]
                    )
                );
            }
            return $current;
        }

        $sanitized = sanitize_title($value);

        if ('' === $sanitized) {
            add_settings_error(
                'toocheke-settings',
                "{$option_name}-empty",
                sprintf(
                    /* translators: %s: field label */
                    __('"%s" cannot be empty and was reset to its default.', 'toocheke-companion'),
                    $definitions[$key]['label']
                )
            );
            $sanitized = $default;
        }

        if ($sanitized !== $current) {
            // Deliberately not flushing here directly -- see the docblock
            // on toocheke_permalinks_maybe_flush_rewrite_rules() for why
            // that has to happen on a later request instead.
            update_option('toocheke_permalinks_flush_needed', 1);

            // A specific, per-field confirmation for whatever actually
            // changed -- symmetric with the per-field error messages
            // above. WordPress core's own generic "Settings saved."
            // message (added automatically by options.php after any
            // successful save) is registered under the 'general' group,
            // not 'toocheke-settings', so it would never actually be
            // shown by the settings_errors('toocheke-settings') call in
            // toocheke_display_options_page() -- same class of mismatch
            // already fixed for the error messages above. This avoids
            // relying on that generic message at all, and is more useful
            // regardless: it names exactly which slug changed and what
            // it's now set to, rather than one vague confirmation
            // covering the whole page.
            add_settings_error(
                'toocheke-settings',
                "{$option_name}-updated",
                sprintf(
                    /* translators: 1: field label, 2: new slug value */
                    __('"%1$s" slug updated to "%2$s".', 'toocheke-companion'),
                    $definitions[$key]['label'],
                    $sanitized
                ),
                'success'
            );
        }

        return $sanitized;
    }

    private function toocheke_permalinks_key_from_current_filter()
    {
        $filter = current_filter();
        $prefix = 'sanitize_option_toocheke-permalink-';
        if (0 === strpos($filter, $prefix)) {
            return substr($filter, strlen($prefix));
        }
        return '';
    }

    // Common WordPress-reserved top-level terms — not exhaustive, but
    // covers the well-known ones that would break routing as a slug.
    private function toocheke_permalinks_get_reserved_slugs()
    {
        return [
            'page', 'post', 'posts', 'attachment', 'feed', 'embed', 'category',
            'tag', 'author', 'comments', 'search', 'trackback', 'rss', 'rss2',
            'rdf', 'atom', 'date', 'admin', 'wp-admin', 'wp-login', 'wp-content',
            'wp-includes', 'wp-json', 'xmlrpc', 'sitemap',
        ];
    }

    // Computes, once per request, which of the 11 proposed values can't
    // be saved — colliding with each other, a reserved term, or another
    // registered post type/taxonomy. Reads directly from $_POST rather
    // than the single $value each sanitize call gets, since that's the
    // only way to see what all 11 fields were submitted as at once.
    private function toocheke_permalinks_compute_conflicts()
    {
        if (null !== $this->toocheke_permalinks_conflict_cache) {
            return $this->toocheke_permalinks_conflict_cache;
        }

        $definitions = $this->toocheke_permalinks_get_field_definitions();
        $reserved    = $this->toocheke_permalinks_get_reserved_slugs();

        $proposed = [];
        foreach ($definitions as $key => $def) {
            $option_name = "toocheke-permalink-{$key}";
            $raw         = isset($_POST[$option_name]) ? wp_unslash($_POST[$option_name]) : get_option($option_name, $def['default']);
            $clean       = sanitize_title($raw);
            $proposed[$key] = ('' !== $clean) ? $clean : $def['default'];
        }

        // Every other currently-registered post type/taxonomy key,
        // site-wide, excluding our own 11 -- see this method's docblock
        // for why this is a best-effort check, not a guarantee.
        $external_types = array_diff(array_merge(get_post_types(), get_taxonomies()), array_keys($definitions));

        $by_slug = [];
        foreach ($proposed as $key => $slug) {
            $by_slug[$slug][] = $key;
        }

        $conflicts = [];
        foreach ($proposed as $key => $slug) {
            if (in_array($slug, $reserved, true)) {
                $conflicts[$key] = sprintf(
                    /* translators: %s: the rejected slug value */
                    __('"%s" is a reserved WordPress term and cannot be used.', 'toocheke-companion'),
                    $slug
                );
                continue;
            }

            if (count($by_slug[$slug]) > 1) {
                $conflicts[$key] = sprintf(
                    /* translators: %s: the rejected slug value */
                    __('"%s" is already used by another field on this page — each slug must be unique.', 'toocheke-companion'),
                    $slug
                );
                continue;
            }

            if (in_array($slug, $external_types, true)) {
                $conflicts[$key] = sprintf(
                    /* translators: %s: the rejected slug value */
                    __('"%s" is already used by another post type or taxonomy on this site.', 'toocheke-companion'),
                    $slug
                );
                continue;
            }
        }

        $this->toocheke_permalinks_conflict_cache = $conflicts;
        return $conflicts;
    }

    // Not called directly from the sanitize callback — by the time a
    // save reaches it, this request's 'init' has already registered
    // CPTs/taxonomies using the OLD values, so flushing there would
    // rebuild from stale registrations. Instead this just sets a flag;
    // the actual flush happens here on the NEXT admin page load, by
    // which point 'init' has re-registered everything with the new slug.
    public function toocheke_permalinks_maybe_flush_rewrite_rules()
    {
        if (get_option('toocheke_permalinks_flush_needed')) {
            flush_rewrite_rules();
            delete_option('toocheke_permalinks_flush_needed');
        }
    }
}
