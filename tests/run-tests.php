<?php
/**
 * Dependency-free executable test runner for PURE functions.
 * Run: php tests/run-tests.php   (no WordPress / DB required; stubs used).
 * Exit code 0 = all pass, 1 = failure.
 *
 * This complements (does not replace) WordPress PHPUnit. See tests/README.md.
 *
 * @package NovaldyCustom
 */

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$GLOBALS['nvd_tests'] = array( 'pass' => 0, 'fail' => 0, 'failures' => array() );

function nvd_test( string $name, bool $condition ): void {
	if ( $condition ) {
		$GLOBALS['nvd_tests']['pass']++;
		echo "PASS  $name\n";
	} else {
		$GLOBALS['nvd_tests']['fail']++;
		$GLOBALS['nvd_tests']['failures'][] = $name;
		echo "FAIL  $name\n";
	}
}

function nvd_eq( $a, $b ): bool { return $a === $b; }

// ---------------------------------------------------------------- Scalar sanitization
nvd_test( 'text strips tags + trims', nvd_eq( nvd_sanitize_scalar( 'text', '  <b>hi</b> ', array() ), 'hi' ) );
nvd_test( 'textarea strips tags', nvd_eq( nvd_sanitize_scalar( 'textarea', '<script>x</script>ok', array() ), 'ok' ) );
nvd_test( 'url sanitized raw', nvd_eq( nvd_sanitize_scalar( 'url', ' https://example.test/x ', array() ), 'https://example.test/x' ) );
nvd_test( 'number non-negative int', nvd_eq( nvd_sanitize_scalar( 'number', '-5', array() ), 0 ) && nvd_eq( nvd_sanitize_scalar( 'number', '7', array() ), 7 ) );
nvd_test( 'image absint', nvd_eq( nvd_sanitize_scalar( 'image', '12', array() ), 12 ) && nvd_eq( nvd_sanitize_scalar( 'image', 'abc', array() ), 0 ) );
nvd_test( 'checkbox only 1', nvd_eq( nvd_sanitize_scalar( 'checkbox', '1', array() ), '1' ) && nvd_eq( nvd_sanitize_scalar( 'checkbox', '0', array() ), '' ) );
nvd_test( 'select whitelist', nvd_eq( nvd_sanitize_scalar( 'select', 'b', array( 'choices' => array( 'a' => 'A', 'b' => 'B' ), 'default' => 'a' ) ), 'b' ) );
nvd_test( 'select rejects unknown -> default', nvd_eq( nvd_sanitize_scalar( 'select', 'zzz', array( 'choices' => array( 'a' => 'A' ), 'default' => 'a' ) ), 'a' ) );

// ---------------------------------------------------------------- Headline allowlist
$h = nvd_kses_headline( 'We <mark>BUILD</mark> and <strong>ship</strong> <em>fast</em><br/><span>ok</span><script>alert(1)</script><img src=x onerror=alert(1)>' );
nvd_test( 'headline keeps mark', false !== strpos( $h, '<mark>' ) );
nvd_test( 'headline keeps strong/em/br/span', false !== strpos( $h, '<strong>' ) && false !== strpos( $h, '<em>' ) && false !== strpos( $h, '<br>' ) && false !== strpos( $h, '<span>' ) );
nvd_test( 'headline strips script', false === stripos( $h, '<script' ) && false === stripos( $h, 'alert(1)' ) );
nvd_test( 'headline strips img + onerror', false === stripos( $h, '<img' ) && false === stripos( $h, 'onerror' ) );
nvd_test( 'headline strips disallowed tag (a)', false === stripos( nvd_kses_headline( '<a href="x">y</a>' ), '<a' ) );

// ---------------------------------------------------------------- Repeater sanitization
$schema = array(
	array( 'name' => 'title', 'type' => 'text' ),
	array( 'name' => 'description', 'type' => 'textarea' ),
	array( 'name' => 'icon', 'type' => 'select', 'choices' => array( 'check' => 'Check', 'star' => 'Star' ), 'default' => 'check' ),
);

