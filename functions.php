<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Segurança
}

function cleanfolio_setup() {
    // Suporte a Título da Página
    add_theme_support( 'title-tag' );
    
    // Suporte a Imagens Destacadas
    add_theme_support( 'post-thumbnails' );
    add_image_size( 'cleanfolio-featured', 800, 450, false ); // Ajuste sem cortes (esticar via CSS)
    add_image_size( 'cleanfolio-avatar', 150, 150, true ); 

    // Suporte a Logo Customizado
    add_theme_support( 'custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // Suporte a HTML5
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Registrar Menus
    register_nav_menus( array(
        'primary' => __( 'Menu Principal', 'cleanfolio' ),
        'footer'  => __( 'Menu do Rodapé', 'cleanfolio' ),
    ) );
}
add_action( 'after_setup_theme', 'cleanfolio_setup' );

function cleanfolio_scripts() {
    // Fonts: Inter & JetBrains Mono (para código)
    wp_enqueue_style( 'google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap', array(), null );
    
    // Icons: FontAwesome (CDN para exemplo, idealmente local ou SVG direto)
    wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0' );

    // Carrega o style.css
    wp_enqueue_style( 'cleanfolio-style', get_stylesheet_uri(), array(), '1.1.0' );

    // Carrega script do tema (Funcionalidades JS)
    wp_enqueue_script( 'cleanfolio-script', get_template_directory_uri() . '/js/theme-scripts.js', array('jquery'), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'cleanfolio_scripts' );

function cleanfolio_customize_register( $wp_customize ) {
    // --- Seção: Hero (Conteúdo Central) ---
    $wp_customize->add_section( 'cleanfolio_hero_section', array(
        'title'    => __( 'Hero / Destaque Central', 'cleanfolio' ),
        'priority' => 28,
    ) );

    $wp_customize->add_setting( 'cleanfolio_hero_title', array(
        'default'           => 'Olá, eu crio experiências digitais.',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'cleanfolio_hero_title', array(
        'label'    => __( 'Título Principal', 'cleanfolio' ),
        'section'  => 'cleanfolio_hero_section',
        'type'     => 'text',
    ) );

    $wp_customize->add_setting( 'cleanfolio_hero_desc', array(
        'default'           => 'Bem-vindo ao meu portfólio minimalista.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );
    $wp_customize->add_control( 'cleanfolio_hero_desc', array(
        'label'    => __( 'Descrição', 'cleanfolio' ),
        'section'  => 'cleanfolio_hero_section',
        'type'     => 'textarea',
    ) );

    // --- Seção: Perfil Esquerdo (Intro) ---
    $wp_customize->add_section( 'cleanfolio_left_profile_section', array(
        'title'    => __( 'Perfil Esquerdo (Intro)', 'cleanfolio' ),
        'priority' => 29,
    ) );

    $wp_customize->add_setting( 'cleanfolio_left_avatar', array(
        'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'cleanfolio_left_avatar', array(
        'label'    => __( 'Avatar / Imagem', 'cleanfolio' ),
        'section'  => 'cleanfolio_left_profile_section',
    ) ) );

    $wp_customize->add_setting( 'cleanfolio_left_text', array(
        'default'           => 'Bem-vindo ao meu espaço digital.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );
    $wp_customize->add_control( 'cleanfolio_left_text', array(
        'label'    => __( 'Texto de Introdução', 'cleanfolio' ),
        'section'  => 'cleanfolio_left_profile_section',
        'type'     => 'textarea',
    ) );

    // --- Redes Sociais (Perfil Esquerdo) ---
    $wp_customize->add_setting( 'cleanfolio_social_info', array( 'type' => 'info_control', 'capability' => 'edit_theme_options', 'sanitize_callback' => 'esc_attr', ) );
    $wp_customize->add_control( new WP_Customize_Control( $wp_customize, 'cleanfolio_social_info', array(
        'label'    => __( 'Redes Sociais', 'cleanfolio' ),
        'section'  => 'cleanfolio_left_profile_section',
        'settings' => 'cleanfolio_social_info',
        'type'     => 'hidden', 
        'description' => __( 'Configure até 3 redes sociais abaixo.', 'cleanfolio' )
    ) ) );

    for ( $i = 1; $i <= 3; $i++ ) {
        // Nome
        $wp_customize->add_setting( "cleanfolio_social_{$i}_name", array(
            'default'           => '',
            'sanitize_callback' => 'sanitize_text_field',
        ) );
        $wp_customize->add_control( "cleanfolio_social_{$i}_name", array(
            'label'    => sprintf( __( 'Rede Social %d: Nome', 'cleanfolio' ), $i ),
            'section'  => 'cleanfolio_left_profile_section',
            'type'     => 'text',
        ) );

        // URL
        $wp_customize->add_setting( "cleanfolio_social_{$i}_url", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ) );
        $wp_customize->add_control( "cleanfolio_social_{$i}_url", array(
            'label'    => sprintf( __( 'Rede Social %d: URL', 'cleanfolio' ), $i ),
            'section'  => 'cleanfolio_left_profile_section',
            'type'     => 'url',
        ) );

        // Ícone (Classe CSS)
        $wp_customize->add_setting( "cleanfolio_social_{$i}_icon", array(
            'default'           => 'fas fa-link',
            'sanitize_callback' => 'sanitize_text_field',
        ) );
        $wp_customize->add_control( "cleanfolio_social_{$i}_icon", array(
            'label'       => sprintf( __( 'Rede Social %d: Ícone (Classe FontAwesome)', 'cleanfolio' ), $i ),
            'description' => __( 'Ex: fab fa-github, fab fa-twitter, fab fa-instagram', 'cleanfolio' ),
            'section'     => 'cleanfolio_left_profile_section',
            'type'        => 'text',
        ) );
    }

    // --- Seção: Perfil Lateral (Direita) ---
    // Seção de Perfil
    $wp_customize->add_section( 'cleanfolio_profile_section', array(
        'title'    => __( 'Perfil Lateral', 'cleanfolio' ),
        'priority' => 30,
    ) );

    // Configuração: Nome
    $wp_customize->add_setting( 'cleanfolio_profile_name', array(
        'default'           => 'Seu Nome',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'cleanfolio_profile_name', array(
        'label'    => __( 'Nome do Perfil', 'cleanfolio' ),
        'section'  => 'cleanfolio_profile_section',
        'type'     => 'text',
    ) );

    // Configuração: Bio
    $wp_customize->add_setting( 'cleanfolio_profile_bio', array(
        'default'           => 'Desenvolvedor WordPress & Designer UI/UX apaixonado por código limpo.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );
    $wp_customize->add_control( 'cleanfolio_profile_bio', array(
        'label'    => __( 'Biografia', 'cleanfolio' ),
        'section'  => 'cleanfolio_profile_section',
        'type'     => 'textarea',
    ) );

    // Configuração: Avatar (Upload de Imagem)
    $wp_customize->add_setting( 'cleanfolio_profile_avatar', array(
        'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'cleanfolio_profile_avatar', array(
        'label'    => __( 'Foto de Perfil', 'cleanfolio' ),
        'section'  => 'cleanfolio_profile_section',
    ) ) );

    // Configuração: Status (Badge)
    $wp_customize->add_setting( 'cleanfolio_profile_status', array(
        'default'           => 'Disponível para projetos',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'cleanfolio_profile_status', array(
        'label'    => __( 'Status (Badge)', 'cleanfolio' ),
        'description' => __( 'Ex: Disponível para projetos', 'cleanfolio' ),
        'section'  => 'cleanfolio_profile_section',
        'type'     => 'text',
    ) );

    // Configuração: Botão de Contato (Texto)
    $wp_customize->add_setting( 'cleanfolio_profile_cta_text', array(
        'default'           => 'Fale Comigo',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'cleanfolio_profile_cta_text', array(
        'label'    => __( 'Botão de Contato: Texto', 'cleanfolio' ),
        'section'  => 'cleanfolio_profile_section',
        'type'     => 'text',
    ) );

    // Configuração: Botão de Contato (URL)
    $wp_customize->add_setting( 'cleanfolio_profile_cta_url', array(
        'default'           => 'mailto:seuemail@exemplo.com',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( 'cleanfolio_profile_cta_url', array(
        'label'    => __( 'Botão de Contato: Link/URL', 'cleanfolio' ),
        'section'  => 'cleanfolio_profile_section',
        'type'     => 'url',
    ) );
}
add_action( 'customize_register', 'cleanfolio_customize_register' );
