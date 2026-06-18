<?php
/*
Plugin Name: Creative Coding
Description: Hash Engine for Creative Coding.
Version: 1.0
Author: HashHackCode
*/

include plugin_dir_path(__FILE__) . 'includes/shortcodes.php';

function enqueue_creative_coding_styles() {
    wp_enqueue_style('creative-coding', plugin_dir_url(__FILE__) . 'creative-coding.css', array(), '1.0.0');
}
add_action('admin_enqueue_scripts', 'enqueue_creative_coding_styles');

// Register custom post type Modules, Lessons, Assessments,Practice, Projects and Skills
function register_custom_posts() {
    $post_types = array(
        'Modules' => 'module',
        'Lessons' => 'lesson',
        'Assessments' => 'assessment',
        'Practice' => 'practice',
        'Projects' => 'project',
        'Skills' => 'skill'
    );

    foreach ($post_types as $name => $slug) {
        $args = array(
            'public' => true,
            'label'  => $name,
            'supports' => array('title', 'editor', 'thumbnail'),
            'show_in_menu' => 'creative-coding',
            'rewrite' => false, // Disable the default rewrite rules
        );
        register_post_type($slug, $args);
    }
}
add_action('init', 'register_custom_posts');

// Add a custom rewrite rule
function add_custom_rewrite_rule() {
    foreach (array('module', 'lesson', 'assessment', 'practice', 'project', 'skill') as $slug) {
        add_rewrite_rule("^$slug/([0-9]+)/?", 'index.php?post_type=' . $slug . '&p=$matches[1]', 'top');
    }
}
add_action('init', 'add_custom_rewrite_rule');

// Change the post link to use the post ID
function custom_post_type_link($post_link, $post) {
    if (in_array($post->post_type, array('module', 'lesson', 'assessment', 'practice', 'project', 'skill'))) {
        return home_url($post->post_type . '/' . $post->ID . '/');
    } else {
        return $post_link;
    }
}
add_filter('post_type_link', 'custom_post_type_link', 10, 2);

function enqueue_admin_scripts() {
    wp_enqueue_script('my-admin-script', plugins_url('js/admin.js', __FILE__), array('jquery', 'jquery-ui-sortable'), '1.0.0', true);

    wp_localize_script('my-admin-script', 'el_script_vars', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('el_save_count_meta_box_data')
    ));
    // Localize the script with new data
    $script_data_array = array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'security' => wp_create_nonce('el_update_worksheet_order_nonce'),
        'add_slot_security' => wp_create_nonce('el_add_new_worksheet_slot'),
        'add_question_security' => wp_create_nonce('el_add_new_question'),
        'post_id' => get_the_ID(),
    );
    wp_localize_script('my-admin-script', 'my_script_data', $script_data_array);
}
add_action('admin_enqueue_scripts', 'enqueue_admin_scripts');

// function el_add_settings_page() {
//     add_options_page(
//         'Early Logic Settings',
//         'Early Logic',
//         'manage_options',
//         'creative-coding-settings',
//         'el_settings_page_html'
//     );
// }

// Add admin menu
function el_add_admin_menu() {
    add_menu_page(
        'Creative Coding', // page title
        'Creative Coding', // menu title
        'manage_options', // capability
        'creative-coding', // menu slug
        'cc_admin_page_content', // function that outputs content of the page
        'dashicons-welcome-learn-more', // icon url
        3 // position
    );
    add_submenu_page(
        'creative-coding', // Parent slug
        'Fetch Students', // Page title
        'Fetch Students', // Menu title
        'manage_options', // Capability
        'fetch-students', // Menu slug
        'user_function' // Callback function
    );
    add_submenu_page(
        'creative-coding', // Parent slug
        'Fetch Teachers', // Page title
        'Fetch Teachers', // Menu title
        'manage_options', // Capability
        'fetch-reachers', // Menu slug
        'teacher_function' // Callback function
    );
}
add_action('admin_menu', 'el_add_admin_menu');

// Output content of the admin page
function cc_admin_page_content() {
    echo '<h1>Hash Engine - Creative Coding</h1>';
    // Add more content or include a PHP file that contains the page content
    
}

// Output content of the submenu page
function el_admin_submenu_page_content() {
    echo '<h1>Hash Engine - Creative Coding</h1>';
    // Add more content or include a PHP file that contains the page content
}

function add_custom_user_roles() {
    
    add_role('student', 'Student', array('read' => true));
    add_role('teacher', 'Teacher', array('read' => true));
    // add_role('school', 'School', array('read' => true));
}
register_activation_hook(__FILE__, 'add_custom_user_roles');


// Enqueue CodeMirror assets
function enqueue_codemirror_assets() {
    wp_enqueue_code_editor(array('type' => 'text/html'));
    wp_enqueue_style('wp-codemirror');
}
add_action('admin_enqueue_scripts', 'enqueue_codemirror_assets');

function enqueue_codemirror_styles() {
    wp_enqueue_style('codemirror-theme-darcula', plugins_url('assets/solarized.css', __FILE__));
}
add_action('admin_enqueue_scripts', 'enqueue_codemirror_styles');

require_once plugin_dir_path(__FILE__) . 'module.php';
require_once plugin_dir_path(__FILE__) . 'lesson.php';
require_once plugin_dir_path(__FILE__) . 'assessment.php';
require_once plugin_dir_path(__FILE__) . 'practice.php';
require_once plugin_dir_path(__FILE__) . 'project.php';
require_once plugin_dir_path(__FILE__) . 'skill.php';

// Include files for creating tables and user-related functions
require_once(plugin_dir_path(__FILE__) . 'includes/tables.php');
require_once(plugin_dir_path(__FILE__) . 'includes/user-functions.php');
require_once(plugin_dir_path(__FILE__) . 'includes/teacher-functions.php');

// Activate hook
register_activation_hook(__FILE__, 'create_custom_tables');

// // User registration hook
// add_action('user_register', 'add_user_meta_fields');

// // Profile update hook
// add_action('profile_update', 'update_user_meta_fields');


?>