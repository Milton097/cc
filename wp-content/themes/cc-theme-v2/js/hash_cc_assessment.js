/*
 * Hash  v0.7.0
 * Copyright 2023 HashHackCode, LLP.
 */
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

    if (parsedData != null) {
        // Check if the current activity is already completed
        let isActivityCompleted = documentData.Modules.some(module => module.total_activities.some(activity => activity.activity_id === current_activity_id && activity.activity_completed));
        
        // Only update if the current activity is not completed
        if (!isActivityCompleted) {
            // Update the activity in the documentData object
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

            // Update skills
            let skillLocalStorage = JSON.parse(localStorage.getItem('skillData'));
            skillLocalStorage = skillLocalStorage.filter(it => it.activity_id === current_activity_id);
            console.log(skillLocalStorage);

            for (let j = 0; j < skillLocalStorage.length; j++) {
                let skillCode = skillLocalStorage[j].skill_code;
                let i = extractNumberFromString(skillCode); 
                if (i === null) {
                    console.error(`Invalid skill code: ${skillCode}`);
                    continue; // Skip this skill if i is null
                }
                let level = skillLocalStorage[j].skill_level;
                let key1 = `skill${i.toString()}`;
                let key2 = `sk${level}`;
                
                if (!documentData.Skills[i - 1] || !documentData.Skills[i - 1][key1]) {
                    console.error(`Invalid skill structure for skill code: ${skillCode}`);
                    continue; // Skip if the skill structure is invalid
                }

                documentData.Skills[i - 1][key1][key2] = true;
            }

            // Update the document in the original parsedData object
            parsedData = documentData;

            // Store the updated parsedData object back in sessionStorage
            let updatedData = JSON.stringify(parsedData);
            sessionStorage.setItem('studentData', updatedData);

            console.log(parsedData);

            // Perform fetch request only if the activity was updated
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
}

function extractNumberFromString(str) {
    const matches = str.match(/\d+$/);
    return matches ? parseInt(matches[0], 10) : null;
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

        let track3Data = JSON.parse(
            sessionStorage.getItem('track3_studentData_' + moduleCode)
        );

        if (track3Data) {

            let activities = track3Data.Modules[0].total_activities;

            let currentIndex = activities.findIndex(
                act => String(act.activity_id) === String(activity_id)
            );

            if (currentIndex !== -1) {
                activities[currentIndex].activity_completed = true;
            }

            sessionStorage.setItem(
                'track3_studentData_' + moduleCode,
                JSON.stringify(track3Data)
            );
        }
    })
    .catch(err => console.error('Track 3 SQL update error', err));
}


