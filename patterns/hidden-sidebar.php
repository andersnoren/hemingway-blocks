<?php
/**
 * Title: Sidebar
 * Slug: hemingway-blocks/hidden-sidebar
 * Inserter: no
 *
 * @package Hemingway_Blocks
 */

?>

<!-- wp:group {"tagName":"aside","style":{"spacing":{"blockGap":"var:preset|spacing|70","padding":{"right":"0","left":"0"}}},"fontFamily":"accent","layout":{"type":"default"}} -->
<aside class="wp-block-group has-accent-font-family" style="padding-right:0;padding-left:0">

<!-- wp:pattern {"slug":"hemingway-blocks/widget-search"} /-->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Widgets', 'Block name in the editor', 'hemingway-blocks' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|70"},"elements":{"link":{"color":{"text":"var:preset|color|contrast-2"},":hover":{"color":{"text":"var:preset|color|accent-1"}}},"heading":{"color":{"text":"var:preset|color|contrast-2"}}}},"textColor":"contrast-3","layout":{"type":"default"}} -->
<div class="wp-block-group has-contrast-3-color has-text-color has-link-color"><!-- wp:separator {"className":"is-style-hemingway-blocks-separator-thick"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-hemingway-blocks-separator-thick"/>
<!-- /wp:separator -->

<!-- wp:pattern {"slug":"hemingway-blocks/widget-recent-posts"} /-->

<!-- wp:separator {"className":"is-style-hemingway-blocks-separator-thick"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-hemingway-blocks-separator-thick"/>
<!-- /wp:separator -->

<!-- wp:pattern {"slug":"hemingway-blocks/widget-recent-comments"} /--></div>
<!-- /wp:group -->
</aside>
<!-- /wp:group -->
