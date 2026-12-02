<footer class="gah-footer">
  <div class="container gre-new-des-uk-blo-hom-pag-container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <span><?php echo esc_html(get_bloginfo('name')); ?> © <?php echo esc_html(date_i18n('Y')); ?></span>
    <?php wp_nav_menu(array('theme_location' => 'footer', 'container' => 'nav', 'container_aria_label' => __('Footer navigation', 'greatassignmenthelp'), 'menu_class' => 'list-unstyled d-flex flex-wrap gap-3 mb-0', 'fallback_cb' => false)); ?>
  </div>
</footer>
<?php wp_footer(); ?>
</body>

</html>