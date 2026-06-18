<?php
function el_add_activity_meta_box() {
    add_meta_box(
        'el_activity_meta_box', // Unique ID
        'Activity Order', // Box title
        'el_activity_order_meta_box_callback', // Content callback, must be of type callable
        'module', // Post type
        'normal', // Context
        'high' // Priority
    );
}
add_action('add_meta_boxes', 'el_add_activity_meta_box');

function el_activity_order_meta_box_callback($post) {
    wp_nonce_field('el_save_activity_meta_box_nonce', 'el_activity_meta_box_nonce');

    wp_enqueue_script('jquery-ui-sortable');

    $current_activities = get_post_meta($post->ID, '_el_module_activities', true);
    if (!is_array($current_activities)) {
        $current_activities = [];
    }

    echo '<div class="activity-input-container">';
    echo '<label for="total-activities">Total Number of Activities:</label>';
    echo '<input type="number" id="total-activities" name="total-activities" min="' . count($current_activities) . '" max="' . get_option('max_activities', 100) . '" value="' . count($current_activities) . '">';
    echo '</div>';

    echo '<div id="activities-sortable-container">';
    
    if (!empty($current_activities)) {
        foreach ($current_activities as $index => $activity_id) {
            el_activity_slot_html($activity_id, $index, $post->ID);
        }
    }

    echo '</div>';

    echo '<button type="button" id="add-activity-slot">Add Activity Slot</button>';
}

function el_activity_slot_html($activity_id, $index, $module_id) {
    global $wpdb;
    $activity_table_name = $wpdb->prefix . 'activity';
    $activity_name = $wpdb->get_var($wpdb->prepare("SELECT activity_name FROM $activity_table_name WHERE activity_id = %d", $activity_id));

    echo '<div class="activity-slot">';
    echo '<h4>Activity ' . ($index + 1) . '</h4>';
    echo '<select name="el_module_activities[]">';
    echo '<option value="">Select an Activity</option>';

    $activities = $wpdb->get_results($wpdb->prepare("SELECT activity_id, activity_name, activity_type FROM $activity_table_name WHERE module_id = %d", $module_id), ARRAY_A);
    foreach ($activities as $activity) {
        $selected = selected($activity_id, $activity['activity_id'], false);
        echo '<option value="' . $activity['activity_id'] . '"' . $selected . '>' . $activity['activity_name'] . ' (' . $activity['activity_type'] . ')' . '</option>';
    }

    echo '</select>';
    echo '<button type="button" class="delete-activity-slot" data-slot-id="' . ($index + 1) . '">Delete</button>';
    echo '</div>';
}

add_action('wp_ajax_el_add_new_activity_slot', 'el_add_new_activity_slot');
add_action('wp_ajax_delete_activity_slot', function() {
    global $wpdb;

    $slotId = intval($_POST['slot_id']);

    // Delete the slot from the database
    $result = $wpdb->delete("{$wpdb->prefix}module", ['slot_number' => $slotId], ['%d']);

    if ($result) {
        wp_send_json_success();
    } else {
        wp_send_json_error('Failed to delete slot from database');
    }
});
function el_add_new_activity_slot() {
    check_ajax_referer('el_add_new_activity_slot', 'security');

    $index = isset($_POST['index']) ? intval($_POST['index']) : 0;
    $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;

    el_activity_slot_html('', $index, $post_id);

    die();
}

