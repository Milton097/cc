<?php
function el_add_project_module_id_meta_box() {
    add_meta_box(
        'el_project_module_id_meta_box', // Unique ID
        'Module ID', // Box title
        'project_module_id_meta_box_html', // Content callback, must be of type callable
        'project', // Post type
        'side', // Context
        'default' // Priority
    );
}
add_action('add_meta_boxes', 'el_add_project_module_id_meta_box');

function project_module_id_meta_box_html($post) {
    // Predefined module IDs
    $project_module_ids = array(
        'F1', 'F2', 'F3',
        'CW1', 'CW2', 'CW3',
        'CA1', 'CA2', 'CA3',
        'CM1', 'CM2', 'CM3',
        'A1', 'A2', 'A3'
    );

    // Get the current module ID associated with this post
    $current_project_module_id = get_post_meta($post->ID, 'project_module_id_meta_box', true);

    echo '<label for="project_module_id_meta_box">Module ID:</label>';
    echo '<select id="project_module_id_meta_box" name="project_module_id_meta_box">';
    echo '<option value="">None</option>';

    foreach ($project_module_ids as $project_module_id) {
        echo '<option value="' . $project_module_id . '"' . selected($current_project_module_id, $project_module_id, false) . '>' . $project_module_id . '</option>';
    }

    echo '</select>';
}
function add_assessment_to_project_meta_box() {
    add_meta_box(
        'assessment_to_project', // Unique ID
        'Assessment', // Box title
        'assessment_to_project_meta_box_html', // Content callback, must be of type callable
        'project', // Post type
        'side' // Context
    );
}
add_action('add_meta_boxes', 'add_assessment_to_project_meta_box');

function assessment_to_project_meta_box_html($post) {
    // Get all assessments
    $assessments = get_posts(array(
        'post_type' => 'assessment',
        'posts_per_page' => -1,
        'orderby' => 'title',
        'order' => 'ASC',
        'fields' => 'ids' // Get only IDs to optimize the query
    ));

    // Get the current assessment associated with this project
    $current_assessment = get_post_meta($post->ID, '_assessment_to_project', true);

    echo '<label for="assessment_to_project">Assessment:</label>';
    echo '<select id="assessment_to_project" name="assessment_to_project">';
    echo '<option value="">None</option>';

    foreach ($assessments as $assessment_id) {
        $assessment_title = get_the_title($assessment_id);
        echo '<option value="' . $assessment_id . '"' . selected($current_assessment, $assessment_id, false) . '>' . $assessment_title . '</option>';
    }

    echo '</select>';
}
function add_project_level_meta_box() {
    add_meta_box(
        'project_level_meta_box', // Unique ID
        'Project Level', // Box title
        'project_level_meta_box_html', // Content callback, must be of type callable
        'project', // Post type
        'side' // Context
    );
}
add_action('add_meta_boxes', 'add_project_level_meta_box');

function project_level_meta_box_html($post) {
    // Predefined project levels
    $project_levels = array('Easy', 'Medium', 'Hard');

    // Get the current project level associated with this post
    $current_project_level = get_post_meta($post->ID, '_project_level_meta_box', true);

    echo '<label for="project_level_meta_box">Project Level:</label>';
    echo '<select id="project_level_meta_box" name="project_level_meta_box">';
    echo '<option value="">None</option>';

    foreach ($project_levels as $level) {
        echo '<option value="' . $level . '"' . selected($current_project_level, $level, false) . '>' . $level . '</option>';
    }

    echo '</select>';
}

function save_assessment_to_project($post_id) {
    if (array_key_exists('assessment_to_project', $_POST)) {
        update_post_meta(
            $post_id,
            '_assessment_to_project',
            $_POST['assessment_to_project']
        );
    }
    if (array_key_exists('project_module_id_meta_box', $_POST)) {
        update_post_meta(
            $post_id,
            'project_module_id_meta_box',
            $_POST['project_module_id_meta_box']
        );
    }
    
    if (array_key_exists('project_level_meta_box', $_POST)) {
        update_post_meta(
            $post_id,
            '_project_level_meta_box',
            $_POST['project_level_meta_box']
        );
    }
    save_project_to_custom_table($post_id);
}
add_action('save_post_project', 'save_assessment_to_project', 10, 1);

function add_project_to_lesson_meta_box() {
    add_meta_box(
        'project_to_lesson', // Unique ID
        'Lesson', // Box title
        'project_to_lesson_meta_box_html', // Content callback, must be of type callable
        'project', // Post type
        'side' // Context
    );
}
add_action('add_meta_boxes', 'add_project_to_lesson_meta_box');

function project_to_lesson_meta_box_html($post) {
    // Get all lessons
    $lessons = get_posts(array(
        'post_type' => 'lesson',
        'posts_per_page' => -1,
        'orderby' => 'title',
        'order' => 'ASC',
        'fields' => 'ids' // Get only IDs to optimize the query
    ));

    // Get the current lesson associated with this project
    $current_lesson = get_post_meta($post->ID, '_project_to_lesson', true);

    echo '<label for="project_to_lesson">Lesson:</label>';
    echo '<select id="project_to_lesson" name="project_to_lesson">';
    echo '<option value="">None</option>';

    foreach ($lessons as $lesson_id) {
        $lesson_title = get_the_title($lesson_id);
        echo '<option value="' . $lesson_id . '"' . selected($current_lesson, $lesson_id, false) . '>' . $lesson_title . '</option>';
    }

    echo '</select>';
}

function save_project_to_lesson_data($post_id) {
    if (array_key_exists('project_to_lesson', $_POST)) {
        update_post_meta(
            $post_id,
            '_project_to_lesson',
            $_POST['project_to_lesson']
        );
    }
}
add_action('save_post_project', 'save_project_to_lesson_data', 10, 1);

