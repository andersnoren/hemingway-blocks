<?php
/**
 * Title: Post footer
 * Slug: hemingway-blocks/hidden-post-footer
 * Inserter: no
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Post terms', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50","margin":{"top":"var:preset|spacing|90"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--90)">
	<!-- wp:post-terms {"term":"category","separator":", ","className":"is-style-hemingway-blocks-post-terms-category-icon"} /-->

	<!-- wp:post-terms {"term":"post_tag","separator":"  ","className":"is-style-hemingway-blocks-post-terms-styled-tags"} /-->
</div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"hemingway-blocks/hidden-post-navigation"} /-->

<!-- wp:pattern {"slug":"hemingway-blocks/hidden-comments"} /-->
