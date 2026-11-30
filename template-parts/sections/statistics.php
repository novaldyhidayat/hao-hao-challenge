<?php
/**
 * SECTION 9 — Performance statistics. Two-column; 2x2 stat grid. Four stats.
 * @package NovaldyCustom
 * @var array $args
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id = (int) ( $args['post_id'] ?? 0 );
$d       = $post_id > 0 ? nvd_section_data( $post_id, 'nvd_statistics' ) : array();

$heading = nvd_row_string( $d, 'heading' );
$desc    = nvd_row_string( $d, 'description' );
$trust   = isset( $d['trust'] ) && is_array( $d['trust'] ) ? $d['trust'] : array();
$stats   = isset( $d['stats'] ) && is_array( $d['stats'] ) ? $d['stats'] : array();

// Never render more than four panels (2x2); do not fabricate extras.
$stats = array_slice( $stats, 0, 4 );
?>
<section id="metrics" class="nvd-section nvd-section--statistics" aria-labelledby="nvd-statistics-heading" tabindex="-1">
	<div class="nvd-container nvd-statistics__inner">

		<div class="nvd-statistics__copy">
			<?php nvd_component( 'section-heading', array( 'id' => 'nvd-statistics-heading', 'heading' => $heading, 'subheading' => $desc, 'align' => 'left' ) ); ?>

			<?php if ( ! empty( $trust ) ) : ?>
				<ul class="nvd-statistics__trust">
					<?php foreach ( $trust as $t ) :
						if ( ! is_array( $t ) ) { continue; }
						$text = nvd_row_string( $t, 'text' );
						if ( '' === $text ) { continue; }
						?>
						<li class="nvd-statistics__trust-item"><span class="nvd-check"><?php nvd_icon_out( 'check' ); ?></span><span><?php echo esc_html( $text ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $stats ) ) : ?>
			<div class="nvd-statistics__grid">
				<?php foreach ( $stats as $s ) :
					if ( ! is_array( $s ) ) { continue; }
					nvd_component( 'statistic-card', array(
						'icon'  => nvd_row_string( $s, 'icon', 'trending-up' ),
						'value' => nvd_row_string( $s, 'value' ),
						'label' => nvd_row_string( $s, 'label' ),
					) );
				endforeach; ?>
			</div>
		<?php endif; ?>

	</div>
</section>
