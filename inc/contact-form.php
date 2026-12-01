<?php
/**
 * Lead form handling for the Contact (Start a project) and Get a demo forms.
 *
 * Both forms post to admin-post.php. The handler runs the bot checks from
 * inc/lead-forms.php, validates the fields, sends the lead to HubSpot,
 * emails a copy (with any attachments) and redirects back with a status.
 *
 * @package iweb
 * @since 1.10.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Email address that receives enquiries and is shown on the page.
 *
 * @since 1.10.0
 *
 * @return string
 */
function iweb_contact_email() {
	return sanitize_email( apply_filters( 'iweb_contact_email', 'hello@imraan.in' ) );
}

/**
 * Read a posted text field.
 *
 * @param string $key Field name.
 * @return string
 */
function iweb_lead_post( $key ) {
	return isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
}

/**
 * Handle a lead form submission (Contact or Get a demo).
 *
 * Bot checks live in inc/lead-forms.php. A lead counts as received when
 * HubSpot accepts it or the notification email goes out, so a HubSpot
 * outage never loses a lead.
 *
 * @since 1.10.0
 *
 * @return void
 */
function iweb_handle_contact_form() {
	$form  = 'iweb_demo' === iweb_lead_post( 'action' ) ? 'demo' : 'contact';
	$forms = iweb_lead_forms();

	iweb_lead_check_human( $form );

	$name     = iweb_lead_post( 'name' );
	$email    = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$company  = iweb_lead_post( 'company' );
	$website  = isset( $_POST['website'] ) ? esc_url_raw( wp_unslash( $_POST['website'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$service  = iweb_lead_post( 'project_type' );
	$budget   = iweb_lead_post( 'budget' );
	$timeline = iweb_lead_post( 'timeline' );
	$details  = isset( $_POST['details'] ) ? sanitize_textarea_field( wp_unslash( $_POST['details'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing

	$services  = iweb_lead_services();
	$budgets   = iweb_lead_budgets();
	$timelines = iweb_lead_timelines();

	if ( '' === $name || ! is_email( $email ) || ! isset( $services[ $service ] ) || '' === $details ) {
		iweb_lead_redirect( 'invalid' );
	}

	if ( 'demo' === $form && '' === $company ) {
		iweb_lead_redirect( 'invalid' );
	}

	$budget   = isset( $budgets[ $budget ] ) ? $budget : '';
	$timeline = isset( $timelines[ $timeline ] ) ? $timeline : '';

	// Attachments (Contact form only): up to 3 files, 10MB each, allowed types only.
	$attachments = array();

	if ( 'contact' === $form && ! empty( $_FILES['attachments']['name'][0] ) ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';

		$count = min( 3, count( $_FILES['attachments']['name'] ) );

		for ( $i = 0; $i < $count; $i++ ) {
			if ( UPLOAD_ERR_NO_FILE === $_FILES['attachments']['error'][ $i ] ) {
				continue;
			}

			$file = array(
				'name'     => $_FILES['attachments']['name'][ $i ],
				'type'     => $_FILES['attachments']['type'][ $i ],
				'tmp_name' => $_FILES['attachments']['tmp_name'][ $i ],
				'error'    => $_FILES['attachments']['error'][ $i ],
				'size'     => $_FILES['attachments']['size'][ $i ],
			);

			if ( UPLOAD_ERR_OK !== $file['error'] || $file['size'] > 10 * MB_IN_BYTES ) {
				iweb_lead_delete_files( $attachments );
				iweb_lead_redirect( 'upload' );
			}

			$result = wp_handle_upload( $file, array( 'test_form' => false ) );

			if ( ! empty( $result['error'] ) ) {
				iweb_lead_delete_files( $attachments );
				iweb_lead_redirect( 'upload' );
			}

			$attachments[] = $result['file'];
		}
	}

	list( $first, $last ) = iweb_lead_split_name( $name );

	$hubspot = iweb_lead_send_to_hubspot(
		$form,
		array(
			'firstname'            => $first,
			'lastname'             => $last,
			'email'                => $email,
			'company'              => $company,
			'website'              => $website,
			'iws_service_interest' => $service,
			'iws_budget'           => $budget,
			'iws_timeline'         => $timeline,
			'message'              => $details,
			'iws_lead_source'      => $forms[ $form ]['source'],
		)
	);

	if ( null === $hubspot ) {
		error_log( 'iweb lead form: HubSpot is not configured, lead sent by email only.' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
	}

	$lines = array(
		'Form: ' . $forms[ $form ]['label'],
		'HubSpot: ' . ( true === $hubspot ? 'saved' : ( false === $hubspot ? 'FAILED, add this lead by hand' : 'not configured' ) ),
		'',
		'Name: ' . $name,
		'Email: ' . $email,
		'Company: ' . $company,
		'Website: ' . $website,
		'Service: ' . $services[ $service ],
		'Budget: ' . ( $budget ? $budgets[ $budget ] : '' ),
		'Timeline: ' . ( $timeline ? $timelines[ $timeline ] : '' ),
		'',
		$details,
	);

	$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );
	$subject = sprintf( '[%s] %s from %s', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $forms[ $form ]['label'], $name );
	$sent    = wp_mail( iweb_contact_email(), $subject, implode( "\n", $lines ), $headers, $attachments );

	// Files only exist to be attached; do not keep them on the server.
	iweb_lead_delete_files( $attachments );

	if ( true !== $hubspot && ! $sent ) {
		iweb_lead_redirect( 'failed' );
	}

	iweb_lead_redirect( 'sent' );
}
add_action( 'admin_post_nopriv_iweb_contact', 'iweb_handle_contact_form' );
add_action( 'admin_post_iweb_contact', 'iweb_handle_contact_form' );
add_action( 'admin_post_nopriv_iweb_demo', 'iweb_handle_contact_form' );
add_action( 'admin_post_iweb_demo', 'iweb_handle_contact_form' );

/**
 * Delete uploaded attachment files.
 *
 * @param string[] $paths File paths.
 * @return void
 */
function iweb_lead_delete_files( $paths ) {
	foreach ( $paths as $path ) {
		wp_delete_file( $path );
	}
}

/**
 * Link used by every "Book a free audit call" button (the booking page).
 *
 * @return string
 */
function iweb_audit_url() {
	return home_url( '/book-a-call' );
}
