<?php
/**
 * DigiConsent Analytics Handler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Manages analytics data collection and reporting for consent tracking.
 */
class DigiConsent_Analytics {
	/**
	 * Singleton instance of the class.
	 *
	 * @var DigiConsent_Analytics|null
	 */
	private static $instance;

	/**
	 * Get singleton instance of the DigiConsent_Analytics class.
	 *
	 * @return DigiConsent_Analytics Singleton instance.
	 */
	public static function get_instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor to initialize analytics AJAX handlers.
	 */
	private function __construct() {
		add_action( 'wp_ajax_digiconsent_get_analytics', array( $this, 'ajax_get_analytics' ) );
		add_action( 'wp_ajax_digiconsent_export_analytics', array( $this, 'ajax_export_analytics' ) );
	}

	/**
	 * Handle AJAX request to get analytics data.
	 */
	public function ajax_get_analytics() {
		check_ajax_referer( 'digiconsent-nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'You are not allowed to do this.', 'digiconsent' ) ), 403 );
		}

		$days = isset( $_POST['days'] ) ? absint( $_POST['days'] ) : 30;
		if ( ! empty( $_POST['start'] ) && ! empty( $_POST['end'] ) ) {
			$days = array(
				'start' => sanitize_text_field( wp_unslash( $_POST['start'] ) ),
				'end'   => sanitize_text_field( wp_unslash( $_POST['end'] ) ),
			);
		}

		$data = $this->get_analytics_data( $days );

		wp_send_json_success( $data );
	}

	/**
	 * Handle AJAX request to export analytics data.
	 */
	public function ajax_export_analytics() {
		check_ajax_referer( 'digiconsent-nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'You are not allowed to do this.', 'digiconsent' ) ), 403 );
		}

		$days = isset( $_POST['days'] ) ? absint( $_POST['days'] ) : 30;
		if ( ! empty( $_POST['start'] ) && ! empty( $_POST['end'] ) ) {
			$days = array(
				'start' => sanitize_text_field( wp_unslash( $_POST['start'] ) ),
				'end'   => sanitize_text_field( wp_unslash( $_POST['end'] ) ),
			);
		}

		$data = $this->get_analytics_data( $days );

		$csv_data = $this->convert_to_csv( $data );

		wp_send_json_success( array( 'csv' => $csv_data ) );
	}

	/**
	 * Get analytics data for specified number of days.
	 *
	 * @param int $days Number of days to retrieve data for.
	 * @return array Formatted analytics data.
	 */
	private function get_analytics_data( $days = 30 ) {
		$raw_data = DigiConsent_Database::get_analytics_data( $days );

		$labels            = array();
		$total_views       = array();
		$total_accepts     = array();
		$total_rejects     = array();
		$category_analytics = array();
		$category_marketing = array();
		$category_functional = array();

		$sum_views   = 0;
		$sum_accepts = 0;
		$sum_rejects = 0;

		foreach ( $raw_data as $row ) {
			$labels[]        = date_i18n( 'j M', strtotime( $row->date ) );
			$total_views[]   = intval( $row->total_views );
			$total_accepts[] = intval( $row->total_accepts );
			$total_rejects[] = intval( $row->total_rejects );

			$analytics_data = json_decode( $row->category_analytics, true );
			$category_analytics[] = isset( $analytics_data['count'] ) ? intval( $analytics_data['count'] ) : 0;

			$marketing_data = json_decode( $row->category_marketing, true );
			$category_marketing[] = isset( $marketing_data['count'] ) ? intval( $marketing_data['count'] ) : 0;

			$functional_data = json_decode( $row->category_functional, true );
			$category_functional[] = isset( $functional_data['count'] ) ? intval( $functional_data['count'] ) : 0;

			$sum_views   += intval( $row->total_views );
			$sum_accepts += intval( $row->total_accepts );
			$sum_rejects += intval( $row->total_rejects );
		}

		// Prevent invalid rates when accepts/rejects exceed views (data inconsistency).
		$acceptance_rate = $sum_views > 0 ? round( ( min( $sum_accepts, $sum_views ) / $sum_views ) * 100, 2 ) : 0;
		$rejection_rate  = $sum_views > 0 ? round( ( min( $sum_rejects, $sum_views ) / $sum_views ) * 100, 2 ) : 0;

		$geo_data    = DigiConsent_Database::get_geo_analytics( $days );
		$device_data = DigiConsent_Database::get_device_analytics( $days );

		return array(
			'labels'              => $labels,
			'datasets'            => array(
				'views'   => $total_views,
				'accepts' => $total_accepts,
				'rejects' => $total_rejects,
			),
			'categories'          => array(
				'analytics'  => $category_analytics,
				'marketing'  => $category_marketing,
				'functional' => $category_functional,
			),
			'summary'             => array(
				'total_views'     => $sum_views,
				'total_accepts'   => $sum_accepts,
				'total_rejects'   => $sum_rejects,
				'acceptance_rate' => $acceptance_rate,
				'rejection_rate'  => $rejection_rate,
			),
			'geo'                 => $geo_data,
			'devices'             => $device_data,
		);
	}

