<?php
/**
 * Title: About the author
 * Slug: hemingway-blocks/author-box
 * Description: The post author’s avatar, name and biographical info, for the end of a post in the Single Posts template.
 * Categories: about, posts
 * Keywords: author, bio, biography, byline, about
 * Viewport Width: 1200
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'About the author', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"},"border":{"top":{"color":"var:preset|color|contrast-5","width":"1px","style":"solid"},"bottom":{"color":"var:preset|color|contrast-5","width":"1px","style":"solid"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--contrast-5);border-top-style:solid;border-top-width:1px;border-bottom-color:var(--wp--preset--color--contrast-5);border-bottom-style:solid;border-bottom-width:1px;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:avatar {"size":64,"isLink":true,"style":{"layout":{"selfStretch":"fixedNoShrink","flexSize":"64px"}}} /-->

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"600","letterSpacing":"var(--wp--custom--typography--letter-spacing--uppercase)","textTransform":"uppercase"}},"textColor":"contrast-3","fontSize":"heading-6","fontFamily":"accent"} -->
		<p class="has-contrast-3-color has-text-color has-accent-font-family has-heading-6-font-size" style="font-style:normal;font-weight:600;letter-spacing:var(--wp--custom--typography--letter-spacing--uppercase);text-transform:uppercase"><?php echo esc_html_x( 'Written by', 'Author box label', 'hemingway-blocks' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:post-author-name {"isLink":true,"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"},"typography":{"textDecoration":"underline"}}}}},"fontSize":"large","fontFamily":"heading"} /-->

		<!-- wp:post-author-biography {"fontSize":"small"} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
