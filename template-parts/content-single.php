<?php
/**
 * Template part for displaying single post content
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('content-card animate-slide-up'); ?>>
    
    <?php if ( has_post_thumbnail() ) : ?>
        <div class="post-thumbnail-wrapper" style="margin-bottom: var(--spacing-lg); border-radius: var(--radius-md);">
            <?php the_post_thumbnail('cleanfolio-featured'); ?>
        </div>
    <?php endif; ?>

    <header class="entry-header">
        <div class="entry-meta">
            <span class="posted-on">
                <i class="far fa-calendar-alt"></i> <?php echo get_the_date(); ?>
            </span>
            <span class="cat-links">
                <i class="far fa-folder"></i> <?php the_category(', '); ?>
            </span>
        </div>
        
        <h1 class="entry-title" style="font-size: 2.25rem; margin-top: var(--spacing-sm);"><?php the_title(); ?></h1>
    </header>

    <div class="entry-content">
        <?php the_content(); ?>
    </div>

    <footer class="entry-footer" style="margin-top: var(--spacing-lg); padding-top: var(--spacing-md); border-top: 1px solid var(--color-border);">
        <?php the_tags('<span class="tag-links"><i class="fas fa-tags"></i> ', ', ', '</span>'); ?>
    </footer>
</article>

<?php 
if ( comments_open() || get_comments_number() ) :
    comments_template();
endif;
?>