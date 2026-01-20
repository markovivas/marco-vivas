<?php
/**
 * Template part for displaying the hero section
 */
?>
<section class="hero-section content-card animate-fade-in">
    <div class="hero-content">
        <h1 class="hero-title">
            <?php echo esc_html( get_theme_mod( 'cleanfolio_hero_title', 'Olá, eu crio experiências digitais.' ) ); ?>
        </h1>
        <p class="hero-description">
            <?php echo nl2br( esc_html( get_theme_mod( 'cleanfolio_hero_desc', 'Bem-vindo ao meu portfólio minimalista.' ) ) ); ?>
        </p>
    </div>
    <div class="hero-actions">
        <a href="#contact" class="btn btn-primary">Entrar em Contato</a>
        <a href="#portfolio" class="btn btn-outline">Ver Projetos</a>
    </div>
</section>