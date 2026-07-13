<?php
/**
 * Template Name: PetVerse Customer Pet Profiles
 * Description: Interface to view and manage customer pet profiles.
 *
 * @package PetVerse
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// Redirect guests to login
if ( ! is_user_logged_in() ) {
    auth_redirect();
}

get_header(); ?>

<main id="primary" class="site-main pet-profiles-manager" style="padding: 180px 0 100px 0;">
    <div class="container-wide">
        <!-- Header -->
        <header class="section-header" style="text-align: left; margin-bottom: 60px;">
            <span class="tag-system">[ USER LOGICAL DOMAIN // PET PROFILES ]</span>
            <h1 style="font-size: 54px; margin-top: 10px;">My Pets</h1>
            <p style="color: var(--text-gray); max-width: 600px; margin-top: 15px;">Configure bio-profiles, allergies, and diagnostic rules for your pets. Active profiles direct dynamic product tags.</p>
        </header>

        <!-- Actions panel -->
        <div style="margin-bottom: 40px; text-align: right;">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>#wizard" class="btn-premium">Create New Profile</a>
        </div>

        <!-- Queries active user CPT pet_profile -->
        <?php
        $args = array(
            'post_type'      => 'pet_profile',
            'posts_per_page' => -1,
            'author'         => get_current_user_id()
        );
        $pets_query = new WP_Query( $args );

        if ( $pets_query->have_posts() ) : ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px;">
                <?php
                while ( $pets_query->have_posts() ) :
                    $pets_query->the_post();
                    $species = get_post_meta( get_the_ID(), 'pet_species', true );
                    $breed = get_post_meta( get_the_ID(), 'pet_breed', true );
                    $age = get_post_meta( get_the_ID(), 'pet_age', true );
                    $allergies = get_post_meta( get_the_ID(), 'pet_allergies', true );
                    ?>

                    <div class="glass-surface pet-digital-card" style="max-width: 100%; text-align: left; padding: 35px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                            <span style="font-size: 36px;"><?php echo esc_html( strtolower( $species ) === 'cat' ? '🐱' : '🐶' ); ?></span>
                            <span class="tag-system" style="font-size: 9px;">ACTIVE PROFILE</span>
                        </div>

                        <h2 style="font-size: 26px; font-weight: 700; margin-bottom: 6px; color: var(--text-white);">
                            <?php the_title(); ?>
                        </h2>
                        
                        <div style="font-family: var(--font-tech); font-size: 11px; color: var(--text-gray); margin-bottom: 20px;">
                            SPECIES: <?php echo esc_html( strtoupper( $species ) ); ?> // BREED: <?php echo esc_html( strtoupper( $breed ) ); ?>
                        </div>

                        <div style="border-top: 1px solid rgba(255, 255, 255, 0.08); padding-top: 20px; font-family: var(--font-tech); font-size: 11px; line-height: 1.8;">
                            <div>AGE METRIC: <span style="color: var(--mint-glow); float: right;"><?php echo esc_html( $age ); ?> YEARS</span></div>
                            <div>DIET EXCLUSIONS: 
                                <span style="color: #EF4444; float: right;">
                                    <?php echo ! empty( $allergies ) ? esc_html( strtoupper( $allergies ) ) : 'NONE'; ?>
                                </span>
                            </div>
                        </div>

                        <div style="margin-top: 30px; display: flex; gap: 15px;">
                            <a href="<?php echo esc_url( get_edit_post_link() ); ?>" class="btn-premium" style="flex: 1; text-align: center; padding: 8px 12px; font-size: 10px;">Edit Parameters</a>
                        </div>
                    </div>

                <?php
                endwhile;
                wp_reset_postdata();
                ?>
            </div>
        <?php else : ?>
            <div class="glass-surface" style="padding: 60px; text-align: center; max-width: 600px; margin: 0 auto;">
                <span style="font-size: 60px; display: block; margin-bottom: 20px;">🐕</span>
                <h2>Zero Profiles Indexed</h2>
                <p style="color: var(--text-gray); margin-top: 15px; margin-bottom: 30px; font-size: 14px;">You haven't registered any pets in this user domain. Build a pet profile to activate dynamic product tagging.</p>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>#wizard" class="btn-premium">Build Profile</a>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
