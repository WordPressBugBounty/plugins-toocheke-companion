<?php
/**
 * Gutenberg blocks: one server-rendered block per shortcode.
 *
 * Block metadata lives in blocks/{slug}/block.json (collected in blocks/blocks-manifest.php).
 * Each block builds its shortcode from its attributes and renders it, so blocks always match the shortcodes.
 *
 * @package Toocheke_Companion
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Editor labels, help text and notes. Everything translatable that block.json can't hold.
 *
 * @return array
 */
function toocheke_companion_block_strings() {
	return array(
		'fields' => array(
			'post:series'       => array( __( 'Series', 'toocheke-companion' ), __( 'Leave empty to include every series.', 'toocheke-companion' ) ),
			'post:manga_series' => array( __( 'Manga series', 'toocheke-companion' ), __( 'Leave empty to include every manga series.', 'toocheke-companion' ) ),
			'post:manga_volume' => array( __( 'Manga volume', 'toocheke-companion' ), __( 'Leave empty to include every volume.', 'toocheke-companion' ) ),
			'limit'             => array( __( 'Limit', 'toocheke-companion' ), __( 'Maximum number of comics to display.', 'toocheke-companion' ) ),
			'title'             => array( __( 'Title', 'toocheke-companion' ), __( 'Overrides the default section title.', 'toocheke-companion' ) ),
			'term'              => array( __( 'Term', 'toocheke-companion' ), '' ),
			'buttonClass'       => array( __( 'Button CSS class', 'toocheke-companion' ), '' ),
			'comicsOrder'       => array( __( 'Comics order', 'toocheke-companion' ), '', array( __( 'Default', 'toocheke-companion' ), __( 'Ascending', 'toocheke-companion' ), __( 'Descending', 'toocheke-companion' ) ) ),
			'linkTo'            => array( __( 'Link to', 'toocheke-companion' ), '', array( __( 'Comic', 'toocheke-companion' ), __( 'Series', 'toocheke-companion' ) ) ),
		),
		'notes'  => array(
			'all-manga-series-block' => __( 'The list is filled in by JavaScript, so it appears on the live page.', 'toocheke-companion' ),
			'notify'                 => __( 'Needs the Toocheke Premium theme.', 'toocheke-companion' ),
		),
	);
}

/**
 * Block metadata from blocks-manifest.php, keyed by slug. Only the attributes declared in block.json
 * are ours; WordPress adds others (align, className, style...) for block supports.
 *
 * @return array
 */
function toocheke_companion_manifest() {
	static $manifest = null;
	if ( null === $manifest ) {
		$manifest = require TOOCHEKE_COMPANION_PLUGIN_DIR . 'blocks/blocks-manifest.php';
	}
	return $manifest;
}

/**
 * Builds the editor config (fields, labels, notes) for every registered block.
 *
 * @return array
 */
function toocheke_companion_editor_config() {
	$strings = toocheke_companion_block_strings();
	$config  = array();
	foreach ( toocheke_companion_manifest() as $slug => $meta ) {
		$fields = array();
		$own    = isset( $meta['attributes'] ) ? $meta['attributes'] : array();
		foreach ( $own as $name => $a ) {
			$key           = isset( $a['control'] ) && 0 === strpos( $a['control'], 'post:' ) ? $a['control'] : $name;
			$s             = isset( $strings['fields'][ $key ] ) ? $strings['fields'][ $key ] : array( $name, '' );
			$fields[ $name ] = array(
				'label'    => $s[0],
				'help'     => $s[1],
				'control'  => isset( $a['control'] ) ? $a['control'] : ( isset( $a['enum'] ) ? 'select' : $a['type'] ),
				'options'  => isset( $a['enum'] ) ? array_map( null, $a['enum'], isset( $s[2] ) ? $s[2] : $a['enum'] ) : null,
				'required' => ! empty( $a['toochekeRequired'] ),
			);
		}
		$note_key = 0 === strpos( $slug, 'notify-' ) ? 'notify' : $slug;
		$config[ $slug ] = array(
			'fields' => $fields,
			'note'   => isset( $strings['notes'][ $note_key ] ) ? $strings['notes'][ $note_key ] : '',
		);
	}
	return $config;
}

/**
 * Renders a block by running its shortcode, then restores any query vars the templates set.
 *
 * @param array    $attributes Block attributes.
 * @param string   $content    Unused.
 * @param WP_Block $block      Block instance.
 * @return string
 */
