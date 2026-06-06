<?php
/**
 * AutomatLife Theme Functions
 *
 * @package AutomatLife
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Block direct access

/* =====================================================
   THEME SETUP
   ===================================================== */
if ( ! function_exists( 'automatlife_setup' ) ) :
function automatlife_setup() {

    // Make theme available for translation
    load_theme_textdomain( 'automatlife', get_template_directory() . '/languages' );

    // Add default posts and comments RSS feed links to head
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails on posts and pages
    add_theme_support( 'post-thumbnails' );

    // Set default thumbnail sizes
    add_image_size( 'automatlife-hero',        1600, 900,  true );
    add_image_size( 'automatlife-card',         640, 480,  true );
    add_image_size( 'automatlife-avatar',       200, 200,  true );
    add_image_size( 'automatlife-testimonial',  400, 400,  true );

    // Register Navigation Menus
    register_nav_menus( array(
        'primary'  => esc_html__( 'Primary Navigation',  'automatlife' ),
        'services' => esc_html__( 'Services Dropdown',   'automatlife' ),
        'footer-1' => esc_html__( 'Footer Column 1',     'automatlife' ),
        'footer-2' => esc_html__( 'Footer Column 2',     'automatlife' ),
        'footer-3' => esc_html__( 'Footer Column 3',     'automatlife' ),
        'legal'    => esc_html__( 'Legal / Bottom Bar',  'automatlife' ),
    ) );

    // Switch default core markup to output valid HTML5
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Add theme support for selective refresh for widgets
    add_theme_support( 'customize-selective-refresh-widgets' );

    // Add support for custom logo
    add_theme_support( 'custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // Add support for wide and full-width blocks (Gutenberg)
    add_theme_support( 'align-wide' );
    add_theme_support( 'responsive-embeds' );

    // Add support for Block Editor styles
    add_theme_support( 'wp-block-styles' );

    // Custom background
    add_theme_support( 'custom-background', array(
        'default-color' => '05050d',
    ) );
}
endif;
add_action( 'after_setup_theme', 'automatlife_setup' );

/* =====================================================
   CONTENT WIDTH
   ===================================================== */
if ( ! isset( $content_width ) ) {
    $content_width = 1200;
}

/* =====================================================
   ENQUEUE SCRIPTS & STYLES
   ===================================================== */
if ( ! function_exists( 'automatlife_scripts' ) ) :
function automatlife_scripts() {

    $theme_version = wp_get_theme()->get( 'Version' );

    // ── FONTS ─────────────────────────────────────────────
    // Inter Variable font — preloaded via header.php for performance
    // Nunito Sans
    wp_enqueue_style(
        'automatlife-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Nunito+Sans:wght@400;600;700&display=swap',
        array(),
        null
    );

    // ── MAIN STYLESHEET ───────────────────────────────────
    wp_enqueue_style(
        'automatlife-style',
        get_stylesheet_uri(),
        array( 'automatlife-fonts' ),
        $theme_version
    );

    // ── MAIN JS (deferred / module) ───────────────────────
    wp_enqueue_script(
        'automatlife-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        $theme_version,
        array(
            'in_footer' => true,
            'strategy'  => 'defer', // Non-blocking
        )
    );

    // ── COMMENT REPLY (only on singular with comments) ────
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }

    // ── LOCALIZE SCRIPT (pass PHP data to JS) ─────────────
    wp_localize_script( 'automatlife-main', 'AutomatLife', array(
        'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
        'nonce'     => wp_create_nonce( 'automatlife_nonce' ),
        'siteUrl'   => esc_url( home_url( '/' ) ),
        'themeUrl'  => esc_url( get_template_directory_uri() ),
        'strings'   => array(
            'sending'   => esc_html__( 'Sending…',        'automatlife' ),
            'sent'      => esc_html__( 'Message sent!',    'automatlife' ),
            'error'     => esc_html__( 'Something went wrong. Please try again.', 'automatlife' ),
        ),
    ) );
}
endif;
add_action( 'wp_enqueue_scripts', 'automatlife_scripts' );

