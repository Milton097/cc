<?php
function add_module_to_assessment_meta_box() {
    add_meta_box(
        'module_to_assessment', // Unique ID
        'Module', // Box title
        'module_to_assessment_meta_box_html', // Content callback, must be of type callable
        'assessment', // Post type
        'side' // Context
    );
}
add_action('add_meta_boxes', 'add_module_to_assessment_meta_box');

function module_to_assessment_meta_box_html($post) {
    // Get all modules
    $modules = get_posts(array(
        'post_type' => 'module',
        'posts_per_page' => -1,
        'orderby' => 'title',
        'order' => 'ASC',
        'fields' => 'ids' // Get only IDs to optimize the query
    ));

    // Get the current module associated with this assessment
    $current_module = get_post_meta($post->ID, '_module_to_assessment', true);

    echo '<label for="module_to_assessment">Module:</label>';
    echo '<select id="module_to_assessment" name="module_to_assessment">';
    echo '<option value="">None</option>';

    foreach ($modules as $module_id) {
        $module_title = get_the_title($module_id);
        echo '<option value="' . $module_id . '"' . selected($current_module, $module_id, false) . '>' . $module_title . '</option>';
    }

    echo '</select>';
}

function save_module_to_assessment($post_id) {
    if (array_key_exists('module_to_assessment', $_POST)) {
        update_post_meta(
            $post_id,
            '_module_to_assessment',
            $_POST['module_to_assessment']
        );
    }
}
add_action('save_post_assessment', 'save_module_to_assessment');

// Register assessment questions metabox
function el_add_assessment_questions_metabox($post_type) {
    if ($post_type != 'assessment') {
        return;
    }

    add_meta_box(
        'el_assessment_questions', // ID
        'assessment questions', // Title
        'el_assessment_questions_metabox_callback', // Callback
        'assessment', // Screen
        'normal', // Context
        'high' // Priority
    );
}
add_action('add_meta_boxes', 'el_add_assessment_questions_metabox');

// Output the metabox content
function el_assessment_questions_metabox_callback($post) {
    // Check if the post type is 'assessment'
    if ($post->post_type != 'assessment') {
        error_log("el_assessment_questions_metabox_callback was called for post type: {$post->post_type}");
        return;
    }

    // Add a nonce field
    wp_nonce_field('el_save_assessment_questions_metabox_data', 'el_assessment_questions_metabox_nonce');

    // Retrieve the saved CSS and JS code
    $assessment_id = $post->ID;

    // Get the saved question
    $question = get_post_meta($post->ID, '_el_question', true);
    //$question_display = htmlspecialchars($question, ENT_QUOTES);
    echo '<div id="question-container">';
    echo '<h4>Question</h4>';
    echo '<textarea class="el_textarea codeMir" name="el_question">'  . esc_textarea($question) .  '</textarea>';
    echo '</div>'; // Close the container

    $common_css = get_post_meta($assessment_id, '_el_common_css', true);
    $common_js = get_post_meta($assessment_id, '_el_common_js', true);

    // Output the fields for common CSS and JS code in a two-column structure
    echo '<div class="el_two_columns">';
    echo '<div class="el_column">';
    echo '<h4>Common CSS</h4>';
    echo '<textarea class="el_textarea codeMir" id="el_common_css" name="el_common_css">' . esc_textarea($common_css) . '</textarea>';
    echo '</div>';
    echo '<div class="el_column">';
    echo '<h4>Common JS</h4>';
    echo '<textarea class="el_textarea codeMir" id="el_common_js" name="el_common_js">'  . esc_textarea($common_js) . '</textarea>';
    echo '</div>';
    echo '</div>';
}

