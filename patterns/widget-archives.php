<?php
/**
 * Title: Archives
 * Slug: hemingway-blocks/widget-archives
 * Description: The monthly archives as a dropdown, so the widget stays short however long you've been writing. Takes its colors from where it's placed.
 * Categories: hemingway-blocks, hemingway-blocks-widgets
 * Keywords: archives, months, dropdown, widget, sidebar
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Archives', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:heading {"fontSize":"heading-6","fontFamily":"accent"} -->
	<h2 class="wp-block-heading has-accent-font-family has-heading-6-font-size"><?php echo esc_html_x( 'Archives', 'Widget heading', 'hemingway-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:archives {"displayAsDropdown":true,"showLabel":false,"showPostCounts":true} /-->
</div>
<!-- /wp:group -->
