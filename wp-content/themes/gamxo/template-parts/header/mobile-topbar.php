<?php
/**
 * @author  RadiusTheme
 * @since   1.0
 * @version 1.0
 */

$gamxo_socials = GamxoTheme_Helper::socials();

$gamxo_mobile_meta  = ( GamxoTheme::$options['mobile_date'] || GamxoTheme::$options['mobile_phone'] || GamxoTheme::$options['mobile_email'] || GamxoTheme::$options['mobile_address'] || GamxoTheme::$options['mobile_social'] && $gamxo_socials ) ? true : false;

?>
<?php if ( $gamxo_mobile_meta ) { ?>
<div class="mobile-top-bar" id="mobile-top-fix">
	<div class="header-top">
		<?php if ( GamxoTheme::$options['mobile_date'] ) { ?>
		<div>
			<div class="icon-left">
			<i class="far fa-calendar-alt"></i>
			</div>
			<div class="info"><span class="info-text"><?php echo date_i18n( get_option('date_format') ); ?></span></div>
		</div>
		<?php } ?>

		<?php if ( GamxoTheme::$options['mobile_phone'] ) { ?>
		<div>
			<div class="icon-left">
			<i class="fas fa-phone-alt"></i>
			</div>
			<div class="info"><span class="info-text"><a href="tel:<?php echo esc_attr( GamxoTheme::$options['phone'] );?>"><?php echo wp_kses( GamxoTheme::$options['phone'] , 'alltext_allow' );?></a></span></div>
		</div>
		<?php } ?>			
		<?php if ( GamxoTheme::$options['mobile_email'] ) { ?>
		<div>
			<div class="icon-left">
			<i class="far fa-envelope"></i>
			</div>
			<div class="info"><span class="info-text"><a href="mailto:<?php echo esc_attr( GamxoTheme::$options['email'] );?>"><?php echo wp_kses( GamxoTheme::$options['email'] , 'alltext_allow' );?></a></span></div>
		</div>
		<?php } ?>
		<?php if ( GamxoTheme::$options['mobile_address'] ) { ?>
		<div>
			<div class="icon-left">
			<i class="fas fa-map-marker-alt"></i>
			</div>
			<div class="info"><span class="info-text"><?php echo wp_kses( GamxoTheme::$options['address'] , 'alltext_allow' );?></span></div>
		</div>
		<?php } ?>
	</div>
	<?php if ( GamxoTheme::$options['mobile_social'] && $gamxo_socials ) { ?>
		<ul class="header-social">
			<?php foreach ( $gamxo_socials as $gamxo_social ): ?>
				<li><a target="_blank" href="<?php echo esc_url( $gamxo_social['url'] );?>"><i class="fab <?php echo esc_attr( $gamxo_social['icon'] );?>"></i></a></li>
			<?php endforeach; ?>
		</ul>
	<?php } ?>
</div>
<?php } ?>