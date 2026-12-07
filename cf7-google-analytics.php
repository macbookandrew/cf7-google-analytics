<?php
/**
 * Plugin Name: Contact Form 7 Google Analytics Integration
 * Plugin URI: https://andrewrminion.com/contact-form-7-google-analytics/
 * Description: Adds Google Analytics Event Tracking to all Contact Form 7 forms.
 * Tags: contact form, contact form 7, cf7, contactform7, google analytics, ga, universal, forms, form, track, tracking, event, events, goal, goals
 * Version: 1.8.13
 * Requires at least: 4.7
 * Author: Andrew Minion
 * Author URI: https://www.andrewrminion.com
 * License: GPL2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: cf7-google-analytics
 *
 * @package WordPress
 * @subpackage CF7_Google_Analytics
 */

/** Don't allow calling this file directly */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Define the plugin file */
if ( ! defined( 'CF7GA_PLUGIN_FILE' ) ) {
	define( 'CF7GA_PLUGIN_FILE', __FILE__ );
}

define( 'CF7GA_PLUGIN_VERSION', '1.8.13' );

/** Include the main class. */
if ( ! class_exists( 'CF7GA_Google_Analytics' ) ) {
	include_once dirname( __FILE__ ) . '/inc/class-cf7-google-analytics.php';
	new CF7GA_Google_Analytics();
}
