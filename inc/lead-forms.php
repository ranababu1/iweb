<?php
/**
 * Lead forms: bot checks and HubSpot delivery.
 *
 * Shared by the Contact (Start a project) form and the Get a demo form.
 * Every submission goes through admin-post.php and must pass:
 *
 * 1. A honeypot field that people never see.
 * 2. A signed form token, fetched fresh from the REST API on page load so
 *    cached pages still work, that sets a minimum and maximum time to submit.
 * 3. A per-IP rate limit.
 * 4. Cloudflare Turnstile, verified on the server.
 *
 * Leads are then sent to HubSpot from the server, so no HubSpot key ever
 * reaches the browser. Settings come from wp-config.php constants, with
 * options as a fallback:
 *
 *   IWEB_TURNSTILE_SITE_KEY          Turnstile site key (public).
 *   IWEB_TURNSTILE_SECRET_KEY        Turnstile secret key.
 *   IWEB_HUBSPOT_PORTAL_ID           HubSpot account (portal) ID.
 *   IWEB_HUBSPOT_DEMO_FORM_GUID      HubSpot form ID for Get a demo.
 *   IWEB_HUBSPOT_CONTACT_FORM_GUID   HubSpot form ID for Contact.
 *   IWEB_HUBSPOT_PRIVATE_APP_TOKEN   Optional. Used to write contacts
 *                                    through the CRM API when no form ID
 *                                    is set for that form.
 *   IWEB_HUBSPOT_FORMS_HOST          Optional. Defaults to api.hsforms.com.
 *
 * @package iweb
 * @since 1.13.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Read a lead form setting from a constant, then an option.
 *
 * @param string $key Setting name without the IWEB_ prefix, e.g. HUBSPOT_PORTAL_ID.
 * @return string
 */
function iweb_lead_setting( $key ) {
	$constant = 'IWEB_' . strtoupper( $key );

	if ( defined( $constant ) ) {
		$value = constant( $constant );
	} else {
		$value = get_option( strtolower( $constant ), '' );
	}

	return trim( (string) apply_filters( 'iweb_lead_setting', $value, $key ) );
}

/**
 * Whether Turnstile is configured.
 *
 * @return bool
 */
function iweb_turnstile_ready() {
	return '' !== iweb_lead_setting( 'TURNSTILE_SITE_KEY' ) && '' !== iweb_lead_setting( 'TURNSTILE_SECRET_KEY' );
}

/**
 * Form definitions: HubSpot source value, form ID setting and email label.
 *
 * @return array<string, array{source: string, guid_key: string, label: string}>
 */
function iweb_lead_forms() {
	return array(
		'demo'    => array(
			'source'   => 'get_a_demo',
			'guid_key' => 'HUBSPOT_DEMO_FORM_GUID',
			'label'    => 'Demo request',
		),
		'contact' => array(
			'source'   => 'contact_us',
			'guid_key' => 'HUBSPOT_CONTACT_FORM_GUID',
			'label'    => 'Project enquiry',
		),
	);
}

/**
 * Service choices. Keys match the iws_service_interest options in HubSpot.
 *
 * @return array<string, string>
 */
function iweb_lead_services() {
	return apply_filters(
		'iweb_lead_services',
		array(
			'get_found'          => __( 'Get found (SEO, AEO, GEO)', 'iweb' ),
			'convert'            => __( 'Turn visitors into customers', 'iweb' ),
			'automate'           => __( 'Automate the busywork', 'iweb' ),
			'analytics'          => __( 'Know what\'s working', 'iweb' ),
			'custom_development' => __( 'Custom development', 'iweb' ),
			'not_sure'           => __( 'Not sure yet', 'iweb' ),
		)
	);
}

/**
 * Budget choices. Keys match the iws_budget options in HubSpot.
 *
 * @return array<string, string>
 */
function iweb_lead_budgets() {
	return apply_filters(
		'iweb_lead_budgets',
		array(
			'under_2k' => __( 'Under $2,000', 'iweb' ),
			'2k_5k'    => __( '$2,000 to $5,000', 'iweb' ),
			'5k_10k'   => __( '$5,000 to $10,000', 'iweb' ),
			'10k_plus' => __( '$10,000+', 'iweb' ),
			'not_sure' => __( 'Not sure yet', 'iweb' ),
		)
	);
}

/**
 * Timeline choices. Keys match the iws_timeline options in HubSpot.
 *
 * @return array<string, string>
 */
function iweb_lead_timelines() {
	return apply_filters(
		'iweb_lead_timelines',
		array(
			'asap'           => __( 'As soon as possible', 'iweb' ),
			'within_1_month' => __( 'Within a month', 'iweb' ),
			'1_3_months'     => __( '1 to 3 months', 'iweb' ),
			'3_plus_months'  => __( 'More than 3 months', 'iweb' ),
			'exploring'      => __( 'Just exploring', 'iweb' ),
		)
	);
}