function el_save_activity_meta_box_data($post_id) {
    global $wpdb;

    if (!isset($_POST['el_activity_meta_box_nonce']) || !wp_verify_nonce($_POST['el_activity_meta_box_nonce'], 'el_save_activity_meta_box_nonce')) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (!isset($_POST['el_module_activities'])) {
        return;
    }

    $activities_data = array_map('intval', $_POST['el_module_activities']);

    // Check if $activities_data is an array and it's not empty
    if (!is_array($activities_data) || empty($activities_data)) {
        return;
    }

    update_post_meta($post_id, '_el_module_activities', $activities_data);

    // Insert into module table
    $module_code = get_post_meta($post_id, '_module_id_meta_box', true);
    $module_name = get_the_title($post_id);

    foreach ($activities_data as $index => $activity_id) {
        $activity_name = $wpdb->get_var($wpdb->prepare("SELECT activity_name FROM {$wpdb->prefix}activity WHERE activity_id = %d", $activity_id));
        $activity_type = $wpdb->get_var($wpdb->prepare("SELECT activity_type FROM {$wpdb->prefix}activity WHERE activity_id = %d", $activity_id));

    // Check if the activity already exists in the module
    $existing_activity = $wpdb->get_var($wpdb->prepare("SELECT activity_id FROM {$wpdb->prefix}module WHERE module_id = %d AND activity_id = %d", $post_id, $activity_id));

    if ($existing_activity) {
        // Update the existing row
        $wpdb->update(
            "{$wpdb->prefix}module",
            [
                'module_code' => $module_code,
                'slot_number' => $index + 1,
                'activity_type' => $activity_type,
                'activity_name' => $activity_name
            ],
            ['module_id' => $post_id, 'activity_id' => $activity_id],
            ['%s', '%d', '%s', '%s'],
            ['%d', '%d']
        );
    } else {
        // Insert a new row
        $wpdb->insert(
            "{$wpdb->prefix}module",
            [
                'module_id' => $post_id,
                'module_code' => $module_code,
                'slot_number' => $index + 1,
                'activity_type' => $activity_type,
                'activity_id' => $activity_id,
                'activity_name' => $activity_name
            ],
            ['%d', '%s', '%d', '%s', '%d', '%s']
        );
    }
    }

    // Check if the module already exists in the overview
    $existing_module = $wpdb->get_var($wpdb->prepare("SELECT module_id FROM {$wpdb->prefix}overview WHERE module_id = %d", $post_id));

    if ($existing_module) {
        // Update the existing row
        $wpdb->update(
            "{$wpdb->prefix}overview",
            [
                'module_name' => $module_name,
                'module_code' => $module_code,
                'total_activities' => count($activities_data)
            ],
            ['module_id' => $post_id],
            ['%s', '%s', '%d'],
            ['%d']
        );
    } else {
        // Insert a new row
        $wpdb->insert(
            "{$wpdb->prefix}overview",
            [
                'module_id' => $post_id,
                'module_name' => $module_name,
                'module_code' => $module_code,
                'total_activities' => count($activities_data)
            ],
            ['%d', '%s', '%s', '%d']
        );
    }
}

add_action('save_post', 'el_save_activity_meta_box_data');

function el_add_module_id_meta_box() {
    add_meta_box(
        'el_module_id_meta_box', // Unique ID
        'Module ID', // Box title
        'module_id_meta_box_html', // Content callback, must be of type callable
        'module', // Post type
        'side', // Context
        'default' // Priority
    );
}
add_action('add_meta_boxes', 'el_add_module_id_meta_box');

function module_id_meta_box_html($post) {
    // Predefined module IDs
    $module_ids = array(
        'F1', 'F2', 'F3',
        'CW1', 'CW2', 'CW3',
        'CA1', 'CA2', 'CA3',
        'CM1', 'CM2', 'CM3',
        'A1', 'A2', 'A3', 
        'E1', 'E2', 'E3', 
        'EW1', 'EW2', 'EW3', 
        'EP1', 'EP2', 'EP3', 
        'EA1', 'EA2', 'EA3', 
        'ES1', 'ES2', 'ES3', 
        'D1', 'D2', 'D3',
        'DW1', 'DW2', 'DW3',
        'DT1', 'DT2', 'DT3',
        'DL1', 'DL2', 'DL3',
        'DA1', 'DA2', 'DA3',
    );

    // Get the current module ID associated with this post
    $current_module_id = get_post_meta($post->ID, '_module_id_meta_box', true);

    echo '<label for="module_id_meta_box">Module ID:</label>';
    echo '<select id="module_id_meta_box" name="module_id_meta_box">';
    echo '<option value="">None</option>';

    foreach ($module_ids as $module_id) {
        echo '<option value="' . $module_id . '"' . selected($current_module_id, $module_id, false) . '>' . $module_id . '</option>';
    }

    echo '</select>';
}

