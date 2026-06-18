$(document).ready(function() {
    var zoomLevels = {};
    var enableScrollZoom = false;
    var timer;

    $('img').on('mouseenter mouseleave', function(e) {
        e.preventDefault();

        var $currentImage = $(this);
        var currentZoomLevel = zoomLevels[$currentImage.attr('src')] || 1.5;

        if (e.type === 'mouseenter') {
            // Start timer when mouse enters
            timer = setTimeout(function() {
                enableScrollZoom = true;
                $currentImage.css({
                    'transition': 'transform 0.3s ease',
                    'transform': 'scale(' + currentZoomLevel + ')'
                });
            }, 1500); // Wait for 1.5 seconds before enabling zoom
        } else if (e.type === 'mouseleave') {
            // Reset timer when mouse leaves
            clearTimeout(timer);
            enableScrollZoom = false;
            $currentImage.css('transform', 'scale(1)');
        }
    });
});