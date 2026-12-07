<?php
/**
 * Title: Simple header
 * Slug: hemingway-blocks/header-simple
 * Categories: hemingway-blocks, header
 * Block Types: core/template-part/header
 * Description: The site title and tagline centered on the page background, with the menu centered below between two thin lines.
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--50)"><!-- wp:site-title {"textAlign":"center","style":{"typography":{"textTransform":"uppercase","letterSpacing":"var(--wp--custom--typography--letter-spacing--site-title)"},"elements":{"link":{"color":{"text":"var:preset|color|contrast-2"},":hover":{"color":{"text":"var:preset|color|accent-1"}}}}}} /-->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"24px","bottom":"24px"}}},"layout":{"type":"constrained","contentSize":"96px"}} -->
<div class="wp-block-group" style="margin-top:24px;margin-bottom:24px"><!-- wp:separator {"className":"is-style-hemingway-blocks-separator-thick","backgroundColor":"contrast-5"} -->
<hr class="wp-block-separator has-text-color has-contrast-5-color has-alpha-channel-opacity has-contrast-5-background-color has-background is-style-hemingway-blocks-separator-thick"/>
<!-- /wp:separator --></div>
<!-- /wp:group -->

<!-- wp:site-tagline {"textColor":"contrast-3"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"0","bottom":"0"}},"position":{"type":"sticky","top":"0px"},"@mobile":{"position":{"type":""}},"border":{"top":{"color":"var:preset|color|contrast-5","width":"1px","style":"solid"},"bottom":{"color":"var:preset|color|contrast-5","width":"1px","style":"solid"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast-2"},":hover":{"color":{"text":"var:preset|color|accent-1"}}}}},"backgroundColor":"base","textColor":"contrast-2","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide has-contrast-2-color has-base-background-color has-text-color has-background has-link-color" style="border-top-color:var(--wp--preset--color--contrast-5);border-top-style:solid;border-top-width:1px;border-bottom-color:var(--wp--preset--color--contrast-5);border-bottom-style:solid;border-bottom-width:1px;margin-top:0;margin-bottom:0">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"},"@mobile":{"layout":{"justifyContent":"space-between"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:navigation {"icon":"menu","overlayBackgroundColor":"base","overlayTextColor":"contrast-2","align":"wide","className":"is-style-hemingway-blocks-navigation-slash-separator","style":{"spacing":{"margin":{"top":"0"},"blockGap":"0"},"layout":{"selfStretch":"fit","flexSize":null}},"fontSize":"heading-6","fontFamily":"accent","layout":{"type":"flex","orientation":"horizontal","justifyContent":"center"}} /-->

		<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'hemingway-blocks' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search…', 'Search form placeholder', 'hemingway-blocks' ); ?>","buttonText":"<?php echo esc_attr_x( 'Search', 'Search button text', 'hemingway-blocks' ); ?>","buttonPosition":"button-only","buttonUseIcon":true,"isSearchFieldHidden":true,"metadata":{"blockVisibility":{"viewport":{"tablet":false,"desktop":false}}},"className":"is-style-hemingway-blocks-search-navigation-bar"} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
