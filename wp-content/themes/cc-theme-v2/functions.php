<?php

function check_student_validity() {
    // Don't run for admin, login page, or non-logged-in users
    if (is_admin() || !is_user_logged_in()) return;
    
    // Avoid redirect loop on validity page
    if (is_page('validity') || strpos($_SERVER['REQUEST_URI'], 'validity') !== false) return;

    global $wpdb;

    $table_name = $wpdb->prefix . 'student_meta';
    $user_id = get_current_user_id();
    $query = $wpdb->prepare("SELECT student_validity FROM $table_name WHERE student_id = %d", $user_id);
    $result = $wpdb->get_var($query);

    if (!empty($result)) {
        $validity_timestamp = strtotime($result);
        $current_date_timestamp = strtotime(date('Y-m-d'));

        if ($validity_timestamp !== false && $validity_timestamp < $current_date_timestamp) {
            wp_redirect(home_url('/validity/'));
            exit;
        }
    }
}
add_action('template_redirect', 'check_student_validity');

//disable wp adminbar
add_filter('show_admin_bar', '__return_false');
add_action('set_logged_in_cookie', function ($logged_in_cookie, $expire, $expiration, $user_id, $scheme) {
    setcookie(
        LOGGED_IN_COOKIE,
        $logged_in_cookie,
        [
            'expires'  => $expire,
            'path'     => COOKIEPATH,
            'domain'   => COOKIE_DOMAIN,
            'secure'   => true,            
            'httponly' => true,            
            'samesite' => 'None',         
        ]
    );
}, 10, 5);
$config = parse_ini_file('config.ini', true);
$apiKey = $config['database']['apiKey'];
$backend_apiKey = $config['database']['MY_BACKEND_API_KEY'];


// function redirect_non_logged_in_users() {
//     if (is_page('login') || is_page('register') || is_page('password-reset')) {
//         return;
//     }
    
//     if (is_admin() || wp_doing_ajax()) {
//         return;
//     }
    
//     // Check if user is not logged in
//     if (!is_user_logged_in()) {
//         $current_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
        
//         $login_page = get_page_by_path('login');
        
//         if ($login_page) {
//             wp_redirect(get_permalink($login_page->ID) . '?redirect_to=' . urlencode($current_url));
//         } else {
//             wp_redirect(wp_login_url($current_url));
//         }
//         exit;
//     }
// }

function redirect_non_logged_in_users() {
    if (is_page('login')) {
        return;
    }
    
    if (!is_user_logged_in()) {
        $current_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
        
        $login_page = get_page_by_path('login');
        
        if ($login_page) {
            wp_redirect(get_permalink($login_page->ID) . '?redirect_to=' . urlencode($current_url));
        } else {
            $current_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            wp_redirect(home_url('/login/?redirect_to=' . urlencode($current_url)));
        }
        exit;
    }
}

add_action('template_redirect', 'redirect_non_logged_in_users', 20);


//enqueue font_awesome icons
function enqueue_font_awesome() {
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css', array(), '5.15.4');
}
add_action('wp_enqueue_scripts', 'enqueue_font_awesome');

