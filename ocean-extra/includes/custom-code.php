<?php
/**
 * Custom Code Customizer Options
 *
 * @package OceanWP WordPress theme
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'OceanWP_Custom_Code_Customizer' ) ) :

	/**
	 * Custom CSS / JS Customizer Class
	 */
	class OceanWP_Custom_Code_Customizer {

		/**
		 * Setup class.
		 *
		 * @since 1.0
		 */
		public function __construct() {

			add_action( 'customize_register', array( $this, 'customizer_options' ) );
			add_action( 'wp_enqueue_scripts', array( $this, 'output_custom_js' ), 9999 );

		}

		/**
		 * Customizer options
		 *
		 * @since 1.0.0
		 *
		 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
		 */
		public function customizer_options( $wp_customize ) {

			$section = 'ocean_custom_code_panel';
			$wp_customize->add_section(
				$section,
				array(
					'title'    => esc_html__( 'Custom CSS/JS', 'ocean-extra' ),
					'priority' => 18,
				)
			);

			/**
			 * Filters the capability a user needs, on top of edit_theme_options, to edit the
			 * Custom JS. JavaScript runs on every page, so like core's Additional CSS it needs
			 * unfiltered_html by default. Return another capability to grant access on purpose
			 * (for example to multisite site administrators or Shop Managers).
			 *
			 * @param string $capability Capability name. Default 'unfiltered_html'.
			 * @since 2.7.0
			 */
			$js_capability = apply_filters( 'ocean_custom_js_capability', 'unfiltered_html' );
			if ( ! is_string( $js_capability ) || '' === $js_capability ) {
				$js_capability = 'unfiltered_html';
			}

			/**
			 * Custom JS
			 */
			$wp_customize->add_setting(
				'ocean_custom_js',
				array(
					'transport'         => 'postMessage',
					'capability'        => current_user_can( $js_capability ) ? 'edit_theme_options' : 'do_not_allow',
					'sanitize_callback' => false,
				)
			);

			$wp_customize->add_control(
				new WP_Customize_Code_Editor_Control(
					$wp_customize,
					'ocean_custom_js',
					array(
						'label'       => esc_html__( 'Custom JS', 'ocean-extra' ),
						'description' => esc_html__( 'You need to reload to see the changes. No need to add the <script> tags.', 'ocean-extra' ),
						'code_type'   => 'text/javascript',
						'input_attrs' => array(
							'aria-describedby' => 'editor-keyboard-trap-help-1 editor-keyboard-trap-help-2 editor-keyboard-trap-help-3 editor-keyboard-trap-help-4',
						),
						'section'     => $section,
						'settings'    => 'ocean_custom_js',
						'priority'    => 10,
					)
				)
			);

		}

		/**
		 * Outputs the custom JS
		 *
		 * @since 1.0.0
		 *
		 * @param string $output Custom JS output.
		 */
		public function output_custom_js() {

			$js = get_theme_mod( 'ocean_custom_js', false );
			if ( $js ) {
				// $output .= $js;
				wp_add_inline_script( 'oceanwp-main', $js );
			}
			// return $output;

		}

	}

endif;

return new OceanWP_Custom_Code_Customizer();
