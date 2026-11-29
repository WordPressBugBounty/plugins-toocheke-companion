<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
    /**
     * Template part for displaying the reader for the a single manga volume post(single-manga_volume.php)
     *
     * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
     *
     * @package Toocheke
     */
    //intiailize volume variables
    $slides_per_view = get_option('toocheke-manga-default-pages') ? (int) get_option('toocheke-manga-default-pages') : 2;
    $two_pages_class =  $slides_per_view > 1 ? 'two-pages' : '';
    $display_likes                = get_option('toocheke-comic-likes') && 1 == get_option('toocheke-comic-likes');
    $manga_volume_id = get_the_ID();
    $manga_series_id    = get_post_meta($manga_volume_id, 'series_id', true);
    $series_permalink = get_permalink( $manga_series_id );
    $volumes_query = null;
    $rtl = get_option('toocheke-manga-rtl') ? true : false;
    if ($manga_series_id) {
    $volumes_query = new WP_Query([
        'post_type'      => 'manga_volume',
        'posts_per_page' => -1,
        'meta_key'       => 'volume_number',
        'orderby'        => 'meta_value_num',
        'order'          => 'ASC',
        'meta_query'     => [
            [
                'key'   => 'series_id',
                'value' => $manga_series_id,
            ],
        ],
    ]);
}
?>
<!--MANGA TOP NAV-->
<div id="manga-page-top-nav" class="manga-page-nav">
    <a href="<?php echo esc_url($series_permalink);?>" title="<?php esc_attr_e( 'Close reader', 'toocheke-companion' ); ?>" class="close-reader"><svg viewBox="0 0 96 96" xmlns="http://www.w3.org/2000/svg"><title></title><path d="M69.8437,43.3876,33.8422,13.3863a6.0035,6.0035,0,0,0-7.6878,9.223l30.47,25.39-30.47,25.39a6.0035,6.0035,0,0,0,7.6878,9.2231L69.8437,52.6106a6.0091,6.0091,0,0,0,0-9.223Z"></path></svg> <?php esc_html_e( 'Close reader', 'toocheke-companion' ); ?></a>
</div>
   <!--./MANGA TOP NAV-->

                     <!--start content-->
                         <div class="manga-volume-container manga-reader-container <?php echo esc_attr($two_pages_class);?>  <?php echo esc_attr($rtl ? 'rtl' : 'ltr'); ?>">
                  
    <?php


    // Only show pages  if ?reader=true

        $chapters_query  = new WP_Query([
            'post_type'      => 'manga_chapter',
            'posts_per_page' => -1,
            'meta_key'       => 'chapter_number',
            'orderby'        => 'meta_value_num',
            'order'          => 'ASC',
            'meta_query'     => [
                [
                    'key'     => 'volume_id', // adjust this meta key
                    'value'   => $manga_volume_id,
                    'compare' => '='
                ]
            ],
        ]);

        $all_images = [];

        if ($chapters_query->have_posts()) {
           
            while ($chapters_query->have_posts()) {
                 
                $chapters_query->the_post();
                $chapter_imgs = get_post_meta(get_the_ID(), 'manga_chapter_pages', true);
                if (!empty($chapter_imgs) && is_array($chapter_imgs)) {
                    $all_images = array_merge($all_images, $chapter_imgs);
                }
            }
            wp_reset_postdata();
        }

        if (!empty($all_images) && is_array($all_images)): ?>
        <div id="swiper-loader-container">
    <div class="spinner"></div>
</div>
<div id="manga-swiper-wrapper">
    <swiper-container
        id="manga-swiper"
        class="swiper"
        init="false"
        data-rtl="<?php echo esc_attr($rtl ? '1' : '0'); ?>"
        data-desktop-slides="<?php echo esc_attr($slides_per_view); ?>"
        zoom="true"
        pagination="true"
        pagination-type="progressbar"
        navigation="true"
        space-between="0"
        keyboard="true"
        events-prefix="swiper-">

                    <?php $page_number = 0; ?>
                    <?php foreach ($all_images as $img_id):
                        $page_number++;
                        $img_url = wp_get_attachment_image_url($img_id, 'full');
                        $raw_alt = trim((string) get_post_meta($img_id, '_wp_attachment_image_alt', true));
                        $img_alt = $raw_alt !== '' ? $raw_alt : sprintf(
                            /* translators: 1: page number, 2: volume title */
                            __('Page %1$d of %2$s', 'toocheke-companion'),
                            $page_number,
                            get_the_title()
                        ); ?>
                        <?php if ($img_url): ?>
                            <swiper-slide>
                                 <div class="swiper-zoom-container">                                
                                <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($img_alt); ?>" loading="<?php echo $page_number > 2 ? 'lazy' : 'eager'; ?>" />
                        </div>
                                </swiper-slide>
                        <?php endif; ?>
                    <?php endforeach; ?>
