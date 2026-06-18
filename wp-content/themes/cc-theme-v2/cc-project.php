<?php get_header('project');
if (have_posts()) : // Checks if there are any posts
    while (have_posts()) : the_post(); // Loops through each post
        // the_title('<h1>', '</h1>'); // Displays the post title
       

        // Get the image IDs associated with the post
        $image_ids = get_post_meta(get_the_ID(), '_el_image_ids', true);
        $image_ids = explode(',', $image_ids);

        // Display the images
        if (!empty($image_ids)) {
         
            foreach ($image_ids as $image_id) {
                $image_src = wp_get_attachment_image_src($image_id, 'full');
                if ($image_src) {
                    echo '<img id="myImg" src="' . esc_url($image_src[0]) . '" class="" style="height: 250px;" alt="Project Image">';
                }
            }
        
        }
         // Displays the post content (text, media, formatting)
        
    endwhile;
    echo '</div>';
    echo'<div class="inner right-box p-xs-single">';
    the_content();
    echo '</div>';
else :
    _e('Sorry, no posts matched your criteria.', 'textdomain');
endif;

get_footer('project'); // Loads the footer template

?>

