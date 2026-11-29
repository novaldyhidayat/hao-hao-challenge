<?php
/**
 * Decorative cyber/HUD atmosphere. Pure CSS layers, no raster backdrop.
 * Args: variant (hero|section). Output is decorative only.
 *
 * @package NovaldyCustom
 * @var array $args
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$variant = isset( $args['variant'] ) && 'section' === $args['variant'] ? 'section' : 'hero';
?>
<div class="nvd-atmosphere nvd-atmosphere--<?php echo esc_attr( $variant ); ?>" aria-hidden="true">
	<span class="nvd-atmosphere__glow nvd-atmosphere__glow--green"></span>
	<span class="nvd-atmosphere__glow nvd-atmosphere__glow--cyan"></span>
	<span class="nvd-atmosphere__scanlines"></span>
	<span class="nvd-atmosphere__grid"></span>
	<span class="nvd-atmosphere__particle nvd-atmosphere__particle--a"></span>
	<span class="nvd-atmosphere__particle nvd-atmosphere__particle--b"></span>
	<span class="nvd-atmosphere__particle nvd-atmosphere__particle--c"></span>
	<span class="nvd-atmosphere__bracket nvd-atmosphere__bracket--tl"></span>
	<span class="nvd-atmosphere__bracket nvd-atmosphere__bracket--tr"></span>
	<span class="nvd-atmosphere__bracket nvd-atmosphere__bracket--bl"></span>
	<span class="nvd-atmosphere__bracket nvd-atmosphere__bracket--br"></span>
	<span class="nvd-atmosphere__hud nvd-atmosphere__hud--top">SYS // 01 — ONLINE</span>
	<span class="nvd-atmosphere__hud nvd-atmosphere__hud--bottom">BUILD · SHIP · GROW</span>
</div>
