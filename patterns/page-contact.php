<?php
/**
 * Title: Contact page
 * Slug: hemingway-blocks/page-contact
 * Description: A contact page with an introduction, an outlined box for a contact form, an email address, social icons and a note on response times.
 * Categories: contact
 * Keywords: contact, email, form, get in touch, message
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

	<!-- wp:heading -->
	<h2 class="wp-block-heading"><?php echo esc_html_x( 'Other Ways to Reach Me', 'Contact page pattern heading', 'hemingway-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph -->
	<p><?php echo wp_kses_post( _x( 'Email me at <a href="mailto:hello@example.com">hello@example.com</a>, or find me on the sites below. I usually reply within a few days.', 'Contact page pattern placeholder text', 'hemingway-blocks' ) ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:social-links {"iconColor":"contrast-2","className":"is-style-logos-only","style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}}} -->
	<ul class="wp-block-social-links has-icon-color is-style-logos-only" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60)">
		<!-- wp:social-link {"url":"mailto:hello@example.com","service":"mail"} /-->

		<!-- wp:social-link {"url":"https://mastodon.social/@example","service":"mastodon"} /-->

		<!-- wp:social-link {"url":"https://bsky.app/profile/example.com","service":"bluesky"} /-->

		<!-- wp:social-link {"url":"https://www.instagram.com/example/","service":"instagram"} /-->
	</ul>
	<!-- /wp:social-links -->
</div>
<!-- /wp:group -->
