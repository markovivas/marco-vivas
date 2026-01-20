<?php
/**
 * Template part for displaying page content
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('content-card animate-slide-up'); ?>>
    
    <?php if ( has_post_thumbnail() ) : ?>
        <div class="post-thumbnail-wrapper" style="margin-bottom: var(--spacing-lg); border-radius: var(--radius-md);">
            <?php the_post_thumbnail('cleanfolio-featured'); ?>
        </div>
    <?php endif; ?>

    <header class="entry-header">
        <h1 class="entry-title" style="font-size: 2.25rem; margin-bottom: var(--spacing-lg);"><?php the_title(); ?></h1>
    </header>

    <div class="entry-content">
        <?php the_content(); ?>
    </div>
</article>