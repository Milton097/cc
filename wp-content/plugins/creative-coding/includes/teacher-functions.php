<?php
$config = parse_ini_file('config.ini', true);
$apiKey = $config['database']['apiKey'];

function teacher_function() {

    create_new_teacher();
    update_existing_teacher();
    

}
function create_new_teacher() {
    $teachers = get_teachers_from_mongodb(); 
    error_log(print_r($teachers, true));

    if (is_wp_error($teachers)) {
        error_log('Failed to get teachers: ' . $teachers->get_error_message());
        return;
    }

    global $wpdb;

    foreach ($teachers as $teacher) {
        global $apiKey;
        //code goes from here
        $user_id = $teacher['teacher_id']; // The ID you want to assign
        $display_name = $teacher['teacher_name'];
        
        $flag = false;
        $url = "https://ap-south-1.aws.data.mongodb-api.com/app/data-myzbicu/endpoint/data/v1/action/insertOne";
        $geturl = 'https://ap-south-1.aws.data.mongodb-api.com/app/data-myzbicu/endpoint/data/v1/action/find';
        
        $collection = 'CC_Collection';
        $database = 'School_Database';
        $data_source = 'Cluster0';
        $headers = array(
            'Content-Type: application/json',
            'api-key: ' . $apiKey
        );
        
        $getData = array(
            "collection" => $collection,
            "database" => $database,
            "dataSource" => $data_source,
            "filter" => array(
                "teacher_id" => $user_id
            )
        );
        
        // Initialize cURL session
        $ch = curl_init($geturl);
        
        // Set cURL options
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($getData));
        
        // Execute cURL session
        $res1 = curl_exec($ch);
        
        // Close cURL session
        curl_close($ch);
        
        // Parse the response
        $res2 = json_decode($res1, true);
        
        // Check if the teacher_id already exists
        if (count($res2['documents']) >=1) {
            // Student_id already exists, do not insert
            echo 'it exists already, failed to insert';
        }
        else{
        fetch_and_send_data_to_mongo_teacher($teacher);
        }
        //to here
        $data = [];
        $format = [];
        
        if (isset($teacher['teacher_id'])) {
            $data['ID'] = $teacher['teacher_id'];
            $format[] = '%d';
        }
        
        if (isset($teacher['teacher_email'])) {
            $data['user_login'] = $teacher['teacher_email'];
            $data['user_email'] = $teacher['teacher_email'];
            $format[] = '%s';
            $format[] = '%s';
        }
        
        if (isset($teacher['teacher_password'])) {
            $data['user_pass'] = $teacher['teacher_password'];
            $format[] = '%s';
        }
        
        if (isset($teacher['teacher_name'])) {
            $data['display_name'] = $teacher['teacher_name'];
            $data['user_nicename'] = $teacher['teacher_name'];
            $format[] = '%s';
            $format[] = '%s';
        }
        
        if (isset($teacher['created_on'])) {
            $data['user_registered'] = $teacher['created_on'];
            $format[] = '%s';
        }
        
        if (!empty($data)) {
            $result = $wpdb->insert($wpdb->users, $data, $format);
            
            if ($result) {
                error_log("User with ID {$data['ID']} created successfully.");
                
                $user_id = $wpdb->insert_id;
                wp_update_user(array('ID' => $user_id, 'role' => 'teacher'));

                $teacher_meta_table_name = $wpdb->prefix . 'teacher_meta'; 
                $teacher_validity = $teacher['teacher_validity']; 
                $teacher_codelab =$teacher['teacher_codelab_id']; 

                $updated_on = isset($teacher['updated_on']) ? $teacher['updated_on'] : null;

                $result = $wpdb->insert(
                    $teacher_meta_table_name,
                    array(
                        'teacher_id' => $data['ID'],
                        'teacher_validity' => $teacher_validity,
                        'teacher_codelab' => $teacher_codelab,
                        'created_on' => $data['user_registered'],
                        'updated_on' => $updated_on
                    )
                );

                if ($result) {
                    error_log("Data for user with ID {$data['ID']} inserted into custom table successfully.");
                    $users_added[] = $teacher['teacher_name'];
                } else {
                    error_log("Failed to insert data for user with ID {$data['ID']} into custom table.");
                }
            } else {
                error_log("Failed to create user with ID {$data['ID']}.");
            }
        }
    }

    echo "<h2>Users added:</h2>";
    if (!empty($users_added)) {
        echo "<ul>";
        foreach ($users_added as $user) {
            echo "<li>$user</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No new users added.</p>";
    }
}


