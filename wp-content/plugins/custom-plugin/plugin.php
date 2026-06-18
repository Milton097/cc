<?php
/*
Plugin Name: custom-plugin-update
Description: Used for updating user document structure
Version: 1.0
Author: HashHackCode
*/
// Schedule the cron job to run on plugin activation
function my_plugin_activation() {

    error_log("Plugin activated.");
    process_student_data_in_batches();
    if (!wp_next_scheduled('process_student_data_cron')) {
        wp_schedule_event(time(), 'every_fifteen_minutes', 'process_student_data_cron');
        error_log("Cron job scheduled.");  // Log when the cron job is scheduled
    } else {
        error_log("Cron job already scheduled.");  // Log if cron is already scheduled
    }
}

// Register the cron schedule for 15 minutes
function add_custom_cron_schedule($schedules) {
    $schedules['every_fifteen_minutes'] = array(
        'interval' => 15 * 60, // 15 minutes in seconds
        'display' => __('Every 15 Minutes'),
    );
    error_log("Custom cron schedule added.");  // Log when custom schedule is added
    return $schedules;
}
add_filter('cron_schedules', 'add_custom_cron_schedule');

// Register the cron job handler
add_action('process_student_data_cron', 'process_student_data_in_batches');

// // Function to get the last processed user ID from a transient
// function get_last_processed_user_id_from_transient() {
//     return (int)get_transient('last_processed_user_id');
// }

// // Function to update the last processed user ID in a transient
// function update_last_processed_user_id_in_transient($user_id) {
//     set_transient('last_processed_user_id', $user_id, 12 * HOUR_IN_SECONDS);  // Expires after 12 hours
// }

function process_student_data_in_batches() {
     error_log("Process started for batch processing.");
   
    global $wpdb;
    $reset = false; // Change this to true to reset

    if ($reset) {
        set_transient('last_processed_user_id', 414, 3600);
        error_log('Transient reset. Starting from the beginning.');
    }

    // Start from the first user (ID = 0) if no transient is set
    $last_processed_user_id = get_transient('last_processed_user_id') ?: 0; 
    error_log('Last processed user ID: ' . print_r($last_processed_user_id, true));
    // Define the batch size
    $batch_size = 1;

    // Fetch users in batches
    while (true) {
        // Get the next batch of users (starting from the last processed user)
        $students = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT ID, display_name FROM {$wpdb->prefix}users WHERE ID > %d ORDER BY ID ASC LIMIT %d",
                $last_processed_user_id,
                $batch_size
            ),
            ARRAY_A
        );

        // If there are no more users to process, break the loop
        if (empty($students)) {
            error_log("No more users to process.");
            break;
        }

        // Process each student in the batch
        foreach ($students as $student) {
            $studentData = array(
                'student_id' => (int)$student['ID'],
                'student_name' => $student['display_name']
            );

            // Here, you would call your custom function to process the student data
            fetch_and_send_data_to_mongo_custom_version($studentData);
            // error_log(print_r($studentData, true)); // For debugging purposes
        }
       
        // Update the last processed user ID to the last user in this batch
        $last_processed_user_id = end($students)['ID'];
        // Log that the current batch is processed and moving to the next batch
        error_log("Batch processed. Last processed user ID: " . $last_processed_user_id);
        error_log('Batch processed user ID: ' . print_r($last_processed_user_id, true));
        // Save the last processed user ID to a transient
        set_transient('last_processed_user_id', $last_processed_user_id, 3600); // The transient expires after 0 seconds (persistent)
    }

    error_log("Batch processing completed.");
}
// Custom sorting function to sort modules based on a predefined order
function custom_module_sort_custom_version($a, $b) {
    $order = array(
        'F1' => 1,
        'CA1' => 2,
        'CM1' => 3,
        'CW1' => 4,
        'A1' => 5,
        'F2' => 6,
        'CA2' => 7,
        'CM2' => 8,
        'CW2' => 9,
        'A2' => 10,
        'F3' => 11,
        'CA3' => 12,
        'CM3' => 13,
        'CW3' => 14,
        'A3' => 15
        // Add more module codes as needed
    );

    $a_order = isset($order[$a['module_code']]) ? $order[$a['module_code']] : PHP_INT_MAX;
    $b_order = isset($order[$b['module_code']]) ? $order[$b['module_code']] : PHP_INT_MAX;

    return $a_order - $b_order;
}

