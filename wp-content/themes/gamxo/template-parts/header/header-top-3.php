<?php
/**
 * @author  RadiusTheme
 * @since   1.0
 * @version 1.0
 */

$gamxo_socials = GamxoTheme_Helper::socials();

?>

<div id="tophead" class="header-top-bar d-flex align-items-center">
	<div class="container">
		<div class="top-bar-wrap">
			<?php  if ( !empty( GamxoTheme::$options['phone_show'] || GamxoTheme::$options['email_show'] || GamxoTheme::$options['address_show'] ) ) { ?>	
			<div class="tophead-left">
				<?php if ( ( GamxoTheme::$options['phone_show'] == 1 ) && !empty( GamxoTheme::$options['phone'] ) ) { ?>
				<div class="tophead-item header-link-item">
					<div class="header-icon-box"><i class="fas fa-phone-alt"></i></div>
					<div class="phone-label header-plain-text">
						<?php if ( !empty ( GamxoTheme::$options['phone_label'] ) ) { ?>
						<?php echo wp_kses( GamxoTheme::$options['phone_label'] , 'alltext_allow' );?> :
						<?php } ?>
					</div>
					<a href="tel:<?php echo esc_attr( GamxoTheme::$options['phone'] );?>"><?php echo esc_html( GamxoTheme::$options['phone'] );?></a>
				</div>
				<?php } ?>
				<?php if ( (GamxoTheme::$options['email_show'] == 1 ) && !empty( GamxoTheme::$options['email'] ) ) { ?>
				<div class="tophead-item header-link-item"><div class="header-icon-box"><i class="fas fa-envelope"></i></div><a href="mailto:<?php echo esc_attr( GamxoTheme::$options['email'] );?>"><?php echo esc_html( GamxoTheme::$options['email'] );?></a></div>
				<?php } ?>
				<?php if ( GamxoTheme::$options['address_show'] ) { ?>
				<div class="tophead-item"><div class="header-icon-box"><i class="fas fa-map-marker-alt"></i></div><div class="header-plain-text"><?php echo wp_kses( GamxoTheme::$options['address'] , 'alltext_allow' );?>
				</div>
				</div>
				<?php } ?>
			</div>
			<?php } ?>
			<?php if ( GamxoTheme::$options['social_show'] ) { ?>	
			<div class="tophead-right">
				<div class="tophead-item header-link-item">				
					<ul class="tophead-social">
						<?php foreach ( $gamxo_socials as $gamxo_social ): ?>
						<li><a target="_blank" href="<?php echo esc_url( $gamxo_social['url'] );?>"><i class="fab <?php echo esc_attr( $gamxo_social['icon'] );?>"></i></a></li>
						<?php endforeach; ?>
					</ul>					
				</div>
			</div>
			<?php } ?>
		</div>
	</div>
</div>