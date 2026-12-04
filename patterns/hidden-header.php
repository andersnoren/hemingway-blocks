<?php
/**
 * Title: Header
 * Slug: hemingway-blocks/hidden-header
 * Inserter: no
 */
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/header.webp","dimRatio":0,"overlayColor":"contrast","isUserOverlayColor":true,"minHeight":50,"contentPosition":"center center","className":"is-style-hemingway-blocks-cover-parallax","style":{"spacing":{"padding":{"right":"var:preset|spacing|50","left":"var:preset|spacing|50","top":"var:preset|spacing|hero-padding","bottom":"var:preset|spacing|hero-padding"}}},"layout":{"type":"default"}} -->
<div class="wp-block-cover is-style-hemingway-blocks-cover-parallax" style="padding-top:var(--wp--preset--spacing--hero-padding);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--hero-padding);padding-left:var(--wp--preset--spacing--50);min-height:50px"><span aria-hidden="true" class="wp-block-cover__background has-contrast-background-color has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/header.webp" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}},"backgroundColor":"contrast","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-contrast-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:site-title {"textAlign":"center","style":{"typography":{"textTransform":"uppercase","letterSpacing":"var(--wp--custom--letter-spacing--site-title)","fontStyle":"normal","fontWeight":"700"},"elements":{"link":{"color":{"text":"var:preset|color|base"},":hover":{"color":{"text":"var:preset|color|accent-2"}}}}},"fontSize":"heading-3","fontFamily":"accent"} /-->

<!-- wp:separator {"className":"is-style-default","style":{"spacing":{"margin":{"top":"24px","bottom":"24px"}}},"backgroundColor":"contrast-2"} -->
<hr class="wp-block-separator has-text-color has-contrast-2-color has-alpha-channel-opacity has-contrast-2-background-color has-background is-style-default" style="margin-top:24px;margin-bottom:24px"/>
<!-- /wp:separator -->

<!-- wp:site-tagline {"textAlign":"center","style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast-4"}}}},"textColor":"contrast-4","fontSize":"medium","fontFamily":"accent"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"0","bottom":"0"}},"position":{"type":""},"elements":{"link":{"color":{"text":"var:preset|color|contrast-4"}}}},"backgroundColor":"contrast","textColor":"contrast-4","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide has-contrast-4-color has-contrast-background-color has-text-color has-background has-link-color" style="margin-top:0;margin-bottom:0">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:navigation {"icon":"menu","overlayBackgroundColor":"contrast","overlayTextColor":"contrast-4","align":"wide","className":"is-style-hemingway-blocks-navigation-slash-separator","style":{"spacing":{"margin":{"top":"0"},"blockGap":"0"},"layout":{"selfStretch":"fit","flexSize":null},"typography":{"fontStyle":"normal","fontWeight":"700","letterSpacing":"var(--wp--custom--letter-spacing--uppercase)","textTransform":"uppercase"}},"fontSize":"xx-small","fontFamily":"accent","layout":{"type":"flex","orientation":"horizontal"}} /-->

		<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'hemingway-blocks' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search…', 'Search form placeholder', 'hemingway-blocks' ); ?>","buttonText":"<?php echo esc_attr_x( 'Search', 'Search button text', 'hemingway-blocks' ); ?>","buttonPosition":"button-only","buttonUseIcon":true,"isSearchFieldHidden":true,"metadata":{"blockVisibility":{"viewport":{"desktop":false}}},"className":"is-style-hemingway-blocks-search-navigation-bar"} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
