<?php
/**
 * Title: Featured post
 * Slug: hemingway-blocks/widget-featured-post
 * Description: Your newest sticky post, with its image, title, excerpt, date and comment count. Shows nothing when no post is sticky. Takes its colors from where it's placed.
 * Categories: hemingway-blocks, hemingway-blocks-widgets, posts
 * Keywords: featured, sticky, post, highlight, widget, sidebar
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:query {"metadata":{"name":"<?php echo esc_attr_x( 'Featured Post', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"only","inherit":false}} -->
<div class="wp-block-query">
	<!-- wp:post-template {"layout":{"type":"default"}} -->
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"fontSize":"heading-6","fontFamily":"accent"} -->
			<h2 class="wp-block-heading has-accent-font-family has-heading-6-font-size"><?php echo esc_html_x( 'Featured Post', 'Widget heading', 'hemingway-blocks' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","sizeSlug":"medium_large","useFirstImageFromPost":true,"className":"is-style-hemingway-blocks-featured-image-placeholder","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}}} /-->

				<!-- wp:post-title {"level":3,"isLink":true,"style":{"elements":{"link":{"typography":{"textDecoration":"none"},":hover":{"typography":{"textDecoration":"underline"}}}},"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"heading-5"} /-->

				<!-- wp:post-excerpt {"excerptLength":20,"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}},"fontSize":"small"} /-->

				<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"top":"var:preset|spacing|30"}},"elements":{"link":{"color":{"text":"currentColor"},"typography":{"textDecoration":"none"},":hover":{"typography":{"textDecoration":"underline"}}}}},"fontSize":"heading-6","fontFamily":"accent","layout":{"type":"flex","flexWrap":"nowrap"}} -->
				<div class="wp-block-group has-link-color has-accent-font-family has-heading-6-font-size" style="margin-top:var(--wp--preset--spacing--30)">
					<!-- wp:post-date {"format":"M j, Y","isLink":true} /-->

					<!-- wp:group {"metadata":{"name":"Comments link"},"className":"hemingway-blocks-meta-comments","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
					<div class="wp-block-group hemingway-blocks-meta-comments">
						<!-- wp:icon {"icon":"hemingway-blocks/slash","textColor":"contrast-4","style":{"dimensions":{"width":"0.5em"}}} /-->

						<!-- wp:post-comments-link {"className":"is-style-hemingway-blocks-comments-link-count"} /-->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
