<?php

namespace ConvisTheme\Classes;

defined( 'ABSPATH' ) || exit;

/**
 * Initial Helper functions for this theme.
 */
class Convis_Helper {

	/**
	 * Get Theme Options
	 *
	 * @return mixed
	 */
	public static function get_option( $option, $default = null ) {
		$options = get_option( 'convis_options' );

		return ( isset( $options[ $option ] ) ) ? $options[ $option ] : $default;
	}

	/**
	 * Get a metaboxes
	 */
	public static function get_meta( $prefix_key, $meta_key, $default = null, $id = '' ) {
		if ( ! $id ) {
			$id = get_the_ID();
		}

		$meta_boxes = get_post_meta( $id, $prefix_key, true );

		return ( isset( $meta_boxes[ $meta_key ] ) ) ? $meta_boxes[ $meta_key ] : $default;
	}

	/**
	 * Check if this Page created with elementor
	 */
	public static function is_elementor_page() {
		global $post;
		$is_elementor = false;

		if ( \class_exists( '\Elementor\Plugin' ) ) {
			$is_elementor = \Elementor\Plugin::$instance->documents->get( $post->ID )->is_built_with_elementor();
		}

		return $is_elementor;
	}

	/**
	 * Get content layout
	 */
	public static function site_layout() {
		$layout = self::get_option( 'site_layout', 'full-width' );

		if ( is_page() ) {
			$page_layout = self::get_meta( 'convis_page_meta', 'site_layout', 'default' );

			if ( 'default' !== $page_layout ) {
				$layout = $page_layout;
			}
		} elseif ( is_single() && 'convis_portfolio' === get_post_type() ) {
			$portfolio_layout = self::get_meta( 'convis_portfolio_meta', 'portfolio_details_layout', 'default' );

			if ( 'default' !== $portfolio_layout ) {
				$layout = $portfolio_layout;
			}
		} elseif ( is_single() && 'product' === get_post_type() ) {
			$product_layout = self::get_meta( 'convis_product_meta', 'product_details_layout', 'default' );

			if ( 'default' !== $product_layout ) {
				$layout = $product_layout;
			}
		} elseif ( is_single() && 'post' === get_post_type() ) {
			$post_layout = self::get_meta( 'convis_post_meta', 'post_details_layout', 'default' );

			if ( 'default' !== $post_layout ) {
				$layout = $post_layout;
			}
		}

		return $layout;
	}

	/**
	 * Get Content Sidebar
	 */
	public static function content_sidebar() {
		$sidebar = 'right-sidebar';

		if ( is_page() ) {
			$sidebar = 'no-sidebar';
		} elseif ( is_single() && 'post' === get_post_type() ) {
			$sidebar      = self::get_option( 'blog_details_sidebar', 'right-sidebar' );
			$post_sidebar = self::get_meta( 'convis_post_meta', 'post_details_sidebar', 'default' );

			if ( 'default' !== $post_sidebar ) {
				$sidebar = $post_sidebar;
			}
		} elseif ( ! is_page() ) {
			$sidebar = self::get_option( 'blog_archive_sidebar', 'right-sidebar' );
		}

		if ( ! is_active_sidebar( 'primary_sidebar' ) ) {
			$sidebar = 'no-sidebar';
		}

		return $sidebar;
	}

	/**
	 * Container Classes
	 */
	public static function container() {
		$classes = [ 'container' ];

		if ( is_page() ) {
			if ( self::is_elementor_page() ) {
				$classes[] = 'container-elementor';
			} else {
				$classes[] = 'container-gap';
			}
		} elseif ( is_single() && 'convis_portfolio' == get_post_type() ) {
			if ( self::is_elementor_page() ) {
				$classes[] = 'container-elementor';
			} else {
				$classes[] = 'container-gap';
			}
		} elseif ( is_archive() && 'convis_portfolio' == get_post_type() ) {
			$classes[] = 'container-gap no-sidebar';
		} elseif ( ( is_archive() || is_single() ) && 'product' == get_post_type() ) {
			$classes[] = 'container-gap no-sidebar';
		} else {
			$classes[] = 'container-gap';

			if ( 'left-sidebar' === self::content_sidebar() ) {
				$classes[] = 'have-sidebar left-sidebar';
			} elseif ( 'right-sidebar' === self::content_sidebar() ) {
				$classes[] = 'have-sidebar right-sidebar';
			} elseif ( 'no-sidebar' === self::content_sidebar() ) {
				$classes[] = 'no-sidebar';
			}
		}

		echo esc_attr( implode( ' ', $classes ) );
	}

