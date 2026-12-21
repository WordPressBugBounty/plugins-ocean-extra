<?php
/**
 * OceanWP Post settings functions
 *
 * @package Ocean_Extra
 * @category Core
 * @author OceanWP
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
* Sanitize function for integer
*/
function ops_sanitize_absint( $value ) {
	return $value && is_numeric( $value ) ? absint( $value ) : '';
}


/**
* Sanitize function for decimal
*/
function ops_sanitize_decimal( $value ) {
	if (is_numeric($value)) {
		return round((float) $value, 2);
	} else {
		return '';
	}
}

/**
 * Sanitize a CSS length for post meta: a number, decimals included, with an optional unit.
 *
 * The block editor sends a number (its unit is saved in a separate meta). The classic
 * editor's text fields take the unit too (`14px`, `1.2em`, `1.8`, `0.5px`).
 * Anything else is dropped, since the value is printed in CSS.
 *
 * @since 2.7.0
 *
 * @param mixed $value Raw meta value.
 * @return string The length, or an empty string.
 */
function ops_sanitize_css_length( $value ) {
	if ( is_int( $value ) || is_float( $value ) ) {
		$value = (string) $value;
	}
	if ( ! is_string( $value ) ) {
		return '';
	}

	$value = strtolower( trim( $value ) );

	return preg_match( '/^-?(?:\d+(?:\.\d+)?|\.\d+)(?:px|em|rem|%|pt)?$/', $value ) ? $value : '';
}

/**
 * Sanitize a CSS unit for post meta: one of the units the block editor's unit picker offers.
 *
 * sanitize_key() removed the % sign, so a % unit was saved empty and printed as px.
 *
 * @since 2.7.0
 *
 * @param mixed $value Raw meta value.
 * @return string The unit, or an empty string.
 */
function ops_sanitize_css_unit( $value ) {
	if ( ! is_string( $value ) ) {
		return '';
	}

	$value = strtolower( trim( $value ) );

	return in_array( $value, array( 'px', 'em', 'rem', '%', 'pt' ), true ) ? $value : '';
}

/**
 * Sanitize a hexadecimal color for post meta.
 *
 * @param mixed $value Raw meta value.
 * @return string
 */
function ops_sanitize_hex_color( $value ) {
	if ( ! is_string( $value ) ) {
		return '';
	}

	$color = sanitize_hex_color( $value );

	return is_string( $color ) ? $color : '';
}

/**
* Sanitize function for array
*/
function ops_sanitize_array($meta_value) {
	if (!is_array($meta_value)) {
		return array();
	}

	foreach ($meta_value as $key => $value) {
		$meta_value[$key] = wp_kses_post($value);
	}

	return $meta_value;
}
