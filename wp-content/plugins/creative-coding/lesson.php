<?php
function add_module_to_lesson_meta_box() {
    add_meta_box(
        'module_to_lesson', // Unique ID
        'Module', // Box title
        'module_to_lesson_meta_box_html', // Content callback, must be of type callable
        'lesson', // Post type
        'side' // Context
    );
}
add_action('add_meta_boxes', 'add_module_to_lesson_meta_box');

function module_to_lesson_meta_box_html($post) {
    // Get all modules
    $modules = get_posts(array(
        'post_type' => 'module',
        'posts_per_page' => -1,
        'orderby' => 'title',
        'order' => 'ASC',
        'fields' => 'ids' // Get only IDs to optimize the query
    ));

    // Get the current module associated with this lesson
    $current_module = get_post_meta($post->ID, '_module_to_lesson', true);

    echo '<label for="module_to_lesson">Module:</label>';
    echo '<select id="module_to_lesson" name="module_to_lesson">';
    echo '<option value="">None</option>';

    foreach ($modules as $module_id) {
        $module_title = get_the_title($module_id);
        echo '<option value="' . $module_id . '"' . selected($current_module, $module_id, false) . '>' . $module_title . '</option>';
    }

    echo '</select>';
}

function save_module_to_lesson($post_id) {
    if (array_key_exists('module_to_lesson', $_POST)) {
        update_post_meta(
            $post_id,
            '_module_to_lesson',
            $_POST['module_to_lesson']
        );
    }
}
add_action('save_post_lesson', 'save_module_to_lesson');
// Register lesson slides metabox
function el_add_lesson_slides_metabox($post_type) {
    if ($post_type != 'lesson') {
        return;
    }

    add_meta_box(
        'el_lesson_slides', // ID
        'Lesson Slides', // Title
        'el_lesson_slides_metabox_callback', // Callback
        'lesson', // Screen
        'normal', // Context
        'high' // Priority
    );
}
add_action('add_meta_boxes', 'el_add_lesson_slides_metabox');

// Output the metabox content
function el_lesson_slides_metabox_callback($post) {
    // Check if the post type is 'lesson'
    if ($post->post_type != 'lesson') {
        error_log("el_lesson_slides_metabox_callback was called for post type: {$post->post_type}");
        return;
    }

    // Add a nonce field
    wp_nonce_field('el_save_lesson_slides_metabox_data', 'el_lesson_slides_metabox_nonce');

    // Retrieve the saved CSS and JS code
    $lesson_id = $post->ID;

    // Get the saved slide
    $slide = get_post_meta($post->ID, '_el_slide', true);
    echo '<div id="slide-container">';
    echo '<h4>Slide</h4>';
    echo '<textarea class="el_textarea codeMir" name="el_slide">'  . do_shortcode($slide) .  '</textarea>';
    echo '</div>'; // Close the container

    $common_css = get_post_meta($lesson_id, '_el_common_css', true);
    $common_js = get_post_meta($lesson_id, '_el_common_js', true);

    // Output the fields for common CSS and JS code in a two-column structure
    echo '<div class="el_two_columns">';
    echo '<div class="el_column">';
    echo '<h4>Common CSS</h4>';
    echo '<textarea class="el_textarea codeMir" id="el_common_css" name="el_common_css">' . esc_textarea($common_css) . '</textarea>';
    echo '</div>';
    echo '<div class="el_column">';
    echo '<h4>Common JS</h4>';
    echo '<textarea class="el_textarea codeMir" id="el_common_js" name="el_common_js">'  . esc_textarea($common_js) . '</textarea>';
    echo '</div>';
    echo '</div>';
}

// Save the metabox data when the post is saved
function el_save_lesson_slides_metabox_data($post_id) {
    // Check if the post type is 'lesson'
    if (get_post_type($post_id) != 'lesson') {
        return;
    }
    
    // Check if our nonce is set.
    if (!isset($_POST['el_lesson_slides_metabox_nonce'])) {
        return;
    }

    $nonce = $_POST['el_lesson_slides_metabox_nonce'];

    // Verify that the nonce is valid.
    if (!wp_verify_nonce($nonce, 'el_save_lesson_slides_metabox_data')) {
        return;
    }
    
    if (isset($_POST['el_common_css'])) {
        update_post_meta($post_id, '_el_common_css', sanitize_textarea_field($_POST['el_common_css']));
    }
    if (isset($_POST['el_common_js'])) {
        update_post_meta($post_id, '_el_common_js', sanitize_textarea_field($_POST['el_common_js']));
    }
    
    if (isset($_POST['el_slide'])) {
        update_post_meta($post_id, '_el_slide', wp_kses_post($_POST['el_slide']));
    }

    
}
add_action('save_post_lesson', 'el_save_lesson_slides_metabox_data');