	/**
	 * Check Theme Default Header
	 */
	public static function check_default_header() {
		$default_header = self::get_option( 'default_header', 'enabled' );

		if ( is_page() ) {
			$page_default_header = self::get_meta( 'convis_page_meta', 'page_default_header', 'default' );

			if ( 'default' !== $page_default_header ) {
				$default_header = $page_default_header;
			}
		} elseif ( is_single() && 'convis_portfolio' === get_post_type() ) {
			$portfolio_default_header = self::get_meta( 'convis_portfolio_meta', 'portfolio_default_header', 'default' );

			if ( 'default' !== $portfolio_default_header ) {
				$default_header = $portfolio_default_header;
			}
		} elseif ( is_single() && 'product' === get_post_type() ) {
			$product_default_header = self::get_meta( 'convis_product_meta', 'product_default_header', 'default' );

			if ( 'default' !== $product_default_header ) {
				$default_header = $product_default_header;
			}
		} elseif ( is_single() && 'post' === get_post_type() ) {
			$post_default_header = self::get_meta( 'convis_post_meta', 'post_default_header', 'default' );

			if ( 'default' !== $post_default_header ) {
				$default_header = $post_default_header;
			}
		}

		return $default_header;
	}

	/**
	 * Check Default Footer
	 */
	public static function check_default_footer() {
		$default_footer = self::get_option( 'default_footer', 'enabled' );

		if ( is_page() ) {
			$page_default_footer = self::get_meta( 'convis_page_meta', 'page_default_footer', 'default' );

			if ( 'default' !== $page_default_footer ) {
				$default_footer = $page_default_footer;
			}
		} elseif ( is_single() && 'convis_portfolio' === get_post_type() ) {
			$portfolio_default_footer = self::get_meta( 'convis_portfolio_meta', 'portfolio_default_footer', 'default' );

			if ( 'default' !== $portfolio_default_footer ) {
				$default_footer = $portfolio_default_footer;
			}
		} elseif ( is_single() && 'product' === get_post_type() ) {
			$product_default_footer = self::get_meta( 'convis_product_meta', 'product_default_footer', 'default' );

			if ( 'default' !== $product_default_footer ) {
				$default_footer = $product_default_footer;
			}
		} elseif ( is_single() && 'post' === get_post_type() ) {
			$post_default_footer = self::get_meta( 'convis_post_meta', 'post_default_footer', 'default' );

			if ( 'default' !== $post_default_footer ) {
				$default_footer = $post_default_footer;
			}
		}

		return $default_footer;
	}

	/**
	 * Check Transparent Header
	 */
	public static function transparent_header() {
		$transparent_header = self::get_option( 'transparent_header', 'disabled' );

		if ( is_page() ) {
			$page_transparent = self::get_meta( 'convis_page_meta', 'page_transparent_header', 'default' );

			if ( 'default' !== $page_transparent ) {
				$transparent_header = $page_transparent;
			}
		} elseif ( is_single() && 'convis_portfolio' === get_post_type() ) {
			$portfolio_transparent = self::get_meta( 'convis_portfolio_meta', 'portfolio_transparent_header', 'default' );

			if ( 'default' !== $portfolio_transparent ) {
				$transparent_header = $portfolio_transparent;
			}
		} elseif ( is_single() && 'product' === get_post_type() ) {
			$product_transparent = self::get_meta( 'convis_product_meta', 'product_transparent_header', 'default' );

			if ( 'default' !== $product_transparent ) {
				$transparent_header = $product_transparent;
			}
		} elseif ( is_single() && 'post' === get_post_type() ) {
			$post_transparent = self::get_meta( 'convis_post_meta', 'post_transparent_header', 'default' );

			if ( 'default' !== $post_transparent ) {
				$transparent_header = $post_transparent;
			}
		}

		return $transparent_header;
	}

