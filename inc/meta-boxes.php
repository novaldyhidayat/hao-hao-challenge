<?php
/**
 * Homepage content architecture.
 *
 * All page-specific content is stored as structured post meta on the
 * Homepage and edited via meta-boxes on Dashboard > Pages > Homepage.
 * Repeatable collections are real repeaters (add/remove), not serialized
 * blobs. Nothing page-specific lives in PHP templates.
 *
 * @package NovaldyCustom
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const NVD_META_NONCE = 'nvd_meta_boxes';
const NVD_META_INPUT = 'nvd_meta';

/**
 * Section schemas. Single source of truth for fields, rendering, sanitizing.
 *
 * @return array<string,array<string,mixed>>
 */
function nvd_section_schemas(): array {
	$icon_field = array( 'name' => 'icon', 'label' => __( 'Icon', 'novaldy-custom' ), 'type' => 'select', 'choices' => nvd_icon_choices(), 'default' => 'sparkles' );

	return array(

		// ---- SECTION 1: Header / navigation --------------------------------
		'nvd_header' => array(
			'title'  => __( 'Header / Navigation', 'novaldy-custom' ),
			'fields' => array(
				array( 'name' => 'cta_label', 'label' => __( 'Primary CTA button label', 'novaldy-custom' ), 'type' => 'text' ),
				array( 'name' => 'cta_url', 'label' => __( 'Primary CTA button URL', 'novaldy-custom' ), 'type' => 'url' ),
				array( 'name' => 'contact_label', 'label' => __( 'WhatsApp / contact icon label', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Contact' ),
				array( 'name' => 'contact_url', 'label' => __( 'WhatsApp / contact icon URL', 'novaldy-custom' ), 'type' => 'url' ),
				array( 'name' => 'seo_title', 'label' => __( 'SEO title (front page document title)', 'novaldy-custom' ), 'type' => 'text' ),
				array( 'name' => 'meta_description', 'label' => __( 'SEO meta description (falls back to Hero description)', 'novaldy-custom' ), 'type' => 'textarea' ),
				array( 'name' => 'favicon', 'label' => __( 'Site favicon (Media Library image)', 'novaldy-custom' ), 'type' => 'image' ),
			),
		),

		// ---- SECTION 2: Hero + free quote form -----------------------------
		'nvd_hero' => array(
			'title'  => __( 'Hero & Quote Form', 'novaldy-custom' ),
			'fields' => array(
				array( 'name' => 'eyebrow', 'label' => __( 'Eyebrow', 'novaldy-custom' ), 'type' => 'text' ),
				array( 'name' => 'headline', 'label' => __( 'Headline (green: <mark>word</mark>, cyan: <span class="nvd-accent-cyan">word</span>)', 'novaldy-custom' ), 'type' => 'headline', 'default' => 'WE <mark>BUILD</mark>, <span class="nvd-accent-cyan">SHIP</span> AND<br><mark>GROW</mark> YOUR DIGITAL<br>BUSINESS' ),
				array( 'name' => 'description', 'label' => __( 'Intro description', 'novaldy-custom' ), 'type' => 'textarea' ),
				array( 'name' => 'benefits', 'label' => __( 'Benefit statements (3)', 'novaldy-custom' ), 'type' => 'repeater', 'item_fields' => array(
					array( 'name' => 'text', 'label' => __( 'Text', 'novaldy-custom' ), 'type' => 'text' ),
					$icon_field,
				) ),
				array( 'name' => 'primary_cta_label', 'label' => __( 'Primary CTA label', 'novaldy-custom' ), 'type' => 'text' ),
				array( 'name' => 'primary_cta_url', 'label' => __( 'Primary CTA URL', 'novaldy-custom' ), 'type' => 'url' ),
				array( 'name' => 'secondary_cta_label', 'label' => __( 'Secondary CTA label', 'novaldy-custom' ), 'type' => 'text' ),
				array( 'name' => 'secondary_cta_url', 'label' => __( 'Secondary CTA URL', 'novaldy-custom' ), 'type' => 'url' ),
				// Quote form (fully editable labels/options).
				array( 'name' => 'form_heading', 'label' => __( 'Form heading', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Get Your Free Quote' ),
				array( 'name' => 'form_description', 'label' => __( 'Form supporting description', 'novaldy-custom' ), 'type' => 'textarea' ),
				array( 'name' => 'form_name_label', 'label' => __( 'Name field label', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Full Name' ),
				array( 'name' => 'form_name_placeholder', 'label' => __( 'Name placeholder', 'novaldy-custom' ), 'type' => 'text' ),
				array( 'name' => 'form_email_label', 'label' => __( 'Email field label', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Email Address' ),
				array( 'name' => 'form_email_placeholder', 'label' => __( 'Email placeholder', 'novaldy-custom' ), 'type' => 'text' ),
				array( 'name' => 'form_phone_label', 'label' => __( 'Phone or WhatsApp label', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Phone or WhatsApp' ),
				array( 'name' => 'form_phone_placeholder', 'label' => __( 'Phone placeholder', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Your preferred contact number' ),
				array( 'name' => 'form_project_label', 'label' => __( 'What do you need label', 'novaldy-custom' ), 'type' => 'text', 'default' => 'What Do You Need?' ),
				array( 'name' => 'form_project_options', 'label' => __( 'Project type options', 'novaldy-custom' ), 'type' => 'repeater', 'item_fields' => array(
					array( 'name' => 'label', 'label' => __( 'Option label', 'novaldy-custom' ), 'type' => 'text' ),
					array( 'name' => 'value', 'label' => __( 'Option value', 'novaldy-custom' ), 'type' => 'text' ),
				) ),
				array( 'name' => 'form_budget_label', 'label' => __( 'Estimated budget label', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Estimated Budget' ),
				array( 'name' => 'form_budget_placeholder', 'label' => __( 'Budget placeholder', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Select…' ),
				array( 'name' => 'form_budget_options', 'label' => __( 'Budget range options (editable; not fixed pricing)', 'novaldy-custom' ), 'type' => 'repeater', 'item_fields' => array(
					array( 'name' => 'label', 'label' => __( 'Option label', 'novaldy-custom' ), 'type' => 'text' ),
					array( 'name' => 'value', 'label' => __( 'Option value', 'novaldy-custom' ), 'type' => 'text' ),
				) ),
				array( 'name' => 'form_message_label', 'label' => __( 'Project details label', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Project Details' ),
				array( 'name' => 'form_message_placeholder', 'label' => __( 'Message placeholder', 'novaldy-custom' ), 'type' => 'text' ),
				array( 'name' => 'form_submit_label', 'label' => __( 'Submit button label', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Send Project Request' ),
				// Validation + status copy. One schema source, used by PHP and localized to JS.
				array( 'name' => 'form_name_required_message', 'label' => __( 'Name required message', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Please enter your name.' ),
				array( 'name' => 'form_email_invalid_message', 'label' => __( 'Email invalid message', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Please enter a valid email address.' ),
				array( 'name' => 'form_phone_invalid_message', 'label' => __( 'Phone invalid message', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Please enter a valid phone number or leave the field empty.' ),
				array( 'name' => 'form_project_invalid_message', 'label' => __( 'Project type invalid message', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Please choose a listed project type.' ),
				array( 'name' => 'form_budget_invalid_message', 'label' => __( 'Budget invalid message', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Please choose a listed budget range.' ),
				array( 'name' => 'form_general_invalid_message', 'label' => __( 'General invalid form message', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Please check the highlighted fields and try again.' ),
				array( 'name' => 'form_nonce_expired_message', 'label' => __( 'Expired form session message', 'novaldy-custom' ), 'type' => 'text', 'default' => 'This form session expired. Please reload the page and try again.' ),
				array( 'name' => 'form_success_message', 'label' => __( 'Successful submission message', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Thanks! Your request was submitted. We will be in touch shortly.' ),
				array( 'name' => 'form_pending_message', 'label' => __( 'Sending status message', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Sending your request…' ),
				array( 'name' => 'form_sending_message', 'label' => __( 'Submit button sending label', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Sending…' ),
				array( 'name' => 'form_privacy', 'label' => __( 'Privacy / security note', 'novaldy-custom' ), 'type' => 'textarea' ),
			),
		),

		// ---- SECTION 3: End-to-end builds ---------------------------------
		'nvd_services' => array(
			'title'  => __( 'Services', 'novaldy-custom' ),
			'fields' => array(
				array( 'name' => 'heading', 'label' => __( 'Heading', 'novaldy-custom' ), 'type' => 'headline', 'default' => 'End-to-end builds, not just design files' ),
				array( 'name' => 'subheading', 'label' => __( 'Supporting text', 'novaldy-custom' ), 'type' => 'textarea' ),
				array( 'name' => 'items', 'label' => __( 'Service cards (6)', 'novaldy-custom' ), 'type' => 'repeater', 'item_fields' => array(
					array( 'name' => 'title', 'label' => __( 'Title', 'novaldy-custom' ), 'type' => 'text' ),
					array( 'name' => 'description', 'label' => __( 'Description', 'novaldy-custom' ), 'type' => 'textarea' ),
					$icon_field,
				) ),
			),
		),

		// ---- SECTION 4: From first message to live site -------------------
		'nvd_process' => array(
			'title'  => __( 'Process', 'novaldy-custom' ),
			'fields' => array(
				array( 'name' => 'heading', 'label' => __( 'Heading', 'novaldy-custom' ), 'type' => 'headline', 'default' => 'From first message to live site!' ),
				array( 'name' => 'subheading', 'label' => __( 'Supporting text', 'novaldy-custom' ), 'type' => 'textarea' ),
				array( 'name' => 'items', 'label' => __( 'Process cards (5)', 'novaldy-custom' ), 'type' => 'repeater', 'item_fields' => array(
					array( 'name' => 'title', 'label' => __( 'Title', 'novaldy-custom' ), 'type' => 'text' ),
					array( 'name' => 'description', 'label' => __( 'Explanation', 'novaldy-custom' ), 'type' => 'textarea' ),
					$icon_field,
				) ),
			),
		),

		// ---- SECTION 5: Business advantages -------------------------------
		'nvd_advantages' => array(
			'title'  => __( 'Benefits', 'novaldy-custom' ),
			'fields' => array(
				array( 'name' => 'heading', 'label' => __( 'Heading', 'novaldy-custom' ), 'type' => 'headline', 'default' => 'Built for businesses that need results, not just a website' ),
				array( 'name' => 'subheading', 'label' => __( 'Supporting text', 'novaldy-custom' ), 'type' => 'textarea' ),
				array( 'name' => 'items', 'label' => __( 'Advantage items (6)', 'novaldy-custom' ), 'type' => 'repeater', 'item_fields' => array(
					array( 'name' => 'title', 'label' => __( 'Title', 'novaldy-custom' ), 'type' => 'text' ),
					array( 'name' => 'description', 'label' => __( 'Supporting text', 'novaldy-custom' ), 'type' => 'textarea' ),
					$icon_field,
				) ),
			),
		),

		// ---- SECTION 6: Pricing -------------------------------------------
		'nvd_pricing' => array(
			'title'  => __( 'Pricing', 'novaldy-custom' ),
			'fields' => array(
				array( 'name' => 'heading', 'label' => __( 'Heading', 'novaldy-custom' ), 'type' => 'headline', 'default' => 'Pick a package, or tell us what you need' ),
				array( 'name' => 'supporting', 'label' => __( 'Supporting text', 'novaldy-custom' ), 'type' => 'textarea' ),
				array( 'name' => 'currency', 'label' => __( 'Structured-data currency code', 'novaldy-custom' ), 'type' => 'currency', 'default' => NVD_CURRENCY_DEFAULT, 'help' => __( 'Three uppercase ISO-style letters, e.g. USD. Invalid values use USD.', 'novaldy-custom' ) ),
				// Small supplementary CTA panel.
				array( 'name' => 'cta_title', 'label' => __( 'CTA panel title', 'novaldy-custom' ), 'type' => 'text' ),
				array( 'name' => 'cta_text', 'label' => __( 'CTA panel text', 'novaldy-custom' ), 'type' => 'textarea' ),
				array( 'name' => 'cta_button_label', 'label' => __( 'CTA panel button label', 'novaldy-custom' ), 'type' => 'text' ),
				array( 'name' => 'cta_button_url', 'label' => __( 'CTA panel button URL', 'novaldy-custom' ), 'type' => 'url' ),
				// Two large horizontal pricing cards.
				array( 'name' => 'packages', 'label' => __( 'Pricing packages (2)', 'novaldy-custom' ), 'type' => 'repeater', 'item_fields' => array(
					array( 'name' => 'name', 'label' => __( 'Package name', 'novaldy-custom' ), 'type' => 'text' ),
					array( 'name' => 'price', 'label' => __( 'Price', 'novaldy-custom' ), 'type' => 'text' ),
					array( 'name' => 'billing', 'label' => __( 'Billing description', 'novaldy-custom' ), 'type' => 'text' ),
					array( 'name' => 'note', 'label' => __( 'Note / tag', 'novaldy-custom' ), 'type' => 'text' ),
					array( 'name' => 'featured', 'label' => __( 'Featured package', 'novaldy-custom' ), 'type' => 'checkbox', 'help' => __( 'Explicitly marks this card as featured; not tied to list position.', 'novaldy-custom' ) ),
					array( 'name' => 'description', 'label' => __( 'Package description', 'novaldy-custom' ), 'type' => 'textarea' ),
					array( 'name' => 'image', 'label' => __( 'Optional illustration image (used when no SVG illustration is selected)', 'novaldy-custom' ), 'type' => 'image' ),
					array( 'name' => 'illustration', 'label' => __( 'Original SVG illustration', 'novaldy-custom' ), 'type' => 'select', 'choices' => array(
						''       => __( 'None', 'novaldy-custom' ),
						'layers' => __( 'Layered digital stack', 'novaldy-custom' ),
						'growth' => __( 'Ascending growth chart', 'novaldy-custom' ),
					) ),
					array( 'name' => 'features', 'label' => __( 'Feature checklist', 'novaldy-custom' ), 'type' => 'repeater', 'item_fields' => array(
						array( 'name' => 'text', 'label' => __( 'Feature', 'novaldy-custom' ), 'type' => 'text' ),
					) ),
					array( 'name' => 'cta_label', 'label' => __( 'CTA button label', 'novaldy-custom' ), 'type' => 'text' ),
					array( 'name' => 'cta_url', 'label' => __( 'CTA button URL', 'novaldy-custom' ), 'type' => 'url' ),
				) ),
			),
		),

		// ---- SECTION 7: Portfolio / project showcase ----------------------
		'nvd_portfolio' => array(
			'title'  => __( 'Selected Work', 'novaldy-custom' ),
			'fields' => array(
				array( 'name' => 'heading', 'label' => __( 'Heading', 'novaldy-custom' ), 'type' => 'headline' ),
				array( 'name' => 'subheading', 'label' => __( 'Supporting text', 'novaldy-custom' ), 'type' => 'textarea' ),
				array( 'name' => 'prev_label', 'label' => __( 'Previous arrow label', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Previous projects' ),
				array( 'name' => 'next_label', 'label' => __( 'Next arrow label', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Next projects' ),
				array( 'name' => 'items', 'label' => __( 'Project cards', 'novaldy-custom' ), 'type' => 'repeater', 'item_fields' => array(
					array( 'name' => 'image', 'label' => __( 'Project thumbnail (Media Library)', 'novaldy-custom' ), 'type' => 'image' ),
					array( 'name' => 'alt', 'label' => __( 'Project thumbnail alt text (falls back to media alt)', 'novaldy-custom' ), 'type' => 'text' ),
					array( 'name' => 'title', 'label' => __( 'Project title', 'novaldy-custom' ), 'type' => 'text' ),
					array( 'name' => 'category', 'label' => __( 'Category', 'novaldy-custom' ), 'type' => 'text' ),
					array( 'name' => 'description', 'label' => __( 'Short description', 'novaldy-custom' ), 'type' => 'textarea' ),
					array( 'name' => 'metric_label', 'label' => __( 'Result label', 'novaldy-custom' ), 'type' => 'text' ),
					array( 'name' => 'metric_value', 'label' => __( 'Result value', 'novaldy-custom' ), 'type' => 'text' ),
					array( 'name' => 'url', 'label' => __( 'Project URL', 'novaldy-custom' ), 'type' => 'url' ),
				) ),
			),
		),

		// ---- SECTION 8: Data and payment security -------------------------
		'nvd_security' => array(
			'title'  => __( 'Security', 'novaldy-custom' ),
			'fields' => array(
				array( 'name' => 'heading', 'label' => __( 'Heading', 'novaldy-custom' ), 'type' => 'headline', 'default' => 'Your data and payments are handled properly' ),
				array( 'name' => 'subheading', 'label' => __( 'Supporting text', 'novaldy-custom' ), 'type' => 'textarea' ),
				array( 'name' => 'items', 'label' => __( 'Security cards (6)', 'novaldy-custom' ), 'type' => 'repeater', 'item_fields' => array(
					array( 'name' => 'title', 'label' => __( 'Title', 'novaldy-custom' ), 'type' => 'text' ),
					array( 'name' => 'description', 'label' => __( 'Supporting description', 'novaldy-custom' ), 'type' => 'textarea' ),
					$icon_field,
				) ),
			),
		),

		// ---- SECTION 9: Performance statistics ----------------------------
		'nvd_statistics' => array(
			'title'  => __( 'Results / Metrics', 'novaldy-custom' ),
			'fields' => array(
				array( 'name' => 'heading', 'label' => __( 'Heading', 'novaldy-custom' ), 'type' => 'headline', 'default' => "Sites we've built consistently rank, convert, and hold up under real traffic" ),
				array( 'name' => 'description', 'label' => __( 'Supporting description', 'novaldy-custom' ), 'type' => 'textarea' ),
				array( 'name' => 'trust', 'label' => __( 'Small trust indicators', 'novaldy-custom' ), 'type' => 'repeater', 'item_fields' => array(
					array( 'name' => 'text', 'label' => __( 'Indicator', 'novaldy-custom' ), 'type' => 'text' ),
				) ),
				array( 'name' => 'stats', 'label' => sprintf( __( 'Statistic panels (maximum %d, 2x2)', 'novaldy-custom' ), NVD_STATS_LIMIT ), 'type' => 'repeater', 'limit' => NVD_STATS_LIMIT, 'help' => sprintf( __( 'Backend and frontend both cap this list at %d panels.', 'novaldy-custom' ), NVD_STATS_LIMIT ), 'item_fields' => array(
					array( 'name' => 'value', 'label' => __( 'Statistic value', 'novaldy-custom' ), 'type' => 'text' ),
					array( 'name' => 'label', 'label' => __( 'Label', 'novaldy-custom' ), 'type' => 'text' ),
					$icon_field,
				) ),
			),
		),

		// ---- SECTION 10: Standalone contact destination ------------------
		'nvd_contact' => array(
			'title'  => __( 'Contact Section', 'novaldy-custom' ),
			'fields' => array(
				array( 'name' => 'eyebrow', 'label' => __( 'Eyebrow', 'novaldy-custom' ), 'type' => 'text', 'default' => 'LET’S TALK' ),
				array( 'name' => 'heading', 'label' => __( 'Heading', 'novaldy-custom' ), 'type' => 'headline', 'default' => 'Have a project in mind?' ),
				array( 'name' => 'description', 'label' => __( 'Short description', 'novaldy-custom' ), 'type' => 'textarea', 'default' => 'Tell us what you are building and we will reply with a practical plan, timeline, and quote.' ),
				array( 'name' => 'availability_label', 'label' => __( 'Availability label', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Availability' ),
				array( 'name' => 'availability', 'label' => __( 'Availability information', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Currently accepting new project enquiries.' ),
				array( 'name' => 'details', 'label' => __( 'Contact details (email, phone, address, hours)', 'novaldy-custom' ), 'type' => 'repeater', 'item_fields' => array(
					array( 'name' => 'type', 'label' => __( 'Type', 'novaldy-custom' ), 'type' => 'select', 'choices' => array(
						'phone'   => __( 'Phone', 'novaldy-custom' ),
						'mail'    => __( 'Email', 'novaldy-custom' ),
						'map-pin' => __( 'Address', 'novaldy-custom' ),
						'clock'   => __( 'Hours', 'novaldy-custom' ),
					), 'default' => 'mail' ),
					array( 'name' => 'value', 'label' => __( 'Value', 'novaldy-custom' ), 'type' => 'text' ),
					array( 'name' => 'url', 'label' => __( 'Link URL (optional)', 'novaldy-custom' ), 'type' => 'url' ),
				) ),
				array( 'name' => 'cta_label', 'label' => __( 'CTA label', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Request a Quote' ),
				array( 'name' => 'cta_url', 'label' => __( 'CTA URL', 'novaldy-custom' ), 'type' => 'url', 'default' => '#quote-form' ),
			),
		),

		// ---- SECTION 11: Footer (content from Homepage) -------------------
		'nvd_footer' => array(
			'title'  => __( 'Footer', 'novaldy-custom' ),
			'fields' => array(
				array( 'name' => 'description', 'label' => __( 'Company description', 'novaldy-custom' ), 'type' => 'textarea' ),
				array( 'name' => 'quick_links_heading', 'label' => __( 'Quick Links heading', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Quick Links' ),
				array( 'name' => 'useful_links_heading', 'label' => __( 'Useful Links heading', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Useful Links' ),
				array( 'name' => 'contact_heading', 'label' => __( 'Contact heading', 'novaldy-custom' ), 'type' => 'text', 'default' => 'Contact' ),
				array( 'name' => 'contact', 'label' => __( 'Contact information', 'novaldy-custom' ), 'type' => 'repeater', 'item_fields' => array(
					array( 'name' => 'type', 'label' => __( 'Type', 'novaldy-custom' ), 'type' => 'select', 'choices' => array(
						'phone'   => __( 'Phone', 'novaldy-custom' ),
						'mail'    => __( 'Email', 'novaldy-custom' ),
						'map-pin' => __( 'Address', 'novaldy-custom' ),
						'clock'   => __( 'Hours', 'novaldy-custom' ),
					), 'default' => 'mail' ),
					array( 'name' => 'value', 'label' => __( 'Value', 'novaldy-custom' ), 'type' => 'text' ),
					array( 'name' => 'url', 'label' => __( 'Link URL (optional)', 'novaldy-custom' ), 'type' => 'url' ),
				) ),
				array( 'name' => 'social', 'label' => __( 'Social media links', 'novaldy-custom' ), 'type' => 'repeater', 'item_fields' => array(
					array( 'name' => 'label', 'label' => __( 'Label', 'novaldy-custom' ), 'type' => 'text' ),
					array( 'name' => 'url', 'label' => __( 'URL', 'novaldy-custom' ), 'type' => 'url' ),
					array( 'name' => 'icon', 'label' => __( 'Icon', 'novaldy-custom' ), 'type' => 'select', 'choices' => array(
						'facebook'  => 'Facebook', 'twitter' => 'Twitter / X', 'x' => 'X', 'instagram' => 'Instagram',
						'linkedin'  => 'LinkedIn', 'youtube' => 'YouTube', 'whatsapp' => 'WhatsApp', 'message' => 'Message',
					), 'default' => 'x' ),
				) ),
				array( 'name' => 'quick_links', 'label' => __( 'Quick Links (if no menu assigned)', 'novaldy-custom' ), 'type' => 'repeater', 'item_fields' => array(
					array( 'name' => 'label', 'label' => __( 'Label', 'novaldy-custom' ), 'type' => 'text' ),
					array( 'name' => 'url', 'label' => __( 'URL', 'novaldy-custom' ), 'type' => 'url' ),
				) ),
				array( 'name' => 'useful_links', 'label' => __( 'Useful Links (if no menu assigned)', 'novaldy-custom' ), 'type' => 'repeater', 'item_fields' => array(
					array( 'name' => 'label', 'label' => __( 'Label', 'novaldy-custom' ), 'type' => 'text' ),
					array( 'name' => 'url', 'label' => __( 'URL', 'novaldy-custom' ), 'type' => 'url' ),
				) ),
				array( 'name' => 'copyright', 'label' => __( 'Copyright text', 'novaldy-custom' ), 'type' => 'text' ),
				array( 'name' => 'legal_links', 'label' => __( 'Legal links (if no menu assigned)', 'novaldy-custom' ), 'type' => 'repeater', 'item_fields' => array(
					array( 'name' => 'label', 'label' => __( 'Label', 'novaldy-custom' ), 'type' => 'text' ),
					array( 'name' => 'url', 'label' => __( 'URL', 'novaldy-custom' ), 'type' => 'url' ),
				) ),
			),
		),
	);
}

/**
 * Build the default array for a schema. Repeaters intentionally start empty:
 * defaults describe fields, never fabricated editorial rows.
 *
 * @param array $fields Field schemas.
 * @return array<string,mixed>
 */
function nvd_schema_defaults( array $fields ): array {
	$out = array();

	foreach ( $fields as $field ) {
		if ( ! is_array( $field ) || ! isset( $field['name'] ) || ! is_string( $field['name'] ) ) {
			continue;
		}
		$name = $field['name'];
		$type = $field['type'] ?? 'text';

		if ( 'repeater' === $type ) {
			$out[ $name ] = array();
			continue;
		}

		$out[ $name ] = $field['default'] ?? '';
	}

	return $out;
}

/**
 * Merge stored section values over schema defaults. This is the single read
 * path used by both the editor and every frontend renderer, so an empty or
 * missing field resolves to the same value the editor displayed.
 *
 * @param array $fields Field schemas.
 * @param array $values Stored values.
 * @return array<string,mixed>
 */
function nvd_merge_schema_values( array $fields, array $values ): array {
	$out = nvd_schema_defaults( $fields );

	foreach ( $fields as $field ) {
		if ( ! is_array( $field ) || ! isset( $field['name'] ) || ! is_string( $field['name'] ) ) {
			continue;
		}

		$name = $field['name'];
		$type = $field['type'] ?? 'text';

		if ( 'repeater' === $type ) {
			$rows  = isset( $values[ $name ] ) && is_array( $values[ $name ] ) ? $values[ $name ] : array();
			$clean = array();
			foreach ( $rows as $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}
				$clean[] = nvd_merge_schema_values( $field['item_fields'] ?? array(), $row );
			}
			$out[ $name ] = $clean;
			continue;
		}

		$value = array_key_exists( $name, $values ) ? $values[ $name ] : $out[ $name ];
		if ( 'url' === $type && is_string( $value ) && function_exists( 'nvd_relative_url' ) ) {
			$value = nvd_relative_url( $value );
		}
		$out[ $name ] = $value;
	}

	// Preserve any legacy/custom keys that are not in the current schema.
	foreach ( $values as $key => $value ) {
		if ( ! array_key_exists( $key, $out ) ) {
			$out[ $key ] = $value;
		}
	}

	return $out;
}

/**
 * Read one homepage section with schema defaults applied.
 *
 * @param int    $post_id Homepage post ID.
 * @param string $section Section meta key.
 * @return array<string,mixed>
 */
function nvd_section_data( int $post_id, string $section ): array {
	$schemas = nvd_section_schemas();
	if ( ! isset( $schemas[ $section ] ) ) {
		return nvd_meta_array( $post_id, $section );
	}
	return nvd_merge_schema_values( $schemas[ $section ]['fields'] ?? array(), nvd_meta_array( $post_id, $section ) );
}

/**
 * Icon choices for selects, sourced from the icon library.
 *
 * @return array<string,string>
 */
function nvd_icon_choices(): array {
	$keys = array_keys( nvd_icon_paths() );
	$out  = array();
	foreach ( $keys as $key ) {
		$out[ $key ] = ucwords( str_replace( '-', ' ', $key ) );
	}
	return $out;
}

/**
 * Register meta-boxes only on the assigned front page. Other Pages cannot
 * contain this content because the renderers read only `page_on_front`.
 */
function nvd_register_meta_boxes( string $post_type, $post ): void {
	if ( 'page' !== $post_type || ! $post instanceof WP_Post || (int) $post->ID !== nvd_homepage_id() ) {
		return;
	}

	foreach ( nvd_section_schemas() as $id => $schema ) {
		add_meta_box(
			$id,
			$schema['title'],
			'nvd_render_meta_box',
			'page',
			'normal',
			'default',
			array( 'schema' => $schema, 'section' => $id )
		);
	}
}
add_action( 'add_meta_boxes', 'nvd_register_meta_boxes', 10, 2 );

/**
 * Render a meta-box.
 *
 * @param WP_Post $post Post being edited.
 * @param array   $args Box args including our schema.
 */
function nvd_render_meta_box( WP_Post $post, array $args ): void {
	$schema  = $args['args']['schema'] ?? array();
	$section = $args['args']['section'] ?? '';
	$values  = nvd_section_data( $post->ID, $section );

	wp_nonce_field( NVD_META_NONCE, NVD_META_NONCE );

	echo '<div class="nvd-meta-box" data-section="' . esc_attr( $section ) . '">';
	nvd_render_fields( $schema['fields'] ?? array(), $values, NVD_META_INPUT . '[' . $section . ']' );
	echo '</div>';
}

/**
 * Render a list of fields.
 *
 * @param array  $fields Field schemas.
 * @param array  $values Current values.
 * @param string $prefix Input name prefix.
 * @param int    $index  Repeater row index (-1 for top-level).
 */
function nvd_render_fields( array $fields, array $values, string $prefix, int $index = -1, bool $nested = false ): void {
	foreach ( $fields as $field ) {
		nvd_render_field( $field, $values, $prefix, $index, $nested );
	}
}

/**
 * Render one field.
 */
function nvd_render_field( array $field, array $values, string $prefix, int $index, bool $nested = false ): void {
	$name    = $field['name'];
	$label   = $field['label'] ?? $name;
	$type    = $field['type'] ?? 'text';
	$default = $field['default'] ?? '';
	$id      = sanitize_html_class( str_replace( array( '[', ']' ), array( '_', '' ), $prefix . '_' . $name . '_' . $index ) );

	if ( 'repeater' === $type ) {
		nvd_render_repeater( $field, $values, $prefix, $index, $nested );
		return;
	}

	$value = $values[ $name ] ?? $default;
	if ( is_array( $value ) ) {
		$value = '';
	}
	$input_name = $prefix . '[' . $name . ']';

	echo '<p class="nvd-field nvd-field--' . esc_attr( $type ) . '">';
	echo '<label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label>';

	switch ( $type ) {
		case 'textarea':
			echo '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $input_name ) . '" rows="3" class="widefat">' . esc_textarea( (string) $value ) . '</textarea>';
			break;

		case 'headline':
			echo '<input type="text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $input_name ) . '" value="' . esc_attr( (string) $value ) . '" class="widefat" />';
			echo '<span class="description">' . esc_html__( 'Wrap green-highlighted words in <mark>…</mark>.', 'novaldy-custom' ) . '</span>';
			break;

		case 'url':
			echo '<input type="url" id="' . esc_attr( $id ) . '" name="' . esc_attr( $input_name ) . '" value="' . esc_attr( (string) $value ) . '" class="widefat" />';
			break;

		case 'number':
			echo '<input type="number" id="' . esc_attr( $id ) . '" name="' . esc_attr( $input_name ) . '" value="' . esc_attr( (string) $value ) . '" />';
			break;

		case 'select':
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $input_name ) . '">';
			foreach ( ( $field['choices'] ?? array() ) as $choice_value => $choice_label ) {
				printf(
					'<option value="%s"%s>%s</option>',
					esc_attr( (string) $choice_value ),
					selected( (string) $value, (string) $choice_value, false ),
					esc_html( (string) $choice_label )
				);
			}
			echo '</select>';
			break;

		case 'checkbox':
			printf(
				'<input type="checkbox" id="%s" name="%s" value="1"%s />',
				esc_attr( $id ),
				esc_attr( $input_name ),
				checked( (string) $value, '1', false )
			);
			break;

		case 'image':
			$img_id = absint( $value );
			echo '<span class="nvd-image-field">';
			echo '<input type="hidden" class="nvd-image-id" name="' . esc_attr( $input_name ) . '" value="' . esc_attr( (string) $img_id ) . '" />';
			echo '<span class="nvd-image-preview">';
			if ( $img_id > 0 ) {
				echo wp_get_attachment_image( $img_id, 'nvd-thumb' );
			}
			echo '</span>';
			echo '<button type="button" class="button nvd-image-select">' . esc_html__( 'Select image', 'novaldy-custom' ) . '</button> ';
			echo '<button type="button" class="button nvd-image-remove">' . esc_html__( 'Remove', 'novaldy-custom' ) . '</button>';
			echo '</span>';
			break;

		case 'text':
		default:
			echo '<input type="text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $input_name ) . '" value="' . esc_attr( (string) $value ) . '" class="widefat" />';
			break;
	}

	if ( ! empty( $field['help'] ) ) {
		echo '<span class="description">' . esc_html( (string) $field['help'] ) . '</span>';
	}

	echo '</p>';
}

/**
 * Render a repeatable field group.
 */
function nvd_render_repeater( array $field, array $values, string $prefix, int $index, bool $nested = false ): void {
	$name       = $field['name'];
	$label      = $field['label'] ?? $name;
	$item_fields = $field['item_fields'] ?? array();
	$rows       = isset( $values[ $name ] ) && is_array( $values[ $name ] ) ? $values[ $name ] : array();
	$input_name = $prefix . '[' . $name . ']';
	$limit      = ! empty( $field['limit'] ) ? absint( $field['limit'] ) : 0;

	// Nested repeater (e.g. pricing features) uses a scoped template per parent row.
	$is_nested = $nested;

	echo '<fieldset class="nvd-repeater nvd-repeater--' . ( $is_nested ? 'nested' : 'root' ) . '"' . ( $limit > 0 ? ' data-limit="' . esc_attr( (string) $limit ) . '"' : '' ) . '>';
	echo '<legend>' . esc_html( $label ) . '</legend>';
	if ( ! empty( $field['help'] ) ) {
		echo '<p class="description">' . esc_html( (string) $field['help'] ) . '</p>';
	}
	echo '<div class="nvd-repeater__rows" data-name="' . esc_attr( $input_name ) . '">';

	foreach ( $rows as $i => $row ) {
		$row = is_array( $row ) ? $row : array();
		nvd_render_repeater_row( $item_fields, $row, $input_name, (int) $i );
	}

	echo '</div>';
	echo '<button type="button" class="button nvd-repeater__add">' . esc_html__( 'Add item', 'novaldy-custom' ) . '</button>';

	// Hidden template for JS cloning.
	echo '<script type="text/template" class="nvd-repeater__template">';
	$token = $is_nested ? '__NESTED_INDEX__' : '__INDEX__';
	nvd_render_repeater_row( $item_fields, array(), $input_name, $token );
	echo '</script>';

	echo '</fieldset>';
}

/**
 * Render a single repeater row.
 */
function nvd_render_repeater_row( array $item_fields, array $row, string $input_name, $i ): void {
	$prefix = $input_name . '[' . $i . ']';
	echo '<div class="nvd-repeater__row">';
	nvd_render_fields( $item_fields, $row, $prefix, is_numeric( $i ) ? (int) $i : -1, true );
	echo '<div class="nvd-repeater__controls">';
	// Reorder controls (no drag-and-drop). Keyboard-accessible buttons.
	echo '<button type="button" class="button-link nvd-repeater__move-up" aria-label="' . esc_attr__( 'Move up', 'novaldy-custom' ) . '" aria-keyshortcuts="Alt+ArrowUp" title="' . esc_attr__( 'Move up', 'novaldy-custom' ) . '">' . esc_html__( '↑', 'novaldy-custom' ) . '</button>';
	echo '<button type="button" class="button-link nvd-repeater__move-down" aria-label="' . esc_attr__( 'Move down', 'novaldy-custom' ) . '" aria-keyshortcuts="Alt+ArrowDown" title="' . esc_attr__( 'Move down', 'novaldy-custom' ) . '">' . esc_html__( '↓', 'novaldy-custom' ) . '</button>';
	echo '<button type="button" class="button-link nvd-repeater__remove" aria-label="' . esc_attr__( 'Remove', 'novaldy-custom' ) . '">' . esc_html__( 'Remove', 'novaldy-custom' ) . '</button>';
	echo '</div>';
	echo '</div>';
}

/**
 * Persist meta on save. Verify nonce + capability + sanitize.
 */
function nvd_save_meta_boxes( int $post_id ): void {
	if ( ! isset( $_POST[ NVD_META_NONCE ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ NVD_META_NONCE ] ) ), NVD_META_NONCE ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$raw = isset( $_POST[ NVD_META_INPUT ] ) && is_array( $_POST[ NVD_META_INPUT ] )
		? wp_unslash( $_POST[ NVD_META_INPUT ] )
		: array();

	$schemas = nvd_section_schemas();

	foreach ( $schemas as $section => $schema ) {
		$input   = isset( $raw[ $section ] ) && is_array( $raw[ $section ] ) ? $raw[ $section ] : array();
		$clean   = nvd_sanitize_fields( $schema['fields'] ?? array(), $input );
		update_post_meta( $post_id, $section, $clean );
	}
}
add_action( 'save_post_page', 'nvd_save_meta_boxes' );

/**
 * Recursively sanitize submitted values against schema.
 *
 * @param array $fields Field schemas.
 * @param array $input  Raw submitted values.
 * @return array<string,mixed>
 */
function nvd_sanitize_fields( array $fields, array $input ): array {
	$out = array();

	foreach ( $fields as $field ) {
		$name = $field['name'];
		$type = $field['type'] ?? 'text';
		$raw  = $input[ $name ] ?? null;

		if ( 'repeater' === $type ) {
			$rows     = is_array( $raw ) ? $raw : array();
			$item_fields = $field['item_fields'] ?? array();
			$clean_rows = array();

			foreach ( $rows as $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}
				$clean_row = nvd_sanitize_fields( $item_fields, $row );
				// Drop completely empty rows.
				$non_empty = array_filter( $clean_row, static function ( $v, $k ) {
					if ( is_array( $v ) ) {
						return ! empty( $v );
					}
					// An unset image (0) does not count as meaningful content.
					if ( 'image' === $k ) {
						return absint( $v ) > 0;
					}
					// Fields that only carry presentation/defaults do not by
					// themselves make a row non-empty (an added blank row has
					// e.g. icon='check'); require real content somewhere.
					if ( in_array( $k, array( 'icon', 'type', 'featured' ), true ) ) {
						return false;
					}
					return '' !== (string) $v && null !== $v;
				}, ARRAY_FILTER_USE_BOTH );
				if ( ! empty( $non_empty ) ) {
					$clean_rows[] = $clean_row;
				}
			}
			if ( ! empty( $field['limit'] ) ) {
				$clean_rows = array_slice( $clean_rows, 0, absint( $field['limit'] ) );
			}
			$out[ $name ] = $clean_rows;
			continue;
		}

		$out[ $name ] = nvd_sanitize_scalar( $type, $raw, $field );
	}

	return $out;
}

/**
 * Sanitize a scalar field value.
 */
function nvd_sanitize_scalar( string $type, $raw, array $field ) {
	switch ( $type ) {
		case 'url':
			$url = esc_url_raw( is_string( $raw ) ? trim( $raw ) : '' );
			return function_exists( 'nvd_relative_url' ) ? nvd_relative_url( $url ) : $url;

		case 'number':
			return nvd_sanitize_int( $raw );

		case 'image':
			return absint( $raw );

		case 'currency':
			return nvd_normalize_currency( $raw );

		case 'checkbox':
			return '1' === (string) $raw ? '1' : '';

		case 'select':
			$value   = is_string( $raw ) ? $raw : '';
			$choices = $field['choices'] ?? array();
			return array_key_exists( $value, $choices ) ? $value : ( $field['default'] ?? '' );

		case 'headline':
			$value = is_string( $raw ) ? $raw : '';
			return nvd_kses_headline( $value );

		case 'textarea':
			$value = is_string( $raw ) ? $raw : '';
			return sanitize_textarea_field( $value );

		case 'text':
		default:
			$value = is_string( $raw ) ? $raw : '';
			return sanitize_text_field( $value );
	}
}

/**
 * Admin assets for repeater + media picker.
 */
function nvd_admin_assets( string $hook ): void {
	if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script(
		'nvd-meta-boxes',
		NVD_THEME_URI . '/assets/js/meta-boxes.js',
		array(),
		nvd_asset_version( '/assets/js/meta-boxes.js' ),
		true
	);
	wp_enqueue_style(
		'nvd-meta-boxes',
		NVD_THEME_URI . '/assets/css/admin.css',
		array(),
		nvd_asset_version( '/assets/css/admin.css' )
	);
}
add_action( 'admin_enqueue_scripts', 'nvd_admin_assets' );
