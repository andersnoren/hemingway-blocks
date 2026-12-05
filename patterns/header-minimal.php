<?php
/**
 * Title: Minimal header
 * Slug: hemingway-blocks/header-minimal
 * Categories: header
 * Block Types: core/template-part/header
 * Description: The site title and tagline centered on the page background, with the navigation bar below.
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|90","bottom":"var:preset|spacing|90","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"contrast-2","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-contrast-2-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--90);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--90);padding-left:var(--wp--preset--spacing--50)"><!-- wp:site-title {"textAlign":"center","style":{"typography":{"textTransform":"uppercase","letterSpacing":"var(--wp--custom--typography--letter-spacing--site-title)"},"elements":{"link":{"color":{"text":"var:preset|color|base"},":hover":{"color":{"text":"var:preset|color|accent-2"}}}}}} /-->

<!-- wp:separator {"className":"is-style-default","style":{"spacing":{"margin":{"top":"24px","bottom":"24px"}}},"backgroundColor":"contrast-3"} -->
<hr class="wp-block-separator has-text-color has-contrast-3-color has-alpha-channel-opacity has-contrast-3-background-color has-background is-style-default" style="margin-top:24px;margin-bottom:24px"/>
<!-- /wp:separator -->

<!-- wp:site-tagline /--></div>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"navigation-bar","area":"uncategorized"} /-->
