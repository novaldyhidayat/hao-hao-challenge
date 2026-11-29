<?php
/**
 * Original lightweight SVG illustrations for the two package cards.
 * Fixed markup from a small allowlist; no external or copyrighted assets.
 *
 * @package NovaldyCustom
 * @var array $args
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$variant = isset( $args['variant'] ) ? (string) $args['variant'] : '';

if ( 'layers' === $variant ) :
	?>
	<svg class="nvd-illus nvd-illus--layers" viewBox="0 0 320 220" role="presentation" aria-hidden="true" focusable="false">
		<g class="nvd-illus__grid" stroke="rgba(99,238,111,0.14)" stroke-width="1">
			<path d="M18 28h284M18 74h284M18 120h284M18 166h284M18 202h284" />
			<path d="M40 18v184M100 18v184M160 18v184M220 18v184M280 18v184" />
		</g>
		<g fill="#071811" stroke="#61e85b" stroke-width="1.5" stroke-linejoin="round">
			<path d="M64 148 160 116l96 32-96 33z" />
			<path d="M64 118 160 86l96 32-96 33z" />
			<path d="M64 88 160 56l96 32-96 33z" opacity="0.92" />
			<path d="M64 58 160 26l96 32-96 33z" opacity="0.8" />
		</g>
		<g fill="#78ff71">
			<circle cx="160" cy="26" r="3" /><circle cx="160" cy="56" r="3" />
			<circle cx="160" cy="86" r="3" /><circle cx="160" cy="116" r="3" />
		</g>
		<g stroke="#47d9e8" stroke-width="1.5" opacity="0.8">
			<path d="M64 148v-90M256 58v90" />
		</g>
		<g fill="#47d9e8"><circle cx="64" cy="58" r="2.5" /><circle cx="256" cy="148" r="2.5" /></g>
	</svg>
<?php elseif ( 'growth' === $variant ) : ?>
	<svg class="nvd-illus nvd-illus--growth" viewBox="0 0 320 220" role="presentation" aria-hidden="true" focusable="false">
		<g class="nvd-illus__grid" stroke="rgba(99,238,111,0.14)" stroke-width="1">
			<path d="M18 42h284M18 88h284M18 134h284M18 180h284" />
			<path d="M46 24v172M104 24v172M162 24v172M220 24v172M278 24v172" />
		</g>
		<g fill="#071811" stroke="#61e85b" stroke-width="1.5">
			<rect x="42" y="134" width="32" height="46" rx="2" />
			<rect x="100" y="110" width="32" height="70" rx="2" />
			<rect x="158" y="82" width="32" height="98" rx="2" />
			<rect x="216" y="52" width="32" height="128" rx="2" stroke="#47d9e8" />
		</g>
		<g fill="#61e85b" opacity="0.75">
			<rect x="48" y="140" width="20" height="34" rx="1" />
			<rect x="106" y="116" width="20" height="58" rx="1" />
			<rect x="164" y="88" width="20" height="86" rx="1" />
		</g>
		<g fill="#47d9e8" opacity="0.75"><rect x="222" y="58" width="20" height="116" rx="1" /></g>
		<path d="M58 122 116 96 174 64 232 34" fill="none" stroke="#78ff71" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
		<path d="M232 34l-13 2 7 8" fill="none" stroke="#78ff71" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
		<g fill="#47d9e8"><circle cx="58" cy="122" r="3" /><circle cx="116" cy="96" r="3" /><circle cx="174" cy="64" r="3" /></g>
	</svg>
<?php endif; ?>
