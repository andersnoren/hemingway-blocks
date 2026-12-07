<?php
/**
 * Title: Contact page
 * Slug: hemingway-blocks/page-contact
 * Description: A contact page with an introduction, contact details and labeled social links next to an image, and an outlined box for a contact form.
 * Categories: hemingway-blocks, contact
 * Keywords: contact, email, phone, address, map, form, get in touch, message
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1200
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Contact', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:paragraph {"fontSize":"large"} -->
	<p class="has-large-font-size"><?php echo esc_html_x( 'I’d love to hear from you, whether it’s a question about a post, a tip for something to write about, or just to say hello.', 'Contact page pattern placeholder text', 'hemingway-blocks' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:paragraph -->
	<p><?php echo esc_html_x( 'Use this page to tell readers how to reach you and what kind of messages you welcome. If you work with clients or take on collaborations, this is a good place to say so.', 'Contact page pattern placeholder text', 'hemingway-blocks' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:columns {"metadata":{"name":"<?php echo esc_attr_x( 'Contact details', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"style":{"spacing":{"blockGap":{"top":"0","left":"0"},"margin":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}},"border":{"radius":"var(--wp--preset--border-radius--small)"},"css":"overflow: hidden;"},"fontSize":"small","fontFamily":"accent"} -->
	<div class="wp-block-columns has-custom-css has-accent-font-family has-small-font-size" style="border-radius:var(--wp--preset--border-radius--small);margin-top:var(--wp--preset--spacing--70);margin-bottom:var(--wp--preset--spacing--70)">
		<!-- wp:column {"width":"33.33%","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|60"},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"backgroundColor":"contrast","textColor":"base","layout":{"type":"flex","orientation":"vertical","verticalAlignment":"space-between","justifyContent":"stretch","flexWrap":"nowrap"}} -->
		<div class="wp-block-column has-base-color has-contrast-background-color has-text-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60);flex-basis:33.33%">
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:heading {"style":{"spacing":{"margin":{"bottom":"0"}}},"fontSize":"heading-6"} -->
				<h2 class="wp-block-heading has-heading-6-font-size" style="margin-bottom:0"><?php echo esc_html_x( 'Contact Details', 'Contact page pattern heading', 'hemingway-blocks' ); ?></h2>
				<!-- /wp:heading -->

				<!-- wp:group {"style":{"spacing":{"blockGap":"0px"}},"layout":{"type":"default"}} -->
				<div class="wp-block-group">
					<!-- wp:paragraph -->
					<p><a href="mailto:hello@example.com"><?php echo esc_html_x( 'hello@example.com', 'Contact page pattern placeholder email address', 'hemingway-blocks' ); ?></a></p>
					<!-- /wp:paragraph -->

					<!-- wp:paragraph -->
					<p><a href="tel:+15555550100"><?php echo esc_html_x( '+1 555 555 0100', 'Contact page pattern placeholder phone number', 'hemingway-blocks' ); ?></a></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:paragraph -->
				<p><?php echo esc_html_x( '123 Example Street', 'Contact page pattern placeholder address, first line', 'hemingway-blocks' ); ?><br><?php echo esc_html_x( 'Springfield, Oregon', 'Contact page pattern placeholder address, second line', 'hemingway-blocks' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:social-links {"iconColor":"base","showLabels":true,"className":"is-style-logos-only","layout":{"type":"flex","orientation":"vertical"}} -->
			<ul class="wp-block-social-links has-visible-labels is-style-logos-only">
				<!-- wp:social-link {"url":"mailto:hello@example.com","service":"mail"} /-->

				<!-- wp:social-link {"url":"https://bsky.app/profile/example.com","service":"bluesky"} /-->

				<!-- wp:social-link {"url":"https://www.instagram.com/example/","service":"instagram"} /-->
			</ul>
			<!-- /wp:social-links -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"","backgroundColor":"contrast-2"} -->
		<div class="wp-block-column has-contrast-2-background-color has-background">
			<!-- wp:cover {"url":"<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/placeholders/black-3x4.png","dimRatio":0,"overlayColor":"contrast-2","isUserOverlayColor":true,"style":{"dimensions":{"aspectRatio":"3/4"},"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}},"@tablet":{"css":"aspect-ratio: 1 !important;"},"@mobile":{"css":"aspect-ratio: 1 !important;"}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-cover has-custom-css" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/placeholders/black-3x4.png" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-contrast-2-background-color has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"></div></div>
			<!-- /wp:cover -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Contact form', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"style":{"border":{"color":"var(--hemingway-blocks-line-color, var(--wp--preset--color--contrast-5))","width":"1px","style":"solid","radius":"var(--wp--preset--border-radius--small)"},"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"},"margin":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"default"}} -->
	<div class="wp-block-group has-border-color" style="border-color:var(--hemingway-blocks-line-color, var(--wp--preset--color--contrast-5));border-style:solid;border-width:1px;border-radius:var(--wp--preset--border-radius--small);margin-top:var(--wp--preset--spacing--70);margin-bottom:var(--wp--preset--spacing--70);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)">
		<!-- wp:heading {"style":{"spacing":{"margin":{"top":"0"}}},"fontSize":"heading-6"} -->
		<h2 class="wp-block-heading has-heading-6-font-size" style="margin-top:0"><?php echo esc_html_x( 'Send a Message', 'Contact page pattern heading', 'hemingway-blocks' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p><?php echo esc_html_x( 'Place your contact form here. WordPress doesn’t include a form block, so add one with a form plugin, then replace this text with its block.', 'Contact page pattern placeholder text', 'hemingway-blocks' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
