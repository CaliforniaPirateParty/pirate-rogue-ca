<?php
/**
 * Pirate Rogue CA - Child Theme Functions
 * California Pirate Party - The Party of Digital Rights
 */

// Enqueue parent + child styles
add_action('wp_enqueue_scripts', 'pirate_rogue_ca_enqueue_styles');
function pirate_rogue_ca_enqueue_styles() {
    // Parent theme style
    wp_enqueue_style('pirate-rogue-style', get_template_directory_uri() . '/style.css');
    // Child theme style (loads after parent)
    wp_enqueue_style('pirate-rogue-ca-style', get_stylesheet_directory_uri() . '/style.css', array('pirate-rogue-style'), wp_get_theme()->get('Version'));
    // Google Fonts
    wp_enqueue_style('capirates-fonts', 'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;700&display=swap', array(), null);
    // Custom JS
    wp_enqueue_script('capirates-js', get_stylesheet_directory_uri() . '/js/capirates.js', array(), wp_get_theme()->get('Version'), true);
}

// Add body class for targeting
add_filter('body_class', 'pirate_rogue_ca_body_class');
function pirate_rogue_ca_body_class($classes) {
    $classes[] = 'pirate-rogue-ca';
    return $classes;
}
