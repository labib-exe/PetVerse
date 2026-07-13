<?php
/**
 * PetVerse Search Results Template (search.php)
 *
 * @package PetVerse
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

get_header(); ?>

<main id="primary" class="site-main search-results-wrapper" style="padding: 180px 0 100px 0;">
    <div class="container-wide">
        <header class="section-header" style="text-align: left; margin-bottom: 60px;">
            <span class="tag-system">[ QUERY RESOLUTION PANEL ]</span>
            <h1 style="font-size: 54px; margin-top: 10px;">
                Search: "<?php echo get_search_query(); ?>"
            </h1>
            <p style="color: var(--text-gray); margin-top: 15px;">
                Discovered <?php echo esc_html( $wp_query->found_posts ); ?> matches in database registries.
            </p>
        </header>

        <?php if ( have_posts() ) : ?>
            <div class="science-grid">
                <?php
                while ( have_posts() ) :
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'glass-surface science-article-card' ); ?>>
                        <span class="article-date"><?php echo get_the_date( 'M d, Y' ); ?> // <?php echo esc_html( strtoupper( get_post_type() ) ); ?></span>
                        <h3 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <div class="entry-summary" style="color: var(--text-gray); font-size: 14px; margin-bottom: 24px;">
                            <?php the_excerpt(); ?>
                        </div>
                        <a href="<?php the_permalink(); ?>" class="article-read-more">EXPLORE &rarr;</a>
                    </article>
                    <?php
                endwhile;
                ?>
            </div>

            <?php
            the_posts_pagination( array(
                'mid_size'  => 2,
                'prev_text' => __( '&larr; Prev', 'petverse' ),
                'next_text' => __( 'Next &rarr;', 'petverse' ),
            ) );
            ?>

        <?php else : ?>
            <div class="glass-surface" style="padding: 60px; text-align: center; max-width: 600px; margin: 0 auto;">
                <h2>Zero Records Matched</h2>
                <p style="color: var(--text-gray); margin-top: 15px; margin-bottom: 30px;">
                    We could not locate any records matching your parameters. Please check your query or adjust filters.
                </p>
                <form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <input type="search" class="form-input search-field" placeholder="Search..." value="<?php echo get_search_query(); ?>" name="s" style="margin-bottom: 20px; text-align: center;" />
                    <button type="submit" class="btn-premium search-submit">Execute Query</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
