<?php
/**
 * Template Name: PetVerse Autoship Hub
 * Description: Landing page highlighting Autoship Subscriptions.
 *
 * @package PetVerse
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

get_header(); ?>

<main id="primary" class="site-main autoship-hub-wrapper" style="padding: 180px 0 100px 0;">
    <div class="container-wide">
        <!-- Hero Banner -->
        <div class="glass-surface" style="padding: 80px; display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 60px; align-items: center; margin-bottom: 80px;">
            <div>
                <span class="tag-system">[ SUPPLY RECURRENCE AUTOMATION ]</span>
                <h1 style="font-size: 54px; line-height: 1.1; margin: 15px 0 24px 0; font-weight: 700;">Never Run Out.<br>Save Automatically.</h1>
                <p style="color: var(--text-gray); font-size: 16px; margin-bottom: 40px; line-height: 1.6; max-width: 580px;">Autoship locks in recurring deliveries for your pet's dietary and medical essentials. Enjoy a constant 10% discount, priority warehouse allocation, and zero contract commitments.</p>
                <a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="btn-premium">Browse Autoship Catalog</a>
            </div>
            <div style="text-align: center; font-size: 120px; opacity: 0.15;">🔄</div>
        </div>

        <!-- How It Works Grid -->
        <div class="section-header">
            <span class="tag-system">[ SYSTEM OPERATIONS ]</span>
            <h2>Simple Calibration Cycles</h2>
        </div>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-bottom: 80px;">
            <div class="glass-surface" style="padding: 40px;">
                <span style="font-family: var(--font-tech); font-size: 11px; color: var(--mint-glow); display: block; margin-bottom: 16px;">STAGE 01 // SELECTION</span>
                <h3 style="font-size: 22px; margin-bottom: 12px;">Add to Dock</h3>
                <p style="color: var(--text-gray); font-size: 14px;">Select the Autoship checkout option on eligible items. Configure delivery intervals (e.g. 4, 6, or 8 weeks).</p>
            </div>
            <div class="glass-surface" style="padding: 40px;">
                <span style="font-family: var(--font-tech); font-size: 11px; color: var(--mint-glow); display: block; margin-bottom: 16px;">STAGE 02 // STAGING</span>
                <h3 style="font-size: 22px; margin-bottom: 12px;">Pre-Ship Verification</h3>
                <p style="color: var(--text-gray); font-size: 14px;">Receive a push notification/SMS 3 days prior to shipping. Easily change dates, edit quantities, or skip from your dashboard.</p>
            </div>
            <div class="glass-surface" style="padding: 40px;">
                <span style="font-family: var(--font-tech); font-size: 11px; color: var(--mint-glow); display: block; margin-bottom: 16px;">STAGE 03 // DISPATCH</span>
                <h3 style="font-size: 22px; margin-bottom: 12px;">Express Delivery</h3>
                <p style="color: var(--text-gray); font-size: 14px;">Payments resolve automatically at dispatch. Order reaches your doorstep via priority local routing networks.</p>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>
