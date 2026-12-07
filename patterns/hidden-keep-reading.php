<?php
/**
 * Title: Keep reading
 * Slug: hemingway-blocks/hidden-keep-reading
 * Inserter: no
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:group {"tagName":"aside","metadata":{"name":"<?php echo esc_attr_x( 'Keep Reading', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"ariaLabel":"<?php echo esc_attr_x( 'Keep reading', 'Label for the latest posts at the end of a post', 'hemingway-blocks' ); ?>","align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|60","margin":{"top":"var:preset|spacing|90"}}},"layout":{"type":"default"}} -->
<aside class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--90)" aria-label="<?php echo esc_attr_x( 'Keep reading', 'Label for the latest posts at the end of a post', 'hemingway-blocks' ); ?>">
	<!-- wp:heading {"fontSize":"heading-6","fontFamily":"accent"} -->
	<h2 class="wp-block-heading has-accent-font-family has-heading-6-font-size"><?php echo esc_html_x( 'Keep Reading', 'Heading above the latest posts at the end of a post', 'hemingway-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"ignore","inherit":false,"excludeCurrent":true}} -->
	<div class="wp-block-query">
		<!-- wp:post-template {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|70","left":"var:preset|spacing|grid-gutter"}}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"12rem"}} -->
			<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","sizeSlug":"medium_large","useFirstImageFromPost":true,"className":"is-style-hemingway-blocks-featured-image-placeholder","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}}} /-->

			<!-- wp:post-title {"level":3,"isLink":true,"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast-2"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"},"typography":{"textDecoration":"underline"}}}},"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"heading-5"} /-->

			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"top":"var:preset|spacing|30"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast-3"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"}}}}},"textColor":"contrast-3","fontSize":"heading-6","fontFamily":"accent","layout":{"type":"flex","flexWrap":"nowrap"}} -->
			<div class="wp-block-group has-contrast-3-color has-text-color has-link-color has-accent-font-family has-heading-6-font-size" style="margin-top:var(--wp--preset--spacing--30)">
				<!-- wp:post-date {"format":"M j, Y","isLink":true} /-->

				<!-- wp:group {"metadata":{"name":"Comments link"},"className":"hemingway-blocks-meta-comments","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
				<div class="wp-block-group hemingway-blocks-meta-comments">
					<!-- wp:icon {"icon":"hemingway-blocks/slash","textColor":"contrast-4","style":{"dimensions":{"width":"0.5em"}}} /-->

					<!-- wp:post-comments-link {"className":"is-style-hemingway-blocks-comments-link-count"} /-->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</aside>
<!-- /wp:group -->
