<?php
/**
 * Plugin Name: Apiki Favorites
 * Description: Favorite and unfavorite posts through the WordPress REST API.
 * Version: 1.0.0
 * Author: Leonardo Silva
 * Requires PHP: >= 5.6
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'APIKI_FAVORITES_VERSION', '1.0.0' );
define( 'APIKI_FAVORITES_PATH', plugin_dir_path( __FILE__ ) );
define( 'APIKI_FAVORITES_URL', plugin_dir_url( __FILE__ ) );

require_once APIKI_FAVORITES_PATH . 'src/class-apiki-favorites-plugin.php';
require_once APIKI_FAVORITES_PATH . 'src/class-apiki-favorites-database.php';
require_once APIKI_FAVORITES_PATH . 'src/class-apiki-favorites-repository.php';
require_once APIKI_FAVORITES_PATH . 'src/class-apiki-favorites-rest-controller.php';
require_once APIKI_FAVORITES_PATH . 'src/class-apiki-favorites-frontend.php';

register_activation_hook( __FILE__, array( 'Apiki_Favorites_Database', 'activate' ) );

Apiki_Favorites_Plugin::init();
