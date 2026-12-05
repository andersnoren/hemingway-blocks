<?php
/**
 * Title: Archives page
 * Slug: hemingway-blocks/page-archives
 * Description: An archives page with the latest posts, categories, tags, and archives by year and month.
 * Categories: posts
 * Keywords: archives, archive, sitemap, categories, tags
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1200
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Archives', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|80"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group">

	<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Latest posts', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group">
		<!-- wp:heading {"fontSize":"heading-6"} -->
		<h2 class="wp-block-heading has-heading-6-font-size"><?php echo esc_html_x( 'Latest Posts', 'Archives page heading', 'hemingway-blocks' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:query {"query":{"perPage":30,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
		<div class="wp-block-query">
			<!-- wp:post-template {"style":{"spacing":{"blockGap":"0.5em"}},"layout":{"type":"default"}} -->
				<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40","padding":{"bottom":"0.5em"}},"border":{"bottom":{"color":"var:preset|color|contrast-5","width":"1px","style":"solid"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
				<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--contrast-5);border-bottom-style:solid;border-bottom-width:1px;padding-bottom:0.5em">
					<!-- wp:post-title {"level":0,"isLink":true,"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"},"typography":{"textDecoration":"underline"}}}},"typography":{"lineHeight":"1.5"}},"fontSize":"small","fontFamily":"body"} /-->

					<!-- wp:post-date {"style":{"typography":{"lineHeight":"1.5","textAlign":"right"},"layout":{"selfStretch":"fixedNoShrink","flexSize":"max-content"}},"textColor":"contrast-3","fontSize":"x-small"} /-->
				</div>
				<!-- /wp:group -->
			<!-- /wp:post-template -->
		</div>
		<!-- /wp:query -->
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|80","left":"var:preset|spacing|70"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Archives by year', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:heading {"fontSize":"heading-6"} -->
				<h2 class="wp-block-heading has-heading-6-font-size"><?php echo esc_html_x( 'By Year', 'Archives page heading', 'hemingway-blocks' ); ?></h2>
				<!-- /wp:heading -->

				<!-- wp:archives {"displayAsDropdown":true,"showLabel":false,"showPostCounts":true,"type":"yearly","fontSize":"small"} /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Archives by month', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:heading {"fontSize":"heading-6"} -->
				<h2 class="wp-block-heading has-heading-6-font-size"><?php echo esc_html_x( 'By Month', 'Archives page heading', 'hemingway-blocks' ); ?></h2>
				<!-- /wp:heading -->

				<!-- wp:archives {"displayAsDropdown":true,"showLabel":false,"showPostCounts":true,"fontSize":"small"} /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|80","left":"var:preset|spacing|70"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Categories', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:heading {"fontSize":"heading-6"} -->
				<h2 class="wp-block-heading has-heading-6-font-size"><?php echo esc_html_x( 'Categories', 'Archives page heading', 'hemingway-blocks' ); ?></h2>
				<!-- /wp:heading -->

				<!-- wp:terms-query {"termQuery":{"perPage":100,"taxonomy":"category","order":"asc","orderBy":"name","include":[],"hideEmpty":true,"showNested":false,"inherit":false},"fontSize":"small"} -->
				<div class="wp-block-terms-query has-small-font-size">
					<!-- wp:term-template {"className":"is-style-hemingway-blocks-terms-separated-clickable"} -->
						<!-- wp:group {"style":{"spacing":{"blockGap":"0.5em"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
						<div class="wp-block-group">
							<!-- wp:term-name {"isLink":true,"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"},"typography":{"textDecoration":"underline"}}}}}} /-->
							<!-- wp:term-count {"bracketType":"none","className":"is-style-hemingway-blocks-term-count-pill"} /-->
						</div>
						<!-- /wp:group -->
					<!-- /wp:term-template -->
				</div>
				<!-- /wp:terms-query -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Tags', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:heading {"fontSize":"heading-6"} -->
				<h2 class="wp-block-heading has-heading-6-font-size"><?php echo esc_html_x( 'Popular Tags', 'Archives page heading', 'hemingway-blocks' ); ?></h2>
				<!-- /wp:heading -->

				<!-- wp:terms-query {"termQuery":{"perPage":15,"taxonomy":"post_tag","order":"desc","orderBy":"count","include":[],"hideEmpty":true,"showNested":false,"inherit":false},"fontSize":"small"} -->
				<div class="wp-block-terms-query has-small-font-size">
					<!-- wp:term-template {"className":"is-style-hemingway-blocks-terms-separated-clickable"} -->
						<!-- wp:group {"style":{"spacing":{"blockGap":"0.5em"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
						<div class="wp-block-group">
							<!-- wp:term-name {"isLink":true,"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"},"typography":{"textDecoration":"underline"}}}}}} /-->
							<!-- wp:term-count {"bracketType":"none","className":"is-style-hemingway-blocks-term-count-pill"} /-->
						</div>
						<!-- /wp:group -->
					<!-- /wp:term-template -->
				</div>
				<!-- /wp:terms-query -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

</div>
<!-- /wp:group -->
