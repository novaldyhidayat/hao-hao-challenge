<?php
/**
 * SECTION 3 — End-to-end builds. Six service cards.
 * @package NovaldyCustom
 * @var array $args
 */
declare(strict_types=1);
if ( ! defined( 'ABSPATH' ) ) { exit; }

$post_id = (int) ( $args['post_id'] ?? 0 );
$d = $post_id > 0 ? nvd_section_data( $post_id, 'nvd_services' ) : array();
$items = isset( $d['items'] ) && is_array( $d['items'] ) ? $d['items'] : array();
$heading = nvd_row_string( $d, 'heading' );
$sub = nvd_row_string( $d, 'subheading' );
?>
<section id="services" class="nvd-section nvd-section--services page-section" aria-labelledby="nvd-services-heading" tabindex="-1">
	<div class="nvd-container">
		<?php nvd_component( 'section-heading', array( 'id' => 'nvd-services-heading', 'heading' => $heading, 'subheading' => $sub ) ); ?>
		<?php if ( ! empty( $items ) ) : ?>
			<div class="nvd-grid nvd-grid--6 nvd-services__grid">
				<?php foreach ( $items as $item ) :
					if ( ! is_array( $item ) ) { continue; }
					nvd_component( 'service-card', array(
						'tag' => 'article',
						'title' => nvd_row_string( $item, 'title' ),
						'description' => nvd_row_string( $item, 'description' ),
						'icon' => nvd_row_string( $item, 'icon', 'sparkles' ),
					) );
				endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
