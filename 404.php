<?php
/**
 * PetVerse 404 Not Found Template (404.php)
 *
 * @package PetVerse
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

get_header(); ?>

<main id="primary" class="site-main error-404-wrapper" style="padding: 180px 0 100px 0; min-height: 80vh; display: flex; align-items: center;">
    <div class="container-wide">
        <div class="glass-surface" style="max-width: 600px; margin: 0 auto; padding: 60px; text-align: center;">
            <span class="tag-system" style="color: #EF4444; border-color: rgba(239, 68, 68, 0.2); background: rgba(239, 68, 68, 0.05);">[ EXCEPTION_RESOLVER // ERROR 404 ]</span>
            
            <h1 style="font-size: 100px; line-height: 1; font-weight: 700; margin: 20px 0 10px 0; font-family: var(--font-tech); letter-spacing: -0.05em; background: linear-gradient(135deg, var(--text-white), rgba(239, 68, 68, 0.5)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                404
            </h1>
            
            <h2 style="font-size: 24px; margin-bottom: 20px;">Address Out of Bounds</h2>
            
            <p style="color: var(--text-gray); font-size: 14px; margin-bottom: 40px; line-height: 1.6;">
                The path you attempted to access does not exist on this node. It may have been relocated or purged from the index.
            </p>
            
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-premium">
                Return to Core
            </a>
        </div>
    </div>
</main>

<?php get_footer(); ?>
