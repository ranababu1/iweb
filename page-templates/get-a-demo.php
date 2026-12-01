<?php
/**
 * Template Name: Get a Demo
 * Template Post Type: page
 *
 * All copy for the Get a demo page lives in this file. The form is handled
 * by inc/contact-form.php, with bot checks and HubSpot delivery in
 * inc/lead-forms.php. It shares assets/css/contact.css with the Start a
 * project page.
 *
 * @package iweb
 * @since 1.13.0
 */

$iweb_steps = array(
	array( __( 'Send the form', 'iweb' ), __( 'Tell us what the problem is. It takes about a minute.', 'iweb' ) ),
	array( __( 'We look at your setup', 'iweb' ), __( 'We review your site and tools before we talk, so the call is about your business.', 'iweb' ) ),
	array( __( 'The demo call', 'iweb' ), __( 'We show how we would fix the problem and answer your questions.', 'iweb' ) ),
	array( __( 'A clear plan', 'iweb' ), __( 'You leave with next steps, a rough timeline and cost, even if you don\'t hire us.', 'iweb' ) ),
);

$iweb_promises = array(
	array( 'calendar', __( 'Reply within 1 business day', 'iweb' ) ),
	array( 'shield', __( 'Free, no obligation', 'iweb' ) ),
);

$iweb_covers = array(
	__( 'Where your site loses visitors and leads', 'iweb' ),
	__( 'Tasks in your business we could hand to AI', 'iweb' ),
	__( 'How it would connect to your CMS, CRM and other tools', 'iweb' ),
	__( 'What to measure so you know it\'s working', 'iweb' ),
);

$iweb_email = iweb_contact_email();

get_header();
?>

