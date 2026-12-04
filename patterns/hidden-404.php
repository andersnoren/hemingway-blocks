<?php
/**
 * Title: 404
 * Slug: hemingway-blocks/hidden-404
 * Inserter: no
 *
 * @package Hemingway_Blocks
 */

?>

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( '404', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
	<!-- wp:heading {"level":1,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"heading-1"} -->
	<h1 class="wp-block-heading has-heading-1-font-size" style="margin-top:0;margin-bottom:0"><?php echo esc_html_x( 'Error 404', 'Heading for a page that is not found', 'hemingway-blocks' ); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"fontSize":"medium"} -->
	<p class="has-medium-font-size"><?php echo esc_html_x( 'It seems like you have tried to open a page that doesn’t exist. It could have been deleted, moved, or it never existed at all. You are welcome to search for what you are looking for with the form below.', 'Message explaining that a page could not be found', 'hemingway-blocks' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'hemingway-blocks' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search…', 'Search form placeholder', 'hemingway-blocks' ); ?>","buttonText":"<?php echo esc_attr_x( 'Search', 'Search button text', 'hemingway-blocks' ); ?>","width":480,"widthUnit":"px","buttonUseIcon":true} /-->
</div>
<!-- /wp:group -->