// Function to fetch student data from MongoDB
function fetch_student_data_from_mongo($student_id) {
    $apiKey = "hIpsmd7Hm0yHIlbSqRX0UOP0epjfXzgIH5M9Q5mFhi9QycUgtKoFb6vO3hms72C0";
    $findUrl = "https://ap-south-1.aws.data.mongodb-api.com/app/data-myzbicu/endpoint/data/v1/action/findOne";

    $findData = array(
        "collection" => "CC_Collection",
        "database" => "School_Database",
        "dataSource" => "Cluster0",
        "filter" => array("student_id" => (int)$student_id)  // Cast to integer
    );

    $findResponse = wp_remote_post($findUrl, array(
        'method' => 'POST',
        'headers' => array(
            'Content-Type' => 'application/json',
            'api-key' => $apiKey,
        ),
        'body' => json_encode($findData),
    ));

    if (is_wp_error($findResponse)) {
        return null;
    }

    $responseBody = wp_remote_retrieve_body($findResponse);
    $responseData = json_decode($responseBody, true);

    return isset($responseData['document']) ? $responseData['document'] : null;
}

// Add a function to fetch data and update or insert in MongoDB
// function fetch_and_send_data_to_mongo_custom_version($student) {
//     global $wpdb;
//     error_log('Cron job running');
//     error_log(print_r($student, true));
//     // Fetch module names from the overview table
//     $overview_table = $wpdb->prefix . 'overview';
//     $module_data = $wpdb->get_results("SELECT module_id, module_name, module_code FROM $overview_table", ARRAY_A);

//     // Decode HTML entities in module names
//     foreach ($module_data as &$module) {
//         $module['module_name'] = html_entity_decode($module['module_name'], ENT_QUOTES | ENT_HTML5);
//     }
//     unset($module); // Unset the reference after the loop

//     // Construct an associative array to map module IDs to module names and codes
//     $module_name_map = array();
//     $module_codes = array();
//     foreach ($module_data as $module) {
//         $module_name_map[$module['module_id']] = $module['module_name'];
//         $module_codes[$module['module_id']] = $module['module_code'];
//     }

//     // Fetch the data from the WordPress database
//     $table_name = $wpdb->prefix . 'module';
//     $activities = $wpdb->get_results("SELECT * FROM $table_name", ARRAY_A);

//     // Group activities by module_id
//     $grouped_activities = array();
//     foreach ($activities as $activity) {
//         $module_id = $activity['module_id'];
//         if (!isset($grouped_activities[$module_id])) {
//             $grouped_activities[$module_id] = array();
//         }
//         $grouped_activities[$module_id][] = $activity;
//     }

//     // Construct the modules array with module names and codes
//     $modules = array();
//     foreach ($grouped_activities as $module_id => $activities) {
//         $module_name = isset($module_name_map[$module_id]) ? $module_name_map[$module_id] : "Unknown Module";
//         $module_code = isset($module_codes[$module_id]) ? $module_codes[$module_id] : "Unknown Code";

//         // Process activities
//         $activities_array = array();
//         foreach ($activities as $activity) {
//             $activities_array[] = array(
//                 'activity_id' => $activity['activity_id'],
//                 'activity_name' => $activity['activity_name'],
//                 'activity_slot' => $activity['slot_number'],
//                 'activity_type' => $activity['activity_type']
//             );
//         }

//         // Sort activities within the module based on slot number
//         usort($activities_array, function($a, $b) {
//             return $a['activity_slot'] - $b['activity_slot'];
//         });

//         $modules[] = array(
//             "module_id" => $module_id,
//             "module_name" => $module_name,
//             "module_code" => $module_code,
//             "total_activities" => $activities_array
//         );
//     }

//     // Sort modules using custom sorting function
//     usort($modules, 'custom_module_sort_custom_version');

//     // Fetch existing student data from MongoDB
//     $existingData = fetch_student_data_from_mongo($student['student_id']);

//     // Prepare the update operation
//     $update = array(
//         '$set' => array(
//             "Modules" => array_map(function($module) use ($existingData) {
//                 $existingModule = $existingData ? array_filter($existingData['Modules'], function($m) use ($module) {
//                     return $m['module_id'] == $module['module_id'];
//                 }) : array();

//                 $existingModule = reset($existingModule) ?: array();

