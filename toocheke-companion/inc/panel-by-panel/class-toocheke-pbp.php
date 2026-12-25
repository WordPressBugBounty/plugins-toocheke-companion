<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Toocheke_PBP {

	const META_PANELS = '_toocheke_pbp_panels';
	const META_ON     = '_toocheke_pbp_enabled';
	const NONCE       = 'toocheke_pbp_save';

	private $post_types = array( 'comic', 'manga_chapter' );
	private static $active = false;

	public function __construct() {
		add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
		add_action( 'save_post', array( $this, 'save' ), 20, 2 );
		add_action( 'admin_enqueue_scripts', array( $this, 'admin_assets' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'front_assets' ), 20 );
		add_action( 'toocheke_pbp_button', array( $this, 'print_button' ) );
	}

	private function get_stored( $post_id ) {
		$stored = get_post_meta( $post_id, self::META_PANELS, true );
		return is_array( $stored ) ? $stored : array();
	}

	public function add_meta_box() {
		add_meta_box(
			'toocheke-pbp',
			__( 'Panel-by-Panel', 'toocheke-companion' ),
			array( $this, 'render_meta_box' ),
			$this->post_types,
			'normal',
			'default'
		);
	}

	public function render_meta_box( $post ) {
		$stored  = $this->get_stored( $post->ID );
		$enabled = '0' !== get_post_meta( $post->ID, self::META_ON, true );
		wp_nonce_field( self::NONCE, 'toocheke_pbp_nonce' );
		?>
		<div id="tcpbp-box">
			<p>
				<label>
					<input type="checkbox" name="toocheke_pbp_enabled" value="1" <?php checked( $enabled ); ?> />
					<?php esc_html_e( 'Enable panel-by-panel reading for this post', 'toocheke-companion' ); ?>
				</label>
			</p>
			<p class="description"><?php esc_html_e( 'Pages without panels are shown as a full page. Panels are saved when you click Update.', 'toocheke-companion' ); ?></p>
			<div id="tcpbp-images"></div>
			<input type="hidden" id="tcpbp-data" name="toocheke_pbp_data" value="<?php echo esc_attr( wp_json_encode( (object) $stored ) ); ?>" />
		</div>
		<?php
	}

	private function unit( $value ) {
		return is_numeric( $value ) ? max( 0.0, min( 1.0, (float) $value ) ) : 0.0;
	}

	private function sanitize_panels( $decoded ) {
		$clean = array();
		if ( ! is_array( $decoded ) ) {
			return $clean;
		}
		foreach ( $decoded as $key => $entry ) {
			$id = absint( $key );
			if ( ! $id || ! is_array( $entry ) || 'attachment' !== get_post_type( $id ) ) {
				continue;
			}
			$panels = array();
			if ( ! empty( $entry['p'] ) && is_array( $entry['p'] ) ) {
				foreach ( array_slice( $entry['p'], 0, 60 ) as $p ) {
					if ( ! is_array( $p ) || count( $p ) < 4 ) {
						continue;
					}
					$p  = array_values( $p );
					$x  = $this->unit( $p[0] );
					$y  = $this->unit( $p[1] );
					$pw = min( $this->unit( $p[2] ), 1 - $x );
					$ph = min( $this->unit( $p[3] ), 1 - $y );
					if ( $pw < 0.01 || $ph < 0.01 ) {
						continue;
					}
					$panels[] = array( round( $x, 4 ), round( $y, 4 ), round( $pw, 4 ), round( $ph, 4 ) );
				}
			}
			if ( $panels ) {
				$clean[ $id ] = array(
					'w' => isset( $entry['w'] ) ? min( 30000, absint( $entry['w'] ) ) : 0,
					'h' => isset( $entry['h'] ) ? min( 30000, absint( $entry['h'] ) ) : 0,
					'p' => $panels,
				);
			}
		}
		return $clean;
	}

	public function save( $post_id, $post ) {
		if ( ! in_array( $post->post_type, $this->post_types, true ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( ! isset( $_POST['toocheke_pbp_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['toocheke_pbp_nonce'] ) ), self::NONCE ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		update_post_meta( $post_id, self::META_ON, isset( $_POST['toocheke_pbp_enabled'] ) ? '1' : '0' );

		if ( isset( $_POST['toocheke_pbp_data'] ) ) {
			$raw = sanitize_text_field( wp_unslash( $_POST['toocheke_pbp_data'] ) );
			if ( strlen( $raw ) <= 200000 ) {
				$clean = $this->sanitize_panels( json_decode( $raw, true ) );
				if ( $clean ) {
					update_post_meta( $post_id, self::META_PANELS, $clean );
				} else {
					delete_post_meta( $post_id, self::META_PANELS );
				}
			}
		}
	}

	private function strings() {
		return array(
			'open'       => __( 'Panel-by-Panel', 'toocheke-companion' ),
			'close'      => __( 'Close', 'toocheke-companion' ),
			'prev'       => __( 'Previous', 'toocheke-companion' ),
			'next'       => __( 'Next', 'toocheke-companion' ),
			'panelMode'  => __( 'Panel by panel', 'toocheke-companion' ),
			'pageMode'   => __( 'Full page', 'toocheke-companion' ),
			'fullscreen' => __( 'Fullscreen', 'toocheke-companion' ),
			'exitFull'   => __( 'Exit fullscreen', 'toocheke-companion' ),
			'settings'   => __( 'Settings', 'toocheke-companion' ),
			'dim'        => __( 'Dim surrounding panels', 'toocheke-companion' ),
			'animate'    => __( 'Animate transitions', 'toocheke-companion' ),
			'reduced'    => __( 'Animations are off because your device asks for reduced motion.', 'toocheke-companion' ),
			/* translators: 1: panel number, 2: panels on the page, 3: page number, 4: total pages. */
			'panelOf'    => __( 'Panel %1$s of %2$s, page %3$s of %4$s', 'toocheke-companion' ),
			/* translators: 1: page number, 2: total pages. */
			'pageOf'     => __( 'Page %1$s of %2$s', 'toocheke-companion' ),
			'end'        => __( 'End', 'toocheke-companion' ),
			'back'       => __( 'Go back', 'toocheke-companion' ),
			'loading'    => __( 'Loading', 'toocheke-companion' ),
			'dialog'     => __( 'Panel-by-panel reader', 'toocheke-companion' ),
		);
	}

	public function admin_assets( $hook ) {
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( ! $screen || ! in_array( $screen->post_type, $this->post_types, true ) ) {
			return;
		}
		wp_enqueue_media();
		$base = TOOCHEKE_COMPANION_PLUGIN_URL . 'assets/pbp/';
		wp_enqueue_style( 'toocheke-pbp-admin', $base . 'pbp-admin.css', array(), $this->ver( 'pbp-admin.css' ) );
		wp_enqueue_script( 'toocheke-pbp-detect', $base . 'pbp-detect.js', array(), $this->ver( 'pbp-detect.js' ), true );
		wp_enqueue_script( 'toocheke-pbp-admin', $base . 'pbp-admin.js', array( 'toocheke-pbp-detect', 'media-editor' ), $this->ver( 'pbp-admin.js' ), true );
		wp_localize_script(
			'toocheke-pbp-admin',
			'toochekePBPAdmin',
			array(
				'postType'  => $screen->post_type,
				'rtl'       => 'manga_chapter' === $screen->post_type && (bool) get_option( 'toocheke-manga-rtl' ),
				'bilingual' => 1 === (int) get_option( 'toocheke-bilingual-display' ),
				'dual'      => (bool) get_option( 'toocheke-comic-layout-devices' ),
				'i18n'      => array(
					'mapPanels'     => __( 'Map panels', 'toocheke-companion' ),
					'editPanels'    => __( 'Edit panels', 'toocheke-companion' ),
					'noPanels'      => __( 'No panels (shown as a full page)', 'toocheke-companion' ),
					/* translators: %d: number of panels. */
					'panelsCount'   => __( '%d panels', 'toocheke-companion' ),
					/* translators: %d: page number. */
					'page'          => __( 'Page %d', 'toocheke-companion' ),
					/* translators: %d: image number. */
					'image'         => __( 'Image %d', 'toocheke-companion' ),
					'defaultLang'   => __( 'Default language', 'toocheke-companion' ),
					'altLang'       => __( '2nd language', 'toocheke-companion' ),
					'chapterPages'  => __( 'Chapter pages', 'toocheke-companion' ),
					'noImages'      => __( 'Add the comic image first, then come back here to map its panels.', 'toocheke-companion' ),
					'unsupported'   => __( 'This image is not from the Media Library. Insert it with Add Media to map panels.', 'toocheke-companion' ),
					'mapperTitle'   => __( 'Panel Mapper', 'toocheke-companion' ),
					'autoDetect'    => __( 'Auto-detect panels', 'toocheke-companion' ),
					'clearAll'      => __( 'Clear all', 'toocheke-companion' ),
					'copyPrev'      => __( 'Copy previous page layout', 'toocheke-companion' ),
					'prevPage'      => __( 'Previous page', 'toocheke-companion' ),
					'nextPage'      => __( 'Next page', 'toocheke-companion' ),
					'done'          => __( 'Done', 'toocheke-companion' ),
					'help'          => __( 'Drag on the page to draw a panel. Drag a box to move it, or drag its corner dots to resize it. Order the panels in reading order.', 'toocheke-companion' ),
					'readingOrder'  => __( 'Reading order', 'toocheke-companion' ),
					'up'            => __( 'Move up', 'toocheke-companion' ),
					'down'          => __( 'Move down', 'toocheke-companion' ),
					'remove'        => __( 'Remove', 'toocheke-companion' ),
					/* translators: %d: panel number. */
					'panelN'        => __( 'Panel %d', 'toocheke-companion' ),
					/* translators: %d: number of panels. */
					'detected'      => __( 'Found %d panels. Check them and adjust anything that is off.', 'toocheke-companion' ),
					/* translators: %d: number of panels. */
					'detectedCheck' => __( 'Found %d panels, but the layout is unusual. Please check them carefully.', 'toocheke-companion' ),
					'detectNone'    => __( 'No separate panels found. Draw them by hand. Pages with borderless or full-bleed art need manual boxes.', 'toocheke-companion' ),
					'detectBlocked' => __( 'Auto-detect cannot read this image (it is served from another domain). Draw the panels by hand.', 'toocheke-companion' ),
					'replace'       => __( 'Replace the current panels?', 'toocheke-companion' ),
					'changed'       => __( 'This image was replaced, so its old panels were cleared.', 'toocheke-companion' ),
					'detectAll'        => __( 'Auto-detect all unmapped pages', 'toocheke-companion' ),
					/* translators: 1: current page number, 2: total pages being processed. */
					'detectAllRunning' => __( 'Detecting %1 of %2...', 'toocheke-companion' ),
					/* translators: %d: number of pages mapped. */
					'detectAllDone'    => __( '%d pages mapped.', 'toocheke-companion' ),
					/* translators: %s: list of page numbers. */
					'detectAllReview'  => __( 'Please map these by hand: %s.', 'toocheke-companion' ),
					'detectAllNone'    => __( 'Every page already has panels.', 'toocheke-companion' ),
					'refresh'       => __( 'Refresh list', 'toocheke-companion' ),
				),
			)
		);
	}

	private function images_from_html( $html ) {
		$out = array();
		if ( ! is_string( $html ) || '' === trim( $html ) ) {
			return $out;
		}
		$prev = libxml_use_internal_errors( true );
		$dom  = new DOMDocument();
		$dom->loadHTML( '<?xml encoding="UTF-8">' . $html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD );
		libxml_clear_errors();
		libxml_use_internal_errors( $prev );
		foreach ( $dom->getElementsByTagName( 'img' ) as $img ) {
			if ( ! preg_match( '/(?:^|\s)wp-image-(\d+)(?:\s|$)/', $img->getAttribute( 'class' ), $m ) ) {
				continue;
			}
			$src = $img->getAttribute( 'src' );
			if ( '' === $src ) {
				continue;
			}
			$out[] = array(
				'id'  => (int) $m[1],
				'src' => $src,
				'alt' => $img->getAttribute( 'alt' ),
			);
		}
		return $out;
	}

	private function ratio_matches( $stored_w, $stored_h, $id ) {
		if ( ! $stored_w || ! $stored_h ) {
			return true;
		}
		$meta = wp_get_attachment_metadata( $id );
		if ( empty( $meta['width'] ) || empty( $meta['height'] ) ) {
			return true;
		}
		$a = $stored_w / $stored_h;
		$b = $meta['width'] / $meta['height'];
		return abs( $a - $b ) / $a <= 0.03;
	}

	private function panels_for( $id, $stored ) {
		if ( empty( $stored[ $id ] ) ) {
			return array();
		}
		$entry = $stored[ $id ];
		return $this->ratio_matches( $entry['w'], $entry['h'], $id ) ? $entry['p'] : array();
	}

	private function similar_images( $id_a, $id_b ) {
		$a = wp_get_attachment_metadata( $id_a );
		$b = wp_get_attachment_metadata( $id_b );
		if ( empty( $a['width'] ) || empty( $a['height'] ) || empty( $b['width'] ) || empty( $b['height'] ) ) {
			return true;
		}
		$ra = $a['width'] / $a['height'];
		$rb = $b['width'] / $b['height'];
		return abs( $ra - $rb ) / $ra <= 0.03;
	}

	private function ver( $file ) {
		$path = plugin_dir_path( dirname( __DIR__ ) ) . 'assets/pbp/' . $file;
		return TOOCHEKE_COMPANION_VERSION . '.' . ( file_exists( $path ) ? filemtime( $path ) : 0 );
	}

	private function comic_html( $post, $meta_key ) {
		$html = get_post_meta( $post->ID, $meta_key, true );
		return is_string( $html ) ? $html : '';
	}

	private function protected_content( $post ) {
		$html = $post->post_content;
		if ( 1 === (int) get_option( 'toocheke-image-protection' ) && class_exists( 'Toocheke_Image_Access_Protection' ) ) {
			$html = Toocheke_Image_Access_Protection::get_instance()->protect_html( $html );
		}
		return $html;
	}

	private function comic_pages( $post, $stored ) {
		$images = $this->images_from_html( $this->comic_html( $post, 'desktop_comic_editor' ) );
		if ( ! $images ) {
			$images = $this->images_from_html( $this->protected_content( $post ) );
		}
		$pages = array();
		foreach ( $images as $img ) {
			$pages[] = array(
				'id' => $img['id'],
				'u'  => esc_url_raw( $img['src'] ),
				'p'  => $this->panels_for( $img['id'], $stored ),
				'a'  => $img['alt'],
			);
		}

		$alt = array();
		if ( 1 === (int) get_option( 'toocheke-bilingual-display' ) ) {
			$alt_keys = array( 'desktop_comic_2nd_language_editor', 'mobile_comic_2nd_language_editor' );
			if ( ! get_option( 'toocheke-comic-layout-devices' ) ) {
				$alt_keys = array_reverse( $alt_keys );
			}
			$alt_images = array();
			foreach ( $alt_keys as $alt_key ) {
				$alt_images = $this->images_from_html( $this->comic_html( $post, $alt_key ) );
				if ( $alt_images ) {
					break;
				}
			}
			foreach ( $alt_images as $i => $img ) {
				$panels = $this->panels_for( $img['id'], $stored );
				if ( ! $panels && isset( $pages[ $i ] ) && $pages[ $i ]['p'] && $this->similar_images( $pages[ $i ]['id'], $img['id'] ) ) {
					$panels = $pages[ $i ]['p'];
				}
				$alt[] = array(
					'id' => $img['id'],
					'u'  => esc_url_raw( $img['src'] ),
					'p'  => $panels,
					'a'  => $img['alt'],
				);
			}
		}
		return array( $pages, $alt );
	}

	private function manga_pages( $post, $stored ) {
		$ids = get_post_meta( $post->ID, 'manga_chapter_pages', true );
		if ( ! is_array( $ids ) ) {
			$ids = $ids ? array_filter( explode( ',', $ids ) ) : array();
		}
		$pages = array();
		foreach ( $ids as $id ) {
			$id  = absint( $id );
			$url = $id ? wp_get_attachment_image_url( $id, 'full' ) : '';
			if ( ! $url ) {
				continue;
			}
			$pages[] = array(
				'id' => $id,
				'u'  => esc_url_raw( $url ),
				'p'  => $this->panels_for( $id, $stored ),
				'a'  => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ),
			);
		}
		return $pages;
	}

	private function next_link( $post ) {
		if ( 'manga_chapter' === $post->post_type ) {
			$volume_id = get_post_meta( $post->ID, 'volume_id', true );
			if ( ! $volume_id ) {
				return null;
			}
			// phpcs:disable WordPress.DB.SlowDBQuery.slow_db_query_meta_key, WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			$ids = get_posts(
				array(
					'post_type'      => 'manga_chapter',
					'posts_per_page' => -1,
					'fields'         => 'ids',
					'no_found_rows'  => true,
					'meta_key'       => 'chapter_number',
					'orderby'        => 'meta_value_num',
					'order'          => 'ASC',
					'meta_query'     => array(
						array(
							'key'   => 'volume_id',
							'value' => $volume_id,
						),
					),
				)
			);
			// phpcs:enable WordPress.DB.SlowDBQuery.slow_db_query_meta_key, WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			$pos = array_search( $post->ID, $ids, true );
			if ( false !== $pos && isset( $ids[ $pos + 1 ] ) ) {
				return array(
					'url'   => get_permalink( $ids[ $pos + 1 ] ),
					'label' => __( 'Next chapter', 'toocheke-companion' ),
				);
			}
			return null;
		}
		// phpcs:disable WordPress.Security.NonceVerification.Recommended
		$sid = isset( $_GET['sid'] ) ? absint( $_GET['sid'] ) : 0;
		$col = isset( $_GET['col'] ) ? absint( $_GET['col'] ) : 0;
		// phpcs:enable WordPress.Security.NonceVerification.Recommended
		$args = array(
			'post_type'      => 'comic',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => 'post_date',
			'order'          => 'ASC',
			'fields'         => 'ids',
			'no_found_rows'  => true,
		);
		if ( $sid ) {
			$args['post_parent'] = $sid;
		}
		if ( $col ) {
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			$args['tax_query'] = array(
				array(
					'taxonomy' => 'collections',
					'field'    => 'term_id',
					'terms'    => $col,
				),
			);
		}
		$ids = get_posts( $args );
		$pos = array_search( $post->ID, $ids, true );
		if ( false === $pos || ! isset( $ids[ $pos + 1 ] ) ) {
			return null;
		}
		$url = get_permalink( $ids[ $pos + 1 ] );
		if ( $col ) {
			$url = add_query_arg( 'col', $col, $url );
		}
		if ( $sid ) {
			$url = add_query_arg( 'sid', $sid, $url );
		}
		return array(
			'url'   => $url,
			'label' => __( 'Next comic', 'toocheke-companion' ),
		);
	}

	public function front_assets() {
		if ( ! is_singular( $this->post_types ) ) {
			return;
		}
		$post = get_queried_object();
		if ( ! $post instanceof WP_Post || '0' === get_post_meta( $post->ID, self::META_ON, true ) ) {
			return;
		}
		$stored = $this->get_stored( $post->ID );
		if ( ! $stored ) {
			return;
		}

		$alt = array();
		if ( 'manga_chapter' === $post->post_type ) {
			$pages = $this->manga_pages( $post, $stored );
			$rtl   = (bool) get_option( 'toocheke-manga-rtl' );
		} else {
			list( $pages, $alt ) = $this->comic_pages( $post, $stored );
			$rtl                 = false;
		}

		$has_panels = false;
		foreach ( $pages as $page ) {
			if ( $page['p'] ) {
				$has_panels = true;
				break;
			}
		}
		if ( ! $has_panels ) {
			return;
		}

		self::$active = true;
		$base         = TOOCHEKE_COMPANION_PLUGIN_URL . 'assets/pbp/';
		wp_enqueue_style( 'toocheke-pbp-viewer', $base . 'pbp-viewer.css', array(), $this->ver( 'pbp-viewer.css' ) );
		wp_enqueue_script( 'toocheke-pbp-viewer', $base . 'pbp-viewer.js', array(), $this->ver( 'pbp-viewer.js' ), true );

		$config = array(
			'type'       => 'manga_chapter' === $post->post_type ? 'manga' : 'comic',
			'rtl'        => (bool) apply_filters( 'toocheke_pbp_rtl', $rtl, $post ),
			'pages'      => $pages,
			'alt'        => $alt ? $alt : null,
			'next'       => $this->next_link( $post ),
			'devices'    => 'touch' === get_option( 'toocheke-pbp-devices', 'all' ) ? 'touch' : 'all',
			'autolaunch' => 1 === (int) get_option( 'toocheke-pbp-autolaunch', 0 ),
			'theme'      => in_array( get_template(), array( 'toocheke', 'toocheke-premium' ), true ),
			'i18n'       => $this->strings(),
		);
		wp_add_inline_script(
			'toocheke-pbp-viewer',
			'window.ToochekePBPConfig = ' . wp_json_encode( $config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) . ';',
			'before'
		);
	}

	public function print_button( $label = '' ) {
		if ( ! self::$active ) {
			return;
		}
		$label = $label ? $label : __( 'Panel-by-Panel', 'toocheke-companion' );
		?>
		<button type="button" class="tcpbp-open" data-tcpbp-open><span class="tcpbp-open__label"><?php echo esc_html( $label ); ?></span></button>
		<?php
	}
}
