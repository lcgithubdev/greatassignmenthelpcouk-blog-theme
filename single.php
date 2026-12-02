<?php get_header(); ?>
<div class="container gre-new-des-uk-blo-cont-pag-wrap">
    <div class="gre-new-des-uk-blo-cont-pag-crumb"><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'greatassignmenthelp'); ?></a> / <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts')) ?: home_url('/')); ?>"><?php esc_html_e('Resources', 'greatassignmenthelp'); ?></a> / <?php the_title(); ?></div>
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <?php
            $content = apply_filters('the_content', get_the_content());
            $headings = [];

            $content = preg_replace_callback(
                '~<h2\b([^>]*)>(.*?)</h2>~is',
                function ($matches) use (&$headings) {

                    $attributes = $matches[1];
                    $title = trim(wp_strip_all_tags($matches[2]));

                    if (preg_match('~\bid\s*=\s*(["\'])(.*?)\1~i', $attributes, $id_match)) {
                        $id = $id_match[2];
                    } else {
                        $id = 'heading-' . (count($headings) + 1);
                        $attributes .= ' id="' . esc_attr($id) . '"';
                    }

                    $headings[] = [
                        'id'    => $id,
                        'title' => $title,
                    ];

                    return '<h2' . $attributes . '>' . $matches[2] . '</h2>';
                },
                $content
            );
            ?>
            <div class="gre-new-des-uk-blo-cont-pag-ahead">
                <?php $cats = get_the_category();
                if ($cats) : ?><span class="gre-new-des-uk-blo-cont-pag-eyebrow"><?php echo esc_html($cats[0]->name); ?></span><?php endif; ?>
                <h1><?php the_title(); ?></h1>
                <div class="gre-new-des-uk-blo-cont-pag-byline d-flex align-items-center flex-wrap">
                    <span class="gre-new-des-uk-blo-cont-pag-avatar d-flex align-items-center justify-content-center"><?php echo get_avatar(get_the_author_meta('ID'), 38); ?></span>
                    <span><a class="gre-new-des-uk-blo-cont-pag-name" href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>"><?php the_author(); ?></a><br><small><?php echo esc_html(get_the_date()); ?> · <?php printf(esc_html__('%d min read', 'greatassignmenthelp'), gah_reading_time()); ?></small></span>
                </div>
            </div>
          
                <div class="row gre-new-des-uk-blo-cont-pag-grid">
                    <main class="gre-new-des-uk-blo-cont-pag-body col-12 col-lg gah-article-content">
                        <?php if (has_post_thumbnail()) : ?><figure><?php the_post_thumbnail('gah-featured', array('class' => 'gah-featured-image')); ?></figure><?php endif; ?>
                        <?php echo $content; ?>
                        <div class="gre-new-des-uk-blo-cont-pag-tags d-flex flex-wrap"><?php the_tags('<span>', '</span><span>', '</span>'); ?></div>
                        <section class="gre-new-des-uk-blo-cont-pag-abox d-flex flex-wrap align-items-center">
                            <div class="gre-new-des-uk-blo-cont-pag-abox-av"><?php echo get_avatar(get_the_author_meta('ID'), 56); ?></div>
                            <div class="flex-grow-1">
                                <h4><?php the_author(); ?></h4>
                                <div class="gre-new-des-uk-blo-cont-pag-arole"><?php esc_html_e('Author', 'greatassignmenthelp'); ?></div>
                                <p><?php echo esc_html(get_the_author_meta('description') ?: __('More articles and study resources from our academic team.', 'greatassignmenthelp')); ?></p><a class="gah-author-link" href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>"><?php esc_html_e('View all articles by this author →', 'greatassignmenthelp'); ?></a>
                            </div>
                        </section>
                        <?php if (comments_open() || get_comments_number()) : ?><div class="gah-comment-area"><?php comments_template(); ?></div><?php endif; ?>
                    </main>
                    <aside class="gre-new-des-uk-blo-cont-pag-side col-12 col-lg-auto d-flex flex-column">

                        <!-- Table of Contents -->
                        <?php if (!empty($headings)) : ?>
                            <div class="gre-new-des-uk-blo-cont-pag-scard">
                                <h4>On This Page</h4>

                                <div class="gre-new-des-uk-blo-cont-pag-toc d-flex flex-column">
                                    <?php foreach ($headings as $heading) : ?>
                                        <a href="#<?php echo esc_attr($heading['id']); ?>">
                                            <?php echo esc_html($heading['title']); ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="gre-new-des-uk-blo-cont-pag-scard gre-new-des-uk-blo-cont-pag-acard text-center">
                            <div class="gre-new-des-uk-blo-cont-pag-aca d-flex align-items-center justify-content-center">RP</div>
                            <h4><?php the_author(); ?></h4>
                            <div class="gre-new-des-uk-blo-cont-pag-acr">Academic Writer</div>
                            <p><?php echo esc_html(wp_trim_words(get_the_author_meta('description'), 22)); ?></p>
                            <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>"
                                class="gre-new-des-uk-blo-cont-pag-btn gre-new-des-uk-blo-cont-pag-btn-outline w-100">View Profile</a>
                        </div>

                        <div class="gre-new-des-uk-blo-cont-pag-scard">
                            <h4>Popular Articles</h4>

                            <?php $recent = new WP_Query(array('post_type' => 'post', 'posts_per_page' => 4, 'post__not_in' => array(get_the_ID())));
                            while ($recent->have_posts()) : $recent->the_post(); ?><div class="gre-new-des-uk-blo-cont-pag-pop d-flex">
                                    <div class="gre-new-des-uk-blo-cont-pag-pop-thumb d-flex align-items-center justify-content-center" style="background:linear-gradient(135deg,#0891B2,#06B6D4)">📚</div>
                                    <div class="gre-new-des-uk-blo-cont-pag-pop-body"></span>
                                        <h5><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h5>
                                        <span><?php echo esc_html(get_the_date()); ?>
                                    </div>
                                </div><?php endwhile;
                                    wp_reset_postdata(); ?>


                        </div>

                        <div class="gre-new-des-uk-blo-cont-pag-scard">
                            <h4>Categories</h4>
                            <div class="gre-new-des-uk-blo-cont-pag-cats d-flex flex-column"><?php
                                                                                                $categories = get_categories(array(
                                                                                                    'hide_empty' => true,
                                                                                                ));

                                                                                                foreach ($categories as $category) {
                                                                                                    echo '<a href="' . esc_url(get_category_link($category->term_id)) . '" class="d-flex justify-content-between">';
                                                                                                    echo esc_html($category->name);

                                                                                                    if ($category->count) {
                                                                                                        echo '<span>' . absint($category->count) . '</span>';
                                                                                                    }

                                                                                                    echo '</a> ';
                                                                                                }
                                                                                                ?></div>
                        </div>

                        <div class="gre-new-des-uk-blo-cont-pag-scard gre-new-des-uk-blo-cont-pag-cta text-center">
                            <h4>Need Help With Your Essay?</h4>
                            <p>Get matched with a qualified English writer today.</p>
                            <a href="/order/" class="gre-new-des-uk-blo-cont-pag-btn w-100">Get Free Quote →</a>
                        </div>

                        <div class="gre-new-des-uk-blo-cont-pag-scard gre-new-des-uk-blo-cont-pag-news">
                            <h4>Get Study Tips by Email</h4>
                            <input type="email" placeholder="Your email address">
                            <button
                                class="gre-new-des-uk-blo-cont-pag-btn gre-new-des-uk-blo-cont-pag-btn-primary w-100">Subscribe</button>
                        </div>

                    </aside>

                </div>
           

            <!-- ===== RELATED ARTICLES ===== -->
            <?php
            $current_post_id = get_the_ID();
            $categories = wp_get_post_categories($current_post_id);

            $args = [
                'post_type'           => 'post',
                'posts_per_page'      => 3,
                'post_status'         => 'publish',
                'post__not_in'        => [$current_post_id],
                'ignore_sticky_posts' => true,
            ];

            if (!empty($categories)) {
                $args['category__in'] = $categories;
            }

            $related_posts = new WP_Query($args);

            if ($related_posts->have_posts()) :
            ?>
                <div class="container gre-new-des-uk-blo-cont-pag-wrap gre-new-des-uk-blo-cont-pag-rel mb-5">

                    <h3>Related Articles</h3>

                    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 gre-new-des-uk-blo-cont-pag-rel-grid">

                        <?php while ($related_posts->have_posts()) : $related_posts->the_post(); ?>

                            <div class="col">
                                <a href="<?php the_permalink(); ?>"
                                    class="gre-new-des-uk-blo-cont-pag-rcard d-block h-100">

                                    <div class="gre-new-des-uk-blo-cont-pag-rc-thumb d-flex align-items-center justify-content-center">

                                        <?php if (has_post_thumbnail()) : ?>

                                            <?php the_post_thumbnail('medium', [
                                                'class' => 'w-100 h-100',
                                                'style' => 'object-fit:cover;'
                                            ]); ?>

                                        <?php else : ?>

                                            📚

                                        <?php endif; ?>

                                    </div>

                                    <div class="gre-new-des-uk-blo-cont-pag-rc-body">

                                        <span>
                                            <?php
                                            $post_categories = get_the_category();
                                            echo $post_categories
                                                ? esc_html($post_categories[0]->name)
                                                : esc_html__('Article', 'greatassignmenthelp');
                                            ?>
                                        </span>

                                        <h4><?php the_title(); ?></h4>

                                    </div>

                                </a>
                            </div>

                        <?php endwhile; ?>

                    </div>
                </div>

            <?php
            endif;

            wp_reset_postdata();
            ?>

    <?php endwhile;
    endif; ?>
