<?php
$profile_name   = get_theme_mod( 'cleanfolio_profile_name', 'Seu Nome' );
$profile_bio    = get_theme_mod( 'cleanfolio_profile_bio', 'Desenvolvedor WordPress...' );
$profile_avatar = get_theme_mod( 'cleanfolio_profile_avatar' );
$status_text    = get_theme_mod( 'cleanfolio_profile_status', 'Disponível para projetos' );
$cta_text       = get_theme_mod( 'cleanfolio_profile_cta_text', 'Fale Comigo' );
$cta_url        = get_theme_mod( 'cleanfolio_profile_cta_url', 'mailto:seuemail@exemplo.com' );
?>

<div class="profile-card">
    <?php if ( $profile_avatar ) : ?>
        <img src="<?php echo esc_url( $profile_avatar ); ?>" alt="<?php echo esc_attr( $profile_name ); ?>" class="profile-avatar">
    <?php else : ?>
        <img src="https://via.placeholder.com/150" alt="Avatar" class="profile-avatar">
    <?php endif; ?>

    <h3 class="profile-name"><?php echo esc_html( $profile_name ); ?></h3>
    <p class="profile-bio"><?php echo esc_html( $profile_bio ); ?></p>

    <?php if ( $status_text ) : ?>
        <div class="status-badge">
            <span class="status-dot pulse"></span>
            <?php echo esc_html( $status_text ); ?>
        </div>
    <?php endif; ?>

    <?php if ( $cta_text && $cta_url ) : ?>
        <a href="<?php echo esc_url( $cta_url ); ?>" class="profile-cta">
            <i class="far fa-envelope"></i> <?php echo esc_html( $cta_text ); ?>
        </a>
    <?php endif; ?>
</div>