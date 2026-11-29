<?php
/**
 * Reusable security-card. Thin wrapper around feature-card with scoped class.
 * @package NovaldyCustom
 * @var array $args
 */
declare(strict_types=1);
if ( ! defined( 'ABSPATH' ) ) { exit; }
$args['class'] = trim( 'nvd-security-card ' . ( $args['class'] ?? '' ) );
nvd_component( 'feature-card', $args );
