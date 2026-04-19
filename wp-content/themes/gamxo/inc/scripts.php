<?php
/**
 * @author  RadiusTheme
 * @since   1.0
 * @version 1.0
 */

use Elementor\Plugin; 


function gamxo_get_maybe_rtl( $filename ){
	$file = get_template_directory_uri() . '/assets/';
	if ( is_rtl() ) {
		return $file . 'rtl-css/' . $filename;
	}
	else {
		return $file . 'css/' . $filename;
	}
}
add_action( 'wp_enqueue_scripts','gamxo_enqueue_high_priority_scripts', 1500 );
function gamxo_enqueue_high_priority_scripts() {
	if ( is_rtl() ) {
		wp_enqueue_style( 'rtlcss', GAMXO_CSS_URL . 'rtl.css', array(), GAMXO_VERSION );
	}
}
//elementor animation dequeue
add_action('elementor/frontend/after_enqueue_scripts', function(){
    wp_deregister_style( 'e-animations' );
    wp_dequeue_style( 'e-animations' );
});

add_action( 'wp_enqueue_scripts', 'gamxo_register_scripts', 12 );
if ( !function_exists( 'gamxo_register_scripts' ) ) {
	function gamxo_register_scripts(){
		wp_deregister_style( 'font-awesome' );
        wp_deregister_style( 'layerslider-font-awesome' );
        wp_deregister_style( 'yith-wcwl-font-awesome' );

		/*CSS*/
		// animate CSS	
		wp_register_style( 'magnific-popup',     gamxo_get_maybe_rtl('magnific-popup.css'), array(), GAMXO_VERSION );		
		wp_register_style( 'animate',        	 gamxo_get_maybe_rtl('animate.min.css'), array(), GAMXO_VERSION );

		/*JS*/
		// magnific popup
		wp_register_script( 'magnific-popup',    GAMXO_JS_URL . 'jquery.magnific-popup.min.js', array( 'jquery' ), GAMXO_VERSION, true );

		// theia sticky
		wp_register_script( 'theia-sticky',    	 GAMXO_JS_URL . 'theia-sticky-sidebar.min.js', array( 'jquery' ), GAMXO_VERSION, true );
		
		// tween max
		wp_register_script( 'tween-max',         GAMXO_JS_URL . 'tween-max.js', array( 'jquery' ), GAMXO_VERSION, true );
		
		// parallax scroll js
		wp_register_script( 'parallax',   	 GAMXO_JS_URL . 'parallax.js', array( 'jquery' ), GAMXO_VERSION, true );
		
		// wow js
		wp_register_script( 'wow',   		 GAMXO_JS_URL . 'wow.min.js', array( 'jquery' ), GAMXO_VERSION, true );

		// isotope js
		wp_register_script( 'isotope-pkgd',      GAMXO_JS_URL . 'isotope.pkgd.min.js', array( 'jquery' ), GAMXO_VERSION, true );		
		wp_register_script( 'swiper',        GAMXO_JS_URL . 'swiper.min.js', array( 'jquery' ), GAMXO_VERSION, true );

		// color mode js
		wp_register_script( 'color-mode',        GAMXO_JS_URL . 'color-mode.js', array( 'jquery' ), GAMXO_VERSION, true );
		
		// counterup js
		wp_register_script( 'waypoints',        GAMXO_JS_URL . 'waypoints.min.js', array( 'jquery' ), GAMXO_VERSION, true );
		wp_register_script( 'counterup',        GAMXO_JS_URL . 'jquery.counterup.min.js', array( 'jquery' ), GAMXO_VERSION, true );
		
	}
}

