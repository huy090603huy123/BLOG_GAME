<?php
/**
 * @author  RadiusTheme
 * @since   1.0
 * @version 1.0
 */

if ( is_404() ) {
	$gamxo_title = "Error Page";
}
elseif ( is_search() ) {
	$gamxo_title = esc_html__( 'Search Results for : ', 'gamxo' ) . get_search_query();
}
elseif ( is_home() ) {
	if ( get_option( 'page_for_posts' ) ) {
		$gamxo_title = get_the_title( get_option( 'page_for_posts' ) );
	}
	else {
		$gamxo_title = apply_filters( 'theme_blog_title', esc_html__( 'All Posts', 'gamxo' ) );
	}
}
elseif ( is_archive() ) {
	$gamxo_title = get_the_archive_title();
} elseif (is_single()) {
	$gamxo_title  = get_the_title();

} else {
	$gamxo_title = get_the_title();	                   
}

?>

<?php if ( GamxoTheme::$has_banner == 1 || GamxoTheme::$has_banner == 'on' ) { ?>
	<div class="entry-banner">
		<div class="container">
			<div class="entry-banner-content">
				<?php if ( !is_single() ) { ?>
					<?php if (is_page()) { ?>
						<h1 class="entry-title"><?php echo wp_kses($gamxo_title, 'alltext_allow');?></h1>
					<?php } else { ?>
						<h1 class="entry-title"><?php echo wp_kses($gamxo_title, 'alltext_allow');?></h1>
					<?php } ?>
				<?php } ?>
				<?php if ( GamxoTheme::$has_breadcrumb == 1 ) { ?>
					<?php get_template_part( 'template-parts/content', 'breadcrumb' );?>
				<?php } ?>
			</div>
		</div>
	</div>
<?php } ?>