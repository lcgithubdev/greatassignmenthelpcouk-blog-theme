<?php get_header(); ?>
<main id="primary" class="container gre-new-des-uk-blo-cont-pag-wrap py-5">
    <?php while (have_posts()) : the_post(); ?><article class="gre-new-des-uk-blo-cont-pag-body">
            <h1><?php the_title(); ?></h1>
            <div class="gah-article-content"><?php the_content(); ?></div>
        </article><?php endwhile; ?>
</main>
<?php get_footer(); ?>