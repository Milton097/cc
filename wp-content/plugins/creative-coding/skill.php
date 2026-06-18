<?php
function add_assessment_to_skill_meta_box() {
    add_meta_box(
        'assessment_to_skill', // Unique ID
        'Assessment', // Box title
        'assessment_to_skill_meta_box_html', // Content callback, must be of type callable
        'skill', // Post type
        'side' // Context
    );
}
add_action('add_meta_boxes', 'add_assessment_to_skill_meta_box');

function assessment_to_skill_meta_box_html($post) {
    // Get all assessments
    $assessments = get_posts(array(
        'post_type' => 'assessment',
        'posts_per_page' => -1,
        'orderby' => 'title',
        'order' => 'ASC',
        'fields' => 'ids' // Get only IDs to optimize the query
    ));

    // Get the current assessment associated with this skill
    $current_assessment = get_post_meta($post->ID, '_assessment_to_skill', true);

    echo '<label for="assessment_to_skill">Assessment:</label>';
    echo '<select id="assessment_to_skill" name="assessment_to_skill">';
    echo '<option value="">None</option>';

    foreach ($assessments as $assessment_id) {
        $assessment_title = get_the_title($assessment_id);
        echo '<option value="' . $assessment_id . '"' . selected($current_assessment, $assessment_id, false) . '>' . $assessment_title . '</option>';
    }

    echo '</select>';
}

function save_assessment_to_skill($post_id) {
    if (array_key_exists('assessment_to_skill', $_POST)) {
        update_post_meta(
            $post_id,
            '_assessment_to_skill',
            $_POST['assessment_to_skill']
        );
    }
    save_skill_to_custom_table($post_id);
}
add_action('save_post_skill', 'save_assessment_to_skill');
function add_skill_meta_box() {
    add_meta_box(
        'skill_meta_box', // Unique ID
        'Skill', // Box title
        'skill_meta_box_html', // Content callback, must be of type callable
        'skill', // Post type
        'side' // Context
    );
}
add_action('add_meta_boxes', 'add_skill_meta_box');

function skill_meta_box_html($post) {
    // Predefined skills
    $skills = array(
        'skill1' => 'Syntax',
        'skill2' => 'Tag',
        'skill3' => 'Nesting',
        'skill4' => 'Selector',
        'skill5' => 'Border & Shadow',
        'skill6' => 'Background',
        'skill7' => 'Layout and Spacing',
        'skill8' => 'Transform',
        'skill9' => 'Font',
        'skill10' => 'Image Filter',
        'skill11' => 'Animation',
        'skill12' => 'Conceptual Math',
        'skill13' => 'Algebra',
        'skill14' => 'Geometry',
        'skill15' => 'Pattern Recognition',
        'skill16' => 'Algorithic Thinking',
        'skill17' => 'Logical Reasoning',
        'skill18' => 'Visual Composition',
        'skill19' => 'Color Theory',
        'skill20' => 'Visual Storytelling'
    );

    // Get the current skill associated with this post
    $current_skill = get_post_meta($post->ID, '_skill_meta_box', true);

    echo '<label for="skill_meta_box">Skill:</label>';
    echo '<select id="skill_meta_box" name="skill_meta_box">';
    echo '<option value="">None</option>';

    foreach ($skills as $skill_value => $skill_name) {
        echo '<option value="' . $skill_value . '"' . selected($current_skill, $skill_value, false) . '>' . $skill_name . '</option>';
    }

    echo '</select>';
}

function save_skill_meta_box($post_id) {
    if (array_key_exists('skill_meta_box', $_POST)) {
        update_post_meta(
            $post_id,
            '_skill_meta_box',
            $_POST['skill_meta_box']
        );
    }

    save_skill_to_custom_table($post_id);
}
add_action('save_post_skill', 'save_skill_meta_box');

function add_skill_level_meta_box() {
    add_meta_box(
        'skill_level_meta_box', // Unique ID
        'Skill Level', // Box title
        'skill_level_meta_box_html', // Content callback, must be of type callable
        'skill', // Post type
        'side' // Context
    );
}
add_action('add_meta_boxes', 'add_skill_level_meta_box');

function skill_level_meta_box_html($post) {
    // Predefined skill levels
    $skill_levels = array(
        '1' => 'Functional',
        '2' => 'Competent',
        '3' => 'Advanced',
        '4' => 'Proficient',
        '5' => 'Expert',
    );

    // Get the current skill level associated with this post
    $current_skill_level = get_post_meta($post->ID, '_skill_level_meta_box', true);

    echo '<label for="skill_level_meta_box">Skill Level:</label>';
    echo '<select id="skill_level_meta_box" name="skill_level_meta_box">';
    echo '<option value="">None</option>';

    foreach ($skill_levels as $level_value => $level_name) {
        echo '<option value="' . $level_value . '"' . selected($current_skill_level, $level_value, false) . '>' . $level_name . '</option>';
    }

    echo '</select>';
}

function save_skill_level_meta_box($post_id) {
    if (array_key_exists('skill_level_meta_box', $_POST)) {
        update_post_meta(
            $post_id,
            '_skill_level_meta_box',
            $_POST['skill_level_meta_box']
        );
    }
    save_skill_to_custom_table($post_id);
}
add_action('save_post_skill', 'save_skill_level_meta_box');

function save_skill_to_custom_table($post_id) {
    global $wpdb;
    $skill_table_name = $wpdb->prefix . 'skill';

    // Get the skill details
    $skill_name = get_the_title($post_id);
    $skill_code = get_post_meta($post_id, '_skill_meta_box', true);
    $skill_level = get_post_meta($post_id, '_skill_level_meta_box', true);
    $activity_id = get_post_meta($post_id, '_assessment_to_skill', true);

    // Check if a row for the post exists in the wp_skill table
    $row_exists = $wpdb->get_row("SELECT * FROM $skill_table_name WHERE skill_id = $post_id");

    if ($row_exists) {
        // If a row exists, update it
        $wpdb->update(
            $skill_table_name,
            array(
                'skill_name' => $skill_name,
                'skill_code' => $skill_code,
                'skill_level' => $skill_level,
                'activity_id' => $activity_id
            ),
            array('skill_id' => $post_id),
            array('%s', '%s', '%s', '%d'),
            array('%d')
        );
    } else {
        // If no row exists, insert a new one
        $wpdb->insert(
            $skill_table_name,
            array(
                'skill_id' => $post_id,
                'skill_name' => $skill_name,
                'skill_code' => $skill_code,
                'skill_level' => $skill_level,
                'activity_id' => $activity_id
            ),
            array('%d', '%s', '%s', '%s', '%d')
        );
    }
}

?>