/* =====================================================
   PRELOAD CRITICAL ASSETS (Performance)
   ===================================================== */
if ( ! function_exists( 'automatlife_preload_assets' ) ) :
function automatlife_preload_assets() {
    // Preconnect to Google Fonts
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
    // DNS prefetch for external resources
    echo '<link rel="dns-prefetch" href="//fonts.googleapis.com">' . "\n";
}
endif;
add_action( 'wp_head', 'automatlife_preload_assets', 1 );

/* =====================================================
   ADMIN SCRIPTS (Block Editor Styles)
   ===================================================== */
function automatlife_editor_styles() {
    add_editor_style( get_stylesheet_uri() );
}
add_action( 'admin_init', 'automatlife_editor_styles' );

/* =====================================================
   SIDEBARS / WIDGET AREAS
   ===================================================== */
if ( ! function_exists( 'automatlife_widgets_init' ) ) :
function automatlife_widgets_init() {
    register_sidebar( array(
        'name'          => esc_html__( 'Blog Sidebar', 'automatlife' ),
        'id'            => 'sidebar-1',
        'description'   => esc_html__( 'Add widgets here.', 'automatlife' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Widget Area', 'automatlife' ),
        'id'            => 'footer-widgets',
        'description'   => esc_html__( 'Footer dynamic widgets.', 'automatlife' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h5 class="widget-title">',
        'after_title'   => '</h5>',
    ) );
}
endif;
add_action( 'widgets_init', 'automatlife_widgets_init' );

/* =====================================================
   CUSTOM NAV WALKER (Dropdown Support)
   ===================================================== */
if ( ! class_exists( 'AutomatLife_Nav_Walker' ) ) :
class AutomatLife_Nav_Walker extends Walker_Nav_Menu {

    public function start_lvl( &$output, $depth = 0, $args = null ) {
        if ( $depth === 0 ) {
            $output .= '<div class="nav-dropdown__menu" role="menu">';
        }
    }

    public function end_lvl( &$output, $depth = 0, $args = null ) {
        if ( $depth === 0 ) {
            $output .= '</div>';
        }
    }

    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $classes      = empty( $item->classes ) ? array() : (array) $item->classes;
        $has_children = in_array( 'menu-item-has-children', $classes );

        if ( $depth === 0 && $has_children ) {
            $output .= '<div class="nav-dropdown">';
            $output .= '<button class="nav-dropdown__trigger" aria-haspopup="true" aria-expanded="false">';
            $output .= esc_html( $item->title );
            $output .= '<svg class="chevron" viewBox="0 0 10 6" fill="none" aria-hidden="true"><path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>';
            $output .= '</button>';
        } elseif ( $depth === 0 ) {
            $url        = esc_url( $item->url );
            $target     = ! empty( $item->target ) ? ' target="' . esc_attr( $item->target ) . '"' : '';
            $is_current = in_array( 'current-menu-item', $classes ) ? ' class="active"' : '';
            $output    .= '<a href="' . $url . '"' . $target . $is_current . '>' . esc_html( $item->title ) . '</a>';
        } else {
            // Dropdown items
            $url    = esc_url( $item->url );
            $target = ! empty( $item->target ) ? ' target="' . esc_attr( $item->target ) . '"' : '';
            // Get menu item description for subtitle
            $desc   = ! empty( $item->description ) ? '<span>' . esc_html( $item->description ) . '</span>' : '';
            $output .= '<a href="' . $url . '"' . $target . ' role="menuitem">';
            $output .= '<span class="dd-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg></span>';
            $output .= '<span class="dd-text"><strong>' . esc_html( $item->title ) . '</strong>' . $desc . '</span>';
            $output .= '</a>';
        }
    }

    public function end_el( &$output, $item, $depth = 0, $args = null ) {
        $classes      = empty( $item->classes ) ? array() : (array) $item->classes;
        $has_children = in_array( 'menu-item-has-children', $classes );

        if ( $depth === 0 && $has_children ) {
            $output .= '</div>'; // .nav-dropdown
        }
    }
}
endif;

/* =====================================================
   CONTACT FORM AJAX HANDLER (Lightweight)
   ===================================================== */
if ( ! function_exists( 'automatlife_handle_contact_form' ) ) :
function automatlife_handle_contact_form() {

    // Verify nonce
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'automatlife_nonce' ) ) {
        wp_send_json_error( array( 'message' => esc_html__( 'Security check failed.', 'automatlife' ) ) );
    }

    // Honeypot check (spam protection)
    if ( ! empty( $_POST['website_url'] ) ) {
        wp_send_json_error( array( 'message' => esc_html__( 'Spam detected.', 'automatlife' ) ) );
    }

    // Sanitize inputs
    $name          = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
    $email         = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
    $business_type = sanitize_text_field( wp_unslash( $_POST['business_type'] ?? '' ) );
    $message       = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

    // Validate required fields
    if ( empty( $name ) || empty( $email ) || empty( $message ) ) {
        wp_send_json_error( array( 'message' => esc_html__( 'Please fill in all required fields.', 'automatlife' ) ) );
    }

    if ( ! is_email( $email ) ) {
        wp_send_json_error( array( 'message' => esc_html__( 'Please enter a valid email address.', 'automatlife' ) ) );
    }

    // Compose email
    $admin_email = get_option( 'admin_email' );
    $subject     = sprintf(
        /* translators: %s: sender name */
        esc_html__( 'New Contact: %s — AutomatLife', 'automatlife' ),
        $name
    );

    $body  = "Name: {$name}\n";
    $body .= "Email: {$email}\n";
    $body .= "Business Type: {$business_type}\n\n";
    $body .= "Message:\n{$message}\n";

    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        "Reply-To: {$name} <{$email}>",
    );

    $sent = wp_mail( $admin_email, $subject, $body, $headers );

    if ( $sent ) {
        wp_send_json_success( array( 'message' => esc_html__( 'Your message has been sent successfully!', 'automatlife' ) ) );
    } else {
        wp_send_json_error( array( 'message' => esc_html__( 'Failed to send message. Please try again.', 'automatlife' ) ) );
    }
}
endif;
add_action( 'wp_ajax_nopriv_automatlife_contact', 'automatlife_handle_contact_form' );
add_action( 'wp_ajax_automatlife_contact',        'automatlife_handle_contact_form' );

