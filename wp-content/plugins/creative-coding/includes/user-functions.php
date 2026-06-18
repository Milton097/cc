<?php

$config = parse_ini_file('config.ini', true);
$apiKey = $config['database']['apiKey'];
$backend_apiKey = $config['database']['MY_BACKEND_API_KEY'];

function user_function() {

    create_new_users();
    update_existing_users();
    

}
function create_new_users() {
    global $backend_apiKey;
    // $students = get_students_from_mongodb(); 
    $students = get_students_from_mongodb(); // add student id to change course from el to cc.
    // error_log(print_r($students, true));
     error_log('Total students retrieved: ' . count($students));

    if (is_wp_error($students)) {
        error_log('Failed to get students: ' . $students->get_error_message());
        return;
    }

    global $wpdb;

    foreach ($students as $student) {
        error_log('Processing student: ' . print_r($student, true));
        //code goes from here
        $user_id = $student['student_id']; // The ID you want to assign
        $display_name = $student['student_name'];
        
        $flag = false;
        global $apiKey;
        $url = "https://backend-laravel-peli.onrender.com/api/CcUser/CreateOne";  
        $getparticularurl = "https://backend-laravel-peli.onrender.com/api/CcUser/{$user_id}";
        
        $collection = 'CC_Collection';
        $database = 'School_Database';
        $data_source = 'Cluster0';
           
        $headers = array(
            'Content-Type: application/json',
            'Accept: application/json',
            'X-API-KEY: ' . $backend_apiKey

        );
        
        $getData = array(
            "collection" => $collection,
            "database" => $database,
            "dataSource" => $data_source,
            "filter" => array(
                "student_id" => $user_id
            )
        );
        
        // Initialize cURL session
        $ch = curl_init($getparticularurl);
        
        curl_setopt_array($ch,[
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
        ]);
        // Execute cURL session
    $response = curl_exec($ch);
    
    // Check for cURL errors
    if (curl_errno($ch)) {
        error_log("cURL error for user {$user_id}: " . curl_error($ch));
        curl_close($ch);
        continue;
    }
   
    // Close cURL session
    curl_close($ch);
   
    // Parse the response
    $response_data = json_decode($response, true);
    
    // Check for JSON decode errors
    if (json_last_error() !== JSON_ERROR_NONE) {
        error_log("JSON decode error for user {$user_id}: " . json_last_error_msg() . " | Response: " . $response);
        continue;
    }
    
//     // Check if the student already exists based on response content
//     if (isset($response_data['student_id']) && $response_data['student_id'] == $user_id) {
//         // User exists - direct user object returned
//         error_log("Student ID {$user_id} already exists, skipping insertion");
//         continue;
//     } elseif (isset($response_data['message']) && stripos($response_data['message'], 'not found') !== false) {
//         // User not found based on error message - proceed with creation
//         error_log("Student ID {$user_id} not found, proceeding with creation");
//     } elseif (isset($response_data['error']) && (stripos($response_data['error'], 'not found') !== false || stripos($response_data['error'], 'does not exist') !== false)) {
//         // User not found based on error field
//         error_log("Student ID {$user_id} not found, proceeding with creation");
//     } elseif (empty($response_data) || $response_data === null) {
//         // Empty response might mean user doesn't exist
//         error_log("Student ID {$user_id} returned empty response, proceeding with creation");
//     } elseif (isset($response_data['student_name']) && isset($response_data['student_current_course'])) {
//         // User exists - has the typical structure with name and course
//         error_log("Student ID {$user_id} already exists, skipping insertion");
//         continue;
//     } else {
//         // Unexpected response format or other error
//         error_log("Unexpected response format for user {$user_id}: " . json_encode($response_data));
//         continue;
//     }
    
		
		    if (
    (isset($response_data['student_id']) && $response_data['student_id'] == $user_id) ||
    (isset($response_data['student_name']) && isset($response_data['student_current_course']))
) {
    error_log("Student ID {$user_id} already exists, skipping insertion");
    continue;
}

    fetch_and_send_data_to_mongo($student);
        
        // Check if the student_id already exists
        // if (count($res2['documents']) >=1) {
        //     // Student_id already exists, do not insert
        //     error_log('Documents found for student_id ' . $user_id);
        //     echo 'it exists already, failed to insert';
        // }
        // else{
        //     error_log('No existing documents found for student_id ' . $user_id);
        //     fetch_and_send_data_to_mongo($student);
        // }
        //to here
        $data = [];
        $format = [];
        
        if (isset($student['student_id'])) {
            $data['ID'] = $student['student_id'];
            $format[] = '%d';
        }
        
        if (isset($student['student_email'])) {
            $data['user_login'] = $student['student_email'];
            $data['user_email'] = $student['student_email'];
            $format[] = '%s';
            $format[] = '%s';
        }
        
        if (isset($student['student_password'])) {
            $data['user_pass'] = $student['student_password'];
            $format[] = '%s';
        }
        
        if (isset($student['student_name'])) {
            $data['display_name'] = $student['student_name'];
            $data['user_nicename'] = $student['student_name'];
            $format[] = '%s';
            $format[] = '%s';
        }
        
        if (isset($student['created_on'])) {
            $data['user_registered'] = $student['created_on'];
            $format[] = '%s';
        }
        
        if (!empty($data)) {
            $result = $wpdb->insert($wpdb->users, $data, $format);
            
            if ($result) {
                error_log("User with ID {$data['ID']} created successfully.");
                
                $user_id = $wpdb->insert_id;
                wp_update_user(array('ID' => $user_id, 'role' => 'student'));

                $student_meta_table_name = $wpdb->prefix . 'student_meta';
                $student_validity = $student['student_validity']; 
                $student_codelab =$student['student_codelab']; 

                $updated_on = isset($student['updated_on']) ? $student['updated_on'] : null;

                $result = $wpdb->insert(
                    $student_meta_table_name,
                    array(
                        'student_id' => $data['ID'],
                        'student_validity' => $student_validity,
                        'student_codelab' => $student_codelab,
                        'created_on' => $data['user_registered'],
                        'updated_on' => $updated_on
                    )
                );

                if ($result) {
                    error_log("Data for user with ID {$data['ID']} inserted into custom table successfully.");
                    $users_added[] = $student['student_name'];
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

function update_existing_users() {
    global $wpdb;
    $students = get_updated_students_from_mongodb();

    if (is_wp_error($students)) {
        error_log('Failed to get updated students: ' . $students->get_error_message());
        return;
    }

    $users_updated = [];
    
    foreach ($students as $student) {
        $data = [];
        $format = [];
        
        if (isset($student['student_id'])) {
            $user_id = $student['student_id'];
        } else {
            error_log('Skipping student: no student_id provided');
            continue;
        }

        // ✅ Added existence check for wp_users
        $user_exists = $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $wpdb->users WHERE ID = %d", $user_id));
        if (!$user_exists) {
            error_log("User with ID $user_id does not exist in wp_users, skipping update.");
            continue;
        }

        if (isset($student['student_email'])) {
            $data['user_login'] = $student['student_email'];
            $data['user_email'] = $student['student_email'];
            $format[] = '%s';
            $format[] = '%s';
        }
        
        if (isset($student['student_password'])) {
            $data['user_pass'] = $student['student_password'];
            $format[] = '%s';
        }
        
        if (isset($student['student_name'])) {
            $data['display_name'] = $student['student_name'];
            $data['user_nicename'] = $student['student_name'];
            $format[] = '%s';
            $format[] = '%s';
        }
        
        if (!empty($data)) {
            $result = $wpdb->update($wpdb->users, $data, ['ID' => $user_id], $format, ['%d']);
            
            // ✅ Improved handling of update result
            if ($result === false) {
                error_log("Failed to update user with ID $user_id. Error: " . $wpdb->last_error);
                continue;
            } elseif ($result === 0) {
                error_log("No changes made for user with ID $user_id (data may be identical or user missing).");
            } else {
                error_log("User with ID $user_id updated successfully in wp_users.");
            }

            // ✅ Proceed to update custom meta table only if wp_users exists
            $student_meta_table_name = $wpdb->prefix . 'student_meta';
            $student_validity = $student['student_validity'];
            $student_codelab = $student['student_codelab'];
            $updated_on = isset($student['updated_on']) ? $student['updated_on'] : null;

            // Check if student_meta row exists
            $meta_exists = $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $student_meta_table_name WHERE student_id = %d", $user_id));

            if (!$meta_exists) {
                error_log("No meta data found for user $user_id in $student_meta_table_name, skipping meta update.");
                continue;
            }

            // Fetch the updated_on field from wp_student_meta table
            $existing_updated_on = $wpdb->get_var($wpdb->prepare("SELECT updated_on FROM $student_meta_table_name WHERE student_id = %d", $user_id));
            
            try {
                if (!empty($existing_updated_on) && $existing_updated_on !== '0000-00-00 00:00:00') {
                    $existing_datetime = new DateTime($existing_updated_on);
                } else {
                    $existing_datetime = new DateTime('2000-01-01 00:00:00');
                    error_log("No existing updated_on for user $user_id, using default old date");
                }
                
                if (!empty($updated_on) && $updated_on !== '0000-00-00 00:00:00') {
                    $new_datetime = new DateTime($updated_on);
                } else {
                    $new_datetime = new DateTime();
                    error_log("No updated_on from MongoDB for user $user_id, using current time");
                }
                
                if ($new_datetime > $existing_datetime) {
                    $meta_result = $wpdb->update(
                        $student_meta_table_name,
                        array(
                            'student_validity' => $student_validity,
                            'student_codelab' => $student_codelab,
                            'updated_on' => $new_datetime->format('Y-m-d H:i:s')
                        ),
                        array('student_id' => $user_id)
                    );

                    // ✅ Properly handle meta update result
                    if ($meta_result === false) {
                        error_log("Failed to update data for user with ID $user_id in custom table. Error: " . $wpdb->last_error);
                    } elseif ($meta_result === 0) {
                        error_log("No rows updated in custom table for user $user_id (data may be identical).");
                    } else {
                        error_log("Data for user with ID $user_id updated in custom table successfully.");
                        $users_updated[] = $student['student_name'];
                    }
                } else {
                    error_log("User $user_id: MongoDB date is not newer than existing date, skipping update.");
                }

            } catch (Exception $e) {
                error_log("DateTime error for user $user_id: " . $e->getMessage());
                error_log("existing_updated_on: " . var_export($existing_updated_on, true));
                error_log("updated_on from MongoDB: " . var_export($updated_on, true));

                // Fallback update without date comparison
                $meta_result = $wpdb->update(
                    $student_meta_table_name,
                    array(
                        'student_validity' => $student_validity,
                        'student_codelab' => $student_codelab,
                        'updated_on' => current_time('mysql')
                    ),
                    array('student_id' => $user_id)
                );

                if ($meta_result !== false && $meta_result > 0) {
                    error_log("Fallback meta update successful for user $user_id");
                    $users_updated[] = $student['student_name'];
                }
            }

        } else {
            error_log("No data provided for user with ID $user_id. Skipping update.");
        }
    }

    echo "<h2>Users updated:</h2>";
    if (!empty($users_updated)) {
        echo "<ul>";
        foreach ($users_updated as $user) {
            echo "<li>" . htmlspecialchars($user) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No users updated.</p>";
    }
}


function get_updated_students_from_mongodb() {
    global $backend_apiKey;
    error_log('Getting updated students from Laravel API...');
    
    $url = "https://backend-laravel-peli.onrender.com/api/students/updated";
    
    $headers = array(
        'Content-Type: application/json',
        'Accept: application/json',

    );
    
    // Get the last modified user from WordPress
    $args = array(
        'number' => 1,
        'orderby' => 'modified',
        'order' => 'DESC',
        'role' => 'student'
    );
    $last_user = get_users($args);
    
    // If there is at least one user, get the modification date of the last updated user
    if (!empty($last_user)) {
        // Note: WordPress doesn't have user_modified by default, you might need to use meta or custom field
        // Using user_registered as fallback, or implement custom last_modified tracking
        $startDate = get_user_meta($last_user[0]->ID, 'last_modified', true) ?: $last_user[0]->user_registered;
    } else {
        $startDate = "2021-01-01 00:00:00"; // Default date if there are no users
    }
    
    // Convert the date to the format used in the API
   $startDate = !empty($startDate) && strtotime($startDate) !== false 
    ? date('Y-m-d H:i:s', strtotime($startDate)) 
    : "2021-01-01 00:00:00";
    // Build query parameters for the Laravel API
    $queryParams = http_build_query([
        'updated_after' => $startDate,
        'current_course' => 'cc'
    ]);
    
    $fullUrl = $url . '?' . $queryParams;
    
    // Initialize cURL session
    $ch = curl_init($fullUrl);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $headers,
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    if ($response === false) {
        $error_msg = 'Failed to get updated students: ' . curl_error($ch);
        error_log($error_msg);
        curl_close($ch);
        return new WP_Error('get_failed', $error_msg);
    }
    
    if ($httpCode !== 200) {
        $error_msg = "API returned HTTP {$httpCode}: " . $response;
        error_log($error_msg);
        curl_close($ch);
        return new WP_Error('api_error', $error_msg);
    }
    
    curl_close($ch);
    
    error_log('Successfully got updated students from Laravel API');
    error_log('Response from Laravel API: ' . $response);
    
    $response_data = json_decode($response, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        $error_msg = 'Failed to decode JSON response: ' . json_last_error_msg();
        error_log($error_msg);
        return new WP_Error('json_error', $error_msg);
    }
    
    // Return the students array - adjust the key based on your Laravel API response structure
    return $response_data['data'] ?? $response_data ?? [];
}

// function get_students_from_mongodb() {

//     $appId = "data-wnaru";
//     global $apiKey;
//     $url = "https://ap-south-1.aws.data.mongodb-api.com/app/data-myzbicu/endpoint/data/v1/action/find";

//     $data_source = 'Cluster0';
//     $database = 'School_Database';
//     $collection = 'Student_Collection';

//     $headers = array(
//         'Content-Type: application/json',
//         'api-key: ' . $apiKey
//     );
//     // Get the last added user
//     $args = array(
//         'number' => 1,
//         'orderby' => 'registered',
//         'order' => 'DESC',
//         'role' => 'student'
//     );
//     $last_user = get_users($args);

//     // If there is at least one user, get the registration date of the last added user
//     if (!empty($last_user)) {
//         $startDate = $last_user[0]->user_registered;
//     } else {
//         $startDate = "2021-01-01 00:00:00"; // Default date if there are no users
//     }

//     // Convert the date to the format used in MongoDB
//     $startDate = date('Y-m-d H:i:s', strtotime($startDate));
//     $data = json_encode(array(
//         "collection" => $collection,
//         "database" => $database,
//         "dataSource" => $data_source,
//         "filter" => array(
//             "created_on" => array(
//                 "\$gte" => $startDate // Using the $gte operator to filter documents
//             ),
//             "current_course" => "cc"
//         )
//     ));

//     $ch = curl_init($url);

//     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//     curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
//     curl_setopt($ch, CURLOPT_POST, true);
//     curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

//     $response = curl_exec($ch);

//     if ($response === false) {
//         error_log('Failed to get students: ' . curl_error($ch));
//         curl_close($ch);
//         return new WP_Error('get_failed', 'Failed to get students: ' . curl_error($ch));
//     }

//     curl_close($ch);

//     error_log('Successfully got students: ' . $data);
//     error_log('Response from MongoDB Atlas: ' . $response);

//     $response_data = json_decode($response, true);
//     return $response_data['documents'] ?? [];
// }

function get_students_from_mongodb($specific_student_id = null) {
    $url = "https://backend-laravel-peli.onrender.com/api/students";
    $headers = array(
        'Content-Type: application/json',
        'Accept: application/json',
    );
    
    // Initialize startDate
    $startDate = null;
    
    // If a specific student ID is provided, handle it differently
    if ($specific_student_id !== null) {
        // For specific student, we'll use different query parameters
        $queryParams = http_build_query([
            'student_id' => $specific_student_id,
            'current_course' => 'cc'
        ]);
    } else {
        // If no specific ID, get students after the last registered user
        $last_user = get_users(array(
            'number' => 1,
            'orderby' => 'registered',
            'order' => 'DESC',
            'role' => 'student'
        ));
        
        // If there is at least one user, get the registration date of the last added user
        if (!empty($last_user)) {
            $startDate = $last_user[0]->user_registered;
        } else {
            $startDate = "2021-01-01 00:00:00"; // Default date if there are no users
        }
       
        // Convert the date to the format used in the API
        $startDate = !empty($startDate) && strtotime($startDate) !== false
            ? date('Y-m-d H:i:s', strtotime($startDate))
            : "2021-01-01 00:00:00";
            
        // Build query parameters for the Laravel API
        $queryParams = http_build_query([
            'created_after' => $startDate,
            'current_course' => 'cc'
        ]);
    }
   
    $fullUrl = $url . '?' . $queryParams;
   
    // Initialize cURL session
    $ch = curl_init($fullUrl);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $headers,
    ]);
   
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
   
    if ($response === false) {
        $error_msg = 'Failed to get students: ' . curl_error($ch);
        error_log($error_msg);
        curl_close($ch);
        return new WP_Error('get_failed', $error_msg);
    }
   
    if ($httpCode !== 200) {
        $error_msg = "API returned HTTP {$httpCode}: " . $response;
        error_log($error_msg);
        curl_close($ch);
        return new WP_Error('api_error', $error_msg);
    }
   
    curl_close($ch);
   
    error_log('Successfully got students from Laravel API');
    error_log('Response from Laravel API: ' . $response);
   
    $response_data = json_decode($response, true);
   
    if (json_last_error() !== JSON_ERROR_NONE) {
        $error_msg = 'Failed to decode JSON response: ' . json_last_error_msg();
        error_log($error_msg);
        return new WP_Error('json_error', $error_msg);
    }
   
    // Return the students array - adjust the key based on your Laravel API response structure
    return $response_data['data'] ?? $response_data ?? [];
}
// Custom sorting function to sort modules based on a predefined order
function custom_module_sort($a, $b) {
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
function fetch_and_send_data_to_mongo($student) {
    global $wpdb, $backend_apiKey;
    $headers = array(
        'Content-Type: application/json',
        'Accept: application/json',
                'X-API-KEY: ' . $backend_apiKey

        );
    $url = "https:backend-laravel-peli.onrender.com/api/CcUser/CreateOne";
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
            $activity['activity_completed'] = false; // Default value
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
            "module_completed" => false,
            "total_activities" => $activities_with_completion // Use updated activities array
        );
    }

    // Sort modules using custom sorting function
    usort($modules, 'custom_module_sort');

    // Construct the Skills array
    $skills = array();
    for ($i = 1; $i <= 20; $i++) {
        $skill_name = 'skill' . $i;
        $skills[] = array(
            $skill_name => array(
                'sk1' => false,
                'sk2' => false,
                'sk3' => false,
                'sk4' => false,
                'sk5' => false
            )
        );
    }

    // Data to be inserted
    $collection = 'CC_Collection';
    $database = 'School_Database';
    $data_source = 'Cluster0';
    $user_id = $student['student_id']; // The ID you want to assign
    $display_name = $student['student_name'];

    $postData = array(
        "student_name" => $display_name,
        "student_id" => $user_id,
        "student_current_course" => $student['current_course'],
        "student_codelab" => $student['student_codelab'],
        "Modules" => $modules,
        "Skills" => $skills,
        "course_completed" => false
    );

     $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($postData)
    ]);

     $createResponse = curl_exec($ch);

     
    if (curl_errno($ch)) {
        error_log("Error creating user {$user_id}: " . curl_error($ch));
    } else {
        // Parse creation response
        $createData = json_decode($createResponse, true);
        
        if (json_last_error() === JSON_ERROR_NONE) {
            // Check if creation was successful based on response content
            if (isset($createData['success']) && $createData['success']) {
                error_log("User {$user_id} created successfully");
            } elseif (isset($createData['data']['student_id'])) {
                error_log("User {$user_id} created successfully");
            } elseif (isset($createData['id']) || isset($createData['student_id'])) {
                error_log("User {$user_id} created successfully");
            } else {
                error_log("User {$user_id} creation response: " . $createResponse);
            }
        } else {
            error_log("User {$user_id} creation response (non-JSON): " . $createResponse);
        }
    }

    curl_close($ch);
}