// Save the metabox data when the post is saved
function el_save_assessment_questions_metabox_data($post_id) {
    // Check if the post type is 'assessment'
    if (get_post_type($post_id) != 'assessment') {
        return;
    }

    // Check if our nonce is set.
    if (!isset($_POST['el_assessment_questions_metabox_nonce'])) {
        return;
    }

    $nonce = $_POST['el_assessment_questions_metabox_nonce'];

    // Verify that the nonce is valid.
    if (!wp_verify_nonce($nonce, 'el_save_assessment_questions_metabox_data')) {
        return;
    }

    $allowed_html = array(
        // Basic HTML tags
        'html' => array(
            'xmlns' => true,
            'lang' => true,
            'dir' => true,
            'class' => true,
            'id' => true,
            'style' => true,
        ),
        'head' => array(
            'profile' => true,
        ),
        'body' => array(
            'alink' => true,
            'background' => true,
            'bgcolor' => true,
            'link' => true,
            'text' => true,
            'vlink' => true,
            'class' => true,
            'id' => true,
            'style' => true,
        ),
        'div' => array(
            'class' => true,
            'id' => true,
            'style' => true,
            'data-options' => true,
            'data-match' => true,
             'contenteditable' => true
        ),
        'span' => array(
            'class' => true,
            'id' => true,
            'style' => true
        ),
        'p' => array(
            'class' => true,
            'id' => true,
            'style' => true
        ),
        'a' => array(
            'href' => true,
            'title' => true,
            'class' => true,
            'id' => true,
            'style' => true
        ),
        'video' => array(
            'src' => true,
            'muted' => true,
            'loop' => true,
            'autoplay' => true,
            'class' => true,
            'id' => true,
            'style' => true,
            'width' => true,
            'height' => true,
            'controls' => true,
            'preload' => true,
            'poster' => true
        ),
        'pre' => array(
            'class' => true,
            'id' => true,
            'style' => true,
            'contenteditable' => true
        ),
        'ul' => array(
            'class' => true,
            'id' => true,
            'style' => true
        ),
        'li' => array(
            'class' => true,
            'id' => true,
            'style' => true
        ),
        'img' => array(
            'src' => true,
            'alt' => true,
            'class' => true,
            'id' => true,
            'style' => true,
            'width' => true,
            'height' => true
        ),
        // Common inline elements
        'strong' => array(),
        'em' => array(),
        'br' => array(),
        // Other allowable tags and their attributes
        'table' => array('border' => true, 'cellpadding' => true, 'cellspacing' => true),
        'tr' => array(
            'class' => true
        ),
        'td' => array(
            'class' => true // Allowing class attribute in td
        ),
        'th' => array(),
        'thead' => array(),
        'tfoot' => array(),
        'tbody' => array(),
        'h1' => array('class' => true),
        'h2' => array('class' => true),
        'h3' => array('class' => true),
        'h4' => array('class' => true),
        'h5' => array('class' => true),
        'h6' => array('class' => true),

        // SVG tags and common attributes
        'svg' => array(
            'width' => true,
            'height' => true,
            'xmlns' => true,
            'viewbox' => true,
            'fill' => true,
            'class' => true
        ),
        'path' => array(
            'd' => true,
            'fill' => true,
            'fill-opacity' => true,
            'opacity' => true,
            'stroke' => true,
            'stroke-width' => true,
            'fill-rule' => true,
            'clip-rule' => true,
            'mask' => true // Allowing mask attribute for path
        ),
        'circle' => array(
            'cx' => true,
            'cy' => true,
            'r' => true,
            'fill' => true,
            'stroke' => true,
            'stroke-width' => true
        ),
        'rect' => array(
            'width' => true,
            'height' => true,
            'x' => true,
            'y' => true,
            'fill' => true,
            'stroke' => true,
            'stroke-width' => true
        ),
        'line' => array(
            'x1' => true,
            'y1' => true,
            'x2' => true,
            'y2' => true,
            'stroke' => true
        ),
        'text' => array(
            'x' => true,
            'y' => true,
            'fill' => true
        ),
        'g' => array(
            'id' => true,
            'opacity' => true
        ), // Group tag
        'clipPath' => array(
            'id' => true
        ),
        'defs' => array(),
        'mask' => array( // Adding mask element
            'id' => true,
            'x' => true,
            'y' => true,
            'width' => true,
            'height' => true,
            'maskUnits' => true,
            'maskContentUnits' => true,
            'fill' => true
        )
    );

    // Add wildcard for data attributes to all elements
    foreach ($allowed_html as &$tags) {
        $tags['data-*'] = true;
    }
    unset($tags); // Break the reference with the last element

    // Sanitize and save the question content
    if (isset($_POST['el_question'])) {
        $el_question = wp_kses($_POST['el_question'], $allowed_html);
        update_post_meta($post_id, '_el_question', $el_question);
    }

    // Sanitize and save the common CSS content
    if (isset($_POST['el_common_css'])) {
        $el_common_css = wp_kses($_POST['el_common_css'], $allowed_html);
        update_post_meta($post_id, '_el_common_css', $el_common_css);
    }

    // Sanitize and save the common JS content
    if (isset($_POST['el_common_js'])) {
        $el_common_js = wp_kses($_POST['el_common_js'], $allowed_html);
        update_post_meta($post_id, '_el_common_js', $el_common_js);
    }
}
add_action('save_post_assessment', 'el_save_assessment_questions_metabox_data');

if (!function_exists('enqueue_codemirror_assets')) {
    function enqueue_codemirror_assets() {
        wp_enqueue_code_editor(array('type' => 'text/html'));
        wp_enqueue_style('wp-codemirror');
    }
}
add_action('admin_enqueue_scripts', 'enqueue_codemirror_assets');

if (!function_exists('enqueue_codemirror_styles')) {
    function enqueue_codemirror_styles() {
        wp_enqueue_style('codemirror-theme-darcula', plugins_url('assets/solarized.css', __FILE__));
    }
}
add_action('admin_enqueue_scripts', 'enqueue_codemirror_styles');

function save_assessment_to_activity($post_id, $post, $update) {
    global $wpdb;
    $activity_table_name = $wpdb->prefix . 'activity';

    // Get the module_id and assessment_name
    $module_id = (int) get_post_meta($post_id, '_module_to_assessment', true);
    $assessment_name = $post->post_title; // get the post title as assessment_name

    // Check if a row for the post exists in the wp_activity table
    $row_exists = $wpdb->get_row("SELECT * FROM $activity_table_name WHERE activity_id = " . $post_id);

    if ($row_exists) {
        // If a row exists, update it
        $wpdb->update(
            $activity_table_name,
            array(
                'module_id' => $module_id,
                'activity_name' => $assessment_name,
                'activity_type' => 'assessment' // set activity_type as 'assessment'
            ),
            array('activity_id' => $post_id),
            array('%d', '%s', '%s'), // added '%s' for the string type of activity_type
            array('%d')
        );
    } else {
        // If no row exists, insert a new one
        $wpdb->insert(
            $activity_table_name,
            array(
                'activity_id' => $post_id,
                'module_id' => $module_id,
                'activity_name' => $assessment_name, // added assessment_name here
                'activity_type' => 'assessment' // set activity_type as 'assessment'
            ),
            array('%d', '%d', '%s', '%s') // added '%s' for the string type of activity_type
        );
    }
}
add_action('save_post_assessment', 'save_assessment_to_activity', 10, 3);
?>
