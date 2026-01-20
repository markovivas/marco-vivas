<?php
/**
 * Template part for the left profile sidebar
 */
?>
<div class="profile-card left-profile-card">
    <?php 
    $left_avatar = get_theme_mod( 'cleanfolio_left_avatar' );
    if ( $left_avatar ) {
        echo '<div class="profile-avatar-wrapper">';
        echo '<img src="' . esc_url( $left_avatar ) . '" class="profile-avatar" alt="Intro">';
        echo '</div>';
    }
    ?>
    <div class="profile-info">
        <p class="profile-bio"><?php echo nl2br( esc_html( get_theme_mod( 'cleanfolio_left_text', 'Bem-vindo ao meu espaço digital.' ) ) ); ?></p>
        
        <div class="social-links">
            <?php 
            for ( $i = 1; $i <= 3; $i++ ) {
                $name = get_theme_mod( "cleanfolio_social_{$i}_name" );
                $url  = get_theme_mod( "cleanfolio_social_{$i}_url" );
                $icon = get_theme_mod( "cleanfolio_social_{$i}_icon", 'fas fa-link' );

                if ( $name && $url ) {
                    echo '<a href="' . esc_url( $url ) . '" aria-label="' . esc_attr( $name ) . '" target="_blank" rel="noopener noreferrer" title="' . esc_attr( $name ) . '">';
                    echo '<i class="' . esc_attr( $icon ) . '"></i>';
                    echo '</a>';
                }
            }
            ?>
        </div>
    </div>
</div>