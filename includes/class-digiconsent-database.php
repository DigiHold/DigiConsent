<?php
/**
 * DigiConsent Database Handler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Manages database operations for consent logs and analytics.
 *
 * phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery
 * phpcs:disable WordPress.DB.DirectDatabaseQuery.NoCaching
 * phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared
 * phpcs:disable PluginCheck.Security.DirectDB.UnescapedDBParameter
 *
 * Direct database queries are required for consent logging and analytics.
 * Caching is intentionally not used as consent data must be real-time for legal compliance.
 * Table names use $wpdb->prefix which is safe and cannot be parameterized in MySQL.
 * PluginCheck.Security.DirectDB.UnescapedDBParameter warnings are false positives - all
 * table names are constructed with $wpdb->prefix which is validated by WordPress core.
 */
class DigiConsent_Database {

	/**
	 * Create database tables for consent logging and analytics.
	 */
	public static function create_tables() {
		global $wpdb;

		$charset_collate = $wpdb->get_charset_collate();

		$consent_table_name = $wpdb->prefix . 'digiconsent_consent_log';

		$consent_sql = "CREATE TABLE IF NOT EXISTS $consent_table_name (
			id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			user_id bigint(20) UNSIGNED DEFAULT NULL,
			ip_address varchar(45) NOT NULL,
			user_agent text NOT NULL,
			country varchar(2) DEFAULT NULL,
			device varchar(20) DEFAULT NULL,
			consent_data longtext NOT NULL,
			categories longtext NOT NULL,
			policy_version varchar(20) NOT NULL,
			created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
			updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY  (id),
			KEY user_id (user_id),
			KEY ip_address (ip_address),
			KEY created_at (created_at),
			KEY country (country),
			KEY device (device)
		) $charset_collate;";

		$analytics_table_name = $wpdb->prefix . 'digiconsent_analytics';