function save_module_id_meta_box($post_id) {
    global $wpdb;

    if (array_key_exists('module_id_meta_box', $_POST)) {
        update_post_meta(
            $post_id,
            '_module_id_meta_box',
            $_POST['module_id_meta_box']
        );

        // Update module_code in overview table
        $wpdb->update(
            "{$wpdb->prefix}overview",
            ['module_code' => $_POST['module_id_meta_box']],
            ['module_id' => $post_id],
            ['%s'],
            ['%d']
        );

        // Update module_code in module table
        $wpdb->update(
            "{$wpdb->prefix}module",
            ['module_code' => $_POST['module_id_meta_box']],
            ['module_id' => $post_id],
            ['%s'],
            ['%d']
        );
    }
}
add_action('save_post', 'save_module_id_meta_box');
function el_add_count_meta_box() {
    add_meta_box(
        'el_count_meta_box',
        'Total Activities',
        'el_count_meta_box_callback',
        'module',
        'side',
        'high'
    );
}
add_action('add_meta_boxes', 'el_add_count_meta_box');

// Add Series Meta Box
function el_add_series_meta_box() {
    add_meta_box(
        'el_series_meta_box',
        'Series',
        'el_series_meta_box_html',
        'module',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'el_add_series_meta_box');

function el_series_meta_box_html($post) {
    // Predefined series options
    $series_options = array(
        '' => 'None',
        'CC' => 'Creative Coding',
        'CE' => 'Creative English',
        'CD' => 'Creative Design'
    );

    // Get the current series associated with this post
    $current_series = get_post_meta($post->ID, '_module_series', true);

    echo '<label for="module_series">Select Series:</label>';
    echo '<select id="module_series" name="module_series">';

    foreach ($series_options as $value => $label) {
        echo '<option value="' . $value . '"' . selected($current_series, $value, false) . '>' . $label . '</option>';
    }

    echo '</select>';
}

function save_module_series_meta_box($post_id) {
    global $wpdb;

    if (array_key_exists('module_series', $_POST)) {
        $series = sanitize_text_field($_POST['module_series']);
        
        update_post_meta(
            $post_id,
            '_module_series',
            $series
        );

        // Update series in overview table
        $wpdb->update(
            "{$wpdb->prefix}overview",
            ['series' => $series],
            ['module_id' => $post_id],
            ['%s'],
            ['%d']
        );

        // Update series in module table
        $wpdb->update(
            "{$wpdb->prefix}module",
            ['series' => $series],
            ['module_id' => $post_id],
            ['%s'],
            ['%d']
        );
    }
}
add_action('save_post', 'save_module_series_meta_box');

function el_count_meta_box_callback($post) {
    echo '<button type="button" id="el_count_button" data-post-id="' . $post->ID . '">Count Activities</button>';

    // Display the counts
    $total_activities = get_post_meta($post->ID, '_el_total_activities', true);

    echo '<p>Total Activities: <span id="el_total_activities">' . $total_activities . '</span></p>';
}

function el_count_activities() {
    // Check the nonce for security
    check_ajax_referer('el_save_count_meta_box_data', 'nonce');

    // Get the post ID
    $post_id = intval($_POST['post_id']);

    // Get the activities order from the post meta
    $activities_order = get_post_meta($post_id, '_el_module_activities', true);

    // Count the total activities
    $total_activities = count($activities_order);
    update_post_meta($post_id, '_el_total_activities', $total_activities);

    // Return the counts
    echo json_encode(array(
        'total_activities' => $total_activities
    ));

    wp_die(); // this is required to terminate immediately and return a proper response
}
add_action('wp_ajax_el_count_activities', 'el_count_activities');
function enqueue_module_admin_scripts() {
    wp_enqueue_script('my-admin-script', plugins_url('js/admin.js', __FILE__), array('jquery', 'jquery-ui-sortable'), '1.0.0', true);

    $script_data_array = array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'security' => wp_create_nonce('el_update_activity_order_nonce'),
        'add_slot_security' => wp_create_nonce('el_add_new_activity_slot'),
        'post_id' => get_the_ID(),
    );
    wp_localize_script('my-admin-script', 'my_script_data', $script_data_array);
}
add_action('admin_enqueue_scripts', 'enqueue_module_admin_scripts');

add_action('wp_ajax_el_update_activity_order', 'el_update_activity_order');

function el_update_activity_order() {
    check_ajax_referer('el_update_activity_order_nonce', 'security');

    $order = isset($_POST['order']) ? $_POST['order'] : array();
    $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;

    update_post_meta($post_id, '_el_module_activities', $order);

    die();
}

?>