if (!function_exists('enqueue_codemirror_assets')) {
    function enqueue_codemirror_assets() {
        wp_enqueue_code_editor(array('type' => 'text/html'));
        wp_enqueue_style('wp-codemirror');
    }
}
add_action('admin_enqueue_scripts', 'enqueue_codemirror_assets');

if (!function_exists('enqueue_codemirror_styles')) {
    function enqueue_codemirror_styles() {
        wp_enqueue_style('codemirror-theme-darcula', plugins_url('assets/solarized.css', __FILE__));
    }
}
add_action('admin_enqueue_scripts', 'enqueue_codemirror_styles');

// // Add the meta box
// function el_add_image_upload_meta_box() {
//     add_meta_box(
//         'el_image_upload', // Unique ID
//         'Practice Images', // Box title
//         'el_image_upload_meta_box_html', // Content callback, must be of type callable
//         'lesson' // Post type
//     );
// }
// add_action('add_meta_boxes', 'el_add_image_upload_meta_box');

// // Meta box HTML
// function el_image_upload_meta_box_html($post) {
//     $image_ids = get_post_meta($post->ID, '_el_image_ids', true);
//     $image_ids = explode(',', $image_ids);
//     echo '<div id="el_uploaded_images" style="display: flex; flex-wrap: wrap; gap: 10px;">';
//     foreach ($image_ids as $image_id) {
//         $image_src = wp_get_attachment_image_src($image_id, 'medium');
//         if ($image_src) {
//             echo '<div><img src="' . esc_url($image_src[0]) . '" style="max-width:100%;"></div>';
//         }
//     }
//     echo '</div>';
//     echo '<input id="el_image_ids" name="el_image_ids" type="hidden" value="' . esc_attr(implode(',', $image_ids)) . '">';
//     echo '<button id="el_upload_image_button" class="button">Upload Images</button>';
// }

// // Save the meta box data
// function el_save_image_upload_meta_box_data($post_id) {
//     if (isset($_POST['el_image_ids'])) {
//         update_post_meta($post_id, '_el_image_ids', sanitize_text_field($_POST['el_image_ids']));
//     }
// }
// add_action('save_post_lesson', 'el_save_image_upload_meta_box_data');
function save_lesson_to_activity($post_id, $post, $update) {
    global $wpdb;
    $activity_table_name = $wpdb->prefix . 'activity';

    // Get the module_id and lesson_name
    $module_id = (int) get_post_meta($post_id, '_module_to_lesson', true);    
    $lesson_name = $post->post_title; // get the post title as lesson_name

    // Check if a row for the post exists in the wp_activity table
    $row_exists = $wpdb->get_row("SELECT * FROM $activity_table_name WHERE activity_id = " . $post_id);

    if ($row_exists) {
        // If a row exists, update it
        $wpdb->update(
            $activity_table_name,
            array(
                'module_id' => $module_id,
                'activity_name' => $lesson_name,
                'activity_type' => 'lesson' // set activity_type as 'lesson'
            ),
            array('activity_id' => $post_id),
            array('%d', '%s', '%s'), // added '%s' for the string type of activity_type
            array('%d')
        );
    } else {
        // If no row exists, insert a new one
        $wpdb->insert(
            $activity_table_name,
            array(
                'activity_id' => $post_id,
                'module_id' => $module_id,
                'activity_name' => $lesson_name, // added lesson_name here
                'activity_type' => 'lesson' // set activity_type as 'lesson'
            ),
            array('%d', '%d', '%s', '%s') // added '%s' for the string type of activity_type
        );
    }
}
add_action('save_post_lesson', 'save_lesson_to_activity', 10, 3);
?>