(function ($) {
    function Hash(config) {
        this.config = config;
        this.clickedDotsSequence = [];
        this.initialStates = {};
        this.init();
    }

    Hash.prototype.init = function () {
        var _this = this;
        var lastClickedRef = null;
        var lastClickedRefTileClass = null;
        var lastClickedRefTileColorClass = null;
        var lastClickedRefOptionClass = null;
        var lastDotIndex = 0;


        $(document).ready(function ($) {
            // Initialize worksheet results object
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

        
    $(function () {
      const $container = $("section.assessment");
      const $prevBtn = $("#prevBtn");
      const $nextBtn = $("#nextBtn");
      const $submit = $("#submit");

      // Recompute questions collection each time (handles dynamic changes)
      function questions() {
        return $container.find(".question");
      }

      // start index from active question (fallback to 0)
      let currentIndex = (() => {
        const qs = questions();
        const idx = qs.index(qs.filter(".active").first());
        return idx === -1 ? 0 : idx;
      })();

      function isAnswered($q) {
        return !!(
          $q &&
          ($q.data("answered") === true || $q.hasClass("correct"))
        );
      }

      function updatePageNumber() {
        const total = questions().length;
        $(".page-number").html(
          currentIndex + 1 + ' <span class="divider">/</span> ' + total
        );
      }

      function updateButtons() {
        const qs = questions();
        const total = qs.length;
        // keep index within bounds
        if (currentIndex < 0) currentIndex = 0;
        if (currentIndex > total - 1) currentIndex = Math.max(0, total - 1);

        const $cur = qs.eq(currentIndex);
        const answered = isAnswered($cur);

        const prevDisabled = currentIndex === 0;
        const nextDisabled = currentIndex === total - 1 || !answered;

        // visual + aria
        $prevBtn
          .toggleClass("disabled", prevDisabled)
          .attr("aria-disabled", prevDisabled);
        $nextBtn
          .toggleClass("disabled", nextDisabled)
          .attr("aria-disabled", nextDisabled);

        // keep native disabled prop in sync only if element is <button>
        if ($prevBtn.is("button")) $prevBtn.prop("disabled", prevDisabled);
        if ($nextBtn.is("button")) $nextBtn.prop("disabled", nextDisabled);

        updatePageNumber();

        // helpful debugging log
        console.log("NAV:updateButtons", {
          currentIndex,
          total,
          answered,
          prevEnabled: currentIndex > 0,
          nextEnabled: currentIndex < total - 1 && answered,
          activeId: $cur.attr("id") || null,
        });
      }

      function showQuestion(index) {
        const qs = questions();
        if (!qs.length) return;
        if (index < 0) index = 0;
        if (index > qs.length - 1) index = qs.length - 1;

        qs.removeClass("active").hide();
        qs.eq(index).addClass("active").show();
        currentIndex = index;
        updateButtons();
      }

      // attach handlers
      $prevBtn.off(".nav").on("click.nav", function (e) {
        e.preventDefault();
        // If it's a <button> and native disabled is true, the click may not fire — check class/prop defensively.
        if ($(this).hasClass("disabled") || $(this).prop("disabled")) return;
        showQuestion(currentIndex - 1);
      });

      $nextBtn.off(".nav").on("click.nav", function (e) {
        e.preventDefault();
        if ($(this).hasClass("disabled") || $(this).prop("disabled")) return;
        showQuestion(currentIndex + 1);
      });

      // If submit changes answer state asynchronously, wait a touch then re-evaluate
      $submit.off(".navRefresh").on("click.navRefresh", function () {
        setTimeout(function () {
          // try to re-sync index to whichever question is active now
          const qs = questions();
          const idx = qs.index(qs.filter(".active").first());
          if (idx !== -1) currentIndex = idx;
          updateButtons();
        }, 50);
      });

      // keyboard support, but ignore when typing in inputs/textareas/selects
      $(document)
        .off(".navKeys")
        .on("keydown.navKeys", function (e) {
          const tag = (e.target && e.target.tagName) || "";
          if (/input|textarea|select/i.test(tag)) return;

          if (
            (e.key === "ArrowLeft" || e.key === "ArrowUp") &&
            !$prevBtn.hasClass("disabled") &&
            !$prevBtn.prop("disabled")
          ) {
            $prevBtn.trigger("click");
          } else if (
            (e.key === "ArrowRight" || e.key === "ArrowDown") &&
            !$nextBtn.hasClass("disabled") &&
            !$nextBtn.prop("disabled")
          ) {
            $nextBtn.trigger("click");
          }
        });

      // init
      showQuestion(currentIndex);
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

            // case 'fill':
            //     userAnswer = $question.find('.ans-fill').text().toLowerCase().replace(/[\s\uFEFF\xA0]+/g, '');
            //     userAnswer = userAnswer === "" ? null : userAnswer;
            //     isCorrect = userAnswer === correctAnswer;
            //     console.log("User Answer: ", userAnswer);
            //     console.log("Correct Answer: ", correctAnswer);
            //     console.log("Is Correct: ", isCorrect);
            //     break;

            //    case 'fill':
            //     const $fields = $question.find('.ans-fill.ref-line');

            //     if ($fields.length > 0) {
            //         const answers = correctAnswer.split(',').map(a => a.trim().toLowerCase());

            //         if ($fields.length !== answers.length) {
            //             console.warn('Mismatch between number of input fields and answers');
            //             isCorrect = false;
            //             return false;
            //         }

            //         isCorrect = true;

            //         $fields.each(function (index) {
            //             const userVal = $(this).text().replace(/\u00A0/g, '').trim().toLowerCase();
            //             const correctVal = answers[index] || '';

            //             if (userVal !== correctVal) {
            //                 isCorrect = false;
            //                 return false;
            //             }
            //         });
            //     } else {
            //         const userAnswer = $question.find('.ans-fill').text()
            //             .replace(/\u00A0/g, '')
            //             .replace(/\s+/g, '')    // strip all whitespace
            //             .toLowerCase()
            //             .trim();

            //         const cleanCorrect = correctAnswer
            //             .replace(/\s+/g, '')
            //             .toLowerCase()
            //             .trim();

            //         isCorrect = userAnswer === cleanCorrect;
            //     }
            //     break;

            // case 'match':
            //     totalMatches = $question.find('.ans-ref').length;
            //     $(this).find('.ans-ref').each(function () {
            //         var refMatchClass = $(this).attr('class').split(' ').find(c => c.startsWith('match-'));
            //         var refMatchValue = $(this).data('match');
            //         var matchedElement = $('.ans-match.' + refMatchClass);

            //         if (matchedElement.length && matchedElement.data('match') === refMatchValue) {
            //             correctMatchAnswers++;
            //             $(this).addClass('correct').removeClass('incorrect');
            //             matchedElement.addClass('correct').removeClass('incorrect');
            //         } else {
            //             allMatchesCorrect = false;
            //             $(this).addClass('incorrect').removeClass('correct');
            //             if (matchedElement.length) {
            //                 matchedElement.addClass('incorrect').removeClass('correct');
            //             }
            //         }
            //     });
            //     isCorrect = allMatchesCorrect;
            //     break;

            case 'fill':
                const $fields = $question.find('.ans-fill.ref-line');
                const isMultivalue = $question.find('.answer').hasClass('multi-value');

                if ($fields.length > 0) {
                    let answers = [];

                    if (isMultivalue) {
                        // Don't split by comma, treat as single full answer
                        answers = [correctAnswer.trim().toLowerCase()];
                    } else {
                        answers = correctAnswer.split(',').map(a => a.trim().toLowerCase());
                    }

                    if ($fields.length !== answers.length) {
                        console.warn('Mismatch between number of input fields and answers');
                        isCorrect = false;
                        return false;
                    }

                    isCorrect = true;

                    $fields.each(function (index) {
                        const userVal = $(this).text().replace(/\u00A0/g, '').trim().toLowerCase();
                        const correctVal = answers[index] || '';

                        if (userVal !== correctVal) {
                            isCorrect = false;
                            return false;
                        }
                    });
                } else {
                    const userAnswer = $question.find('.ans-fill').text()
                        .replace(/\u00A0/g, '')
                        .replace(/\s+/g, '')    // strip all whitespace
                        .toLowerCase()
                        .trim();

                    const cleanCorrect = correctAnswer
                        .replace(/\s+/g, '')
                        .toLowerCase()
                        .trim();

                    isCorrect = userAnswer === cleanCorrect;
                }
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
    // Hash.prototype.checkAnswers = function () {
    //     var _this = this;

    //     $('section.assessment').each(function () {
    //         var totalQuestions = $(this).find('.question').length;
    //         var allQuestions = $(this).find('.question');

    //         var $currentQuestion = allQuestions.filter('.active');
    //         var $nextQuestion = $currentQuestion.next('.question');
    //         console.log("Next Question: ", $nextQuestion);
    //         var result = _this.checkQuestion($currentQuestion);
    //         var isCorrect = result.isCorrect; // Extract the isCorrect value from the object

    //         if (isCorrect) {
    //             $currentQuestion.addClass('correct').removeClass('incorrect');
    //             $("#congrats-popup").html('<img src="https://www.freepnglogos.com/uploads/tick-png/check-mark-tick-vector-graphic-21.png" class="result-image" />'); // Set the content of the dialog box to the correct image
    //             // if ($nextQuestion.length) {
    //             //     $("#congrats-popup").dialog("open");
    //             //     _this.updateQuestionDisplay($currentQuestion, totalQuestions, true);
    //             //     _this.moveToNextQuestion($currentQuestion); // Move this line here
    //             //     updateDatabaseForQuestion(); // Case 1: Update the database for a question
    //             // } else {
    //             //     QuestionCompleted(); // Case 2: Update the database for the last question
    //             //     $('.popup').css('display', 'block');
    //             //     console.log("Worksheet completed done"); // --//
    //             // }
    //             $("#congrats-popup").dialog({
    //                 close: function(){
    //                     if ($nextQuestion.length) { 
    //                 _this.updateQuestionDisplay($currentQuestion, totalQuestions, true);
    //                 _this.moveToNextQuestion($currentQuestion); // Move this line here
    //                 updateDatabaseForQuestion(); // Case 1: Update the database for a question
                   
    
    //             }else {
    //                 QuestionCompleted(); // Case 2: Update the database for the last question
    //             //     $('.popup').css('display', 'block');
    //             //     console.log("Worksheet completed done"); // --//
                  
    //                 document.getElementById('custom-alert').style.display = 'flex';
                
    //                 // jQuery to hide the custom alert box
    //                 $('#close-alert').on('click', function() {
    //                     $('#custom-alert').hide();
    //                 });
    //             }
    //                 }
    //             }).dialog("open");
    //         } else {
    //             $currentQuestion.addClass('incorrect').removeClass('correct');
    //             $("#congrats-popup").html('<img src="https://el.hashhackcode.com/wp-content/themes/early-l/early-logic/img/wrong.png" class="result-image" />'); // Set the content of the dialog box to the incorrect image
    //             $("#congrats-popup").dialog("open");
    //         }
    //     });
    //     function QuestionCompleted() {
    //         // Show completion text or perform any other action
    //         // alert('Congratulations! You have completed all the questions.');
    //         // jQuery to show the custom alert box
    //         $('#custom-alert').show();
    //             updateMongostatus();
    //         // jQuery to hide the custom alert box
    //         $('#close-alert').on('click', function () {
    //             $('#custom-alert').hide();
    //         });
    //     }
    // };

     Hash.prototype.checkAnswers = function () {
        var _this = this;

        $('section.assessment').each(function () {
            var totalQuestions = $(this).find('.question').length;
            var allQuestions = $(this).find('.question');

            var $currentQuestion = allQuestions.filter('.active');
            var $nextQuestion = $currentQuestion.next('.question');
            var result = _this.checkQuestion($currentQuestion);
            var isCorrect = result.isCorrect;

            //  attempts count
            var attemptCount = $currentQuestion.data('attempts') || 0;
            attemptCount++;
            $currentQuestion.data('attempts', attemptCount);
            // 
            if (isCorrect) {
                $currentQuestion.addClass('correct').removeClass('incorrect');
                $("#congrats-popup").html('<img src="https://cc.hashhackcode.com/wp-content/themes/cc-theme-v2/img/correct.png" class="result-image" />');

                if ($nextQuestion.length) {
                    $("#congrats-popup").dialog("open");
                    _this.updateQuestionDisplay($currentQuestion, totalQuestions, true);
                    _this.moveToNextQuestion($currentQuestion);
                    updateDatabaseForQuestion();
                } else {
                    QuestionCompleted();
                    $('.popup').css('display', 'block');
                    console.log("Worksheet completed done");
                }

            } else {
                $currentQuestion.addClass('incorrect').removeClass('correct');
                $("#congrats-popup").html('<img src="https://el.hashhackcode.com/wp-content/themes/early-l/early-logic/img/wrong.png" class="result-image" />');
                $("#congrats-popup").dialog("open");

                //  SHOW HINT AFTER 3 ATTEMPTS
                if (attemptCount >= 3) {
                    $('#congrats-popup').off('click.hint').on('click.hint', function () {
                        showHint($currentQuestion);
                        $(this).off('click.hint');

                    });
                }
            }
        });

        function showHint($question) {
            const $answerBox = $question.find('.answer');
            const correctAnswer = $answerBox.data('answer');
            if (!correctAnswer) return;

            // refline
            const $fields = $answerBox.find('.ans-fill.ref-line');
            if ($fields.length > 0) {

                // Split answers by comma and trim
                // const answerStr = String(correctAnswer); // Convert to string
                // const answers = answerStr.split(',').map(a => a.trim()); // Use answerStr here
                const isMultivalue = $answerBox.hasClass('multi-value');
                const answerStr = String(correctAnswer); // Convert to string
                const answers = isMultivalue ? [answerStr.trim()] : answerStr.split(',').map(a => a.trim());
                if ($fields.length !== answers.length) {
                    console.warn('Mismatch between number of answer parts and input fields');

                }

                $fields.each(function (index) {
                    const $field = $(this);
                    // Normalize user input: remove non-breaking spaces, then trim
                    const userVal = $field.text().replace(/\u00A0/g, '').trim();
                    const correct = answers[index] || '';

                    console.log(`Field ${index}: user="${userVal}", correct="${correct}"`); // debug

                    if (userVal !== correct) {
                        const greenSpan = `<span class="hint-green" data-index="${index}" style="color:#3c763d; cursor:pointer;">${correct}</span>`;
                        $field.replaceWith(greenSpan);
                    }
                });

                $answerBox.find('.hint-green').off('click').on('click', function () {
                    $answerBox.find('.hint-green').each(function () {
                        const index = $(this).data('index');

                        const $newInput = $('<div contenteditable="true" class="ans-fill ref-line" data-index="' + index + '"></div>');

                        // empty::before shows the dash
                        $(this).replaceWith($newInput);
                    });

                    //  Focus the first empty field 
                    const $focusTarget = $answerBox.find('.ans-fill.ref-line').filter(function () {
                        return $(this).text().trim() === '';
                    }).first();

                    if ($focusTarget.length) {
                        $focusTarget.focus();
                    }
                });

                return; // hint displayed, exit function
            }

            // Pre tag
            const $hint = $question.find('.ans-hint-code');
            const $input = $question.find('.user-input');

            if ($hint.length && $input.length) {
                $input.hide();
                $hint.fadeIn();

                $hint.off('click').on('click', function () {
                    $hint.hide();
                    $input.fadeIn();
                });
            }
            // choice
            if ($question.attr('data-question') === 'select') {
                const correctText = $answerBox.attr('data-answer').trim(); // Get the correct answer

                $answerBox.find('.ans-select').each(function () {
                    const $option = $(this);
                    const optionText = $option.text().trim();

                    // If this option is the correct one, highlight it
                    if (optionText === correctText) {
                        $option.css({
                            borderColor: '#3c763d',
                            color: '#3c763d',
                            fontWeight: '600',
                            cursor: 'pointer'
                        }).addClass('hint-pulse'); // Optional: subtle animation
                    }

                    // All options (correct or wrong) should be clickable
                    $option.off('click').on('click', function () {
                        // Reset all options (remove hint styles)
                        $answerBox.find('.ans-select').css({
                            borderColor: '',
                            color: '',
                            fontWeight: ''
                        }).removeClass('hint-pulse');
                    });
                });

                return;
            }

            function escapeHTML(str) {
                return str.replace(/[&<>'"]/g, tag => (
                    { '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;' }[tag] || tag
                ));
            }
        }

        function QuestionCompleted() {
            $('#custom-alert').show();
            updateMongostatus();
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
