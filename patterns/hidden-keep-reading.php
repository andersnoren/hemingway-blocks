<?php
/**
 * Title: Keep reading
 * Slug: hemingway-blocks/hidden-keep-reading
 * Inserter: no
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:group {"tagName":"aside","metadata":{"name":"<?php echo esc_attr_x( 'Keep Reading', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"ariaLabel":"<?php echo esc_attr_x( 'Keep reading', 'Label for the latest posts at the end of a post', 'hemingway-blocks' ); ?>","align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|60","margin":{"top":"var:preset|spacing|90"},"padding":{"top":"var:preset|spacing|80"}},"border":{"top":{"color":"var:preset|color|contrast-5","width":"1px","style":"solid"}}},"fontFamily":"accent","layout":{"type":"default"}} -->
<aside class="wp-block-group alignwide has-accent-font-family" style="border-top-color:var(--wp--preset--color--contrast-5);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--90);padding-top:var(--wp--preset--spacing--80)" aria-label="<?php echo esc_attr_x( 'Keep reading', 'Label for the latest posts at the end of a post', 'hemingway-blocks' ); ?>">
	<!-- wp:heading {"fontSize":"heading-6","fontFamily":"accent"} -->
	<h2 class="wp-block-heading has-accent-font-family has-heading-6-font-size"><?php echo esc_html_x( 'Keep Reading', 'Heading above the latest posts at the end of a post', 'hemingway-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"ignore","inherit":false,"excludeCurrent":true}} -->
	<div class="wp-block-query">
		<!-- wp:post-template {"className":"is-style-hemingway-blocks-clickable-posts","style":{"spacing":{"blockGap":"var:preset|spacing|50"},"typography":{"lineHeight":"1.3"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"0.75em"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
			<div class="wp-block-group">
				<!-- wp:post-featured-image {"aspectRatio":"1","width":"3.125em","height":"3.125em","sizeSlug":"thumbnail","useFirstImageFromPost":true,"className":"is-style-hemingway-blocks-featured-image-placeholder","style":{"layout":{"selfStretch":"fixedNoShrink","flexSize":"3.125em"}}} /-->

				<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"},"dimensions":{"minHeight":"3.125em"}},"layout":{"type":"flex","orientation":"vertical","verticalAlignment":"center"}} -->
				<div class="wp-block-group" style="min-height:3.125em">
					<!-- wp:post-title {"level":0,"isLink":true,"style":{"elements":{"link":{"typography":{"textDecoration":"none"},":hover":{"typography":{"textDecoration":"underline"}}}}}} /-->

					<!-- wp:post-date {"fontSize":"x-small"} /-->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</aside>
<!-- /wp:group -->
