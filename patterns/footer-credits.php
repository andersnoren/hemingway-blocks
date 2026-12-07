<?php
/**
 * Title: Footer with credits only
 * Slug: hemingway-blocks/footer-credits
 * Categories: hemingway-blocks, footer
 * Block Types: core/template-part/footer
 * Description: A dark footer with only the credit line: the copyright and site title, the theme credit and a link to the top.
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Footer', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"contrast","textColor":"contrast-5","fontFamily":"accent","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-contrast-5-color has-contrast-background-color has-text-color has-background has-accent-font-family" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:template-part {"slug":"credits","area":"uncategorized","align":"wide"} /-->
</div>
<!-- /wp:group -->
