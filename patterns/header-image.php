<?php
/**
 * Title: Header with image
 * Slug: hemingway-blocks/header-image
 * Categories: hemingway-blocks, header
 * Block Types: core/template-part/header
 * Description: The classic Hemingway header: the site title and tagline in a dark box over a full-width image with a parallax effect, and the navigation bar below.
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:cover {"url":"<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/header.webp","dimRatio":0,"overlayColor":"contrast","isUserOverlayColor":true,"minHeight":50,"contentPosition":"center center","className":"is-style-hemingway-blocks-cover-parallax","style":{"spacing":{"padding":{"right":"var:preset|spacing|50","left":"var:preset|spacing|50","top":"var:preset|spacing|hero-padding","bottom":"var:preset|spacing|hero-padding"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"default"}} -->
<div class="wp-block-cover is-style-hemingway-blocks-cover-parallax" style="padding-top:var(--wp--preset--spacing--hero-padding);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--hero-padding);padding-left:var(--wp--preset--spacing--50);margin-top:0;margin-bottom:0;min-height:50px"><span aria-hidden="true" class="wp-block-cover__background has-contrast-background-color has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/header.webp" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}},"backgroundColor":"contrast","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-contrast-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:site-title {"textAlign":"center","style":{"typography":{"textTransform":"uppercase","letterSpacing":"var(--wp--custom--typography--letter-spacing--site-title)"},"elements":{"link":{"color":{"text":"var:preset|color|base"},":hover":{"color":{"text":"var:preset|color|accent-2"}}}}}} /-->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"24px","bottom":"24px"}}},"layout":{"type":"constrained","contentSize":"96px"}} -->
<div class="wp-block-group" style="margin-top:24px;margin-bottom:24px"><!-- wp:separator {"className":"is-style-hemingway-blocks-separator-thick","backgroundColor":"contrast-2"} -->
<hr class="wp-block-separator has-text-color has-contrast-2-color has-alpha-channel-opacity has-contrast-2-background-color has-background is-style-hemingway-blocks-separator-thick"/>
<!-- /wp:separator --></div>
<!-- /wp:group -->

<!-- wp:site-tagline /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:template-part {"slug":"navigation-bar","area":"uncategorized"} /-->
