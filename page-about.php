<?php
/**
 * Template Name: PetVerse About Hub
 * Description: Page template describing the company profile.
 *
 * @package PetVerse
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

get_header(); ?>

<main id="primary" class="site-main about-hub-wrapper" style="padding: 180px 0 100px 0;">
    <div class="container-wide">
        <!-- Header -->
        <header class="section-header" style="text-align: left; margin-bottom: 60px;">
            <span class="tag-system">[ CORPORATE PROFILE // DATA CORE ]</span>
            <h1 style="font-size: 54px; margin-top: 10px;">Our Formula</h1>
            <p style="color: var(--text-gray); max-width: 600px; margin-top: 15px;">PetVerse was founded to bring clinical precision, dynamic logistics, and absolute product safety to the pet care space in Bangladesh.</p>
        </header>

        <!-- Company Mission Core Panel -->
        <div class="glass-surface" style="padding: 60px; margin-bottom: 8px; line-height: 1.8; font-size: 16px; color: var(--text-gray);">
            <h2 style="font-size: 32px; color: var(--text-white); margin-bottom: 20px;">Vetted by Science, Driven by Design</h2>
            <p style="margin-bottom: 24px;">Traditional retail markets in South Asia suffer from unverified import channels, compromised storage conditions, and outdated nutritional advice. PetVerse resolves these vulnerabilities by working directly with certified international manufacturers to guarantee product authenticity and strict climate-controlled logistics.</p>
            <p>Our platform treats pet care as an integrated health ecosystem. By linking nutritional purchases to dynamic pet profile metrics and virtual veterinary booking diaries, we provide complete, customized health paths for cats and dogs.</p>
        </div>
    </div>
</main>

<?php get_footer(); ?>
