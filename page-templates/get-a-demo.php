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

$iweb_promises = array(
	array( 'calendar', __( 'A time that suits you', 'iweb' ), __( 'We reply within 1 business day to set up the call.', 'iweb' ) ),
	array( 'search', __( 'Built around your business', 'iweb' ), __( 'We look at your site and tools before we talk.', 'iweb' ) ),
	array( 'doc', __( 'Clear next steps', 'iweb' ), __( 'You leave with a plan, even if you don\'t hire us.', 'iweb' ) ),
	array( 'shield', __( 'Free, no obligation', 'iweb' ), __( 'The demo costs nothing.', 'iweb' ) ),
);

$iweb_covers = array(
	__( 'Where your site loses visitors and leads', 'iweb' ),
	__( 'Tasks in your business we could hand to AI', 'iweb' ),
	__( 'How it would connect to your CMS, CRM and other tools', 'iweb' ),
	__( 'What to measure so you know it\'s working', 'iweb' ),
	__( 'A rough timeline and cost', 'iweb' ),
);

$iweb_email = iweb_contact_email();

get_header();
?>

<main id="primary" class="site-main contact demo" tabindex="-1">

	<!-- Hero -->
	<section class="contact-hero">
		<div class="container contact-hero__inner">
			<div>
				<nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'iweb' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'iweb' ); ?></a> ›
					<span aria-current="page"><?php esc_html_e( 'Get a demo', 'iweb' ); ?></span>
				</nav>
				<p class="eyebrow"><?php esc_html_e( 'Get a demo', 'iweb' ); ?></p>
				<h1 class="contact-hero__title"><?php esc_html_e( 'See how we\'d solve', 'iweb' ); ?> <span class="accent"><?php esc_html_e( 'your problem.', 'iweb' ); ?></span></h1>
				<p class="contact-hero__lead"><?php esc_html_e( 'Tell us what is slowing your business down. We\'ll walk you through how we would fix it, using your own site, CMS and tools as the example.', 'iweb' ); ?></p>

				<ul class="promises">
					<?php foreach ( $iweb_promises as $iweb_p ) : ?>
						<li>
							<span class="promises__icon"><?php echo iweb_icon( $iweb_p[0] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<strong><?php echo esc_html( $iweb_p[1] ); ?></strong>
							<span><?php echo esc_html( $iweb_p[2] ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="contact-hero__visual has-mock">
				<?php get_template_part( 'template-parts/ui-mock', null, array( 'variant' => 'dashboard' ) ); ?>
			</div>
		</div>
	</section>

	<!-- Form and what the demo covers -->
	<section id="enquiry" class="container contact-main">
		<div class="contact-form-card">
			<h2><?php esc_html_e( 'Book your demo', 'iweb' ); ?></h2>
			<p class="contact-form-card__sub"><?php esc_html_e( 'A few details help us prepare. It takes about a minute.', 'iweb' ); ?></p>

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
					<textarea id="cd-details" name="details" rows="5" placeholder="<?php esc_attr_e( 'What is the problem, what have you tried, and what would a good result look like?', 'iweb' ); ?>" required></textarea>
				</div>
				<div class="field">
					<label for="cd-budget"><?php esc_html_e( 'Budget (optional)', 'iweb' ); ?></label>
					<select id="cd-budget" name="budget">
						<option value=""><?php esc_html_e( 'Select budget range', 'iweb' ); ?></option>
						<?php foreach ( iweb_lead_budgets() as $iweb_key => $iweb_opt ) : ?>
							<option value="<?php echo esc_attr( $iweb_key ); ?>"><?php echo esc_html( $iweb_opt ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="field">
					<label for="cd-timeline"><?php esc_html_e( 'Timeline (optional)', 'iweb' ); ?></label>
					<select id="cd-timeline" name="timeline">
						<option value=""><?php esc_html_e( 'When do you want to start?', 'iweb' ); ?></option>
						<?php foreach ( iweb_lead_timelines() as $iweb_key => $iweb_opt ) : ?>
							<option value="<?php echo esc_attr( $iweb_key ); ?>"><?php echo esc_html( $iweb_opt ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<?php iweb_lead_form_guard( 'demo' ); ?>
				<div class="field field--full">
					<button type="submit" class="btn btn--light"><?php esc_html_e( 'Request my demo', 'iweb' ); ?> <?php echo iweb_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
				</div>
			</form>
		</div>

		<div class="contact-side">
			<div class="next-card">
				<h2><?php esc_html_e( 'What we cover in the demo', 'iweb' ); ?></h2>
				<ul class="demo-covers">
					<?php foreach ( $iweb_covers as $iweb_c ) : ?>
						<li><?php echo iweb_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html( $iweb_c ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>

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
	</section>

	<!-- Closing CTA -->
	<section class="section section--dark cta-band contact-cta">
		<div class="container contact-cta__inner">
			<div>
				<p class="eyebrow"><?php esc_html_e( 'Ready when you are', 'iweb' ); ?></p>
				<h2><?php esc_html_e( 'Got a problem we could deploy AI to solve?', 'iweb' ); ?></h2>
			</div>
			<div class="cta-row">
				<a class="btn btn--light" href="#enquiry"><?php esc_html_e( 'Get a demo', 'iweb' ); ?> <?php echo iweb_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<a class="btn btn--ghost-dark" href="<?php echo esc_url( iweb_audit_url() ); ?>"><?php echo iweb_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Book a free audit call', 'iweb' ); ?></a>
			</div>
		</div>
	</section>

</main><!-- #primary -->

<?php
get_footer();