$nested_schema = array(
	array( 'name' => 'name', 'type' => 'text' ),
	array( 'name' => 'price', 'type' => 'text' ),
	array( 'name' => 'image', 'type' => 'image' ),
	array( 'name' => 'features', 'type' => 'repeater', 'item_fields' => array(
		array( 'name' => 'text', 'type' => 'text' ),
	) ),
	array( 'name' => 'cta_label', 'type' => 'text' ),
);

// Simple repeater + empty-row dropping + reindexing.
$in = array(
	'title' => 'x',
	'items' => array(
		array( 'title' => 'A', 'description' => 'a', 'icon' => 'star' ),
		array( 'title' => '', 'description' => '', 'icon' => 'check' ),       // dropped (empty)
		array( 'title' => 'B', 'description' => 'b', 'icon' => 'check' ),
	),
);
// nvd_sanitize_fields takes flat schema incl repeater field; test repeater directly via a wrapper.
$rep = array( array( 'name' => 'items', 'type' => 'repeater', 'item_fields' => $schema ) );
$out = nvd_sanitize_fields( $rep, $in );
nvd_test( 'empty repeater row dropped', 2 === count( $out['items'] ) );
nvd_test( 'repeater reindexed 0..n', isset( $out['items'][0], $out['items'][1] ) && ! isset( $out['items'][2] ) );
nvd_test( 'repeater order preserved', nvd_eq( $out['items'][0]['title'], 'A' ) && nvd_eq( $out['items'][1]['title'], 'B' ) );

// Nested repeater (pricing features) association + order.
$nested_in = array(
	'packages' => array(
		// Simulate post-reorder DOM order: package B first, with its own features; renumbered by JS + PHP.
		array( 'name' => 'B', 'price' => '2', 'image' => '0', 'features' => array( array( 'text' => 'b1' ), array( 'text' => 'b2' ) ), 'cta_label' => 'Buy B' ),
		array( 'name' => 'A', 'price' => '1', 'image' => '5', 'features' => array( array( 'text' => 'a1' ) ), 'cta_label' => 'Buy A' ),
		array( 'name' => '', 'price' => '', 'image' => '0', 'features' => array( array( 'text' => '' ) ), 'cta_label' => '' ), // dropped
	),
);
$nested_rep = array( array( 'name' => 'packages', 'type' => 'repeater', 'item_fields' => $nested_schema ) );
$nested_out = nvd_sanitize_fields( $nested_rep, $nested_in );
$pkgs = $nested_out['packages'];
nvd_test( 'nested: empty package dropped', 2 === count( $pkgs ) );
nvd_test( 'nested: reorder persisted (B first)', nvd_eq( $pkgs[0]['name'], 'B' ) && nvd_eq( $pkgs[1]['name'], 'A' ) );
nvd_test( 'nested: features stay with package', 2 === count( $pkgs[0]['features'] ) && nvd_eq( $pkgs[0]['features'][0]['text'], 'b1' ) && 1 === count( $pkgs[1]['features'] ) && nvd_eq( $pkgs[1]['features'][0]['text'], 'a1' ) );
nvd_test( 'nested: feature empty rows dropped', nvd_eq( $pkgs[0]['features'], array( array( 'text' => 'b1' ), array( 'text' => 'b2' ) ) ) );
nvd_test( 'nested: image=0 not counted but package kept by name', 2 === count( $pkgs ) );
nvd_test( 'nested: image absint preserved', nvd_eq( $pkgs[1]['image'], 5 ) );

// Reorder persistence round-trip (server side): swap order then sanitize.
$original = array( array( 'title' => 'first', 'description' => '1', 'icon' => 'check' ), array( 'title' => 'second', 'description' => '2', 'icon' => 'star' ) );
$swapped  = array_reverse( $original ); // what reordered+renumbered form would submit
$rt       = nvd_sanitize_fields( $rep, array( 'items' => $swapped ) );
nvd_test( 'reorder round-trip persists order', nvd_eq( $rt['items'][0]['title'], 'second' ) && nvd_eq( $rt['items'][1]['title'], 'first' ) );
nvd_test( 'reorder preserves field values', nvd_eq( $rt['items'][0]['description'], '2' ) && nvd_eq( $rt['items'][1]['description'], '1' ) );

