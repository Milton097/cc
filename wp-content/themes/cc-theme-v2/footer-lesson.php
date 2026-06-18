</main>
        <footer></footer>
    </div>


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/medium-zoom"></script>
    <script>
        const data = {
            home_url: "<?php echo esc_url(home_url('/')); ?>",
            student_id: "<?php echo get_current_user_id(); ?>",
            themeData: "<?php echo get_template_directory_uri(); ?>"
        };
    </script>
    <script src="<?php echo get_template_directory_uri();?>/js/hash_cc_slide.js?ver=1.0.19"></script>
    <script src="<?php echo get_template_directory_uri();?>/js/magnify.js?ver=1.0.0"></script>

</body>

</html>