function update_existing_teacher() {
    global $wpdb;
    $teachers = get_updated_teachers_from_mongodb();
    if (is_wp_error($teachers)) {
        error_log('Failed to get updated teachers: ' . $teachers->get_error_message());
        return;
    }
    $users_updated = [];
    foreach ($teachers as $teacher) {
        $data = [];
        $format = [];

        if (isset($teacher['teacher_id'])) {
            $user_id = $teacher['teacher_id'];
        }

        if (isset($teacher['teacher_email'])) {
            $data['user_login'] = $teacher['teacher_email'];
            $data['user_email'] = $teacher['teacher_email'];
            $format[] = '%s';
            $format[] = '%s';
        }

        if (isset($teacher['teacher_password'])) {
            $data['user_pass'] = $teacher['teacher_password'];
            $format[] = '%s';
        }

        if (isset($teacher['teacher_name'])) {
            $data['display_name'] = $teacher['teacher_name'];
            $data['user_nicename'] = $teacher['teacher_name'];
            $format[] = '%s';
            $format[] = '%s';
        }

        if (!empty($data)) {
            $result = $wpdb->update($wpdb->users, $data, ['ID' => $user_id], $format, ['%d']);

            if ($result === false) {
                error_log("Failed to update user with ID $user_id. Error: " . $wpdb->last_error);
            } else {
                error_log("User with ID $user_id updated successfully.");
                $teacher_meta_table_name = $wpdb->prefix . 'teacher_meta';
                $teacher_validity = $teacher['teacher_validity'];
                $teacher_codelab = $teacher['teacher_codelab_id'];

                $updated_on = isset($teacher['updated_on']) ? $teacher['updated_on'] : null;

                // Fetch the updated_on field from wp_teacher_meta table
                $existing_updated_on = $wpdb->get_var($wpdb->prepare("SELECT updated_on FROM $teacher_meta_table_name WHERE teacher_id = %d", $user_id));

                // Convert both the fetched updated_on and the updated_on from MongoDB to DateTime objects
                $existing_updated_on = new DateTime($existing_updated_on);
                $updated_on = new DateTime($updated_on);

                // Compare the two DateTime objects
                if ($updated_on > $existing_updated_on) {
                    $result = $wpdb->update(
                        $teacher_meta_table_name,
                        array(
                            'teacher_validity' => $teacher_validity,
                            'teacher_codelab' => $teacher_codelab,
                            'updated_on' => $updated_on->format('Y-m-d H:i:s')
                        ),
                        array('teacher_id' => $user_id)
                    );

                    if ($result === false) {
                        error_log("Failed to update data for user with ID $user_id in custom table. Error: " . $wpdb->last_error);
                    } else {
                        error_log("Data for user with ID $user_id updated in custom table successfully.");
                        $users_updated[] = $teacher['teacher_name'];
                    }
                }
            }
        } else {
            error_log("Failed to update user with ID $user_id. No data provided.");
        }
    }
    echo "<h2>Users updated:</h2>";
    if (!empty($users_updated)) {
        echo "<ul>";
        foreach ($users_updated as $user) {
            echo "<li>$user</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No users updated.</p>";
    }
    echo '</div>';
}

function get_updated_teachers_from_mongodb() {
    error_log('Getting updated teachers from MongoDB...');
    global $apiKey;
    $appId = "data-wnaru";
    $url = "https://ap-south-1.aws.data.mongodb-api.com/app/data-myzbicu/endpoint/data/v1/action/find";

    $data_source = 'Cluster0';
    $database = 'School_Database';
    $collection = 'Teachers_Collection';

    $headers = array(
        'Content-Type: application/json',
        'api-key: ' . $apiKey
    );

    // Get the last updated user
    $args = array(
        'number' => 1,
        'orderby' => 'modified',
        'order' => 'DESC',
        'role' => 'teacher'
    );
    $last_user = get_users($args);

    // If there is at least one user, get the modification date of the last updated user
    if (!empty($last_user)) {
        $startDate = $last_user[0]->user_modified;
    } else {
        $startDate = "2021-01-01 00:00:00"; // Default date if there are no users
    }

    // Convert the date to the format used in MongoDB
    $startDate = date('Y-m-d H:i:s', strtotime($startDate));
    $data = json_encode(array(
        "collection" => $collection,
        "database" => $database,
        "dataSource" => $data_source,
        "filter" => array(
            "updated_on" => array(
                "\$gte" => $startDate // Using the $gte operator to filter documents
            ),
            "teacher_courses" => array(
                "\$in" => ["cc"]
            )
        )
    ));

    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

    $response = curl_exec($ch);

    if ($response === false) {
        error_log('Failed to get teachers: ' . curl_error($ch));
        curl_close($ch);
        return new WP_Error('get_failed', 'Failed to get teachers: ' . curl_error($ch));
    }

    curl_close($ch);

    error_log('Successfully got teachers: ' . $data);
    error_log('Response from MongoDB Atlas: ' . $response);

    $response_data = json_decode($response, true);
    return $response_data['documents'] ?? [];
}
function get_teachers_from_mongodb() {

    $appId = "data-wnaru";
    global $apiKey;
    $url = "https://ap-south-1.aws.data.mongodb-api.com/app/data-myzbicu/endpoint/data/v1/action/find";

    $data_source = 'Cluster0';
    $database = 'School_Database';
    $collection = 'Teachers_Collection';

    $headers = array(
        'Content-Type: application/json',
        'api-key: ' . $apiKey
    );
    // Get the last added user
    $args = array(
        'number' => 1,
        'orderby' => 'registered',
        'order' => 'DESC',
        'role' => 'teacher'
    );
    $last_user = get_users($args);

    // If there is at least one user, get the registration date of the last added user
    if (!empty($last_user)) {
        $startDate = $last_user[0]->user_registered;
    } else {
        $startDate = "2021-01-01 00:00:00"; // Default date if there are no users
    }

    // Convert the date to the format used in MongoDB
    $startDate = date('Y-m-d H:i:s', strtotime($startDate));
    $data = json_encode(array(
        "collection" => $collection,
        "database" => $database,
        "dataSource" => $data_source,
        "filter" => array(
            "created_on" => array(
                "\$gte" => $startDate // Using the $gte operator to filter documents
            ),
            "teacher_courses" => array(
                "\$in" => ["cc"]
            )
        )
    ));

    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

    $response = curl_exec($ch);

    if ($response === false) {
        error_log('Failed to get teachers: ' . curl_error($ch));
        curl_close($ch);
        return new WP_Error('get_failed', 'Failed to get teachers: ' . curl_error($ch));
    }

    curl_close($ch);

    error_log('Successfully got teachers: ' . $data);
    error_log('Response from MongoDB Atlas: ' . $response);

    $response_data = json_decode($response, true);
    return $response_data['documents'] ?? [];
}

// Custom sorting function to sort modules based on a predefined order
function custom_module_sort_teacher($a, $b) {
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

// Add a function to fetch data and send to MongoDB
function fetch_and_send_data_to_mongo_teacher($teacher) {
    global $wpdb;

    // Fetch module names from the overview table
    $overview_table = $wpdb->prefix . 'overview';
    $module_data = $wpdb->get_results("SELECT module_id, module_name, module_code FROM $overview_table", ARRAY_A);

    // Decode HTML entities in module names
    foreach ($module_data as &$module) {
        $module['module_name'] = html_entity_decode($module['module_name'], ENT_QUOTES | ENT_HTML5);
    }
    unset($module); // Unset the reference after the loop

    // Construct an associative array to map module IDs to module names
    $module_name_map = array();
    foreach ($module_data as $module) {
        $module_name_map[$module['module_id']] = $module['module_name'];
    }

    // Construct an associative array to map module IDs to module codes
    $module_codes = array();
    foreach ($module_data as $module) {
        $module_codes[$module['module_id']] = $module['module_code'];
    }

    // Fetch the data from the WordPress database
    $table_name = $wpdb->prefix . 'module';
    $activities = $wpdb->get_results("SELECT * FROM $table_name", ARRAY_A);

    // Initialize the modules array
    $modules = array();

    // Group activities by module_code and module_id
    $grouped_activities = array();
    foreach ($activities as $activity) {
        $module_id = $activity['module_id'];
        if (!isset($grouped_activities[$module_id])) {
            $grouped_activities[$module_id] = array();
        }
        $grouped_activities[$module_id][] = $activity;
    }

    // Construct the modules array with module names and codes
    foreach ($grouped_activities as $module_id => $activities) {
        $module_name = isset($module_name_map[$module_id]) ? $module_name_map[$module_id] : "Unknown Module";
        $module_code = isset($module_codes[$module_id]) ? $module_codes[$module_id] : "Unknown Code";

        // Add the "activity_completed" field to each activity and order them based on slot number
        $activities_with_completion = array_map(function($activity) {
            $activity['activity_slot'] = $activity['slot_number']; // Rename slot_number to activity_slot
            unset($activity['slot_number']); // Remove the old slot_number
            $activity['activity_completed'] = true; // Default value
            return $activity;
        }, $activities);

        // Sort activities within the module based on slot number
        usort($activities_with_completion, function($a, $b) {
            return $a['activity_slot'] - $b['activity_slot'];
        });

        $modules[] = array(
            "module_id" => $module_id,
            "module_name" => $module_name,
            "module_code" => $module_code,
            "module_completed" => true,
            "total_activities" => $activities_with_completion // Use updated activities array
        );
    }

    // Sort modules using custom sorting function
    usort($modules, 'custom_module_sort_teacher');

    // Construct the Skills array
    $skills = array();
    for ($i = 1; $i <= 20; $i++) {
        $skill_name = 'skill' . $i;
        $skills[] = array(
            $skill_name => array(
                'sk1' => true,
                'sk2' => true,
                'sk3' => true,
                'sk4' => true,
                'sk5' => true
            )
        );
    }

    // Data to be inserted
    $collection = 'CC_Collection';
    $database = 'School_Database';
    $data_source = 'Cluster0';
    $user_id = $teacher['teacher_id']; // The ID you want to assign
    $display_name = $teacher['teacher_name'];

    $data = array(
        "collection" => $collection,
        "database" => $database,
        "dataSource" => $data_source,
        "document" => array(
            "teacher_name" => $display_name,
            "teacher_id" => $user_id,
            "Modules" => $modules,
            "Skills" => $skills
        )
    );

    // MongoDB API Key and URLs
    global $apiKey;
    $insertUrl = "https://ap-south-1.aws.data.mongodb-api.com/app/data-myzbicu/endpoint/data/v1/action/insertOne";

    // Insert new data to MongoDB
    $insertResponse = wp_remote_post($insertUrl, array(
        'method' => 'POST',
        'headers' => array(
            'Content-Type' => 'application/json',
            'api-key' => $apiKey,
        ),
        'body' => json_encode($data),
    ));



    // Check for errors in insertion
    if (is_wp_error($insertResponse)) {
        $error_message = $insertResponse->get_error_message();
        add_action('admin_notices', function() use ($error_message) {
            echo "<div class='notice notice-error is-dismissible'><p>Failed to send data to MongoDB: $error_message</p></div>";
        });
    } else {
        add_action('admin_notices', function() {
            echo "<div class='notice notice-success is-dismissible'><p>Data sent to MongoDB successfully.</p></div>";
        });
    }
}