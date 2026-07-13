<?php
/**
 * Template Name: PetVerse Contact Hub
 * Description: Support portal containing contact links and support details.
 *
 * @package PetVerse
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

get_header(); ?>

<main id="primary" class="site-main contact-hub-wrapper" style="padding: 180px 0 100px 0;">
    <div class="container-wide">
        <!-- Header -->
        <header class="section-header" style="text-align: left; margin-bottom: 60px;">
            <span class="tag-system">[ DIALOG ENTRY // GATEWAY ]</span>
            <h1 style="font-size: 54px; margin-top: 10px;">Contact Support</h1>
            <p style="color: var(--text-gray); max-width: 600px; margin-top: 15px;">Need emergency veterinary routing or support regarding a pending delivery? Connect with our team.</p>
        </header>

        <!-- Direct grid -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px; align-items: start;">
            
            <!-- Left form container -->
            <div class="glass-surface" style="padding: 50px;">
                <h3 style="font-family: var(--font-tech); font-size: 13px; color: var(--mint-glow); margin-bottom: 30px;">[ INBOUND MESSAGE ENTRY ]</h3>
                
                <form action="#" method="post" style="display: flex; flex-direction: column; gap: 24px;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="contact_name">Your Name</label>
                        <input type="text" id="contact_name" class="form-input" placeholder="e.g. Adnan Rahman">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="contact_email">Email Registry</label>
                        <input type="email" id="contact_email" class="form-input" placeholder="e.g. adnan@domain.com">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="contact_message">Message Details</label>
                        <textarea id="contact_message" class="form-input" rows="5" placeholder="Describe query parameters..."></textarea>
                    </div>
                    <button type="submit" class="btn-premium" style="align-self: flex-start;">Send Message</button>
                </form>
            </div>

            <!-- Right contact indicators -->
            <div class="glass-surface" style="padding: 50px;">
                <h3 style="font-family: var(--font-tech); font-size: 13px; color: var(--mint-glow); margin-bottom: 30px;">[ COMMUNICATIONS INDEX ]</h3>
                
                <h4 style="font-size: 18px; margin-bottom: 8px;">Corporate Office</h4>
                <p style="color: var(--text-gray); font-size: 14px; margin-bottom: 24px; line-height: 1.6;">Banani, Block H, Road 11,<br>Dhaka, Bangladesh</p>
                
                <h4 style="font-size: 18px; margin-bottom: 8px;">Technical Inquiries</h4>
                <p style="font-family: var(--font-tech); font-size: 11px; color: var(--text-gray); margin-bottom: 24px;">EMAIL: tech@petverse.com<br>API KEY REQUESTS: keys@petverse.com</p>

                <h4 style="font-size: 18px; margin-bottom: 8px;">Hotlines</h4>
                <p style="font-family: var(--font-tech); font-size: 11px; color: var(--text-gray); line-height: 1.8;">SUPPORT: +880 9612 000 000 (9 AM - 6 PM)<br>VET RESCUE: +880 171 999 9999 (24 Hours)</p>
            </div>

        </div>
    </div>
</main>

<?php get_footer(); ?>
