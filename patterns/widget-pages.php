<?php
/**
 * Title: Pages
 * Slug: hemingway-blocks/widget-pages
 * Description: A list of your pages, with a line between them. Takes its colors from where it's placed.
 * Categories: hemingway-blocks, hemingway-blocks-widgets
 * Keywords: pages, menu, links, list, widget, sidebar
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Pages', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:heading {"fontSize":"heading-6","fontFamily":"accent"} -->
	<h2 class="wp-block-heading has-accent-font-family has-heading-6-font-size"><?php echo esc_html_x( 'Pages', 'Widget heading', 'hemingway-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:page-list {"className":"is-style-hemingway-blocks-list-separated"} /-->
</div>
<!-- /wp:group -->