function my_custom_enqueue_scripts() {

    $current_user = wp_get_current_user();

    $user_role = (array)$current_user->roles;

    if (is_front_page()) {
        wp_enqueue_script('custom-script', get_template_directory_uri() . '/js/index.js', array(), '1.0.63', true);
        wp_localize_script('custom-script','site_url',array(
            'home_url'=>esc_url(home_url('/')),
            'student_id' => get_current_user_id(),
            'user_role' => !empty($user_role)? $user_role[0] : 'guest'
        ));    }
        // wp_enqueue_script('name', get_template_directory_uri() . '/js/name.js', array(), '1.0.2', true);
}
add_action('wp_enqueue_scripts', 'my_custom_enqueue_scripts');
//enqueue global styles
function enqueue_global_styles(){
    wp_enqueue_script('custom-logout-script', get_template_directory_uri() . '/js/logout.js', array(), null, true);
	wp_localize_script('custom-logout-script','site_url',array(
		'home_url'=>esc_url(home_url('/'))
	));
   
    // Enqueue styles.css for index page, courses and skills page
    if (is_front_page() ||  strpos($_SERVER['REQUEST_URI'], 'courses') == true ||strpos($_SERVER['REQUEST_URI'], 'skills') == true ||strpos($_SERVER['REQUEST_URI'], 'practice') == true||strpos($_SERVER['REQUEST_URI'], 'projects-page') == true) {
        // wp_enqueue_script('name', get_template_directory_uri() . '/js/name.js', array(), '1.0', true);
        wp_enqueue_style('styles', get_template_directory_uri() . '/css/styles.css', array(), '1.0.2');
        wp_enqueue_style('hash', get_template_directory_uri(). '/css/hash.css');
    } 

    // Enqueue javascript for index page
    // if(is_front_page()){
    //     wp_enqueue_script('custom-script', get_template_directory_uri() . '/js/index.js', array(), '1.0', true);
    //     wp_localize_script('custom-script','site_url',array(
    //         'home_url'=>esc_url(home_url('/'))
    //     ));
    // }


    if (strpos($_SERVER['REQUEST_URI'], 'assessment') !== false) {
        // Enqueue assessment CSS
        wp_enqueue_style('cc-hash-assessment', get_template_directory_uri() . '/css/cc-hash-assessment.css', array(), '1.0.3');
        wp_enqueue_style('cc-assessment', get_template_directory_uri() . '/css/cc-assessment.css', array(), '1.0.4');


    }
    
        if (strpos($_SERVER['REQUEST_URI'], 'lesson') !== false) {
        // Enqueue cc-lesson.css
        wp_enqueue_style('cc-lesson', get_template_directory_uri() . '/css/cc-lessons.css',array(), '1.0.5');
        wp_enqueue_style('cc-hash', get_template_directory_uri(). '/css/cc-hash.css');
    }

    if (strpos($_SERVER['REQUEST_URI'], 'skills-page') !== false) {
        // Enqueue cc-lesson.css
        wp_enqueue_style('skills-page', get_template_directory_uri() . '/css/skills-page.css');
        wp_dequeue_style('styles');
    }

    // if (strpos($_SERVER['REQUEST_URI'], 'skills') !== false) {
    //      wp_enqueue_script('custom-script', get_template_directory_uri() . '/js/index.js', array(), '1.0.54', true);
    //     wp_localize_script('custom-script','site_url',array(
    //         'home_url'=>esc_url(home_url('/')),
    //         'user_role' => !empty($user_role)? $user_role[0] : 'guest'
    //     )); 
    // }

    if (strpos($_SERVER['REQUEST_URI'], 'project') !== false) {
        // Enqueue cc-lesson.css
        wp_enqueue_style('hash', get_template_directory_uri(). '/css/hash.css');
        wp_enqueue_style('projects-page', get_template_directory_uri() . '/css/projects-page.css',array(), '1.0.3');
        wp_dequeue_style('styles');
        wp_enqueue_style('cc-project', get_template_directory_uri() . '/css/cc-project.css');

    }
    
    if (strpos($_SERVER['REQUEST_URI'], 'practice') !== false) {
        // Enqueue cc-lesson.css
        wp_enqueue_style('hash', get_template_directory_uri(). '/css/hash.css');
        wp_enqueue_style('practice', get_template_directory_uri() . '/css/practice.css', array(), '1.0.1');
        wp_dequeue_style('styles');
    }

      if (strpos($_SERVER['REQUEST_URI'], 'validity') !== false) {
        // Enqueue validity page's css
        wp_enqueue_style('validity-hash', get_template_directory_uri() . '/css/validity-hash.css');
        wp_enqueue_style('validity-styles', get_template_directory_uri() . '/css/validity-styles.css');
    }

       if (strpos($_SERVER['REQUEST_URI'], 'invalid') !== false) {
        // Enqueue validity page's css
        wp_enqueue_style('validity-hash', get_template_directory_uri() . '/css/validity-hash.css');
        wp_enqueue_style('validity-styles', get_template_directory_uri() . '/css/validity-styles.css');
    }
}
add_action('wp_enqueue_scripts', 'enqueue_global_styles');

