<?php get_header(); ?>
<main class="container gre-new-des-uk-blo-hom-pag-container py-5 text-center" id="primary">
    <h1><?php esc_html_e('Page not found', 'greatassignmenthelp'); ?></h1>
    <p class="my-3"><?php esc_html_e('The page may have moved. Try searching the blog.', 'greatassignmenthelp'); ?></p><?php get_search_form(); ?><p class="mt-4"><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Return home', 'greatassignmenthelp'); ?></a></p>
</main>
<?php get_footer(); ?>