/*
 * Hash  v0.7.0
 * Copyright 2023 HashHackCode, LLP.
 */
function updateMongostatus(){
    // Retrieve the JSON string from session storage
    let retrievedData = sessionStorage.getItem('studentData');
    let coursesLocalStorage = JSON.parse(localStorage.getItem('courseData'));
    console.log(coursesLocalStorage);
    // Parse the JSON string back to an object
    let parsedData = JSON.parse(retrievedData);

    console.log("finished");
    let current_url = window.location.href;
    let split_url = current_url.split('/');
    // Current activity id
    let current_activity_id =  split_url[split_url.length-2]// -1 if the url doesn't end with a '/' for example : http://cc-plugin.local/lesson/39
    console.log(current_activity_id);

   // Update the activity in the parsedData object
    for (let i = 0; i < parsedData.Modules.length; i++) {
        let module = parsedData.Modules[i];
        for (let j = 0; j < module.total_activities.length; j++) {
            let activity = module.total_activities[j];
            if (activity.activity_id === current_activity_id) {
                // Update activity_completed flag
                activity.activity_completed = true;
                break; // Exit loop once activity is found and updated
            }
        }
    }

    // Store the updated parsedData object back in sessionStorage
    let updatedData = JSON.stringify(parsedData);
    sessionStorage.setItem('studentData', updatedData);

    // Optionally, you can also log the updated parsedData for verification
    console.log(parsedData);
    let skillLocalStorage =JSON.parse(localStorage.getItem('skillData'));
    skillLocalStorage = skillLocalStorage.filter(it=>it.activity_id === current_activity_id)
    console.log(skillLocalStorage);
    for(let j = 0 ; j < skillLocalStorage.length ; j++){
        let i = extractNumberFromString(skillLocalStorage[j].skill_code); 
        let level = skillLocalStorage[j].skill_level;
        let key1 = `skill${i.toString()}`;
        let key2 = `sk${level}`
        parsedData.Skills[i - 1][key1][key2] = true;
    }
    let update2 = JSON.stringify(parsedData);
    sessionStorage.setItem('studentData', update2);

}

let previousUrl = sessionStorage.getItem('courseUrl');




function extractNumberFromString(str) {
    // Match one or more digits at the end of the string
    const matches = str.match(/\d+$/);
    // If matches are found, return the first match as a number
    return matches ? parseInt(matches[0], 10) : null;
}

/*
 * Hash  v0.7.0
 * Copyright 2023 HashHackCode, LLP.
 */