//                 $module['module_completed'] = isset($existingModule['module_completed']) ? $existingModule['module_completed'] : true;

//                 $module['total_activities'] = array_map(function($activity) use ($existingModule) {
//                     $existingActivity = isset($existingModule['total_activities']) ? array_filter($existingModule['total_activities'], function($a) use ($activity) {
//                         return $a['activity_slot'] == $activity['activity_slot'];
//                     }) : array();

//                     $existingActivity = reset($existingActivity) ?: array();

//                     $activity['activity_completed'] = isset($existingActivity['activity_completed']) ? $existingActivity['activity_completed'] : false;
//                     return $activity;
//                 }, $module['total_activities']);

//                 return $module;
//             }, $modules)
//         )
//     );

//     // Data to be updated or inserted
//     $data = array(
//         "collection" => "CC_Collection",
//         "database" => "School_Database",
//         "dataSource" => "Cluster0",
//         "filter" => array("student_id" => (int)$student['student_id']),  // Cast to integer
//         "update" => $update
//     );

//     // MongoDB API Key and URLs
//     $apiKey = "hIpsmd7Hm0yHIlbSqRX0UOP0epjfXzgIH5M9Q5mFhi9QycUgtKoFb6vO3hms72C0";
//     $updateUrl = "https://ap-south-1.aws.data.mongodb-api.com/app/data-myzbicu/endpoint/data/v1/action/updateOne";

//     // Update or insert data in MongoDB
//     $updateResponse = wp_remote_post($updateUrl, array(
//         'method' => 'POST',
//         'headers' => array(
//             'Content-Type' => 'application/json',
//             'api-key' => $apiKey,
//         ),
//         'body' => json_encode($data),
//     ));

//     // Check for errors in update
//     if (is_wp_error($updateResponse)) {
//         $error_message = $updateResponse->get_error_message();
//         add_action('admin_notices', function() use ($error_message) {
//             echo "<div class='notice notice-error is-dismissible'><p>Failed to update data in MongoDB: $error_message</p></div>";
//         });
//     } else {
//         add_action('admin_notices', function() {
//             echo "<div class='notice notice-success is-dismissible'><p>Data updated in MongoDB successfully.</p></div>";
//         });
//     }
// }

