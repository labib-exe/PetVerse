<?php
/**
 * PetVerse Theme Footer Template
 *
 * @package PetVerse
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
?>
    </div><!-- #content -->

    <footer id="colophon" class="site-footer" role="contentinfo">
        <div class="container-wide">
            <div class="footer-grid">
                <div class="footer-brand">
                    <p class="footer-logo-text">PETVERSE</p>
                    <p><?php esc_html_e( 'The premium ecosystem for complete pet care, nutrition calibration, and biological dynamic filtering.', 'petverse' ); ?></p>
                    <div class="trust-icons-row" aria-label="<?php esc_attr_e( 'Trust certifications', 'petverse' ); ?>">
                        <span>[ USDA ORGANIC ]</span>
                        <span>[ VET REGISTERED ]</span>
                    </div>
                </div>

                <nav class="footer-column" aria-label="<?php esc_attr_e( 'Explore navigation', 'petverse' ); ?>">
                    <h3><?php esc_html_e( 'Explore', 'petverse' ); ?></h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Dog Shop', 'petverse' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Cat Shop', 'petverse' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/care/' ) ); ?>"><?php esc_html_e( 'Services Directory', 'petverse' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/autoship/' ) ); ?>"><?php esc_html_e( 'Autoship Hub', 'petverse' ); ?></a></li>
                    </ul>
                </nav>

                <nav class="footer-column" aria-label="<?php esc_attr_e( 'Ecosystem navigation', 'petverse' ); ?>">
                    <h3><?php esc_html_e( 'Ecosystem', 'petverse' ); ?></h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#wizard"><?php esc_html_e( 'Pet Profile Builder', 'petverse' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'Science Hub', 'petverse' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/my-account/' ) ); ?>"><?php esc_html_e( 'Autoship Schedules', 'petverse' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Carbon Neutrality', 'petverse' ); ?></a></li>
                    </ul>
                </nav>

                <nav class="footer-column" aria-label="<?php esc_attr_e( 'Support navigation', 'petverse' ); ?>">
                    <h3><?php esc_html_e( 'Support', 'petverse' ); ?></h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Emergency Contact', 'petverse' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/help/' ) ); ?>"><?php esc_html_e( 'Shipping Policies', 'petverse' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/help/' ) ); ?>"><?php esc_html_e( 'Return Logistics', 'petverse' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>"><?php esc_html_e( 'General FAQs', 'petverse' ); ?></a></li>
                    </ul>
                </nav>
            </div>

            <div class="footer-bottom">
                <div class="footer-copyright">
                    &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php esc_html_e( 'PetVerse Inc. All rights reserved.', 'petverse' ); ?>
                </div>
                <nav class="footer-legal-links" aria-label="<?php esc_attr_e( 'Legal navigation', 'petverse' ); ?>">
                    <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'petverse' ); ?></a>
                    <a href="<?php echo esc_url( home_url( '/terms/' ) ); ?>"><?php esc_html_e( 'Terms of Service', 'petverse' ); ?></a>
                </nav>
            </div>
        </div>
    </footer>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
