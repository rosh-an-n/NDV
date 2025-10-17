<?php
/**
 * Helper Functions for NDV Theme
 * 
 * @package NDV_Theme
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Default menu fallback
 */
function ndv_default_menu() {
    echo '<ul class="nav-menu">';
    echo '<li><a href="' . home_url('/') . '">Home</a></li>';
    echo '<li><a href="' . home_url('/about') . '">About</a></li>';
    echo '<li><a href="' . home_url('/publications') . '">Publications</a></li>';
    echo '<li><a href="' . home_url('/initiatives') . '">Initiatives</a></li>';
    echo '<li><a href="' . home_url('/law-fellowship') . '">Fellowship</a></li>';
    echo '<li><a href="' . home_url('/vidhibodh-journal') . '">Journal</a></li>';
    echo '<li><a href="' . home_url('/contact') . '">Contact</a></li>';
    echo '</ul>';
}

/**
 * Footer menu fallback
 */
function ndv_footer_default_menu() {
    echo '<ul class="footer-menu">';
    echo '<li><a href="' . home_url('/about') . '">About</a></li>';
    echo '<li><a href="' . home_url('/initiatives') . '">Initiatives</a></li>';
    echo '<li><a href="' . home_url('/publications') . '">Publications</a></li>';
    echo '<li><a href="' . home_url('/law-fellowship') . '">Fellowship</a></li>';
    echo '<li><a href="' . home_url('/contact') . '">Contact</a></li>';
    echo '</ul>';
}

/**
 * Get publication meta data
 */
function ndv_get_publication_meta($post_id) {
    return array(
        'author' => get_post_meta($post_id, '_ndv_publication_author', true),
        'date' => get_post_meta($post_id, '_ndv_publication_date', true),
        'download_url' => get_post_meta($post_id, '_ndv_publication_download_url', true),
    );
}

/**
 * Get event meta data
 */
function ndv_get_event_meta($post_id) {
    return array(
        'date' => get_post_meta($post_id, '_ndv_event_date', true),
        'time' => get_post_meta($post_id, '_ndv_event_time', true),
        'location' => get_post_meta($post_id, '_ndv_event_location', true),
        'registration_url' => get_post_meta($post_id, '_ndv_event_registration_url', true),
    );
}

/**
 * Format event date
 */
function ndv_format_event_date($date, $time = '') {
    if (!$date) return '';
    
    $formatted_date = date('F j, Y', strtotime($date));
    
    if ($time) {
        $formatted_time = date('g:i A', strtotime($time));
        return $formatted_date . ' at ' . $formatted_time;
    }
    
    return $formatted_date;
}

/**
 * Get recent publications
 */
function ndv_get_recent_publications($limit = 3) {
    $args = array(
        'post_type' => 'publication',
        'posts_per_page' => $limit,
        'post_status' => 'publish',
        'orderby' => 'date',
        'order' => 'DESC',
    );
    
    return new WP_Query($args);
}

/**
 * Get upcoming events
 */
function ndv_get_upcoming_events($limit = 3) {
    $args = array(
        'post_type' => 'event',
        'posts_per_page' => $limit,
        'post_status' => 'publish',
        'meta_key' => '_ndv_event_date',
        'orderby' => 'meta_value',
        'order' => 'ASC',
        'meta_query' => array(
            array(
                'key' => '_ndv_event_date',
                'value' => date('Y-m-d'),
                'compare' => '>='
            )
        )
    );
    
    return new WP_Query($args);
}

/**
 * Get featured initiatives
 */
function ndv_get_featured_initiatives($limit = 4) {
    $args = array(
        'post_type' => 'initiative',
        'posts_per_page' => $limit,
        'post_status' => 'publish',
        'orderby' => 'date',
        'order' => 'DESC',
    );
    
    return new WP_Query($args);
}

/**
 * Sanitize form input
 */
function ndv_sanitize_input($input) {
    return sanitize_text_field(stripslashes($input));
}

/**
 * Validate email
 */
function ndv_validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Send email notification
 */
function ndv_send_notification($to, $subject, $message, $headers = '') {
    if (!$headers) {
        $headers = array(
            'Content-Type: text/html; charset=UTF-8',
            'From: NDV Website <noreply@ndv.in>'
        );
    }
    
    return wp_mail($to, $subject, $message, $headers);
}

/**
 * Get page by slug
 */
function ndv_get_page_by_slug($slug) {
    $page = get_page_by_path($slug);
    return $page ? $page->ID : null;
}

/**
 * Check if page exists
 */
function ndv_page_exists($slug) {
    return get_page_by_path($slug) !== null;
}

/**
 * Get custom excerpt
 */