<main id="primary" class="site-main contact demo" tabindex="-1">

	<!-- Pitch and form -->
	<section id="enquiry" class="demo-hero">
		<div class="container demo-hero__inner">
			<div class="demo-pitch">
				<nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'iweb' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'iweb' ); ?></a> ›
					<span aria-current="page"><?php esc_html_e( 'Get a demo', 'iweb' ); ?></span>
				</nav>
				<p class="eyebrow"><?php esc_html_e( 'Get a demo', 'iweb' ); ?></p>
				<h1 class="demo-hero__title"><?php esc_html_e( 'See how we\'d solve', 'iweb' ); ?> <span class="accent"><?php esc_html_e( 'your problem.', 'iweb' ); ?></span></h1>
				<p class="demo-hero__lead"><?php esc_html_e( 'Tell us what is slowing your business down. We\'ll walk you through how we would fix it, using your own site, CMS and tools as the example.', 'iweb' ); ?></p>

				<ul class="demo-promises">
					<?php foreach ( $iweb_promises as $iweb_p ) : ?>
						<li><?php echo iweb_icon( $iweb_p[0] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html( $iweb_p[1] ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="contact-form-card demo-form-card">
				<h2><?php esc_html_e( 'Book your demo', 'iweb' ); ?></h2>
				<p class="contact-form-card__sub"><?php esc_html_e( 'A few details help us prepare for the call.', 'iweb' ); ?></p>

				<?php iweb_lead_notice(); ?>

				<form class="contact-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
					<input type="hidden" name="action" value="iweb_demo">

					<div class="field">
						<label for="cd-name"><?php esc_html_e( 'Your name', 'iweb' ); ?> <span aria-hidden="true">*</span></label>
						<input type="text" id="cd-name" name="name" placeholder="<?php esc_attr_e( 'Full name', 'iweb' ); ?>" autocomplete="name" required>
					</div>
					<div class="field">
						<label for="cd-email"><?php esc_html_e( 'Work email', 'iweb' ); ?> <span aria-hidden="true">*</span></label>
						<input type="email" id="cd-email" name="email" placeholder="you@company.com" autocomplete="email" required>
					</div>
					<div class="field">
						<label for="cd-company"><?php esc_html_e( 'Company', 'iweb' ); ?> <span aria-hidden="true">*</span></label>
						<input type="text" id="cd-company" name="company" placeholder="<?php esc_attr_e( 'Company name', 'iweb' ); ?>" autocomplete="organization" required>
					</div>
					<div class="field">
						<label for="cd-website"><?php esc_html_e( 'Website', 'iweb' ); ?></label>
						<input type="url" id="cd-website" name="website" placeholder="https://" autocomplete="url">
					</div>
					<div class="field field--full">
						<label for="cd-type"><?php esc_html_e( 'What do you need help with?', 'iweb' ); ?> <span aria-hidden="true">*</span></label>
						<select id="cd-type" name="project_type" required>
							<option value=""><?php esc_html_e( 'Select an area', 'iweb' ); ?></option>
							<?php foreach ( iweb_lead_services() as $iweb_key => $iweb_opt ) : ?>
								<option value="<?php echo esc_attr( $iweb_key ); ?>"><?php echo esc_html( $iweb_opt ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="field field--full">
						<label for="cd-details"><?php esc_html_e( 'Tell us a bit more', 'iweb' ); ?> <span aria-hidden="true">*</span></label>
						<textarea id="cd-details" name="details" rows="4" placeholder="<?php esc_attr_e( 'What is the problem, and what would a good result look like?', 'iweb' ); ?>" required></textarea>
					</div>
					<div class="field">
						<label for="cd-budget"><?php esc_html_e( 'Budget (optional)', 'iweb' ); ?></label>
						<select id="cd-budget" name="budget">
							<option value=""><?php esc_html_e( 'Select a range', 'iweb' ); ?></option>
							<?php foreach ( iweb_lead_budgets() as $iweb_key => $iweb_opt ) : ?>
								<option value="<?php echo esc_attr( $iweb_key ); ?>"><?php echo esc_html( $iweb_opt ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="field">
						<label for="cd-timeline"><?php esc_html_e( 'Timeline (optional)', 'iweb' ); ?></label>
						<select id="cd-timeline" name="timeline">
							<option value=""><?php esc_html_e( 'When to start', 'iweb' ); ?></option>
							<?php foreach ( iweb_lead_timelines() as $iweb_key => $iweb_opt ) : ?>
								<option value="<?php echo esc_attr( $iweb_key ); ?>"><?php echo esc_html( $iweb_opt ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<?php iweb_lead_form_guard( 'demo' ); ?>
					<div class="field field--full">
						<button type="submit" class="btn btn--primary"><?php esc_html_e( 'Request my demo', 'iweb' ); ?> <?php echo iweb_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
					</div>
				</form>
			</div>

			<div class="demo-steps">
				<h2><?php esc_html_e( 'What happens next', 'iweb' ); ?></h2>
				<ol class="next-steps">
					<?php foreach ( $iweb_steps as $iweb_n ) : ?>
						<li>
							<h3><?php echo esc_html( $iweb_n[0] ); ?></h3>
							<p><?php echo esc_html( $iweb_n[1] ); ?></p>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
		</div>
	</section>

	<!-- What the demo covers -->
	<section class="section demo-covers-section">
		<div class="container">
			<h2 class="section-title"><?php esc_html_e( 'What we cover in the demo', 'iweb' ); ?></h2>
			<ul class="demo-covers">
				<?php foreach ( $iweb_covers as $iweb_c ) : ?>
					<li><?php echo iweb_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <span><?php echo esc_html( $iweb_c ); ?></span></li>
				<?php endforeach; ?>
			</ul>

			<div class="demo-alt">
				<div class="side-card">
					<h3><?php esc_html_e( 'Already know what you need?', 'iweb' ); ?></h3>
					<p><?php esc_html_e( 'Skip the demo and send us your project details instead.', 'iweb' ); ?></p>
					<a class="btn btn--outline btn--sm" href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php esc_html_e( 'Start a project', 'iweb' ); ?> <?php echo iweb_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				</div>
				<?php if ( $iweb_email ) : ?>
					<div class="side-card">
						<h3><?php esc_html_e( 'Prefer email?', 'iweb' ); ?></h3>
						<p><?php esc_html_e( 'Write to us and we\'ll reply within 1 business day.', 'iweb' ); ?></p>
						<a class="side-card__email" href="<?php echo esc_url( 'mailto:' . $iweb_email ); ?>"><?php echo iweb_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html( $iweb_email ); ?></a>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

</main><!-- #primary -->

<?php
get_footer();
