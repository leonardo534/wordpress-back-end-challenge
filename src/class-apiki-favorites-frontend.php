<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Apiki_Favorites_Frontend {

	/**
	 * @var Apiki_Favorites_Repository
	 */
	private $repository;

	public function __construct( Apiki_Favorites_Repository $repository ) {
		$this->repository = $repository;
	}

	/**
	 * @return void
	 */
	public function enqueue_assets() {
		if ( ! is_singular( 'post' ) || ! is_user_logged_in() ) {
			return;
		}

		$post_id = (int) get_queried_object_id();
		if ( $post_id <= 0 ) {
			return;
		}

		$user_id       = get_current_user_id();
		$is_favorited  = $this->repository->exists( $user_id, $post_id );

		wp_enqueue_style(
			'apiki-favorites',
			APIKI_FAVORITES_URL . 'assets/css/apiki-favorites.css',
			array(),
			APIKI_FAVORITES_VERSION
		);

		wp_enqueue_script(
			'apiki-favorites',
			APIKI_FAVORITES_URL . 'assets/js/apiki-favorites.js',
			array(),
			APIKI_FAVORITES_VERSION,
			true
		);

		wp_localize_script(
			'apiki-favorites',
			'ApikiFavoritesData',
			array(
				'nonce'       => wp_create_nonce( 'wp_rest' ),
				'restBase'    => esc_url_raw( rest_url( 'apiki-favorites/v1/favorites' ) ),
				'currentPostId' => $post_id,
				'isFavorited' => (bool) $is_favorited,
				'labels'      => array(
					'favorite'   => __( 'Favoritar', 'apiki-favorites' ),
					'unfavorite' => __( 'Desfavoritar', 'apiki-favorites' ),
					'loading'    => __( 'Carregando...', 'apiki-favorites' ),
					'error'      => __( 'Nao foi possivel atualizar favorito.', 'apiki-favorites' ),
				),
			)
		);
	}

	/**
	 * @param string $content
	 *
	 * @return string
	 */
	public function append_button_to_content( $content ) {
		if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || ! is_user_logged_in() ) {
			return $content;
		}

		return $content . $this->get_button_markup( get_the_ID() );
	}

	/**
	 * Shortcode: [apiki_favorite_button]
	 *
	 * @param array<string, mixed> $atts
	 *
	 * @return string
	 */
	public function favorite_button_shortcode( $atts ) {
		if ( ! is_user_logged_in() ) {
			return '';
		}

		$atts = shortcode_atts(
			array(
				'post_id' => 0,
			),
			$atts,
			'apiki_favorite_button'
		);

		$post_id = (int) $atts['post_id'];
		if ( $post_id <= 0 ) {
			$post_id = (int) get_the_ID();
		}

		if ( $post_id <= 0 ) {
			return '';
		}

		return $this->get_button_markup( $post_id );
	}

	/**
	 * Shortcode: [apiki_favorites_list]
	 *
	 * @return string
	 */
	public function favorites_list_shortcode() {
		if ( ! is_user_logged_in() ) {
			return '<p>' . esc_html__( 'Voce precisa estar logado para ver seus favoritos.', 'apiki-favorites' ) . '</p>';
		}

		$user_id  = get_current_user_id();
		$post_ids = $this->repository->list_post_ids_by_user( $user_id );

		if ( empty( $post_ids ) ) {
			return '<p>' . esc_html__( 'Voce ainda nao possui posts favoritados.', 'apiki-favorites' ) . '</p>';
		}

		$posts = get_posts(
			array(
				'post_type'      => 'any',
				'post__in'       => $post_ids,
				'orderby'        => 'post__in',
				'posts_per_page' => -1,
			)
		);

		if ( empty( $posts ) ) {
			return '<p>' . esc_html__( 'Nao foi possivel carregar os favoritos.', 'apiki-favorites' ) . '</p>';
		}

		$html = '<div class="apiki-favorites-list-wrapper">';
		$html .= '<h3>' . esc_html__( 'Meus Favoritos', 'apiki-favorites' ) . '</h3>';
		$html .= '<ul class="apiki-favorites-list">';

		foreach ( $posts as $post ) {
			$html .= '<li class="apiki-favorites-list-item">';
			$html .= '<a href="' . esc_url( get_permalink( $post ) ) . '">';
			$html .= esc_html( get_the_title( $post ) );
			$html .= '</a>';
			$html .= '</li>';
		}

		$html .= '</ul>';
		$html .= '</div>';

		return $html;
	}

	/**
	 * @param int $post_id
	 *
	 * @return string
	 */
	private function get_button_markup( $post_id ) {
		$button = '<div class="apiki-favorites-wrapper">';
		$button .= '<button type="button" class="apiki-favorites-toggle" data-post-id="' . esc_attr( $post_id ) . '" aria-pressed="false"></button>';
		$button .= '<span class="apiki-favorites-feedback" aria-live="polite"></span>';
		$button .= '</div>';

		return $button;
	}
}
