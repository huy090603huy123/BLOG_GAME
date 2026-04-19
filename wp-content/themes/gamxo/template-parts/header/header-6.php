<?php
/**
 * @author  RadiusTheme
 * @since   1.0
 * @version 1.0
 */

$nav_menu_args = GamxoTheme_Helper::nav_menu_args();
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
<div class="header-menu" id="header-middlebar">
	<div class="container">
		<div class="logo-ad-wrap d-flex align-items-center justify-content-between">
			<div class="site-branding">				
				<a class="dark-logo" href="<?php echo esc_url( home_url( '/' ) );?>"><?php echo wp_kses( $gamxo_dark_logo, 'allow_link' ); ?></a>
				<a class="light-logo" href="<?php echo esc_url( home_url( '/' ) );?>"><?php echo wp_kses( $gamxo_light_logo, 'allow_link' ); ?></a>
			</div>
			<?php if ( GamxoTheme::$options['before_head_ad_option'] ) { ?>
			<div class="header-before-ad">
				<?php if ( GamxoTheme::$options['before_ad_type'] == 'before_adimage' ) { ?>
				<?php if (GamxoTheme::$options['before_ad_img_link']){
					$target = GamxoTheme::$options['before_ad_img_target']? 'target="_blank"':'';
					echo '<a '.$target.'  href="'.esc_url( GamxoTheme::$options['before_ad_img_link'] ).'">'.wp_get_attachment_image( GamxoTheme::$options['before_adimage'], 'full' ).'</a>';

				} else {
					echo wp_get_attachment_image( GamxoTheme::$options['before_adimage'], 'full' );
				} ?>
				<?php } else {
					echo GamxoTheme::$options['before_adcustom'];
				} ?>		
			</div>
			<?php } ?>
		</div>
	</div>
</div>

<div class="header-menu" id="header-menu">
	<div class="container">
		<div class="menu-full-wrap">
			<?php if ( GamxoTheme::$options['vertical_menu_icon'] ) { ?>
			<div class="header-icon-area">	
				<?php if ( GamxoTheme::$options['vertical_menu_icon'] ) { ?>
					<?php get_template_part( 'template-parts/header/icon', 'offcanvas' );?>
				<?php } ?>
			</div>
			<?php } ?>
			<div class="menu-wrap">
				<div id="site-navigation" class="main-navigation">
					<?php wp_nav_menu( $nav_menu_args );?>
				</div>
			</div>
			<?php if ( GamxoTheme::$options['cart_icon'] || GamxoTheme::$options['search_icon'] ) { ?>
			<div class="header-icon-area">
				<?php if ( GamxoTheme::$options['search_icon'] ) { ?>
				<div class="header-search-six">
					<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) )  ?>" class="search-form">
						<input required="" type="text" id="search-form-5f51fb188e3b0" class="search-field" placeholder="<?php esc_attr_e( 'Search …', 'gamxo');?>" value="" name="s">
						<button class="search-button" type="submit">
							<i class="fa fa-search" aria-hidden="true"></i>
						</button>
					</form>
				</div>	
				<?php } ?>	
				<?php if ( GamxoTheme::$options['cart_icon'] ) { ?>
					<?php get_template_part('template-parts/header/icon', 'cart');?>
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