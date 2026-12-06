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
		<!-- wp:post-template {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|80","left":"5%"}}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"12rem"}} -->
			<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","sizeSlug":"medium_large","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} /-->

			<!-- wp:post-title {"level":3,"isLink":true,"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast-2"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"},"typography":{"textDecoration":"underline"}}}},"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"heading-5"} /-->

			<!-- wp:post-date {"format":"M j, Y","style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}}},"textColor":"contrast-3","fontSize":"heading-6"} /-->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</aside>
<!-- /wp:group -->