function toocheke_companion_render_block( $attributes, $content, $block ) {
	$slug = substr( $block->name, strlen( 'toocheke-companion/' ) );
	$tag  = 0 === strpos( $slug, 'notify-' ) ? 'toocheke_' . str_replace( '-', '_', substr( $slug, 0, -6 ) ) : 'toocheke-' . substr( $slug, 0, -6 );
	if ( ! shortcode_exists( $tag ) ) {
		return '';
	}

	$args = '';
	$meta = toocheke_companion_manifest();
	foreach ( isset( $meta[ $slug ]['attributes'] ) ? $meta[ $slug ]['attributes'] : array() as $name => $a ) {
		if ( empty( $attributes[ $name ] ) || ! is_scalar( $attributes[ $name ] ) ) {
			if ( ! empty( $a['toochekeRequired'] ) ) {
				return '';
			}
			continue;
		}
		$param = 'buttonClass' === $name ? 'class' : strtolower( preg_replace( '/[A-Z]/', '_$0', $name ) );
		$value = str_replace( array( '"', '[', ']' ), '', wp_strip_all_tags( (string) $attributes[ $name ] ) );
		$args .= ' ' . $param . '="' . $value . '"';
	}

	$keys  = array( 'series_id', 'limit', 'comics_order', 'link_to', 'comic_order', 'title', 'manga_series_id', 'manga_volume_id', 'term', 'taxonomy' );
	$saved = array_map( 'get_query_var', $keys );
	$html  = do_shortcode( '[' . $tag . $args . ']' );
	foreach ( $keys as $i => $key ) {
		set_query_var( $key, $saved[ $i ] );
	}

	return '' === trim( $html ) ? '' : '<div ' . get_block_wrapper_attributes() . '>' . $html . '</div>';
}

/**
 * Registers the editor assets and every block.
 */
function toocheke_companion_register_blocks() {
	$handle = 'toocheke-companion-blocks';
	$dir    = TOOCHEKE_COMPANION_PLUGIN_DIR . 'blocks/';

	wp_register_script(
		$handle,
		TOOCHEKE_COMPANION_PLUGIN_URL . 'build/index.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-data', 'wp-core-data', 'wp-i18n', 'wp-server-side-render' ),
		TOOCHEKE_COMPANION_VERSION,
		true
	);
	wp_set_script_translations( $handle, 'toocheke-companion' );

	// Same stylesheets the front end loads, so previews match. The Toocheke themes bring their own.
	$base = TOOCHEKE_COMPANION_PLUGIN_URL;
	$ver  = TOOCHEKE_COMPANION_VERSION;
	$deps = array( 'toocheke-companion-likes' );
	wp_register_style( 'toocheke-companion-likes', $base . 'css/toocheke-likes.css', array(), $ver );
	$theme = wp_get_theme();
	if ( ! array_intersect( array( $theme->name, $theme->parent_theme ), array( 'Toocheke', 'Toocheke Premium' ) ) ) {
		wp_register_style( 'toocheke-font-awesome', $base . 'fonts/font-awesome/css/all.min.css', array(), $ver );
		wp_register_style( 'toocheke-universal-styles', $base . 'css/universal.css', array(), $ver );
		wp_register_style( 'toocheke-manga-styles', $base . 'css/manga.css', array(), $ver );
		array_push( $deps, 'toocheke-font-awesome', 'toocheke-universal-styles', 'toocheke-manga-styles' );
	}
	wp_register_style( $handle, $base . 'build/index.css', $deps, $ver );

	if ( function_exists( 'wp_register_block_metadata_collection' ) ) {
		wp_register_block_metadata_collection( $dir, $dir . 'blocks-manifest.php' );
	}
	foreach ( array_keys( toocheke_companion_manifest() ) as $slug ) {
		register_block_type_from_metadata(
			$dir . $slug,
			array(
				'editor_script'   => $handle,
				'editor_style'    => $handle,
				'render_callback' => 'toocheke_companion_render_block',
			)
		);
	}

	// Only built when the block editor loads, so the front end pays nothing.
	add_action(
		'enqueue_block_editor_assets',
		function () use ( $handle ) {
			wp_add_inline_script( $handle, 'window.toochekeBlocks = ' . wp_json_encode( toocheke_companion_editor_config() ) . ';', 'before' );
		}
	);
}
add_action( 'init', 'toocheke_companion_register_blocks' );

/**
 * Adds a "Toocheke Comics" category to the block inserter.
 *
 * @param array $categories Block categories.
 * @return array
 */
function toocheke_companion_block_category( $categories ) {
	array_unshift( $categories, array( 'slug' => 'toocheke-companion', 'title' => __( 'Toocheke Comics', 'toocheke-companion' ) ) );
	return $categories;
}
add_filter( 'block_categories_all', 'toocheke_companion_block_category' );
