    </div><!-- #content -->

    <footer id="colophon" class="site-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><?php _e('Quick Links', 'ndv-theme'); ?></h3>
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'footer',
                        'menu_class'     => 'footer-menu',
                        'container'      => false,
                        'depth'          => 1,
                        'fallback_cb'    => 'ndv_footer_default_menu',
                    ));
                    ?>
                </div>

                <div class="footer-section">
                    <h3><?php _e('Contact Information', 'ndv-theme'); ?></h3>
                    <div class="contact-info">
                        <p><strong><?php _e('Collaboration:', 'ndv-theme'); ?></strong><br>
                        <a href="mailto:<?php echo get_theme_mod('ndv_email_collaborate', 'collaborate@ndv.in'); ?>">
                            <?php echo get_theme_mod('ndv_email_collaborate', 'collaborate@ndv.in'); ?>
                        </a></p>
                        
                        <p><strong><?php _e('Media Inquiries:', 'ndv-theme'); ?></strong><br>
                        <a href="mailto:<?php echo get_theme_mod('ndv_email_media', 'media@ndv.in'); ?>">
                            <?php echo get_theme_mod('ndv_email_media', 'media@ndv.in'); ?>
                        </a></p>
                        
                        <p><strong><?php _e('Public Response:', 'ndv-theme'); ?></strong><br>
                        <a href="mailto:<?php echo get_theme_mod('ndv_email_response', 'response@ndv.in'); ?>">
                            <?php echo get_theme_mod('ndv_email_response', 'response@ndv.in'); ?>
                        </a></p>
                    </div>
                </div>

                <div class="footer-section">
                    <h3><?php _e('Newsletter', 'ndv-theme'); ?></h3>
                    <p><?php _e('Stay updated with our latest publications and events.', 'ndv-theme'); ?></p>
                    <form class="newsletter-form" action="#" method="post">
                        <input type="email" name="newsletter_email" placeholder="<?php _e('Your email address', 'ndv-theme'); ?>" required>
                        <button type="submit" class="btn btn-primary"><?php _e('Subscribe', 'ndv-theme'); ?></button>
                    </form>
                </div>

                <div class="footer-section">
                    <h3><?php _e('Follow Us', 'ndv-theme'); ?></h3>
                    <div class="social-links">
                        <a href="https://linkedin.com/company/ndv" target="_blank" class="social-link" aria-label="<?php _e('LinkedIn', 'ndv-theme'); ?>">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                        </a>
                        <a href="https://twitter.com/ndv" target="_blank" class="social-link" aria-label="<?php _e('Twitter', 'ndv-theme'); ?>">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="footer-bottom-content">
                    <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. <?php _e('All rights reserved.', 'ndv-theme'); ?></p>
                    <p class="legal-disclaimer">
                        <?php _e('The views expressed in our publications are those of the authors and do not necessarily reflect the official position of NDV.', 'ndv-theme'); ?>
                    </p>
                </div>
            </div>
        </div>
    </footer>
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
