<?php
/**
 * @author  RadiusTheme
 * @since   1.0
 * @version 1.0
 */

// Layout class
if ( GamxoTheme::$layout == 'full-width' ) {
	$gamxo_layout_class = 'col-12';
}
else{
	$gamxo_layout_class = GamxoTheme_Helper::has_active_widget();
}
$gamxo_has_entry_meta  = ( GamxoTheme::$options['post_date'] || GamxoTheme::$options['post_author_name'] || GamxoTheme::$options['post_comment_num'] || ( GamxoTheme::$options['post_length'] && function_exists( 'gamxo_reading_time' ) ) || GamxoTheme::$options['post_published'] && function_exists( 'gamxo_get_time' ) || ( GamxoTheme::$options['post_view'] && function_exists( 'gamxo_views' ) ) ) ? true : false;

$gamxo_comments_number = number_format_i18n( get_comments_number() );
$gamxo_comments_html = $gamxo_comments_number == 1 ? esc_html__( 'Comment' , 'gamxo' ) : esc_html__( 'Comments' , 'gamxo' );
$gamxo_comments_html = '<span class="comment-number">'. $gamxo_comments_number .'</span> '. $gamxo_comments_html;
$gamxo_author_bio = get_the_author_meta( 'description' );

$gamxo_time_html       = sprintf( '<span>%s</span><span>%s</span>', get_the_time( 'd' ), get_the_time( 'M' ), get_the_time( 'Y' ) );
$gamxo_time_html       = apply_filters( 'gamxo_single_time', $gamxo_time_html );
$youtube_link = get_post_meta( get_the_ID(), 'gamxo_youtube_link', true );

if ( empty(has_post_thumbnail() ) ) {
	$img_class ='no-image';
}else {
	$img_class ='show-image';
}

if( GamxoTheme::$options['image_blend'] == 'normal' ) {
	$blend = 'normal';
}else {
	$blend = 'blend';
}

if ( GamxoTheme::$layout == 'left-sidebar' ) {
	$sidebar_order = 'order-lg-2 order-md-1 order-1';
} else {
	$sidebar_order = 'no-order';
}

?>
<?php get_header(); ?>

