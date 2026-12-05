<?php
/**
 * Title: Image and text
 * Slug: hemingway-blocks/image-and-text
 * Description: An image beside a heading, a short text and a button.
 * Categories: text, featured
 * Keywords: media, image, text, feature, intro
 * Viewport Width: 1200
 *
 * @package Hemingway_Blocks
 */

?>
<!-- wp:media-text {"mediaType":"image","verticalAlignment":"center","imageFill":true,"focalPoint":{"x":0.3,"y":0.5}} -->
<div class="wp-block-media-text is-stacked-on-mobile is-vertically-aligned-center is-image-fill-element"><figure class="wp-block-media-text__media"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/header.webp" alt="<?php echo esc_attr_x( 'A wooden barn in a sunlit field with bare trees', 'Image description', 'hemingway-blocks' ); ?>" style="object-position:30% 50%"/></figure><div class="wp-block-media-text__content"><!-- wp:heading {"fontSize":"heading-3"} -->
<h2 class="wp-block-heading has-heading-3-font-size"><?php echo esc_html_x( 'Something Worth Reading', 'Image and text pattern placeholder text', 'hemingway-blocks' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'Pair a photo with a few sentences to point readers to a series, a project or a post you’re proud of. Replace the image with one of your own.', 'Image and text pattern placeholder text', 'hemingway-blocks' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html_x( 'Read More', 'Image and text pattern button', 'hemingway-blocks' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:media-text -->