// Add the image upload meta box
function el_add_project_image_upload_meta_box() {
    add_meta_box(
        'el_project_image_upload', // Unique ID
        'Project Images', // Box title
        'el_project_image_upload_meta_box_html', // Content callback, must be of type callable
        'project' // Post type
    );
}
add_action('add_meta_boxes', 'el_add_project_image_upload_meta_box');

// Meta box HTML for image upload
function el_project_image_upload_meta_box_html($post) {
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

// Save the image upload meta box data
function el_save_project_image_upload_meta_box_data($post_id) {
    if (isset($_POST['el_image_ids'])) {
        update_post_meta($post_id, '_el_image_ids', sanitize_text_field($_POST['el_image_ids']));
    }
}
add_action('save_post_project', 'el_save_project_image_upload_meta_box_data', 15, 1);


// function save_project_to_custom_table($post_id) {
//     global $wpdb;
//     $project_table_name = $wpdb->prefix . 'project';

//     // Get the activity_id, module_code, and project_level
//     $activity_id = get_post_meta($post_id, '_assessment_to_project', true);
//     $module_code = get_post_meta($post_id, 'project_module_id_meta_box', true);
//     $project_level = get_post_meta($post_id, '_project_level_meta_box', true);
//     error_log("priject_level: $project_level");

//     // Check if a row for the post exists in the wp_project table
//     $row_exists = $wpdb->get_row("SELECT * FROM $project_table_name WHERE project_id = $post_id");

//     if ($row_exists) {
//         // If a row exists, update it
//         $wpdb->update(
//             $project_table_name,
//             array(
//                 'activity_id' => $activity_id, // Use activity_id
//                 'module_code' => $module_code, // Save module_code
//                 'project_level' => $project_level // Save project_level
//             ),
//             array('project_id' => $post_id),
//             array('%d', '%s', '%s'), // module_code and project_level are strings
//             array('%d')
//         );
//     } else {
//         // If no row exists, insert a new one
//         $wpdb->insert(
//             $project_table_name,
//             array(
//                 'project_id' => $post_id,
//                 'activity_id' => $activity_id, // Use activity_id
//                 'module_code' => $module_code, // Save module_code
//                 'project_level' => $project_level // Save project_level
//             ),
//             array('%d', '%d', '%s', '%s') // module_code and project_level are strings
//         );
//     }
// }

function save_project_to_custom_table($post_id) {
    global $wpdb;
    $project_table_name = $wpdb->prefix . 'project';
    error_log("=== [save_project_to_custom_table] START for post_id: $post_id ===");
    
    // Retrieve all related meta
    $activity_id   = get_post_meta($post_id, '_assessment_to_project', true);
    $module_code   = get_post_meta($post_id, 'project_module_id_meta_box', true);
    $project_level = get_post_meta($post_id, '_project_level_meta_box', true);
    $image_ids_raw = get_post_meta($post_id, '_el_image_ids', true);
    
    error_log("Meta values retrieved for post $post_id:");
    error_log("  _assessment_to_project = " . var_export($activity_id, true));
    error_log("  project_module_id_meta_box = " . var_export($module_code, true));
    error_log("  _project_level_meta_box = " . var_export($project_level, true));
    error_log("  _el_image_ids (raw) = " . var_export($image_ids_raw, true));
    
    $image_url = ''; // Changed from $image_filename
    
    if (!empty($image_ids_raw)) {
    $image_ids_array = array_map('trim', explode(',', $image_ids_raw));
    error_log("  Parsed image IDs array: " . print_r($image_ids_array, true));
    
    // Find the first valid numeric image ID
    foreach ($image_ids_array as $img_id) {
        if (is_numeric($img_id)) {
            $image_src = wp_get_attachment_image_src($img_id, 'full');
            if ($image_src) {
                $image_url = $image_src[0]; // Get the full URL instead of basename
                error_log("  ✓ Found image: ID=$img_id, URL=$image_url");
                break; // Only break if we found a valid image
            } else {
                error_log("  ✗ wp_get_attachment_image_src returned false for ID=$img_id (trying next)");
                // Don't break - continue to next ID
            }
        } else {
            error_log("  ⚠️ Skipping invalid image ID value: " . var_export($img_id, true));
        }
    }
} else {
    error_log("  ✗ No _el_image_ids found or empty.");
}
    
    error_log("  Final image_url to save: " . var_export($image_url, true));
    
    // Check if record exists
    $row_exists = $wpdb->get_row($wpdb->prepare(
        "SELECT * FROM $project_table_name WHERE project_id = %d", $post_id
    ));
    
    $row_exists ? error_log("  Row already exists in DB — will UPDATE.") : error_log("  No existing row — will INSERT new.");
    
    // Prepare data for DB
    $data = array(
        'activity_id'    => $activity_id,
        'module_code'    => $module_code,
        'project_level'  => $project_level,
        'image_filename'      => $image_url, // Changed column name
    );
    
    // Update or insert row
    if ($row_exists) {
        $wpdb->update(
            $project_table_name,
            $data,
            array('project_id' => $post_id),
            array('%d', '%s', '%s', '%s'),
            array('%d')
        );
    } else {
        $data['project_id'] = $post_id;
        $wpdb->insert(
            $project_table_name,
            $data,
            array('%d', '%d', '%s', '%s', '%s')
        );
    }
    
    error_log("=== [save_project_to_custom_table] END for post_id: $post_id ===");
}

add_action('save_post_project', 'save_project_to_custom_table', 20, 1);
?>