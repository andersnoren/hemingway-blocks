<?php
/**
 * Title: Large intro text
 * Slug: hemingway-blocks/large-intro-text
 * Description: A short statement in the extra large font size, with buttons below it.
 * Categories: hemingway-blocks, text, about
 * Keywords: intro, introduction, statement, lead, large text, buttons
 * Viewport Width: 1200
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Large intro text', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:paragraph {"fontSize":"x-large"} -->
	<p class="has-x-large-font-size"><?php echo esc_html_x( 'I write about design, typography and the web: what works, what doesn’t, and the small details in between.', 'Large intro text pattern placeholder text', 'hemingway-blocks' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"style":{"spacing":{"blockGap":{"left":"1em","top":"1em"},"margin":{"top":"var:preset|spacing|50"}}},"fontSize":"small"} -->
	<div class="wp-block-buttons has-custom-font-size has-small-font-size" style="margin-top:var(--wp--preset--spacing--50)">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html_x( 'Start Reading', 'Large intro text pattern button', 'hemingway-blocks' ); ?></a></div>
		<!-- /wp:button -->

		<!-- wp:button {"textColor":"contrast","className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-contrast-color has-text-color wp-element-button" href="#"><?php echo esc_html_x( 'About Me', 'Large intro text pattern button', 'hemingway-blocks' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
