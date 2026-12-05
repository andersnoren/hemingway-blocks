<?php
/**
 * Title: Credits
 * Slug: hemingway-blocks/hidden-credits
 * Inserter: no
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Credits', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"align":"wide","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|70"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast-4"},":hover":{"color":{"text":"var:preset|color|base"}}}}},"textColor":"contrast-4","fontSize":"heading-6","fontFamily":"accent","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide has-contrast-4-color has-text-color has-link-color has-heading-6-font-size has-accent-font-family" style="margin-top:0;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70)">

	<!-- wp:group {"style":{"spacing":{"blockGap":"0.3em"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"hemingway-blocks/copyright"}},"name":"<?php echo esc_attr_x( 'Copyright', 'Block name in the editor', 'hemingway-blocks' ); ?>"}} -->
		<p><?php echo esc_html( hemingway_blocks_get_copyright() ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:site-title {"level":0,"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast-4"},"typography":{"textDecoration":"underline"},":hover":{"color":{"text":"var:preset|color|base"},"typography":{"textDecoration":"none"}}}},"typography":{"fontFamily":"inherit","fontSize":"inherit","fontWeight":"inherit","letterSpacing":"inherit","lineHeight":"inherit","textTransform":"inherit"}}} /-->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"style":{"spacing":{"blockGap":"0.4em"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"metadata":{"blockVisibility":{"viewport":{"mobile":false}}}} -->
		<p><?php /* translators: %s: Link to the theme author's website. */ printf( esc_html__( 'Theme by %s', 'hemingway-blocks' ), '<a href="https://andersnoren.se">Anders Norén</a>' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:icon {"icon":"hemingway-blocks/slash","textColor":"contrast-2","style":{"dimensions":{"width":"0.5em"}},"metadata":{"blockVisibility":{"viewport":{"mobile":false}}}} /-->

		<!-- wp:paragraph {"className":"hemingway-blocks-to-top"} -->
		<p class="hemingway-blocks-to-top"><a href="#" title="<?php echo esc_attr__( 'To the top', 'hemingway-blocks' ); ?>"><?php echo esc_html__( 'Up', 'hemingway-blocks' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
