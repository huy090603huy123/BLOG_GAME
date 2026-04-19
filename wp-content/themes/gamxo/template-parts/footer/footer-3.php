<?php
$f3_wc1 = GamxoTheme::$options['f3_wc1'];
$f3_wc2 = GamxoTheme::$options['f3_wc2'];
$f3_wc3 = GamxoTheme::$options['f3_wc3'];
$f3_wc4 = GamxoTheme::$options['f3_wc4'];

$gamxo_socials = GamxoTheme_Helper::socials();

if( !empty( GamxoTheme::$options['footer3_bg_img'] ) ) {
	$f3_bg = wp_get_attachment_image_src( GamxoTheme::$options['footer3_bg_img'], 'full', true );
	$footer3_bg_img = $f3_bg[0];
}else {
	$footer3_bg_img = GAMXO_IMG_URL . 'footer_bg2.jpg';
}

if ( GamxoTheme::$options['footer3_bg_type'] == 'footer3_bg_color' ) {
	if (!empty ( GamxoTheme::$options['footer3_bg_color'] )) {
		$gamxo_bg = 'background:' . GamxoTheme::$options['footer3_bg_color'];
	} else {
		$gamxo_bg = '';
	}
} else {
	$gamxo_bg = 'background:' . 'url(' . $footer3_bg_img . ') no-repeat center bottom / cover';
}
$bgc = '';
if ( GamxoTheme::$options['footer3_bg_type'] == 'footer3_bg_img' ) {
	$bgc = 'footer-bg-opacity footer-3';
}
?>

<div class="footer-top-area <?php echo esc_attr( $bgc ); ?>" style="<?php echo esc_html( $gamxo_bg ); ?>">
	<?php if ( is_active_sidebar( 'footer-style-3-1' ) && GamxoTheme::$footer_area == 1 ) { ?>
	<div class="footer-content-area">
		<div class="container">			
			<div class="row">
				<?php if ( is_active_sidebar( 'footer-style-3-1' ) ) { ?>
				<div class="col-xl-<?php echo esc_attr( $f3_wc1 ); ?> col-lg-6 col-12">
					<?php dynamic_sidebar( 'footer-style-3-1' ); ?>
				</div>
				<?php } if ( is_active_sidebar( 'footer-style-3-2' ) ) { ?>
				<div class="col-xl-<?php echo esc_attr( $f3_wc2 ); ?> col-lg-6 col-12">
					<?php dynamic_sidebar( 'footer-style-3-2' ); ?>
				</div>
				<?php } if ( is_active_sidebar( 'footer-style-3-3' ) ) { ?>
				<div class="col-xl-<?php echo esc_attr( $f3_wc3 ); ?> col-lg-6 col-12">
					<?php dynamic_sidebar( 'footer-style-3-3' ); ?>
				</div>
				<?php } if ( is_active_sidebar( 'footer-style-3-4' ) ) { ?>
				<div class="col-xl-<?php echo esc_attr( $f3_wc4 ); ?> col-lg-6 col-12">
					<?php dynamic_sidebar( 'footer-style-3-4' ); ?>
				</div>
				<?php } ?>			
			</div>			
		</div>
	</div>
	<?php } ?>
	<?php if ( GamxoTheme::$copyright_area == 1 ) { ?>
	<div class="footer-copyright-area">
		<div class="container">
			<div class="copyright"><?php echo wp_kses( GamxoTheme::$options['copyright_text'] , 'allow_link' );?></div>
		</div>
	</div>
	<?php } ?>
</div>

