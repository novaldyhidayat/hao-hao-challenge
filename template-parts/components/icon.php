<?php
/**
 * Reusable icon. Args: name, class, title.
 * @package NovaldyCustom
 * @var array $args
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$name  = isset( $args['name'] ) ? (string) $args['name'] : 'sparkles';
$class = isset( $args['class'] ) ? (string) $args['class'] : '';
$title = isset( $args['title'] ) ? (string) $args['title'] : '';

nvd_icon_out( $name, $class, $title );
