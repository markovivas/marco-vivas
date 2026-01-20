<?php get_header(); ?>

    <!-- COLUNA 2: Conteúdo Central -->
    <main class="col-center">
        
        <?php get_template_part( 'template-parts/content', 'hero' ); ?>

        <div class="posts-feed">
            <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                
                <?php get_template_part( 'template-parts/content' ); ?>

            <?php endwhile; else : ?>
                <div class="content-card">
                    <p>Nenhum conteúdo encontrado.</p>
                </div>
            <?php endif; ?>
        </div>

    </main>

    <!-- COLUNA 3: Perfil Direito -->
    <aside class="col-right">
        <?php get_template_part( 'template-parts/profile', 'right' ); ?>
        <?php get_template_part( 'template-parts/card', 'intro' ); ?>
    </aside>

<?php get_footer(); ?>