	/**
	 * Set Theme Default Colors
	 */
	public static function get_default_colors() {
		$colors = [];

		$primary_color     = self::get_option( 'primary_color', '' );
		$secondary_color   = self::get_option( 'secondary_color', '' );
		$headline_color    = self::get_option( 'headline_color', '' );
		$footer_text_color = self::get_option( 'footer_text_color', '' );
		$body_color        = self::get_option( 'body_color', '' );
		$border_color      = self::get_option( 'border_color', '' );
		$dark_neutral      = self::get_option( 'dark_neutral', '' );
		$light_neutral     = self::get_option( 'light_neutral', '' );
		$white_neutral     = self::get_option( 'white_neutral', '' );

		$colors[ 'convis_primary' ] = [
			'slug'  => 'convis-primary-color',
			'title' => esc_html__( 'Convis Primary Color', 'convis' ),
			'value' => ! empty( $primary_color ) ? $primary_color : '#f94d1c',
		];

		$colors[ 'convis_secondary' ] = [
			'slug'  => 'convis-secondary-color',
			'title' => esc_html__( 'Convis Secondary Color', 'convis' ),
			'value' => ! empty( $secondary_color ) ? $secondary_color : '#0f0f0f',
		];

		$colors[ 'convis_body' ] = [
			'slug'  => 'convis-body-color',
			'title' => esc_html__( 'Convis Body Color', 'convis' ),
			'value' => ! empty( $body_color ) ? $body_color : '#74787c;',
		];

		$colors[ 'convis_headline' ] = [
			'slug'  => 'convis-headline-color',
			'title' => esc_html__( 'Convis Headline Color', 'convis' ),
			'value' => ! empty( $headline_color ) ? $headline_color : '#1a1a1a',
		];

		$colors[ 'footer_text_color' ] = [
			'slug'  => 'convis-footer-color',
			'title' => esc_html__( 'Convis Footer Color', 'convis' ),
			'value' => ! empty( $footer_text_color ) ? $footer_text_color : '#bbbbbb',
		];

		$colors[ 'convis_border' ] = [
			'slug'  => 'convis-border-color',
			'title' => esc_html__( 'Convis Border Color', 'convis' ),
			'value' => ! empty( $border_color ) ? $border_color : '#e8e8e8',
		];

		$colors[ 'light_neutral' ] = [
			'slug'  => 'convis-light-neutral',
			'title' => esc_html__( 'Convis Light Neutral', 'convis' ),
			'value' => ! empty( $light_neutral ) ? $light_neutral : '#f3f3f3',
		];

		$colors[ 'white_neutral' ] = [
			'slug'  => 'convis-white-neutral',
			'title' => esc_html__( 'Convis White Neutral', 'convis' ),
			'value' => ! empty( $white_neutral ) ? $white_neutral : '#ffffff',
		];

		$colors[ 'dark_neutral' ] = [
			'slug'  => 'convis-dark-neutral',
			'title' => esc_html__( 'Convis Dark Neutral', 'convis' ),
			'value' => ! empty( $dark_neutral ) ? $dark_neutral : '#0b0301',
		];

		return $colors;
	}

	/**
	 * Get theme Global Color
	 */
	public static function get_global_colors() {
		$colors = self::get_default_colors();

		// Add Custom Global Color
		$custom_colors = self::get_option( 'custom_global_color', [] );
		if ( is_array( $custom_colors ) && ! empty( $custom_colors ) ) {
			foreach ( $custom_colors as $index => $custom_color ) {
				if ( $custom_color[ 'color_value' ] ) {
					$color_index = $index + 1;
					$color_slug  = 'convis_custom_color_' . $color_index;

					$colors[ $color_slug ] = [
						'slug'  => 'convis-custom-color-' . $color_index,
						'title' => esc_html( $custom_color[ 'color_title' ] ),
						'value' => $custom_color[ 'color_value' ],
					];
				}
			}
		}

		return $colors;
	}

	/**
	 * Get Elementor content for display
	 */
	public static function get_elementor_content( $content_id ) {
		$content = '';
		if ( \class_exists( '\Elementor\Plugin' ) ) {
			$elementor_instance = \Elementor\Plugin::instance();
			$content            = $elementor_instance->frontend->get_builder_content_for_display( $content_id );
		}

		return $content;
	}

	/**
	 * Undocumented function
	 */
	public static function render_svg_icon( $name ) {
		$icon_path = CONVIS_PATH . "/assets/svg/{$name}.svg";

		if ( ! file_exists( $icon_path ) ) {
			return false;
		}

		ob_start();

		include $icon_path;

		return ob_get_clean();
	}

	public static function site_back_to_top() {
		$back_to_top = self::get_option( 'back_to_top', 'enabled' );

		if ( is_page() ) {
			$back_to_top_page = self::get_meta( 'convis_page_meta', 'back_to_top_page', 'default' );

			if ( 'default' !== $back_to_top_page ) {
				$back_to_top = $back_to_top_page;
			}
		}

		return $back_to_top;
	}
}