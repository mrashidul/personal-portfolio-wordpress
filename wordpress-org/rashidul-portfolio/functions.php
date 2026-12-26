<?php
/** Theme setup. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
function rashidul_portfolio_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 240, 'flex-height' => true, 'flex-width' => true ) );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'wp-block-styles' );
    add_editor_style( 'assets/css/editor.css' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    register_nav_menus( array( 'primary' => __( 'Primary menu', 'rashidul-portfolio' ) ) );
}
add_action( 'after_setup_theme', 'rashidul_portfolio_setup' );
function rashidul_portfolio_enqueue() {
    $path = get_theme_file_path( 'assets/' );
    foreach ( array( 'style', 'responsive' ) as $name ) {
        wp_enqueue_style( 'rashidul-portfolio-' . $name, get_theme_file_uri( 'assets/css/' . $name . '.css' ), array(), (string) filemtime( $path . 'css/' . $name . '.css' ) );
    }
    wp_enqueue_style( 'rashidul-portfolio-print', get_theme_file_uri( 'assets/css/print.css' ), array(), (string) filemtime( $path . 'css/print.css' ), 'print' );
    wp_enqueue_script( 'rashidul-portfolio-navigation', get_theme_file_uri( 'assets/js/navigation.js' ), array(), (string) filemtime( $path . 'js/navigation.js' ), true );
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
    wp_localize_script( 'rashidul-portfolio-navigation', 'rashidulPortfolioLabels', array(
        'openNavigation' => __( 'Open navigation', 'rashidul-portfolio' ),
        'closeNavigation' => __( 'Close navigation', 'rashidul-portfolio' ),
        'switchDark' => __( 'Switch to dark mode', 'rashidul-portfolio' ),
        'switchLight' => __( 'Switch to light mode', 'rashidul-portfolio' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'rashidul_portfolio_enqueue' );
function rashidul_portfolio_project_pages( $limit = -1 ) {
    $parent = get_page_by_path( 'projects' );
    if ( ! $parent ) { return array(); }
    return get_posts( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_parent' => $parent->ID, 'posts_per_page' => $limit, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
}

/** Apply the saved theme before styles render, avoiding a visible color flash. */
function rashidul_portfolio_initial_theme() {
    ?>
    <script>try{document.documentElement.dataset.theme=localStorage.getItem('rashidul-portfolio-theme')||'light'}catch(e){}</script>
    <?php
}
add_action( 'wp_head', 'rashidul_portfolio_initial_theme', 1 );