/**
 * Friendly status messages shown above a lead form.
 *
 * @return array<string, array{0: string, 1: string}>
 */
function iweb_lead_notices() {
	$email = iweb_contact_email();

	return array(
		'sent'    => array( 'success', __( 'Thanks, we have your details. We\'ll get back to you within 1 business day.', 'iweb' ) ),
		'invalid' => array( 'error', __( 'Please check the required fields and try again.', 'iweb' ) ),
		'human'   => array( 'error', __( 'We couldn\'t confirm you\'re a person. Please complete the check and send the form again.', 'iweb' ) ),
		'slow'    => array( 'error', __( 'This form was open for a long time. Please reload the page and send it again.', 'iweb' ) ),
		'spam'    => array( 'error', __( 'You\'ve sent a few forms in a short time. Please wait a few minutes and try again.', 'iweb' ) ),
		'upload'  => array( 'error', __( 'We couldn\'t accept an attachment. Files must be under 10MB and a common document or image type.', 'iweb' ) ),
		/* translators: %s: contact email address. */
		'config'  => array( 'error', sprintf( __( 'This form isn\'t available right now. Please email us at %s and we\'ll reply within 1 business day.', 'iweb' ), $email ) ),
		/* translators: %s: contact email address. */
		'failed'  => array( 'error', sprintf( __( 'Sorry, we couldn\'t send your details. Please email us at %s instead.', 'iweb' ), $email ) ),
	);
}

/**
 * Print the notice for the current ?iweb_contact= status, if any.
 *
 * @return void
 */
