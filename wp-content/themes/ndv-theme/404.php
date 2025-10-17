<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package NDV_Theme
 */

get_header(); ?>

<main id="main" class="site-main">
    <div class="container">
        <section class="error-404 not-found">
            <header class="page-header">
                <h1 class="page-title"><?php _e('Oops! That page can&rsquo;t be found.', 'ndv-theme'); ?></h1>
            </header>

            <div class="page-content">
                <p><?php _e('It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'ndv-theme'); ?></p>

                <div class="error-actions">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary"><?php _e('Go to Homepage', 'ndv-theme'); ?></a>
                    <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-secondary"><?php _e('Contact Us', 'ndv-theme'); ?></a>
                </div>

                <div class="error-suggestions">
                    <h2><?php _e('Popular Pages', 'ndv-theme'); ?></h2>
                    <ul>
                        <li><a href="<?php echo esc_url(home_url('/about')); ?>"><?php _e('About NDV', 'ndv-theme'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/publications')); ?>"><?php _e('Publications', 'ndv-theme'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/initiatives')); ?>"><?php _e('Initiatives', 'ndv-theme'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/law-fellowship')); ?>"><?php _e('Law Fellowship', 'ndv-theme'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/vidhibodh-journal')); ?>"><?php _e('Vidhibodh Journal', 'ndv-theme'); ?></a></li>
                    </ul>
                </div>

                <div class="search-form">
                    <h2><?php _e('Search', 'ndv-theme'); ?></h2>
                    <?php get_search_form(); ?>
                </div>
            </div>
        </section>
    </div>
</main>

<?php get_footer(); ?>
