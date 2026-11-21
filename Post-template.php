/* begin-commonstyles library*//*!
 * froala_editor v4.0.6 (https://www.froala.com/wysiwyg-editor)
 * Author: Nicepage.css 
 * Custom Author: Valmedia, LLC | Val Marketing | Sole Proprietor | https://www.valmedia.net
 * License https://froala.com/wysiwyg-editor/terms/
 * License Green Tea Wordpess Theme/License.css
  * License Green Tea Wordpess Theme/License.html
 * Theme Name: Green Tea to matcha
 * Description: A customized theme for your tea cafe. The theme name, type of tea and products you sell can be changed after you purchase the theme. 
 * Copyright 2014-2021 Froala Labs
 * Copyright 2023-2025 Valmedia, LLC | Val Marketing Sole Proprietor
 * Tags: green tea, green tea to matcha, matcha, wordpress theme, block theme 
 * Version Wordpress: 6.7
 * Version: 1.3
 * Tested up to: 5.4
 * Requires PHP: 7.0
 * License: GNU General Public License v2 or later
 * License URI: http://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: twentytwenty
 * This theme, like WordPress, is licensed under the GPL.
 Use it to make something cool, have fun, and share what you've learned with others.
*/
post_class( string|string[] $css_class = '', int|WP_Post $post = null )
<?php
function wp_head() {
    /**
     * Prints scripts or data in the head tag on the front end.
     *
     * @since 1.5.0
     */
    do_action( 'wp_head' );
}
$PageTitle="Wordpress Green Tea Theme";
add_theme_support( 'title-tag' );

function customPageHeader(){?>
  <!--Arbitrary HTML Tags-->

include_once('header.php');

 function language_attributes( $doctype = 'html' ) {
    echo get_language_attributes( $doctype );
}
<!doctype php>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <title>Green tea to matcha</title>
}
<body>
   <?php body_class( $class ); ?>
</body>
   </script>
</body>
</html>
include_once('footer.php');
?>