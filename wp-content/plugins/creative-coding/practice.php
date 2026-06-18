<?php
function add_practice_to_lesson_meta_box() {
    add_meta_box(
        'practice_to_lesson', // Unique ID
        'Lesson', // Box title
        'practice_to_lesson_meta_box_html', // Content callback, must be of type callable
        'practice', // Post type
        'side' // Context
    );
}
add_action('add_meta_boxes', 'add_practice_to_lesson_meta_box');

function practice_to_lesson_meta_box_html($post) {
    // Get all practices
    $lessons = get_posts(array(
        'post_type' => 'lesson',
        'posts_per_page' => -1,
        'orderby' => 'title',
        'order' => 'ASC',
        'fields' => 'ids' // Get only IDs to optimize the query
    ));

    // Get the current practice associated with this lesson
    $current_practice = get_post_meta($post->ID, '_practice_to_lesson', true);

    echo '<label for="practice_to_lesson">Practice:</label>';
    echo '<select id="practice_to_lesson" name="practice_to_lesson">';
    echo '<option value="">None</option>';

    foreach ($lessons as $lesson_id) {
        $lesson_title = get_the_title($lesson_id);
        echo '<option value="' . $lesson_id . '"' . selected($current_practice, $lesson_id, false) . '>' . $lesson_title . '</option>';
    }

    echo '</select>';
}

function save_practice_to_lesson($post_id) {
    if (array_key_exists('practice_to_lesson', $_POST)) {
        update_post_meta(
            $post_id,
            '_practice_to_lesson',
            $_POST['practice_to_lesson']
        );
    }
}
add_action('save_post_practice', 'save_practice_to_lesson');

// Add the meta box
function el_add_image_upload_meta_box() {
    add_meta_box(
        'el_image_upload', // Unique ID
        'Practice Images', // Box title
        'el_image_upload_meta_box_html', // Content callback, must be of type callable
        'practice' // Post type
    );
}
add_action('add_meta_boxes', 'el_add_image_upload_meta_box');

// Meta box HTML
function el_image_upload_meta_box_html($post) {
    $image_ids = get_post_meta($post->ID, '_el_image_ids', true);
    $image_ids = explode(',', $image_ids);
    echo '<div id="el_uploaded_images" style="display: flex; flex-wrap: wrap; gap: 10px;">';
    foreach ($image_ids as $image_id) {
        $image_src = wp_get_attachment_image_src($image_id, 'medium');
        if ($image_src) {
            echo '<div><img src="' . esc_url($image_src[0]) . '" style="max-width:100%;"></div>';
        }
    }
    echo '</div>';
    echo '<input id="el_image_ids" name="el_image_ids" type="hidden" value="' . esc_attr(implode(',', $image_ids)) . '">';
    echo '<button id="el_upload_image_button" class="button">Upload Images</button>';
}

// Save the meta box data
function el_save_image_upload_meta_box_data($post_id) {
    if (isset($_POST['el_image_ids'])) {
        update_post_meta($post_id, '_el_image_ids', sanitize_text_field($_POST['el_image_ids']));
    }
}
add_action('save_post_practice', 'el_save_image_upload_meta_box_data');
function save_practice_to_lessonData($post_id) {
    global $wpdb;
    $practice_table_name = $wpdb->prefix . 'practice';

    $practice_name = get_the_title($post_id);
    // Check if 'practice_to_lesson' exists in $_POST
    if (array_key_exists('practice_to_lesson', $_POST)) {
        // Get the activity_id
        $activity_id = (int) $_POST['practice_to_lesson'];

        // Check if a row for the post exists in the wp_practice table
        $row_exists = $wpdb->get_row("SELECT * FROM $practice_table_name WHERE practice_id = " . $post_id);

        if ($row_exists) {
            // If a row exists, update it
            $wpdb->update(
                $practice_table_name,
                array(
                    'practice_name' => $practice_name,
                    'activity_id' => $activity_id,
                ),
                array('practice_id' => $post_id),
                array('%d'),
                array('%d')
            );
        } else {
            // If no row exists, insert a new one
            $wpdb->insert(
                $practice_table_name,
                array(
                    'practice_id' => $post_id,
                    'practice_name' => $practice_name,
                    'activity_id' => $activity_id,
                ),
                array('%d', '%d')
            );
        }
    }
}
add_action('save_post_practice', 'save_practice_to_lessonData');
?>