		$analytics_sql = "CREATE TABLE IF NOT EXISTS $analytics_table_name (
			id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			date date NOT NULL,
			total_views int(11) NOT NULL DEFAULT 0,
			total_accepts int(11) NOT NULL DEFAULT 0,
			total_rejects int(11) NOT NULL DEFAULT 0,
			category_analytics longtext,
			category_marketing longtext,
			category_functional longtext,
			geo_data longtext,
			device_data longtext,
			created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
			updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY  (id),
			UNIQUE KEY date (date)
		) $charset_collate;";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $consent_sql );
		dbDelta( $analytics_sql );
	}

	/**
	 * Log user consent to database.
	 *
	 * @param array $data Consent data to log.
	 * @return bool True on success, false on failure.
	 */
	public static function log_consent( $data ) {
		global $wpdb;

		$table_name = $wpdb->prefix . 'digiconsent_consent_log';

		$user_id    = is_user_logged_in() ? get_current_user_id() : null;
		$ip_address = self::get_client_ip();
		$user_agent = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
		$country    = self::get_country_from_ip( $ip_address );
		$device     = self::get_device_type( $user_agent );

		$is_update = self::check_existing_consent( $user_id, $ip_address );

		$result = $wpdb->insert(
			$table_name,
			array(
				'user_id'        => $user_id,
				'ip_address'     => $ip_address,
				'user_agent'     => $user_agent,
				'country'        => $country,
				'device'         => $device,
				'consent_data'   => wp_json_encode( $data ),
				'categories'     => wp_json_encode( isset( $data['categories'] ) ? $data['categories'] : array() ),
				'policy_version' => isset( $data['policy_version'] ) ? $data['policy_version'] : '1.0',
				'created_at'     => current_time( 'mysql' ),
			),
			array( '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
		);

		return false !== $result ? $is_update : false;
	}

	/**
	 * Check if user already has a consent record.
	 *
	 * @param int|null $user_id User ID if logged in.
	 * @param string   $ip_address User's IP address.
	 * @return bool True if existing consent found, false otherwise.
	 */
	private static function check_existing_consent( $user_id, $ip_address ) {
		global $wpdb;

		$table_name = $wpdb->prefix . 'digiconsent_consent_log';

		if ( $user_id ) {
			$existing = $wpdb->get_var(
				$wpdb->prepare(
					"SELECT COUNT(*) FROM $table_name WHERE user_id = %d",
					$user_id
				)
			);
		} else {
			$existing = $wpdb->get_var(
				$wpdb->prepare(
					"SELECT COUNT(*) FROM $table_name WHERE ip_address = %s AND user_id IS NULL",
					$ip_address
				)
			);
		}

		return $existing > 0;
	}

	/**
	 * Update analytics data based on consent.
	 *
	 * Tracks unique user consent states and handles state transitions (reject→accept, accept→reject).
	 * Uses transient to store user's previous action to detect state changes.
	 *
	 * @param array $consent_data Consent data to update analytics with.
	 * @param bool  $is_update Whether this is an update to existing consent.
	 */
	public static function update_analytics( $consent_data, $is_update = false ) {
		global $wpdb;

		$table_name = $wpdb->prefix . 'digiconsent_analytics';
		$today      = current_time( 'Y-m-d' );
		$user_id    = isset( $consent_data['user_id'] ) ? $consent_data['user_id'] : '';
		$categories = isset( $consent_data['categories'] ) ? $consent_data['categories'] : array();

		// Determine current action (accept if ANY non-essential category is accepted)
		$has_non_essential = ( isset( $categories['analytics'] ) && $categories['analytics'] ) ||
							( isset( $categories['marketing'] ) && $categories['marketing'] ) ||
							( isset( $categories['functional'] ) && $categories['functional'] );
		$current_action    = $has_non_essential ? 'accept' : 'reject';

		// Get user's previous action from transient (if any)
		$previous_action = null;
		if ( ! empty( $user_id ) ) {
			$transient_key   = 'digiconsent_user_action_' . md5( $user_id );
			$previous_action = get_transient( $transient_key );
		}

		// Get or create today's row
		$row = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT * FROM $table_name WHERE date = %s",
				$today
			)
		);

		if ( ! $row ) {
			// Create new row for today
			$wpdb->insert(
				$table_name,
				array(
					'date'                => $today,
					'total_views'         => 0,
					'total_accepts'       => 0,
					'total_rejects'       => 0,
					'category_analytics'  => wp_json_encode( array( 'count' => 0 ) ),
					'category_marketing'  => wp_json_encode( array( 'count' => 0 ) ),
					'category_functional' => wp_json_encode( array( 'count' => 0 ) ),
					'created_at'          => current_time( 'mysql' ),
				),
				array( '%s', '%d', '%d', '%d', '%s', '%s', '%s', '%s' )
			);
			$row = $wpdb->get_row(
				$wpdb->prepare(
					"SELECT * FROM $table_name WHERE date = %s",
					$today
				)
			);
		}

		$update_data = array();

		// Handle state transitions
		if ( false === $previous_action ) {
			// New user - increment current action
			if ( 'accept' === $current_action ) {
				$update_data['total_accepts'] = intval( $row->total_accepts ) + 1;
			} else {
				$update_data['total_rejects'] = intval( $row->total_rejects ) + 1;
			}
		} elseif ( $previous_action !== $current_action ) {
			// State transition - decrement old, increment new
			if ( 'accept' === $current_action ) {
				// reject → accept
				$update_data['total_rejects'] = max( 0, intval( $row->total_rejects ) - 1 );
				$update_data['total_accepts'] = intval( $row->total_accepts ) + 1;
			} else {
				// accept → reject
				$update_data['total_accepts'] = max( 0, intval( $row->total_accepts ) - 1 );
				$update_data['total_rejects'] = intval( $row->total_rejects ) + 1;
			}
		}
		// If previous_action === current_action, no change needed

		// Track category consents for new users or state transitions
		if ( false === $previous_action || $previous_action !== $current_action ) {
			if ( isset( $categories['analytics'] ) && $categories['analytics'] ) {
				$analytics_count                   = json_decode( $row->category_analytics, true );
				$analytics_count                   = is_array( $analytics_count ) ? $analytics_count : array( 'count' => 0 );
				$analytics_count['count']          = intval( $analytics_count['count'] ) + ( false === $previous_action ? 1 : ( 'reject' === $previous_action ? 1 : 0 ) );
				$update_data['category_analytics'] = wp_json_encode( $analytics_count );
			}

			if ( isset( $categories['marketing'] ) && $categories['marketing'] ) {
				$marketing_count                   = json_decode( $row->category_marketing, true );
				$marketing_count                   = is_array( $marketing_count ) ? $marketing_count : array( 'count' => 0 );
				$marketing_count['count']          = intval( $marketing_count['count'] ) + ( false === $previous_action ? 1 : ( 'reject' === $previous_action ? 1 : 0 ) );
				$update_data['category_marketing'] = wp_json_encode( $marketing_count );
			}

			if ( isset( $categories['functional'] ) && $categories['functional'] ) {
				$functional_count                   = json_decode( $row->category_functional, true );
				$functional_count                   = is_array( $functional_count ) ? $functional_count : array( 'count' => 0 );
				$functional_count['count']          = intval( $functional_count['count'] ) + ( false === $previous_action ? 1 : ( 'reject' === $previous_action ? 1 : 0 ) );
				$update_data['category_functional'] = wp_json_encode( $functional_count );
			}
		}

		// Update analytics if there are changes
		if ( ! empty( $update_data ) ) {
			$format = array();
			foreach ( $update_data as $key => $value ) {
				$format[] = in_array( $key, array( 'total_accepts', 'total_rejects' ), true ) ? '%d' : '%s';
			}

			$wpdb->update(
				$table_name,
				$update_data,
				array( 'date' => $today ),
				$format,
				array( '%s' )
			);
		}

		// Store current action for this user (expires at midnight)
		if ( ! empty( $user_id ) ) {
			$transient_key          = 'digiconsent_user_action_' . md5( $user_id );
			$seconds_until_midnight = strtotime( 'tomorrow' ) - time();
			set_transient( $transient_key, $current_action, $seconds_until_midnight );
		}
	}

	/**
	 * Track banner view in analytics.
	 *
	 * Called once a day per visitor: the banner script keeps the day of the last view in the browser.
	 */
	public static function update_analytics_views() {
		global $wpdb;

		$table_name = $wpdb->prefix . 'digiconsent_analytics';
		$today      = current_time( 'Y-m-d' );

		$row = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT * FROM $table_name WHERE date = %s",
				$today
			)
		);

		if ( $row ) {
			// Update existing row.
			$wpdb->update(
				$table_name,
				array( 'total_views' => intval( $row->total_views ) + 1 ),
				array( 'date' => $today ),
				array( '%d' ),
				array( '%s' )
			);
		} else {
			// Create new row for today.
			$wpdb->insert(
				$table_name,
				array(
					'date'                => $today,
					'total_views'         => 1,
					'total_accepts'       => 0,
					'total_rejects'       => 0,
					'category_analytics'  => wp_json_encode( array( 'count' => 0 ) ),
					'category_marketing'  => wp_json_encode( array( 'count' => 0 ) ),
					'category_functional' => wp_json_encode( array( 'count' => 0 ) ),
					'created_at'          => current_time( 'mysql' ),
				),
				array( '%s', '%d', '%d', '%d', '%s', '%s', '%s', '%s' )
			);
		}
	}

	/**
	 * First and last day of a period, in the site timezone.
	 *
	 * @param int|array $days Number of days up to today, or array( 'start' => Y-m-d, 'end' => Y-m-d ).
	 * @return string[] Start and end dates, Y-m-d.
	 */
	public static function get_range( $days ) {
		$today = current_time( 'Y-m-d' );

		if ( is_array( $days ) && isset( $days['start'], $days['end'] ) ) {
			$start = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $days['start'] ) ? $days['start'] : $today;
			$end   = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $days['end'] ) ? $days['end'] : $today;
			return $start <= $end ? array( $start, $end ) : array( $end, $start );
		}

		$days = max( 1, min( 3650, (int) $days ) );

		return array( gmdate( 'Y-m-d', strtotime( $today . ' -' . ( $days - 1 ) . ' days' ) ), $today );
	}

	/**
	 * Get analytics data for specified number of days.
	 *
	 * @param int $days Number of days to retrieve data for.
	 * @return array Analytics data.
	 */
	public static function get_analytics_data( $days = 30 ) {
		global $wpdb;

		$table_name = $wpdb->prefix . 'digiconsent_analytics';
		$range      = self::get_range( $days );

		$results = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM $table_name WHERE date BETWEEN %s AND %s ORDER BY date ASC",
				$range[0],
				$range[1]
			)
		);

		return $results;
	}

	/**
	 * Get consent logs with pagination.
	 *
	 * @param array $args Query arguments for filtering and pagination.
	 * @return array Consent logs.
	 */
	public static function get_consent_logs( $args = array() ) {
		global $wpdb;

		$table_name = $wpdb->prefix . 'digiconsent_consent_log';

		$defaults = array(
			'limit'   => 50,
			'offset'  => 0,
			'orderby' => 'created_at',
			'order'   => 'DESC',
		);

		$args = wp_parse_args( $args, $defaults );

		// Whitelist orderby values to prevent SQL injection.
		$allowed_orderby = array( 'id', 'created_at', 'updated_at', 'user_id', 'ip_address', 'country', 'device' );
		if ( ! in_array( $args['orderby'], $allowed_orderby, true ) ) {
			$args['orderby'] = 'created_at';
		}

		// Whitelist order values.
		$args['order'] = strtoupper( $args['order'] );
		if ( ! in_array( $args['order'], array( 'ASC', 'DESC' ), true ) ) {
			$args['order'] = 'DESC';
		}

		// Sanitize numeric values.
		$args['limit']  = absint( $args['limit'] );
		$args['offset'] = absint( $args['offset'] );

		// Build query with validated values - safe to use in string interpolation after validation.
		$query = $wpdb->prepare(
			"SELECT * FROM $table_name ORDER BY {$args['orderby']} {$args['order']} LIMIT %d OFFSET %d", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$args['limit'],
			$args['offset']
		);

		return $wpdb->get_results( $query ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	}

	/**
	 * Get total count of consent logs.
	 *
	 * @return int Total number of consent logs.
	 */
	public static function get_total_consent_logs() {
		global $wpdb;

		$table_name = $wpdb->prefix . 'digiconsent_consent_log';

		return $wpdb->get_var( "SELECT COUNT(*) FROM $table_name" );
	}

	/**
	 * Get client IP address.
	 *
	 * @return string Client IP address.
	 */
	private static function get_client_ip() {
		/**
		 * Headers to read the visitor address from, for a site behind a proxy or a CDN (for example
		 * CF-Connecting-IP or X-Forwarded-For). Empty by default: visitors can set these headers themselves.
		 *
		 * @since 1.1.0
		 *
		 * @param string[] $headers Header names.
		 */
		$headers = (array) apply_filters( 'digiconsent_client_ip_headers', array() );
		$ip      = '';

		foreach ( $headers as $header ) {
			$key = 'HTTP_' . strtoupper( str_replace( '-', '_', $header ) );
			if ( ! empty( $_SERVER[ $key ] ) ) {
				$first = trim( explode( ',', sanitize_text_field( wp_unslash( $_SERVER[ $key ] ) ) )[0] );
				if ( filter_var( $first, FILTER_VALIDATE_IP ) ) {
					$ip = $first;
					break;
				}
			}
		}

		if ( '' === $ip && isset( $_SERVER['REMOTE_ADDR'] ) ) {
			$remote = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
			$ip     = filter_var( $remote, FILTER_VALIDATE_IP ) ? $remote : '';
		}

		$settings = digiconsent_get_settings();

		return ( '' !== $ip && ! empty( $settings['anonymize_ip'] ) ) ? wp_privacy_anonymize_ip( $ip ) : $ip;
	}

	/**
	 * Get country code from IP address using WordPress geolocation.
	 *
	 * @param string $ip_address IP address to lookup.
	 * @return string|null Country code (ISO 3166-1 alpha-2) or null if not available.
	 */
	private static function get_country_from_ip( $ip_address ) {
		// Check if Pro version with geolocation is active.
		if ( class_exists( 'DigiConsent_Pro_Geolocation' ) ) {
			$country = DigiConsent_Pro_Geolocation::get_user_country();
			// Pro returns 'UNKNOWN' when it can't determine country, convert to null for consistency.
			return ( 'UNKNOWN' === $country ) ? null : $country;
		}

		// Pro version not available or geolocation disabled - return null.
		// Geographic analytics will not work without Pro geolocation feature.
		return null;
	}

	/**
	 * Detect device type from user agent.
	 *
	 * @param string $user_agent User agent string.
	 * @return string Device type: 'mobile', 'tablet', or 'desktop'.
	 */
	private static function get_device_type( $user_agent ) {
		$user_agent = strtolower( $user_agent );

		if ( preg_match( '/(ipad|tablet|playbook|silk)|(android(?!.*mobile))/i', $user_agent ) ) {
			return 'tablet';
		}

		if ( preg_match( '/(mobile|iphone|ipod|blackberry|android|windows phone)/i', $user_agent ) ) {
			return 'mobile';
		}

		return 'desktop';
	}

	/**
	 * Get geo-location analytics for specified number of days.
	 *
	 * @param int $days Number of days to retrieve data for.
	 * @return array Geo-location analytics data.
	 */
	public static function get_geo_analytics( $days = 30 ) {
		global $wpdb;

		$table_name = $wpdb->prefix . 'digiconsent_consent_log';
		$range      = self::get_range( $days );

		$results = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT
					country,
					COUNT(*) as total_consents,
					SUM(CASE WHEN consent_data LIKE %s THEN 1 ELSE 0 END) as accepts,
					SUM(CASE WHEN consent_data LIKE %s THEN 1 ELSE 0 END) as rejects
				FROM $table_name
				WHERE country IS NOT NULL
					AND created_at >= %s AND created_at < %s
				GROUP BY country
				ORDER BY total_consents DESC
				LIMIT 10",
				'%"action":"accept"%',
				'%"action":"reject"%',
				$range[0] . ' 00:00:00',
				gmdate( 'Y-m-d', strtotime( $range[1] . ' +1 day' ) ) . ' 00:00:00'
			)
		);

		return $results;
	}

	/**
	 * Get device analytics for specified number of days.
	 *
	 * @param int $days Number of days to retrieve data for.
	 * @return array Device analytics data.
	 */
	public static function get_device_analytics( $days = 30 ) {
		global $wpdb;

		$table_name = $wpdb->prefix . 'digiconsent_consent_log';
		$range      = self::get_range( $days );

		$results = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT
					device,
					COUNT(*) as total_consents,
					SUM(CASE WHEN consent_data LIKE %s THEN 1 ELSE 0 END) as accepts,
					SUM(CASE WHEN consent_data LIKE %s THEN 1 ELSE 0 END) as rejects
				FROM $table_name
				WHERE device IS NOT NULL
					AND created_at >= %s AND created_at < %s
				GROUP BY device
				ORDER BY total_consents DESC
				LIMIT 10",
				'%"action":"accept"%',
				'%"action":"reject"%',
				$range[0] . ' 00:00:00',
				gmdate( 'Y-m-d', strtotime( $range[1] . ' +1 day' ) ) . ' 00:00:00'
			)
		);

		return $results;
	}

	/**
	 * Clean up old consent logs based on retention setting.
	 *
	 * Uses batched deletion to prevent performance issues on high-traffic sites.
	 * Deletes in chunks of 1000 rows with delays between batches to avoid
	 * table locks and CPU spikes.
	 *
	 * Called daily via scheduled cron job.
	 *
	 * @return array Array with 'total_deleted' and 'batches_run' keys, or false on error.
	 */
	public static function cleanup_old_logs() {
		global $wpdb;

		$settings       = get_option( 'digiconsent_settings', array() );
		$retention_days = isset( $settings['log_retention_days'] ) ? absint( $settings['log_retention_days'] ) : 730;

		// Minimum 30 days retention for compliance
		$retention_days = max( 30, $retention_days );

		$table_name = $wpdb->prefix . 'digiconsent_consent_log';

		// Batching configuration for high-traffic sites
		$batch_size  = 1000; // Delete 1000 rows at a time
		$max_batches = 100;  // Safety limit: max 100,000 rows per run
		$batch_delay = 50000; // 50ms delay between batches (in microseconds)

		$total_deleted = 0;
		$batches_run   = 0;

		// Delete in batches to prevent table locks and performance issues
		for ( $i = 0; $i < $max_batches; $i++ ) {
			// Use ORDER BY id and LIMIT for efficient batch deletion
			// This leverages the PRIMARY KEY index for fast lookups
			$deleted = $wpdb->query(
				$wpdb->prepare(
					"DELETE FROM $table_name
					WHERE created_at < DATE_SUB(NOW(), INTERVAL %d DAY)
					ORDER BY id
					LIMIT %d",
					$retention_days,
					$batch_size
				)
			);

			// Check for errors
			if ( false === $deleted ) {
				break;
			}

			$total_deleted += $deleted;
			++$batches_run;

			// If we deleted fewer rows than batch_size, we're done
			if ( $deleted < $batch_size ) {
				break;
			}

			// Add small delay between batches to reduce load
			usleep( $batch_delay );
		}

		// Return detailed results
		return array(
			'total_deleted' => $total_deleted,
			'batches_run'   => $batches_run,
		);
	}
}
