<?php
/**
 * Title: Recent comments
 * Slug: hemingway-blocks/widget-recent-comments
 * Description: The latest comments with avatars, as in the sidebar and footer. Takes its colors from where it's placed.
 * Categories: hemingway-blocks, hemingway-blocks-widgets
 * Keywords: comments, recent, latest, widget, sidebar
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Recent Comments', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:heading {"fontSize":"heading-6","fontFamily":"accent"} -->
	<h2 class="wp-block-heading has-accent-font-family has-heading-6-font-size"><?php echo esc_html_x( 'Recent Comments', 'Widget heading', 'hemingway-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:latest-comments {"displayAvatar":true,"displayDate":false,"displayExcerpt":false} /-->
</div>
<!-- /wp:group -->
