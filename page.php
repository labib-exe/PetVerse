<?php
/**
 * PetVerse Standard Page Template (page.php)
 *
 * @package PetVerse
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

get_header(); ?>

<main id="primary" class="site-main page-wrapper" style="padding: 180px 0 100px 0;">
    <div class="container-wide">
        <?php
        while ( have_posts() ) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="page-header" style="max-width: 800px; margin: 0 auto 40px auto; text-align: left;">
                    <h1 class="entry-title" style="font-size: 42px; font-weight: 700; line-height: 1.2;">
                        <?php the_title(); ?>
                    </h1>
                </header>

                <div class="glass-surface entry-content-box" style="max-width: 800px; margin: 0 auto; padding: 50px; line-height: 1.8; color: var(--text-gray); font-size: 15px;">
                    <?php the_content(); ?>
                </div>
            </article>
            <?php
        endwhile;
        ?>
    </div>
</main>

<?php get_footer(); ?>