</div>

<script>
const gahAuthorAjax = {
    ajaxUrl: <?php echo wp_json_encode(admin_url('admin-ajax.php')); ?>,
    nonce: <?php echo wp_json_encode(wp_create_nonce('gah_author_load_more')); ?>
};
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const button = document.getElementById('gah-author-load-more');

    if (!button) return;

    button.addEventListener('click', async function () {

        if (button.disabled) return;

        const authorId = button.dataset.authorId;
        const nextPage = Number(button.dataset.page) + 1;

        const originalText = button.textContent.trim();

        button.disabled = true;
        button.textContent = 'Loading...';

        const formData = new FormData();

        formData.append('action', 'gah_author_load_more');
        formData.append('author_id', authorId);
        formData.append('page', nextPage);
        formData.append('nonce', gahAuthorAjax.nonce);

        try {

            const response = await fetch(gahAuthorAjax.ajaxUrl, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(
                    result.data?.message || 'Unable to load articles.'
                );
            }

            if (result.data.html) {
                document
                    .getElementById('gah-author-posts')
                    .insertAdjacentHTML('beforeend', result.data.html);
            }

            button.dataset.page = nextPage;

            if (!result.data.has_more) {
                button.closest('.gre-new-des-uk-blo-auth-pag-more').remove();
                return;
            }

            button.disabled = false;
            button.textContent = originalText;

        } catch (error) {

            console.error(error);

            button.disabled = false;
            button.textContent = 'Try again';

        }

    });

});
</script>
<?php get_footer(); ?>