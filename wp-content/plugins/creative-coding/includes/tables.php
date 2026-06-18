<?php
function create_custom_tables() {
    global $wpdb;

    $charset_collate = $wpdb->get_charset_collate();

    $overview_table_name = $wpdb->prefix . 'overview';
    $module_table_name = $wpdb->prefix . 'module';
    $project_table_name = $wpdb->prefix . 'project';
    $skill_table_name = $wpdb->prefix . 'skill';
    $activity_table_name = $wpdb->prefix . 'activity';
    $practice_table_name = $wpdb->prefix . 'practice';
    $student_meta_table_name = $wpdb->prefix . 'student_meta';
    $teacher_meta_table_name = $wpdb->prefix . 'teacher_meta';

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');

    // Overview Table
    $sql = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}overview (
        module_id mediumint(9) NOT NULL,
        module_name varchar(255) NOT NULL,
        module_code varchar(255) NOT NULL,
        total_activities mediumint(9) NOT NULL,
        PRIMARY KEY  (module_id)
    ) $charset_collate;";
    dbDelta($sql);

    // Module Table
    $sql = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}module (
        activity_id mediumint(9) NOT NULL,
        activity_type varchar(255) NOT NULL,
        activity_name varchar(255) NOT NULL,
        slot_number mediumint(9) NOT NULL,
        module_id mediumint(9) NOT NULL,
        module_code varchar(255) NOT NULL,
        PRIMARY KEY  (activity_id)
    ) $charset_collate;";
    dbDelta($sql);

    // Practice Table
    $sql = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}practice (
        practice_id mediumint(9) NOT NULL,
        practice_name varchar(255) NOT NULL,
        activity_id mediumint(9) NOT NULL,
        PRIMARY KEY  (practice_id)
    ) $charset_collate;";
    dbDelta($sql);

    // Project Table
    $sql = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}project (
        project_id mediumint(9) NOT NULL,
        project_level varchar(255) NOT NULL,
        activity_id mediumint(9) NOT NULL,
        module_code varchar(255) NOT NULL,
        PRIMARY KEY  (project_id)
    ) $charset_collate;";
    dbDelta($sql);

    // Skill Table
    $sql = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}skill (
        skill_id mediumint(9) NOT NULL,
        skill_name varchar(255) NOT NULL,
        skill_code varchar(255) NOT NULL,
        skill_level varchar(255) NOT NULL,
        activity_id mediumint(9) NOT NULL,
        PRIMARY KEY  (skill_id)
    ) $charset_collate;";
    dbDelta($sql);
    
    // Activity Table
    $sql = "CREATE TABLE IF NOT EXISTS $activity_table_name (
        module_id mediumint(9) NOT NULL,
        activity_id mediumint(9) NOT NULL,
        activity_name varchar(255) NOT NULL,
        activity_type varchar(255) NOT NULL, 
        PRIMARY KEY  (activity_id)
    ) $charset_collate;";
    dbDelta($sql);

    // Create student_meta table
    $sql = "CREATE TABLE IF NOT EXISTS $student_meta_table_name (
        student_id mediumint(9) NOT NULL,
        student_validity datetime NOT NULL,
        student_codelab varchar(255) NOT NULL,
        created_on DATETIME NOT NULL,
        updated_on DATETIME NOT NULL,
        PRIMARY KEY  (student_id)
    ) $charset_collate;";
    dbDelta($sql);

    $sql = "CREATE TABLE IF NOT EXISTS $teacher_meta_table_name (
        teacher_id mediumint(9) NOT NULL,
        teacher_validity datetime NOT NULL,
        teacher_codelab varchar(255) NOT NULL,
        created_on DATETIME NOT NULL,
        updated_on DATETIME NOT NULL,
        PRIMARY KEY  (teacher_id)
    ) $charset_collate;";
    dbDelta($sql);
    
    // Student Activity Progress Table
    $sql = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}student_activity (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        student_id mediumint(9) NOT NULL,
        activity_id mediumint(9) NOT NULL,
        module_id mediumint(9) NOT NULL,
        status varchar(20) NOT NULL DEFAULT 'completed',
        completed_on datetime NOT NULL,
        PRIMARY KEY (id),
        UNIQUE KEY student_activity (student_id, activity_id)
    ) $charset_collate;";
    dbDelta($sql);

    // Student Module Completion Table
    $sql = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}student_module (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        student_id mediumint(9) NOT NULL,
        module_id mediumint(9) NOT NULL,
        module_code varchar(255) NOT NULL,
        status varchar(20) NOT NULL DEFAULT 'completed',
        completed_on datetime NOT NULL,
        PRIMARY KEY (id),
        UNIQUE KEY student_module (student_id, module_id)
    ) $charset_collate;";
    dbDelta($sql);
    if ($wpdb->last_error) {
        error_log("Error creating tables: " . $wpdb->last_error);
    }
}
?>