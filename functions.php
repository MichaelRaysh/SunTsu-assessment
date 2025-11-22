<?php
/**
 * Suntsu Assessment Theme functions
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Enqueue scripts and styles.
 */
function suntsu_assessment_enqueue_assets() {
    $theme_version = wp_get_theme()->get( 'Version' );

    wp_enqueue_style(
        'suntsu-assessment-main',
        get_template_directory_uri() . '/assets/css/main.css',
        array(),
        $theme_version
    );

    wp_enqueue_script(
        'suntsu-assessment-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array( 'jquery' ),
        $theme_version,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'suntsu_assessment_enqueue_assets' );

/**
 * Theme setup.
 */
function suntsu_assessment_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );

    register_nav_menus(
        array(
            'primary' => __( 'Primary Menu', 'suntsu-assessment' ),
        )
    );
}
add_action( 'after_setup_theme', 'suntsu_assessment_setup' );


/** Data Array **/ 

$suntsu_products = array(
    array(
        'name'         => 'XO-1000 Precision Oscillator',
        'manufacturer' => 'Suntsu',
        'category'     => 'Oscillators',
        'in_stock'     => true,
    ),

    array(
        'name' => 'Michael-1000 Super Controller',
        'manufacturer' => 'Suntsutech',
        'category' => 'Controllers',
        'in_stock' => true,
    ),
    array(
        'name' => 'Plutonium Space Modulator',
        'manufacturer' => 'ACME Corp',
        'category' => 'Space Modulators',
        'in_stock' => true,        
    ),
    array(
        'name' => 'Gamma Ray Deflector',
        'manufacturer' => 'Stark Industries',
        'category' => 'Deflectors',
        'in_stock' => true,
    ),
    array(
        'name' => 'Quantum Flux Capacitor',
        'manufacturer' => 'Wayne Enterprises',
        'category' => 'Flux Capacitors',
        'in_stock' => false,
    )
);


/** End Data Array **/ 


/* Start Filter Function */

function suntsu_get_in_stock_products_by_category( $products, $category ) {
    $filtered_products = array();
    
    foreach ( $products as $product ) {
        if ( ! isset( $product['category'] ) || ! isset( $product['in_stock'] ) ) {
            continue;
        }
        
        // Category match and in_stock check
        if ( $product['category'] === $category && ! empty( $product['in_stock'] ) ) {
            $filtered_products[] = $product;
        }
    }
    
    return $filtered_products;
}

/**  End Filter Function **/