// Enqueue styles and scripts
function enqueue_template_style() {
    // Check if we are in the courses template part
    if (is_page_template('template-parts/courses.php')|| is_page_template('template-parts/practicePage.php')) {
        // Enqueue the style
        wp_enqueue_style('slider', get_template_directory_uri() . '/css/slider.css', array(), '1.0.2', 'all');
        wp_dequeue_script('custom-script');
        wp_enqueue_style('nav', get_template_directory_uri() . '/css/nav.css', array(), '1.0.1', 'all');


        }

    // Check if we are in the skills template part
    if (is_page_template('template-parts/skills.php')) {
        // Enqueue the style
        wp_enqueue_style('skills', get_template_directory_uri() . '/css/skills.css', array(), '1.0', 'all');
    }

    if (is_page_template('template-parts/practicePage.php')) {
        // Enqueue the style
        wp_enqueue_style('slider', get_template_directory_uri() . '/css/slider.css', array(), '1.0', 'all');

        wp_dequeue_script('custom-script');


    }
}

// Hook into the wp_enqueue_scripts action
add_action('wp_enqueue_scripts', 'enqueue_template_style');

// Creating custom api routes
add_action('rest_api_init', function () {
    register_rest_route('/v1', '/courses', array(
        'methods' => 'GET',
        'callback' => 'get_course_by_id',
    ));
});

add_action('rest_api_init', function () {
    register_rest_route('/v1', '/practice', array(
        'methods' => 'GET',
        'callback' => 'get_practice_by_id',
    ));
});

add_action('rest_api_init', function () {
    register_rest_route('/v1', '/skills', array(
        'methods' => 'GET',
        'callback' => 'get_skills_by_id',
    ));
});

add_action('rest_api_init', function () {
    register_rest_route('/v1', '/project', array(
        'methods' => 'GET',
        'callback' => 'get_project_by_id',
    ));
});


function get_course_by_id($request) {
    global $wpdb;

    // Get the module code parameter from the request

    
    // Prepare the SQL query
    $query = $wpdb->prepare("SELECT * FROM {$wpdb->prefix}module ");
    
    // Execute the query
    $modules = $wpdb->get_results($query, OBJECT);
    
    // If modules are found, return them in the response
    if ($modules) {
        $response = new WP_REST_Response($modules);
    } else {
        // If modules are not found, return an error response
        $response = new WP_Error('modules_not_found', 'Modules not found', array('status' => 404));
    }
    
    return $response;
    
    
}

function get_practice_by_id($request) {
    global $wpdb;

    // Get the module code parameter from the request

    
    // Prepare the SQL query
    $query = $wpdb->prepare("SELECT * FROM {$wpdb->prefix}practice ");
    
    // Execute the query
    $modules = $wpdb->get_results($query, OBJECT);
    
    // If modules are found, return them in the response
    if ($modules) {
        $response = new WP_REST_Response($modules);
    } else {
        // If modules are not found, return an error response
        $response = new WP_Error('modules_not_found', 'Modules not found', array('status' => 404));
    }
    
    return $response;
    
    
}

function get_skills_by_id($request) {
    global $wpdb;

    // Get the module code parameter from the request

    
    // Prepare the SQL query
    $query = $wpdb->prepare("SELECT * FROM {$wpdb->prefix}skill ");
    
    // Execute the query
    $modules = $wpdb->get_results($query, OBJECT);
    
    // If modules are found, return them in the response
    if ($modules) {
        $response = new WP_REST_Response($modules);
    } else {
        // If modules are not found, return an error response
        $response = new WP_Error('modules_not_found', 'Modules not found', array('status' => 404));
    }
    
    return $response;
    
    
}


function get_project_by_id($request) {
    global $wpdb;

    // Get the module code parameter from the request

    
    // Prepare the SQL query
    $query = $wpdb->prepare("SELECT * FROM {$wpdb->prefix}project ");
    
    // Execute the query
    $modules = $wpdb->get_results($query, OBJECT);
    
    // If modules are found, return them in the response
    if ($modules) {
        $response = new WP_REST_Response($modules);
    } else {
        // If modules are not found, return an error response
        $response = new WP_Error('modules_not_found', 'Modules not found', array('status' => 404));
    }
    
    return $response;
    
    
}

// Creating custom api routes
add_action('rest_api_init', function () {
    register_rest_route('/v1', '/overview', array(
        'methods' => 'GET',
        'callback' => 'get_overview',
    ));
});

function get_overview($request) {
    global $wpdb;

    // Get the module code parameter from the request

    
    // Prepare the SQL query
    $query = $wpdb->prepare("SELECT * FROM {$wpdb->prefix}overview ");
    
    // Execute the query
    $modules = $wpdb->get_results($query, OBJECT);
    
    // If modules are found, return them in the response
    if ($modules) {
        $response = new WP_REST_Response($modules);
    } else {
        // If modules are not found, return an error response
        $response = new WP_Error('modules_not_found', 'Modules not found', array('status' => 404));
    }
    
    return $response;
    
    
}

