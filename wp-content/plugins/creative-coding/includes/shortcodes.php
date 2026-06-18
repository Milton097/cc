<?php
// shortcodes.php

function theme_directory_shortcode() {
    return get_template_directory_uri();
}
add_shortcode('theme_directory', 'theme_directory_shortcode');

// Add more shortcodes here...
?>