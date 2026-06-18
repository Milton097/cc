<?php get_header('practice');

if (have_posts()) : // Checks if there are any posts
    while (have_posts()) : the_post(); // Loops through each post
        the_title('<h1>', '</h1>'); // Displays the post title
        the_content(); // Displays the post content (text, media, formatting)

        // Get the image IDs associated with the post
        $image_ids = get_post_meta(get_the_ID(), '_el_image_ids', true);
        $image_ids = explode(',', $image_ids);

        // Display the images
        if (!empty($image_ids)) {
            echo '<div class="project-images">';
            foreach ($image_ids as $image_id) {
                $image_src = wp_get_attachment_image_src($image_id, 'medium');
                if ($image_src) {
                    echo '<img src="' . esc_url($image_src[0]) . '" class="" alt="Project Image">';
                }
            }
            echo '</div>';
        }
    endwhile;
else :
    _e('Sorry, no posts matched your criteria.', 'textdomain');
endif;

get_footer(); // Loads the footer template

?>