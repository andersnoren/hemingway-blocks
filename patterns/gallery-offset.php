<?php
/**
 * Title: Offset gallery
 * Slug: hemingway-blocks/gallery-offset
 * Description: Three columns of images in mixed portrait and landscape ratios, with the middle column offset from the outer ones.
 * Categories: hemingway-blocks, gallery, featured
 * Keywords: gallery, images, photos, photographs, portfolio, grid, offset
 * Viewport Width: 1200
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:columns {"verticalAlignment":"center","metadata":{"name":"<?php echo esc_attr_x( 'Offset gallery', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center">
	<!-- wp:column {"verticalAlignment":"center","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
	<div class="wp-block-column is-vertically-aligned-center">
		<!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"var:preset|border-radius|small"}}} -->
		<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/placeholders/black-4x3.png" alt="" style="border-radius:var(--wp--preset--border-radius--small);aspect-ratio:4/3;object-fit:cover"/></figure>
		<!-- /wp:image -->

		<!-- wp:image {"aspectRatio":"3/4","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"var:preset|border-radius|small"}}} -->
		<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/placeholders/black-3x4.png" alt="" style="border-radius:var(--wp--preset--border-radius--small);aspect-ratio:3/4;object-fit:cover"/></figure>
		<!-- /wp:image -->

		<!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"var:preset|border-radius|small"}}} -->
		<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/placeholders/black-4x3.png" alt="" style="border-radius:var(--wp--preset--border-radius--small);aspect-ratio:4/3;object-fit:cover"/></figure>
		<!-- /wp:image -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"verticalAlignment":"center","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
	<div class="wp-block-column is-vertically-aligned-center">
		<!-- wp:image {"aspectRatio":"3/4","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"var:preset|border-radius|small"}}} -->
		<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/placeholders/black-3x4.png" alt="" style="border-radius:var(--wp--preset--border-radius--small);aspect-ratio:3/4;object-fit:cover"/></figure>
		<!-- /wp:image -->

		<!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"var:preset|border-radius|small"}}} -->
		<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/placeholders/black-4x3.png" alt="" style="border-radius:var(--wp--preset--border-radius--small);aspect-ratio:4/3;object-fit:cover"/></figure>
		<!-- /wp:image -->

		<!-- wp:image {"aspectRatio":"3/4","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"var:preset|border-radius|small"}}} -->
		<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/placeholders/black-3x4.png" alt="" style="border-radius:var(--wp--preset--border-radius--small);aspect-ratio:3/4;object-fit:cover"/></figure>
		<!-- /wp:image -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"verticalAlignment":"center","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
	<div class="wp-block-column is-vertically-aligned-center">
		<!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"var:preset|border-radius|small"}}} -->
		<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/placeholders/black-4x3.png" alt="" style="border-radius:var(--wp--preset--border-radius--small);aspect-ratio:4/3;object-fit:cover"/></figure>
		<!-- /wp:image -->

		<!-- wp:image {"aspectRatio":"3/4","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"var:preset|border-radius|small"}}} -->
		<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/placeholders/black-3x4.png" alt="" style="border-radius:var(--wp--preset--border-radius--small);aspect-ratio:3/4;object-fit:cover"/></figure>
		<!-- /wp:image -->

		<!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"var:preset|border-radius|small"}}} -->
		<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/placeholders/black-4x3.png" alt="" style="border-radius:var(--wp--preset--border-radius--small);aspect-ratio:4/3;object-fit:cover"/></figure>
		<!-- /wp:image -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->
