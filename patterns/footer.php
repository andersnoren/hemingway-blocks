<?php
/**
 * Title: Footer with categories, latest posts and latest comments
 * Slug: hemingway-blocks/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Description: A dark footer with three columns (categories, latest posts and latest comments) and a credit line.
 */
?>

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Footer', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|90","bottom":"0"},"margin":{"top":"0","bottom":"0"}},"elements":{"link":{"color":{"text":"var:preset|color|accent-2"},":hover":{"color":{"text":"var:preset|color|base"}}}}},"backgroundColor":"contrast","textColor":"contrast-4","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-contrast-4-color has-contrast-background-color has-text-color has-background has-link-color has-small-font-size" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--90);padding-bottom:0">

	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|80","left":"5%"},"padding":{"bottom":"var:preset|spacing|90"}}}} -->
	<div class="wp-block-columns alignwide" style="padding-bottom:var(--wp--preset--spacing--90)">

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:heading {"textColor":"base","fontSize":"heading-6"} -->
				<h2 class="wp-block-heading has-base-color has-text-color has-heading-6-font-size"><?php echo esc_html_x( 'Categories', 'Footer heading', 'hemingway-blocks' ); ?></h2>
				<!-- /wp:heading -->

				<!-- wp:categories {"className":"is-style-hemingway-blocks-list-separated"} /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:heading {"textColor":"base","fontSize":"heading-6"} -->
				<h2 class="wp-block-heading has-base-color has-text-color has-heading-6-font-size"><?php echo esc_html_x( 'Latest Posts', 'Footer heading', 'hemingway-blocks' ); ?></h2>
				<!-- /wp:heading -->

				<!-- wp:latest-posts {"displayFeaturedImage":true,"featuredImageAlign":"left","featuredImageSizeSlug":"thumbnail","featuredImageSizeWidth":48,"featuredImageSizeHeight":48,"addLinkToFeaturedImage":true} /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:heading {"textColor":"base","fontSize":"heading-6"} -->
				<h2 class="wp-block-heading has-base-color has-text-color has-heading-6-font-size"><?php echo esc_html_x( 'Latest Comments', 'Footer heading', 'hemingway-blocks' ); ?></h2>
				<!-- /wp:heading -->

				<!-- wp:latest-comments {"displayAvatar":true,"displayDate":false,"displayExcerpt":false} /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

	<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Credits', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"align":"wide","style":{"border":{"top":{"color":"var:preset|color|contrast-2","width":"2px"}},"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|70"}},"typography":{"fontStyle":"normal","fontWeight":"700"},"elements":{"link":{"color":{"text":"var:preset|color|contrast-4"},":hover":{"color":{"text":"var:preset|color|base"}}}}},"textColor":"contrast-4","fontSize":"heading-6","fontFamily":"heading","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide has-contrast-4-color has-text-color has-link-color has-heading-font-family has-heading-6-font-size" style="border-top-color:var(--wp--preset--color--contrast-2);border-top-width:2px;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70);font-style:normal;font-weight:700">

		<!-- wp:group {"style":{"spacing":{"blockGap":"0.3em"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"hemingway-blocks/copyright"}},"name":"<?php echo esc_attr_x( 'Copyright', 'Block name in the editor', 'hemingway-blocks' ); ?>"}} -->
			<p><?php echo esc_html( hemingway_blocks_get_copyright() ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:site-title {"level":0,"style":{"typography":{"fontSize":"inherit","fontWeight":"inherit","letterSpacing":"inherit","textTransform":"inherit"}}} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph -->
		<p><?php
			/* translators: %s: Link to the theme author's website. */
			printf( esc_html__( 'Theme by %s', 'hemingway-blocks' ), '<a href="https://andersnoren.se">Anders Norén</a>' );
		?> &mdash; <a href="#" title="<?php echo esc_attr__( 'To the top', 'hemingway-blocks' ); ?>"><?php echo esc_html__( 'Up', 'hemingway-blocks' ); ?> &uarr;</a></p>
		<!-- /wp:paragraph -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
