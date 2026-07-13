<?php
/**
 * PetVerse Theme Functions and Definitions
 *
 * @package PetVerse
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// ── Constants ──────────────────────────────────────────────────────────────────
define( 'PETVERSE_VERSION', '1.0.0' );
define( 'PETVERSE_DIR', get_template_directory() );
define( 'PETVERSE_URI', get_template_directory_uri() );

// ── Autoloader & Core Interfaces ───────────────────────────────────────────────
require_once PETVERSE_DIR . '/inc/class-autoloader.php';
require_once PETVERSE_DIR . '/inc/traits/trait-singleton.php';
require_once PETVERSE_DIR . '/inc/interfaces/interface-setup.php';

// ── Initialize PSR-4 Autoloader ────────────────────────────────────────────────
\PetVerse\Autoloader::register();

// ── Custom Taxonomies ──────────────────────────────────────────────────────────
require PETVERSE_DIR . '/inc/custom-taxonomies.php';

// ── AJAX subsystems (will migrate to individual plugins in Phase 2) ────────────
require PETVERSE_DIR . '/inc/ajax-search.php';
require PETVERSE_DIR . '/inc/wishlist.php';
require PETVERSE_DIR . '/inc/compare.php';
require PETVERSE_DIR . '/inc/subscription-logic.php';
require PETVERSE_DIR . '/inc/rewards-system.php';

// ── Bootstrap Core Setup ───────────────────────────────────────────────────────
\PetVerse\Classes\Theme_Setup::get_instance()->register();

// ── Fallback Navigation Menu ───────────────────────────────────────────────────
/**
 * Render a basic fallback menu when no menu is assigned.
 */
function petverse_fallback_menu(): void {
    echo '<ul class="nav-links">';
    echo '<li><a href="' . esc_url( home_url( '/shop/' ) ) . '">' . esc_html__( 'Shop Dogs', 'petverse' ) . '</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/shop/' ) ) . '">' . esc_html__( 'Shop Cats', 'petverse' ) . '</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/care/' ) ) . '">' . esc_html__( 'Vet Care', 'petverse' ) . '</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/autoship/' ) ) . '">' . esc_html__( 'Autoship', 'petverse' ) . '</a></li>';
    echo '</ul>';
}

// ── WooCommerce HPOS Compatibility Declaration ─────────────────────────────────
add_action(
    'before_woocommerce_init',
    function (): void {
        if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
            \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
        }
    }
);

// ── Add body class when WooCommerce is active ──────────────────────────────────
add_filter(
    'body_class',
    function ( array $classes ): array {
        if ( class_exists( 'WooCommerce' ) ) {
            $classes[] = 'woocommerce-active';
        }
        return $classes;
    }
);

// ── Remove WordPress generator tag for security ────────────────────────────────
remove_action( 'wp_head', 'wp_generator' );

// ── Schema.org JSON-LD structured data for the organisation ───────────────────
add_action(
    'wp_head',
    function (): void {
        if ( ! is_front_page() ) {
            return;
        }
        $schema = array(
            '@context' => 'https://schema.org',
            '@type'    => 'Organization',
            'name'     => esc_html( get_bloginfo( 'name' ) ),
            'url'      => esc_url( home_url( '/' ) ),
            'logo'     => esc_url( home_url( '/wp-content/themes/petverse/assets/images/logo.png' ) ),
        );
        echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
    }
);
