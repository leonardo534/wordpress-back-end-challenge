<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Apiki_Favorites_Rest_Controller extends WP_REST_Controller {

	/**
	 * @var Apiki_Favorites_Repository
	 */
	private $repository;

	public function __construct( Apiki_Favorites_Repository $repository ) {
		$this->namespace  = 'apiki-favorites/v1';
		$this->rest_base  = 'favorites';
		$this->repository = $repository;
	}

	/**
	 * @return void
	 */
	public function register_routes() {
		register_rest_route(
			$this->namespace,
			'/' . $this->rest_base . '/(?P<post_id>\d+)',
			array(
				array(
					'methods'             => WP_REST_Server::CREATABLE,
					'callback'            => array( $this, 'favorite_post' ),
					'permission_callback' => array( $this, 'permissions_check' ),
					'args'                => array(
						'post_id' => array(
							'required'          => true,
							'validate_callback' => array( $this, 'validate_post_id' ),
						),
					),
				),
				array(
					'methods'             => WP_REST_Server::DELETABLE,
					'callback'            => array( $this, 'unfavorite_post' ),
					'permission_callback' => array( $this, 'permissions_check' ),
					'args'                => array(
						'post_id' => array(
							'required'          => true,
							'validate_callback' => array( $this, 'validate_post_id' ),
						),
					),
				),
			)
		);

		register_rest_route(
			$this->namespace,
			'/' . $this->rest_base,
			array(
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => array( $this, 'list_favorites' ),
					'permission_callback' => array( $this, 'permissions_check' ),
				),
			)
		);
	}

	/**
	 * @param WP_REST_Request $request
	 *
	 * @return WP_REST_Response|WP_Error
	 */
	public function favorite_post( WP_REST_Request $request ) {
		$user_id = get_current_user_id();
		$post_id = (int) $request->get_param( 'post_id' );

		if ( $this->repository->exists( $user_id, $post_id ) ) {
			return new WP_Error(
				'apiki_favorites_already_exists',
				__( 'Post is already favorited by this user.', 'apiki-favorites' ),
				array( 'status' => 409 )
			);
		}

		$inserted = $this->repository->add( $user_id, $post_id );
		if ( ! $inserted ) {
			return new WP_Error(
				'apiki_favorites_could_not_insert',
				__( 'Could not favorite this post.', 'apiki-favorites' ),
				array( 'status' => 500 )
			);
		}

		return new WP_REST_Response(
			array(
				'favorited' => true,
				'post_id'   => $post_id,
				'user_id'   => $user_id,
			),
			201
		);
	}

	/**
	 * @param WP_REST_Request $request
	 *
	 * @return WP_REST_Response|WP_Error
	 */
	public function unfavorite_post( WP_REST_Request $request ) {
		$user_id = get_current_user_id();
		$post_id = (int) $request->get_param( 'post_id' );

		if ( ! $this->repository->exists( $user_id, $post_id ) ) {
			return new WP_Error(
				'apiki_favorites_not_found',
				__( 'Favorite not found for this user.', 'apiki-favorites' ),
				array( 'status' => 404 )
			);
		}

		$removed = $this->repository->remove( $user_id, $post_id );
		if ( ! $removed ) {
			return new WP_Error(
				'apiki_favorites_could_not_delete',
				__( 'Could not unfavorite this post.', 'apiki-favorites' ),
				array( 'status' => 500 )
			);
		}

		return new WP_REST_Response(
			array(
				'favorited' => false,
				'post_id'   => $post_id,
				'user_id'   => $user_id,
			),
			200
		);
	}

	/**
	 * @param WP_REST_Request $request
	 *
	 * @return WP_REST_Response
	 */
	public function list_favorites( WP_REST_Request $request ) {
		$user_id  = get_current_user_id();
		$post_ids = $this->repository->list_post_ids_by_user( $user_id );

		return new WP_REST_Response(
			array(
				'user_id'  => $user_id,
				'post_ids' => $post_ids,
			),
			200
		);
	}

	/**
	 * @return bool
	 */
	public function permissions_check() {
		return is_user_logged_in();
	}

	/**
	 * @param mixed           $value
	 * @param WP_REST_Request $request
	 * @param string          $param
	 *
	 * @return bool
	 */
	public function validate_post_id( $value, $request, $param ) {
		$post = get_post( (int) $value );

		return $post instanceof WP_Post;
	}
}
