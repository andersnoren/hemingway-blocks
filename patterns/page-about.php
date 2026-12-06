<?php
/**
 * Title: About page
 * Slug: hemingway-blocks/page-about
 * Description: An about page with the author’s avatar, an introduction, a few paragraphs, links to the blog and contact, and social icons.
 * Categories: about
 * Keywords: about, author, bio, introduction
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1200
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'About', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group">

	<!-- wp:columns -->
	<div class="wp-block-columns">
		<!-- wp:column {"width":"8em"} -->
		<div class="wp-block-column" style="flex-basis:8em">
			<!-- wp:avatar {"size":128} /-->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:paragraph {"fontSize":"large"} -->
			<p class="has-large-font-size"><?php echo esc_html_x( 'Hi, I’m the writer behind this blog. I write about the things I care about, one post at a time.', 'About page pattern placeholder text', 'hemingway-blocks' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html_x( 'Use this page to tell your readers who you are and what they’ll find here. Write about how you got started, what you write about, and what you hope readers will take with them.', 'About page pattern placeholder text', 'hemingway-blocks' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html_x( 'Keep it short and personal. A few honest sentences say more than a long list of accomplishments, and you can always come back and add more later.', 'About page pattern placeholder text', 'hemingway-blocks' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:social-links {"iconColor":"contrast","className":"is-style-logos-only","style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}}} -->
			<ul class="wp-block-social-links has-icon-color is-style-logos-only" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60)">
				<!-- wp:social-link {"url":"mailto:hello@example.com","service":"mail"} /-->

				<!-- wp:social-link {"url":"https://mastodon.social/@example","service":"mastodon"} /-->

				<!-- wp:social-link {"url":"https://bsky.app/profile/example.com","service":"bluesky"} /-->

				<!-- wp:social-link {"url":"https://www.instagram.com/example/","service":"instagram"} /-->
			</ul>
			<!-- /wp:social-links -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:heading -->
	<h2 class="wp-block-heading"><?php echo esc_html_x( 'What I Write About', 'About page pattern placeholder text', 'hemingway-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph -->
	<p><?php echo esc_html_x( 'Describe the topics you cover and how often you publish, so new readers know what to expect. Link to a few posts you’re proud of, or to the categories they belong to.', 'About page pattern placeholder text', 'hemingway-blocks' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html_x( 'Read the Blog', 'About page pattern button', 'hemingway-blocks' ); ?></a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html_x( 'Get in Touch', 'About page pattern button', 'hemingway-blocks' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

</div>
<!-- /wp:group -->
