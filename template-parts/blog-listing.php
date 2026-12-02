<?php
$heading = get_theme_mod('gah_blog_heading', __('Academic Resources & Study Guides', 'greatassignmenthelp'));
$intro = get_theme_mod('gah_blog_intro', __('Free, practical guides on essay structure, referencing, dissertations and study strategy — written by our academic team.', 'greatassignmenthelp'));
$featured_query = new WP_Query(array('post_type' => 'post', 'posts_per_page' => 1, 'post_status' => 'publish', 'ignore_sticky_posts' => false));
$featured_id = $featured_query->have_posts() ? (int) $featured_query->posts[0]->ID : 0;
?>
<section class="gre-new-des-uk-blo-hom-pag-hero text-center">
    <div class="container gre-new-des-uk-blo-hom-pag-container">
        <span class="gre-new-des-uk-blo-hom-pag-eyebrow d-inline-flex align-items-center"><?php esc_html_e('Resources', 'greatassignmenthelp'); ?></span>
        <h1><?php echo esc_html($heading); ?></h1>
        <p><?php echo esc_html($intro); ?></p>
        <div class="gre-new-des-uk-blo-hom-pag-search position-relative mx-auto">
            <?php get_search_form(); ?>
        </div>
    </div>
</section>
<div class="container gre-new-des-uk-blo-hom-pag-container">
    <?php if ($featured_id) : ?>
        <div class="gre-new-des-uk-blo-hom-pag-featured-wrap">
            <?php gah_post_card($featured_id, true); ?>
        </div>
    <?php endif; ?>
    <div class="gre-new-des-uk-blo-hom-pag-pills d-flex flex-wrap" id="catPills">
        <a class="gre-new-des-uk-blo-hom-pag-pill <?php echo is_category() ? '' : 'active'; ?>" href="<?php echo esc_url(get_permalink(get_option('page_for_posts')) ?: home_url('/')); ?>"><?php esc_html_e('All Articles', 'greatassignmenthelp'); ?></a>
        <?php foreach (get_categories(array('hide_empty' => true)) as $category) : ?>
            <a class="gre-new-des-uk-blo-hom-pag-pill <?php echo is_category($category->term_id) ? 'active' : ''; ?>" href="<?php echo esc_url(get_category_link($category)); ?>"><?php echo esc_html($category->name); ?></a>
        <?php endforeach; ?>
    </div>
    <div class="row g-4 gre-new-des-uk-blo-hom-pag-grid" id="blogGrid">
        <?php if (have_posts()) : while (have_posts()) : the_post();
                if (get_the_ID() === $featured_id && !is_search() && !is_category() && !is_tag()) {
                    continue;
                } ?>
                <div class="col-12 col-md-6 col-lg-4 gre-new-des-uk-blo-hom-pag-item"><?php gah_post_card(get_the_ID(), false); ?></div>
            <?php endwhile;
        else : ?>
            <div class="col-12 gah-empty"><?php esc_html_e('No articles found. Please try another search.', 'greatassignmenthelp'); ?></div>
        <?php endif; ?>
    </div>
    <?php gah_pagination(); ?>
    <section class="gre-new-des-uk-blo-hom-pag-newsletter position-relative text-center">
        <h2><?php esc_html_e('Better study habits start here.', 'greatassignmenthelp'); ?></h2>
        <p><?php esc_html_e('Explore practical guides and advice from our academic team.', 'greatassignmenthelp'); ?></p>
        <a class="gre-new-des-uk-blo-hom-pag-btn gre-new-des-uk-blo-hom-pag-btn-primary d-inline-flex" href="<?php echo esc_url(get_post_type_archive_link('post')); ?>"><?php esc_html_e('Browse all articles', 'greatassignmenthelp'); ?></a>
    </section>
</div>
<?php wp_reset_postdata(); ?>