=== Hemingway Blocks ===
Contributors: Anlino
Donate link: https://www.paypal.com/cgi-bin/webscr?cmd=_donations&business=anders%40andersnoren%2ese&lc=US&item_name=Free%20WordPress%20Themes%20from%20Anders%20Noren&currency_code=USD&bn=PP%2dDonationsBF%3abtn_donateCC_LG%2egif%3aNonHosted
Requires at least: 7.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: trunk
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Short sentences. Plain words. No clutter. A blog theme in the spirit of its namesake, rebuilt from the classic Hemingway theme as a block theme.

== Description ==

Short sentences. Plain words. No clutter. Hemingway Blocks is a blog theme in the spirit of its namesake, rebuilt from the classic Hemingway theme as a block theme. It keeps the look of the original and lets you edit every part of it in the Site Editor. It comes with five color schemes and four font pairings named after Hemingway’s stories and novels, plus a fifth pairing with the original Hemingway fonts. It includes more than 30 patterns for headers, footers, post lists, sidebar and footer widgets, and About, Archives and Contact pages, along with post and page layouts with and without the sidebar that you can make the default. It’s built with accessibility in mind. All that’s left is to write one true sentence. Demo: https://hemingway-blocks.andersnoren.se

== Accessibility ==

Hemingway Blocks is built with accessibility in mind. This is what the theme does:

* Skip link: A “Skip to content” link is the first focusable element on every page, and takes you past the header and the menu to the main content.
* Keyboard navigation: Menus, submenus, the mobile menu and all forms work with a keyboard. Links, buttons and form fields show a visible focus indicator.
* Headings: The site title, or the logo if you replace the title with one, is the main heading on the blog, the page that lists your posts. On other pages, a static front page included, the title of the post, page or archive is the main heading, and the headings below it follow in order. The Page No Title template has no title, so add a main heading yourself when you use it.
* Landmarks: Every page has header, navigation, main content and footer landmarks. The sidebar is marked as complementary content.
* Color contrast: Text has a contrast ratio of at least 4.5:1 against its background in the default colors and in all five color schemes. Link underlines, form field borders and focus indicators have at least 3:1.
* Links: Links in text are underlined, so they don’t rely on color alone.
* Forms: The fields in the comment form have visible labels, and the search fields have labels for screen readers.
* Motion: The parallax effect on the header image and the transitions on links, buttons and form fields are turned off when your device is set to reduce motion.
* Icons: The theme’s decorative icons are hidden from screen readers.

If you find an accessibility issue in the theme, please report it in the theme’s support forum on WordPress.org: https://wordpress.org/support/theme/hemingway-blocks/

== Installation ==

1. Make sure you’re running WordPress 7.2 or later.
2. Upload the theme.
3. Activate the theme.

== Frequently Asked Questions ==

= I’m switching from Hemingway. What happens to my widgets? =
Block themes don’t have widget areas, so your Hemingway widgets won’t show in Hemingway Blocks. They aren’t deleted, though. WordPress keeps them, and they come back if you switch back to Hemingway.

In Hemingway Blocks, the sidebar and the footer are template parts that you edit with blocks in the Site Editor (Appearance → Editor). Most widgets have a matching block, like Search, Latest Posts, Categories, Archives, Tag Cloud, Paragraph and Custom HTML. The Widgets pattern category also has more than a dozen ready-made sections for the sidebar and footer, from an About box and recent posts to tags, a featured post and a newsletter signup. The footer has three columns, like Hemingway’s Footer A, B and C.

= Does Hemingway Blocks support post formats? =
Yes, the same ones as Hemingway: aside, quote and video. On the blog and archive pages, posts with one of these formats are shown without their featured image and title, like in Hemingway. Asides get a light box and quotes a dark one. You set a post’s format under Format in the post settings in the editor. To list only posts with a certain format, use the format filter of the Query Loop block.

= How do I change the header image? =
Open the Site Editor (Appearance → Editor), select the header image, and replace it from the block toolbar. To change the whole header, select it, choose “Edit original”, and pick one of the four header layouts under Design in the sidebar: with an image, without an image, simple or compact.

= How do I change whether the navigation bar sticks to the top? =
On tablets and computers, the navigation bar stays at the top of the screen while you scroll. On phones it scrolls away with the page, so it doesn’t take up space you need for reading.

To change it, open the Site Editor (Appearance → Editor), select the navigation bar, choose “Edit original”, and select the dark Group block that holds the menu. To make it scroll away on all screens, set Position to Default in the block settings. To make it stick on phones too, pick Mobile in the device preview menu in the top toolbar, make sure “Responsive styles” is checked, and set Position to Sticky.

= Can I use the layout without the sidebar by default? =
Yes. In the Site Editor, open the Pages or Single Posts template, and pick a layout under Design in the sidebar. Pages can be set to Pages No Sidebar or Pages Full Width, and posts to Single Posts No Sidebar. To change the layout of a single post or page, pick the Post No Sidebar, Page No Sidebar or Page Full Width template in its settings instead.

