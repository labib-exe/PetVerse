<?php
/**
 * PetVerse Theme Header Template
 *
 * @package PetVerse
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0A0F0D">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#primary">
    <?php esc_html_e( 'Skip to content', 'petverse' ); ?>
</a>

<div id="page" class="site">
    <!-- Floating Spatial Navigation -->
    <div class="floating-header-container">
        <header id="masthead" class="glass-surface floating-nav" role="banner">
            <div class="site-branding">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo-text" rel="home" aria-label="<?php esc_attr_e( 'PetVerse – Home', 'petverse' ); ?>">
                    PETVERSE
                </a>
            </div>

            <nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'petverse' ); ?>">
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'primary-menu',
                        'menu_id'        => 'primary-menu-list',
                        'container'      => false,
                        'menu_class'     => 'nav-links',
                        'fallback_cb'    => 'petverse_fallback_menu',
                    )
                );
                ?>
            </nav>

            <div class="nav-meta">
                <!-- Mobile menu toggle -->
                <button
                    class="mobile-menu-toggle"
                    aria-controls="site-navigation"
                    aria-expanded="false"
                    aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'petverse' ); ?>"
                >
                    <span class="toggle-bar"></span>
                    <span class="toggle-bar"></span>
                    <span class="toggle-bar"></span>
                </button>

                <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                    <a
                        href="<?php echo esc_url( wc_get_cart_url() ); ?>"
                        class="cart-contents-link"
                        aria-label="<?php
                            printf(
                                /* translators: %d: number of items in cart */
                                esc_attr__( 'View your shopping cart, %d items', 'petverse' ),
                                WC()->cart->get_cart_contents_count()
                            );
                        ?>"
                    >
                        <span class="btn-premium" style="padding: 8px 16px;">
                            <?php esc_html_e( 'CART', 'petverse' ); ?>
                            (<span class="cart-count"><?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?></span>)
                        </span>
                    </a>
                <?php endif; ?>
            </div>
        </header>
    </div>

    <div id="content" class="site-content">
