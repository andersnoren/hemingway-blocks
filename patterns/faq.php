<?php
/**
 * Title: FAQ
 * Slug: hemingway-blocks/faq
 * Description: A heading with frequently asked questions in an accordion.
 * Categories: hemingway-blocks, text, about
 * Keywords: faq, frequently asked questions, questions, answers, accordion
 * Viewport Width: 1200
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'FAQ', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:heading {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"fontSize":"heading-6"} -->
	<h2 class="wp-block-heading has-heading-6-font-size" style="margin-bottom:var(--wp--preset--spacing--50)"><?php echo esc_html_x( 'Frequently Asked Questions', 'FAQ pattern heading', 'hemingway-blocks' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:accordion -->
	<div role="group" class="wp-block-accordion">
		<!-- wp:accordion-item -->
		<div class="wp-block-accordion-item">
			<!-- wp:accordion-heading -->
			<h3 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php echo esc_html_x( 'How often do you publish?', 'FAQ pattern question', 'hemingway-blocks' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
			<!-- /wp:accordion-heading -->

			<!-- wp:accordion-panel -->
			<div role="region" class="wp-block-accordion-panel">
				<!-- wp:paragraph -->
				<p><?php echo esc_html_x( 'About once a week, usually on Sundays. Subscribe to get new posts in your inbox, or follow along in your feed reader.', 'FAQ pattern answer', 'hemingway-blocks' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:accordion-panel -->
		</div>
		<!-- /wp:accordion-item -->

		<!-- wp:accordion-item -->
		<div class="wp-block-accordion-item">
			<!-- wp:accordion-heading -->
			<h3 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php echo esc_html_x( 'Can I use your photos?', 'FAQ pattern question', 'hemingway-blocks' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
			<!-- /wp:accordion-heading -->

			<!-- wp:accordion-panel -->
			<div role="region" class="wp-block-accordion-panel">
				<!-- wp:paragraph -->
				<p><?php echo esc_html_x( 'Most of them, yes. Ask first, and credit the source with a link back to the post.', 'FAQ pattern answer', 'hemingway-blocks' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:accordion-panel -->
		</div>
		<!-- /wp:accordion-item -->

		<!-- wp:accordion-item -->
		<div class="wp-block-accordion-item">
			<!-- wp:accordion-heading -->
			<h3 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php echo esc_html_x( 'Do you take guest posts?', 'FAQ pattern question', 'hemingway-blocks' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
			<!-- /wp:accordion-heading -->

			<!-- wp:accordion-panel -->
			<div role="region" class="wp-block-accordion-panel">
				<!-- wp:paragraph -->
				<p><?php echo esc_html_x( 'Not at the moment, but feel free to get in touch if you have an idea you think would fit.', 'FAQ pattern answer', 'hemingway-blocks' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:accordion-panel -->
		</div>
		<!-- /wp:accordion-item -->

		<!-- wp:accordion-item -->
		<div class="wp-block-accordion-item">
			<!-- wp:accordion-heading -->
			<h3 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php echo esc_html_x( 'How can I get in touch?', 'FAQ pattern question', 'hemingway-blocks' ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
			<!-- /wp:accordion-heading -->

			<!-- wp:accordion-panel -->
			<div role="region" class="wp-block-accordion-panel">
				<!-- wp:paragraph -->
				<p><?php echo esc_html_x( 'Send me an email, or reach out on social media. I read everything, and try to reply within a few days.', 'FAQ pattern answer', 'hemingway-blocks' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:accordion-panel -->
		</div>
		<!-- /wp:accordion-item -->
	</div>
	<!-- /wp:accordion -->
</div>
<!-- /wp:group -->
