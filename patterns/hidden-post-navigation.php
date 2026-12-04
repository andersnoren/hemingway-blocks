<?php
/**
 * Title: Post navigation
 * Slug: hemingway-blocks/hidden-post-navigation
 * Inserter: no
 */
?>

<!-- wp:group {"tagName":"nav","ariaLabel":"<?php esc_attr_e( 'Posts', 'hemingway-blocks' ); ?>","style":{"border":{"radius":"2px","top":{"color":"var:preset|color|contrast-5","width":"4px"},"bottom":{"color":"var:preset|color|contrast-5","width":"4px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<nav class="wp-block-group" style="border-radius:2px;border-top-color:var(--wp--preset--color--contrast-5);border-top-width:4px;border-bottom-color:var(--wp--preset--color--contrast-5);border-bottom-width:4px;margin-top:var(--wp--preset--spacing--50);padding-top:0;padding-bottom:0" aria-label="<?php esc_attr_e( 'Posts', 'hemingway-blocks' ); ?>">
	<!-- wp:post-navigation-link {"type":"previous","label":"<?php echo esc_html_x( 'Previous post', 'Label above the title of the previous post', 'hemingway-blocks' ); ?>","showTitle":true,"linkLabel":true,"className":"is-style-hemingway-blocks-post-navigation-link","fontSize":"medium"} /-->

	<!-- wp:post-navigation-link {"textAlign":"right","label":"<?php echo esc_html_x( 'Next post', 'Label above the title of the next post', 'hemingway-blocks' ); ?>","showTitle":true,"linkLabel":true,"className":"is-style-hemingway-blocks-post-navigation-link","fontSize":"medium"} /-->
</nav>
<!-- /wp:group -->
