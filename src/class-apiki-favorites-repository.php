<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Apiki_Favorites_Repository {

	/**
	 * @var wpdb
	 */
	private $wpdb;

	/**
	 * @var string
	 */
	private $table_name;

	public function __construct() {
		global $wpdb;

		$this->wpdb       = $wpdb;
		$this->table_name = Apiki_Favorites_Database::table_name();
	}

	/**
	 * @param int $user_id
	 * @param int $post_id
	 *
	 * @return bool
	 */
	public function add( $user_id, $post_id ) {
		$inserted = $this->wpdb->insert(
			$this->table_name,
			array(
				'user_id' => (int) $user_id,
				'post_id' => (int) $post_id,
			),
			array( '%d', '%d' )
		);

		return false !== $inserted;
	}

	/**
	 * @param int $user_id
	 * @param int $post_id
	 *
	 * @return bool
	 */
	public function remove( $user_id, $post_id ) {
		$deleted = $this->wpdb->delete(
			$this->table_name,
			array(
				'user_id' => (int) $user_id,
				'post_id' => (int) $post_id,
			),
			array( '%d', '%d' )
		);

		return false !== $deleted;
	}

	/**
	 * @param int $user_id
	 * @param int $post_id
	 *
	 * @return bool
	 */
	public function exists( $user_id, $post_id ) {
		$query = $this->wpdb->prepare(
			"SELECT id FROM {$this->table_name} WHERE user_id = %d AND post_id = %d LIMIT 1",
			(int) $user_id,
			(int) $post_id
		);

		$result = $this->wpdb->get_var( $query );

		return ! empty( $result );
	}

	/**
	 * @param int $user_id
	 *
	 * @return int[]
	 */
	public function list_post_ids_by_user( $user_id ) {
		$query = $this->wpdb->prepare(
			"SELECT post_id FROM {$this->table_name} WHERE user_id = %d ORDER BY created_at DESC",
			(int) $user_id
		);

		$results = $this->wpdb->get_col( $query );

		return array_map( 'intval', $results );
	}
}
