<?php
/** Theme setup and integration. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function rashidul_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'responsive-embeds' );
    register_nav_menus( array( 'primary' => __( 'Primary navigation', 'rashidul-portfolio' ) ) );
}
add_action( 'after_setup_theme', 'rashidul_setup' );

function rashidul_asset( $path ) { return get_theme_file_uri( 'assets/' . ltrim( $path, '/' ) ); }
function rashidul_page_url( $slug ) {
    $page = get_page_by_path( $slug );
    return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}
function rashidul_field( $name, $fallback = '', $post_id = false ) {
    $value = function_exists( 'get_field' ) ? get_field( $name, $post_id ?: get_the_ID() ) : null;
    return ( null !== $value && false !== $value && '' !== $value ) ? $value : $fallback;
}
function rashidul_home_field( $name, $fallback = '' ) {
    return rashidul_field( $name, $fallback, (int) get_option( 'page_on_front' ) ?: get_the_ID() );
}
function rashidul_project_fallback_url( $id ) { return add_query_arg( 'portfolio_case', sanitize_key( $id ), home_url( '/' ) ); }
add_filter( 'template_include', function ( $template ) {
    if ( isset( $_GET['portfolio_case'] ) ) { return get_theme_file_path( 'page-project-details.php' ); }
    return $template;
} );

function rashidul_enqueue() {
    $base = get_theme_file_path( 'assets/' );
    foreach ( array( 'style', 'responsive' ) as $name ) {
        wp_enqueue_style( 'rashidul-' . $name, rashidul_asset( 'css/' . $name . '.css' ), array(), (string) filemtime( $base . 'css/' . $name . '.css' ) );
    }
    wp_enqueue_style( 'rashidul-print', rashidul_asset( 'css/print.css' ), array(), (string) filemtime( $base . 'css/print.css' ), 'print' );
    wp_enqueue_script( 'rashidul-theme', rashidul_asset( 'js/theme.js' ), array(), (string) filemtime( $base . 'js/theme.js' ), true );
    $front_id = (int) get_option( 'page_on_front' );
    $email = sanitize_email( rashidul_field( 'contact_email', 'rashidul.guru@gmail.com', $front_id ) );
    $endpoint = esc_url_raw( rashidul_field( 'contact_form_endpoint', '', $front_id ) );
    wp_enqueue_script( 'rashidul-main', rashidul_asset( 'js/main.js' ), array(), (string) filemtime( $base . 'js/main.js' ), true );
    wp_add_inline_script( 'rashidul-main', 'window.PORTFOLIO_CONTACT_EMAIL=' . wp_json_encode( $email ) . ';window.PORTFOLIO_FORM_ENDPOINT=' . wp_json_encode( $endpoint ) . ';', 'before' );
    if ( is_post_type_archive( 'portfolio_project' ) || is_page( 'project-details' ) || isset( $_GET['portfolio_case'] ) ) {
        wp_enqueue_script( 'rashidul-portfolio', rashidul_asset( 'js/portfolio.js' ), array(), (string) filemtime( $base . 'js/portfolio.js' ), true );
    }
}
add_action( 'wp_enqueue_scripts', 'rashidul_enqueue' );

function rashidul_content_types() {
    register_post_type( 'portfolio_project', array(
        'labels' => array( 'name' => __( 'Projects', 'rashidul-portfolio' ), 'singular_name' => __( 'Project', 'rashidul-portfolio' ) ),
        'public' => true, 'has_archive' => true, 'rewrite' => array( 'slug' => 'projects' ),
        'menu_icon' => 'dashicons-portfolio', 'show_in_rest' => true,
        'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'page-attributes' ),
    ) );
    register_post_type( 'portfolio_role', array(
        'labels' => array( 'name' => __( 'Experience', 'rashidul-portfolio' ), 'singular_name' => __( 'Role', 'rashidul-portfolio' ) ),
        'public' => false, 'show_ui' => true, 'show_in_rest' => true, 'menu_icon' => 'dashicons-businessperson',
        'supports' => array( 'title', 'editor', 'thumbnail', 'revisions', 'page-attributes' ),
    ) );
}
add_action( 'init', 'rashidul_content_types' );
add_filter( 'pre_handle_404', function ( $preempt, $query ) {
    if ( $query->is_main_query() && $query->is_post_type_archive( 'portfolio_project' ) ) {
        status_header( 200 );
        return true;
    }
    return $preempt;
}, 10, 2 );

function rashidul_meta() {
    if ( is_admin() ) { return; }
    $description = is_front_page() ? 'Portfolio of Md. Rashidul Islam, a full-stack developer and technology leader based in Malaysia.' : wp_strip_all_tags( get_the_excerpt() );
    if ( ! $description ) { $description = get_bloginfo( 'description' ); }
    $url = is_singular() ? get_permalink() : ( is_post_type_archive( 'portfolio_project' ) ? get_post_type_archive_link( 'portfolio_project' ) : home_url( '/' ) );
    echo '<meta name="author" content="Md Rashidul Islam">' . "\n";
    echo '<link rel="author" href="https://www.linkedin.com/in/engmdrashidulislam/">' . "\n";
    echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
    echo '<meta property="og:type" content="' . ( is_singular( 'portfolio_project' ) || is_single() ? 'article' : 'profile' ) . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
    echo '<meta property="og:image" content="' . esc_url( rashidul_asset( 'images/social-card.svg' ) ) . '">' . "\n";
    if ( is_front_page() ) {
        echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'ProfilePage', 'mainEntity' => array( '@type' => 'Person', 'name' => 'Md Rashidul Islam', 'url' => 'https://www.linkedin.com/in/engmdrashidulislam/', 'jobTitle' => 'Chief Technology Officer', 'address' => array( '@type' => 'PostalAddress', 'addressRegion' => 'Selangor', 'addressCountry' => 'MY' ) ) ) ) . '</script>' . "\n";
    }
}
add_action( 'wp_head', 'rashidul_meta', 1 );
require get_theme_file_path( 'inc/acf-fields.php' );
require get_theme_file_path( 'inc/render.php' );

add_action( 'after_switch_theme', 'flush_rewrite_rules' );
