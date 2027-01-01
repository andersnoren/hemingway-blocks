<?php
/**
 * Title: Single Posts
 * Slug: hemingway-blocks/hidden-single
 * Template Types: single
 * Description: A single post with the sidebar beside it.
 * Inserter: no
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header","area":"header"} /-->

<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"var:preset|spacing|90","bottom":"var:preset|spacing|90"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:var(--wp--preset--spacing--90);margin-bottom:var(--wp--preset--spacing--90)">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|90","left":"7.5%"},"margin":{"top":"0","bottom":"0"}}}} -->
	<div class="wp-block-columns alignwide" style="margin-top:0;margin-bottom:0"><!-- wp:column {"width":""} -->
		<div class="wp-block-column">
			<!-- wp:group {"tagName":"main"} -->
			<main class="wp-block-group">

			<!-- wp:post-featured-image {"sizeSlug":"large","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|80"}}}} /-->

			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|80"}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group">
				<!-- wp:pattern {"slug":"hemingway-blocks/hidden-post-header"} /-->

				<!-- wp:post-content /-->
			</div>
			<!-- /wp:group -->

			<!-- wp:pattern {"slug":"hemingway-blocks/hidden-post-footer"} /-->

			</main>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"27.5%"} -->
		<div class="wp-block-column" style="flex-basis:27.5%">
			<!-- wp:template-part {"slug":"sidebar","area":"uncategorized"} /--></div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:pattern {"slug":"hemingway-blocks/hidden-keep-reading"} /-->
</div>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer","area":"footer"} /-->
