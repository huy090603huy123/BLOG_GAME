<?php
if ( post_password_required() ) {
    return;
}
?>
<div id="comments" class="comments-area single-blog-bottom">
    <?php
		if ( have_comments() ):
		$gamxo_comment_count = get_comments_number();
		$gamxo_comments_text = number_format_i18n( $gamxo_comment_count ) . ' ';
		if ( $gamxo_comment_count > 1 && $gamxo_comment_count != 0 ) {
			$gamxo_comments_text .= esc_html__( 'Comments', 'gamxo' );
		} else if ( $gamxo_comment_count == 0 ) {
			$gamxo_comments_text .= esc_html__( 'Comment', 'gamxo' );
		} else {
			$gamxo_comments_text .= esc_html__( 'Comment', 'gamxo' );
		}
	?>
		<h4><?php echo esc_html( $gamxo_comments_text );?></h4>
	<?php
		$gamxo_avatar = get_option( 'show_avatars' );
	?>
		<ul class="comment-list<?php echo empty( $gamxo_avatar ) ? ' avatar-disabled' : '';?>">
		<?php
			wp_list_comments(
				array(
					'style'             => 'ul',
					'callback'          => 'GamxoTheme_Helper::comments_callback',
					'reply_text'        => esc_html__( 'Reply', 'gamxo' ),
					'avatar_size'       => 105,
					'format'            => 'html5',
					)
				);
		?>
		</ul>
		<?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : // Are there comments to navigate through? ?>
			<nav class="pagination-area comment-navigation">
				<ul>
					<li><?php previous_comments_link( esc_html__( 'Older Comments', 'gamxo' ) ); ?></li>
					<li><?php next_comments_link( esc_html__( 'Newer Comments', 'gamxo' ) ); ?></li>
				</ul>
			</nav><!-- #comment-nav-below -->
		<?php endif; // Check for comment navigation.?>

	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'gamxo' ); ?></p>
	<?php endif;?>
	<div>
	<?php
		$gamxo_commenter = wp_get_current_commenter();
		$gamxo_req = get_option( 'require_name_email' );
		$gamxo_aria_req = ( $gamxo_req ? " required" : '' );

		$gamxo_fields =  array(
			'author' =>
			'<div class="row"><div class="col-sm-6"><div class="form-group comment-form-author"><input type="text" id="author" name="author" value="' . esc_attr( $gamxo_commenter['comment_author'] ) . '" placeholder="'. esc_attr__( 'Name', 'gamxo' ).( $gamxo_req ? ' *' : '' ).'" class="form-control"' . $gamxo_aria_req . '></div></div>',

			'email' =>
			'<div class="col-sm-6 comment-form-email"><div class="form-group"><input id="email" name="email" type="email" value="' . esc_attr(  $gamxo_commenter['comment_author_email'] ) . '" class="form-control" placeholder="'. esc_attr__( 'Email', 'gamxo' ).( $gamxo_req ? ' *' : '' ).'"' . $gamxo_aria_req . '></div></div></div>',
			);

		$gamxo_args = array(
			'class_submit'      => 'submit btn-send ghost-on-hover-btn',
			'submit_field'         => '<div class="form-group form-submit">%1$s %2$s</div>',
			'comment_field' =>  '<div class="form-group comment-form-comment"><textarea id="comment" name="comment" required placeholder="'.esc_attr__( 'Comment *', 'gamxo' ).'" class="textarea form-control" rows="10" cols="40"></textarea></div>',
			'title_reply_before' => '<h4 id="reply-title" class="comment-reply-title">',
			'title_reply_after' => '</h4>',
			'fields' => apply_filters( 'comment_form_default_fields', $gamxo_fields ),
			);

	?>
	<?php comment_form( $gamxo_args );?>
	</div>
</div>