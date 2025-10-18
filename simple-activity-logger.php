<?php
/*
 * Plugin Name: Simple Activity Logger
 * Description: Saves users activity logs
 * Version: 0.1.0
 * Requires at least: 6.0
 * Requires PHP: 8.1
 * Author: Mbran
 * License: GPL v2 or later
 * Text Domain: simple-activity-logger
 */

use Mbran\SimpleActivityLogger\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( file_exists( __DIR__ . '/vendor/autoload.php' ) ) {
	require __DIR__ . '/vendor/autoload.php';
} else {

	return;
}
define( 'SAL_PATH', plugin_dir_path( __FILE__ ) );

register_activation_hook( __FILE__, function () {
	$plugin = new Plugin();
	$plugin->activate();
} );

register_deactivation_hook( __FILE__, function () {
	$plugin = new Plugin();
	$plugin->deactivate();
} );


add_action( 'plugins_loaded', function () {
	$plugin = new Plugin();
	$plugin->run();
} );