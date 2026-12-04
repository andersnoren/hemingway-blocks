<?php
/**
 * Title: Post navigation
 * Slug: hemingway-blocks/hidden-post-navigation
 * Inserter: no
 *
 * @package Hemingway_Blocks
 */

?>

<!-- wp:group {"tagName":"nav","ariaLabel":"<?php esc_attr_e( 'Posts', 'hemingway-blocks' ); ?>","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"0"}},"layout":{"type":"default"}} -->
<nav class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)" aria-label="<?php esc_attr_e( 'Posts', 'hemingway-blocks' ); ?>">
	<!-- wp:separator {"className":"is-style-wide","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
	<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide" style="margin-top:0;margin-bottom:0"/>
	<!-- /wp:separator -->

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
	<div class="wp-block-group">
		<!-- wp:post-navigation-link {"type":"previous","label":"<?php echo esc_html_x( 'Previous post', 'Label above the title of the previous post', 'hemingway-blocks' ); ?>","showTitle":true,"linkLabel":true,"className":"is-style-hemingway-blocks-post-navigation-link","fontSize":"medium"} /-->

		<!-- wp:post-navigation-link {"textAlign":"right","label":"<?php echo esc_html_x( 'Next post', 'Label above the title of the next post', 'hemingway-blocks' ); ?>","showTitle":true,"linkLabel":true,"className":"is-style-hemingway-blocks-post-navigation-link","fontSize":"medium"} /-->
	</div>
	<!-- /wp:group -->

	<!-- wp:separator {"className":"is-style-wide","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
	<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide" style="margin-top:0;margin-bottom:0"/>
	<!-- /wp:separator -->
</nav>
<!-- /wp:group -->