console.log("hello");
(function ($) {
    function Hash(config) {
        this.config = config;
        this.clickedDotsSequence = [];
        this.initialStates = {};
        this.init();
    }

    Hash.prototype.init = function () {
        console.log("Hash");
        var _this = this;
        var lastClickedRef = null;
        var lastClickedRefTileClass = null;
        var lastClickedRefTileColorClass = null;
        var lastClickedRefOptionClass = null;
        var lastDotIndex = 0;


        $(document).ready(function ($) {
            // Initialize worksheet results object
            // TO DO - auto assign the worksheet id from post
            $('section.assessment').each(function () {
                var totalQuestions = $(this).find('.question').length;

                // Hide all questions initially and show only the first one
                $(this).find('.question').each(function () {
                    var questionClass = $(this).attr('class').split(' ').find(c => c.startsWith('q'));
                    _this.initialStates[questionClass] = $(this).html(); // Store initial HTML for resetting questions
                    $(this).hide(); // Hide all questions initially
                });
                var $firstQuestion = $(this).find('.question').first();
                $firstQuestion.show(); // Show only the first question
                $firstQuestion.addClass('active'); // Mark the first question as active

                _this.updateQuestionDisplay($firstQuestion, totalQuestions, false); // Update the question display after marking the first question as active

            });


            function getClassStartingWith(element, prefix) {
                return $(element).attr('class').split(' ').find(c => c.startsWith(prefix));
            }

            $('section.assessment').on('click', '.ans-select, .ans-image', function () {
                $(this).siblings().removeClass('selected').end().addClass('selected');
            });
            // ---------  //
            $('section.assessment').on('click', '.ans-image, .ans-fill', function () {
                $(this).siblings().removeClass('selectednow').end().addClass('selectednow');
            });

            $('section.assessment').on('click', '.ans-ref', function () {
                var questionType = $(this).closest('.question').data('question');

                switch (questionType) {
                    case 'match':
                        var clickedRefClass = getClassStartingWith(this, 'match-');
                        $('.ans-match.' + clickedRefClass).removeClass(clickedRefClass).removeClass('selected');
                        lastClickedRefClass = clickedRefClass;
                        lastClickedRef = $(this);
                        $(this).addClass('selected');
                        break;

                    case 'tiles':
                        lastClickedRef = $(this);
                        lastClickedRefTileClass = getClassStartingWith(this, 'tile-');
                        lastClickedRefTileColorClass = getClassStartingWith(this, 'tileColor-');
                        break;

                    case 'options':
                        lastClickedRef = $(this);
                        lastClickedRefOptionClass = getClassStartingWith(this, 'option-');
                        break;

                    // ... other cases for different question types ...
                }
            });

            $('section.assessment').on('click', '.ans-tiles', function (event) {
                event.stopPropagation();
                var currentTileClass = getClassStartingWith(this, 'tile-');
                var currentTileColorClass = getClassStartingWith(this, 'tileColor-');

                if ($(this).hasClass('selected')) {
                    $(this).removeClass('selected').removeClass(currentTileClass).removeClass(currentTileColorClass);
                    $('.ans-ref.' + currentTileClass).show();
                } else if (lastClickedRef) {
                    $('.ans-tiles.selected.' + lastClickedRefTileClass).removeClass('selected').removeClass(lastClickedRefTileClass).removeClass(lastClickedRefTileColorClass);
                    $(this).addClass(lastClickedRefTileClass).addClass(lastClickedRefTileColorClass).addClass('selected');
                    lastClickedRef.hide();
                    lastClickedRef = null;
                    lastClickedRefTileClass = null;
                    lastClickedRefTileColorClass = null;
                }
            });

            $('section.assessment').on('click', '.ans-options', function (event) {
                event.stopPropagation();
                if (lastClickedRef) {
                    var currentOptionClass = getClassStartingWith(this, 'option-');
                    if (currentOptionClass) {
                        $(this).removeClass(currentOptionClass);
                    }
                    $(this).addClass(lastClickedRefOptionClass);
                    lastClickedRef = null;
                    lastClickedRefOptionClass = null;
                }
                $(this).addClass('selected');
            });

            $('section.assessment').on('click', '.ans-match', function () {
                var $this = $(this);
                if (lastClickedRefClass) {
                    $('.ans-match.selected.' + lastClickedRefClass).removeClass('selected');
                }
                if (lastClickedRef && lastClickedRefClass) {
                    var previousMatchClass = $this.data('previousMatchClass');
                    var isChangingMatch = previousMatchClass && previousMatchClass !== lastClickedRefClass;
                    if (previousMatchClass) {
                        $('.ans-match.' + previousMatchClass).removeClass(previousMatchClass);
                        if (isChangingMatch) {
                            $('.ans-ref.' + previousMatchClass).removeClass('selected');
                        }
                    }
                    $this.removeClass(function (index, className) {
                        return (className.match(/\bmatch-\S+/g) || []).join(' ');
                    }).addClass(lastClickedRefClass).data('previousMatchClass', lastClickedRefClass).addClass('selected');
                }
            });

            // Get the parent container
            var container = $('.svg-dots')[0];
            if (container) {

                // Create SVG element
                var svg = document.createElementNS("http://www.w3.org/2000/svg", "svg");
                svg.setAttribute("width", "100%");
                svg.setAttribute("height", "100%");
                svg.style.position = "absolute"; // Make the SVG overlay the container
                svg.style.top = 0;
                svg.style.left = 0;
                svg.style.zIndex = 1; // Ensure the SVG is above the other elements in the container
                svg.style.pointerEvents = "none"; // Ignore pointer events

                // Append the SVG to the container instead of the body
                container.appendChild(svg);

                // Create polyline for the SVG
                var polyline = document.createElementNS("http://www.w3.org/2000/svg", "polyline");
                polyline.setAttribute("stroke", "black");
                polyline.setAttribute("fill", "transparent");
                svg.appendChild(polyline);
            }

            $('section.assessment').on('click', '.ans-dots', function () {

                var dotValue = $(this).data('dots').toString();

                // If the dot is already selected and is the last in the sequence, deselect it
                if ($(this).hasClass('selected') && _this.clickedDotsSequence[_this.clickedDotsSequence.length - 1] === dotValue) {
                    _this.clickedDotsSequence.pop();
                    lastDotIndex--; // Decrement lastDotIndex since we're removing the last dot
                    $(this).removeClass('selected dot-' + (lastDotIndex + 1)); // Adjust for 0-based indexing

                    // Remove last point from polyline
                    var points = polyline.getAttribute("points").split(" ");
                    points.pop();
                    polyline.setAttribute("points", points.join(" "));
                } else if (!$(this).hasClass('selected')) {
                    _this.clickedDotsSequence.push(dotValue);
                    lastDotIndex++; // Increment lastDotIndex since we're adding a new dot
                    $(this).addClass('selected dot-' + lastDotIndex); // Apply dot index class

                    // Add new point to polyline
                    var offset = $(this).offset();
                    var containerOffset = $(container).offset();
                    var pointX = offset.left - containerOffset.left + $(this).width() / 2;
                    var pointY = offset.top - containerOffset.top + $(this).height() / 2;
                    var point = pointX + "," + pointY;
                    var points = polyline.getAttribute("points");
                    polyline.setAttribute("points", points ? points + " " + point : point);

                    // Add a circle at this point
                    var circle = document.createElementNS("http://www.w3.org/2000/svg", "circle");
                    circle.setAttribute("cx", pointX);
                    circle.setAttribute("cy", pointY);
                    circle.setAttribute("r", 5); // Radius of the circle
                    circle.setAttribute("fill", "black"); // Color of the circle
                    svg.appendChild(circle);
                }
            });
            $('#reset').click(function () {
                var $activeQuestion = $('.question.active'); // Get the active question
                _this.resetQuestion($activeQuestion);
            });
            $('#submit').click(function () {
                console.log("Submit button clicked");
                _this.checkAnswers();
            });
        });
    };

    Hash.prototype.checkQuestion = function ($question) {
        var questionType = $question.data('question');
        var isCorrect = false;
        var allMatchesCorrect = true;
        var totalMatches = 0;
        var correctMatchAnswers = 0;
        console.log("Question Type: ", questionType);
        // Declare correctAnswer variable
        var correctAnswer = ''; // Default value

        if (questionType !== 'match') {
            correctAnswer = $question.find('.answer').data('answer') ? $question.find('.answer').data('answer').toString().toLowerCase() : "";
            console.log("Correct Answer 1: ", correctAnswer);
        }

        // if (questionType === 'fill') {
        //     correctAnswer = $question.find('.ans-fill').data('answer') ? $question.find('.ans-fill').data('answer').toString().toLowerCase() : "";
        //     console.log("Correct Answer 1: ", correctAnswer);
        //  } 
        
        switch (questionType) {

            case 'select':
            case 'image':
                var userAnswer = $question.find('.selected').text().toLowerCase().trim() || $(this).find('.selected').attr('alt');
                isCorrect = userAnswer === correctAnswer;
                console.log("User Answer: ", userAnswer);
                console.log("Correct Answer: ", correctAnswer);
                console.log("Is Correct: ", isCorrect);
                break;

            case 'fill':
                userAnswer = $question.find('.ans-fill').text().toLowerCase().replace(/[\s\uFEFF\xA0]+/g, '');
                userAnswer = userAnswer === "" ? null : userAnswer;
                isCorrect = userAnswer === correctAnswer;
                console.log("User Answer: ", userAnswer);
                console.log("Correct Answer: ", correctAnswer);
                console.log("Is Correct: ", isCorrect);
                break;

            case 'match':
                totalMatches = $question.find('.ans-ref').length;
                $(this).find('.ans-ref').each(function () {
                    var refMatchClass = $(this).attr('class').split(' ').find(c => c.startsWith('match-'));
                    var refMatchValue = $(this).data('match');
                    var matchedElement = $('.ans-match.' + refMatchClass);

                    if (matchedElement.length && matchedElement.data('match') === refMatchValue) {
                        correctMatchAnswers++;
                        $(this).addClass('correct').removeClass('incorrect');
                        matchedElement.addClass('correct').removeClass('incorrect');
                    } else {
                        allMatchesCorrect = false;
                        $(this).addClass('incorrect').removeClass('correct');
                        if (matchedElement.length) {
                            matchedElement.addClass('incorrect').removeClass('correct');
                        }
                    }
                });
                isCorrect = allMatchesCorrect;
                break;
            case 'tiles':
                var allTilesCorrect = true;
                var totalTiles = $('.ans-tiles', $question).length;
                var selectedTiles = $('.ans-tiles.selected', $question).length;

                if (totalTiles !== selectedTiles) {
                    allTilesCorrect = false;
                    console.log("Not all tiles are selected");
                }
                $('.ans-tiles', $question).each(function () {
                    console.log("Tiles");
                    var classList = $(this).attr('class').split(' ');
                    var tileClass = classList.find(c => c.startsWith('tile-'));
                    if (tileClass) {
                        var tileData = $(this).data('tiles');
                        var correspondingRef = $('.ans-ref.' + tileClass, $question);
                        var refData = correspondingRef.data('tiles');
                        console.log("Tile Data: ", tileData);
                        console.log("Ref Data: ", refData);
                        if (tileData !== refData || !$(this).hasClass('selected')) {
                            allTilesCorrect = false;
                            console.log("All Tiles incorrect: ", allTilesCorrect);
                            $(this).addClass('incorrect'); // Mark incorrect ans-tiles
                            correspondingRef.addClass('incorrect'); // Mark corresponding ans-ref as incorrect
                        } else {
                            $(this).addClass('correct'); // Mark correct ans-tiles
                            correspondingRef.addClass('correct'); // Mark corresponding ans-ref as correct
                        }
                    }
                });
                isCorrect = allTilesCorrect;
                console.log("All Tiles Correct 2: ", isCorrect);
                break;
            case 'options':
                console.log("Options");
                var allOptionsCorrect = true;
                var totalOptions = $('.ans-options', $question).length;
                var selectedOptions = $('.ans-options.selected', $question).length;
                console.log("Total Options: ", totalOptions);
                console.log("Selected Options: ", selectedOptions);
                if (totalOptions !== selectedOptions) {
                    allOptionsCorrect = false;
                    console.log("Not all Options are selected");
                }
                $('.ans-options', $question).each(function () {
                    var optionClass = $(this).attr('class').split(' ').find(c => c.startsWith('option-'));
                    console.log("Option Class: ", optionClass);
                    if (optionClass) {
                        var optionData = $(this).data('options');
                        var correspondingRef = $('.ans-ref.' + optionClass, $question);
                        var refData = correspondingRef.data('options');
                        console.log("Option Data: ", optionData);
                        console.log("Ref Data: ", refData);
                        if (optionData !== refData) {
                            allOptionsCorrect = false;
                            $(this).addClass('incorrect'); // Mark incorrect ans-options
                            correspondingRef.addClass('incorrect'); // Mark corresponding ans-ref as incorrect
                        } else {
                            $(this).addClass('correct'); // Mark correct ans-options
                            correspondingRef.addClass('correct'); // Mark corresponding ans-ref as correct
                        }
                    }
                });
                isCorrect = allOptionsCorrect;
                break;
            // Validation logic for 'dots'
            case 'dots':
                var correctSequence = $(this).find('.answer').data('answer').split(' ');
                var isCorrect = (correctSequence.length === _this.clickedDotsSequence.length) &&
                    correctSequence.every(function (value, index) {
                        return value === _this.clickedDotsSequence[index];
                    });

                // Apply visual feedback
                $('.ans-dots', this).each(function () {
                    var dotNumber = $(this).data('dots').toString();
                    if (_this.clickedDotsSequence.includes(dotNumber)) {
                        if (isCorrect) {
                            $(this).addClass('correct').removeClass('incorrect');
                        } else {
                            $(this).addClass('incorrect').removeClass('correct');
                        }
                    }
                });

                // Reset clickedDotsSequence after checking
                _this.clickedDotsSequence = [];
                lastDotIndex = 0;
                break;


            default:
                // Handle unknown question types or do nothing
                break;
        }

        return {
            isCorrect: isCorrect,
            correctAnswer: correctAnswer,
            totalMatches: totalMatches,
            correctMatchAnswers: correctMatchAnswers
        };
    };

    // Initialize popup
    $("#congrats-popup").dialog({
        autoOpen: false,
        modal: true,
        resizable: false,
        draggable: false,
        closeOnEscape: true,
        dialogClass: "custom-overlay", // Add a custom class to the dialog
        open: function () {
            // Remove the title bar
            $(".ui-dialog-titlebar").hide();

            // Make the dialog fullscreen
            $(this).parent().css({
                position: 'fixed',
                left: 0,
                right: 0,
                top: 0,
                bottom: 0,
                width: '100%',
                height: '100%'
            });

            // Make the content fullscreen
            $(this).css({
                width: '100%',
                height: '100%',
                overflow: 'hidden'
            });
        }
    }).click(function () {
        $(this).dialog("close");
    });

    function updateDatabaseForQuestion() {

    }

    function QuestionCompleted() {
    }
    Hash.prototype.checkAnswers = function () {
        var _this = this;

        $('section.assessment').each(function () {
            var totalQuestions = $(this).find('.question').length;
            var allQuestions = $(this).find('.question');

            var $currentQuestion = allQuestions.filter('.active');
            var $nextQuestion = $currentQuestion.next('.question');
            console.log("Next Question: ", $nextQuestion);
            var result = _this.checkQuestion($currentQuestion);
            var isCorrect = result.isCorrect; // Extract the isCorrect value from the object

            if (isCorrect) {
                $currentQuestion.addClass('correct').removeClass('incorrect');
                $("#congrats-popup").html('<img src="https://www.freepnglogos.com/uploads/tick-png/check-mark-tick-vector-graphic-21.png" class="result-image" />'); // Set the content of the dialog box to the correct image
                if ($nextQuestion.length) {
                    $("#congrats-popup").dialog("open");
                    _this.updateQuestionDisplay($currentQuestion, totalQuestions, true);
                    _this.moveToNextQuestion($currentQuestion); // Move this line here
                    updateDatabaseForQuestion(); // Case 1: Update the database for a question
                } else {
                    QuestionCompleted(); // Case 2: Update the database for the last question
                    $('.popup').css('display', 'block');
                    console.log("Worksheet completed done"); // --//
                }
            } else {
                $currentQuestion.addClass('incorrect').removeClass('correct');
                $("#congrats-popup").html('<img src="https://image.similarpng.com/very-thumbnail/2020/11/Red-incorrect-icon-design-on-transparent-background-PNG.png" class="result-image" />'); // Set the content of the dialog box to the incorrect image
                $("#congrats-popup").dialog("open");
                
            }
        });
        function QuestionCompleted() {
            // Show completion text or perform any other action
            // alert('Congratulations! You have completed all the questions.');
            // jQuery to show the custom alert box
            $('#custom-alert').show();
                updateMongostatus()
            // jQuery to hide the custom alert box
            $('#close-alert').on('click', function () {
                $('#custom-alert').hide();
            });
        }
    };
    Hash.prototype.resetQuestion = function ($question) {
        var activeQuestionClass = $question.attr('class').split(' ').find(c => c.startsWith('q'));
        if (activeQuestionClass && this.initialStates[activeQuestionClass]) { // Make sure activeQuestionClass and this.initialStates[activeQuestionClass] are defined
            $question.removeClass('correct incorrect');
            $question.html(this.initialStates[activeQuestionClass]); // Use this.initialStates here


        }
    };

    Hash.prototype.moveToNextQuestion = function ($currentQuestion) {
        $currentQuestion.removeClass('active').hide();
        var $nextQuestion = $currentQuestion.next('.question');
        if ($nextQuestion.length) {
            $nextQuestion.addClass('active').show();
        }
    };
    Hash.prototype.updateQuestionDisplay = function ($currentQuestion, totalQuestions, isNextQuestion) {
        var currentQuestionIndex = $currentQuestion.parent().children().index($currentQuestion);

        console.log("current Questions: ", currentQuestionIndex);
        // Update question count display
        $('#h1 .n0-i1 p').text(`${currentQuestionIndex + 1 + (isNextQuestion ? 1 : 0)} / ${totalQuestions}`);
    };
    // Make Hash globally accessible
    window.Hash = Hash;
})(jQuery);
