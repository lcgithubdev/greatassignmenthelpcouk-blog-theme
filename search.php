<?php get_header(); ?>
<main id="primary">
    <div class="container gre-new-des-uk-blo-hom-pag-container py-5">
        <h1><?php printf(esc_html__('Search results for: %s', 'greatassignmenthelp'), esc_html(get_search_query())); ?></h1><?php get_template_part('template-parts/blog-listing'); ?>
    </div>
</main>
<?php get_footer(); ?>