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
		<?php if ( GamxoTheme::$options['ticker_enable'] ) {  ?>
			<div class="rt-news-ticker-holder">
				<div class="header-icon-box"><i class="fas fa-bolt icon"></i></div><?php gamxo_news_ticker(); ?>			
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