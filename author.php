<?php
get_header();

$author = get_queried_object();

if (!$author || !isset($author->ID)) {
    get_footer();
    return;
}

$author_id = (int) $author->ID;
$name = get_the_author_meta('display_name', $author_id);
$description = get_the_author_meta('description', $author_id);
$website = get_the_author_meta('user_url', $author_id);

// Generate author initials.
$initials = '';
$name_parts = preg_split('/\s+/', trim($name));

foreach ($name_parts as $part) {
    if ($part !== '') {
        $initials .= strtoupper(substr($part, 0, 1));
    }
}

$initials = substr($initials, 0, 2);

// Get the author's first 6 published posts.
$author_posts = new WP_Query(array(
    'post_type'           => 'post',
    'post_status'         => 'publish',
    'author'              => $author_id,
    'posts_per_page'      => 6,
    'paged'               => 1,
    'ignore_sticky_posts' => true,
));

// Collect categories from the author's posts for the topics section.
$topic_ids = array();

foreach ($author_posts->posts as $post_item) {
    $post_categories = wp_get_post_categories($post_item->ID);

    if (!empty($post_categories)) {
        $topic_ids = array_merge($topic_ids, $post_categories);
    }
}

$topic_ids = array_unique($topic_ids);
?>

<main class="gre-new-des-uk-blo-auth-pag-wrap gre-new-des-uk-blo-auth-pag-main d-flex flex-column" id="primary">

    <!-- Author profile -->
    <section>

        <div class="gre-new-des-uk-blo-auth-pag-crumbs">
            <a href="<?php echo esc_url(home_url('/')); ?>">Blog</a> /
            <a href="<?php echo esc_url(home_url('/authors/')); ?>">Authors</a> /
            <span><?php echo esc_html($name); ?></span>
        </div>

        <div class="gre-new-des-uk-blo-auth-pag-author d-flex flex-wrap align-items-start">

            <div
                class="gre-new-des-uk-blo-auth-pag-avatar rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                aria-hidden="true">
                <?php echo esc_html($initials); ?>
            </div>

            <div class="gre-new-des-uk-blo-auth-pag-author-body d-flex flex-column gap-3">

                <div class="gre-new-des-uk-blo-auth-pag-eyebrow">
                    <?php esc_html_e('Author', 'greatassignmenthelp'); ?>
                </div>

                <h1><?php echo esc_html($name); ?></h1>

                <p class="gre-new-des-uk-blo-auth-pag-bio">
                    <?php
                    echo esc_html(
                        $description ?: __('Articles and resources from our academic team.', 'greatassignmenthelp')
                    );
                    ?>
                </p>

                <div class="gre-new-des-uk-blo-auth-pag-actions d-flex flex-wrap align-items-center">
                    <a class="gre-new-des-uk-blo-auth-pag-btn gre-new-des-uk-blo-auth-pag-btn-primary"
                        href="#">
                        Follow author
                    </a>

                    <a class="gre-new-des-uk-blo-auth-pag-btn" href="#">
                        View classes
                    </a>
                </div>

                <div class="gre-new-des-uk-blo-auth-pag-social d-flex flex-wrap fw-medium">

                    <?php if ($website) : ?>
                        <a href="<?php echo esc_url($website); ?>"
                            rel="me noopener"
                            target="_blank">
                            <?php esc_html_e('Website', 'greatassignmenthelp'); ?>
                        </a>
                    <?php endif; ?>

                    <?php
                    $social_links = array(
                        'linkedin' => 'LinkedIn',
                        'x_url'    => 'X',
                        'youtube'  => 'YouTube',
                    );

                    foreach ($social_links as $key => $label) :
                        $url = get_the_author_meta($key, $author_id);

                        if ($url) :
                    ?>
                            <a href="<?php echo esc_url($url); ?>"
                                rel="me noopener"
                                target="_blank">
                                <?php echo esc_html($label); ?>
                            </a>
                    <?php
                        endif;
                    endforeach;
                    ?>

                </div>

            </div>

        </div>

    </section>

    <!-- Author topics -->
    <section class="gre-new-des-uk-blo-auth-pag-topics">

        <h2><?php esc_html_e('Writes about', 'greatassignmenthelp'); ?></h2>

        <div class="gre-new-des-uk-blo-auth-pag-chips d-flex flex-wrap">

            <?php foreach (array_slice($topic_ids, 0, 12) as $topic_id) :
                $topic = get_category($topic_id);

                if ($topic && !is_wp_error($topic)) :
            ?>

                    <a class="gre-new-des-uk-blo-auth-pag-chip"
                        href="<?php echo esc_url(get_category_link($topic)); ?>">
                        <?php echo esc_html($topic->name); ?>
                    </a>

            <?php
                endif;
            endforeach;
            ?>

        </div>

    </section>

    <!-- Author articles -->
    <section>

        <div class="gre-new-des-uk-blo-auth-pag-posts-head d-flex flex-wrap align-items-baseline justify-content-between">

            <h2>
                Articles by <?php echo esc_html($name); ?>
            </h2>

            <span class="gre-new-des-uk-blo-auth-pag-count">
                <?php echo esc_html($author_posts->found_posts); ?> articles
            </span>

        </div>

        <div class="gre-new-des-uk-blo-auth-pag-grid d-flex flex-wrap"
            id="gah-author-posts">

            <?php
            if ($author_posts->have_posts()) :
                while ($author_posts->have_posts()) :
                    $author_posts->the_post();

                    get_template_part('template-parts/author-post-card');

                endwhile;
            else :
            ?>

                <p>
                    <?php esc_html_e('No articles published yet.', 'greatassignmenthelp'); ?>
                </p>

            <?php endif; ?>

        </div>

        <?php if ($author_posts->max_num_pages > 1) : ?>

            <div class="gre-new-des-uk-blo-auth-pag-more d-flex justify-content-center">

                <button
                    type="button"
                    class="gre-new-des-uk-blo-auth-pag-btn"
                    id="gah-author-load-more"
                    data-author-id="<?php echo esc_attr($author_id); ?>"
                    data-page="1">

                    Load more articles

                </button>

            </div>

        <?php endif; ?>

    </section>

