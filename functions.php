<?php
/**
 * Novaldy Custom theme bootstrap.
 *
 * Single entry point. All concerns are delegated to focused modules in inc/.
 *
 * @package NovaldyCustom
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NVD_THEME_VERSION', '1.0.0' );
define( 'NVD_THEME_DIR', get_template_directory() );
define( 'NVD_THEME_URI', get_template_directory_uri() );
define( 'NVD_META_PREFIX', 'nvd_' );

// Core setup.
require_once NVD_THEME_DIR . '/inc/theme-setup.php';
// Asset pipeline.
require_once NVD_THEME_DIR . '/inc/enqueue.php';
// Global theme settings (Appearance > Customize). Global only, never page content.
require_once NVD_THEME_DIR . '/inc/customizer.php';
// Reusable rendering API + escaping helpers.
require_once NVD_THEME_DIR . '/inc/render.php';
// Homepage meta-boxes (page-specific content, editable on Pages > Homepage).
require_once NVD_THEME_DIR . '/inc/meta-boxes.php';
// Quote form processing (nonce, validation, sanitization, storage, notification).
require_once NVD_THEME_DIR . '/inc/form.php';
// Machine-readable homepage data (JSON-LD).
require_once NVD_THEME_DIR . '/inc/structured-data.php';
// Front-page SEO title/description/favicon (homepage meta with core fallback).
require_once NVD_THEME_DIR . '/inc/site-meta.php';
// Misc helpers.
require_once NVD_THEME_DIR . '/inc/helpers.php';
