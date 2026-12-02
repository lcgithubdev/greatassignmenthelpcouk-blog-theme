<?php
if (post_password_required()) {
    return;
}
?>
<div id="comments" class="comments-area">
    <?php if (have_comments()) : ?><h3><?php printf(esc_html(_nx('One response to “%2$s”', '%1$s responses to “%2$s”', get_comments_number(), 'comments title', 'greatassignmenthelp')), number_format_i18n(get_comments_number()), get_the_title()); ?></h3>
        <ol class="comment-list"><?php wp_list_comments(array('style' => 'ol', 'short_ping' => true)); ?></ol><?php the_comments_navigation();
                                                                                                            endif; ?>
    <?php if (!comments_open() && get_comments_number()) : ?><p><?php esc_html_e('Comments are closed.', 'greatassignmenthelp'); ?></p><?php endif; ?>
    <?php comment_form(); ?>
</div>