add_action( 'wp_enqueue_scripts', 'gamxo_enqueue_scripts', 25 );
if ( !function_exists( 'gamxo_enqueue_scripts' ) ) {
	function gamxo_enqueue_scripts() {
		$dep = array( 'jquery' );
		/*CSS*/
		// Google fonts
		wp_enqueue_style( 'gamxo-gfonts', 	GamxoTheme_Helper::fonts_url(), array(), GAMXO_VERSION );
		// Bootstrap CSS  //@rtl
		wp_enqueue_style( 'bootstrap', 			gamxo_get_maybe_rtl('bootstrap.min.css'), array(), GAMXO_VERSION );
		
		// Flaticon CSS
		wp_enqueue_style( 'flaticon-gamxo',    GAMXO_ASSETS_URL . 'fonts/flaticon-gamxo/flaticon.css', array(), GAMXO_VERSION );
		
		elementor_scripts();
		//Video popup
		wp_enqueue_style( 'magnific-popup' );
		
		// swiper slider CSS
		wp_enqueue_style( 'rt-swiper',       GAMXO_CSS_URL . 'swiper.min.css', array(), GAMXO_VERSION );
		// font-awesome CSS
		wp_enqueue_style( 'font-awesome',       GAMXO_CSS_URL . 'font-awesome.min.css', array(), GAMXO_VERSION );
		// animate CSS
		wp_enqueue_style( 'animate',            gamxo_get_maybe_rtl('animate.min.css'), array(), GAMXO_VERSION );
		// main CSS // @rtl
		wp_enqueue_style( 'gamxo-default',    	gamxo_get_maybe_rtl('default.css'), array(), GAMXO_VERSION );
		// vc modules css
		wp_enqueue_style( 'gamxo-elementor',   gamxo_get_maybe_rtl('elementor.css'), array(), GAMXO_VERSION );
			
		// Style CSS
		wp_enqueue_style( 'gamxo-style',     	gamxo_get_maybe_rtl('style.css'), array(), GAMXO_VERSION );
		
		// Template Style
		wp_add_inline_style( 'gamxo-style',   	gamxo_template_style() );

		/*JS*/
		// bootstrap js
		wp_enqueue_script( 'bootstrap',         GAMXO_JS_URL . 'bootstrap.min.js', array( 'jquery' ), GAMXO_VERSION, true );
		
		// Comments
		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}

		// color mode
		if ( GamxoTheme::$options['color_mode'] ) {
            wp_enqueue_script('color-mode');
        }

		// isotope js
		wp_enqueue_script( 'news-ticker',       GAMXO_JS_URL . 'jquery.ticker.js', array( 'jquery' ), GAMXO_VERSION, true );
		
		wp_enqueue_script( 'theia-sticky' );
		wp_enqueue_script( 'wow' );
		wp_enqueue_script( 'parallax' );
		wp_enqueue_script( 'isotope-pkgd' );
		wp_enqueue_script( 'swiper' );
		wp_enqueue_script( 'magnific-popup' );
		wp_enqueue_script( 'masonry' );
		wp_enqueue_script( 'gamxo-main',    	GAMXO_JS_URL . 'main.js', $dep , GAMXO_VERSION, true );
		
		// localize script
		$gamxo_localize_data = array(
			'stickyMenu' 	=> GamxoTheme::$options['sticky_menu'],
			'siteLogo'   	=> '<a href="' . esc_url( home_url( '/' ) ) . '" alt="' . esc_attr( get_bloginfo( 'title' ) ) . '">' . '</a>',
			'extraOffset' => GamxoTheme::$options['sticky_menu'] ? 70 : 0,
			'extraOffsetMobile' => GamxoTheme::$options['sticky_menu'] ? 52 : 0,

			//ticker control
			'tickerTitleText' => GamxoTheme::$options['ticker_title_text'] ? GamxoTheme::$options['ticker_title_text'] : 'TRENDING',
			'tickerDelay' => GamxoTheme::$options['ticker_delay'] ? GamxoTheme::$options['ticker_delay'] : 2000,
			'tickerSpeed' => GamxoTheme::$options['ticker_speed'] ? GamxoTheme::$options['ticker_speed'] : 0.10,
			'tickerStyle' => GamxoTheme::$options['ticker_style'] ? GamxoTheme::$options['ticker_style'] : 'reveal',
			'rtl' => is_rtl()?'rtl':'ltr',
			'loadmoretxt' => __('No More Blog Post', 'gamxo'),
			// Ajax
			'ajaxURL' => admin_url('admin-ajax.php'),
			'post_scroll_limit' => GamxoTheme::$options['post_scroll_limit'],
			'nonce' => wp_create_nonce( 'gamxo-nonce' )
		);
		wp_localize_script( 'gamxo-main', 'gamxoObj', $gamxo_localize_data );
	}	
}

