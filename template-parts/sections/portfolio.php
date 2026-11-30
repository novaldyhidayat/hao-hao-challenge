<?php
/**
 * SECTION 7 — Portfolio / project showcase. Horizontal carousel, five visible.
 * Native buttons; JS enhances. Graceful no-JS fallback (scrollable row).
 * @package NovaldyCustom
 * @var array $args
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id = (int) ( $args['post_id'] ?? 0 );
$d       = $post_id > 0 ? nvd_section_data( $post_id, 'nvd_portfolio' ) : array();

$heading = nvd_row_string( $d, 'heading' );
$sub     = nvd_row_string( $d, 'subheading' );
$items   = isset( $d['items'] ) && is_array( $d['items'] ) ? $d['items'] : array();
$prev    = nvd_row_string( $d, 'prev_label', __( 'Previous projects', 'novaldy-custom' ) );
$next    = nvd_row_string( $d, 'next_label', __( 'Next projects', 'novaldy-custom' ) );

// Performance: do not render an unbounded dataset. Show initial window; rest revealed by carousel.
$visible = 5;
$total   = count( $items );
?>
<section id="work" class="nvd-section nvd-section--portfolio page-section" aria-labelledby="nvd-portfolio-heading" tabindex="-1">
	<div class="nvd-container">

		<div class="nvd-portfolio__bar">
			<?php nvd_component( 'section-heading', array( 'id' => 'nvd-portfolio-heading', 'heading' => $heading, 'subheading' => $sub, 'align' => 'left' ) ); ?>

			<?php if ( $total > 0 ) : ?>
				<div class="nvd-portfolio__nav">
					<button type="button" class="nvd-portfolio__arrow nvd-portfolio__arrow--prev" data-nvd-prev aria-label="<?php echo esc_attr( $prev ); ?>"><?php nvd_icon_out( 'arrow-left' ); ?></button>
					<button type="button" class="nvd-portfolio__arrow nvd-portfolio__arrow--next" data-nvd-next aria-label="<?php echo esc_attr( $next ); ?>"><?php nvd_icon_out( 'arrow-right' ); ?></button>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $items ) ) : ?>
			<div class="nvd-carousel" data-nvd-carousel data-visible="<?php echo esc_attr( (string) $visible ); ?>">
				<ul class="nvd-carousel__track" data-nvd-track tabindex="0" role="list" aria-label="<?php esc_attr_e( 'Project carousel — use the left and right arrow keys to browse', 'novaldy-custom' ); ?>">
					<?php foreach ( $items as $item ) :
						if ( ! is_array( $item ) ) { continue; }
						echo '<li class="nvd-carousel__slide" role="listitem">';
						nvd_component( 'portfolio-card', array(
							'image_id'     => absint( $item['image'] ?? 0 ),
							'alt'          => nvd_row_string( $item, 'alt' ),
							'title'        => nvd_row_string( $item, 'title' ),
							'description'  => nvd_row_string( $item, 'description' ),
						'category'     => nvd_row_string( $item, 'category' ),
							'metric_label' => nvd_row_string( $item, 'metric_label' ),
							'metric_value' => nvd_row_string( $item, 'metric_value' ),
							'url'          => nvd_row_string( $item, 'url' ),
						) );
						echo '</li>';
					endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

	</div>
</section>
