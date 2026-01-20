<?php
$intro_text = get_theme_mod( 'cleanfolio_left_text', 'Bem-vindo ao meu espaço digital.' );
?>
<?php if ( $intro_text ) : ?>
    <div class="content-card intro-card" style="margin-top: 1.5rem; text-align: center; color: var(--color-text-muted);">
        <p><?php echo nl2br( esc_html( $intro_text ) ); ?></p>
    </div>
<?php endif; ?>