<?php
/**
 * Title: Sidebar
 * Slug: hemingway-blocks/hidden-sidebar
 * Inserter: no
 */
?>

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|70","padding":{"right":"0","left":"0"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="padding-right:0;padding-left:0"><!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'hemingway-blocks' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search…', 'Search form placeholder', 'hemingway-blocks' ); ?>","width":100,"widthUnit":"%","buttonText":"<?php echo esc_attr_x( 'Search', 'Search button text', 'hemingway-blocks' ); ?>","buttonUseIcon":true} /-->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:heading {"fontSize":"heading-6","fontFamily":"accent"} -->
<h2 class="wp-block-heading has-accent-font-family has-heading-6-font-size"><?php echo esc_html_x( 'Recent Posts', 'Sidebar heading', 'hemingway-blocks' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"query":{"perPage":5,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"ignore","inherit":false,"excludeCurrent":true},"metadata":{"name":"<?php echo esc_attr_x( 'Recent Posts', 'Block name in the editor', 'hemingway-blocks' ); ?>"}} -->
<div class="wp-block-query">
	<!-- wp:post-template {"className":"is-style-hemingway-blocks-clickable-posts","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
		<!-- wp:group {"style":{"spacing":{"blockGap":"0.75em"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
		<div class="wp-block-group">
			<!-- wp:group {"style":{"dimensions":{"minHeight":"3.125em"},"layout":{"selfStretch":"fixedNoShrink","flexSize":"3.125em"},"border":{"radius":"var(--wp--custom--border-radius--button)"},"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"}}},"backgroundColor":"base-2","layout":{"type":"default"}} -->
			<div class="wp-block-group has-base-2-background-color has-background" style="border-radius:var(--wp--custom--border-radius--button);min-height:3.125em;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0">
				<!-- wp:post-featured-image {"aspectRatio":"1","width":"3.125em","height":"3.125em","sizeSlug":"thumbnail"} /-->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical"}} -->
			<div class="wp-block-group">
				<!-- wp:post-title {"level":0,"isLink":true,"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"},"typography":{"textDecoration":"underline"}}}}}} /-->

				<!-- wp:post-date {"textColor":"contrast-3","fontSize":"x-small"} /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	<!-- /wp:post-template -->
</div>
<!-- /wp:query --></div>
<!-- /wp:group -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:heading {"fontSize":"heading-6","fontFamily":"accent"} -->
<h2 class="wp-block-heading has-accent-font-family has-heading-6-font-size"><?php echo esc_html_x( 'Recent Comments', 'Sidebar heading', 'hemingway-blocks' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:latest-comments {"displayAvatar":true,"displayDate":false,"displayExcerpt":false,"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast-2"},"typography":{"textDecoration":"underline 1px var(--wp--preset--color--contrast-4)"},":hover":{"color":{"text":"var:preset|color|accent-1"},"typography":{"textDecoration":"underline 1px currentColor"}}}}},"textColor":"contrast-3"} /--></div>
<!-- /wp:group -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"},"typography":{"fontSize":"0.9em"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="font-size:0.9em"><!-- wp:heading {"fontSize":"heading-6","fontFamily":"accent"} -->
<h2 class="wp-block-heading has-accent-font-family has-heading-6-font-size"><?php echo esc_html_x( 'Tags', 'Sidebar heading', 'hemingway-blocks' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:tag-cloud {"numberOfTags":100,"smallestFontSize":"0.9em","largestFontSize":"0.9em","className":"is-style-outline"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
