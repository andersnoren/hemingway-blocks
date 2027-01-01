<?php
/**
 * Title: Compact header
 * Slug: hemingway-blocks/header-compact
 * Categories: hemingway-blocks, header
 * Block Types: core/template-part/header
 * Description: A single dark bar with the site title on the left and the menu on the right, which sticks to the top of the screen on scroll.
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"0","bottom":"0"}},"position":{"type":"sticky","top":"0px"},"@mobile":{"position":{"type":""}},"elements":{"link":{"color":{"text":"var:preset|color|contrast-4"}}}},"backgroundColor":"contrast","textColor":"contrast-4","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide has-contrast-4-color has-contrast-background-color has-text-color has-background has-link-color" style="margin-top:0;margin-bottom:0">
	<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|40"},"blockGap":{"top":"0","left":"var:preset|spacing|60"}},"@mobile":{"spacing":{"padding":{"top":"0"}}}},"layout":{"type":"flex","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--40)">
		<!-- wp:site-title {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"var(--wp--custom--typography--letter-spacing--uppercase)"},"spacing":{"padding":{"bottom":"var:preset|spacing|40"}},"@mobile":{"spacing":{"padding":{"top":"1em","bottom":"1em"}}},"elements":{"link":{"color":{"text":"var:preset|color|base"},":hover":{"color":{"text":"var:preset|color|accent-2"}}}}},"fontSize":"large"} /-->

		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"},"layout":{"selfStretch":"fit","flexSize":null}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group">
			<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'hemingway-blocks' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search…', 'Search form placeholder', 'hemingway-blocks' ); ?>","buttonText":"<?php echo esc_attr_x( 'Search', 'Search button text', 'hemingway-blocks' ); ?>","buttonPosition":"button-only","buttonUseIcon":true,"isSearchFieldHidden":true,"metadata":{"blockVisibility":{"viewport":{"tablet":false,"desktop":false}}},"className":"is-style-hemingway-blocks-search-navigation-bar"} /-->

			<!-- wp:navigation {"icon":"menu","overlayBackgroundColor":"contrast","overlayTextColor":"contrast-4","align":"wide","className":"is-style-hemingway-blocks-navigation-slash-separator","style":{"spacing":{"margin":{"top":"0"},"blockGap":"0"},"layout":{"selfStretch":"fit","flexSize":null},"css":"--hemingway-blocks-menu-padding-top: calc(1.8em - var(--wp--preset--spacing--40));"},"fontSize":"heading-6","fontFamily":"accent","layout":{"type":"flex","orientation":"horizontal","justifyContent":"left"}} /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
