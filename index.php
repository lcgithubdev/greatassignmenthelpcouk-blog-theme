<?php

/**
 * The main template file.
 *
 * This is the required fallback template for the Great Assignment Help theme.
 * It is used when WordPress cannot find a more specific template.
 *
 * @package GreatAssignmentHelp
 */

get_header();
?>
<main id="primary" class="site-main">
    <?php if (have_posts()) : ?>
        <?php if (is_home() || is_archive() || is_search()) : ?>
            <?php get_template_part('template-parts/blog-listing'); ?>
        <?php else : ?>
            <div class="container py-5">
                <?php while (have_posts()) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('mb-5'); ?>>
                        <header class="entry-header mb-3">
                            <?php the_title('<h1 class="entry-title">', '</h1>'); ?>
                        </header>
                        <div class="entry-content">
                            <?php the_content(); ?>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    <?php else : ?>
        <div class="container py-5">
            <h1><?php esc_html_e('Nothing Found', 'greatassignmenthelp'); ?></h1>
            <p><?php esc_html_e('Sorry, no content matched your request.', 'greatassignmenthelp'); ?></p>
        </div>
    <?php endif; ?>
</main>
<?php
get_footer();
