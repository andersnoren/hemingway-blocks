<?php
/**
 * Title: Comments
 * Slug: hemingway-blocks/hidden-comments
 * Inserter: no
 *
 * @package Hemingway_Blocks
 */

?>

<!-- wp:comments {"className":"wp-block-comments-query-loop"} -->
<div class="wp-block-comments wp-block-comments-query-loop">
	<!-- wp:comments-title {"showPostTitle":false,"style":{"spacing":{"margin":{"top":"var:preset|spacing|90","bottom":"var:preset|spacing|70"}}},"fontSize":"heading-3"} /-->
	<!-- wp:comment-template {"className":"is-style-hemingway-blocks-comments-separated"} -->
	<!-- wp:group {"style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}}} -->
	<div class="wp-block-group" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--60)">
		<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
		<div class="wp-block-group">
			<!-- wp:avatar {"size":50} /-->
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
			<div class="wp-block-group">
				<!-- wp:comment-author-name /-->
				<!-- wp:comment-date /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50","padding":{"left":"66px"}},"@tablet":{"spacing":{"padding":{"left":"0"}}},"@mobile":{"spacing":{"padding":{"left":"0"}}}}} -->
		<div class="wp-block-group" style="padding-left:66px">
			<!-- wp:comment-content /-->
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
			<div class="wp-block-group">
				<!-- wp:comment-edit-link /-->
				<!-- wp:comment-reply-link /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
	<!-- /wp:comment-template -->

	<!-- wp:comments-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} -->
	<!-- wp:comments-pagination-previous /-->
	<!-- wp:comments-pagination-next /-->
	<!-- /wp:comments-pagination -->

	<!-- wp:post-comments-form {"style":{"spacing":{"margin":{"top":"var:preset|spacing|90"}}}} /-->
</div>
<!-- /wp:comments -->
