<?php
/**
 * Title: Simple footer with topics, latest posts and latest comments
 * Slug: hemingway-blocks/footer-simple-columns
 * Categories: footer
 * Block Types: core/template-part/footer
 * Description: Three columns (the most used categories, latest posts and latest comments) and a credit line on the page background, below a thin line, to match the Simple header.
 *
 * @package Hemingway_Blocks
 */

?>

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Footer', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|90","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|50"},"elements":{"link":{"color":{"text":"var:preset|color|accent-1"},":hover":{"color":{"text":"var:preset|color|contrast"}}}},"border":{"top":{"color":"var:preset|color|contrast-5","width":"1px","style":"solid"}}},"backgroundColor":"base","textColor":"contrast-3","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-contrast-3-color has-base-background-color has-text-color has-background has-link-color has-small-font-size" style="border-top-color:var(--wp--preset--color--contrast-5);border-top-style:solid;border-top-width:1px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--90);padding-bottom:var(--wp--preset--spacing--70)">

	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|80","left":"5%"},"padding":{"bottom":"var:preset|spacing|90"}}}} -->
	<div class="wp-block-columns alignwide" style="padding-bottom:var(--wp--preset--spacing--90)">

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:heading {"textColor":"contrast","fontSize":"heading-6","fontFamily":"accent"} -->
				<h2 class="wp-block-heading has-contrast-color has-text-color has-accent-font-family has-heading-6-font-size"><?php echo esc_html_x( 'Topics', 'Footer heading', 'hemingway-blocks' ); ?></h2>
				<!-- /wp:heading -->

				<!-- wp:terms-query {"termQuery":{"perPage":8,"taxonomy":"category","order":"desc","orderBy":"count","include":[],"hideEmpty":true,"showNested":false,"inherit":false},"metadata":{"name":"<?php echo esc_attr_x( 'Topics', 'Block name in the editor', 'hemingway-blocks' ); ?>"}} -->
				<div class="wp-block-terms-query">
					<!-- wp:term-template {"className":"is-style-hemingway-blocks-terms-separated-clickable"} -->
						<!-- wp:group {"style":{"spacing":{"blockGap":"0.5em"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
						<div class="wp-block-group">
							<!-- wp:term-name {"isLink":true,"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"},"typography":{"textDecoration":"underline"}}}}}} /-->
							<!-- wp:term-count {"bracketType":"none","className":"is-style-hemingway-blocks-term-count-pill"} /-->
						</div>
						<!-- /wp:group -->
					<!-- /wp:term-template -->
				</div>
				<!-- /wp:terms-query -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:heading {"textColor":"contrast","fontSize":"heading-6","fontFamily":"accent"} -->
				<h2 class="wp-block-heading has-contrast-color has-text-color has-accent-font-family has-heading-6-font-size"><?php echo esc_html_x( 'Latest Posts', 'Footer heading', 'hemingway-blocks' ); ?></h2>
				<!-- /wp:heading -->

				<!-- wp:query {"query":{"perPage":5,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"ignore","inherit":false,"excludeCurrent":true},"metadata":{"name":"<?php echo esc_attr_x( 'Latest Posts', 'Block name in the editor', 'hemingway-blocks' ); ?>"}} -->
				<div class="wp-block-query">
					<!-- wp:post-template {"className":"is-style-hemingway-blocks-clickable-posts","style":{"spacing":{"blockGap":"var:preset|spacing|40"},"typography":{"lineHeight":"1.4"}},"layout":{"type":"default"}} -->
						<!-- wp:group {"style":{"spacing":{"blockGap":"0.75em"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
						<div class="wp-block-group">
							<!-- wp:group {"style":{"dimensions":{"minHeight":"3.125em"},"layout":{"selfStretch":"fixedNoShrink","flexSize":"3.125em"},"border":{"radius":"var(--wp--preset--border-radius--small)"},"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"}}},"backgroundColor":"base-2","layout":{"type":"default"}} -->
							<div class="wp-block-group has-base-2-background-color has-background" style="border-radius:var(--wp--preset--border-radius--small);min-height:3.125em;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0">
								<!-- wp:post-featured-image {"aspectRatio":"1","width":"3.125em","height":"3.125em","sizeSlug":"thumbnail"} /-->
							</div>
							<!-- /wp:group -->

							<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical"}} -->
							<div class="wp-block-group">
								<!-- wp:post-title {"level":0,"isLink":true,"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast"},"typography":{"textDecoration":"none"},":hover":{"color":{"text":"var:preset|color|accent-1"},"typography":{"textDecoration":"underline"}}}}}} /-->

								<!-- wp:post-date {"textColor":"contrast-3","fontSize":"x-small"} /-->
							</div>
							<!-- /wp:group -->
						</div>
						<!-- /wp:group -->
					<!-- /wp:post-template -->
				</div>
				<!-- /wp:query -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:heading {"textColor":"contrast","fontSize":"heading-6","fontFamily":"accent"} -->
				<h2 class="wp-block-heading has-contrast-color has-text-color has-accent-font-family has-heading-6-font-size"><?php echo esc_html_x( 'Latest Comments', 'Footer heading', 'hemingway-blocks' ); ?></h2>
				<!-- /wp:heading -->

				<!-- wp:latest-comments {"displayAvatar":true,"displayDate":false,"displayExcerpt":false,"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast"},":hover":{"color":{"text":"var:preset|color|accent-1"}}}}}} /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

	<!-- wp:separator {"align":"wide","className":"is-style-wide","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"contrast-5"} -->
	<hr class="wp-block-separator alignwide has-text-color has-contrast-5-color has-alpha-channel-opacity has-contrast-5-background-color has-background is-style-wide" style="margin-top:0;margin-bottom:0"/>
	<!-- /wp:separator -->

	<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Credits', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"align":"wide","style":{"spacing":{"margin":{"top":"0"}},"elements":{"link":{"color":{"text":"var:preset|color|contrast-3"},":hover":{"color":{"text":"var:preset|color|contrast"}}}}},"textColor":"contrast-3","fontSize":"heading-6","fontFamily":"accent","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide has-contrast-3-color has-text-color has-link-color has-heading-6-font-size has-accent-font-family" style="margin-top:0">

		<!-- wp:group {"style":{"spacing":{"blockGap":"0.3em"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"hemingway-blocks/copyright"}},"name":"<?php echo esc_attr_x( 'Copyright', 'Block name in the editor', 'hemingway-blocks' ); ?>"}} -->
			<p><?php echo esc_html( hemingway_blocks_get_copyright() ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:site-title {"level":0,"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast-3"},"typography":{"textDecoration":"underline"},":hover":{"color":{"text":"var:preset|color|contrast"},"typography":{"textDecoration":"none"}}}},"typography":{"fontFamily":"inherit","fontSize":"inherit","fontWeight":"inherit","letterSpacing":"inherit","lineHeight":"inherit","textTransform":"inherit"}}} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"style":{"spacing":{"blockGap":"0.4em"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"metadata":{"blockVisibility":{"viewport":{"mobile":false}}}} -->
			<p><?php /* translators: %s: Link to the theme author's website. */ printf( esc_html__( 'Theme by %s', 'hemingway-blocks' ), '<a href="https://andersnoren.se">Anders Norén</a>' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:icon {"icon":"hemingway-blocks/slash","textColor":"contrast-5","style":{"dimensions":{"width":"0.5em"}},"metadata":{"blockVisibility":{"viewport":{"mobile":false}}}} /-->

			<!-- wp:paragraph {"className":"hemingway-blocks-to-top"} -->
			<p class="hemingway-blocks-to-top"><a href="#" title="<?php echo esc_attr__( 'To the top', 'hemingway-blocks' ); ?>"><?php echo esc_html__( 'Up', 'hemingway-blocks' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
