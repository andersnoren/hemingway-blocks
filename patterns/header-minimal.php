<?php
/**
 * Title: Minimal header
 * Slug: hemingway-blocks/header-minimal
 * Categories: header
 * Block Types: core/template-part/header
 * Description: The site title and tagline centered on a dark background, fading out on scroll like the classic header, with the navigation bar below.
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:cover {"overlayColor":"contrast","isUserOverlayColor":true,"minHeight":50,"contentPosition":"center center","className":"is-style-hemingway-blocks-cover-parallax","style":{"spacing":{"padding":{"top":"var:preset|spacing|90","bottom":"var:preset|spacing|90","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover is-style-hemingway-blocks-cover-parallax" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--90);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--90);padding-left:var(--wp--preset--spacing--50);min-height:50px"><span aria-hidden="true" class="wp-block-cover__background has-contrast-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:site-title {"textAlign":"center","style":{"typography":{"textTransform":"uppercase","letterSpacing":"var(--wp--custom--typography--letter-spacing--site-title)"},"elements":{"link":{"color":{"text":"var:preset|color|base"},":hover":{"color":{"text":"var:preset|color|accent-2"}}}}}} /-->

<!-- wp:separator {"className":"is-style-default","style":{"spacing":{"margin":{"top":"24px","bottom":"24px"}}},"backgroundColor":"contrast-2"} -->
<hr class="wp-block-separator has-text-color has-contrast-2-color has-alpha-channel-opacity has-contrast-2-background-color has-background is-style-default" style="margin-top:24px;margin-bottom:24px"/>
<!-- /wp:separator -->

<!-- wp:site-tagline /--></div></div>
<!-- /wp:cover -->

<!-- wp:separator {"align":"full","className":"is-style-wide","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"contrast-2"} -->
<hr class="wp-block-separator alignfull has-text-color has-contrast-2-color has-alpha-channel-opacity has-contrast-2-background-color has-background is-style-wide" style="margin-top:0;margin-bottom:0"/>
<!-- /wp:separator -->

<!-- wp:template-part {"slug":"navigation-bar","area":"uncategorized"} /-->
