<?php

//disable wp adminbar
add_filter('show_admin_bar', '__return_false');

//enqueue font_awesome icons
function enqueue_font_awesome() {
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css', array(), '5.15.4');
}
add_action('wp_enqueue_scripts', 'enqueue_font_awesome');

function my_custom_enqueue_scripts() {
    if (is_front_page()) {
        wp_enqueue_script('custom-script', get_template_directory_uri() . '/js/index.js', array(), '1.04', true);
        wp_localize_script('custom-script','site_url',array(
            'home_url'=>esc_url(home_url('/'))
        ));    }
}
add_action('wp_enqueue_scripts', 'my_custom_enqueue_scripts');
//enqueue global styles
function enqueue_global_styles(){
    // Enqueue styles.css for index page, courses and skills page
    if (is_front_page() ||  strpos($_SERVER['REQUEST_URI'], 'courses') == true ||strpos($_SERVER['REQUEST_URI'], 'skills') == true ||strpos($_SERVER['REQUEST_URI'], 'practice') == true||strpos($_SERVER['REQUEST_URI'], 'projects-page') == true) {
        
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
        // Enqueue cc-assessment.css
        wp_enqueue_style('cc-hash-assessment', get_template_directory_uri() . '/css/cc-hash-assessment.css');
        wp_dequeue_script('custom-script');
        wp_enqueue_style('cc-assessment', get_template_directory_uri() . '/css/cc-assessment.css');
       
    }

        if (strpos($_SERVER['REQUEST_URI'], 'lesson') !== false) {
        // Enqueue cc-lesson.css
        wp_enqueue_style('cc-lesson', get_template_directory_uri() . '/css/cc-lessons.css', array(), '1.0.3');
        wp_enqueue_style('cc-hash', get_template_directory_uri(). '/css/cc-hash.css');
    }

    if (strpos($_SERVER['REQUEST_URI'], 'skills-page') !== false) {
        // Enqueue cc-lesson.css
        wp_enqueue_style('skills-page', get_template_directory_uri() . '/css/skills-page.css');
        wp_dequeue_style('styles');
    }

    if (strpos($_SERVER['REQUEST_URI'], 'skills') !== false) {
        // Enqueue cc-lesson.css
        wp_enqueue_style('skills-page', get_template_directory_uri() . '/css/skills-page.css');
        wp_dequeue_style('styles');
    }

    if (strpos($_SERVER['REQUEST_URI'], 'project') !== false) {
        // Enqueue cc-lesson.css
        wp_enqueue_style('hash', get_template_directory_uri(). '/css/hash.css');
        wp_enqueue_style('projects-page', get_template_directory_uri() . '/css/projects-page.css');
        wp_dequeue_style('styles');
    }

    if (strpos($_SERVER['REQUEST_URI'], 'practice') !== false) {
        // Enqueue cc-lesson.css
        wp_enqueue_style('hash', get_template_directory_uri(). '/css/hash.css');
        wp_enqueue_style('practice', get_template_directory_uri() . '/css/practice.css', array(), '1.0.1');
        wp_dequeue_style('styles');
    }

}
add_action('wp_enqueue_scripts', 'enqueue_global_styles');

// Enqueue styles and scripts
function enqueue_template_style() {
    // Check if we are in the courses template part
    if (is_page_template('template-parts/courses.php')|| is_page_template('template-parts/practicePage.php')) {
        // Enqueue the style
        wp_enqueue_style('slider', get_template_directory_uri() . '/css/slider.css', array(), '1.0', 'all');
        wp_enqueue_style('nav', get_template_directory_uri() . '/css/nav.css', array(), '1.0.1', 'all');
        wp_dequeue_script('custom-script');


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