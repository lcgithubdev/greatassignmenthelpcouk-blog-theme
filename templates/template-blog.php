<?php

/**
 * Template Name: Blog Listing
 * Template Post Type: page
 */
get_header();
$paged = max(1, get_query_var('paged'));
$blog_query = new WP_Query(array('post_type' => 'post', 'post_status' => 'publish', 'paged' => $paged));
global $wp_query;
$original_query = $wp_query;
$wp_query = $blog_query;
?>
<main id="primary"><?php get_template_part('template-parts/blog-listing'); ?></main>
<?php
$wp_query = $original_query;
wp_reset_postdata();
get_footer();
