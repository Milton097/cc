

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<script>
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
    });

</script>


<script>
    $(document).ready(function () {
        // Display the popup when clicking on an image with class 'img'
        $('#myImg').click(function () {
            // Get the source of the clicked image
            var src = $(this).attr('src');
            // Set the source of the popup image to the clicked image source
            $('#popupImage').attr('src', src);
            // Show the popup
            $('#popup').css('display', 'block');
        });

        // Hide the popup when clicking on the popup or the close icon
        $('#popup, .close-icon').click(function () {
            $('#popup').css('display', 'none');
        });

        // Prevent the click event on the popup from propagating to its parent elements
        $('#popup').click(function (event) {
            event.stopPropagation();
        });

        // Display the popup when clicking on an image with class 'images'
        $('.images').click(function () {
            // Get the source of the clicked image
            var src = $(this).attr('src');
            // Set the source of the popup image to the clicked image source
            $('#popupImage').attr('src', src);
            // Show the popup
            $('#popup').css('display', 'block');
        });
    });

</script>
</body>

</html>