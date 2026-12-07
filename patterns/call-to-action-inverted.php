<?php
/**
 * Title: Call to action, inverted
 * Slug: hemingway-blocks/call-to-action-inverted
 * Description: A section in the inverted colors of the footer (the text color as background), with a heading, a short text and buttons.
 * Categories: hemingway-blocks, call-to-action
 * Keywords: call to action, cta, subscribe, newsletter, inverted, dark, banner
 * Viewport Width: 1200
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Call to action', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|70","right":"var:preset|spacing|70"}},"border":{"radius":"var(--wp--preset--border-radius--small)"},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"backgroundColor":"contrast","textColor":"contrast-5","layout":{"type":"default"}} -->
<div class="wp-block-group has-contrast-5-color has-contrast-background-color has-text-color has-background has-link-color" style="border-radius:var(--wp--preset--border-radius--small);padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--70)">
	<!-- wp:heading {"style":{"spacing":{"margin":{"bottom":"0"}}},"textColor":"base","fontSize":"heading-3"} -->
	<h2 class="wp-block-heading has-base-color has-text-color has-heading-3-font-size" style="margin-bottom:0"><?php echo esc_html_x( 'Never Miss a Post', 'Call to action pattern placeholder text', 'hemingway-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph -->
	<p><?php echo esc_html_x( 'Get new posts in your inbox as soon as they’re published, or follow along in your feed reader. No spam, and you can unsubscribe at any time.', 'Call to action pattern placeholder text', 'hemingway-blocks' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"style":{"spacing":{"blockGap":{"left":"1em","top":"1em"},"margin":{"top":"var:preset|spacing|50"}}},"fontSize":"small"} -->
	<div class="wp-block-buttons has-custom-font-size has-small-font-size" style="margin-top:var(--wp--preset--spacing--50)">
		<!-- wp:button {"backgroundColor":"base","textColor":"contrast"} -->
		<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-base-background-color has-text-color has-background wp-element-button" href="#"><?php echo esc_html_x( 'Subscribe', 'Call to action pattern button', 'hemingway-blocks' ); ?></a></div>
		<!-- /wp:button -->

		<!-- wp:button {"textColor":"base","className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-base-color has-text-color wp-element-button" href="<?php echo esc_url( get_feed_link() ); ?>"><?php echo esc_html_x( 'RSS Feed', 'Call to action pattern button', 'hemingway-blocks' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