</main>

<?php
wp_reset_postdata();
?>
<?php if ($author_posts->max_num_pages > 1) : ?>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const button = document.getElementById('gah-author-load-more');
    const postsContainer = document.getElementById('gah-author-posts');

    if (!button || !postsContainer) {
        return;
    }

    // WordPress AJAX configuration.
    const ajaxUrl = <?php echo wp_json_encode(admin_url('admin-ajax.php')); ?>;
    const nonce = <?php echo wp_json_encode(wp_create_nonce('gah_author_load_more')); ?>;

    button.addEventListener('click', async function () {

        if (button.disabled) {
            return;
        }

        const authorId = button.dataset.authorId;
        const currentPage = parseInt(button.dataset.page, 10) || 1;
        const nextPage = currentPage + 1;

        const originalText = button.textContent.trim();

        // Disable button while loading.
        button.disabled = true;
        button.textContent = 'Loading...';

        // Prepare AJAX request.
        const formData = new FormData();

        formData.append('action', 'gah_author_load_more');
        formData.append('author_id', authorId);
        formData.append('page', nextPage);
        formData.append('nonce', nonce);

        try {

            const response = await fetch(ajaxUrl, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(
                    result.data && result.data.message
                        ? result.data.message
                        : 'Unable to load articles.'
                );
            }

            // Append newly loaded articles.
            if (result.data.html) {
                postsContainer.insertAdjacentHTML(
                    'beforeend',
                    result.data.html
                );
            }

            // Update current page.
            button.dataset.page = nextPage;

            // Remove button when no more articles exist.
            if (!result.data.has_more) {

                const buttonWrapper = button.closest(
                    '.gre-new-des-uk-blo-auth-pag-more'
                );

                if (buttonWrapper) {
                    buttonWrapper.remove();
                }

                return;
            }

            // Enable button for the next request.
            button.disabled = false;
            button.textContent = originalText;

        } catch (error) {

            console.error('Author articles AJAX error:', error);

            // Allow retry if request fails.
            button.disabled = false;
            button.textContent = 'Try again';

        }

    });

});
</script>

<?php endif; ?>
<?php
get_footer();
?>