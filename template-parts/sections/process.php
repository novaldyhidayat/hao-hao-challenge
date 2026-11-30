<?php
/**
 * SECTION 4 — From first message to live site. Five process cards.
 * @package NovaldyCustom
 * @var array $args
 */
declare(strict_types=1);
if ( ! defined( 'ABSPATH' ) ) { exit; }

$post_id = (int) ( $args['post_id'] ?? 0 );
$d = $post_id > 0 ? nvd_section_data( $post_id, 'nvd_process' ) : array();
$items = isset( $d['items'] ) && is_array( $d['items'] ) ? $d['items'] : array();
$heading = nvd_row_string( $d, 'heading' );
$sub = nvd_row_string( $d, 'subheading' );
?>
<section id="process" class="nvd-section nvd-section--process page-section" aria-labelledby="nvd-process-heading" tabindex="-1">
	<div class="nvd-container">
		<?php nvd_component( 'section-heading', array( 'id' => 'nvd-process-heading', 'heading' => $heading, 'subheading' => $sub ) ); ?>
		<?php if ( ! empty( $items ) ) : ?>
			<div class="nvd-grid nvd-grid--5 nvd-process__grid">
				<?php $i = 0; foreach ( $items as $item ) :
					if ( ! is_array( $item ) ) { continue; }
					$i++;
					nvd_component( 'process-card', array(
						'tag' => 'article',
						'number' => str_pad( (string) $i, 2, '0', STR_PAD_LEFT ),
						'title' => nvd_row_string( $item, 'title' ),
						'description' => nvd_row_string( $item, 'description' ),
						'icon' => nvd_row_string( $item, 'icon', 'sparkles' ),
					) );
				endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
