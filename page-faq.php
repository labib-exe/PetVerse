<?php
/**
 * Template Name: PetVerse FAQ Portal
 * Description: Interactive page template for displaying frequently asked questions.
 *
 * @package PetVerse
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

get_header(); ?>

<main id="primary" class="site-main faq-portal-wrapper" style="padding: 180px 0 100px 0;">
    <div class="container-wide" style="max-width: 800px;">
        <header class="section-header" style="text-align: center; margin-bottom: 60px;">
            <span class="tag-system">[ USER DIALOG PANEL // FAQ ]</span>
            <h1 style="font-size: 48px; margin-top: 10px;">Frequently Asked Questions</h1>
            <p style="color: var(--text-gray); margin-top: 15px;">Locate dynamic solutions regarding billing cycles, nutritional diagnostics, and shipping coordinates.</p>
        </header>

        <!-- FAQs Accordion -->
        <div class="faq-accordion-group" style="display: flex; flex-direction: column; gap: 20px;">
            
            <!-- Q1 -->
            <div class="glass-surface faq-item-card" style="padding: 30px; cursor: pointer;">
                <h3 style="font-size: 18px; display: flex; justify-content: space-between; align-items: center;">
                    How does the Autoship discount calculate?
                    <span style="color: var(--mint-glow); font-family: var(--font-tech); font-size: 14px;">[ + ]</span>
                </h3>
                <div class="faq-content-slider" style="margin-top: 15px; color: var(--text-gray); font-size: 14px; line-height: 1.6;">
                    Selecting Autoship applies an automatic 10% discount on the product base price. Deliveries are processed and billed automatically based on the cycle duration selected during check out (e.g. 4 weeks).
                </div>
            </div>

            <!-- Q2 -->
            <div class="glass-surface faq-item-card" style="padding: 30px; cursor: pointer;">
                <h3 style="font-size: 18px; display: flex; justify-content: space-between; align-items: center;">
                    How do I exclude specific pet allergens?
                    <span style="color: var(--mint-glow); font-family: var(--font-tech); font-size: 14px;">[ + ]</span>
                </h3>
                <div class="faq-content-slider" style="margin-top: 15px; color: var(--text-gray); font-size: 14px; line-height: 1.6;">
                    Build a Pet Profile via the interactive wizard. Selecting active allergens (e.g. Chicken-Free) places dynamic warning flags across catalog records and filters compatible formulations automatically.
                </div>
            </div>

            <!-- Q3 -->
            <div class="glass-surface faq-item-card" style="padding: 30px; cursor: pointer;">
                <h3 style="font-size: 18px; display: flex; justify-content: space-between; align-items: center;">
                    Where do you ship in Bangladesh?
                    <span style="color: var(--mint-glow); font-family: var(--font-tech); font-size: 14px;">[ + ]</span>
                </h3>
                <div class="faq-content-slider" style="margin-top: 15px; color: var(--text-gray); font-size: 14px; line-height: 1.6;">
                    We offer express delivery across all major urban divisions including Dhaka, Chattogram, Sylhet, and Rajshahi. Dhaka orders are processed and shipped within 24 hours of confirmation.
                </div>
            </div>

        </div>
    </div>
</main>

<?php get_footer(); ?>
