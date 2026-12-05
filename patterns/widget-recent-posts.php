<?php
/**
 * Title: Recent Posts
 * Slug: hemingway-blocks/widget-recent-posts
 * Description: The five latest posts with thumbnails and dates, as in the sidebar and footer. Takes its colors from where it's placed.
 * Categories: hemingway-blocks-widgets, posts
 * Keywords: posts, recent, latest, widget, sidebar
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Recent Posts', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:heading {"fontSize":"heading-6","fontFamily":"accent"} -->
	<h2 class="wp-block-heading has-accent-font-family has-heading-6-font-size"><?php echo esc_html_x( 'Recent Posts', 'Widget heading', 'hemingway-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:query {"query":{"perPage":5,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"ignore","inherit":false,"excludeCurrent":true}} -->
	<div class="wp-block-query">
		<!-- wp:post-template {"className":"is-style-hemingway-blocks-clickable-posts","style":{"spacing":{"blockGap":"var:preset|spacing|40"},"typography":{"lineHeight":"1.4"}},"layout":{"type":"default"}} -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"0.75em"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
			<div class="wp-block-group">
				<!-- wp:group {"style":{"dimensions":{"minHeight":"3.125em"},"layout":{"selfStretch":"fixedNoShrink","flexSize":"3.125em"},"border":{"radius":"var(--wp--preset--border-radius--small)"},"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"}},"color":{"background":"var(--hemingway-blocks-line-color, var(--wp--preset--color--base-2))"}},"layout":{"type":"default"}} -->
				<div class="wp-block-group has-background" style="border-radius:var(--wp--preset--border-radius--small);background-color:var(--hemingway-blocks-line-color, var(--wp--preset--color--base-2));min-height:3.125em;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0">
					<!-- wp:post-featured-image {"aspectRatio":"1","width":"3.125em","height":"3.125em","sizeSlug":"thumbnail"} /-->
				</div>
				<!-- /wp:group -->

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
</div>
<!-- /wp:group -->
