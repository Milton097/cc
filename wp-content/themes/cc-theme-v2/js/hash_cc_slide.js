let previousUrl = sessionStorage.getItem('courseUrl');
let anchor = document.getElementById("exitBtn");
anchor.setAttribute("href", previousUrl);
(function($) {
    $(document).ready(function() {


        var sections = $('section');
        var currentIndex = 0;
        var debounceTimeout = null;
        var totalSlides = sections.length;
        console.log('slide length', totalSlides)
        var isAnimating = false;

        // Initialize - position slides and show first one
        function init() {
            console.log("calling init")
            // Position all slides off-screen initially
            sections.css('transform', 'translateY(100%)');

            // Show the first section
            sections.eq(currentIndex).css('transform', 'translateY(0)');

             totalSlides = sections.length;
            // Update the page number
            updatePageNumber();
        }

        // Update the page number display to show current/total format
        function updatePageNumber() {
            // console.log("total slides value", totalSlides)
            // $('.page-number').html((currentIndex + 1) + ' / ' + totalSlides);
            // console.log($('.page-number'));

             console.log("total slides value", totalSlides);
            const newContent = (currentIndex + 1) + ' / ' + totalSlides;
            console.log("Setting content to:", newContent);
            console.log("Element before update:", $('.page-number').html());
            $('.page-number').html(newContent);
            console.log("Element after update:", $('.page-number').html());
        }
        console.log($('.page-number').html());
         // Initialize the slides
        init();
        // Navigate to specific slide with animation
        function navigateTo(index) {
            // Validate index and check if already animating
            if (index < 0 || index >= totalSlides || isAnimating) {
                return;
            }

            isAnimating = true;

            // Hide current section (slide animation logic)
            var currentSection = sections.eq(currentIndex);
            currentSection.removeClass('visible');
            currentSection.find('.slide').removeClass('animate-text');

            // If the current section has the no-transition class, remove it
            if (currentSection.hasClass('no-transition')) {
                currentSection.removeClass('no-transition');
            }

            // Determine direction for animation
            var direction = index > currentIndex ? 1 : -1;

            // Move current slide out
            sections.eq(currentIndex).css('transform', 'translateY(' + (-100 * direction) + '%)');

            // Position new slide off-screen in the opposite direction
            sections.eq(index).css('transform', 'translateY(' + (100 * direction) + '%)');

            // Trigger reflow to ensure the position is applied before the next transition
            sections.eq(index)[0].offsetHeight;

            // Update current index
            currentIndex = index;

            // Move new slide in
            setTimeout(function () {
                sections.eq(index).css('transform', 'translateY(0)');

                // Show the next section (slide animation logic)
                var nextSection = sections.eq(currentIndex);
                nextSection.addClass('visible');

                // Check if the next section has the no-animate class
                if (!nextSection.hasClass('no-animate')) {
                    // Delay the removal of the no-transition class and the addition of the overlay class
                    setTimeout(function () {
                        nextSection.removeClass('no-transition');
                        nextSection.addClass('overlay');

                        // Remove the overlay effect after a delay
                        setTimeout(function () {
                            nextSection.removeClass('overlay');
                            nextSection.find('.slide').addClass('animate-text');
                        }, 500); // 500 is the duration of the transition in milliseconds
                    }, 0);
                } else {
                    // If the next section has the no-animate class, show it immediately without the overlay effect
                    nextSection.addClass('no-transition');

                    // Still animate the text after a delay
                    setTimeout(function () {
                        nextSection.find('.slide').addClass('animate-text');
                    }, 500); // 500 is the duration of the transition in milliseconds
                }

                // Update page number
                updatePageNumber();

                // Reset animation flag after transition completes
                setTimeout(function () {
                    isAnimating = false;
                }, 500); // Match the CSS transition duration
            }, 50);

             updateNavigation();
        }

        // Navigate with direction (1 for next, -1 for previous)
        function navigate(direction) {
            // Calculate next index
            var nextIndex = currentIndex + direction;

            // Check boundaries
            if (nextIndex < 0 || nextIndex >= totalSlides) {
                return;
            }

            // Navigate to the next index
            navigateTo(nextIndex);
            updateNavigation();
        }

         // Handle down arrow click (next slide)
        $('.down-arrow').click(function () {
            navigate(-1);
        });

        // Handle up arrow click (previous slide)
        $('.up-arrow').click(function () {
            navigate(1);
        });

        // Page number click to edit
        $('.page-number').click(function () {
            const pageDiv = $(this);

            // Extract current and total page numbers
            let [currentText, totalText] = pageDiv.text().split('/');
            currentText = currentText?.trim() || (currentIndex + 1);
            totalText = totalText?.trim() || totalSlides;

            // Clear content first to prevent flicker
            pageDiv.html('');

            pageDiv.html(
                `<input type="text" class="edit-page-number" value="${currentText}" 
                 style="min-width: ${currentText.length}ch; max-width: 3ch; height: 100%; 
                 text-align: center; border: none; outline: none; font-size: inherit; background: transparent; user-select: none;"> 
                 / ${totalText}`
            );

            const $input = $('.edit-page-number');
            $input.focus().select();

            // Auto-resize input on typing
            $input.on('input', function () {
                this.style.width = `${this.value.length + 1}ch`;
            });

            // Handle Enter key and blur events
            $input.on('blur keypress', function (e) {
                if (e.type === 'blur' || e.which === 13) {
                    handlePageNumberInput();
                }
            });

            function handlePageNumberInput() {
                let newPageNumber = parseInt($('.edit-page-number').val());

                if (!isNaN(newPageNumber) && newPageNumber >= 1 && newPageNumber <= totalSlides) {
                    navigateTo(newPageNumber - 1);
                }
                updatePageNumber();
            }
        });

        // Keyboard navigation
        $(document).keydown(function (e) {
            if (e.which === 40 || e.which === 39 || e.key === "ArrowDown" || e.key === "ArrowRight") {
                // Down or Right arrow
                navigate(1);
                e.preventDefault();
            } else if (e.which === 38 || e.which === 37 || e.key === "ArrowUp" || e.key === "ArrowLeft") {
                // Up or Left arrow
                navigate(-1);
                e.preventDefault();
            }
        });

        // Mousewheel navigation with debounce
        $(window).on('wheel', debounce(function (e) {
            var delta = e.originalEvent.deltaY;
            navigate(delta > 0 ? 1 : -1);
            e.preventDefault(); // Prevent page scrolling
        }, 300)); // 300ms debounce

       

        // Initialize total sections text and dots
        $('#totalSections').text(sections.length);
        for (let i = 0; i < sections.length; i++) {
            $('.dots-container').append($('<div class="dot"></div>').attr('data-section', i));
        }
        // Calculate and set the width and margin for the dots
        var dotContainerWidth = $('.dots-container').width();
        var desiredMargin = 10; // Adjust this value to control the desired space between the dots
        var totalMargin = desiredMargin * (sections.length - 1);
        var dotWidth = (dotContainerWidth - totalMargin) / sections.length;
        $('.dot').css({
            'width': dotWidth,
            'margin-right': desiredMargin
        });

        // Remove the margin from the last dot to prevent extra space on the right
        $('.dot').last().css('margin-right', 0);

        // function navigate(direction) {
        //     // Calculate next index based on direction
        //     var nextIndex = currentIndex + direction;
        
        //     // Check if next index is out of bounds
        //     if (nextIndex < 0 || nextIndex >= sections.length) {
        //         return; // Don't do anything if the next index is out of bounds
        //     }
        
        //     // Hide current section
        //     var currentSection = sections.eq(currentIndex);
            
        //     currentSection.removeClass('visible');
        //     currentSection.find('.slide').removeClass('animate-text');
        
        //     // If the current section has the no-transition class, remove it
        //     if (currentSection.hasClass('no-transition')) {
        //         currentSection.removeClass('no-transition');
        //     }
        
        //     // Update current index
        //     currentIndex = nextIndex;
        
        //     // Show the next section
        //     var nextSection = sections.eq(currentIndex);
        //     nextSection.addClass('visible');
        
        //     // Check if the next section has the no-animate class
        //     if (!nextSection.hasClass('no-animate')) {
        //         // Delay the removal of the no-transition class and the addition of the overlay class
        //         setTimeout(function() {
        //             nextSection.removeClass('no-transition');
        //             nextSection.addClass('overlay');
        
        //             // Remove the overlay effect after a delay
        //             setTimeout(function() {
        //                 nextSection.removeClass('overlay');
        //                 nextSection.find('.slide').addClass('animate-text');
        //             }, 500); // 500 is the duration of the transition in milliseconds
        //         }, 0);
        //     } else {
        //         // If the next section has the no-animate class, show it immediately without the overlay effect
        //         nextSection.addClass('no-transition');
        
        //         // Still animate the text after a delay
        //         setTimeout(function() {
        //             nextSection.find('.slide').addClass('animate-text');
        //         }, 500); // 500 is the duration of the transition in milliseconds
        //     }
    
        //     // Update the section number and active dot
        //     updateNavigation();
        // }
    
        // Debounce function
        function debounce(func, wait) {
            return function(...args) {
                clearTimeout(debounceTimeout);
                debounceTimeout = setTimeout(() => func.apply(this, args), wait);
            };
        }
        
        // Mousewheel event
        $(window).on('wheel', debounce(function(e) {
            var delta = e.originalEvent.deltaY;
            navigate(delta > 0 ? 1 : -1);
            e.preventDefault(); // Prevent the whole page from scrolling
        }, 500)); // 500 is the debounce delay in milliseconds
    
        // Keyboard event for arrow keys
        $(document).on('keydown', debounce(function(e) {
            if (e.which == 40) { // Down arrow key
                navigate(1);
            } else if (e.which == 38) { // Up arrow key
                navigate(-1);
            }
        }, 500)); // 500 is the debounce delay in milliseconds
            // Preload cursor images
        var upCursor = new Image();
        upCursor.src = 'https://hashhackcode.com/assets/up.svg';

        var downCursor = new Image();
        downCursor.src = 'https://hashhackcode.com/assets/down.svg';
        // Mousemove event to change the cursor
        $(document).mousemove(function(e) {
            var winHeight = $(window).height();
            var cursorY = e.clientY;
            if (cursorY < winHeight / 2) {
                $('body').css('cursor', 'url(' + upCursor.src + '), auto');
            } else {
                $('body').css('cursor', 'url(' + downCursor.src + '), auto');
            }
        });
    
       // Click event to navigate based on cursor position
        // $(document).on('click', function(e) {
        //     // Ignore clicks on the navigation indicators
        //     if ($(e.target).closest('.navigation-indicators').length === 0) {
        //         navigate((e.clientY < $(window).height() / 2) ? -1 : 1);
        //     }
        // });
    
        // Dot click navigation
        $('.dots-container').on('click', '.dot', function() {
            var index = $(this).data('section');
            navigateTo(index);
        });
    
       
        // Show the first section initially
        sections.eq(currentIndex).addClass('visible');
    
        // Update function to handle active dot and counter
        function updateNavigation() {
            $('.dot').removeClass('active').eq(currentIndex).addClass('active');
            // $('#currentSection').val(currentIndex + 1);
            // $('.page-number').text(currentIndex + 1);
            if(currentIndex + 1 === sections.length - 1)
                {
                   updateMongostatus();
                }
        }
    
        // Change event to navigate to the section number entered by the user
        $('#currentSection').on('change', function() {
            var index = $(this).val() - 1;
            navigateTo(index);
        });
        $(document).on('mousemove', function(e) {
            // if (e.clientY > $(window).height() * 0.7) {
            //     $('.navigation-indicators').addClass('show');
            // } else {
            //     $('.navigation-indicators').removeClass('show');
            // }

            if (e.clientY < $(window).height() * 0.2) {
                $('.top-menu').addClass('show');
            } else {
                $('.top-menu').removeClass('show');
            }
        });
        // function navigateTo(index) {
        //     console.log('navigate',index)
        //     if (index < 0 || index >= sections.length) {
        //         return;
        //     }
        
        //     // Hide current section
        //     var currentSection = sections.eq(currentIndex);
        //     currentSection.removeClass('visible');
        //     currentSection.find('.slide').removeClass('animate-text');
        
        //     // If the current section has the no-transition class, remove it
        //     if (currentSection.hasClass('no-transition')) {
        //         currentSection.removeClass('no-transition');
        //     }
        
        //     // Update current index
        //     currentIndex = index;
        //     // Show the next section
        //     var nextSection = sections.eq(currentIndex);
        //     nextSection.addClass('visible');
        
        //     // Check if the next section has the no-animate class
        //     if (!nextSection.hasClass('no-animate')) {
        //         // Delay the removal of the no-transition class and the addition of the overlay class
        //         setTimeout(function() {
        //             nextSection.removeClass('no-transition');
        //             nextSection.addClass('overlay');
        
        //             // Remove the overlay effect after a delay
        //             setTimeout(function() {
        //                 nextSection.removeClass('overlay');
        //                 nextSection.find('.slide').addClass('animate-text');
        //             }, 500); // 500 is the duration of the transition in milliseconds
        //         }, 0);
        //     } else {
        //         // If the next section has the no-animate class, show it immediately without the overlay effect
        //         nextSection.addClass('no-transition');
        
        //         // Still animate the text after a delay
        //         setTimeout(function() {
        //             nextSection.find('.slide').addClass('animate-text');
        //         }, 500); // 500 is the duration of the transition in milliseconds
        //     }
        
        //     // Update the section number and active dot
        //     updateNavigation();
        // }


    });
      $(document).ready(function() {
        // Check screen width on page load
        checkScreenWidth();
  
        // Check screen width on window resize
        $(window).resize(function() {
          checkScreenWidth();
        });
  
        function checkScreenWidth() {
          // Get the current screen width
          var screenWidth = $(window).width();
  
          // Show warning message if screen width is less than 900 pixels
          if (screenWidth < 900) {
            $('#warning-message').show();
          } else {
            $('#warning-message').hide();
          }
        }
    
      });
    })(jQuery);


    // custom zoom image
    $(document).ready(function() {
        // Initialize medium-zoom with custom zoom level
        mediumZoom('.medium-zoom', {
            margin: 0, // Set margin to 0 for no extra space around the image
            background: 'grey', // Set background color for the zoomed image
            zoom: 5, // Adjust the zoom level (e.g., 1.5 for 150% zoom)
        });
    });
    // hash cc slide
    function updateMongostatus() {
        // Retrieve the JSON string from session storage
        let retrievedData = sessionStorage.getItem('studentData');
        let coursesLocalStorage = JSON.parse(localStorage.getItem('courseData'));
        console.log(coursesLocalStorage);
    
        // Parse the JSON string back to an object
        let parsedData = JSON.parse(retrievedData);
        let documentData = parsedData; // Keep a reference to the document
    
        console.log("finished");
        let current_url = window.location.href;
        let split_url = current_url.split('/');
        // Current activity id
        let current_activity_id = split_url[split_url.length - 2]; // -1 if the url doesn't end with a '/' for example : http://cc-plugin.local/lesson/39
        console.log(current_activity_id);

        const TRACK3_MODULES = ['F3', 'CA3', 'CM3', 'CW3', 'A3'];
        const actMod = coursesLocalStorage && coursesLocalStorage.find(it => String(it.activity_id) === current_activity_id);
        if (actMod && TRACK3_MODULES.includes(actMod.module_code)) {
            updateSQLstatus(current_activity_id);
            return;
        }

        // Find the current activity
        let currentActivity = documentData.Modules.find(module => module.total_activities.some(activity => activity.activity_id === current_activity_id))
    
        // Check if the current activity is already completed
        if (currentActivity && !currentActivity.total_activities.some(activity => activity.activity_id === current_activity_id && activity.activity_completed)) {
            // Update the activity in the parsedData object
            for (let i = 0; i < documentData.Modules.length; i++) {
                let module = documentData.Modules[i];
                for (let j = 0; j < module.total_activities.length; j++) {
                    let activity = module.total_activities[j];
                    if (activity.activity_id === current_activity_id) {
                        // Update activity_completed flag
                        activity.activity_completed = true;
                        break; // Exit loop once activity is found and updated
                    }
                }
            }
    
            // Update the document in the original parsedData object
            parsedData = documentData;
    
            // Store the updated parsedData object back in sessionStorage
            let updatedData = JSON.stringify(parsedData);
            sessionStorage.setItem('studentData', updatedData);
    
            // Optionally, you can also log the updated parsedData for verification
            console.log(parsedData);
    
            // Send the updated data to the MongoDB data API endpoint
            fetch('https://cc.hashhackcode.com/' + 'wp-json/myplugin/v1/localwp-endpoint', {
                    method: 'POST',
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify(parsedData)
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    console.log("update success", parsedData)
                    return response.json(); // Parse JSON only if response is ok
                })
                .catch(error => console.error('Error inserting data:', error));
        }
    }
    
    var retrievedData = sessionStorage.getItem('studentData');

    // Parse the JSON string back to an object
    var parsedData = JSON.parse(retrievedData);
    (function trackOpenActivity() {
        if (!parsedData || !parsedData.student_id) return;
        const coursesLS = JSON.parse(localStorage.getItem('courseData'));
        if (!coursesLS) return;
        const parts = window.location.href.split('/');
        const activity_id = parts[parts.length - 2];
        const TRACK3_MODULES = ['F3', 'CA3', 'CM3', 'CW3', 'A3'];
        const actMod = coursesLS.find(it => String(it.activity_id) === activity_id);
        if (!actMod || !TRACK3_MODULES.includes(actMod.module_code)) return;
        fetch(data.home_url + 'wp-json/myplugin/v1/track3/open-activity', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ student_id: data.student_id, activity_id: activity_id })
        })
        .then(r => r.json())
        .then(res => console.log('Track 3 activity opened', res))
        .catch(err => console.error('Track 3 open-activity error', err));
    })();

    function updateSQLstatus(activity_id) {
        if (!parsedData || !parsedData.student_id) return;
        fetch(data.home_url + 'wp-json/myplugin/v1/track3/complete-activity', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ student_id: data.student_id, activity_id: activity_id })
        })
        .then(r => r.json())
        .then(res => {

            console.log('Track 3 SQL update', res);

            const coursesLS = JSON.parse(localStorage.getItem('courseData'));
            const actEntry = coursesLS?.find(it => String(it.activity_id) === String(activity_id));
            const moduleCode = actEntry?.module_code;
            console.log("module: ", moduleCode);
            let track3Data = JSON.parse(
                sessionStorage.getItem('track3_studentData_' + moduleCode)
            );

            if (track3Data) {

                let activities = track3Data.Modules[0].total_activities;

                let currentIndex = activities.findIndex(
                    act => String(act.activity_id) === String(activity_id)
                );

                // mark current complete
                if (currentIndex !== -1) {
                    activities[currentIndex].activity_completed = true;
                }

                sessionStorage.setItem(
                    'track3_studentData_' + moduleCode,
                    JSON.stringify(track3Data)
                );
                window.dispatchEvent(
                    new CustomEvent('track3ProgressUpdated')
                );
            }
        })
        .catch(err => console.error('Track 3 SQL update error', err));
    }
    