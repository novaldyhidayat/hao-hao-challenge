<?php
/**
 * SECTION 8 — Data and payment security. Six green-bordered cards.
 * @package NovaldyCustom
 * @var array $args
 */
declare(strict_types=1);
if ( ! defined( 'ABSPATH' ) ) { exit; }

$post_id = (int) ( $args['post_id'] ?? 0 );
$d = $post_id > 0 ? nvd_section_data( $post_id, 'nvd_security' ) : array();
$items = isset( $d['items'] ) && is_array( $d['items'] ) ? $d['items'] : array();
$heading = nvd_row_string( $d, 'heading' );
$sub = nvd_row_string( $d, 'subheading' );
?>
<section id="security" class="nvd-section nvd-section--security" aria-labelledby="nvd-security-heading" tabindex="-1">
	<div class="nvd-container">
		<?php nvd_component( 'section-heading', array( 'id' => 'nvd-security-heading', 'heading' => $heading, 'subheading' => $sub ) ); ?>
		<?php if ( ! empty( $items ) ) : ?>
			<div class="nvd-grid nvd-grid--6 nvd-security__grid">
				<?php foreach ( $items as $item ) :
					if ( ! is_array( $item ) ) { continue; }
					nvd_component( 'security-card', array(
						'tag' => 'article',
						'title' => nvd_row_string( $item, 'title' ),
						'description' => nvd_row_string( $item, 'description' ),
						'icon' => nvd_row_string( $item, 'icon', 'shield' ),
					) );
				endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