function cc_assessment_template($template) {
    if (is_singular('assessment')) {
        $template_name = 'cc-assessment.php';

        // Check if the template file exists
        if (file_exists(get_stylesheet_directory() . '/' . $template_name)) {
            // If it exists, use it
            $template = get_stylesheet_directory() . '/' . $template_name;
        }
    }

    return $template;
}


add_filter('template_include', 'cc_assessment_template');

function cc_lesson_template($template) {
    if (is_singular('lesson')) {
        $template_name = 'cc-lesson.php';

        // Check if the template file exists
        if (file_exists(get_stylesheet_directory() . '/' . $template_name)) {
            // If it exists, use it
            $template = get_stylesheet_directory() . '/' . $template_name;
        }
    }

    return $template;
}


add_filter('template_include', 'cc_lesson_template');

function cc_practice_template($template) {
    if (is_singular('practice')) {
        $template_name = 'cc-practice.php';

        // Check if the template file exists
        if (file_exists(get_stylesheet_directory() . '/' . $template_name)) {
            // If it exists, use it
            $template = get_stylesheet_directory() . '/' . $template_name;
        }
    }

    return $template;
}


add_filter('template_include', 'cc_practice_template');

function cc_project_template($template) {
    if (is_singular('project')) {
        $template_name = 'cc-project.php';

        // Check if the template file exists
        if (file_exists(get_stylesheet_directory() . '/' . $template_name)) {
            // If it exists, use it
            $template = get_stylesheet_directory() . '/' . $template_name;
        }
    }

    return $template;
}


add_filter('template_include', 'cc_project_template');

//add to live

add_action('rest_api_init',function(){
	register_rest_route('myplugin/v1','/localwp-endpoint',array(
		'methods' => 'GET',
		'callback' => 'handle_custom_endpoint'
	));
});

add_action('rest_api_init', function(){
	register_rest_route('myplugin/v1', '/localwp-endpoint', array(
		'methods' => 'POST',
		'callback' => 'handle_custom_post_endpoint'
	));
});

$current_user_id = get_current_user_id();
$current_user = wp_get_current_user();
$user_role = $current_user->roles; 


function handle_custom_endpoint($request){
	global $current_user_id,$user_role, $apiKey,$backend_apiKey; 
	$current_user = wp_get_current_user();

	if (!$current_user || is_wp_error($current_user)) {
		return new WP_Error('no_current_user', 'Unable to retrieve current user information.');
	}


	// Determine the filter based on the user role
	$filter = array();
	if (in_array('student', $user_role)) {
		$filter = array('student_id' => $current_user_id);
	} elseif (in_array('teacher', $user_role)) {
		$filter = array('teacher_id' => $current_user_id);
	} else {
		return new WP_Error('invalid_user_role', 'User role is neither student nor teacher.');
	}

	// Fetch data from the external API
    $url = "https://backend-laravel-peli.onrender.com/api/CcUser/{$current_user_id}";
	$headers = array(
		'Content-Type: application/json',
		'Accept: application/json',
        'X-API-KEY: ' . $backend_apiKey
	);

	$ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $headers
    ]);

	$response = curl_exec($ch);

	// Check if the request was successful
	$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);

    	if($curl_error){
		return new WP_REST_Response(array('error'=>'Connection Failed: ' . $curl_error), 500);
	}

	if ($httpCode == 200) {
		$response = json_decode($response, true);
		return new WP_REST_Response($response, 200);
	} else {
		return new WP_REST_Response('Error: ' . $httpCode, $httpCode);
	}
}

// function handle_custom_post_endpoint($request){
//     global $current_user_id,$user_role,$backend_apiKey;

//     $student_id = $request->get_json_params()['student_id'];

//     $url = "http://backend.test/api/CcUser/{$student_id}";

// 	$headers = array(
// 		'Content-Type: application/json',
// 		'Accept: application/json',
//         'X-API-KEY: ' . $backend_apiKey
// 	);
//    if (in_array('student', $user_role)) {
// 		$filter_condition = array( 'student_id'=> $request->get_json_params()['student_id']); //replace 65 with $request->get_json_params()['student_id']
// 	} elseif (in_array('teacher', $user_role)) {
// 	    $filter_condition = array( 'teacher_id'=> $request->get_json_params()['teacher_id']); //replace 65 with $request->get_json_params()['student_id']
//     }

