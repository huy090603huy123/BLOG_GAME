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

$topbar_menu2 = GamxoTheme::$options['topbar_menu2'];
$nav_topmenu_args = array( 'menu' => $topbar_menu2, 'container' => 'nav', 'depth' => 1 );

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
					echo '<a '.$target.'  href="'.esc_url( GamxoTheme::$options['before_ad_img_link'] ).'">'.wp_get_attachment_image( GamxoTheme::$options['before_adimage'], 'full' ) . '</a>';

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
	<div class="menu-full-wrap">
		<div class="container">
			<div class="d-flex align-items-center justify-content-between">
				<div class="menu-wrap">
					<div id="site-navigation" class="main-navigation">
						<?php wp_nav_menu( $nav_menu_args );?>
					</div>
				</div>
				<div class="d-flex align-items-center gap-4">
					<?php  if ( !empty( GamxoTheme::$options['phone_show'] || GamxoTheme::$options['menu_show2'] ) ) { ?>	
					<div class="d-lg-none d-xl-flex align-items-center">
						<?php if ( ( GamxoTheme::$options['phone_show'] == 1 ) && !empty( GamxoTheme::$options['phone'] ) ) { ?>
						<div class="ms-4 d-flex align-items-center tophead-item header-link-item">
							<div class="header-icon-box me-2"><i class="fas fa-phone-alt"></i></div>
							<div class="phone-label header-plain-text me-1">
								<?php if ( !empty ( GamxoTheme::$options['phone_label'] ) ) { ?>
								<?php echo wp_kses( GamxoTheme::$options['phone_label'] , 'alltext_allow' );?> :
								<?php } ?>
							</div>
							<a href="tel:<?php echo esc_attr( GamxoTheme::$options['phone'] );?>"><?php echo esc_html( GamxoTheme::$options['phone'] );?></a>
						</div>
						<?php } ?>
						<?php if ( (GamxoTheme::$options['menu_show2'] == 1 ) && !empty( GamxoTheme::$options['topbar_menu2'] ) ) { ?>
						<div class="ms-4 d-flex align-items-center tophead-item header-link-item"><div class="header-icon-box me-2"><i class="far fa-user"></i></div><?php wp_nav_menu( $nav_topmenu_args );?></div>
						<?php } ?>						
					</div>
					<?php } ?>
					<?php if ( GamxoTheme::$options['cart_icon'] || GamxoTheme::$options['search_icon'] || GamxoTheme::$options['vertical_menu_icon'] ) { ?>
					<div class="header-icon-area">	
						<?php if ( GamxoTheme::$options['cart_icon'] ) { ?>
							<?php get_template_part('template-parts/header/icon', 'cart');?>			
						<?php } if ( !empty( GamxoTheme::$options['search_icon'] ) ) { ?>
							<?php get_template_part( 'template-parts/header/icon', 'search' );?>
						<?php } if ( !empty(GamxoTheme::$options['vertical_menu_icon'] ) ) { ?>
							<?php get_template_part( 'template-parts/header/icon', 'offcanvas' );?>
						<?php } ?>
					</div>
					<?php } ?>
				</div>
			</div>			
		</div>
	</div>
</div>