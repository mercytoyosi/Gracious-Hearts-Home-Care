<?php

namespace WPFormsCalculations\AI\Admin\Ajax;

use WPFormsCalculations\AI\API\Formula;
use WPForms\Integrations\AI\Admin\Ajax\Base;

/**
 * AI Admin Ajax Calculations class.
 *
 * @since 1.6.0
 */
class Calculations extends Base {

	/**
	 * API instance.
	 *
	 * @since 1.6.0
	 *
	 * @var Formula
	 */
	protected $api;

	/**
	 * Initialize class.
	 *
	 * @since 1.6.0
	 */
	public function init() {

		$this->api = new Formula();

		$this->api->init();
		$this->hooks();
	}

	/**
	 * Register hooks.
	 *
	 * @since 1.6.0
	 */
	public function hooks() {

		add_action( 'wp_ajax_wpforms_get_ai_calculations', [ $this, 'get_ai_calculations' ] );
	}

	/**
	 * Get AI calculations.
	 *
	 * @since 1.6.0
	 */
	public function get_ai_calculations(): void {

		if ( ! $this->validate_nonce() ) {
			wp_send_json_error(
				[ 'error' => esc_html__( 'Your session expired. Please reload the builder.', 'wpforms-calculations' ) ]
			);
		}

		$prompt = $this->get_post_data( 'prompt', 'json' );

		if ( ! isset( $prompt['promptText'] ) || $this->is_empty_prompt( $prompt['promptText'] ) ) {
			wp_send_json_error(
				[ 'error' => esc_html__( 'Please provide a prompt.', 'wpforms-calculations' ) ]
			);
		}

		$prompt['promptText'] = wp_strip_all_tags( $prompt['promptText'] );

		$session_id = $this->get_post_data( 'session_id' );

		$response = $this->api->get_calculations( $prompt, $session_id );

		wp_send_json_success( $response );
	}
}
