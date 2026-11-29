<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/**
 * Template part for calendar archive of comics
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Toocheke
 */

$templates = new Toocheke_Companion_Template_Loader;
if(is_archive()){
      get_header();
}
?>
     <div id="archive-page-calendar-wrapper">

           <?php
if (is_day() ):

      $templates->get_template_part('content', 'comicarchivetext');
      ?>
      <a href="/comic"><?php esc_html_e( 'Back to Calendar', 'toocheke-companion' ); ?></a>
      <?php
else:
?>


 

      <?php  toocheke_universal_get_calendar();?>    

      <?php
      endif;
      ?>
      </div>
      <?php

if(is_archive()){
      get_footer();
}
