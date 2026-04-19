<?php
/**
 * @author  RadiusTheme
 * @since   1.0
 * @version 1.0
 */

$nav_menu_args = GamxoTheme_Helper::nav_menu_args();
$gamxo_socials = GamxoTheme_Helper::socials();

// Logo
if( !empty( GamxoTheme::$options['logo'] ) ) {
	$logo_dark = wp_get_attachment_image( GamxoTheme::$options['logo'], 'full' );
	$gamxo_dark_logo = $logo_dark;
}else {
	$gamxo_dark_logo = get_bloginfo( 'name' ); 
}

if( !empty( GamxoTheme::$options['logo_light'] ) ) {
	$logo_lights = wp_get_attachment_image( GamxoTheme::$options['logo_light'], 'full' );
	$gamxo_light_logo = $logo_lights;
}else {
	$gamxo_light_logo = get_bloginfo( 'name' );
}

?>
<div id="sticky-placeholder"></div>
<div class="header-menu" id="header-menu">
	<div class="container">		
		<div class="menu-full-wrap">
			<div class="site-branding">
				<a class="dark-logo" href="<?php echo esc_url( home_url( '/' ) );?>"><?php echo wp_kses( $gamxo_dark_logo, 'allow_link' ); ?></a>
				<a class="light-logo" href="<?php echo esc_url( home_url( '/' ) );?>"><?php echo wp_kses( $gamxo_light_logo, 'allow_link' ); ?></a>
			</div>
			<div class="menu-wrap">
				<div id="site-navigation" class="main-navigation">
					<?php if ( has_nav_menu( 'primary' ) ) { 
		             	wp_nav_menu( $nav_menu_args );
		            } else {
		              	if ( is_user_logged_in() ) {
		                	echo '<ul id="menu" class="nav fallbackcd-menu-item"><li><a class="fallbackcd" href="' . esc_url( admin_url( 'nav-menus.php' ) ) . '">' . esc_html__( 'Add a menu', 'gamxo' ) . '</a></li></ul>';
		              	}
		            } ?>
				</div>
			</div>
			<?php if ( GamxoTheme::$options['cart_icon'] || GamxoTheme::$options['search_icon'] || GamxoTheme::$options['vertical_menu_icon'] ) { ?>
			<div class="header-icon-area">	
				<?php if ( GamxoTheme::$options['cart_icon'] ) { ?>
					<?php get_template_part('template-parts/header/icon', 'cart');?>			
				<?php } if ( GamxoTheme::$options['search_icon'] ) { ?>
					<?php get_template_part( 'template-parts/header/icon', 'search' );?>
				<?php } if ( GamxoTheme::$options['vertical_menu_icon'] ) { ?>
					<?php get_template_part( 'template-parts/header/icon', 'offcanvas' );?>
				<?php } ?>
			</div>
			<?php } ?>
		</div>
	</div>
</div>
<div class="container">
	<?php if ( GamxoTheme::$options['head_ad_option'] ) { ?>
	<div class="header-after-ad">
		<?php if ( GamxoTheme::$options['ad_type'] == 'adimage' ) { ?>
		<?php if (GamxoTheme::$options['ad_img_link']){
			$target = GamxoTheme::$options['ad_img_target']? 'target="_blank"':'';
			echo '<a '.$target.'  href="'.esc_url( GamxoTheme::$options['ad_img_link'] ).'">'.wp_get_attachment_image( GamxoTheme::$options['adimage'], 'full' ) . '</a>';

		} else {
			echo wp_get_attachment_image( GamxoTheme::$options['adimage'], 'full' );
		} ?>
		<?php } else {
			echo GamxoTheme::$options['adcustom'];
		} ?>		
	</div>
	<?php } ?>
</div>