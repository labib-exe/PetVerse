<?php
/**
 * PetVerse Single Post Template (single.php)
 *
 * @package PetVerse
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

get_header(); ?>

<main id="primary" class="site-main single-post-wrapper" style="padding: 180px 0 100px 0;">
    <div class="container-wide">
        <?php
        while ( have_posts() ) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="post-header" style="max-width: 800px; margin: 0 auto 60px auto; text-align: center;">
                    <span class="tag-system">[ PUBLISHED: <?php echo get_the_date( 'M d, Y' ); ?> ]</span>
                    <h1 class="entry-title" style="font-size: 48px; margin: 15px 0; line-height: 1.2; font-weight: 700;">
                        <?php the_title(); ?>
                    </h1>
                    <div class="post-author-meta" style="font-family: var(--font-tech); font-size: 11px; color: var(--text-gray);">
                        BY <?php the_author(); ?> // CATEGORY: <?php the_category( ', ' ); ?>
                    </div>
                </header>

                <!-- Post Featured Image -->
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="post-thumbnail-container" style="max-width: 1000px; margin: 0 auto 60px auto; border-radius: 24px; overflow: hidden; border: 1px solid rgba(255,255,255,0.08);">
                        <?php the_post_thumbnail( 'large', array( 'style' => 'width: 100%; height: auto; display: block;' ) ); ?>
                    </div>
                <?php endif; ?>

                <!-- Post Body Content -->
                <div class="glass-surface entry-content-box" style="max-width: 800px; margin: 0 auto; padding: 50px; line-height: 1.8; color: var(--text-gray); font-size: 16px;">
                    <?php the_content(); ?>
                </div>

                <!-- Post Navigation Footer -->
                <footer class="post-navigation-footer" style="max-width: 800px; margin: 60px auto 0 auto; display: flex; justify-content: space-between; font-family: var(--font-tech); font-size: 12px; border-top: 1px solid rgba(255,255,255,0.08); padding-top: 30px;">
                    <div class="nav-prev"><?php previous_post_link( '%link', '&larr; PREVIOUS LAB' ); ?></div>
                    <div class="nav-next"><?php next_post_link( '%link', 'NEXT LAB &rarr;' ); ?></div>
                </footer>
            </article>
            <?php
        endwhile;
        ?>
    </div>
</main>

<?php get_footer(); ?>
