<?php
/**
 * NDV Theme Functions
 * 
 * @package NDV_Theme
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme setup
 */
function ndv_theme_setup() {
    // Add theme support for various features
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    add_theme_support('custom-logo');
    add_theme_support('customize-selective-refresh-widgets');
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'ndv-theme'),
        'footer' => __('Footer Menu', 'ndv-theme'),
    ));
    
    // Add image sizes
    add_image_size('ndv-hero', 1200, 600, true);
    add_image_size('ndv-card', 400, 300, true);
    add_image_size('ndv-thumbnail', 150, 150, true);
}
add_action('after_setup_theme', 'ndv_theme_setup');

/**
 * Enqueue scripts and styles
 */
function ndv_theme_scripts() {
    // Enqueue Google Fonts
    wp_enqueue_style('ndv-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap', array(), null);
    
    // Enqueue main stylesheet
    wp_enqueue_style('ndv-style', get_stylesheet_uri(), array('ndv-fonts'), '1.0.0');
    
    // Enqueue JavaScript
    wp_enqueue_script('ndv-script', get_template_directory_uri() . '/js/main.js', array('jquery'), '1.0.0', true);
    
    // Localize script for AJAX
    wp_localize_script('ndv-script', 'ndv_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('ndv_nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'ndv_theme_scripts');

/**
 * Register widget areas
 */
function ndv_theme_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar', 'ndv-theme'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here.', 'ndv-theme'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer Widget 1', 'ndv-theme'),
        'id'            => 'footer-1',
        'description'   => __('Add widgets here.', 'ndv-theme'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer Widget 2', 'ndv-theme'),
        'id'            => 'footer-2',
        'description'   => __('Add widgets here.', 'ndv-theme'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer Widget 3', 'ndv-theme'),
        'id'            => 'footer-3',
        'description'   => __('Add widgets here.', 'ndv-theme'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'ndv_theme_widgets_init');

/**
 * Custom post types
 */
function ndv_register_post_types() {
    // Publications Post Type
    register_post_type('publication', array(
        'labels' => array(
            'name' => __('Publications', 'ndv-theme'),
            'singular_name' => __('Publication', 'ndv-theme'),
            'add_new' => __('Add New Publication', 'ndv-theme'),
            'add_new_item' => __('Add New Publication', 'ndv-theme'),
            'edit_item' => __('Edit Publication', 'ndv-theme'),
            'new_item' => __('New Publication', 'ndv-theme'),
            'view_item' => __('View Publication', 'ndv-theme'),
            'search_items' => __('Search Publications', 'ndv-theme'),
            'not_found' => __('No publications found', 'ndv-theme'),
            'not_found_in_trash' => __('No publications found in trash', 'ndv-theme'),
        ),
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-book',
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'rewrite' => array('slug' => 'publications'),
    ));
    
    // Events Post Type
    register_post_type('event', array(
        'labels' => array(
            'name' => __('Events', 'ndv-theme'),
            'singular_name' => __('Event', 'ndv-theme'),
            'add_new' => __('Add New Event', 'ndv-theme'),
            'add_new_item' => __('Add New Event', 'ndv-theme'),
            'edit_item' => __('Edit Event', 'ndv-theme'),
            'new_item' => __('New Event', 'ndv-theme'),
            'view_item' => __('View Event', 'ndv-theme'),
            'search_items' => __('Search Events', 'ndv-theme'),
            'not_found' => __('No events found', 'ndv-theme'),
            'not_found_in_trash' => __('No events found in trash', 'ndv-theme'),
        ),
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-calendar-alt',
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'rewrite' => array('slug' => 'events'),
    ));
    
    // Initiatives Post Type
    register_post_type('initiative', array(
        'labels' => array(
            'name' => __('Initiatives', 'ndv-theme'),
            'singular_name' => __('Initiative', 'ndv-theme'),
            'add_new' => __('Add New Initiative', 'ndv-theme'),
            'add_new_item' => __('Add New Initiative', 'ndv-theme'),
            'edit_item' => __('Edit Initiative', 'ndv-theme'),
            'new_item' => __('New Initiative', 'ndv-theme'),
            'view_item' => __('View Initiative', 'ndv-theme'),
            'search_items' => __('Search Initiatives', 'ndv-theme'),
            'not_found' => __('No initiatives found', 'ndv-theme'),
            'not_found_in_trash' => __('No initiatives found in trash', 'ndv-theme'),
        ),
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-lightbulb',
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'rewrite' => array('slug' => 'initiatives'),
    ));
}
add_action('init', 'ndv_register_post_types');

/**
 * Custom taxonomies
 */
function ndv_register_taxonomies() {
    // Publication Categories
    register_taxonomy('publication_category', 'publication', array(
        'labels' => array(
            'name' => __('Publication Categories', 'ndv-theme'),
            'singular_name' => __('Publication Category', 'ndv-theme'),
        ),
        'hierarchical' => true,
        'public' => true,
        'rewrite' => array('slug' => 'publication-category'),
    ));
    
    // Event Categories
    register_taxonomy('event_category', 'event', array(
        'labels' => array(
            'name' => __('Event Categories', 'ndv-theme'),
            'singular_name' => __('Event Category', 'ndv-theme'),
        ),
        'hierarchical' => true,
        'public' => true,
        'rewrite' => array('slug' => 'event-category'),
    ));
}
add_action('init', 'ndv_register_taxonomies');

/**
 * Customizer additions
 */
function ndv_customize_register($wp_customize) {
    // Add NDV Settings Panel
    $wp_customize->add_panel('ndv_settings', array(
        'title' => __('NDV Settings', 'ndv-theme'),
        'priority' => 30,
    ));
    
    // Hero Section
    $wp_customize->add_section('ndv_hero', array(
        'title' => __('Hero Section', 'ndv-theme'),
        'panel' => 'ndv_settings',
    ));
    
    $wp_customize->add_setting('ndv_hero_title', array(
        'default' => 'Restoring Bharat\'s Civilizational, Legal, and Cultural Sovereignty.',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('ndv_hero_title', array(
        'label' => __('Hero Title', 'ndv-theme'),
        'section' => 'ndv_hero',
        'type' => 'text',
    ));
    
    $wp_customize->add_setting('ndv_hero_subtitle', array(
        'default' => 'National Development Volunteers - A legal-policy think tank dedicated to preserving and promoting India\'s civilizational heritage through law and policy.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    
    $wp_customize->add_control('ndv_hero_subtitle', array(
        'label' => __('Hero Subtitle', 'ndv-theme'),
        'section' => 'ndv_hero',
        'type' => 'textarea',
    ));
    
    // Contact Information
    $wp_customize->add_section('ndv_contact', array(
        'title' => __('Contact Information', 'ndv-theme'),
        'panel' => 'ndv_settings',
    ));
    
    $wp_customize->add_setting('ndv_email_collaborate', array(
        'default' => 'collaborate@ndv.in',
        'sanitize_callback' => 'sanitize_email',
    ));
    
    $wp_customize->add_control('ndv_email_collaborate', array(
        'label' => __('Collaboration Email', 'ndv-theme'),
        'section' => 'ndv_contact',
        'type' => 'email',
    ));
    
    $wp_customize->add_setting('ndv_email_media', array(
        'default' => 'media@ndv.in',
        'sanitize_callback' => 'sanitize_email',
    ));
    
    $wp_customize->add_control('ndv_email_media', array(
        'label' => __('Media Email', 'ndv-theme'),
        'section' => 'ndv_contact',
        'type' => 'email',
    ));
    
    $wp_customize->add_setting('ndv_email_response', array(
        'default' => 'response@ndv.in',
        'sanitize_callback' => 'sanitize_email',
    ));
    
    $wp_customize->add_control('ndv_email_response', array(
        'label' => __('Response Email', 'ndv-theme'),
        'section' => 'ndv_contact',
        'type' => 'email',
    ));
}
add_action('customize_register', 'ndv_customize_register');

/**
 * Add custom fields to posts
 */
function ndv_add_meta_boxes() {
    add_meta_box(
        'ndv_publication_details',
        __('Publication Details', 'ndv-theme'),
        'ndv_publication_details_callback',
        'publication',
        'normal',
        'high'
    );
    
    add_meta_box(
        'ndv_event_details',
        __('Event Details', 'ndv-theme'),
        'ndv_event_details_callback',
        'event',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'ndv_add_meta_boxes');

/**
 * Publication details meta box callback
 */
function ndv_publication_details_callback($post) {
    wp_nonce_field('ndv_publication_details', 'ndv_publication_details_nonce');
    
    $author = get_post_meta($post->ID, '_ndv_publication_author', true);
    $date = get_post_meta($post->ID, '_ndv_publication_date', true);
    $download_url = get_post_meta($post->ID, '_ndv_publication_download_url', true);
    
    echo '<table class="form-table">';
    echo '<tr><th><label for="ndv_publication_author">Author</label></th>';
    echo '<td><input type="text" id="ndv_publication_author" name="ndv_publication_author" value="' . esc_attr($author) . '" style="width: 100%;" /></td></tr>';
    echo '<tr><th><label for="ndv_publication_date">Publication Date</label></th>';
    echo '<td><input type="date" id="ndv_publication_date" name="ndv_publication_date" value="' . esc_attr($date) . '" /></td></tr>';
    echo '<tr><th><label for="ndv_publication_download_url">Download URL</label></th>';
    echo '<td><input type="url" id="ndv_publication_download_url" name="ndv_publication_download_url" value="' . esc_attr($download_url) . '" style="width: 100%;" /></td></tr>';
    echo '</table>';
}

/**
 * Event details meta box callback
 */
function ndv_event_details_callback($post) {
    wp_nonce_field('ndv_event_details', 'ndv_event_details_nonce');
    
    $event_date = get_post_meta($post->ID, '_ndv_event_date', true);
    $event_time = get_post_meta($post->ID, '_ndv_event_time', true);
    $event_location = get_post_meta($post->ID, '_ndv_event_location', true);
    $event_registration_url = get_post_meta($post->ID, '_ndv_event_registration_url', true);
    
    echo '<table class="form-table">';
    echo '<tr><th><label for="ndv_event_date">Event Date</label></th>';
    echo '<td><input type="date" id="ndv_event_date" name="ndv_event_date" value="' . esc_attr($event_date) . '" /></td></tr>';
    echo '<tr><th><label for="ndv_event_time">Event Time</label></th>';
    echo '<td><input type="time" id="ndv_event_time" name="ndv_event_time" value="' . esc_attr($event_time) . '" /></td></tr>';
    echo '<tr><th><label for="ndv_event_location">Location</label></th>';
    echo '<td><input type="text" id="ndv_event_location" name="ndv_event_location" value="' . esc_attr($event_location) . '" style="width: 100%;" /></td></tr>';
    echo '<tr><th><label for="ndv_event_registration_url">Registration URL</label></th>';
    echo '<td><input type="url" id="ndv_event_registration_url" name="ndv_event_registration_url" value="' . esc_attr($event_registration_url) . '" style="width: 100%;" /></td></tr>';
    echo '</table>';
}

/**
 * Save meta box data
 */
function ndv_save_meta_boxes($post_id) {
    // Publication details
    if (isset($_POST['ndv_publication_details_nonce']) && wp_verify_nonce($_POST['ndv_publication_details_nonce'], 'ndv_publication_details')) {
        if (isset($_POST['ndv_publication_author'])) {
            update_post_meta($post_id, '_ndv_publication_author', sanitize_text_field($_POST['ndv_publication_author']));
        }
        if (isset($_POST['ndv_publication_date'])) {
            update_post_meta($post_id, '_ndv_publication_date', sanitize_text_field($_POST['ndv_publication_date']));
        }
        if (isset($_POST['ndv_publication_download_url'])) {
            update_post_meta($post_id, '_ndv_publication_download_url', esc_url_raw($_POST['ndv_publication_download_url']));
        }
    }
    
    // Event details
    if (isset($_POST['ndv_event_details_nonce']) && wp_verify_nonce($_POST['ndv_event_details_nonce'], 'ndv_event_details')) {
        if (isset($_POST['ndv_event_date'])) {
            update_post_meta($post_id, '_ndv_event_date', sanitize_text_field($_POST['ndv_event_date']));
        }
        if (isset($_POST['ndv_event_time'])) {
            update_post_meta($post_id, '_ndv_event_time', sanitize_text_field($_POST['ndv_event_time']));
        }
        if (isset($_POST['ndv_event_location'])) {
            update_post_meta($post_id, '_ndv_event_location', sanitize_text_field($_POST['ndv_event_location']));
        }
        if (isset($_POST['ndv_event_registration_url'])) {
            update_post_meta($post_id, '_ndv_event_registration_url', esc_url_raw($_POST['ndv_event_registration_url']));
        }
    }
}
add_action('save_post', 'ndv_save_meta_boxes');

/**
 * Custom excerpt length
 */
function ndv_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'ndv_excerpt_length');

/**
 * Custom excerpt more
 */
function ndv_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'ndv_excerpt_more');

/**
 * Add custom body classes
 */
function ndv_body_classes($classes) {
    if (is_front_page()) {
        $classes[] = 'home-page';
    }
    if (is_page_template('page-about.php')) {
        $classes[] = 'about-page';
    }
    return $classes;
}
add_filter('body_class', 'ndv_body_classes');

/**
 * Security enhancements
 */
function ndv_security_enhancements() {
    // Remove WordPress version from head
    remove_action('wp_head', 'wp_generator');
    
    // Remove RSD link
    remove_action('wp_head', 'rsd_link');
    
    // Remove wlwmanifest link
    remove_action('wp_head', 'wlwmanifest_link');
    
    // Remove shortlink
    remove_action('wp_head', 'wp_shortlink_wp_head');
}
add_action('init', 'ndv_security_enhancements');

/**
 * Performance optimizations
 */
function ndv_performance_optimizations() {
    // Remove emoji scripts
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    
    // Remove unnecessary scripts
    wp_dequeue_script('wp-embed');
}
add_action('init', 'ndv_performance_optimizations');

// Include link verification functions
require_once get_template_directory() . '/functions-link-verification.php';
