<?php
/**
 * Title: Single Posts No Sidebar
 * Slug: hemingway-blocks/hidden-single-no-sidebar
 * Template Types: single
 * Description: A single post without the sidebar, with room for wide and full-width blocks.
 * Inserter: no
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header","area":"header"} /-->

<!-- wp:group {"tagName":"main","align":"full","style":{"spacing":{"margin":{"top":"var:preset|spacing|90","bottom":"var:preset|spacing|90"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group alignfull" style="margin-top:var(--wp--preset--spacing--90);margin-bottom:var(--wp--preset--spacing--90)">
	<!-- wp:post-featured-image {"sizeSlug":"large","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|80"}}}} /-->

	<!-- wp:group {"align":"full","style":{"spacing":{"blockGap":"var:preset|spacing|80"}},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group alignfull">
		<!-- wp:pattern {"slug":"hemingway-blocks/hidden-post-header"} /-->

		<!-- wp:post-content {"align":"full","layout":{"type":"constrained"}} /-->
	</div>
	<!-- /wp:group -->

	<!-- wp:pattern {"slug":"hemingway-blocks/hidden-post-footer"} /-->

	<!-- wp:pattern {"slug":"hemingway-blocks/hidden-keep-reading"} /-->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer","area":"footer"} /-->
