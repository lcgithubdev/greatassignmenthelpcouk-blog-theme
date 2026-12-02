<?php

/**
 * Great Assignment Help theme functions.
 * PHP 7.4 compatible.
 */
if (!defined('ABSPATH')) {
    exit;
}

define('GAH_THEME_VERSION', '1.0.0');
define('GAH_THEME_SLUG', 'greatassignmenthelp');

function gah_setup()
{
    load_theme_textdomain('greatassignmenthelp', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('custom-logo', array('height' => 80, 'width' => 320, 'flex-height' => true, 'flex-width' => true));
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('wp-block-styles');
    add_theme_support('editor-styles');
    add_image_size('gah-card', 720, 440, true);
    add_image_size('gah-featured', 1200, 650, true);
    register_nav_menus(array(
        'primary' => __('Primary Navigation', 'greatassignmenthelp'),
        'footer' => __('Footer Navigation', 'greatassignmenthelp'),
    ));
}
add_action('after_setup_theme', 'gah_setup');

function gah_assets()
{
    wp_enqueue_style('gah-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap', array(), null);
    wp_enqueue_style('gah-bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css', array(), '5.3.3');
    wp_enqueue_style('gah-style', get_stylesheet_uri(), array('gah-bootstrap', 'gah-fonts'), GAH_THEME_VERSION);
    wp_enqueue_script('gah-bootstrap', get_template_directory_uri() . '/assets/js/bootstrap.bundle.min.js', array(), '5.3.3', true);
    wp_enqueue_script('gah-theme', get_template_directory_uri() . '/assets/js/theme.js', array(), GAH_THEME_VERSION, true);
}
add_action('wp_enqueue_scripts', 'gah_assets');

function gah_widgets_init()
{
    register_sidebar(array(
        'name' => __('Blog Sidebar', 'greatassignmenthelp'),
        'id' => 'blog-sidebar',
        'description' => __('Widgets displayed in the article sidebar.', 'greatassignmenthelp'),
        'before_widget' => '<section class="gre-new-des-uk-blo-cont-pag-scard widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h4 class="widget-title">',
        'after_title' => '</h4>',
    ));
}
add_action('widgets_init', 'gah_widgets_init');

function gah_excerpt_length($length)
{
    return 24;
}
add_filter('excerpt_length', 'gah_excerpt_length', 99);
function gah_excerpt_more($more)
{
    return '…';
}
add_filter('excerpt_more', 'gah_excerpt_more');

function gah_reading_time($post_id = 0)
{
    $post = get_post($post_id ? $post_id : get_the_ID());
    if (!$post) {
        return 1;
    }
    $words = str_word_count(wp_strip_all_tags(strip_shortcodes($post->post_content)));
    return max(1, (int) ceil($words / 220));
}

function gah_post_card($post_id = 0, $featured = false)
{
    $post_id = $post_id ? $post_id : get_the_ID();
    $categories = get_the_category($post_id);
    $category = !empty($categories) ? $categories[0]->name : __('Resources', 'greatassignmenthelp');
    $classes = $featured ? 'gre-new-des-uk-blo-hom-pag-featured' : 'gre-new-des-uk-blo-hom-pag-card';
?>
    <a class="<?php echo esc_attr($classes); ?> <?php echo $featured ? 'row' : 'd-flex flex-column h-100'; ?>" href="<?php echo esc_url(get_permalink($post_id)); ?>">
        <?php if (has_post_thumbnail($post_id)) : ?>
            <div class="<?php echo $featured ? 'gre-new-des-uk-blo-hom-pag-featured-thumb col-lg-6' : 'gre-new-des-uk-blo-hom-pag-thumb'; ?> position-relative">
                <?php echo get_the_post_thumbnail($post_id, $featured ? 'gah-featured' : 'gah-card', array('class' => $featured ? 'w-100 h-100 object-fit-cover' : 'gah-card-image')); ?>
            </div>
        <?php else : ?>
            <div class="<?php echo $featured ? 'gre-new-des-uk-blo-hom-pag-featured-thumb col-lg-6' : 'gre-new-des-uk-blo-hom-pag-thumb'; ?> position-relative d-flex align-items-center justify-content-center">📘</div>
        <?php endif; ?>
        <div class="<?php echo $featured ? 'gre-new-des-uk-blo-hom-pag-featured-body col-lg-6 d-flex flex-column justify-content-center' : 'gre-new-des-uk-blo-hom-pag-card-body'; ?>">
            <span class="<?php echo $featured ? 'gre-new-des-uk-blo-hom-pag-featured-tag' : 'gre-new-des-uk-blo-hom-pag-tag'; ?>"><?php echo esc_html($category); ?></span>
            <?php if ($featured) : ?><h2><?php echo esc_html(get_the_title($post_id)); ?></h2><?php else : ?><h3><?php echo esc_html(get_the_title($post_id)); ?></h3><?php endif; ?>
            <p><?php echo esc_html(get_the_excerpt($post_id)); ?></p>
            <div class="<?php echo $featured ? 'gre-new-des-uk-blo-hom-pag-featured-meta' : 'gre-new-des-uk-blo-hom-pag-meta'; ?> d-flex flex-wrap align-items-center">
                <span><?php echo esc_html(get_the_date('', $post_id)); ?></span>
                <span><?php echo esc_html(sprintf(__('%d min read', 'greatassignmenthelp'), gah_reading_time($post_id))); ?></span>
                <?php if ($featured) : ?><span class="d-flex align-items-center gap-2"><span class="gre-new-des-uk-blo-hom-pag-avatar d-flex align-items-center justify-content-center rounded-circle"><?php echo esc_html(strtoupper(substr(get_the_author_meta('display_name', get_post_field('post_author', $post_id)), 0, 1))); ?></span><?php echo esc_html(get_the_author_meta('display_name', get_post_field('post_author', $post_id))); ?></span><?php endif; ?>
            </div>
        </div>
    </a>
<?php
}

function gah_pagination()
{
    the_posts_pagination(array(
        'mid_size' => 2,
        'prev_text' => __('← Previous', 'greatassignmenthelp'),
        'next_text' => __('Next →', 'greatassignmenthelp'),
        'screen_reader_text' => __('Posts navigation', 'greatassignmenthelp'),
        'class' => 'gah-pagination',
    ));
}

/* Theme settings: header links and optional GitHub update source. */
function gah_customize_register($wp_customize)
{
    $wp_customize->add_section('gah_header_options', array('title' => __('Great Assignment Help', 'greatassignmenthelp'), 'priority' => 35));
    $fields = array(
        'gah_login_url' => array(__('Login URL', 'greatassignmenthelp'), ''),
        'gah_order_url' => array(__('Order URL', 'greatassignmenthelp'), ''),
        'gah_blog_heading' => array(__('Blog heading', 'greatassignmenthelp'), __('Academic Resources & Study Guides', 'greatassignmenthelp')),
        'gah_blog_intro' => array(__('Blog introduction', 'greatassignmenthelp'), __('Free, practical guides on essay structure, referencing, dissertations and study strategy — written by our academic team.', 'greatassignmenthelp')),
    );
    foreach ($fields as $id => $field) {
        $wp_customize->add_setting($id, array('default' => $field[1], 'sanitize_callback' => $id === 'gah_login_url' || $id === 'gah_order_url' ? 'esc_url_raw' : 'sanitize_text_field'));
        $wp_customize->add_control($id, array('label' => $field[0], 'section' => 'gah_header_options', 'type' => 'text'));
    }
}
add_action('customize_register', 'gah_customize_register');

/* GitHub Releases updater. Create a release asset named greatassignmenthelpcouk-blog-theme.zip.
 * The ZIP must contain a top-level folder named greatassignmenthelp/.
 */
function gah_update_settings_page()
{
    add_theme_page(__('Theme Updates', 'greatassignmenthelp'), __('Theme Updates', 'greatassignmenthelp'), 'manage_options', 'gah-theme-updates', 'gah_update_settings_html');
}
add_action('admin_menu', 'gah_update_settings_page');

function gah_update_settings_html()
{
    if (!current_user_can('manage_options')) {
        return;
    }
    if (isset($_POST['gah_save_update_settings']) && check_admin_referer('gah_update_settings')) {
        update_option('gah_github_repo', sanitize_text_field(isset($_POST['gah_github_repo']) ? wp_unslash($_POST['gah_github_repo']) : ''));
        update_option('gah_github_asset', sanitize_file_name(isset($_POST['gah_github_asset']) ? wp_unslash($_POST['gah_github_asset']) : 'greatassignmenthelpcouk-blog-theme.zip'));
        echo '<div class="updated"><p>' . esc_html__('Update settings saved.', 'greatassignmenthelp') . '</p></div>';
    }
    $repo = get_option('gah_github_repo', '');
    $asset = get_option('gah_github_asset', 'greatassignmenthelpcouk-blog-theme.zip');
?>
    <div class="wrap">
        <h1><?php esc_html_e('Great Assignment Help – Theme Updates', 'greatassignmenthelp'); ?></h1>
        <p><?php esc_html_e('Connect this theme to a public GitHub repository. Publish each version as a GitHub Release and attach a ZIP named as configured below.', 'greatassignmenthelp'); ?></p>
        <form method="post"><?php wp_nonce_field('gah_update_settings'); ?>
            <table class="form-table">
                <tr>
                    <th><label for="gah_github_repo"><?php esc_html_e('GitHub repository', 'greatassignmenthelp'); ?></label></th>
                    <td><input class="regular-text" id="gah_github_repo" name="gah_github_repo" value="<?php echo esc_attr($repo); ?>" placeholder="owner/repository">
                        <p class="description"><?php esc_html_e('Example: yourname/greatassignmenthelp-theme', 'greatassignmenthelp'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th><label for="gah_github_asset"><?php esc_html_e('Release ZIP asset', 'greatassignmenthelp'); ?></label></th>
                    <td><input class="regular-text" id="gah_github_asset" name="gah_github_asset" value="<?php echo esc_attr($asset); ?>"></td>
                </tr>
            </table>
            <p><button class="button button-primary" name="gah_save_update_settings" value="1"><?php esc_html_e('Save settings', 'greatassignmenthelp'); ?></button></p>
        </form>
        <p><?php esc_html_e('After publishing a release, visit Dashboard → Updates and check for updates. The release ZIP must have greatassignmenthelp/ as its top-level folder.', 'greatassignmenthelp'); ?></p>
    </div>
<?php
}

function gah_github_latest_release()
{
    $repo = trim((string) get_option('gah_github_repo', ''));
    if (!$repo || !preg_match('~^[A-Za-z0-9_.-]+/[A-Za-z0-9_.-]+$~', $repo)) {
        return false;
    }
    $cached = get_transient('gah_github_latest_release');
    if ($cached !== false) {
        return $cached;
    }
    $response = wp_remote_get('https://api.github.com/repos/' . rawurlencode(strstr($repo, '/', true)) . '/' . rawurlencode(substr($repo, strpos($repo, '/') + 1)) . '/releases/latest', array(
        'timeout' => 10,
        'headers' => array('Accept' => 'application/vnd.github+json', 'User-Agent' => 'GreatAssignmentHelp-WordPress-Theme'),
    ));
    if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
        return false;
    }
    $data = json_decode(wp_remote_retrieve_body($response), true);
    if (!is_array($data) || empty($data['tag_name']) || empty($data['assets'])) {
        return false;
    }
    $asset_name = get_option('gah_github_asset', 'greatassignmenthelpcouk-blog-theme.zip');
    $package = '';
    foreach ($data['assets'] as $asset) {
        if (!empty($asset['name']) && $asset['name'] === $asset_name && !empty($asset['browser_download_url'])) {
            $package = esc_url_raw($asset['browser_download_url']);
            break;
        }
    }
    if (!$package) {
        return false;
    }
    $release = array('version' => ltrim(sanitize_text_field($data['tag_name']), 'vV'), 'package' => $package, 'url' => esc_url_raw(isset($data['html_url']) ? $data['html_url'] : ''));
    set_transient('gah_github_latest_release', $release, 15 * MINUTE_IN_SECONDS);
    return $release;
}

function gah_check_for_theme_update($transient)
{
    if (empty($transient->checked)) {
        return $transient;
    }
    $release = gah_github_latest_release();
    if (!$release || !isset($transient->checked[GAH_THEME_SLUG])) {
        return $transient;
    }
    if (version_compare($release['version'], $transient->checked[GAH_THEME_SLUG], '>')) {
        $transient->response[GAH_THEME_SLUG] = array(
            'theme' => GAH_THEME_SLUG,
            'new_version' => $release['version'],
            'url' => $release['url'],
            'package' => $release['package'],
        );
    }
    return $transient;
}
add_filter('pre_set_site_transient_update_themes', 'gah_check_for_theme_update');

function gah_theme_api_info($result, $action, $args)
{
    if ($action !== 'theme_information' || empty($args->slug) || $args->slug !== GAH_THEME_SLUG) {
        return $result;
    }
    $release = gah_github_latest_release();
    if (!$release) {
        return $result;
    }
    return (object) array(
        'name' => 'Great Assignment Help',
        'slug' => GAH_THEME_SLUG,
        'version' => $release['version'],
        'author' => '<a href="https://wordpress.org/">Great Assignment Help</a>',
        'homepage' => $release['url'],
        'download_link' => $release['package'],
        'sections' => array('description' => __('A responsive editorial theme for Great Assignment Help.', 'greatassignmenthelp')),
    );
}
add_filter('themes_api', 'gah_theme_api_info', 10, 3);

function gah_clear_release_cache($option, $old_value, $value)
{
    if ($option === 'gah_github_repo' || $option === 'gah_github_asset') {
        delete_transient('gah_github_latest_release');
    }
}
add_action('updated_option', 'gah_clear_release_cache', 10, 3);

/* Add useful metadata in the document head without replacing SEO plugins. */
function gah_author_archive_description()
{
    if (is_author()) {
        $description = get_the_author_meta('description');
        if ($description) {
            echo '<meta name="description" content="' . esc_attr(wp_trim_words(wp_strip_all_tags($description), 28)) . '">' . "\n";
        }
    }
}
add_action('wp_head', 'gah_author_archive_description', 2);


function gah_author_load_more() {

    // Verify AJAX nonce.
    check_ajax_referer('gah_author_load_more', 'nonce');

    $author_id = isset($_POST['author_id'])
        ? absint($_POST['author_id'])
        : 0;

    $page = isset($_POST['page'])
        ? absint($_POST['page'])
        : 0;

    // Validate request.
    if (!$author_id || !$page || !get_user_by('ID', $author_id)) {
        wp_send_json_error(array(
            'message' => 'Invalid author or page.'
        ), 400);
    }

    // Query author's published articles.
    $query = new WP_Query(array(
        'post_type'           => 'post',
        'post_status'         => 'publish',
        'author'              => $author_id,
        'posts_per_page'      => 6,
        'paged'               => $page,
        'ignore_sticky_posts' => true,
        'no_found_rows'       => false,
    ));

    // No more pages available.
    if ($page > $query->max_num_pages) {
        wp_send_json_success(array(
            'html'     => '',
            'loaded'   => 0,
            'has_more' => false,
        ));
    }

    ob_start();

    if ($query->have_posts()) {

        while ($query->have_posts()) {
            $query->the_post();

            get_template_part('template-parts/author-post-card');
        }
    }

    $html = ob_get_clean();

    $loaded = (int) $query->post_count;
    $has_more = $page < $query->max_num_pages;

    wp_reset_postdata();

    wp_send_json_success(array(
        'html'     => $html,
        'loaded'   => $loaded,
        'has_more' => $has_more,
    ));
}

add_action('wp_ajax_gah_author_load_more', 'gah_author_load_more');
add_action('wp_ajax_nopriv_gah_author_load_more', 'gah_author_load_more');
