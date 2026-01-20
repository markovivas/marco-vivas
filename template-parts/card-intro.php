<?php
$intro_text = get_theme_mod( 'cleanfolio_left_text', 'Bem-vindo ao meu espaço digital.' );
?>

<div class="profile-card" style="margin-top: var(--spacing-md);">
    <div class="profile-info">
        <?php if ( $intro_text ) : ?>
            <p class="profile-bio" style="margin-bottom: var(--spacing-md);"><?php echo nl2br( esc_html( $intro_text ) ); ?></p>
        <?php endif; ?>
        
        <div class="social-links">
            <?php 
            for ( $i = 1; $i <= 3; $i++ ) {
                $name = get_theme_mod( "cleanfolio_social_{$i}_name" );
                $url  = get_theme_mod( "cleanfolio_social_{$i}_url" );
                $icon = get_theme_mod( "cleanfolio_social_{$i}_icon", 'fas fa-link' );

                if ( $url ) {
                    echo '<a href="' . esc_url( $url ) . '" aria-label="' . esc_attr( $name ) . '" target="_blank" rel="noopener noreferrer" title="' . esc_attr( $name ) . '"><i class="' . esc_attr( $icon ) . '"></i></a>';
                }
            }
            ?>
        </div>
    </div>
</div>