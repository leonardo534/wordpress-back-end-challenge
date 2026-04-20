<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Apiki_Favorites_Plugin {

	/**
	 * @var Apiki_Favorites_Plugin|null
	 */
	private static $instance = null;

	/**
	 * @var Apiki_Favorites_Rest_Controller
	 */
	private $rest_controller;

	/**
	 * @var Apiki_Favorites_Frontend
	 */
	private $frontend;

	/**
	 * @return Apiki_Favorites_Plugin
	 */
	public static function init() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	private function __construct() {
		$repository           = new Apiki_Favorites_Repository();
		$this->rest_controller = new Apiki_Favorites_Rest_Controller( $repository );
		$this->frontend        = new Apiki_Favorites_Frontend( $repository );

		add_action( 'rest_api_init', array( $this->rest_controller, 'register_routes' ) );
		add_action( 'wp_enqueue_scripts', array( $this->frontend, 'enqueue_assets' ) );
		add_filter( 'the_content', array( $this->frontend, 'append_button_to_content' ) );
		add_shortcode( 'apiki_favorite_button', array( $this->frontend, 'favorite_button_shortcode' ) );
		add_shortcode( 'apiki_favorites_list', array( $this->frontend, 'favorites_list_shortcode' ) );
	}
}
