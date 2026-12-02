<form role="search" method="get" class="gah-search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <span class="gre-new-des-uk-blo-hom-pag-search-icon position-absolute">🔍</span>
    <label class="screen-reader-text" for="gah-search"><?php esc_html_e('Search for:', 'greatassignmenthelp'); ?></label>
    <input type="search" id="gah-search" class="form-control" placeholder="<?php esc_attr_e('Search articles...', 'greatassignmenthelp'); ?>" value="<?php echo get_search_query(); ?>" name="s">
    <button type="submit"><?php esc_html_e('Search', 'greatassignmenthelp'); ?></button>
</form>