function iweb_lead_notice() {
	$status  = isset( $_GET['iweb_contact'] ) ? sanitize_key( wp_unslash( $_GET['iweb_contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$notices = iweb_lead_notices();

	if ( ! isset( $notices[ $status ] ) ) {
		return;
	}

	printf(
		'<div class="notice notice--%1$s" role="%2$s">%3$s</div>',
		esc_attr( $notices[ $status ][0] ),
		'success' === $notices[ $status ][0] ? 'status' : 'alert',
		esc_html( $notices[ $status ][1] )
	);
}

/**
 * Print the hidden fields and the Turnstile widget every lead form needs.
 *
 * @param string $form Form key: demo or contact.
 * @return void
 */
function iweb_lead_form_guard( $form ) {
	?>
	<input type="hidden" name="iweb_form" value="<?php echo esc_attr( $form ); ?>">
	<input type="hidden" name="iweb_ts" value="" data-iweb-ts>
	<input type="hidden" name="iweb_sig" value="" data-iweb-sig>
	<div class="field-hp" aria-hidden="true">
		<label for="iweb_hp_<?php echo esc_attr( $form ); ?>"><?php esc_html_e( 'Leave this field empty', 'iweb' ); ?></label>
		<input type="text" id="iweb_hp_<?php echo esc_attr( $form ); ?>" name="iweb_hp" tabindex="-1" autocomplete="off">
	</div>
	<?php if ( iweb_turnstile_ready() ) : ?>
		<div class="field field--full">
			<div class="cf-turnstile" data-sitekey="<?php echo esc_attr( iweb_lead_setting( 'TURNSTILE_SITE_KEY' ) ); ?>" data-action="<?php echo esc_attr( 'iweb_' . $form ); ?>" data-size="flexible"></div>
		</div>
	<?php else : ?>
		<div class="field field--full">
			<?php
			$iweb_notices = iweb_lead_notices();
			printf( '<div class="notice notice--error" role="status">%s</div>', esc_html( $iweb_notices['config'][1] ) );
			?>
		</div>
	<?php endif; ?>
	<?php
}

/**
 * Sign a form timestamp.
 *
 * @param int $ts Unix timestamp.
 * @return string
 */
function iweb_lead_sign( $ts ) {
	return hash_hmac( 'sha256', 'iweb_lead|' . (int) $ts, wp_salt( 'nonce' ) );
}

/**
 * REST route that hands out a fresh signed timestamp. Never cached.
 *
 * @return void
 */
function iweb_lead_register_routes() {
	register_rest_route(
		'iweb/v1',
		'/form-token',
		array(
			'methods'             => 'GET',
			'permission_callback' => '__return_true',
			'callback'            => function () {
				do_action( 'litespeed_control_set_nocache', 'iweb form token' );
				$ts       = time();
				$response = new WP_REST_Response(
					array(
						'ts'  => $ts,
						'sig' => iweb_lead_sign( $ts ),
					)
				);
				$response->header( 'Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0' );
				$response->header( 'X-LiteSpeed-Cache-Control', 'no-cache' );
				return $response;
			},
		)
	);
}
add_action( 'rest_api_init', 'iweb_lead_register_routes' );

/**
 * Visitor IP used for rate limiting and Turnstile.
 *
 * Uses REMOTE_ADDR only, because forwarded headers can be faked. Filter
 * iweb_lead_client_ip when the site sits behind a trusted proxy.
 *
 * @return string
 */
function iweb_lead_client_ip() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$ip = (string) apply_filters( 'iweb_lead_client_ip', $ip );

	return filter_var( $ip, FILTER_VALIDATE_IP ) ? $ip : '';
}

/**
 * Redirect back to the form with a status flag.
 *
 * @param string $status Status key from iweb_lead_notices().
 * @return void
 */
function iweb_lead_redirect( $status ) {
	$back = wp_get_referer();
	$back = $back ? $back : home_url( '/contact' );
	$back = remove_query_arg( 'iweb_contact', strtok( $back, '#' ) );

	wp_safe_redirect( add_query_arg( 'iweb_contact', $status, $back ) . '#enquiry' );
	exit;
}

/**
 * Run the bot checks. Redirects with an error status when one fails.
 *
 * @param string $form Form key.
 * @return void
 */
function iweb_lead_check_human( $form ) {
	// Honeypot: pretend it worked so bots learn nothing.
	if ( ! empty( $_POST['iweb_hp'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		iweb_lead_redirect( 'sent' );
	}

	if ( ! iweb_turnstile_ready() ) {
		iweb_lead_redirect( 'config' );
	}

	// Time to submit: signed by the server, at least a few seconds, at most a day.
	$ts  = isset( $_POST['iweb_ts'] ) ? absint( $_POST['iweb_ts'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$sig = isset( $_POST['iweb_sig'] ) ? sanitize_text_field( wp_unslash( $_POST['iweb_sig'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$age = time() - $ts;

	if ( ! $ts || ! hash_equals( iweb_lead_sign( $ts ), $sig ) ) {
		iweb_lead_redirect( 'human' );
	}

	if ( $age < (int) apply_filters( 'iweb_lead_min_seconds', 4 ) ) {
		iweb_lead_redirect( 'human' );
	}

	if ( $age > DAY_IN_SECONDS ) {
		iweb_lead_redirect( 'slow' );
	}

	// Rate limit: a few submissions per IP in a rolling window.
	$ip    = iweb_lead_client_ip();
	$key   = 'iweb_lead_rl_' . md5( $ip );
	$count = (int) get_transient( $key );

	if ( $count >= (int) apply_filters( 'iweb_lead_rate_limit', 3 ) ) {
		iweb_lead_redirect( 'spam' );
	}

	set_transient( $key, $count + 1, 15 * MINUTE_IN_SECONDS );

	// Turnstile, verified with Cloudflare.
	$token = isset( $_POST['cf-turnstile-response'] ) ? sanitize_text_field( wp_unslash( $_POST['cf-turnstile-response'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing

	if ( '' === $token ) {
		iweb_lead_redirect( 'human' );
	}

	$body = array(
		'secret'   => iweb_lead_setting( 'TURNSTILE_SECRET_KEY' ),
		'response' => $token,
	);

	if ( $ip ) {
		$body['remoteip'] = $ip;
	}

	$result = wp_remote_post(
		'https://challenges.cloudflare.com/turnstile/v0/siteverify',
		array(
			'timeout' => 10,
			'body'    => $body,
		)
	);

	if ( is_wp_error( $result ) ) {
		error_log( 'iweb lead form: Turnstile request failed: ' . $result->get_error_message() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		iweb_lead_redirect( 'failed' );
	}

	$data = json_decode( wp_remote_retrieve_body( $result ), true );

	if ( empty( $data['success'] ) || ( isset( $data['action'] ) && 'iweb_' . $form !== $data['action'] ) ) {
		iweb_lead_redirect( 'human' );
	}
}

/**
 * Split a full name into first and last name.
 *
 * @param string $name Full name.
 * @return array{0: string, 1: string}
 */
function iweb_lead_split_name( $name ) {
	$parts = preg_split( '/\s+/', trim( $name ), 2 );

	return array( $parts[0], isset( $parts[1] ) ? $parts[1] : '' );
}

/**
 * Send a lead to HubSpot.
 *
 * Uses the Forms Submission API when the form has a form ID, so the lead
 * shows up as a form submission tied to the visitor's tracking cookie.
 * Falls back to the CRM contacts API when only a private app token is set.
 *
 * @param string               $form   Form key.
 * @param array<string,string> $fields HubSpot contact property values.
 * @return bool|null True on success, false on failure, null when HubSpot is not configured.
 */
function iweb_lead_send_to_hubspot( $form, $fields ) {
	$forms  = iweb_lead_forms();
	$portal = iweb_lead_setting( 'HUBSPOT_PORTAL_ID' );
	$guid   = iweb_lead_setting( $forms[ $form ]['guid_key'] );
	$token  = iweb_lead_setting( 'HUBSPOT_PRIVATE_APP_TOKEN' );
	$fields = array_filter( $fields, 'strlen' );

	if ( $portal && $guid ) {
		$host    = iweb_lead_setting( 'HUBSPOT_FORMS_HOST' );
		$host    = $host ? $host : 'api.hsforms.com';
		$payload = array(
			'fields'  => array(),
			'context' => array(
				'pageUri'  => esc_url_raw( wp_get_referer() ? wp_get_referer() : home_url( '/' ) ),
				'pageName' => 'demo' === $form ? 'Get a demo' : 'Contact',
			),
		);

		foreach ( $fields as $name => $value ) {
			$payload['fields'][] = array(
				'objectTypeId' => '0-1',
				'name'         => $name,
				'value'        => $value,
			);
		}

		if ( ! empty( $_COOKIE['hubspotutk'] ) ) {
			$payload['context']['hutk'] = sanitize_text_field( wp_unslash( $_COOKIE['hubspotutk'] ) );
		}

		if ( iweb_lead_client_ip() ) {
			$payload['context']['ipAddress'] = iweb_lead_client_ip();
		}

		$url = sprintf( 'https://%s/submissions/v3/integration/submit/%s/%s', $host, rawurlencode( $portal ), rawurlencode( $guid ) );

		$result = wp_remote_post(
			$url,
			array(
				'timeout' => 10,
				'headers' => array( 'Content-Type' => 'application/json' ),
				'body'    => wp_json_encode( $payload ),
			)
		);

		return iweb_lead_hubspot_ok( $result, 'forms' );
	}

	if ( $token ) {
		$args = array(
			'timeout' => 10,
			'headers' => array(
				'Authorization' => 'Bearer ' . $token,
				'Content-Type'  => 'application/json',
			),
			'body'    => wp_json_encode( array( 'properties' => $fields ) ),
		);

		$result = wp_remote_post( 'https://api.hubapi.com/crm/v3/objects/contacts', $args );

		// Contact already exists: update it by email instead.
		if ( ! is_wp_error( $result ) && 409 === wp_remote_retrieve_response_code( $result ) ) {
			$args['method'] = 'PATCH';
			$result         = wp_remote_request( 'https://api.hubapi.com/crm/v3/objects/contacts/' . rawurlencode( $fields['email'] ) . '?idProperty=email', $args );
		}

		return iweb_lead_hubspot_ok( $result, 'crm' );
	}

	return null;
}

/**
 * Check a HubSpot response and log failures without personal data.
 *
 * @param array|WP_Error $result Response.
 * @param string         $api    Which API was called.
 * @return bool
 */
function iweb_lead_hubspot_ok( $result, $api ) {
	if ( is_wp_error( $result ) ) {
		error_log( 'iweb lead form: HubSpot ' . $api . ' request failed: ' . $result->get_error_message() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		return false;
	}

	$code = (int) wp_remote_retrieve_response_code( $result );

	if ( $code < 200 || $code >= 300 ) {
		$data   = json_decode( wp_remote_retrieve_body( $result ), true );
		$detail = '';

		if ( is_array( $data ) ) {
			$detail = isset( $data['errors'] ) ? wp_json_encode( wp_list_pluck( $data['errors'], 'errorType' ) ) : ( isset( $data['category'] ) ? $data['category'] : '' );
		}

		error_log( 'iweb lead form: HubSpot ' . $api . ' returned ' . $code . ' ' . $detail ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		return false;
	}

	return true;
}

/**
 * Whether the current view has a lead form.
 *
 * @return bool
 */
function iweb_is_lead_form_view() {
	return is_page_template( 'page-templates/start-project.php' ) || is_page_template( 'page-templates/get-a-demo.php' );
}

/**
 * Load the form token script and Turnstile on lead form pages.
 *
 * @return void
 */
function iweb_lead_scripts() {
	if ( ! iweb_is_lead_form_view() ) {
		return;
	}

	wp_enqueue_script(
		'iweb-lead-form',
		get_template_directory_uri() . '/assets/js/lead-form.js',
		array(),
		iweb_asset_version( 'assets/js/lead-form.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	wp_localize_script(
		'iweb-lead-form',
		'iwebLeadForm',
		array(
			'tokenUrl' => esc_url_raw( rest_url( 'iweb/v1/form-token' ) ),
		)
	);

	if ( iweb_turnstile_ready() ) {
		// phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		wp_enqueue_script( 'cf-turnstile', 'https://challenges.cloudflare.com/turnstile/v0/api.js', array(), null, array( 'strategy' => 'defer' ) );
	}
}
add_action( 'wp_enqueue_scripts', 'iweb_lead_scripts' );
