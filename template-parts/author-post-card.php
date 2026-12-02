
<a class="gre-new-des-uk-blo-auth-pag-card d-flex flex-column"
   href="<?php the_permalink(); ?>">

    <div class="gre-new-des-uk-blo-auth-pag-cover d-flex align-items-end p-3">

        <?php if (has_post_thumbnail()) : ?>

            <?php the_post_thumbnail('medium', [
                'class' => 'w-100 h-100',
                'style' => 'object-fit:cover; position:absolute; inset:0;'
            ]); ?>

        <?php endif; ?>

        <?php
        $categories = get_the_category();
        if ($categories) :
        ?>
            <span class="gre-new-des-uk-blo-auth-pag-tag">
                <?php echo esc_html($categories[0]->name); ?>
            </span>
        <?php endif; ?>

    </div>

    <div class="gre-new-des-uk-blo-auth-pag-card-body d-flex flex-column">

        <h3><?php the_title(); ?></h3>

        <p>
            <?php echo esc_html(wp_trim_words(get_the_excerpt(), 20)); ?>
        </p>

        <div class="gre-new-des-uk-blo-auth-pag-meta">
            <?php echo esc_html(get_the_date()); ?>
            ·
            <?php echo esc_html(gah_reading_time()); ?> min read
        </div>

    </div>

</a>