function elementor_scripts() {
	
	if ( !did_action( 'elementor/loaded' ) ) {
		return;
	}
	
	if ( \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
		// do stuff for preview		
		wp_enqueue_script( 'wow' );
		wp_enqueue_script( 'tween-max' );
		wp_enqueue_script( 'counterup' );
		wp_enqueue_script( 'waypoints' );
	} 
}

add_action( 'wp_enqueue_scripts', 'gamxo_high_priority_scripts', 1500 );
if ( !function_exists( 'gamxo_high_priority_scripts' ) ) {
	function gamxo_high_priority_scripts() {
		// Dynamic style
		GamxoTheme_Helper::dynamic_internal_style();
	}
}

function gamxo_template_style(){
	ob_start();
	?>
	
	.entry-banner {
		<?php if ( GamxoTheme::$bgtype == 'bgcolor' ): ?>
			background-color: <?php echo esc_html( GamxoTheme::$bgcolor );?>;
		<?php else: ?>
			background: url(<?php echo esc_url( GamxoTheme::$bgimg );?>) no-repeat scroll center bottom / cover;
		<?php endif; ?>
	}

	.content-area {
		padding-top: <?php echo esc_html( GamxoTheme::$padding_top );?>px; 
		padding-bottom: <?php echo esc_html( GamxoTheme::$padding_bottom );?>px;
	}

	<?php if( isset( GamxoTheme::$pagebgcolor ) || isset( GamxoTheme::$pagebgimg ) ) { ?>
	#page .content-area {
		background-image: url( <?php echo GamxoTheme::$pagebgimg; ?> );
		background-color: <?php echo GamxoTheme::$pagebgcolor; ?>;
	}
	<?php } ?>

	.error-page-area {		 
		background-color: <?php echo esc_html( GamxoTheme::$options['error_bodybg_color'] );?>;
	}
	
	<?php
	return ob_get_clean();
}

function load_custom_wp_admin_script_gutenberg() {
	wp_enqueue_style( 'gamxo-gfonts', GamxoTheme_Helper::fonts_url(), array(), GAMXO_VERSION );
	// font-awesome CSS
	wp_enqueue_style( 'font-awesome',       GAMXO_CSS_URL . 'font-awesome.min.css', array(), GAMXO_VERSION );
	// Flaticon CSS
	wp_enqueue_style( 'flaticon-gamxo',    GAMXO_ASSETS_URL . 'fonts/flaticon-gamxo/flaticon.css', array(), GAMXO_VERSION );
}
add_action( 'admin_enqueue_scripts', 'load_custom_wp_admin_script_gutenberg', 1 );

function load_custom_wp_admin_script() {
	wp_enqueue_style( 'gamxo-admin-style',  GAMXO_CSS_URL . 'admin-style.css', false, GAMXO_VERSION );
	wp_enqueue_script( 'gamxo-admin-main',  GAMXO_JS_URL . 'admin.main.js', false, GAMXO_VERSION, true );
	
}
add_action( 'admin_enqueue_scripts', 'load_custom_wp_admin_script' );

/*Topbar menu function*/
if ( !function_exists( 'gamxo_top_menu' ) ) {
	function gamxo_top_menu() {
	    $menus = wp_get_nav_menus();
	    if(!empty($menus)){
	      	$menu_links = array();
	      	foreach ($menus as $key => $value) {
	        	$menu_links[$value->slug] = $value->name;  
	      	}
	      	return $menu_links;
	    }
	}
}
