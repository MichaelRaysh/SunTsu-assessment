<?php
/**
 * Header template
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="site-header">
    <div class="site-header__inner">
        <div class="site-header__branding">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-header__logo">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/suntsulogo.svg" class="main-logo" alt="Suntsu Electronics Logo">
            </a>
        </div>
        <nav class="site-header__nav" aria-label="<?php esc_attr_e( 'Primary Menu', 'suntsu-assessment' ); ?>">
            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'site-header__menu',
                    'fallback_cb'    => false,
                )
            );
            ?>
        </nav>
    </div>
</header>

<main class="site-main">
