<?php
/**
 * PetVerse WooCommerce Compatibility Wrapper (woocommerce.php)
 * Wraps WooCommerce shop archives and product pages inside the theme's custom layout container.
 *
 * @package PetVerse
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

get_header(); ?>

<main id="primary" class="site-main woocommerce-layout-wrapper" style="padding: 180px 0 100px 0;">
    <div class="container-wide">
        <div class="glass-surface" style="padding: 60px;">
            <?php woocommerce_content(); ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>
