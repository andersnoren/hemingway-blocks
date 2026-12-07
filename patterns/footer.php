<?php
/**
 * Title: Footer with topics, latest posts and latest comments
 * Slug: hemingway-blocks/footer
 * Categories: hemingway-blocks, footer
 * Block Types: core/template-part/footer
 * Description: A dark footer with three columns (the most used categories, latest posts and latest comments) and a credit line.
 *
 * @package Hemingway_Blocks
 */

?>

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Footer', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|90","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|50"},"elements":{"link":{"color":{"text":"var:preset|color|base"},":hover":{"color":{"text":"var:preset|color|accent-2"}}},"heading":{"color":{"text":"var:preset|color|base"}}}},"backgroundColor":"contrast","textColor":"contrast-5","fontSize":"small","fontFamily":"accent","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-contrast-5-color has-contrast-background-color has-text-color has-background has-link-color has-small-font-size has-accent-font-family" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--90);padding-bottom:var(--wp--preset--spacing--70)">

	<!-- wp:columns {"align":"wide","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|90"},"blockGap":{"top":"var:preset|spacing|80","left":"var:preset|spacing|grid-gutter"},"margin":{"top":"0","bottom":"0"}}}} -->
	<div class="wp-block-columns alignwide" style="padding-bottom:var(--wp--preset--spacing--90);margin-top:0;margin-bottom:0">

		<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|80"}}} -->
		<div class="wp-block-column">
			<!-- wp:pattern {"slug":"hemingway-blocks/widget-topics"} /-->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|80"}}} -->
		<div class="wp-block-column">
			<!-- wp:pattern {"slug":"hemingway-blocks/widget-recent-posts"} /-->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|80"}}} -->
		<div class="wp-block-column">
			<!-- wp:pattern {"slug":"hemingway-blocks/widget-recent-comments"} /-->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

	<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|50"}},"border":{"top":{"color":"var:preset|color|contrast-2","width":"1px","style":"solid"}}},"layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--contrast-2);border-top-style:solid;border-top-width:1px;margin-top:0;padding-top:var(--wp--preset--spacing--50)">
		<!-- wp:template-part {"slug":"credits","area":"uncategorized"} /-->
	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