//     $data = $request->get_json_params();
// 	unset($data['_id']); 
// 	$jsonData = json_encode($data);

// 	$ch = curl_init($url);

//     curl_setopt_array($ch,[
//         CURLOPT_CUSTOMREQUEST => "PATCH",
//         CURLOPT_HEADER => $headers,
//         CURLOPT_POSTFIELDS => $jsonData,
//         CURLOPT_RETURNTRANSFER => true
//     ]);

// 	$response = curl_exec($ch);
//     $curl_error = curl_error($ch);

// 	// Check for errors
// 	if ($curl_error) {
// 		return new WP_REST_Response('Error: ' . curl_error($ch), 500);
// 	}

// 	// Close cURL
// 	curl_close($ch);

// 	// Return the response
// 	return new WP_REST_Response($response, 200);
// }


function handle_custom_post_endpoint($request){
	
	global $current_user_id, $backend_apiKey;

	$student_id = $request->get_json_params()['student_id'];
	$url = "https://backend-laravel-peli.onrender.com/api/CcUser/{$student_id}";

	$headers = array(
		'Content-Type: application/json',
		'Accept: application/json',
		'X-API-KEY: ' . $backend_apiKey
	);

    error_log("handle_custom_post_endpoint called with student_id: " . $student_id);

	$data = $request->get_json_params();
	unset($data['_id']); 
	$jsonData = json_encode($data);

    error_log("Sending payload to Laravel: " . print_r($data, true));
    error_log("URL: " . $url);

	$ch = curl_init($url);
	curl_setopt_array($ch, [
		CURLOPT_HTTPHEADER => $headers,
		CURLOPT_CUSTOMREQUEST => "PATCH",
		CURLOPT_POSTFIELDS => $jsonData,
		CURLOPT_RETURNTRANSFER => true
	]);

	$response = curl_exec($ch);

	if(curl_errno($ch)){
		return new WP_REST_Response('Error: '. curl_error($ch), 500);
	}

	curl_close($ch);
	return new WP_REST_Response($response,200);
}

function restrict_wp_admin_access() {
if (is_user_logged_in()) {
$user = wp_get_current_user();
if (in_array('administrator', (array) $user->roles)) {
// Allow administrators to access wp-admin
return;
} else {
// Redirect other users to the homepage or a custom error page
wp_redirect(home_url());
exit;
}
} else {
// Redirect non-logged-in users to the login page
wp_redirect(wp_login_url());
exit;
}
}
add_action('admin_init', 'restrict_wp_admin_access');

add_action('rest_api_init', function () {
    register_rest_route('myplugin/v1', '/track3/progress', [
        'methods'             => 'GET',
        'callback'            => 'track3_get_progress',
        'permission_callback' => '__return_true',
    ]);
    register_rest_route('myplugin/v1', '/track3/open-activity', [
        'methods'             => 'POST',
        'callback'            => 'track3_open_activity',
        'permission_callback' => '__return_true',
    ]);
    register_rest_route('myplugin/v1', '/track3/complete-activity', [
        'methods'             => 'POST',
        'callback'            => 'track3_complete_activity',
        'permission_callback' => '__return_true',
    ]);
});

function track3_get_progress(WP_REST_Request $request) {
    global $wpdb;
    $student_id  = intval($request->get_param('student_id'));
    $module_code = sanitize_text_field($request->get_param('module_code'));
    error_log('FETCH STUDENT ID: ' . $student_id);
    error_log('FETCH MODULE CODE: ' . $module_code);
    $module = $wpdb->get_row($wpdb->prepare(
        "SELECT module_id FROM {$wpdb->prefix}overview WHERE module_code = %s",
        $module_code
    ));
    if (!$module) return new WP_Error('not_found', 'Module not found', ['status' => 404]);
    error_log('TRACK3 MODULE ID: ' . $module->module_id);
    $completed = $wpdb->get_col($wpdb->prepare("
        SELECT sa.activity_id
        FROM {$wpdb->prefix}student_activity sa
        INNER JOIN {$wpdb->prefix}module m
            ON sa.activity_id = m.activity_id
        WHERE sa.student_id = %d
        AND m.module_code = %s
        AND sa.status = 'completed'
    ",
    $student_id,
    $module_code
    ));

    $module_completed = (bool) $wpdb->get_var($wpdb->prepare(
        "SELECT id FROM {$wpdb->prefix}student_module WHERE student_id = %d AND module_id = %d",
        $student_id, $module->module_id
    ));
    error_log(print_r($completed, true));
    return rest_ensure_response([
        'completed_activity_ids' => array_map('strval', $completed),
        'module_completed'       => $module_completed,
    ]);
}

