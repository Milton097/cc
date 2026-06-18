        <div class="navigation-indicators">
          <div class="section-counter">
            <div id="prevBtn" class="down-arrow arrow">
              <i class="fa-solid fa-arrow-up"></i>
            </div>
            <div class="page-number ">1</div>
            <div id="nextBtn" class="up-arrow arrow">
              <i class="fa-solid fa-arrow-down"></i>
            </div>
          </div>
        </div>

        </section>
        </main>
    </div>

    <div id="custom-alert" style="display: none;">
        <a id="custom-alert-link" href="">
            <img src="<?php echo get_template_directory_uri();?>/img/congrats.png" alt="">
        </a>
    </div>

    <div id="congrats-popup" title="Congratulations!" style="display:none;">
        <p>You answered correctly!</p>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <!-- Add this before your JS files -->
    <script>
        var data = {
            home_url: "<?php echo esc_url(home_url('/')); ?>",
            student_id: "<?php echo get_current_user_id(); ?>",
            themeData: "<?php echo get_template_directory_uri(); ?>"
        };
    </script>

    <script src="<?php echo get_template_directory_uri();?>/js/hash_cc_assessment.js?ver=1.0.15"></script>
    <script src="<?php echo get_template_directory_uri();?>/js/script.js"></script>
    <script>
        let previousUrl = sessionStorage.getItem('courseUrl');
        if (previousUrl) {
            document.getElementById('custom-alert-link').href = previousUrl;
        }
    </script>
</body>

</html>