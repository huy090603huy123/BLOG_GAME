<?php
/**
 * @author  RadiusTheme
 * @since   1.0
 * @version 1.0
 */

$primary_color     = GamxoTheme::$options['primary_color'];
$primary_rgb       = GamxoTheme_Helper::hex2rgb( $primary_color ); 
$secondary_color   = GamxoTheme::$options['secondary_color'];
$secondary_rgb     = GamxoTheme_Helper::hex2rgb( $secondary_color );

/*---------------------------------    
INDEX
===================================
#. EL: Section Title
#. EL: Nav and Dot
#. EL: Slider
#. EL: Text/image With Button
#. EL: Post addon
#. EL: Team Layout
#. EL: Widget
#. EL: Others
----------------------------------*/

/*-----------------------
#. EL: Section Title
------------------------*/
?>

<?php if ( !empty ( $primary_color ) ) { ?>
	.rt-section-title.style1 {
		background-color: <?php echo esc_html($primary_color); ?>;
	}
	.rt-section-title.style1:after {
		border-top: 10px solid <?php echo esc_html($primary_color); ?>;
	}
	.rt-section-title.style2:after {
		background-color: <?php echo esc_html($primary_color); ?>;
	}
	.rt-section-title.style3 .entry-sub-title {
		color: <?php echo esc_html($primary_color); ?>;
	}
<?php } ?>

<?php
/*-----------------------
#. EL: Slider Nav
------------------------*/
?>

<?php if ( !empty ( $primary_color ) ) { ?>
	.rt-swiper-nav-2 .swiper-navigation > div,
	.rt-swiper-nav-1 .swiper-navigation > div:hover,
	.rt-swiper-nav-3 .swiper-navigation > div:hover {
		background-color: <?php echo esc_html($primary_color); ?>;
	}
	.rt-swiper-nav-4 .swiper-navigation > div:hover {
		background-color: <?php echo esc_html($primary_color); ?>;
		border: 2px solid <?php echo esc_html($primary_color); ?>;
	}
<?php } ?>
<?php if ( !empty ( $primary_color ) ) { ?>
	.rt-swiper-nav-5 .swiper-navigation > div:hover {
		background-color: <?php echo esc_html($primary_color); ?>;
    	border: 1px solid <?php echo esc_html($primary_color); ?>;
	}
<?php } ?>
<?php if ( !empty ( $secondary_color ) ) { ?>
	.rt-swiper-nav-2 .swiper-navigation > div:hover {
		background-color: <?php echo esc_html($secondary_color); ?>;
	}
<?php } ?>

<?php
/*-----------------------
#. EL: Slider
------------------------*/
?>

<?php if ( !empty ( $primary_color ) ) { ?>
	.rt-swiper-nav-2 .swiper-pagination .swiper-pagination-bullet,
	.rt-swiper-nav-1 .swiper-pagination .swiper-pagination-bullet-active,
	.rt-thumb-slider-vertical .rt-thumnail-area .swiper-pagination .swiper-pagination-progressbar-fill,
	.rt-thumb-slider-horizontal-4 .rt-thumnail-area .swiper-pagination .swiper-pagination-progressbar-fill {
		background: <?php echo esc_html($primary_color); ?>;
	}
<?php } ?>
<?php if ( !empty ( $secondary_color ) ) { ?>
	.rt-swiper-nav-2 .swiper-pagination .swiper-pagination-bullet-active {
		background: <?php echo esc_html($secondary_color); ?>;
	}
<?php } ?>

<?php
/*------------------------------
#. EL: Contact
-------------------------------*/
?>

<?php if ( !empty ( $primary_color ) ) { ?>
	.rt-contact-info .rt-icon {
		color: <?php echo esc_html($primary_color); ?>;
	}
<?php } ?>

<?php
/*------------------------------
#. EL: Text/image With Button
-------------------------------*/
?>

<?php if ( !empty ( $primary_color ) ) { ?>
	.rt-video-layout .rt-video .rt-icon .rt-play,
	.title-text-button ul.single-list li:after,
	.title-text-button ul.dubble-list li:after,
	.title-text-button .subtitle,
	.rt-title-text-button .entry-subtitle,
	.about-image-text .about-content .sub-rtin-title,
	.about-image-text ul li:before,
	.about-image-text ul li:after {
		color: <?php echo esc_html($primary_color); ?>;
	}
	.rt-video-layout .rt-video .rt-icon .rt-play:hover,
	.image-style1 .image-content,
	.rt-title-text-button.barshow .entry-subtitle::before,
	.rt-progress-bar .progress .progress-bar {
		background-color: <?php echo esc_html($primary_color); ?>;
	}
<?php } ?>

