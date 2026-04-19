<?php
$f1_wc1 = GamxoTheme::$options['f1_wc1'];
$f1_wc2 = GamxoTheme::$options['f1_wc2'];
$f1_wc3 = GamxoTheme::$options['f1_wc3'];
$f1_wc4 = GamxoTheme::$options['f1_wc4'];

$gamxo_socials = GamxoTheme_Helper::socials();

if( !empty( GamxoTheme::$options['footer1_bg_img'] ) ) {
	$f1_bg = wp_get_attachment_image_src( GamxoTheme::$options['footer1_bg_img'], 'full', true );
	$footer1_bg_img = $f1_bg[0];
}else {
	$footer1_bg_img = GAMXO_IMG_URL . 'footer_bg.jpg';
}

if ( GamxoTheme::$options['footer1_bg_type'] == 'footer1_bg_color' ) {
	if (!empty ( GamxoTheme::$options['footer1_bg_color'] )) {
		$gamxo_bg = 'background:' . GamxoTheme::$options['footer1_bg_color'];
	} else {
		$gamxo_bg = '';
	}
} else {
	$gamxo_bg = 'background:' . 'url(' . $footer1_bg_img . ') no-repeat center bottom / cover';
}
$bgc = '';
if ( GamxoTheme::$options['footer1_bg_type'] == 'footer1_bg_img' ) {
	$bgc = 'footer-bg-opacity footer-1';
}
?>

<div class="footer-top-area <?php echo esc_attr( $bgc ); ?>" style="<?php echo esc_html( $gamxo_bg ); ?>">
	<?php if ( is_active_sidebar( 'footer-style-1-1' ) && GamxoTheme::$footer_area == 1 ) { ?>
	<div class="footer-content-area">
		<div class="container">			
			<div class="row">
				<?php if ( is_active_sidebar( 'footer-style-1-1' ) ) { ?>
				<div class="col-xl-<?php echo esc_attr( $f1_wc1 ); ?> col-lg-6 col-12">
					<?php dynamic_sidebar( 'footer-style-1-1' ); ?>
				</div>
				<?php } if ( is_active_sidebar( 'footer-style-1-2' ) ) { ?>
				<div class="col-xl-<?php echo esc_attr( $f1_wc2 ); ?> col-lg-6 col-12">
					<?php dynamic_sidebar( 'footer-style-1-2' ); ?>
				</div>
				<?php } if ( is_active_sidebar( 'footer-style-1-3' ) ) { ?>
				<div class="col-xl-<?php echo esc_attr( $f1_wc3 ); ?> col-lg-6 col-12">
					<?php dynamic_sidebar( 'footer-style-1-3' ); ?>
				</div>
				<?php } if ( is_active_sidebar( 'footer-style-1-4' ) ) { ?>
				<div class="col-xl-<?php echo esc_attr( $f1_wc4 ); ?> col-lg-6 col-12">
					<?php dynamic_sidebar( 'footer-style-1-4' ); ?>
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

