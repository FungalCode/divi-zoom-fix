<?php
/*
Plugin Name: Divi Zoom Fix
Description: Enables mobile zooming on Divi sites by overriding the parent theme viewport meta.
Version: 1.1
Author: Samuel Lackner
License: GPL2+
License URI: https://www.gnu.org/licenses/gpl-2.0.html
*/

if ( ! defined( 'ABSPATH' ) ) exit; // Prevent direct access

if ( class_exists( 'ET_Builder_Plugin' ) ) {

    /**
     * Remove Divi's default viewport meta.
     */
    function divi_zoom_fix_remove_divi_viewport() {
        if ( function_exists( 'et_add_viewport_meta' ) ) {
            remove_action( 'wp_head', 'et_add_viewport_meta' );
        }
    }
    add_action( 'after_setup_theme', 'divi_zoom_fix_remove_divi_viewport' );

    /**
     * Add custom viewport meta to allow zooming.
     */
    function divi_zoom_fix_add_custom_viewport() {
        echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">' . "\n";
    }
    add_action( 'wp_head', 'divi_zoom_fix_add_custom_viewport', 1 ); // priority 1 ensures it loads early
}