<swiper-slide><a href="<?php echo esc_url($series_permalink);?>" class="btn-manga-close-reader btn btn-dark"><?php esc_html_e( 'Close Reader', 'toocheke-companion' ); ?></a></swiper-slide>
               </swiper-container>
                </div>

            
        <?php endif;
    
    ?>
</div>
   <!--MANGA BOTTOM NAV-->
<div id="manga-page-bottom-nav" class="manga-page-nav">
<div id="manga-meta-nav">
    <div id="manga-title-bar">
    <div class="chapter-title"><?php echo esc_html(get_the_title()); ?></div>
    <div class="page-wrapper"><span class="swiper-pagination">&nbsp;</span></div>
    </div>

<div id="manga-comic-actions">
<div class="manga-nav-wrapper">
 <?php esc_html_e('Browse Volumes', 'toocheke-companion'); ?>
<?php 
 if ($volumes_query->have_posts()) : ?>
        <select onchange="document.location.href=this.options[this.selectedIndex].value" class="manga-dropdown">
            <?php while ($volumes_query->have_posts()) : $volumes_query->the_post(); ?>
                <option value="<?php echo esc_url(get_permalink() . '?reader=true'); ?>"
                    <?php selected(get_the_ID(), $manga_volume_id); ?>>
                    <?php the_title(); ?>
                </option>
            <?php endwhile; ?>
        </select>
        <?php wp_reset_postdata();
    endif;
?>

     <?php
    if ($display_likes):
?>
<hr />
<p>
		            <b><?php esc_html_e('Like this:', 'toocheke-companion'); ?></b> <span class="single-comic-total-likes">
		               <?php echo do_shortcode("[toocheke-like-button]"); ?>
		</span>
        </p>
		<?php
            endif;
        ?>
</div>
<div id="manga-page-options">
<div id="btn-one-page" class="page-icons-wrapper one-page"><div class="icon-wrapper"><svg viewBox="0 0 25 50" fill="none" xmlns="http://www.w3.org/2000/svg" width="55" height="70"><path stroke-width="2" stroke="#000" d="M.5.5h24v49H.5z"></path></svg></div><span class="icon-text"><?php esc_html_e('1 page', 'toocheke-companion'); ?></span></div>
<div id="btn-two-pages" class="page-icons-wrapper two-pages"><div class="make-two-pages"><svg viewBox="0 0 25 50" fill="none" xmlns="http://www.w3.org/2000/svg" width="35" height="70" class="two-pages-icon"><path stroke-width="2" stroke="#000" d="M.5.5h24v49H.5z"></path></svg><svg viewBox="0 0 25 50" fill="none" xmlns="http://www.w3.org/2000/svg" width="35" height="70" class="two-pages-icon"><path stroke-width="2" stroke="#000" d="M.5.5h24v49H.5z"></path></svg></div><span class="icon-text"><?php esc_html_e('2 pages', 'toocheke-companion'); ?></span></div>
<div id="btn-fullscreen" class="page-icons-wrapper fullscreen" data-exit-label="<?php echo esc_attr__('Exit', 'toocheke-companion'); ?>"><svg id="fullsreen-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="70" height="70" class="fullscreen-icon right"><defs><style>.full-screen-path{fill:#fff}</style></defs><path class="full-screen-path" d="M0 0v128h32V32h96V0H0Zm32 480v-96H0v128h128v-32H32ZM384 0v32h96v96h32V0H384Zm96 384v96h-96v32h128V384h-32Z"></path><path class="full-screen-path" transform="rotate(45 256.002 256)" d="M-77.28 240.83h666.57v30.33H-77.28z"></path><path class="full-screen-path" transform="rotate(-45 256 256.002)" d="M-77.28 240.83h666.57v30.33H-77.28z"></path></svg><span class="icon-text"><?php esc_html_e('Fullscreen', 'toocheke-companion'); ?></span></div>
</div>
</div>

</div>

</div>
   <!--./MANGA BOTTOM NAV-->
              <!--end content-->
