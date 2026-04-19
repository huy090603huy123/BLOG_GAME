<?php
/**
 * @author  RadiusTheme
 * @since   1.0
 * @version 1.0
 */

$gamxo_theme_data = wp_get_theme();
	$action  = 'gamxo_theme_init';
	do_action( $action );

	define( 'GAMXO_VERSION', ( WP_DEBUG ) ? time() : $gamxo_theme_data->get( 'Version' ) );
	define( 'GAMXO_AUTHOR_URI', $gamxo_theme_data->get( 'AuthorURI' ) );
	define( 'GAMXO_NAME', 'gamxo' );

	// DIR
	define( 'GAMXO_BASE_DIR',    get_template_directory(). '/' );
	define( 'GAMXO_INC_DIR',     GAMXO_BASE_DIR . 'inc/' );
	define( 'GAMXO_VIEW_DIR',    GAMXO_INC_DIR . 'views/' );
	define( 'GAMXO_LIB_DIR',     GAMXO_BASE_DIR . 'lib/' );
	define( 'GAMXO_WID_DIR',     GAMXO_INC_DIR . 'widgets/' );
	define( 'GAMXO_PLUGINS_DIR', GAMXO_INC_DIR . 'plugins/' );
	define( 'GAMXO_MODULES_DIR', GAMXO_INC_DIR . 'modules/' );
	define( 'GAMXO_ASSETS_DIR',  GAMXO_BASE_DIR . 'assets/' );
	define( 'GAMXO_CSS_DIR',     GAMXO_ASSETS_DIR . 'css/' );
	define( 'GAMXO_JS_DIR',      GAMXO_ASSETS_DIR . 'js/' );
	define( 'GAMXO_WOO_DIR',   GAMXO_BASE_DIR . 'woocommerce/' );

	// URL
	define( 'GAMXO_BASE_URL',    get_template_directory_uri(). '/' );
	define( 'GAMXO_ASSETS_URL',  GAMXO_BASE_URL . 'assets/' );
	define( 'GAMXO_CSS_URL',     GAMXO_ASSETS_URL . 'css/' );
	define( 'GAMXO_JS_URL',      GAMXO_ASSETS_URL . 'js/' );
	define( 'GAMXO_IMG_URL',     GAMXO_ASSETS_URL . 'img/' );
	define( 'GAMXO_ELEMENT_URL', GAMXO_ASSETS_URL . 'element/' );
	define( 'GAMXO_LIB_URL',     GAMXO_BASE_URL . 'lib/' );


	// icon trait Plugin Activation
	require_once GAMXO_INC_DIR . 'icon-trait.php';
	// Includes
	require_once GAMXO_INC_DIR . 'helper-functions.php';
	require_once GAMXO_INC_DIR . 'gamxo.php';
	require_once GAMXO_INC_DIR . 'general.php';
	require_once GAMXO_INC_DIR . 'ajax-tab.php'; 
	require_once GAMXO_INC_DIR . 'ajax-loadmore.php'; 
	require_once GAMXO_INC_DIR . 'scripts.php';
	require_once GAMXO_INC_DIR . 'template-vars.php';
	require_once GAMXO_INC_DIR . 'includes.php';

	// Includes Modules
	require_once GAMXO_MODULES_DIR . 'rt-post-related.php';
	require_once GAMXO_MODULES_DIR . 'rt-team-related.php';
	require_once GAMXO_MODULES_DIR . 'rt-news-ticker.php';
	require_once GAMXO_MODULES_DIR . 'rt-breadcrumbs.php';

	// TGM Plugin Activation
	require_once GAMXO_LIB_DIR . 'class-tgm-plugin-activation.php';
	require_once GAMXO_INC_DIR . 'tgm-config.php';

	add_editor_style( 'style-editor.css' );

	// Update Breadcrumb Separator
	add_action('bcn_after_fill', 'gamxo_hseparator_breadcrumb_trail', 1);
	function gamxo_hseparator_breadcrumb_trail($object){
		$object->opt['hseparator'] = '<span class="dvdr"> <i class="fas fa-angle-right"></i> </span>';
		return $object;
	}