function ndv_get_excerpt($post_id = null, $length = 30) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    $excerpt = get_the_excerpt($post_id);
    
    if (strlen($excerpt) > $length) {
        $excerpt = substr($excerpt, 0, $length) . '...';
    }
    
    return $excerpt;
}

/**
 * Format file size
 */
function ndv_format_file_size($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' bytes';
    }
}

/**
 * Get social media links
 */
function ndv_get_social_links() {
    return array(
        'linkedin' => get_theme_mod('ndv_linkedin_url', '#'),
        'twitter' => get_theme_mod('ndv_twitter_url', '#'),
        'facebook' => get_theme_mod('ndv_facebook_url', '#'),
        'youtube' => get_theme_mod('ndv_youtube_url', '#'),
    );
}

/**
 * Breadcrumb navigation
 */
function ndv_breadcrumbs() {
    if (is_front_page()) {
        return;
    }
    
    echo '<nav class="breadcrumbs">';
    echo '<a href="' . home_url('/') . '">Home</a>';
    
    if (is_category() || is_single()) {
        echo ' / ';
        the_category(' / ');
        if (is_single()) {
            echo ' / ';
            the_title();
        }
    } elseif (is_page()) {
        echo ' / ';
        the_title();
    } elseif (is_search()) {
        echo ' / Search Results for "' . get_search_query() . '"';
    }
    
    echo '</nav>';
}

/**
 * Get reading time
 */
function ndv_get_reading_time($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    $content = get_post_field('post_content', $post_id);
    $word_count = str_word_count(strip_tags($content));
    $reading_time = ceil($word_count / 200); // Average reading speed: 200 words per minute
    
    return $reading_time . ' min read';
}

/**
 * Get related posts
 */
function ndv_get_related_posts($post_id = null, $limit = 3) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    $categories = wp_get_post_categories($post_id);
    
    if (empty($categories)) {
        return new WP_Query(array('post__in' => array()));
    }
    
    $args = array(
        'category__in' => $categories,
        'post__not_in' => array($post_id),
        'posts_per_page' => $limit,
        'post_status' => 'publish',
        'orderby' => 'rand',
    );
    
    return new WP_Query($args);
}

/**
 * Check if post is featured
 */
function ndv_is_featured($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    return get_post_meta($post_id, '_ndv_featured', true) === 'yes';
}

/**
 * Get post views count
 */
function ndv_get_post_views($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    $views = get_post_meta($post_id, '_ndv_post_views', true);
    return $views ? $views : 0;
}

/**
 * Increment post views
 */
function ndv_increment_post_views($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    $views = ndv_get_post_views($post_id);
    update_post_meta($post_id, '_ndv_post_views', $views + 1);
}

/**
 * Get popular posts
 */
function ndv_get_popular_posts($limit = 5) {
    $args = array(
        'post_type' => 'post',
        'posts_per_page' => $limit,
        'post_status' => 'publish',
        'meta_key' => '_ndv_post_views',
        'orderby' => 'meta_value_num',
        'order' => 'DESC',
    );
    
    return new WP_Query($args);
}

/**
 * Format date for display
 */
function ndv_format_date($date, $format = 'F j, Y') {
    if (!$date) return '';
    
    return date($format, strtotime($date));
}

/**
 * Get contact information
 */
function ndv_get_contact_info() {
    return array(
        'collaborate' => get_theme_mod('ndv_email_collaborate', 'collaborate@ndv.in'),
        'media' => get_theme_mod('ndv_email_media', 'media@ndv.in'),
        'response' => get_theme_mod('ndv_email_response', 'response@ndv.in'),
        'phone' => get_theme_mod('ndv_phone', ''),
        'address' => get_theme_mod('ndv_address', ''),
    );
}

/**
 * Generate random quote
 */
function ndv_get_random_quote() {
    $quotes = array(
        "Law exists to protect Dharma, not rule over it.",
        "When Law Fails Dharma, Citizens Must Speak.",
        "Restoring Bharat's Civilizational, Legal, and Cultural Sovereignty.",
        "Traditional wisdom guides modern legal frameworks.",
        "Civilizational values inform contemporary policy.",
    );
    
    return $quotes[array_rand($quotes)];
}

/**
 * Check if current page is blog related
 */
function ndv_is_blog() {
    return (is_home() || is_category() || is_tag() || is_author() || is_date() || is_single());
}

/**
 * Get theme version
 */
function ndv_get_theme_version() {
    $theme = wp_get_theme();
    return $theme->get('Version');
}

/**
 * Debug function
 */
function ndv_debug($data) {
    if (WP_DEBUG) {
        echo '<pre>';
        print_r($data);
        echo '</pre>';
    }
}
