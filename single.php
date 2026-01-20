<?php get_header(); ?>

    <main class="col-center">
        <?php while ( have_posts() ) : the_post(); ?>
            <?php get_template_part( 'template-parts/content', 'single' ); ?>
        <?php endwhile; ?>
    </main>

    <aside class="col-right">
        <?php get_template_part( 'template-parts/profile', 'right' ); ?>
        <?php get_template_part( 'template-parts/card', 'intro' ); ?>
    </aside>

<?php get_footer(); ?>