/* =====================================================
   CUSTOM EXCERPT LENGTH
   ===================================================== */
function automatlife_excerpt_length( $length ) {
    return 25;
}
add_filter( 'excerpt_length', 'automatlife_excerpt_length', 999 );

function automatlife_excerpt_more( $more ) {
    return '&hellip;';
}
add_filter( 'excerpt_more', 'automatlife_excerpt_more' );

/* =====================================================
   BODY CLASSES
   ===================================================== */
function automatlife_body_classes( $classes ) {
    // Add class for non-singular pages
    if ( is_multi_author() ) {
        $classes[] = 'group-blog';
    }
    // Dark theme class
    $classes[] = 'theme-dark';
    return $classes;
}
add_filter( 'body_class', 'automatlife_body_classes' );

/* =====================================================
   REMOVE EMOJI SCRIPTS (Performance)
   ===================================================== */
function automatlife_disable_emojis() {
    remove_action( 'wp_head',             'print_emoji_detection_script', 7  );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script'     );
    remove_action( 'wp_print_styles',     'print_emoji_styles'               );
    remove_action( 'admin_print_styles',  'print_emoji_styles'               );
    remove_filter( 'the_content_feed',    'wp_staticize_emoji'               );
    remove_filter( 'comment_text_rss',    'wp_staticize_emoji'               );
    remove_filter( 'wp_mail',             'wp_staticize_emoji_for_email'     );
}
add_action( 'init', 'automatlife_disable_emojis' );

