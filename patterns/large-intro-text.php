<?php
/**
 * Title: Large intro text
 * Slug: hemingway-blocks/large-intro-text
 * Description: A short statement in the extra large font size, with a small label above it.
 * Categories: text, about
 * Keywords: intro, introduction, statement, lead, large text
 * Viewport Width: 1200
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Large intro text', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:heading {"level":6,"style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|40"}}}} -->
	<h6 class="wp-block-heading" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--40)"><?php echo esc_html_x( 'Welcome', 'Large intro text pattern label', 'hemingway-blocks' ); ?></h6>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"fontSize":"x-large"} -->
	<p class="has-x-large-font-size"><?php echo esc_html_x( 'I write about design, typography and the web: what works, what doesn’t, and the small details in between.', 'Large intro text pattern placeholder text', 'hemingway-blocks' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
