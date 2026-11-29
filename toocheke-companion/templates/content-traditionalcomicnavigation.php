<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
$randomNumber = wp_rand();
$comic_order ='DESC';
if (get_query_var('comic_order')) {
    $comic_order = get_query_var('comic_order');
}
$templates = new Toocheke_Companion_Template_Loader;
$companion = new Toocheke_Companion_Comic_Features();
$latest_collection_id   = null !== get_query_var('latest_collection_id') ? (int) get_query_var('latest_collection_id') : 0;
$below_comic = null !== get_query_var('below_comic') ? (int) get_query_var('below_comic') : 0;
$display_minimal_comic_nav_above_comic = null !== get_query_var('display_minimal') ? (int) get_query_var('display_minimal') : 0;
$display_default = get_option('toocheke-comics-navigation') && 1 == get_option('toocheke-comics-navigation');
$display_random_button = get_option('toocheke-random-navigation') && 1 == get_option('toocheke-random-navigation');
$display_likes = get_option('toocheke-comic-likes') && 1 == get_option('toocheke-comic-likes');
$display_no_views = get_option('toocheke-comic-no-of-views') && 1 == get_option('toocheke-comic-no-of-views');
$display_no_of_comments = get_option('toocheke-comic-no-of-comments') && 1 == get_option('toocheke-comic-no-of-comments');
$series_id = null;
$allow_home_comments = get_option('toocheke-comic-discussion');
$home_layout = get_theme_mod('home_layout_setting', 'default');
$always_show = get_option('toocheke-always-show-nav-buttons') && 1 == get_option('toocheke-always-show-nav-buttons');
if('alt-1' === $home_layout || 'alt-2' === $home_layout  || 'alt-4' === $home_layout ){
    //toocheke_universal_set_post_views(get_the_ID());
}
if (get_query_var('series_id')) {
    $series_id = (int) get_query_var('series_id');
}

if (is_singular('series') && !$series_id) {
    $series_id = get_the_ID();
}
?>
<div class="single-comic-navigation">
    <?php

$allowed_tags = array(
    'a' => array(
        'class' => array(),
        'title' => array(),
        'href' => array(),
    ),
    'i' => array(
        'class' => array(),
    ),
    'img' => array(
        'class' => array(),
        'src' => array(),
    ),
);
//$random_url = home_url() . '/?random&amp;nocache=1&amp;post_type=comic&amp;r=' . $randomNumber;
$random_url = home_url() . '/random?r=' . $randomNumber;
if($series_id){
    $random_url = add_query_arg('sid', $series_id, $random_url);
}
$image_button_url = get_option('toocheke-random-button');
$button = $display_default ? '<i class="fas fa-lg fa-random"></i>' : '<img class="comic-image-nav" src="' . esc_attr($image_button_url) . '" />';

?>
    <?php
if ($always_show || 'DESC' === $comic_order) {
    echo wp_kses(toocheke_universal_get_comic_link('ASC', 'backward', $latest_collection_id, $display_default, 'first', $series_id), $allowed_tags);
    echo wp_kses(toocheke_universal_adjacent_comic_link(get_the_ID(), $latest_collection_id, 'previous', $display_default, $series_id), $allowed_tags);
}
?>

    <a style="<?php echo esc_attr($display_random_button ? "" : "display:none") ?>"
        href="<?php echo esc_url($random_url); ?>"
        title="<?php esc_attr_e( 'Random Comic', 'toocheke-companion' ); ?>"><?php echo wp_kses($button, $allowed_tags) ?></i></a>
    <?php
                
if ($always_show || 'ASC' === $comic_order) {

    echo wp_kses(toocheke_universal_adjacent_comic_link(get_the_ID(), $latest_collection_id, 'next', $display_default, $series_id), $allowed_tags);
    echo wp_kses(toocheke_universal_get_comic_link('DESC', 'forward', $latest_collection_id, $display_default, 'latest', $series_id), $allowed_tags);

}
?>
 <?php if(!$display_minimal_comic_nav_above_comic ):?>
    <div id="chapter-navigation">
        <?php
        global $post;
        $comic_post = $post;
$templates->get_template_part('content', 'chaptersdropdown');
$templates->get_template_part('content', 'chaptersnavigation');
$post = $comic_post;

?>
    </div>
     <?php

$social_content = false;
$support_content = false;
if (post_type_exists('comic')):
    ob_start();
    do_action('toocheke_get_sharing_buttons');
    $social_content = ob_get_contents();
    ob_end_clean();
endif;
?>


                  <?php
if ($social_content):
?>
    <div id="comic-social">
        <?php
echo wp_kses($social_content, $companion->toocheke_allowed_html());
?>
      </div>
      <?php
endif;
?>
    <div id="comic-analytics">
	                        <?php
if ($display_no_of_comments) {
    ?>
		<span class="single-comic-total-comments">
		               <i class="far fa-lg fa-comment-dots" aria-hidden="true"></i><?php comments_number('0', '1', '%');?>
		</span>
		<?php
}
?>
     <?php
if ($display_no_views) {
    ?>
<span class="single-comic-total-views">
               <i class="far fa-lg fa-eye" aria-hidden="true"></i><?php echo wp_kses_data($companion->toocheke_universal_get_post_views(get_the_ID()));?>
</span>
<?php
}
?>
		                  <?php
if ($display_likes):
?>
		            <span class="single-comic-total-likes">
		               <?php echo do_shortcode("[toocheke-like-button]"); ?>
		</span>
		<?php
endif;
?>
         

	                  </div>
                        <?php endif; ?>
</div>
<?php
if (($allow_home_comments === '1' && is_home() && $below_comic) || ($allow_home_comments === '1' && is_singular('series'))) {
    ?>
<div id="comments-wrapper" class="row">
    <div class="col-lg-12">
        <?php
global $withcomments;
    // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
    $withcomments = "1";
    comments_template();
    ?>
    </div>
  
</div>
<?php
}
?>