function track3_open_activity(WP_REST_Request $request) {
    global $wpdb;
    $student_id  = intval($request->get_param('student_id'));
    $activity_id = intval($request->get_param('activity_id'));

    $mod = $wpdb->get_row($wpdb->prepare(
        "SELECT module_id FROM {$wpdb->prefix}module WHERE activity_id = %d",
        $activity_id
    ));
    if (!$mod) return new WP_Error('not_found', 'Activity not found', ['status' => 404]);

    $existing = $wpdb->get_var($wpdb->prepare(
        "SELECT id FROM {$wpdb->prefix}student_activity WHERE student_id = %d AND activity_id = %d",
        $student_id, $activity_id
    ));

    if (!$existing) {
        $wpdb->insert("{$wpdb->prefix}student_activity", [
            'student_id'   => $student_id,
            'activity_id'  => $activity_id,
            'module_id'    => $mod->module_id,
            'status'       => 'pending',
            'completed_on' => current_time('mysql'),
        ]);
    }

    return rest_ensure_response(['success' => true]);
}

function track3_complete_activity(WP_REST_Request $request) {
    global $wpdb;
    $student_id  = intval($request->get_param('student_id'));
    $activity_id = intval($request->get_param('activity_id'));
    error_log('INSERT STUDENT ID: ' . $student_id);
    error_log('INSERT ACTIVITY ID: ' . $activity_id);
    error_log('INSERT MODULE ID: will resolve after mod lookup');
    $mod = $wpdb->get_row($wpdb->prepare(
        "SELECT module_id, module_code FROM {$wpdb->prefix}module WHERE activity_id = %d",
        $activity_id
    ));
    if (!$mod) return new WP_Error('not_found', 'Activity not found', ['status' => 404]);

    $existing = $wpdb->get_var($wpdb->prepare(
        "SELECT id
        FROM {$wpdb->prefix}student_activity
        WHERE student_id = %d
        AND activity_id = %d",
        $student_id,
        $activity_id
    ));

    if ($existing) {

        $wpdb->update(
            "{$wpdb->prefix}student_activity",
            [
                'status' => 'completed',
                'completed_on' => current_time('mysql')
            ],
            [
                'student_id' => $student_id,
                'activity_id' => $activity_id
            ]
        );

    } else {

        $wpdb->insert(
            "{$wpdb->prefix}student_activity",
            [
                'student_id'   => $student_id,
                'activity_id'  => $activity_id,
                'module_id'    => $mod->module_id,
                'status'       => 'completed',
                'completed_on' => current_time('mysql')
            ]
        );
    }

    $total = (int) $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM {$wpdb->prefix}module WHERE module_id = %d AND activity_name NOT LIKE '%%placeholder%%'",
        $mod->module_id
    ));
    $done = (int) $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM {$wpdb->prefix}student_activity WHERE student_id = %d AND module_id = %d AND status = 'completed'",
        $student_id, $mod->module_id
    ));

    $module_completed = ($total > 0 && $done >= $total);

    if ($module_completed) {
        $wpdb->query($wpdb->prepare(
            "INSERT IGNORE INTO {$wpdb->prefix}student_module
             (student_id, module_id, module_code, status, completed_on)
             VALUES (%d, %d, %s, 'completed', %s)",
            $student_id, $mod->module_id, $mod->module_code, current_time('mysql')
        ));
    }

    return rest_ensure_response([
        'success'          => true,
        'module_completed' => $module_completed,
    ]);
}

function my_custom_username_script() {
    $current_user = wp_get_current_user();
    $username = $current_user->exists() ? $current_user->display_name : 'Guest';
    ?>
    <script>
    var username = <?php echo json_encode($username); ?>;
    console.log("Username:", username);
    console.log("script check");
    </script>
    <?php
}
add_action('wp_footer', 'my_custom_username_script');

function add_gtag_script() {
    ?>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-L61BBH5M4C"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-L61BBH5M4C');
</script>



    <?php
}
add_action('wp_head', 'add_gtag_script');
