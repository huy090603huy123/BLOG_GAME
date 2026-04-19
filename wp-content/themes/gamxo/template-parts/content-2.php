<?php
/**
 * @author  RadiusTheme
 * @since   1.0
 * @version 1.0
 */
$ul_class = $post_classes = '';

$thumb_size = 'gamxo-size6';

$gamxo_has_entry_meta  = ( GamxoTheme::$options['blog_date'] || GamxoTheme::$options['blog_author_name'] || GamxoTheme::$options['blog_comment_num'] || GamxoTheme::$options['blog_length'] && function_exists( 'gamxo_reading_time' ) || GamxoTheme::$options['blog_view'] && function_exists( 'gamxo_views' ) ) ? true : false;

$gamxo_time_html = sprintf( '<span>%s</span> <span>%s</span>', get_the_time( 'd' ), get_the_time( 'M' ), get_the_time( 'Y' ) );

$gamxo_comments_number = number_format_i18n( get_comments_number() );
$gamxo_comments_html = $gamxo_comments_number == 1 ? esc_html__( 'Comment' , 'gamxo' ) : esc_html__( 'Comments' , 'gamxo' );
$gamxo_comments_html = '<span class="comment-number">'. $gamxo_comments_number .'</span> ' . $gamxo_comments_html;

$thumbnail = false;

$wow = GamxoTheme::$options['blog_animation'];
$effect = GamxoTheme::$options['blog_animation_effect'];

if (  GamxoTheme::$layout == 'right-sidebar' || GamxoTheme::$layout == 'left-sidebar' ){
	$post_classes = array( 'col-xl-6 col-lg-12 col-md-6 col-12 blog-layout-2 ' . $wow . ' ' . $effect );
	$ul_class = 'side_bar';
} else {
	$post_classes = array( 'col-xl-4 col-md-6 col-12 blog-layout-2 ' . $wow . ' ' . $effect );
	$ul_class = '';
}

if ( empty( has_post_thumbnail() ) ) {
	$img_class ='no-image';
}else {
	$img_class ='show-image';
}

if( GamxoTheme::$options['display_no_preview_image'] == '1' ) {
	$preview = 'show-preview';
}else {
	$preview = 'no-preview';
}

if( GamxoTheme::$options['image_blend'] == 'normal' ) {
	$blend = 'normal';
}else {
	$blend = 'blend';
}

$id = get_the_ID();
$content = get_the_content();
$content = apply_filters( 'the_content', $content );
$content = wp_trim_words( get_the_excerpt(), GamxoTheme::$options['post_content_limit'], '.' );
$youtube_link = get_post_meta( get_the_ID(), 'gamxo_youtube_link', true );

?>
<div id="post-<?php the_ID(); ?>" <?php post_class( $post_classes ); ?> data-wow-duration="1.5s">
	<div class="blog-box <?php echo esc_attr($img_class); ?> <?php echo esc_attr($preview); ?>">
		<?php if ( ( 'video' == get_post_format( $id ) && !empty( $youtube_link ) ) || ( !empty( has_post_thumbnail() ) || GamxoTheme::$options['display_no_preview_image'] == '1') ) { ?>
		<div class="blog-img-holder <?php echo esc_attr($blend); ?>">
			<?php if ( ( 'video' == get_post_format( $id ) && !empty( $youtube_link ) ) ) { ?>
				<div class="rt-video video-btn-wrap position-top-left">
					<a class="rt-play play-btn size-md rt-video-popup" href="<?php echo esc_url( $youtube_link );?>"><i class="fas fa-play"></i></a>
				</div>
			<?php } ?>
			<?php if ( !empty ( has_post_thumbnail() ) || GamxoTheme::$options['display_no_preview_image'] == '1') { ?>
			<a class="figure-overlay" href="<?php the_permalink(); ?>">
			<?php if ( has_post_thumbnail() ) { ?>
			<?php the_post_thumbnail( $thumb_size, ['class' => ''] ); ?>
				<?php } elseif ( GamxoTheme::$options['display_no_preview_image'] == '1' ) {
					echo '<img class="wp-post-image" src="'.GAMXO_ASSETS_URL.'element/noimage_560X680.jpg" alt="'. the_title_attribute( array( 'echo'=> false ) ) .'">';
				} ?>
			</a>
			<?php } ?>
		</div>
		<?php } ?>
		<div class="entry-content">
			<?php if ( GamxoTheme::$options['blog_cats'] ) { ?>
				<span class="entry-categories style-1"><?php echo gamxo_category_prepare(); ?></span>
			<?php } ?>	
			<?php if ( $gamxo_has_entry_meta ) { ?>			
			<ul class="entry-meta meta-light-color">
				<?php if ( GamxoTheme::$options['blog_date'] ) { ?>	
				<li class="post-date"><i class="far fa-calendar-alt"></i><?php echo get_the_date(); ?></li>
				<?php } if ( GamxoTheme::$options['blog_author_name'] ) { ?>
				<li class="post-author"><i class="far fa-user"></i><?php esc_html_e( 'by ', 'gamxo' );?><?php the_author_posts_link(); ?></li>								
				<?php } if ( GamxoTheme::$options['blog_comment_num'] ) { ?>
				<li class="post-comment"><i class="far fa-comments"></i><a href="<?php echo get_comments_link( get_the_ID() ); ?>"><?php echo wp_kses( $gamxo_comments_html , 'alltext_allow' );?></a></li>
				<?php } if ( GamxoTheme::$options['blog_length'] && function_exists( 'gamxo_reading_time' ) ) { ?>
				<li class="post-reading-time meta-item"><i class="far fa-clock"></i><?php echo gamxo_reading_time(); ?></li>
				<?php } if ( GamxoTheme::$options['blog_view'] && function_exists( 'gamxo_views' ) ) { ?>
				<li><span class="post-views meta-item "><i class="fas fa-signal"></i><?php echo gamxo_views(); ?></span></li>
				<?php } ?>
			</ul>
			<?php } ?>
			<h3 class="entry-title title-size-lg title-light-color"><a href="<?php the_permalink();?>"><?php the_title();?></a></h3>
			<?php if ( $gamxo_has_entry_meta ) { ?>
			<?php } ?>
			<?php if ( GamxoTheme::$options['blog_content'] ) { ?>
			<div class="entry-text"><p><?php echo wp_kses( $content , 'alltext_allow' ); ?></p></div>
			<?php } ?>
			<div class="post-read-more"><a class="button-style-1 button-text-light" href="<?php the_permalink();?>"><?php echo esc_html( GamxoTheme::$options['button_text'] );?><i class="fas fa-arrow-right"></i></a>
	        </div>			
		</div>
	</div>
</div> 
