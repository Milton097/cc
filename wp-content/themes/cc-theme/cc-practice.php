<?php get_header('practice');


while (have_posts()) :
    the_post();

    get_template_part('template-parts/content', 'practice');

    // Display the practice images
    $image_ids = get_post_meta(get_the_ID(), '_el_image_ids', true);
    $image_ids = explode(',', $image_ids);
    if (!empty($image_ids)) {

        foreach ($image_ids as $image_id) {
            $image_src = wp_get_attachment_image_src($image_id, 'medium');
            if ($image_src) {
                echo '<div class="inner"><img src="' . esc_url($image_src[0]) . '" alt="Practice Image"></div>';
            }
        }
  
    }

    // If comments are open or we have at least one comment, load up the comment template.
    if (comments_open() || get_comments_number()) :
        comments_template();
    endif;

endwhile; // End of the loop.
?>
 </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <?php get_footer('practice');
