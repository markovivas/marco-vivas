<?php
/**
 * Template part for displaying posts
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('content-card post-card animate-slide-up'); ?>>
    
    <?php if ( has_post_thumbnail() ) : ?>
        <a href="<?php the_permalink(); ?>" class="post-thumbnail-link">
            <div class="post-thumbnail-wrapper">
                <?php the_post_thumbnail('cleanfolio-featured', array('loading' => 'lazy')); ?>
            </div>
        </a>
    <?php endif; ?>

    <div class="post-content">
        <header class="entry-header">
            <div class="entry-meta">
                <span class="posted-on">
                    <i class="far fa-calendar-alt"></i> <?php echo get_the_date(); ?>
                </span>
                <span class="cat-links">
                    <i class="far fa-folder"></i> <?php the_category(', '); ?>
                </span>
            </div>

            <h2 class="entry-title">
                <a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a>
            </h2>
        </header>

        <div class="entry-excerpt">
            <?php the_excerpt(); ?>
        </div>

        <footer class="entry-footer">
            <a href="<?php the_permalink(); ?>" class="read-more-link">
                Ler mais <i class="fas fa-arrow-right"></i>
            </a>
        </footer>
    </div>
</article>