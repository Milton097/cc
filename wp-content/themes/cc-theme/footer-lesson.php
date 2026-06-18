</main>
        <footer></footer>
    </div>


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/medium-zoom"></script>
        <script src="<?php echo get_template_directory_uri();?>/js/hash_cc_slide.js?v=1.0.1"></script>

    <?php
  // Register and enqueue the script
  wp_register_script('hash_cc_slide', get_template_directory_uri(). '/js/hash_cc_slide.js', null, '1.0', true);        
  wp_enqueue_script('hash_cc_slide');

?>
</body>

</html>