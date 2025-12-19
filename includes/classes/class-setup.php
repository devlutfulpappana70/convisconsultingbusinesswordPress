<?php

namespace ConvisTheme\Classes;

defined( 'ABSPATH' ) || exit;

/**
 * Initial setup for this theme
 */
class Convis_Setup {

	protected static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	public function initialize() {
		add_action( 'after_setup_theme', [ $this, 'setup_theme' ] );
		add_action( 'widgets_init', [ $this, 'register_theme_sidebar' ] );
		add_action( 'init', [ $this, 'register_theme_menu' ] );
		add_filter( 'walker_nav_menu_start_el', [ $this, 'add_submenu_toggler_icon' ], 10, 4 );
		add_filter( 'body_class', [ $this, 'body_classes' ] );
		add_action( 'after_switch_theme', [ $this, 'default_elementor_option' ] );
	}

	public function setup_theme() {

		load_theme_textdomain( 'convis', get_template_directory() . '/languages' );

		add_theme_support( 'automatic-feed-links' );

		add_theme_support( 'title-tag' );

		add_theme_support( 'post-thumbnails' );

		add_theme_support(
			'html5',
			[
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'script',
				'style',
			]
		);

		add_image_size( 'convis_850x520', 850, 520, true );
		add_image_size( 'convis_1290x620', 1290, 620, true );
		add_image_size( 'convis_420x420', 420, 420, true );

		add_theme_support( 'customize-selective-refresh-widgets' );


		add_theme_support( 'align-wide' );

		global $content_width;

		if ( ! isset( $content_width ) ) {
			if ( 'no-sidebar' === Convis_Helper::content_sidebar() ) {
				$content_width = 1290;
			} else {
				$content_width = 850;
			}
		}

		remove_theme_support( 'widgets-block-editor' );
	}

	public function register_theme_sidebar() {
		register_sidebar(
			[
				'name'          => esc_html__( 'Primary Sidebar', 'convis' ),
				'id'            => 'primary_sidebar',
				'description'   => esc_html__( 'Add widgets here.', 'convis' ),
				'before_widget' => '<div id="%1$s" class="widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h4 class="widget-title">',
				'after_title'   => '</h4>',
			]
		);

		register_sidebar(
			[
				'name'          => esc_html__( 'Footer Widgets', 'convis' ),
				'id'            => 'footer_widgets',
				'description'   => esc_html__( 'Add widgets here.', 'convis' ),
				'before_widget' => '<div id="%1$s" class="widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h4 class="widget-title">',
				'after_title'   => '</h4>',
			]
		);
	}

	public function register_theme_menu() {
		register_nav_menus( [
			'primary_menu' => esc_html__( 'Primary Menu', 'convis' ),
			'mobile_menu'  => esc_html__( 'Mobile Menu', 'convis' ),
		] );
	}

	public function add_submenu_toggler_icon( $item_output, $item, $depth, $args ) {
		if ( 'primary-menu' === $args->menu_class ) {
			if ( in_array( 'menu-item-has-children', $item->classes ) ) {
				$item_output = preg_replace( '/(<a.*?>[^<]*?)(<\/a>)/', '$1<span class="submenu-toggler"><i class="far fa-angle-down"></i></span>$2', $item_output );
			}
		}

		return $item_output;
	}

	public function body_classes( $classes ) {
		if ( 'boxed' === Convis_Helper::site_layout() ) {
			$classes[] = 'convis-boxed-layout';
		}

		if ( Convis_helper::get_option( 'site_border', false ) ) {
			$classes[] = 'convis-site-border';
		}

		if ( 'enabled' === Convis_helper::transparent_header() ) {
			$classes[] = 'convis-transparent-header';
		}

		return $classes;
	}

	public function default_elementor_option() {
		update_option( 'elementor_disable_color_schemes', 'yes' );
		update_option( 'elementor_disable_typography_schemes', 'yes' );
		update_option( 'elementor_experiment-e_font_icon_svg', 'inactive' );
		update_option( 'elementor_experiment-container', 'active' );
		update_option( 'elementor_experiment-nested-elements', 'active' );
		update_option( 'elementor_experiment-additional_custom_breakpoints', 'active' );
	}
}

/**
 * Run Theme
 */
Convis_Setup::instance()->initialize();