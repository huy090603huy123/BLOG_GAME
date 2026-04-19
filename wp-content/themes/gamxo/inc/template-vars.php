<?php
/**
 * @author  RadiusTheme
 * @since   1.0
 * @version 1.0
 */

add_action( 'template_redirect', 'gamxo_template_vars' );
if( !function_exists( 'gamxo_template_vars' ) ) {
    function gamxo_template_vars() {
        // Single Pages
        if( is_single() || is_page() ) {
            $post_type = get_post_type();
            $post_id   = get_the_id();
            switch( $post_type ) {
                case 'page':
                $prefix = 'page';
                break;
                case 'product':
                $prefix = 'product';
                break;
                default:
                $prefix = 'single_post';
                break;
                case 'gamxo_team':
                $prefix = 'team';
                break;  
            }
			
			$layout_settings    = get_post_meta( $post_id, 'gamxo_layout_settings', true );
            
            GamxoTheme::$layout = ( empty( $layout_settings['gamxo_layout'] ) || $layout_settings['gamxo_layout']  == 'default' ) ? GamxoTheme::$options[$prefix . '_layout'] : $layout_settings['gamxo_layout'];
			
            GamxoTheme::$top_bar = ( empty( $layout_settings['gamxo_top_bar'] ) || $layout_settings['gamxo_top_bar'] == 'default' ) ? GamxoTheme::$options['top_bar'] : $layout_settings['gamxo_top_bar'];
            
            GamxoTheme::$top_bar_style = ( empty( $layout_settings['gamxo_top_bar_style'] ) || $layout_settings['gamxo_top_bar_style'] == 'default' ) ? GamxoTheme::$options['top_bar_style'] : $layout_settings['gamxo_top_bar_style'];
			
			GamxoTheme::$header_opt = ( empty( $layout_settings['gamxo_header_opt'] ) || $layout_settings['gamxo_header_opt'] == 'default' ) ? GamxoTheme::$options['header_opt'] : $layout_settings['gamxo_header_opt'];
            
            GamxoTheme::$header_style = ( empty( $layout_settings['gamxo_header'] ) || $layout_settings['gamxo_header'] == 'default' ) ? GamxoTheme::$options['header_style'] : $layout_settings['gamxo_header'];
			
            GamxoTheme::$footer_style = ( empty( $layout_settings['gamxo_footer'] ) || $layout_settings['gamxo_footer'] == 'default' ) ? GamxoTheme::$options['footer_style'] : $layout_settings['gamxo_footer'];
			
			GamxoTheme::$footer_area = ( empty( $layout_settings['gamxo_footer_area'] ) || $layout_settings['gamxo_footer_area'] == 'default' ) ? GamxoTheme::$options['footer_area'] : $layout_settings['gamxo_footer_area'];

            GamxoTheme::$copyright_area = ( empty( $layout_settings['gamxo_copyright_area'] ) || $layout_settings['gamxo_copyright_area'] == 'default' ) ? GamxoTheme::$options['copyright_area'] : $layout_settings['gamxo_copyright_area'];
			
            $padding_top = ( empty( $layout_settings['gamxo_top_padding'] ) || $layout_settings['gamxo_top_padding'] == 'default' ) ? GamxoTheme::$options[$prefix . '_padding_top'] : $layout_settings['gamxo_top_padding'];
			
            GamxoTheme::$padding_top = (int) $padding_top;
            
            $padding_bottom = ( empty( $layout_settings['gamxo_bottom_padding'] ) || $layout_settings['gamxo_bottom_padding'] == 'default' ) ? GamxoTheme::$options[$prefix . '_padding_bottom'] : $layout_settings['gamxo_bottom_padding'];
			
            GamxoTheme::$padding_bottom = (int) $padding_bottom;
			
            GamxoTheme::$has_banner = ( empty( $layout_settings['gamxo_banner'] ) || $layout_settings['gamxo_banner'] == 'default' ) ? GamxoTheme::$options[$prefix . '_banner'] : $layout_settings['gamxo_banner'];
            
            GamxoTheme::$has_breadcrumb = ( empty( $layout_settings['gamxo_breadcrumb'] ) || $layout_settings['gamxo_breadcrumb'] == 'default' ) ? GamxoTheme::$options[ $prefix . '_breadcrumb'] : $layout_settings['gamxo_breadcrumb'];
            
            GamxoTheme::$bgtype = ( empty( $layout_settings['gamxo_banner_type'] ) || $layout_settings['gamxo_banner_type'] == 'default' ) ? GamxoTheme::$options[$prefix . '_bgtype'] : $layout_settings['gamxo_banner_type'];
            
            GamxoTheme::$bgcolor = empty( $layout_settings['gamxo_banner_bgcolor'] ) ? GamxoTheme::$options[$prefix . '_bgcolor'] : $layout_settings['gamxo_banner_bgcolor'];
			
			if( !empty( $layout_settings['gamxo_banner_bgimg'] ) ) {
                $attch_url      = wp_get_attachment_image_src( $layout_settings['gamxo_banner_bgimg'], 'full', true );
                GamxoTheme::$bgimg = $attch_url[0];
            } elseif( !empty( GamxoTheme::$options[$prefix . '_bgimg'] ) ) {
                $attch_url      = wp_get_attachment_image_src( GamxoTheme::$options[$prefix . '_bgimg'], 'full', true );
                GamxoTheme::$bgimg = $attch_url[0];
            } else {
                GamxoTheme::$bgimg = GAMXO_IMG_URL . 'banner.jpg';
            }
			
            GamxoTheme::$pagebgcolor = empty( $layout_settings['gamxo_page_bgcolor'] ) ? GamxoTheme::$options[$prefix . '_page_bgcolor'] : $layout_settings['gamxo_page_bgcolor'];			
            
            if( !empty( $layout_settings['gamxo_page_bgimg'] ) ) {
                $attch_url      = wp_get_attachment_image_src( $layout_settings['gamxo_page_bgimg'], 'full', true );
                GamxoTheme::$pagebgimg = $attch_url[0];
            } elseif( !empty( GamxoTheme::$options[$prefix . '_page_bgimg'] ) ) {
                $attch_url      = wp_get_attachment_image_src( GamxoTheme::$options[$prefix . '_page_bgimg'], 'full', true );
                GamxoTheme::$pagebgimg = $attch_url[0];
            }
        }
        
        // Blog and Archive
        elseif( is_home() || is_archive() || is_search() || is_404() ) {
            if( is_search() ) {
                $prefix = 'search';
            } else if( is_404() ) {
                $prefix                                = 'error';
                GamxoTheme::$options[$prefix . '_layout'] = 'full-width';
            } elseif( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
                $prefix = 'shop';
            } elseif( is_post_type_archive( "gamxo_team" ) || is_tax( "gamxo_team_category" ) ) {
                $prefix = 'team_archive'; 
            }else {
                $prefix = 'blog';
            }
            
            GamxoTheme::$layout         		= GamxoTheme::$options[$prefix . '_layout'];
            GamxoTheme::$top_bar        		= GamxoTheme::$options['top_bar'];
            GamxoTheme::$header_opt      		= GamxoTheme::$options['header_opt'];
            GamxoTheme::$footer_area     		= GamxoTheme::$options['footer_area'];
            GamxoTheme::$copyright_area         = GamxoTheme::$options['copyright_area'];
            GamxoTheme::$top_bar_style  		= GamxoTheme::$options['top_bar_style'];
            GamxoTheme::$header_style   		= GamxoTheme::$options['header_style'];
            GamxoTheme::$footer_style   		= GamxoTheme::$options['footer_style'];
            GamxoTheme::$padding_top    		= GamxoTheme::$options[$prefix . '_padding_top'];
            GamxoTheme::$padding_bottom 		= GamxoTheme::$options[$prefix . '_padding_bottom'];
            GamxoTheme::$has_banner     		= GamxoTheme::$options[$prefix . '_banner'];
            GamxoTheme::$has_breadcrumb 		= GamxoTheme::$options[$prefix . '_breadcrumb'];
            GamxoTheme::$bgtype         		= GamxoTheme::$options[$prefix . '_bgtype'];
            GamxoTheme::$bgcolor        		= GamxoTheme::$options[$prefix . '_bgcolor'];
			
            if( !empty( GamxoTheme::$options[$prefix . '_bgimg'] ) ) {
                $attch_url      = wp_get_attachment_image_src( GamxoTheme::$options[$prefix . '_bgimg'], 'full', true );
                GamxoTheme::$bgimg = $attch_url[0];
            } else {
                GamxoTheme::$bgimg = GAMXO_IMG_URL . 'banner.jpg';
            }
			
            GamxoTheme::$pagebgcolor = GamxoTheme::$options[$prefix . '_page_bgcolor'];
            if( !empty( GamxoTheme::$options[$prefix . '_page_bgimg'] ) ) {
                $attch_url      = wp_get_attachment_image_src( GamxoTheme::$options[$prefix . '_page_bgimg'], 'full', true );
                GamxoTheme::$pagebgimg = $attch_url[0];
            }
			
			
        }
    }
}