= How do I change the colors and fonts? =
Open the Site Editor and go to Styles. There are five color schemes and five font pairings, and you can combine any of them.

= Where can I get support? =
Post your question in the theme’s support forum on WordPress.org: https://wordpress.org/support/theme/hemingway-blocks/

= Where can I request a feature or report a bug? =
Open an issue in the Hemingway Blocks GitHub repository: https://github.com/andersnoren/hemingway-blocks

== Copyright ==

Hemingway Blocks WordPress Theme, (C) 2026 Anders Norén.
Hemingway Blocks is distributed under the terms of the GNU GPL.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

== Licenses ==

Hemingway Blocks is derived from the Twenty Twenty-Four WordPress Theme, (C) 2023 WordPress.org.
License: GPLv2 or later, https://www.gnu.org/licenses/gpl-2.0.html
Source: https://wordpress.org/themes/twentytwentyfour/

Hemingway Blocks bundles the following third-party resources:

Newsreader font (instanced at the 18pt optical size)
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Newsreader

Jost font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Jost

Geist font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://github.com/vercel/geist-font

Geist Mono font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Geist+Mono

Geist Serif font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://github.com/vercel/geist-font

Lato font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Lato

Literata font (instanced at the 12pt optical size)
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Literata

Raleway font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Raleway

Source Sans 3 font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Source+Sans+3

Source Serif 4 font (instanced at the 20pt optical size)
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Source+Serif+4

Default header image (assets/images/header.webp)
Photo by Philipp Reiner, “Brown bare trees near gray wooden house”
Source: Unsplash, photo ID qPJ6eRAMmCM
License: CC0 Public Domain (published on Unsplash in December 2013, before the 2017 change to the Unsplash license, when its photos were released under CC0)

Icons (assets/icons/)
Slash, arrow, folder, comment and quotation mark icons, made for Hemingway Blocks by Anders Norén.
License: CC0 Public Domain, https://creativecommons.org/publicdomain/zero/1.0/

Placeholder images (assets/images/placeholders/)
Black placeholder images with an image icon, made by Anders Norén.
License: CC0 Public Domain, https://creativecommons.org/publicdomain/zero/1.0/

Avatar placeholder image (assets/images/placeholders/avatar.png)
A gray placeholder with a head and shoulders figure, made for Hemingway Blocks by Anders Norén.
License: CC0 Public Domain, https://creativecommons.org/publicdomain/zero/1.0/

=== Images in screenshot.jpg ===

Header image: the default header image, credited above.

The images below are from the WordPress.org Photo Directory.
License: CC0 https://creativecommons.org/publicdomain/zero/1.0/

Post image and first recent posts thumbnail (cropped)
“An old typewriter” by Ivan Tsoma
https://wordpress.org/photos/photo/526651a304/

Recent posts thumbnails (cropped)
A stack of four books on a wooden desk, by Faisal Ahammad
https://wordpress.org/photos/photo/667aedd41a/

A pen on an open notebook, by David Chandra Purnama
https://wordpress.org/photos/photo/632620a981/

== Changelog ==

Version 1.0.3 (2027-01-01)
-------------------------
- Fixed: older featured images could be small and blurry after switching from another theme.
- Fixed: avatars that can’t be loaded no longer push the commenter’s name aside.
- Phone menu: blocks like Search and Social Icons have the same spacing as the links.

Version 1.0.2 (2027-01-01)
-------------------------
- Fixed: the header could show the wrong menu after switching from a classic theme, on sites with more than one menu.
- Fixed: links to the comments ended up below the sticky navigation bar. Child themes can change its height in theme.json, with settings.custom.navigation-bar.height.
- Fixed: a long name in the comments could make the page scroll sideways on phones.
- Fixed: a static front page had two main headings. The site title is now only the main heading on the blog.
- A logo that replaces the site title in the header is now the main heading on the blog.
- Focus rings are easier to see on all background colors in the palette.
- The Continue reading button has the same space above it in all posts.
- Compact header: more even spacing when the menu wraps to a second row.
- Search fields no longer show the browser’s own clear button.

Version 1.0.1 (2026-12-29)
-------------------------
- Removed the accessibility-ready tag, until the theme has been through the accessibility review. The theme works the same as before.
- Fixed: the navigation bar couldn’t be selected by clicking it in the Site Editor.
- File block: the button no longer fades on hover.
- Pullquote block: the edges of the quotation mark are no longer cut off.
- Accordion block: the plus has the same thickness in every row.
- Added an FAQ entry on how to change whether the navigation bar sticks to the top.
- Updated the credits in readme.txt.

Version 1.0.0 (2026-12-09)
-------------------------
- Initial release.

== Upgrade Notice ==

= 1.0.3 =
Fixes for blurry featured images after switching themes, avatars in comments, and the spacing in the phone menu.

= 1.0.2 =
Fixes for menus when switching from a classic theme, links to the comments, long names in comments and main headings.

= 1.0.1 =
Fixes for the navigation bar in the Site Editor and for the File, Pullquote and Accordion blocks.

= 1.0.0 =
Initial release.