<?php
/**
 * Title: Pages Full Width
 * Slug: hemingway-blocks/hidden-page-full-width
 * Template Types: page
 * Description: A page without the sidebar, with the title and content at the wide width.
 * Inserter: no
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header","area":"header"} /-->

<!-- wp:group {"tagName":"main","align":"full","style":{"spacing":{"margin":{"top":"var:preset|spacing|90","bottom":"var:preset|spacing|90"}}},"layout":{"type":"constrained","contentSize":"var(--wp--style--global--wide-size)"}} -->
<main class="wp-block-group alignfull" style="margin-top:var(--wp--preset--spacing--90);margin-bottom:var(--wp--preset--spacing--90)">
	<!-- wp:post-featured-image {"sizeSlug":"full","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|80"}}}} /-->

	<!-- wp:group {"align":"full","style":{"spacing":{"blockGap":"var:preset|spacing|80"}},"layout":{"type":"constrained","contentSize":"var(--wp--style--global--wide-size)"}} -->
	<div class="wp-block-group alignfull">
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained","contentSize":"var(--wp--style--global--wide-size)"}} -->
		<div class="wp-block-group">
			<!-- wp:post-title {"level":1} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:post-content {"align":"full","layout":{"type":"constrained","contentSize":"var(--wp--style--global--wide-size)"}} /-->
	</div>
	<!-- /wp:group -->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer","area":"footer"} /-->