function fetch_and_send_data_to_mongo_custom_version($student) {
    global $wpdb;

    error_log("=== PROCESSING STUDENT " . $student['student_id'] . " ===");
    
    $existingData = fetch_student_data_from_mongo($student['student_id']);
    
    if ($existingData === null) {
        error_log("ERROR: No existing data found in MongoDB for student " . $student['student_id']);
        error_log("This will cause ALL progress to reset to false!");
    } else {
        error_log("SUCCESS: Found existing data for student " . $student['student_id']);
        error_log("Student has " . count($existingData['Modules']) . " modules");
    }
    error_log('Cron job running');
    error_log(print_r($student, true));

    // Fetch module names from the overview table
    $overview_table = $wpdb->prefix . 'overview';
    $module_data = $wpdb->get_results("SELECT module_id, module_name, module_code FROM $overview_table", ARRAY_A);

    // Decode HTML entities in module names
    foreach ($module_data as &$module) {
        $module['module_name'] = html_entity_decode($module['module_name'], ENT_QUOTES | ENT_HTML5);
    }
    unset($module);

    // Construct mappings
    $module_name_map = array();
    $module_codes = array();
    foreach ($module_data as $module) {
        $module_name_map[$module['module_id']] = $module['module_name'];
        $module_codes[$module['module_id']] = $module['module_code'];
    }

    // Fetch the activities from the WordPress database
    $table_name = $wpdb->prefix . 'module';
    $activities = $wpdb->get_results("SELECT * FROM $table_name", ARRAY_A);

    // Fetch existing student data from MongoDB
    $existingData = fetch_student_data_from_mongo($student['student_id']);

    // Group activities by module_id
    $grouped_activities = array();
    foreach ($activities as $activity) {
        $module_id = $activity['module_id'];
        if (!isset($grouped_activities[$module_id])) {
            $grouped_activities[$module_id] = array();
        }
        $grouped_activities[$module_id][] = $activity;
    }

    // Prepare modules array with existing progress
    $modules = array();
    foreach ($grouped_activities as $module_id => $current_activities) {
        $module_name = isset($module_name_map[$module_id]) ? $module_name_map[$module_id] : "Unknown Module";
        $module_code = isset($module_codes[$module_id]) ? $module_codes[$module_id] : "Unknown Code";

        // Find existing module data if it exists
        $existingModule = $existingData ? 
            array_filter($existingData['Modules'], function($m) use ($module_id) {
                return $m['module_id'] == $module_id;
            }) : array();
        $existingModule = reset($existingModule) ?: null;

        // Process activities
        $activities_array = array_map(function($current_activity) use ($existingModule) {
            // Find matching existing activity
            $existingActivity = $existingModule ? 
                array_filter($existingModule['total_activities'], function($existing) use ($current_activity) {
                    return $existing['activity_slot'] == $current_activity['slot_number'];
                }) : array();
            $existingActivity = reset($existingActivity) ?: null;

            return array(
                'activity_id' => $current_activity['activity_id'],
                'activity_name' => $current_activity['activity_name'],
                'activity_slot' => $current_activity['slot_number'],
                'activity_type' => $current_activity['activity_type'],
                'activity_completed' => $existingActivity ? 
                    $existingActivity['activity_completed'] : 
                    false  // Default to false for new activities
            );
        }, $current_activities);

        // Sort activities within the module based on slot number
        usort($activities_array, function($a, $b) {
            return $a['activity_slot'] - $b['activity_slot'];
        });

        $modules[] = array(
            "module_id" => $module_id,
            "module_name" => $module_name,
            "module_code" => $module_code,
            "module_completed" => $existingModule ? 
                $existingModule['module_completed'] : 
                false,  // IMPORTANT: Default to false for new modules
            "total_activities" => $activities_array
        );
    }

    // Sort modules using custom sorting function
    usort($modules, 'custom_module_sort_custom_version');

    // Prepare the update operation
    $update = array(
        '$set' => array(
            "Modules" => $modules
        )
    );

    // Data to be updated
    $data = array(
        "collection" => "CC_Collection",
        "database" => "School_Database",
        "dataSource" => "Cluster0",
        "filter" => array("student_id" => (int)$student['student_id']),
        "update" => $update
        // No 'upsert' key here to prevent creating new documents
    );

    // MongoDB API Key and URLs
    $apiKey = "hIpsmd7Hm0yHIlbSqRX0UOP0epjfXzgIH5M9Q5mFhi9QycUgtKoFb6vO3hms72C0";
    $updateUrl = "https://ap-south-1.aws.data.mongodb-api.com/app/data-myzbicu/endpoint/data/v1/action/updateOne";

    // Update data in MongoDB
    $updateResponse = wp_remote_post($updateUrl, array(
        'method' => 'POST',
        'headers' => array(
            'Content-Type' => 'application/json',
            'api-key' => $apiKey,
        ),
        'body' => json_encode($data),
    ));

    // Check for errors in the update
    if (is_wp_error($updateResponse)) {
        $error_message = $updateResponse->get_error_message();
        error_log("MongoDB Update Error: " . $error_message);
    } else {
        error_log("Data successfully updated in MongoDB for student " . $student['student_id']);
    }
}


// Define the function to be called on plugin activation
// function my_plugin_activation() {
//     global $wpdb;
//     $table_name = $wpdb->prefix . 'users';
//     $students = $wpdb->get_results("SELECT ID, display_name FROM $table_name", ARRAY_A);

//     // Loop through each student and call the function to fetch and send data to MongoDB
//     foreach ($students as $student) {
//         $studentData = array(
//             'student_id' => (int)$student['ID'],  // Cast to integer
//             'student_name' => $student['display_name']
//         );
//         fetch_and_send_data_to_mongo_custom_version($studentData);
//     }

//     // $studentData = array(
//     //     'student_id' => '12345',  // Replace with the actual student ID
//     //     'student_name' => 'John Doe',  // Replace with the actual student name
//     //     // Add any other relevant student data here
//     // );

//     fetch_and_send_data_to_mongo_custom_version($studentData);
// }

// // Register the activation hook
// register_activation_hook(__FILE__, 'my_plugin_activation');


// Unregister the cron job on plugin deactivation
function my_plugin_deactivation() {
    wp_clear_scheduled_hook('process_student_data_cron');
    error_log("Cron job cleared on plugin deactivation.");
}
register_deactivation_hook(__FILE__, 'my_plugin_deactivation');

// Register the activation hook
register_activation_hook(__FILE__, 'my_plugin_activation');

