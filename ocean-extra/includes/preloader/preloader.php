<?php
/**
 * Preloader
 *
 * @package Ocean_Extra
 * @category Core
 * @author OceanWP
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Start Class
class Ocean_Preloader {

	/**
	 * Status
	 */
	public $active = false;

	/**
	 * Type
	 */
	public $type = 'default';

	/**
	 * Icon Type
	 */
	public $icon_type = 'css';

	/**
	 * Icon
	 */
	public $icon = 'roller';

	/**
	 * Elementor template id
	 */
	public $template_id = '';

	/**
	 * Initialize
	 */
	public function __construct() {

		$this->preloader_setup();

		$this->active      = get_theme_mod( 'ocean_preloader_enable', false );
		$this->type        = get_theme_mod( 'ocean_preloader_type', 'default' );
		$this->icon_type   = get_theme_mod( 'ocean_preloader_icon_type', 'css' );
		$this->icon        = get_theme_mod( 'ocean_preloader_default_icon', 'roller' );
		$this->template_id = get_theme_mod( 'ocean_preloader_template' );

		if ( $this->active ) {
			add_filter( 'body_class', array( $this, 'preloader_body_class' ) );
			add_action( 'wp_head', array( $this, 'preloader_view' ), 1000 );
			add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
			add_action( 'ocean_preloader', array( $this, 'render_preloader' ) );
		}
	}

	/**
	 * Preloader setup
	 */
	public function preloader_setup() {

		require_once OE_PATH . '/includes/preloader/helper.php';
	}

	public function enqueue_assets() {

		wp_enqueue_style(
			'owp-preloader',
			OE_URL . 'includes/preloader/assets/css/preloader.min.css',
			array(),
			OE_VERSION
		);

		if ( 'default' === $this->type && 'css' === $this->icon_type && $this->icon ) {
			wp_enqueue_style(
				'owp-preloader-icon',
				OE_URL . 'includes/preloader/assets/css/styles/' . $this->icon . '.css',
				array(),
				OE_VERSION
			);
		}

		if ( is_customize_preview() ) {
			wp_enqueue_script(
				'owp-preloader',
				OE_URL . 'includes/preloader/assets/js/preloader.min.js',
				array( 'jquery' ),
				OE_VERSION,
				false
			);

			wp_localize_script(
				'owp-preloader',
				'owpPreloader',
				array(
					'nonce' => wp_create_nonce( 'oceanwp_preloader' ),
				)
			);
		} else {
			wp_enqueue_script(
				'owp-preloader',
				OE_URL . 'includes/preloader/assets/js/preloader.min.js',
				array( 'jquery' ),
				OE_VERSION,
				false
			);

			wp_localize_script(
				'owp-preloader',
				'owpPreloader',
				array(
					'nonce' => wp_create_nonce( 'oceanwp_preloader' ),
				)
			);
		}

		// Check if page is Elementor page.
		$elementor = get_post_meta( $this->template_id, '_elementor_edit_mode', true );

		// Elementor css load
		if ( true === get_theme_mod( 'ocean_preloader_elementor_fouc', true ) && $elementor ) {
			if ( ! class_exists( '\Elementor\Core\Files\CSS\Post' ) ) {
				return;
			}
			$css_file = new \Elementor\Core\Files\CSS\Post( $this->template_id );
			$css_file->enqueue();
		}
	}

	/**
	 * Preloader view
	 */
	public function preloader_body_class( $classes ) {
		$classes[] = 'ocean-preloader--active';

		return $classes;
	}

	/**
	 * Preloader view
	 */
	public function preloader_view() {
		ob_start();
		?>
		<?php // Only the load script removes the preloader: without JavaScript, hide it so the page can be seen. ?>
		<noscript><style>#ocean-preloader { display: none !important; }</style></noscript>
		<div id="ocean-preloader">
			<?php do_action( 'ocean_preloader_before' ); ?>
			<?php do_action( 'ocean_preloader' ); ?>
			<?php do_action( 'ocean_preloader_after' ); ?>
		</div>
		<?php
		$content = ob_get_clean();

		echo $content;
	}

	/**
	 * Allowed HTML for the SVG icon file: shapes, text, gradients, patterns, clip paths,
	 * masks, markers, filters, symbols, style blocks and animations (with the ids that
	 * chain them), without scripts, event handlers, links, foreign content or feImage.
	 * References (href, xlink:href, url()) must point inside the file, which
	 * sanitize_svg() checks after kses.
	 *
	 * @return array
	 */
	public static function svg_allowed_html() {
		$presentation = array(
			'class'                       => true,
			'id'                          => true,
			'style'                       => true,
			'transform'                   => true,
			'fill'                        => true,
			'fill-opacity'                => true,
			'fill-rule'                   => true,
			'clip-rule'                   => true,
			'stroke'                      => true,
			'stroke-width'                => true,
			'stroke-linecap'              => true,
			'stroke-linejoin'             => true,
			'stroke-dasharray'            => true,
			'stroke-dashoffset'           => true,
			'stroke-miterlimit'           => true,
			'stroke-opacity'              => true,
			'opacity'                     => true,
			'display'                     => true,
			'visibility'                  => true,
			'overflow'                    => true,
			'transform-origin'            => true,
			'transform-box'               => true,
			'clip-path'                   => true,
			'mask'                        => true,
			'filter'                      => true,
			'marker'                      => true,
			'marker-start'                => true,
			'marker-mid'                  => true,
			'marker-end'                  => true,
			'color'                       => true,
			'color-interpolation'         => true,
			'color-interpolation-filters' => true,
			'shape-rendering'             => true,
			'text-rendering'              => true,
			'vector-effect'               => true,
			'paint-order'                 => true,
			'pointer-events'              => true,
			'mix-blend-mode'              => true,
			'font-family'                 => true,
			'font-size'                   => true,
			'font-size-adjust'            => true,
			'font-weight'                 => true,
			'font-style'                  => true,
			'font-variant'                => true,
			'font-stretch'                => true,
			'text-anchor'                 => true,
			'text-decoration'             => true,
			'dominant-baseline'           => true,
			'alignment-baseline'          => true,
			'baseline-shift'              => true,
			'letter-spacing'              => true,
			'word-spacing'                => true,
			'writing-mode'                => true,
			'direction'                   => true,
			'unicode-bidi'                => true,
		);

		// id and class too: svg-spinners chain animations with begin="<id>.end".
		$animation = array(
			'id'            => true,
			'class'         => true,
			'href'          => true,
			'xlink:href'    => true,
			'attributename' => true,
			'attributetype' => true,
			'type'          => true,
			'from'          => true,
			'to'            => true,
			'by'            => true,
			'values'        => true,
			'keytimes'      => true,
			'keysplines'    => true,
			'keypoints'     => true,
			'calcmode'      => true,
			'begin'         => true,
			'dur'           => true,
			'end'           => true,
			'min'           => true,
			'max'           => true,
			'restart'       => true,
			'repeatcount'   => true,
			'repeatdur'     => true,
			'fill'          => true,
			'additive'      => true,
			'accumulate'    => true,
			'rotate'        => true,
			'path'          => true,
			'origin'        => true,
		);

		$box = array(
			'x'      => true,
			'y'      => true,
			'width'  => true,
			'height' => true,
		);

		// Every attribute of the filter primitives allowed below (feImage, which loads a file, is not).
		$primitive = array(
			'id'                          => true,
			'class'                       => true,
			'style'                       => true,
			'result'                      => true,
			'in'                          => true,
			'in2'                         => true,
			'color-interpolation-filters' => true,
			'flood-color'                 => true,
			'flood-opacity'               => true,
			'lighting-color'              => true,
			'stddeviation'                => true,
			'edgemode'                    => true,
			'mode'                        => true,
			'type'                        => true,
			'values'                      => true,
			'operator'                    => true,
			'k1'                          => true,
			'k2'                          => true,
			'k3'                          => true,
			'k4'                          => true,
			'dx'                          => true,
			'dy'                          => true,
			'radius'                      => true,
			'basefrequency'               => true,
			'numoctaves'                  => true,
			'seed'                        => true,
			'stitchtiles'                 => true,
			'scale'                       => true,
			'xchannelselector'            => true,
			'ychannelselector'            => true,
			'tablevalues'                 => true,
			'slope'                       => true,
			'intercept'                   => true,
			'amplitude'                   => true,
			'exponent'                    => true,
			'offset'                      => true,
			'order'                       => true,
			'kernelmatrix'                => true,
			'kernelunitlength'            => true,
			'divisor'                     => true,
			'bias'                        => true,
			'targetx'                     => true,
			'targety'                     => true,
			'preservealpha'               => true,
			'surfacescale'                => true,
			'diffuseconstant'             => true,
			'specularconstant'            => true,
			'specularexponent'            => true,
			'azimuth'                     => true,
			'elevation'                   => true,
			'z'                           => true,
			'pointsatx'                   => true,
			'pointsaty'                   => true,
			'pointsatz'                   => true,
			'limitingconeangle'           => true,
		) + $box;

		$text = $presentation + array(
			'x'            => true,
			'y'            => true,
			'dx'           => true,
			'dy'           => true,
			'rotate'       => true,
			'textlength'   => true,
			'lengthadjust' => true,
		);

		$allowed = array(
			'svg'                 => $presentation + $box + array(
				'xmlns'               => true,
				'xmlns:xlink'         => true,
				'viewbox'             => true,
				'preserveaspectratio' => true,
				'version'             => true,
				'role'                => true,
				'aria-hidden'         => true,
				'aria-label'          => true,
				'focusable'           => true,
			),
			'g'                   => $presentation,
			'defs'                => array( 'id' => true ),
			'title'               => array(),
			'desc'                => array(),
			'path'                => $presentation + array(
				'd'          => true,
				'pathlength' => true,
			),
			'circle'              => $presentation + array(
				'cx'         => true,
				'cy'         => true,
				'r'          => true,
				'pathlength' => true,
			),
			'ellipse'             => $presentation + array(
				'cx'         => true,
				'cy'         => true,
				'rx'         => true,
				'ry'         => true,
				'pathlength' => true,
			),
			'rect'                => $presentation + $box + array(
				'rx'         => true,
				'ry'         => true,
				'pathlength' => true,
			),
			'line'                => $presentation + array(
				'x1'         => true,
				'y1'         => true,
				'x2'         => true,
				'y2'         => true,
				'pathlength' => true,
			),
			'polyline'            => $presentation + array(
				'points'     => true,
				'pathlength' => true,
			),
			'polygon'             => $presentation + array(
				'points'     => true,
				'pathlength' => true,
			),
			'text'                => $text,
			'tspan'               => $text,
			'use'                 => $presentation + $box + array(
				'href'       => true,
				'xlink:href' => true,
			),
			'symbol'              => $presentation + $box + array(
				'viewbox'             => true,
				'preserveaspectratio' => true,
			),
			'clippath'            => array(
				'id'            => true,
				'class'         => true,
				'transform'     => true,
				'clippathunits' => true,
			),
			'mask'                => array(
				'id'               => true,
				'class'            => true,
				'maskunits'        => true,
				'maskcontentunits' => true,
			) + $box,
			'pattern'             => array(
				'id'                  => true,
				'class'               => true,
				'href'                => true,
				'xlink:href'          => true,
				'viewbox'             => true,
				'preserveaspectratio' => true,
				'patternunits'        => true,
				'patterncontentunits' => true,
				'patterntransform'    => true,
			) + $box,
			'marker'              => $presentation + array(
				'viewbox'             => true,
				'preserveaspectratio' => true,
				'refx'                => true,
				'refy'                => true,
				'markerwidth'         => true,
				'markerheight'        => true,
				'markerunits'         => true,
				'orient'              => true,
			),
			'filter'              => array(
				'id'                          => true,
				'class'                       => true,
				'style'                       => true,
				'filterunits'                 => true,
				'primitiveunits'              => true,
				'color-interpolation-filters' => true,
			) + $box,
			'feblend'             => $primitive,
			'fecolormatrix'       => $primitive,
			'fecomponenttransfer' => $primitive,
			'fefunca'             => $primitive,
			'fefuncb'             => $primitive,
			'fefuncg'             => $primitive,
			'fefuncr'             => $primitive,
			'fecomposite'         => $primitive,
			'feconvolvematrix'    => $primitive,
			'fediffuselighting'   => $primitive,
			'fedisplacementmap'   => $primitive,
			'fedistantlight'      => $primitive,
			'fedropshadow'        => $primitive,
			'feflood'             => $primitive,
			'fegaussianblur'      => $primitive,
			'femerge'             => $primitive,
			'femergenode'         => $primitive,
			'femorphology'        => $primitive,
			'feoffset'            => $primitive,
			'fepointlight'        => $primitive,
			'fespecularlighting'  => $primitive,
			'fespotlight'         => $primitive,
			'fetile'              => $primitive,
			'feturbulence'        => $primitive,
			'style'               => array(
				'type'  => true,
				'media' => true,
			),
			'lineargradient'      => array(
				'id'                => true,
				'href'              => true,
				'xlink:href'        => true,
				'x1'                => true,
				'y1'                => true,
				'x2'                => true,
				'y2'                => true,
				'gradientunits'     => true,
				'gradienttransform' => true,
				'spreadmethod'      => true,
			),
			'radialgradient'      => array(
				'id'                => true,
				'href'              => true,
				'xlink:href'        => true,
				'cx'                => true,
				'cy'                => true,
				'r'                 => true,
				'fx'                => true,
				'fy'                => true,
				'fr'                => true,
				'gradientunits'     => true,
				'gradienttransform' => true,
				'spreadmethod'      => true,
			),
			'stop'                => array(
				'offset'       => true,
				'stop-color'   => true,
				'stop-opacity' => true,
				'style'        => true,
			),
			'animate'             => $animation,
			'animatetransform'    => $animation,
			'animatemotion'       => $animation,
			'set'                 => $animation,
			'mpath'               => array(
				'href'       => true,
				'xlink:href' => true,
			),
		);

		return apply_filters( 'ocean_preloader_svg_allowed_html', $allowed );
	}

	/**
	 * Cleans the SVG icon file: kses with svg_allowed_html(), then removes every
	 * reference that leaves the file. An href or xlink:href that does not start
	 * with "#" is dropped, so is any attribute with a url() that does not, an
	 * animation's attributeName that targets an href or an event handler, and a
	 * style block that imports, loads or runs anything is emptied.
	 *
	 * Style attributes go through core's safecss_filter_attr(), widened while this
	 * runs: SVG and animation properties (older WordPress versions do not list them)
	 * and the values loaders use, rgb()/rgba()/hsl()/hsla(), cubic-bezier(), steps()
	 * and url(#id).
	 *
	 * When WordPress 7.2's kses removes the whole SVG (it does for an SVG that holds an HTML
	 * element), the file goes through the parser WordPress used before 7.2 instead, for this
	 * call only. The reference checks above run on either result.
	 *
	 * @param string $svg The SVG code.
	 * @return string
	 */
	public static function sanitize_svg( $svg ) {
		$safe_style = static function ( $properties ) {
			return array_values(
				array_unique(
					array_merge(
						(array) $properties,
						array(
							'fill',
							'fill-opacity',
							'fill-rule',
							'stroke',
							'stroke-dasharray',
							'stroke-dashoffset',
							'stroke-linecap',
							'stroke-linejoin',
							'stroke-miterlimit',
							'stroke-opacity',
							'stroke-width',
							'opacity',
							'display',
							'visibility',
							'transform',
							'transform-origin',
							'transform-box',
							'clip-path',
							'clip-rule',
							'mask',
							'filter',
							'marker',
							'marker-start',
							'marker-mid',
							'marker-end',
							'stop-color',
							'stop-opacity',
							'flood-color',
							'flood-opacity',
							'lighting-color',
							'color-interpolation',
							'color-interpolation-filters',
							'paint-order',
							'shape-rendering',
							'text-rendering',
							'vector-effect',
							'text-anchor',
							'dominant-baseline',
							'alignment-baseline',
							'baseline-shift',
							'mix-blend-mode',
							'animation',
							'animation-name',
							'animation-duration',
							'animation-delay',
							'animation-timing-function',
							'animation-iteration-count',
							'animation-direction',
							'animation-fill-mode',
							'animation-play-state',
						)
					)
				)
			);
		};

		$allow_css = static function ( $allow, $css ) {
			if ( $allow ) {
				return $allow;
			}

			$rest = preg_replace(
				array(
					'/\b(?:rgba?|hsla?)\(\s*[-+0-9.%,\s\/a-z]*\)/i',
					'/\bcubic-bezier\(\s*[-+0-9.,\s]*\)/i',
					'/\bsteps\(\s*\d+\s*(?:,\s*[a-z-]+\s*)?\)/i',
					'/\burl\(\s*([\'"]?)\s*#[-\w.:]*\s*\1\s*\)/i',
				),
				'',
				(string) $css
			);

			return null !== $rest && 0 === preg_match( '%[\\\\(&=}]|/\*%', $rest );
		};

		$svg = (string) $svg;

		add_filter( 'safe_style_css', $safe_style );
		add_filter( 'safecss_filter_attr_allow_css', $allow_css, 10, 2 );
		try {
			$clean = wp_kses( $svg, self::svg_allowed_html() );

			// WordPress 7.2's kses drops a whole <svg> that holds an HTML element (a span, a
			// div in a foreignObject) and everything after it, so the preloader showed nothing.
			// Only then the file goes through the parser WordPress used before 7.2, which
			// removes the HTML element and keeps the drawing.
			if ( false !== stripos( $svg, '<svg' ) && false === stripos( $clean, '<svg' ) ) {
				$legacy_parser = static function () {
					return true;
				};
				add_filter( 'wp_kses_force_legacy_parser', $legacy_parser, PHP_INT_MAX );
				try {
					$clean = wp_kses( $svg, self::svg_allowed_html() );
				} finally {
					remove_filter( 'wp_kses_force_legacy_parser', $legacy_parser, PHP_INT_MAX );
				}
			}

			$svg = $clean;
		} finally {
			remove_filter( 'safe_style_css', $safe_style );
			remove_filter( 'safecss_filter_attr_allow_css', $allow_css, 10 );
		}

		// kses writes every attribute it keeps as name="value" (or name='value').
		$svg = preg_replace_callback(
			'/\s([a-zA-Z_:][-a-zA-Z0-9_:.]*)=("[^"]*"|\'[^\']*\')/',
			static function ( $match ) {
				$name  = strtolower( $match[1] );
				$value = html_entity_decode( substr( $match[2], 1, -1 ), ENT_QUOTES | ENT_HTML5 );

				if ( ( 'href' === $name || 'xlink:href' === $name ) && 0 !== strpos( ltrim( $value ), '#' ) ) {
					return '';
				}

				// An animation of href or of an event handler could point outside the file or run code.
				if ( 'attributename' === $name && preg_match( '/^\s*(?:(?:xlink:)?href\s*$|on)/i', $value ) ) {
					return '';
				}

				if ( ! self::css_urls_are_local( $value ) ) {
					return '';
				}

				return $match[0];
			},
			$svg
		);

		return preg_replace_callback(
			'/(<style\b[^>]*>)(.*?)(<\/style\s*>)/is',
			static function ( $match ) {
				$css = html_entity_decode( $match[2], ENT_QUOTES | ENT_HTML5 );
				if ( preg_match( '/@import|expression\s*\(|javascript:|behavior\s*:|-moz-binding|\\\\|<\//i', $css ) || ! self::css_urls_are_local( $css ) ) {
					return $match[1] . $match[3];
				}

				return $match[0];
			},
			$svg
		);
	}

	/**
	 * Whether every url() in a CSS value or attribute points inside the file (#id).
	 *
	 * @param string $value The value.
	 * @return bool
	 */
	private static function css_urls_are_local( $value ) {
		if ( ! preg_match_all( '/url\s*\(\s*([\'"]?)\s*([^\'")]*)/i', $value, $urls ) ) {
			return true;
		}

		foreach ( $urls[2] as $url ) {
			if ( 0 !== strpos( $url, '#' ) ) {
				return false;
			}
		}

		return true;
	}

	/**
	 * The code of the SVG loader icon.
	 *
	 * The Customizer saves a URL. A file of this site (in the uploads folder or wp-content) is
	 * read from disk, so pages make no HTTP request for it. An SVG on another website is fetched
	 * once and cached. A path, which only code can save, is read as before.
	 *
	 * @since 2.7.0
	 *
	 * @param mixed $source URL or path saved in ocean_preloader_icon_svg.
	 * @return string The SVG code, or '' when it cannot be read.
	 */
	private static function get_svg_code( $source ) {
		$source = is_string( $source ) ? trim( $source ) : '';
		if ( '' === $source ) {
			return '';
		}

		if ( ! preg_match( '#^(https?:)?//#i', $source ) ) {
			return self::read_svg_file( $source );
		}

		$file = self::local_svg_file( $source );
		if ( null !== $file ) {
			return self::read_svg_file( $file );
		}

		return self::remote_svg( $source );
	}

	/**
	 * The file on disk for a URL of this site's uploads folder or wp-content.
	 *
	 * @since 2.7.0
	 *
	 * @param string $url SVG URL.
	 * @return string|null The file path ('' when the URL is on this site but the file is missing
	 *                     or outside the folder), or null when the URL is not on this site.
	 */
	private static function local_svg_file( $url ) {
		$uploads = wp_get_upload_dir();
		$folders = array(
			array( $uploads['baseurl'], $uploads['basedir'] ),
			array( content_url(), WP_CONTENT_DIR ),
		);

		// Compared without the scheme, query and fragment: http, https and // all match.
		$without_scheme = static function ( $value ) {
			return (string) preg_replace( '#^(https?:)?//#i', '', (string) strtok( $value, '?#' ) );
		};

		$url = $without_scheme( $url );

		foreach ( $folders as $folder ) {
			$base = untrailingslashit( $without_scheme( $folder[0] ) ) . '/';
			if ( 0 !== strpos( strtolower( $url ), strtolower( $base ) ) ) {
				continue;
			}

			$dir  = realpath( $folder[1] );
			$file = realpath( $folder[1] . '/' . rawurldecode( substr( $url, strlen( $base ) ) ) );

			// A "../" in the URL must not reach a file outside the folder.
			return ( $dir && $file && 0 === strpos( $file, $dir . DIRECTORY_SEPARATOR ) ) ? $file : '';
		}

		return null;
	}

	/**
	 * Reads an SVG file, without a warning when it is missing.
	 *
	 * @since 2.7.0
	 *
	 * @param string $file File path.
	 * @return string The file's content, or ''.
	 */
	private static function read_svg_file( $file ) {
		if ( '' === $file || ! is_file( $file ) || ! is_readable( $file ) ) {
			return '';
		}

		$code = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

		return false === $code ? '' : $code;
	}

	/**
	 * An SVG on another website, fetched once a day instead of on every page.
	 *
	 * @since 2.7.0
	 *
	 * @param string $url SVG URL.
	 * @return string The SVG code, or '' when it could not be fetched.
	 */
	private static function remote_svg( $url ) {
		$key    = 'oe_preloader_svg_' . md5( $url );
		$cached = get_transient( $key );
		if ( is_array( $cached ) && isset( $cached['svg'] ) ) {
			return (string) $cached['svg'];
		}

		$response = wp_safe_remote_get(
			0 === strpos( $url, '//' ) ? 'https:' . $url : $url,
			array(
				'timeout'             => 5,
				'limit_response_size' => MB_IN_BYTES,
			)
		);
		$fetched  = ! is_wp_error( $response ) && 200 === (int) wp_remote_retrieve_response_code( $response );
		$svg      = $fetched ? (string) wp_remote_retrieve_body( $response ) : '';

		// A failed request is tried again after an hour, not on every page.
		set_transient( $key, array( 'svg' => $svg ), $fetched ? DAY_IN_SECONDS : HOUR_IN_SECONDS );

		return $svg;
	}

	/**
	 * Render preloader content
	 */
	public function render_preloader() {

		$image    = get_theme_mod( 'ocean_preloader_icon_image', '' );
		$svg_code = '';
		if ( 'svg' === $this->icon_type ) {
			$svg_code = self::get_svg_code( get_theme_mod( 'ocean_preloader_icon_svg', '' ) );
		}

		$content = get_theme_mod( 'ocean_preloader_content', 'Site is Loading, Please wait...' );

		// Check if page is Elementor page.
		$elementor = get_post_meta( $this->template_id, '_elementor_edit_mode', true );

		// Get content
		$get_content = '';
		if ( ! empty( $this->template_id ) ) {

			$post_data = get_post( $this->template_id );

			if ( $post_data && ! is_wp_error( $post_data ) ) {
				$get_content = $post_data->post_content;
			}

		}

		if ( 'default' === $this->type ) { ?>
			<div class="preloader-content">
				<div class="preloader-inner">
					<?php
					if ( 'css' === $this->icon_type ) :
						?>
						<div class="preloader-icon">
							<?php echo wp_kses_post( oe_preloader_icon( $this->icon ) ); ?>
						</div>
					<?php endif; ?>

					<?php if ( 'image' === $this->icon_type ) :
						?>
						<div class="preloader-image">
							<?php oe_preloader_image(); ?>
						</div>
					<?php endif; ?>

					<?php if ( 'logo' === $this->icon_type ) :
						?>
						<div class="preloader-logo">
							<?php the_custom_logo(); ?>
						</div>
					<?php endif; ?>

					<?php if ( 'svg' === $this->icon_type ) :
						?>
						<div class="preloader-svg">
							<?php echo self::sanitize_svg( $svg_code ); ?>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $content ) ) :
						?>
						<div class="preloader-after-content">
							<?php echo wp_kses_post( $content ); ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
			<?php
		}

		if ( 'custom' === $this->type ) {

			if ( class_exists( 'Elementor\Plugin' ) && $elementor ) {

				echo Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $this->template_id );

			}

			// If Beaver Builder.
			else if ( class_exists( 'FLBuilder' ) && ! empty( $this->template_id ) ) {

				echo do_shortcode( '[fl_builder_insert_layout id="' . $this->template_id . '"]' );

			}

			// if SiteOrigin.
			else if ( class_exists( 'SiteOrigin_Panels' ) && get_post_meta( $this->template_id, 'panels_data', true ) ) {

				echo SiteOrigin_Panels::renderer()->render( $this->template_id );

			}

			// Else
			else {

				// If Gutenberg.
				$is_block_template = (
					function_exists( 'ocean_is_block_template' )
					&& ocean_is_block_template( $this->template_id )
				);

				if ( $is_block_template ) {
					/*
					 * Process shortcodes from the stored Library template before
					 * rendering dynamic blocks. This prevents shortcode syntax
					 * introduced by dynamic block output (for example comments)
					 * from being executed in a second pass.
					 */
					$get_content = do_shortcode( $get_content );

					$get_content = apply_filters( 'ocean_preloader_template_content', do_blocks( $get_content ) );
				}

				// Display template content.
				echo $is_block_template ? $get_content : do_shortcode( $get_content );

			}

		}
	}

}

new Ocean_Preloader();