// Add body class
add_filter( 'body_class', 'gamxo_body_classes' );
if( !function_exists( 'gamxo_body_classes' ) ) {
    function gamxo_body_classes( $classes ) {
		
		// Header
    	if ( GamxoTheme::$options['sticky_menu'] == 1 ) {
			$classes[] = 'sticky-header';
		}
		
        $classes[] = 'header-style-'. GamxoTheme::$header_style;		
        $classes[] = 'footer-style-'. GamxoTheme::$footer_style;

        if ( GamxoTheme::$top_bar == 1 || GamxoTheme::$top_bar == 'on' ){
            $classes[] = 'has-topbar topbar-style-'. GamxoTheme::$top_bar_style;
        }
        
        $classes[] = ( GamxoTheme::$layout == 'full-width' ) ? 'no-sidebar' : 'has-sidebar';
		
		$classes[] = ( GamxoTheme::$layout == 'left-sidebar' ) ? 'left-sidebar' : 'right-sidebar';
        
        if(class_exists('Woocommerce')){
            $classes[] = 'rt-woocommerce';
        }
        if( isset( $_COOKIE["shopview"] ) && $_COOKIE["shopview"] == 'list' ) {
            $classes[] = 'product-list-view';
        } else {
            $classes[] = 'product-grid-view';
        }
		if ( is_singular('post') ) {
			$classes[] =  ' post-detail-' . GamxoTheme::$options['post_style'];
        }
        return $classes;
    }
}