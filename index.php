<?php
/**
 * PetVerse Default Fallback Index Template (index.php)
 *
 * @package PetVerse
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

get_header(); ?>

<main id="primary" class="site-main blog-fallback-wrapper" style="padding: 180px 0 100px 0;">
    <div class="container-wide">
        <header class="section-header" style="text-align: left; margin-bottom: 60px;">
            <span class="tag-system">[ JOURNAL & UPDATES ]</span>
            <h1 style="font-size: 54px; margin-top: 10px;">The Feed</h1>
            <p style="color: var(--text-gray); margin-top: 15px;">Read the latest publications, veterinary announcements, and nutritional alerts.</p>
        </header>

        <?php if ( have_posts() ) : ?>
            <div class="science-grid">
                <?php
                while ( have_posts() ) :
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'glass-surface science-article-card' ); ?>>
                        <span class="article-date"><?php echo get_the_date( 'F j, Y' ); ?> // <?php echo esc_html( get_post_format() ? strtoupper( get_post_format() ) : 'ARTICLE' ); ?></span>
                        <h3 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <div class="entry-summary" style="color: var(--text-gray); font-size: 14px; margin-bottom: 24px;">
                            <?php the_excerpt(); ?>
                        </div>
                        <a href="<?php the_permalink(); ?>" class="article-read-more">READ ARTICLE &rarr;</a>
                    </article>
                    <?php
                endwhile;
                ?>
            </div>

            <?php
            the_posts_pagination( array(
                'mid_size'  => 2,
                'prev_text' => __( '&larr; Previous', 'petverse' ),
                'next_text' => __( 'Next &rarr;', 'petverse' ),
            ) );
            ?>

        <?php else : ?>
            <div class="glass-surface" style="padding: 60px; text-align: center;">
                <h2>No Posts Discovered</h2>
                <p style="color: var(--text-gray); margin-top: 15px;">We haven't published anything in this registry yet. Check back soon.</p>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-premium" style="margin-top: 30px;">Return to Portal</a>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