/* =====================================================
   REMOVE GUTENBERG BLOCK LIBRARY CSS (if not using blocks)
   Uncomment only if not using Gutenberg on the site
   ===================================================== */
// add_action( 'wp_enqueue_scripts', function() {
//     wp_dequeue_style( 'wp-block-library' );
//     wp_dequeue_style( 'wp-block-library-theme' );
// }, 100 );

/* =====================================================
   CLEAN UP WP HEAD (Performance)
   ===================================================== */
function automatlife_clean_head() {
    remove_action( 'wp_head', 'rsd_link'                         );
    remove_action( 'wp_head', 'wlwmanifest_link'                 );
    remove_action( 'wp_head', 'wp_generator'                     );
    remove_action( 'wp_head', 'wp_shortlink_wp_head'             );
    remove_action( 'wp_head', 'rest_output_link_wp_head'         );
    remove_action( 'wp_head', 'wp_oembed_add_discovery_links'    );
    remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head'  );
}
add_action( 'init', 'automatlife_clean_head' );

/* =====================================================
   HELPER: RENDER SVG ICON INLINE
   ===================================================== */
if ( ! function_exists( 'automatlife_icon' ) ) :
/**
 * Output an inline SVG icon from the /assets/icons/ directory.
 *
 * @param string $name    Icon filename without extension.
 * @param string $classes Additional CSS classes.
 * @param string $aria    Aria label (empty = aria-hidden).
 */
function automatlife_icon( $name, $classes = '', $aria = '' ) {
    $file = get_template_directory() . '/assets/icons/' . sanitize_file_name( $name ) . '.svg';
    if ( file_exists( $file ) ) {
        $svg = file_get_contents( $file ); // phpcs:ignore
        if ( $classes ) {
            $svg = str_replace( '<svg ', '<svg class="' . esc_attr( $classes ) . '" ', $svg );
        }
        if ( $aria ) {
            $svg = str_replace( '<svg ', '<svg aria-label="' . esc_attr( $aria ) . '" role="img" ', $svg );
        } else {
            $svg = str_replace( '<svg ', '<svg aria-hidden="true" focusable="false" ', $svg );
        }
        echo $svg; // phpcs:ignore WordPress.Security.EscapeOutput
    }
}
endif;

/* =====================================================
   HELPER: STAR RATING SVG
   ===================================================== */
if ( ! function_exists( 'automatlife_stars' ) ) :
/**
 * Output SVG star rating.
 *
 * @param int $count Number of stars (1-5).
 */
function automatlife_stars( $count = 5 ) {
    echo '<div class="stars" role="img" aria-label="' . esc_attr( sprintf( '%d out of 5 stars', $count ) ) . '">';
    for ( $i = 1; $i <= 5; $i++ ) {
        if ( $i <= $count ) {
            echo '<svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>';
        } else {
            echo '<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>';
        }
    }
    echo '</div>';
}
endif;

/* =====================================================
   SCHEMA / STRUCTURED DATA (SEO)
   ===================================================== */
function automatlife_schema_org() {
    if ( ! is_front_page() ) return;

    $schema = array(
        '@context'        => 'https://schema.org',
        '@type'           => 'Organization',
        'name'            => get_bloginfo( 'name' ),
        'url'             => esc_url( home_url( '/' ) ),
        'description'     => get_bloginfo( 'description' ),
        'foundingDate'    => '2024',
        'serviceType'     => array( 'Business Automation', 'AI Chatbot', 'Content Creation' ),
        'contactPoint'    => array(
            '@type'             => 'ContactPoint',
            'contactType'       => 'customer service',
            'availableLanguage' => 'English',
        ),
        'sameAs' => array(
            // Replace with real social URLs
            'https://twitter.com/automatlife',
            'https://linkedin.com/company/automatlife',
            'https://instagram.com/automatlife',
        ),
    );

    echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . '</script>' . "\n";
}
add_action( 'wp_head', 'automatlife_schema_org', 99 );