<?php if ( !empty ( $secondary_color ) ) { ?>
	.title-text-button.text-style1 .subtitle:after {
		background: <?php echo esc_html($secondary_color); ?>;
	}
<?php } ?>
<?php
/*------------------------------
#. EL: Post addon
--------------------------------*/
?>

<?php if ( !empty ( $primary_color ) ) { ?>
	.rt-category .rt-item .rt-cat-name a:hover,
	.rt-post-tab-style3 .rt-item-list .rt-image::after,
	.rt-post-grid-default .rt-item .post-terms a:hover,
	.rt-post-list-default .rt-item .post-terms a:hover,
	.rt-post-overlay-default .rt-item .post-terms a:hover,
	.rt-post-tab-default .post-terms a:hover,
	.rt-post-slider-default .rt-item .post-terms a:hover,
	.rt-post-grid-default ul.entry-meta li a:hover,
	.rt-post-list-default ul.entry-meta li a:hover,
	.rt-post-tab-default .rt-item-left ul.entry-meta li a:hover, 
	.rt-post-tab-default .rt-item-list ul.entry-meta li a:hover,
	.rt-post-tab-default .rt-item-box ul.entry-meta li a:hover,
	.rt-post-slider-default ul.entry-meta li a:hover,
	.rt-post-overlay-default ul.entry-meta li a:hover {
		color: <?php echo esc_html($primary_color); ?>;
	}
	.rt-post-grid-style3 .rt-item:hover .rt-image::after,
	.rt-post-list-style3 .rt-item:hover .rt-image::after,
	.rt-post-tab .post-cat-tab a.current, 
	.rt-post-tab .post-cat-tab a:hover {
		background-color: <?php echo esc_html($primary_color); ?>;
	}
	.rt-thumb-slider-horizontal .rt-thumnail-area .swiper-pagination .swiper-pagination-progressbar-fill {
		background-color: <?php echo esc_html($primary_color); ?>;
	}
<?php } ?>

<?php
/*------------------------------
#. EL: Team Layout
--------------------------------*/
?>

<?php if ( !empty ( $primary_color ) ) { ?>
	.team-multi-layout-3 .team-item .mask-wrap .team-social li a:hover,
	.team-multi-layout-3 .team-item .mask-wrap .team-title a:hover,
	.team-single .team-info a:hover,
	.team-default .team-content .team-title a:hover,
	.team-multi-layout-2 .team-social li a {
		color: <?php echo esc_html( $primary_color );?>;
	}
	.team-multi-layout-3 .team-item .mask-wrap .top-content:after,
	.team-multi-layout-1 .team-item .team-social li a:hover,
	.team-multi-layout-2 .team-social li a:hover,
	.team-single .team-single-content .team-content ul.team-social li a:hover,
	.rt-skills .rt-skill-each .progress .progress-bar {
		background-color: <?php echo esc_html($primary_color); ?>;
	}
<?php } ?>

<?php
/*------------------------------
#. EL: Widget
--------------------------------*/
?>

<?php if ( !empty ( $primary_color ) ) { ?>
	.fixed-sidebar-left .elementor-widget-wp-widget-nav_menu ul > li > a:hover,
	.fix-bar-bottom-copyright .rt-about-widget ul li a:hover, 
	.fixed-sidebar-left .rt-about-widget ul li a:hover {
		color: <?php echo esc_html( $primary_color );?>;
	}
<?php } ?>

<?php if ( !empty ( $secondary_color ) ) { ?>
	.element-side-title h5:after {
	    background: <?php echo esc_html( $secondary_color );?>;
	}
<?php } ?>
<?php
/*------------------------------
#. EL: Others
--------------------------------*/
?>

<?php if ( !empty ( $primary_color ) ) { ?>
	.rtin-address-default .rtin-item .rtin-icon,
	.rtin-story .story-layout .story-box-layout .rtin-year,
	.apply-item .apply-footer .job-meta .item .primary-text-color,
	.apply-item .job-button .button-style-2 {
		color: <?php echo esc_html( $primary_color );?>;
	}
	.img-content-left .title-small,
	.img-content-right .title-small,
	.multiscroll-wrapper .ms-social-link li a:hover,
	.multiscroll-wrapper .ms-copyright a:hover {
		color: <?php echo esc_html( $primary_color );?>;
	}
	.ms-menu-list li.active {
		background: <?php echo esc_html( $primary_color );?>;
	}
	.rtin-contact-info .rtin-text a:hover {
		color: <?php echo esc_html( $primary_color );?>;
	}
	.rt-image-style1 .entry-content .author-social li a:hover {
		color: <?php echo esc_html( $primary_color );?>;
	}
	.rt-counter .rt-item .rt-title:after {
		background-color: <?php echo esc_html( $primary_color );?>;
	}
<?php } ?>