<div id="primary" class="content-area <?php echo esc_attr($blend); ?>">
	<?php if ( GamxoTheme::$options['before_post_ad_option'] ) { ?>
	<div class="content-top-ad">
		<div class="container">
			<div class="content-top-ad-item">
				<?php if ( GamxoTheme::$options['ad_before_post_type'] == 'post_before_adimage' ) { ?>
				<?php if (GamxoTheme::$options['post_before_ad_img_link']){
					$target = GamxoTheme::$options['post_before_ad_img_target']? 'target="_blank"':'';
					echo '<a '.$target.'  href="'.esc_url( GamxoTheme::$options['post_before_ad_img_link'] ).'">'.wp_get_attachment_image( GamxoTheme::$options['post_before_adimage'], 'full' ).'</a>';

				} else {
					echo wp_get_attachment_image( GamxoTheme::$options['post_before_adimage'], 'full' );
				}?>	

				<?php } else {
					echo GamxoTheme::$options['post_before_adcustom'];
				} ?>		
			</div>
		</div>
	</div>
	<?php } ?>

	<input type="hidden" id="gamxo-cat-ids" value="<?php echo implode(',', wp_get_post_categories( get_the_ID(), array( 'fields' => 'ids' ) ) ); ?>">

	<?php if ( GamxoTheme::$options['post_style'] == 'style1' ) { ?>
		<div id="contentHolder">
			<div class="container">
				<div class="row">				
					<?php if ( GamxoTheme::$layout == 'left-sidebar' ) { get_sidebar(); } ?>
						<div class="<?php echo esc_attr( $gamxo_layout_class );?> <?php echo esc_attr( $sidebar_order ) ?>">
							<main id="main" class="site-main"> 
								<div class="rt-sidebar-space <?php echo ( GamxoTheme::$options['scroll_post_enable'] == 1 ) ? esc_attr( 'ajax-scroll-post' ) : ''; ?>">
								<?php while ( have_posts() ) : the_post(); ?>
									<?php get_template_part( 'template-parts/content-single', get_post_format() );?>						
								<?php endwhile; ?> 
								</div> 
							</main>
						</div>
					<?php if ( GamxoTheme::$layout == 'right-sidebar' ) { get_sidebar(); }	?>
				</div>
			</div>
		</div>
	<?php } else if ( GamxoTheme::$options['post_style'] == 'style2' ) { ?>
		<div id="contentHolder">
		<div class="post-detail-style2">
			<div class="container">
				<div class="entry-thumbnail-area <?php echo esc_attr($img_class); ?>">
					<?php if ( GamxoTheme::$options['post_featured_image'] == true ) { ?>
					<?php if ( has_post_thumbnail() ) { ?>
						<?php the_post_thumbnail( 'full' ); ?><?php } ?><?php } ?>
					<?php if ( ( 'video' == get_post_format( $id ) && !empty( $youtube_link ) ) ) { ?>
						<div class="rt-video video-btn-wrap position-center"><a class="rt-play play-btn size-md rt-video-popup" href="<?php echo esc_url( $youtube_link );?>"><i class="fas fa-play"></i></a></div>
					<?php } ?>
					<div class="entry-header">						
						<?php if ( GamxoTheme::$options['post_cats'] ) { ?>
							<span class="entry-categories style-1"><?php echo gamxo_category_prepare(); ?></span>
						<?php } ?>
						<h1 class="entry-title title-size-xl title-light-color"><?php the_title();?></h1>
						<?php if ( $gamxo_has_entry_meta ) { ?>
						<ul class="entry-meta meta-light-color">				
							<?php if ( GamxoTheme::$options['post_date'] ) { ?>
							<li><i class="far fa-calendar-alt"></i><?php echo get_the_date(); ?></li>	
							<?php } if ( GamxoTheme::$options['post_author_name'] ) { ?>	
							<li class="post-author"><i class="far fa-user"></i><?php esc_html_e( 'by ', 'gamxo' );?><?php the_author_posts_link(); ?></li>							
							<?php } if ( GamxoTheme::$options['post_comment_num'] ) { ?>
							<li><i class="far fa-comments"></i><?php echo wp_kses( $gamxo_comments_html , 'alltext_allow' ); ?></li>
							<?php } if ( GamxoTheme::$options['post_length'] && function_exists( 'gamxo_reading_time' ) ) { ?>
							<li class="meta-reading-time meta-item"><i class="far fa-clock"></i><?php echo gamxo_reading_time(); ?></li>
							<?php } if ( GamxoTheme::$options['post_view'] && function_exists( 'gamxo_views' ) ) { ?>
							<li><i class="fas fa-signal"></i><span class="meta-views meta-item "><?php echo gamxo_views(); ?></span></li>
							<?php } if ( GamxoTheme::$options['post_published'] && function_exists( 'gamxo_get_time' ) ) { ?>	
							<li><i class="fas fa-clock"></i><?php echo gamxo_get_time(); ?></li>
							<?php } ?>
						</ul>
						<?php } ?>	
					</div>		
				</div>
			</div>
		</div>

		<div class="container">
			<div class="row">
				<?php if ( GamxoTheme::$layout == 'left-sidebar' ) { get_sidebar(); } ?>
					<div class="<?php echo esc_attr( $gamxo_layout_class );?> <?php echo esc_attr( $sidebar_order ) ?>">
						<main id="main" class="site-main">
							<div class="rt-sidebar-space <?php echo ( GamxoTheme::$options['scroll_post_enable'] == 1 ) ? esc_attr( 'ajax-scroll-post' ) : ''; ?>">
							<?php while ( have_posts() ) : the_post(); ?>
								<?php get_template_part( 'template-parts/content-single-2', get_post_format() );?>						
							<?php endwhile; ?>
							</div>
						</main>
					</div>
				<?php if ( GamxoTheme::$layout == 'right-sidebar' ) { get_sidebar(); }	?>
			</div>
		</div>
			</div>
	<?php } ?>
</div>
<?php get_footer(); ?>