<?php
/**
 * Title: Post navigation
 * Slug: hemingway-blocks/hidden-post-navigation
 * Inserter: no
 *
 * @package Hemingway_Blocks
 */

?>

<!-- wp:group {"tagName":"nav","ariaLabel":"<?php esc_attr_e( 'Posts', 'hemingway-blocks' ); ?>","className":"is-style-hemingway-blocks-lines-above-below","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"4px","bottom":"4px"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<nav class="wp-block-group is-style-hemingway-blocks-lines-above-below" style="margin-top:var(--wp--preset--spacing--50);padding-top:4px;padding-bottom:4px" aria-label="<?php esc_attr_e( 'Posts', 'hemingway-blocks' ); ?>">
	<!-- wp:post-navigation-link {"type":"previous","label":"<?php echo esc_html_x( 'Previous post', 'Label above the title of the previous post', 'hemingway-blocks' ); ?>","showTitle":true,"linkLabel":true,"className":"is-style-hemingway-blocks-post-navigation-link","fontSize":"medium"} /-->

	<!-- wp:post-navigation-link {"textAlign":"right","label":"<?php echo esc_html_x( 'Next post', 'Label above the title of the next post', 'hemingway-blocks' ); ?>","showTitle":true,"linkLabel":true,"className":"is-style-hemingway-blocks-post-navigation-link","fontSize":"medium"} /-->
</nav>
<!-- /wp:group -->