	/**
	 * Convert analytics data to CSV format.
	 *
	 * @param array $data Analytics data to convert.
	 * @return string CSV formatted data.
	 */
	private function convert_to_csv( $data ) {
		$csv = '';

		$csv .= __( 'Summary', 'digiconsent' ) . "\n";
		$csv .= __( 'Total Views', 'digiconsent' ) . ',' . $data['summary']['total_views'] . "\n";
		$csv .= __( 'Total Accepts', 'digiconsent' ) . ',' . $data['summary']['total_accepts'] . "\n";
		$csv .= __( 'Total Rejects', 'digiconsent' ) . ',' . $data['summary']['total_rejects'] . "\n";
		$csv .= __( 'Acceptance Rate', 'digiconsent' ) . ',' . $data['summary']['acceptance_rate'] . "%\n";
		$csv .= __( 'Rejection Rate', 'digiconsent' ) . ',' . $data['summary']['rejection_rate'] . "%\n\n";

		$csv .= __( 'Date', 'digiconsent' ) . ',';
		$csv .= __( 'Views', 'digiconsent' ) . ',';
		$csv .= __( 'Accepts', 'digiconsent' ) . ',';
		$csv .= __( 'Rejects', 'digiconsent' ) . ',';
		$csv .= __( 'Analytics', 'digiconsent' ) . ',';
		$csv .= __( 'Marketing', 'digiconsent' ) . ',';
		$csv .= __( 'Functional', 'digiconsent' ) . "\n";

		foreach ( $data['labels'] as $index => $label ) {
			$csv .= $label . ',';
			$csv .= $data['datasets']['views'][ $index ] . ',';
			$csv .= $data['datasets']['accepts'][ $index ] . ',';
			$csv .= $data['datasets']['rejects'][ $index ] . ',';
			$csv .= $data['categories']['analytics'][ $index ] . ',';
			$csv .= $data['categories']['marketing'][ $index ] . ',';
			$csv .= $data['categories']['functional'][ $index ] . "\n";
		}

		return $csv;
	}

	/**
	 * Get analytics summary for last 30 days.
	 *
	 * @return array Summary analytics data.
	 */
	public static function get_summary() {
		$data = DigiConsent_Database::get_analytics_data( 30 );

		$sum_views   = 0;
		$sum_accepts = 0;
		$sum_rejects = 0;

		foreach ( $data as $row ) {
			$sum_views   += intval( $row->total_views );
			$sum_accepts += intval( $row->total_accepts );
			$sum_rejects += intval( $row->total_rejects );
		}

		$acceptance_rate = $sum_views > 0 ? round( ( min( $sum_accepts, $sum_views ) / $sum_views ) * 100, 2 ) : 0;

		return array(
			'total_views'     => $sum_views,
			'total_accepts'   => $sum_accepts,
			'total_rejects'   => $sum_rejects,
			'acceptance_rate' => $acceptance_rate,
		);
	}
}
