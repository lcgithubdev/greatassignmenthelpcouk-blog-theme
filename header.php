<?php if (!defined('ABSPATH')) {
  exit;
} ?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>
  <a class="screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'greatassignmenthelp'); ?></a>
  <header class="gre-new-des-uk-blo-hom-pag-header sticky-top">
    <div class="container gre-new-des-uk-blo-hom-pag-container d-flex justify-content-between align-items-center flex-wrap gap-3">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="gre-new-des-uk-blo-hom-pag-logo d-flex align-items-center">
        <?php if (has_custom_logo()) {
          the_custom_logo();
        } else { ?>
          <span class="gre-new-des-uk-blo-hom-pag-logo-mark d-flex align-items-center justify-content-center">G</span><?php bloginfo('name'); ?>
        <?php } ?>
      </a>
      <nav class="d-flex align-items-center gap-3" aria-label="<?php esc_attr_e('Main navigation', 'greatassignmenthelp'); ?>">
        <?php wp_nav_menu(array('theme_location' => 'primary', 'container' => false, 'menu_class' => 'list-unstyled d-flex flex-wrap align-items-center gap-3 mb-0', 'fallback_cb' => false, 'depth' => 1)); ?>
        <?php $login = get_theme_mod('gah_login_url');
        $order = get_theme_mod('gah_order_url'); ?>
        <?php if ($login) : ?><a href="<?php echo esc_url($login); ?>" class="gre-new-des-uk-blo-hom-pag-btn gre-new-des-uk-blo-hom-pag-btn-outline d-inline-flex align-items-center justify-content-center"><?php esc_html_e('Log In', 'greatassignmenthelp'); ?></a><?php endif; ?>
        <?php if ($order) : ?><a href="<?php echo esc_url($order); ?>" class="gre-new-des-uk-blo-hom-pag-btn gre-new-des-uk-blo-hom-pag-btn-primary d-inline-flex align-items-center justify-content-center"><?php esc_html_e('Order Now', 'greatassignmenthelp'); ?></a><?php endif; ?>
      </nav>
    </div>
  </header>