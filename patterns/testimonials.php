<?php
/**
 * Title: Testimonials
 * Slug: hemingway-blocks/testimonials
 * Description: A heading and two short quotes from readers or clients, with names and roles, side by side on cards in the text color.
 * Categories: testimonials
 * Keywords: testimonials, quotes, reviews, praise, readers, clients, cards, dark
 * Viewport Width: 1200
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Testimonials', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:heading {"style":{"spacing":{"margin":{"bottom":"0"}}},"fontSize":"heading-6"} -->
	<h2 class="wp-block-heading has-heading-6-font-size" style="margin-bottom:0"><?php echo esc_html_x( 'What Readers Say', 'Testimonials pattern heading', 'hemingway-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50","bottom":"0"},"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--50);margin-bottom:0">
		<!-- wp:column {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}},"border":{"radius":"var(--wp--preset--border-radius--small)"},"css":"aspect-ratio: 1;","@tablet":{"css":"aspect-ratio: auto;"},"@mobile":{"css":"aspect-ratio: auto;"}},"backgroundColor":"contrast","textColor":"base"} -->
		<div class="wp-block-column has-custom-css has-base-color has-contrast-background-color has-text-color has-background" style="border-radius:var(--wp--preset--border-radius--small);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)">
			<!-- wp:group {"style":{"dimensions":{"minHeight":"100%"},"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","orientation":"vertical","verticalAlignment":"space-between","justifyContent":"stretch"}} -->
			<div class="wp-block-group" style="min-height:100%">
				<!-- wp:pullquote {"textAlign":"left","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"medium"} -->
				<figure class="wp-block-pullquote has-text-align-left has-medium-font-size" style="margin-top:0;margin-bottom:0"><blockquote><p><?php echo esc_html_x( 'The only newsletter I read the day it arrives. Short, clear and always worth the time.', 'Testimonials pattern quote', 'hemingway-blocks' ); ?></p></blockquote></figure>
				<!-- /wp:pullquote -->

				<!-- wp:paragraph {"fontSize":"heading-6"} -->
				<p class="has-heading-6-font-size"><?php echo esc_html_x( 'Elin Berg, subscriber', 'Testimonials pattern name and role', 'hemingway-blocks' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}},"border":{"radius":"var(--wp--preset--border-radius--small)"},"css":"aspect-ratio: 1;","@tablet":{"css":"aspect-ratio: auto;"},"@mobile":{"css":"aspect-ratio: auto;"}},"backgroundColor":"contrast","textColor":"base"} -->
		<div class="wp-block-column has-custom-css has-base-color has-contrast-background-color has-text-color has-background" style="border-radius:var(--wp--preset--border-radius--small);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)">
			<!-- wp:group {"style":{"dimensions":{"minHeight":"100%"},"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","orientation":"vertical","verticalAlignment":"space-between","justifyContent":"stretch"}} -->
			<div class="wp-block-group" style="min-height:100%">
				<!-- wp:pullquote {"textAlign":"left","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"medium"} -->
				<figure class="wp-block-pullquote has-text-align-left has-medium-font-size" style="margin-top:0;margin-bottom:0"><blockquote><p><?php echo esc_html_x( 'Every post leaves me with one idea I can use the same afternoon.', 'Testimonials pattern quote', 'hemingway-blocks' ); ?></p></blockquote></figure>
				<!-- /wp:pullquote -->

				<!-- wp:paragraph {"fontSize":"heading-6"} -->
				<p class="has-heading-6-font-size"><?php echo esc_html_x( 'Tomas Ek, designer', 'Testimonials pattern name and role', 'hemingway-blocks' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
