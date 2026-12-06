<?php
/**
 * Title: Testimonials
 * Slug: hemingway-blocks/testimonials
 * Description: Three short quotes from readers or clients side by side, with names and roles, on the text color as background.
 * Categories: testimonials
 * Keywords: testimonials, quotes, reviews, praise, readers, clients, inverted, dark
 * Viewport Width: 1200
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Testimonials', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|70","right":"var:preset|spacing|70"}},"border":{"radius":"var(--wp--preset--border-radius--small)"},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"backgroundColor":"contrast","textColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-group has-base-color has-contrast-background-color has-text-color has-background has-link-color" style="border-radius:var(--wp--preset--border-radius--small);padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--70)">
	<!-- wp:heading {"style":{"spacing":{"margin":{"bottom":"0"}}},"fontSize":"heading-6"} -->
	<h2 class="wp-block-heading has-heading-6-font-size" style="margin-bottom:0"><?php echo esc_html_x( 'What Readers Say', 'Testimonials pattern heading', 'hemingway-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"0"}}}} -->
	<div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:0">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:pullquote {"textAlign":"left","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"medium"} -->
			<figure class="wp-block-pullquote has-text-align-left has-medium-font-size" style="margin-top:0;margin-bottom:0"><blockquote><p><?php echo esc_html_x( 'The only newsletter I read the day it arrives. Short, clear and always worth the time.', 'Testimonials pattern quote', 'hemingway-blocks' ); ?></p><cite><?php echo esc_html_x( 'Elin Berg, subscriber', 'Testimonials pattern name and role', 'hemingway-blocks' ); ?></cite></blockquote></figure>
			<!-- /wp:pullquote -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:pullquote {"textAlign":"left","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"medium"} -->
			<figure class="wp-block-pullquote has-text-align-left has-medium-font-size" style="margin-top:0;margin-bottom:0"><blockquote><p><?php echo esc_html_x( 'Every post leaves me with one idea I can use the same afternoon.', 'Testimonials pattern quote', 'hemingway-blocks' ); ?></p><cite><?php echo esc_html_x( 'Tomas Ek, designer', 'Testimonials pattern name and role', 'hemingway-blocks' ); ?></cite></blockquote></figure>
			<!-- /wp:pullquote -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:pullquote {"textAlign":"left","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"medium"} -->
			<figure class="wp-block-pullquote has-text-align-left has-medium-font-size" style="margin-top:0;margin-bottom:0"><blockquote><p><?php echo esc_html_x( 'Honest writing about the small decisions that make a big difference.', 'Testimonials pattern quote', 'hemingway-blocks' ); ?></p><cite><?php echo esc_html_x( 'Sara Lind, editor', 'Testimonials pattern name and role', 'hemingway-blocks' ); ?></cite></blockquote></figure>
			<!-- /wp:pullquote -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
