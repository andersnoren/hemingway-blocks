<?php
/**
 * Title: Quote
 * Slug: hemingway-blocks/widget-quote
 * Description: A short quote with a citation, sized for a sidebar or a footer column. Takes its colors from where it's placed.
 * Categories: hemingway-blocks, hemingway-blocks-widgets, text
 * Keywords: quote, pullquote, citation, words, widget, sidebar
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Quote', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:pullquote {"textAlign":"left","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"large"} -->
	<figure class="wp-block-pullquote has-text-align-left has-large-font-size" style="margin-top:0;margin-bottom:0"><blockquote><p><?php echo esc_html_x( 'You can’t get away from yourself by moving from one place to another.', 'Quote widget text, from The Sun Also Rises by Ernest Hemingway', 'hemingway-blocks' ); ?></p><cite><?php echo esc_html_x( 'Ernest Hemingway', 'Quote widget citation', 'hemingway-blocks' ); ?></cite></blockquote></figure>
	<!-- /wp:pullquote -->
</div>
<!-- /wp:group -->