// Empty handling.
$empty = nvd_sanitize_fields( $nested_rep, array( 'packages' => array() ) );
nvd_test( 'empty repeater -> empty array', nvd_eq( $empty['packages'], array() ) );
nvd_test( 'missing key -> empty', nvd_eq( nvd_sanitize_fields( $rep, array() )['items'], array() ) );
nvd_test( 'scalar empty -> empty string', nvd_eq( nvd_sanitize_scalar( 'text', null, array() ), '' ) );

// ---------------------------------------------------------------- Project type validation
$allowed = array( 'web' => 'Web', 'app' => 'App' );
nvd_test( 'project empty allowed', nvd_is_allowed_project( '', $allowed ) );
nvd_test( 'project known allowed', nvd_is_allowed_project( 'web', $allowed ) );
nvd_test( 'project unknown rejected', ! nvd_is_allowed_project( 'evil', $allowed ) );
nvd_test( 'project no list -> allow sanitized', nvd_is_allowed_project( 'anything', array() ) );

// ---------------------------------------------------------------- Form validation
nvd_test( 'valid quote no errors', nvd_eq( nvd_validate_quote( 'A', 'a@b.test', 'web', $allowed ), array() ) );
nvd_test( 'missing name', in_array( 'name', nvd_validate_quote( ' ', 'a@b.test', '', $allowed ), true ) );
nvd_test( 'invalid email', in_array( 'email', nvd_validate_quote( 'A', 'nope', '', $allowed ), true ) );
nvd_test( 'missing email', in_array( 'email', nvd_validate_quote( 'A', '', '', $allowed ), true ) );
nvd_test( 'unknown project rejected', in_array( 'project', nvd_validate_quote( 'A', 'a@b.test', 'evil', $allowed ), true ) );
nvd_test( 'optional project ok', ! in_array( 'project', nvd_validate_quote( 'A', 'a@b.test', '', $allowed ), true ) );
nvd_test( 'no project list ok', nvd_eq( nvd_validate_quote( 'A', 'a@b.test', 'x', array() ), array() ) );

// ---------------------------------------------------------------- Schema-backed defaults + portability
nvd_test( 'same-origin absolute URL -> relative', nvd_eq( nvd_relative_url( 'https://wordpress.test/about/?x=1#y' ), '/about/?x=1#y' ) );
nvd_test( 'external URL unchanged', nvd_eq( nvd_relative_url( 'https://example.test/x' ), 'https://example.test/x' ) );
nvd_test( 'fragment URL unchanged', nvd_eq( nvd_relative_url( '#quote-form' ), '#quote-form' ) );

$GLOBALS['nvd_test_meta'] = array(
	5 => array(
		'nvd_services' => array(
			'heading' => 'Stored heading',
			'items'   => array( array( 'title' => 'Only title' ) ),
			'legacy'  => 'preserved',
		),
	),
);
$schema_data = nvd_section_data( 5, 'nvd_services' );
nvd_test( 'schema default used when meta missing', nvd_eq( nvd_section_data( 5, 'nvd_statistics' )['heading'], "Sites we've built consistently rank, convert, and hold up under real traffic" ) );
nvd_test( 'stored value wins over schema default', nvd_eq( $schema_data['heading'], 'Stored heading' ) );
nvd_test( 'repeater row inherits item defaults', nvd_eq( $schema_data['items'][0]['icon'], 'sparkles' ) );
nvd_test( 'legacy keys preserved', nvd_eq( $schema_data['legacy'], 'preserved' ) );

