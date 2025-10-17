<?php
/**
 * Link Verification Functions for NDV Theme
 * 
 * @package NDV_Theme
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Verify all required pages exist
 */
function ndv_verify_required_pages() {
    $required_pages = array(
        'about' => 'About NDV',
        'publications' => 'Publications',
        'initiatives' => 'Our Initiatives',
        'law-fellowship' => 'NDV Law Fellowship',
        'vidhibodh-journal' => 'Vidhibodh: Journal of Dharm and Law',
        'contact' => 'Contact Us'
    );
    
    $missing_pages = array();
    
    foreach ($required_pages as $slug => $title) {
        $page = get_page_by_path($slug);
        if (!$page) {
            $missing_pages[] = array(
                'slug' => $slug,
                'title' => $title
            );
        }
    }
    
    return $missing_pages;
}

/**
 * Get safe page permalink
 */
function ndv_get_safe_permalink($page_slug) {
    $page = get_page_by_path($page_slug);
    if ($page) {
        return get_permalink($page->ID);
    }
    return home_url('/' . $page_slug . '/');
}

/**
 * Create missing pages automatically
 */
function ndv_create_missing_pages() {
    $required_pages = array(
        'about' => 'About NDV',
        'publications' => 'Publications',
        'initiatives' => 'Our Initiatives',
        'law-fellowship' => 'NDV Law Fellowship',
        'vidhibodh-journal' => 'Vidhibodh: Journal of Dharm and Law',
        'contact' => 'Contact Us'
    );
    
    $created_pages = array();
    
    foreach ($required_pages as $slug => $title) {
        $page = get_page_by_path($slug);
        if (!$page) {
            $page_data = array(
                'post_title' => $title,
                'post_name' => $slug,
                'post_content' => 'Content will be added here.',
                'post_status' => 'publish',
                'post_type' => 'page',
                'post_author' => 1
            );
            
            $page_id = wp_insert_post($page_data);
            if ($page_id) {
                $created_pages[] = array(
                    'slug' => $slug,
                    'title' => $title,
                    'id' => $page_id
                );
            }
        }
    }
    
    return $created_pages;
}

/**
 * Verify all internal links are working
 */
function ndv_verify_internal_links() {
    $link_issues = array();
    
    // Check homepage links
    $homepage_links = array(
        'about' => 'About page',
        'publications' => 'Publications page',
        'initiatives' => 'Initiatives page',
        'vidhibodh-journal' => 'Vidhibodh Journal page',
        'contact' => 'Contact page'
    );
    
    foreach ($homepage_links as $slug => $description) {
        $page = get_page_by_path($slug);
        if (!$page) {
            $link_issues[] = "Missing page: {$description} (slug: {$slug})";
        }
    }
    
    return $link_issues;
}

/**
 * Admin notice for missing pages
 */
function ndv_admin_notice_missing_pages() {
    if (current_user_can('manage_options')) {
        $missing_pages = ndv_verify_required_pages();
        if (!empty($missing_pages)) {
            echo '<div class="notice notice-warning is-dismissible">';
            echo '<p><strong>NDV Theme:</strong> Some required pages are missing. ';
            echo '<a href="' . admin_url('admin.php?page=ndv-setup') . '">Click here to create them automatically.</a></p>';
            echo '</div>';
        }
    }
}
add_action('admin_notices', 'ndv_admin_notice_missing_pages');

/**
 * Add admin menu for NDV setup
 */
function ndv_admin_menu() {
    add_theme_page(
        'NDV Setup',
        'NDV Setup',
        'manage_options',
        'ndv-setup',
        'ndv_setup_page'
    );
}
add_action('admin_menu', 'ndv_admin_menu');

/**
 * NDV Setup page
 */
function ndv_setup_page() {
    if (isset($_POST['create_pages'])) {
        $created_pages = ndv_create_missing_pages();
        echo '<div class="notice notice-success"><p>Created ' . count($created_pages) . ' missing pages.</p></div>';
    }
    
    $missing_pages = ndv_verify_required_pages();
    ?>
    <div class="wrap">
        <h1>NDV Theme Setup</h1>
        
        <?php if (!empty($missing_pages)): ?>
            <div class="notice notice-warning">
                <p><strong>Missing Pages:</strong></p>
                <ul>
                    <?php foreach ($missing_pages as $page): ?>
                        <li><?php echo esc_html($page['title']); ?> (slug: <?php echo esc_html($page['slug']); ?>)</li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <form method="post">
                <p>
                    <input type="submit" name="create_pages" class="button button-primary" value="Create Missing Pages" />
                </p>
            </form>
        <?php else: ?>
            <div class="notice notice-success">
                <p><strong>All required pages are present!</strong></p>
            </div>
        <?php endif; ?>
        
        <h2>Required Pages</h2>
        <p>The following pages are required for the NDV theme to work properly:</p>
        <ul>
            <li><strong>About NDV</strong> (slug: about)</li>
            <li><strong>Publications</strong> (slug: publications)</li>
            <li><strong>Our Initiatives</strong> (slug: initiatives)</li>
            <li><strong>NDV Law Fellowship</strong> (slug: law-fellowship)</li>
            <li><strong>Vidhibodh: Journal of Dharm and Law</strong> (slug: vidhibodh-journal)</li>
            <li><strong>Contact Us</strong> (slug: contact)</li>
        </ul>
        
        <h2>Link Verification</h2>
        <?php
        $link_issues = ndv_verify_internal_links();
        if (empty($link_issues)) {
            echo '<div class="notice notice-success"><p><strong>All internal links are working correctly!</strong></p></div>';
        } else {
            echo '<div class="notice notice-error"><p><strong>Link Issues Found:</strong></p><ul>';
            foreach ($link_issues as $issue) {
                echo '<li>' . esc_html($issue) . '</li>';
            }
            echo '</ul></div>';
        }
        ?>
    </div>
    <?php
}
