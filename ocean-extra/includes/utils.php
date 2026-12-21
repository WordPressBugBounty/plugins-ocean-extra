<?php
/**
 * Ocean Extra: Utils
 *
 * @package OceanWP WordPress theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if (!function_exists('oe_get_page_by_title')) {
    /**
	 * Get Page by title.
	 */
	function oe_get_page_by_title( $page_title, $output = OBJECT, $post_type = 'page' ) {

		$query = new WP_Query(
			array(
				'post_type'              => $post_type,
				'title'                  => $page_title,
				'post_status'            => 'all',
				'posts_per_page'         => 1,
				'no_found_rows'          => true,
				'ignore_sticky_posts'    => true,
				'update_post_term_cache' => false,
				'update_post_meta_cache' => false,
				'orderby'                => 'date',
				'order'                  => 'ASC',
			)
		);

		if ( ! empty( $query->post ) ) {
			$_post = $query->post;

			if ( ARRAY_A === $output ) {
				return $_post->to_array();
			} elseif ( ARRAY_N === $output ) {
				return array_values( $_post->to_array() );
			}

			return $_post;
		}

		return null;
	}
}

if (! function_exists('oe_get_remote')) {

    function oe_get_remote( $url ) {

        // Get data
        $response = wp_remote_get( $url );

        // Check for errors
        if ( is_wp_error( $response ) or ( wp_remote_retrieve_response_code( $response ) != 200 ) ) {
            return false;
        }

        // Get remote body val
        $body = wp_remote_retrieve_body( $response );

        // Return data
        if ( ! empty( $body ) ) {
            return $body;
        } else {
            return false;
        }
    }
}

if ( ! function_exists( 'oe_widget_html_is_trusted' ) ) {
	/**
	 * Whether an HTML field of a widget instance may be printed as saved, without wp_kses_post().
	 *
	 * The widget's update() stores in $flag whether the user who saved it had unfiltered_html
	 * (the field itself is filtered on save otherwise). Only true is trusted. An instance saved
	 * before the flag existed is trusted only when oe_widget_legacy_html_is_trusted() says so.
	 *
	 * @param mixed  $instance Widget instance.
	 * @param string $flag     Key of the flag in the instance.
	 * @return bool
	 * @since 2.7.0
	 */
	function oe_widget_html_is_trusted( $instance, $flag ) {
		if ( is_array( $instance ) && array_key_exists( $flag, $instance ) ) {
			return true === $instance[ $flag ];
		}

		return oe_widget_legacy_html_is_trusted();
	}
}

if ( ! function_exists( 'oe_widget_legacy_html_is_trusted' ) ) {
	/**
	 * Whether widget HTML saved before the unfiltered_html flag existed may be printed as saved.
	 *
	 * Yes by default, so existing sites look exactly as before the update. New saves by users
	 * without unfiltered_html are filtered in update() whatever this returns. Sites where someone
	 * who can edit widgets lacks unfiltered_html (multisite, DISALLOW_UNFILTERED_HTML, a WooCommerce
	 * Shop Manager) can return false from the filter to run old text through wp_kses_post() until
	 * the widget is saved again.
	 *
	 * @return bool
	 * @since 2.7.0
	 */
	function oe_widget_legacy_html_is_trusted() {
		/**
		 * Filters whether widget HTML saved before Ocean Extra recorded the saver's
		 * unfiltered_html capability is printed without wp_kses_post().
		 *
		 * @param bool $trusted Whether it is trusted. Default true.
		 */
		return true === apply_filters( 'ocean_extra_trust_legacy_widget_html', true );
	}
}