$GLOBALS['nvd_test_meta'][5]['nvd_header'] = array( 'cta_url' => 'https://wordpress.test/contact' );
nvd_test( 'section URL values normalized on read', nvd_eq( nvd_section_data( 5, 'nvd_header' )['cta_url'], '/contact' ) );

// ---------------------------------------------------------------- Final hardening
$all_schemas = nvd_section_schemas();
$stats_field = null;
foreach ( $all_schemas['nvd_statistics']['fields'] as $candidate ) {
	if ( 'stats' === ( $candidate['name'] ?? '' ) ) { $stats_field = $candidate; break; }
}
nvd_test( 'statistics schema declares shared cap', is_array( $stats_field ) && NVD_STATS_LIMIT === ( $stats_field['limit'] ?? null ) );
$stats_input = array( 'stats' => array_fill( 0, 6, array( 'value' => '10', 'label' => 'Label', 'icon' => 'check' ) ) );
$stats_clean = nvd_sanitize_fields( array( $stats_field ), $stats_input );
nvd_test( 'statistics backend cap matches frontend', NVD_STATS_LIMIT === count( $stats_clean['stats'] ) );

nvd_test( 'currency uppercase normalized', nvd_eq( nvd_normalize_currency( 'eur' ), 'EUR' ) );
nvd_test( 'currency invalid falls back', nvd_eq( nvd_normalize_currency( 'dollars' ), 'USD' ) );
nvd_test( 'currency sanitizer agrees', nvd_eq( nvd_sanitize_scalar( 'currency', 'gbp', array() ), 'GBP' ) );

nvd_test( 'featured package explicit on', nvd_is_featured_package( '1' ) );
nvd_test( 'featured package positional value ignored', ! nvd_is_featured_package( '' ) );

nvd_test( 'footer menu is authoritative', nvd_eq( nvd_footer_link_source( true, array( array( 'label' => 'Legacy' ) ) ), 'menu' ) );
nvd_test( 'footer fallback only without menu', nvd_eq( nvd_footer_link_source( false, array( array( 'label' => 'Legacy' ) ) ), 'fallback' ) );
nvd_test( 'footer empty when no menu or fallback', nvd_eq( nvd_footer_link_source( false, array() ), 'none' ) );

nvd_test( 'custom logo id requires valid image', 8 === nvd_custom_logo_id( 8, true ) && 0 === nvd_custom_logo_id( 8, false ) );

nvd_test( 'repeater add allowed below limit', nvd_can_add_repeater_row( 3, NVD_STATS_LIMIT ) );
nvd_test( 'repeater add blocked at limit', ! nvd_can_add_repeater_row( NVD_STATS_LIMIT, NVD_STATS_LIMIT ) );

$GLOBALS['nvd_test_options']['page_on_front'] = 5;
$GLOBALS['nvd_test_meta'][5]['nvd_hero'] = array(
	'form_name_required_message' => 'Custom name message',
	'form_success_message'       => 'Custom success message',
);
$form_messages = nvd_form_messages();
nvd_test( 'form messages sourced from schema', nvd_eq( $form_messages['name_required'], 'Custom name message' ) && nvd_eq( $form_messages['success'], 'Custom success message' ) );
nvd_test( 'form messages retain complete key set', isset( $form_messages['email_invalid'], $form_messages['phone_invalid'], $form_messages['project_invalid'], $form_messages['budget_invalid'], $form_messages['general_invalid'], $form_messages['nonce_expired'], $form_messages['pending'], $form_messages['sending'] ) );

// ---------------------------------------------------------------- Summary
echo "\n";
printf( "Passed: %d  Failed: %d\n", $GLOBALS['nvd_tests']['pass'], $GLOBALS['nvd_tests']['fail'] );
if ( ! empty( $GLOBALS['nvd_tests']['failures'] ) ) {
	echo "Failures:\n - " . implode( "\n - ", $GLOBALS['nvd_tests']['failures'] ) . "\n";
}
exit( $GLOBALS['nvd_tests']['fail'] > 0 ? 1 : 0 );
