<?php get_header('assessment');


while (have_posts()) : the_post();
    $module = strtolower(get_post_meta(get_the_ID(), '_module_to_assessment', true));
    $common_css = get_post_meta(get_the_ID(), '_el_common_css', true);
    $common_js = get_post_meta(get_the_ID(), '_el_common_js', true);

    // Enqueue the custom CSS and JS
    wp_register_style('custom-css', false);
    wp_enqueue_style('custom-css');
    wp_add_inline_style('custom-css', $common_css);

    wp_register_script('custom-js', '', [], '', true);
    wp_enqueue_script('custom-js');
    wp_add_inline_script('custom-js', $common_js);
?>

<section id="m1" class="assessment">
        
        <?php  
        // Get the ID of the current post
$post_id = get_the_ID();

// Use a loop to retrieve and display each question
$questions = get_post_meta($post_id, '_el_question', true);

if (!empty($questions)) {
    if (is_serialized($questions)) {
        // If $questions is a serialized string, unserialize it
        $questions = unserialize($questions);

        // Check if the unserialized value is an array
        if (is_array($questions)) {
            // Iterate over the array using foreach loop
            foreach ($questions as $index => $question) {
                echo $question;
            }
        } else {
            // Handle the case where the unserialized value is not an array
            echo $questions;
        }
    } else {
        // If $questions is a non-serialized string, handle it directly
        echo $questions;
    }
}
        ?>
        <?php
    endwhile;
    ?>
<div class="inner btn_submit p-sm-single ">
                    <button id="submit">Submit</button>
                </div>
<?php get_footer('assessment');?>
