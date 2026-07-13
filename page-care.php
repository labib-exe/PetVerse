<?php
/**
 * Template Name: PetVerse Vet Care Hub
 * Description: Telehealth and scheduling portal layout.
 *
 * @package PetVerse
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

get_header(); ?>

<main id="primary" class="site-main care-hub-wrapper" style="padding: 180px 0 100px 0;">
    <div class="container-wide">
        
        <!-- Header -->
        <header class="section-header" style="text-align: left; margin-bottom: 60px;">
            <span class="tag-system">[ CLINICAL TELEHEALTH NETWORK ]</span>
            <h1 style="font-size: 54px; margin-top: 10px;">Consult a Veterinarian</h1>
            <p style="color: var(--text-gray); max-width: 600px; margin-top: 15px;">Book real-time video sessions with certified veterinary practitioners, automatically sync'd to your pet's bio-profile.</p>
        </header>

        <!-- Dynamic Grid -->
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 50px; align-items: start;">
            
            <!-- Vets Grid -->
            <div>
                <h3 style="font-family: var(--font-tech); font-size: 13px; color: var(--mint-glow); margin-bottom: 30px;">[ ACTIVE CLINICIANS ]</h3>
                
                <div style="display: grid; grid-template-columns: 1fr; gap: 30px;">
                    <!-- Vet 1 -->
                    <div class="glass-surface" style="padding: 40px; display: flex; gap: 30px; align-items: center;">
                        <div class="vet-avatar-placeholder" style="width: 100px; height: 100px; font-size: 40px;">🩺</div>
                        <div style="flex: 1;">
                            <span class="tag-system" style="margin-bottom: 8px;">DVM // NUTRITIONIST</span>
                            <h2 style="font-size: 26px; margin: 4px 0 8px 0;">Dr. Evelyn Ward</h2>
                            <p style="color: var(--text-gray); font-size: 14px; margin-bottom: 16px;">Specialist in canine metabolic disorders and allergen immunotherapy protocols. Over 8 years clinical research experience.</p>
                            <div style="display: flex; gap: 20px; font-family: var(--font-tech); font-size: 11px;">
                                <span>NEXT SESSION: 10:15 AM</span>
                                <span style="color: var(--mint-glow);">FEES: 500 BDT</span>
                            </div>
                        </div>
                        <button class="btn-premium">Book Session</button>
                    </div>

                    <!-- Vet 2 -->
                    <div class="glass-surface" style="padding: 40px; display: flex; gap: 30px; align-items: center;">
                        <div class="vet-avatar-placeholder" style="width: 100px; height: 100px; font-size: 40px;">🐱</div>
                        <div style="flex: 1;">
                            <span class="tag-system" style="margin-bottom: 8px;">DVM // FELINE SPECIALIST</span>
                            <h2 style="font-size: 26px; margin: 4px 0 8px 0;">Dr. Sarah Rahim</h2>
                            <p style="color: var(--text-gray); font-size: 14px; margin-bottom: 16px;">Expert in feline renal pathology, stress management, and domestic behavior calibration. Former advisor to regional rescue groups.</p>
                            <div style="display: flex; gap: 20px; font-family: var(--font-tech); font-size: 11px;">
                                <span>NEXT SESSION: 11:30 AM</span>
                                <span style="color: var(--mint-glow);">FEES: 600 BDT</span>
                            </div>
                        </div>
                        <button class="btn-premium">Book Session</button>
                    </div>
                </div>
            </div>

            <!-- Booking Help Sidebar -->
            <div class="glass-surface" style="padding: 40px;">
                <h3 style="font-family: var(--font-tech); font-size: 12px; color: var(--mint-glow); margin-bottom: 20px; text-transform: uppercase;">[ EMERGENCIES ]</h3>
                <p style="font-size: 14px; color: var(--text-gray); line-height: 1.6; margin-bottom: 24px;">For urgent toxic ingestions, compound fractures, or cardiorespiratory distress, do not wait for virtual consultation slots. Transport immediately to our regional partners listed below.</p>
                
                <h4 style="font-size: 16px; margin-bottom: 8px;">Central Dhaka Clinic</h4>
                <p style="font-family: var(--font-tech); font-size: 11px; color: var(--text-gray); margin-bottom: 24px;">HOTLINE: +880 171 000 0000<br>OPEN: 24 / 7 / 365</p>

                <h4 style="font-size: 16px; margin-bottom: 8px;">Sylhet Feline Center</h4>
                <p style="font-family: var(--font-tech); font-size: 11px; color: var(--text-gray);">HOTLINE: +880 182 111 1111<br>OPEN: 8:00 AM - 10:00 PM</p>
            </div>

        </div>
    </div>
</main>

<?php get_footer(); ?>
