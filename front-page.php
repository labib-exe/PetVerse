<?php
/**
 * PetVerse Homepage Template (front-page.php)
 * Implements the premium, glassmorphic layout.
 *
 * @package PetVerse
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

get_header(); ?>

<main id="primary" class="site-main">

    <!-- Section 1: Hero Canvas -->
    <section class="hero-wrapper">
        <div class="container-wide">
            <div class="hero-grid">
                <div class="hero-content-block">
                    <span class="tag-system">[ PETVERSE SYSTEM // VERSION 1.0 ]</span>
                    <h1 class="hero-title">Pet Care,<br>Calibrated for Life.</h1>
                    <p class="hero-description">A premium e-commerce and health ecosystem driven by your pet's biological profile. Tailored nutrition, instant tele-vet access, and automated delivery. Clean. Simple. Science-backed.</p>
                    <div class="hero-cta-group" style="display: flex; gap: 20px; align-items: center;">
                        <a href="#wizard" class="btn-premium">Start Profile Build</a>
                        <a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="view-catalog-link" style="font-family: var(--font-tech); font-size: 12px; letter-spacing: 0.05em;">VIEW CATALOG &rarr;</a>
                    </div>
                </div>

                <div class="graphic-stage">
                    <!-- Telemetry Orb Graphic -->
                    <div class="orb-container">
                        <!-- Background graphic grid overlay -->
                        <div class="orb-grid" style="position: absolute; width: 100%; height: 100%; border: 1px dashed rgba(16, 185, 129, 0.1); border-radius: 50%; scale: 0.85;"></div>
                        <div class="orb-telemetry top-left">SYS_ACTIVE // 99.8%</div>
                        <!-- Simple visual SVG placeholder for pet biometric graph -->
                        <svg viewBox="0 0 100 100" style="width: 150px; height: 150px; stroke: var(--mint-glow); fill: none; stroke-width: 1.5; stroke-linecap: round; opacity: 0.85;">
                            <path d="M10,80 Q25,30 40,60 T70,20 T90,50" />
                            <circle cx="40" cy="60" r="3" fill="#10B981" />
                            <circle cx="70" cy="20" r="3" fill="#10B981" />
                        </svg>
                        <div class="orb-telemetry bottom-right">CALIBRATING_DIET</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 2: Interactive Profile Wizard -->
    <section id="wizard" class="wizard-section">
        <div class="container-wide">
            <div class="section-header">
                <span class="tag-system">[ PERSONALIZATION LAYER ]</span>
                <h2>Meet Your Pet's Digital Twin</h2>
                <p>Input details below. Our catalog will dynamically tag compatible formulas.</p>
            </div>

            <div class="wizard-grid">
                <!-- Left: Form inputs -->
                <div class="glass-surface wizard-form-box">
                    <div class="form-group">
                        <label for="pet_name">Pet Name</label>
                        <input type="text" id="pet_name" class="form-input" placeholder="e.g. Max" value="Max">
                    </div>

                    <div class="form-group">
                        <label for="pet_breed">Breed</label>
                        <input type="text" id="pet_breed" class="form-input" placeholder="e.g. Golden Retriever" value="Golden Retriever">
                    </div>

                    <div class="form-group">
                        <label for="pet_weight">Weight (kg)</label>
                        <input type="number" id="pet_weight" class="form-input" placeholder="e.g. 28" value="28">
                    </div>

                    <div class="form-group">
                        <label>Allergens & Exclusions</label>
                        <div class="checkbox-grid">
                            <div class="checkbox-option">
                                <input type="checkbox" id="allergy_grain" class="allergy-checkbox" value="grain">
                                <label for="allergy_grain" class="checkbox-label">Grain</label>
                            </div>
                            <div class="checkbox-option">
                                <input type="checkbox" id="allergy_chicken" class="allergy-checkbox" value="chicken" checked>
                                <label for="allergy_chicken" class="checkbox-label">Chicken</label>
                            </div>
                            <div class="checkbox-option">
                                <input type="checkbox" id="allergy_soy" class="allergy-checkbox" value="soy">
                                <label for="allergy_soy" class="checkbox-label">Soy</label>
                            </div>
                            <div class="checkbox-option">
                                <input type="checkbox" id="allergy_beef" class="allergy-checkbox" value="beef">
                                <label for="allergy_beef" class="checkbox-label">Beef</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Digital Twin Preview Card -->
                <div class="digital-twin-display">
                    <div class="glass-surface pet-digital-card">
                        <div class="pet-icon-placeholder">🐶</div>
                        <h3 id="preview_pet_name" class="pet-name-title">Max</h3>
                        <div id="preview_pet_breed" class="pet-meta-badge">Golden Retriever</div>
                        
                        <div class="pet-science-metrics">
                            <div class="metric-row">
                                <span class="metric-label">STATUS INDICATOR</span>
                                <span class="metric-value" id="preview_pet_allergies" style="color: #EF4444;">EXCLUDES: CHICKEN</span>
                            </div>
                            <div class="metric-row">
                                <span class="metric-label">NUTRITIONAL LOGIC</span>
                                <span class="metric-value" id="metric_nutrition">HYPOALLERGENIC CALIBRATED</span>
                            </div>
                            <div class="metric-row">
                                <span class="metric-label">BIOMETRIC TARGET</span>
                                <span class="metric-value" id="metric_heart" style="color: #10B981;">OPTIMAL (RESTING 72 BPM)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 3: Tailored Shop Deck -->
    <section class="shop-section">
        <div class="container-wide">
            <div class="section-header">
                <span class="tag-system">[ CORE SOLUTIONS ]</span>
                <h2>Bio-Nutritional Diagnostics</h2>
                <p>Formulations calibrated for specific metabolic and health profiles.</p>
            </div>

            <div class="products-slider-deck">
                <!-- Product Card 1 -->
                <div class="glass-surface product-saas-card">
                    <div class="product-image-container">
                        <div class="product-image-placeholder">🥫</div>
                    </div>
                    <span class="product-category-meta">01 // NUTRITION</span>
                    <h3>Vitality Active Salmon & Kelp Formula</h3>
                    <span class="product-allergy-tag">Allergen Free for Max (No Chicken)</span>
                    
                    <div class="purchase-mode-box">
                        <div class="purchase-option">
                            <label><input type="radio" name="purchase_mode_1" value="onetime"> One-Time Purchase</label>
                            <span>$89.00</span>
                        </div>
                        <div class="purchase-option active">
                            <label><input type="radio" name="purchase_mode_1" value="autoship" checked> Autoship (Save 10%)</label>
                            <span>$80.10</span>
                        </div>
                    </div>
                    <button class="btn-premium" style="width: 100%;">Add to Dock</button>
                </div>

                <!-- Product Card 2 -->
                <div class="glass-surface product-saas-card">
                    <div class="product-image-container">
                        <div class="product-image-placeholder">💊</div>
                    </div>
                    <span class="product-category-meta">02 // SUPPLEMENTS</span>
                    <h3>Restorative Joint & Glucosamine Chews</h3>
                    <span class="product-allergy-tag">Allergen Free for Max (No Chicken)</span>
                    
                    <div class="purchase-mode-box">
                        <div class="purchase-option">
                            <label><input type="radio" name="purchase_mode_2" value="onetime"> One-Time Purchase</label>
                            <span>$45.00</span>
                        </div>
                        <div class="purchase-option active">
                            <label><input type="radio" name="purchase_mode_2" value="autoship" checked> Autoship (Save 10%)</label>
                            <span>$40.50</span>
                        </div>
                    </div>
                    <button class="btn-premium" style="width: 100%;">Add to Dock</button>
                </div>

                <!-- Product Card 3 -->
                <div class="glass-surface product-saas-card">
                    <div class="product-image-container">
                        <div class="product-image-placeholder">🦷</div>
                    </div>
                    <span class="product-category-meta">03 // DENTAL CARE</span>
                    <h3>Hexashield Proactive Dental Sticks</h3>
                    <span class="product-allergy-tag">Allergen Free for Max (No Chicken)</span>
                    
                    <div class="purchase-mode-box">
                        <div class="purchase-option">
                            <label><input type="radio" name="purchase_mode_3" value="onetime"> One-Time Purchase</label>
                            <span>$29.00</span>
                        </div>
                        <div class="purchase-option active">
                            <label><input type="radio" name="purchase_mode_3" value="autoship" checked> Autoship (Save 10%)</label>
                            <span>$26.10</span>
                        </div>
                    </div>
                    <button class="btn-premium" style="width: 100%;">Add to Dock</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 4: Care & Telehealth Portal -->
    <section class="care-section">
        <div class="container-wide">
            <div class="glass-surface care-banner">
                <div class="care-info-text">
                    <span class="tag-system">[ LOGISTICS LAYER ]</span>
                    <h2 style="font-size: 36px; margin-bottom: 20px;">Virtual Veterinary Guidance</h2>
                    <p style="color: var(--text-gray); margin-bottom: 30px;">Book consultation calls directly within your portal. Linked to your pet's profile for seamless, informed medical evaluations.</p>
                    <a href="<?php echo esc_url( home_url( '/care/' ) ); ?>" class="btn-premium">Schedule Consult</a>
                </div>

                <div class="glass-surface tele-vet-widget" style="background: rgba(255, 255, 255, 0.01);">
                    <div class="availability-indicator">
                        <div class="availability-dot"></div>
                        <span>VETERINARIANS ACTIVE NOW</span>
                    </div>
                    <div class="vet-profile-inline">
                        <div class="vet-avatar-placeholder">🩺</div>
                        <div class="vet-meta-text">
                            <h4>Dr. Evelyn Ward, DVM</h4>
                            <p>Specialist: Canine Clinical Nutrition</p>
                        </div>
                    </div>
                    <div class="vet-slots-row" style="display: flex; justify-content: space-between; font-family: var(--font-tech); font-size: 11px;">
                        <span>NEXT SESSION: 10:15 AM</span>
                        <span style="color: var(--mint-glow);">[ BOOK SLOT ]</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 5: The Science Hub -->
    <section class="science-section">
        <div class="container-wide">
            <div class="section-header">
                <span class="tag-system">[ JOURNAL & DATA ]</span>
                <h2>Approved Knowledge</h2>
                <p>Vetted reviews and medical journals concerning dynamic pet health.</p>
            </div>

            <div class="science-grid">
                <!-- Article 1 -->
                <div class="glass-surface science-article-card">
                    <span class="article-date">JULY 14, 2026 // NUTRITION STUDY</span>
                    <h3>Understanding Raw Ingredient Bioavailability in Cats</h3>
                    <p>An in-depth analysis of processing heat variables and amino acid structures in standard commercial cat foods.</p>
                    <a href="#" class="article-read-more">READ JOURNAL &rarr;</a>
                </div>

                <!-- Article 2 -->
                <div class="glass-surface science-article-card">
                    <span class="article-date">JUNE 28, 2026 // ALLERGY RESEARCH</span>
                    <h3>Managing Allergen Inflammatory Spikes in Large Breeds</h3>
                    <p>Clinical data explaining immunogenic pathways stimulated by poultry byproducts and chemical stabilizers.</p>
                    <a href="#" class="article-read-more">READ JOURNAL &rarr;</a>
                </div>

                <!-- Article 3 -->
                <div class="glass-surface science-article-card">
                    <span class="article-date">MAY 15, 2026 // VET LOGISTICS</span>
                    <h3>Autoship Logic: Reducing Medication Gaps</h3>
                    <p>How subscription schedules improve compliance rates for chronic veterinary therapies in urban households.</p>
                    <a href="#" class="article-read-more">READ JOURNAL &rarr;</a>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
