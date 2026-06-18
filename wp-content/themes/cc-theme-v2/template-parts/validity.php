<?php
 /*
Template Name:  validity
*/

?>
<?php get_header()?>

<body class="glassEffect_colors">
    <div id="warning-message">
        <div class="inner">
            <p>* Note *</p>
            <p>Please use a larger screen to view the app</p>
        </div>
    </div>
    <div class="completed">
        <!-- Bootcamp completed -->
        <a href="https://hashhackcode.com/">
            <img src="<?php echo get_template_directory_uri();?>/img/hhc-logo-validity.png">
        </a>
        <h1 class="p-sm-single"  style="text-align: center;">Your validity has expired.<br> Please contact HashHackCode Admin.</h1>
    </div>

    <script src="js/jquery.js"></script>

    <script>
        // mouse cursor Move the follow-text

        $(document).ready(function () {
            $('.text_follow').hover(function () {
                var text = $(this).data('text');
                // Create the follow-text element and append it to the body
                $('<div id="follow-text"></div>').text(text).appendTo('body');
            }, function () {
                // Remove the follow-text element when the hover ends
                $('#follow-text').remove();
            });

            // Move the follow-text element with the mouse cursor
            $(document).on('mousemove', function (e) {
                $('#follow-text').css({
                    left: e.pageX + 15,
                    top: e.pageY + -1,
                });
            });



            // Functionality for displaying lessons
            $('.lesson').click(function () {
                var lessonNumber = $(this).data('lesson');
                $('#canva' + lessonNumber + ', .iframe_close-icon').css('display', 'block');
            });

            // Functionality for closing iframes
            $('.iframe_close-icon').click(function () {
                $('.iframe').css('display', 'none')
            })
        });
    </script>

    <script src="js/hash.js"></script>
    <script src="js/script.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="js/hash.js"></script>
    <script src="js/script.js"></script>


</body>

</html>
