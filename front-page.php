<?php
/**
 * Homepage. Renders the ten sections in the exact reference order.
 * All content is read from structured Homepage meta (editable in the
 * Homepage editor). No hardcoded business content.
 *
 * @package NovaldyCustom
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$nvd_post_id = get_the_ID();
$nvd_post_id = is_int( $nvd_post_id ) ? $nvd_post_id : nvd_homepage_id();
?>

<div class="nvd-homepage">

	<?php nvd_render( 'template-parts/sections/hero', array( 'post_id' => $nvd_post_id ) ); ?>

	<?php nvd_render( 'template-parts/sections/services', array( 'post_id' => $nvd_post_id ) ); ?>

	<?php nvd_render( 'template-parts/sections/process', array( 'post_id' => $nvd_post_id ) ); ?>

	<?php nvd_render( 'template-parts/sections/advantages', array( 'post_id' => $nvd_post_id ) ); ?>

	<?php nvd_render( 'template-parts/sections/pricing', array( 'post_id' => $nvd_post_id ) ); ?>

	<?php nvd_render( 'template-parts/sections/portfolio', array( 'post_id' => $nvd_post_id ) ); ?>

	<?php nvd_render( 'template-parts/sections/security', array( 'post_id' => $nvd_post_id ) ); ?>

	<?php nvd_render( 'template-parts/sections/statistics', array( 'post_id' => $nvd_post_id ) ); ?>

	<?php nvd_render( 'template-parts/sections/contact', array( 'post_id' => $nvd_post_id ) ); ?>

</div>

<?php
get_footer();
