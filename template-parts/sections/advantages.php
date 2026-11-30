<?php
/**
 * SECTION 5 — Business advantages. One large bordered panel, six items.
 * @package NovaldyCustom
 * @var array $args
 */
declare(strict_types=1);
if ( ! defined( 'ABSPATH' ) ) { exit; }

$post_id = (int) ( $args['post_id'] ?? 0 );
$d = $post_id > 0 ? nvd_section_data( $post_id, 'nvd_advantages' ) : array();
$items = isset( $d['items'] ) && is_array( $d['items'] ) ? $d['items'] : array();
$heading = nvd_row_string( $d, 'heading' );
$sub = nvd_row_string( $d, 'subheading' );
?>
<section id="why-us" class="nvd-section nvd-section--advantages page-section" aria-labelledby="nvd-advantages-heading" tabindex="-1">
	<div class="nvd-container">
		<?php nvd_component( 'section-heading', array( 'id' => 'nvd-advantages-heading', 'heading' => $heading, 'subheading' => $sub ) ); ?>
		<?php if ( ! empty( $items ) ) : ?>
			<div class="nvd-panel nvd-advantages__panel">
				<div class="nvd-grid nvd-grid--3 nvd-advantages__grid">
					<?php foreach ( $items as $item ) :
						if ( ! is_array( $item ) ) { continue; }
						nvd_component( 'benefit-card', array(
							'tag' => 'article',
							'title' => nvd_row_string( $item, 'title' ),
							'description' => nvd_row_string( $item, 'description' ),
							'icon' => nvd_row_string( $item, 'icon', 'sparkles' ),
						) );
					endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
