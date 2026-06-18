jQuery(document).ready(function($) {
    var sortableContainer = $('#activities-sortable-container');
    sortableContainer.sortable({
        axis: 'xy',
        start: function(event, ui) {
            ui.item.css('background-color', '#f0f0f0'); // Change bg on select or drag
        },
        stop: function(event, ui) {
            ui.item.css('background-color', ''); // Reset bg after drag
        },
        update: function(event, ui) {
            var activityOrder = $(this).sortable('toArray');
            $.post(my_script_data.ajaxurl, {
                action: 'el_update_activity_order',
                order: activityOrder,
                post_id: my_script_data.post_id,
                security: my_script_data.security
            });
            // Update activity numbers
            updateactivityNumbers();
        }
    });

    sortableContainer.on('click', '.delete-activity-slot', function() {
        var slotId = $(this).data('slot-id');
        console.log('Deleting slot:', slotId);
        $.ajax({
            url: ajaxurl, // This variable is automatically defined by WordPress
            type: 'POST',
            data: {
                action: 'delete_activity_slot',
                slot_id: slotId
            },
            success: function(response) {
                if (response.success) {
                    // Remove the slot from the DOM
                    $('[data-slot-id="' + slotId + '"]').parent().remove();
                } else {
                    // Handle the error
                    console.error('Failed to delete slot:', response.data);
                }
            }
        });
        $(this).parent().remove();
        // Trigger the update event manually to update the order of the activities
        sortableContainer.trigger('sortupdate');
        updateactivityNumbers();
    });

// Update activity numbers
function updateactivityNumbers() {
    $('.activity-slot').each(function(index) {
        $(this).find('h4').text('activity ' + (index + 1));
    });
    // Update total number of activities
    var totalactivities = $('.activity-slot').length;
    $('#total-activities').val(totalactivities);
    // Update the min attribute
    $('#total-activities').attr('min', totalactivities);
}

$('#add-activity-slot').on('click', function() {
    var currentactivities = $('#activities-sortable-container').children().length;
    var newactivityIndex = currentactivities + 1; // Calculate the index for the new activity
    console.log('Current activities: ' + currentactivities);

    $.post(my_script_data.ajaxurl, {
        action: 'el_add_new_activity_slot',
        index: newactivityIndex, // Use the new activity index
        post_id: my_script_data.post_id,
        security: my_script_data.add_slot_security
    }).done(function(response) {
        $('#activities-sortable-container').append(response);
        updateactivityNumbers(); // Call updateactivityNumbers after the new activity is added
    });
});

$('#total-activities').on('change', function() {
    var newTotal = $(this).val();
    var currentTotal = $('#activities-sortable-container').children().length;

    if (newTotal > currentTotal) {
        // Add new slots
        for (var i = currentTotal; i < newTotal; i++) {
            $.post(my_script_data.ajaxurl, {
                action: 'el_add_new_activity_slot',
                index: i,
                post_id: my_script_data.post_id,
                security: my_script_data.add_slot_security
            }, function(response) {
                $('#activities-sortable-container').append(response);
                updateactivityNumbers();
            });
        }
    } else if (newTotal < currentTotal) {
        // Remove excess slots
        $('#activities-sortable-container').children().slice(newTotal).remove();
        updateactivityNumbers();
    }
});

    // Make the questions sortable
    var sortableContainer = $('#questions-sortable-container');

    sortableContainer.sortable({
        axis: 'xy',
        start: function(event, ui) {
            ui.item.css('background-color', '#f0f0f0'); // Change bg on select or drag
        },
        stop: function(event, ui) {
            ui.item.css('background-color', ''); // Reset bg after drag
        },
        update: function(event, ui) {
            // Update question numbers
            updateQuestionNumbers();
        }
    });

    $('#questions-sortable-container').on('click', '.delete-question', function(e) {
        e.preventDefault(); // Stop the default action of the button click event
        $(this).parent().remove();
        updateQuestionNumbers(); // Call updateQuestionNumbers after a question is deleted
    });
    
    // Update question numbers
    function updateQuestionNumbers() {
        $('.question-slot').each(function(index) {
            $(this).find('h4').text('Question ' + (index + 1));
        });
    }

    $('#add-question-slot').on('click', function(e) {
        e.preventDefault();
        var currentQuestions = $('#questions-sortable-container').children().length;
        var newQuestionIndex = currentQuestions + 1; // Calculate the index for the new question
    
        var newQuestionHTML = '<div class="question-slot"><h4>Question ' + newQuestionIndex + '</h4><textarea name="el_question_' + newQuestionIndex + '" class="el_textarea"></textarea><button type="button" class="delete-question-slot">Delete</button></div>';
        $('#questions-sortable-container').append(newQuestionHTML);
    
        var newTextArea = $('#questions-sortable-container textarea').last()[0];
        initializeCodeMirror(newTextArea);
    
        updateQuestionNumbers(); // Call updateQuestionNumbers after the new question is added
    });
    $('.el_textarea.codeMir').each(function() {
        initializeCodeMirror(this);
    });
    function initializeCodeMirror(textareaElement) {
        var codeMirrorSettings = wp.codeEditor.defaultSettings ? _.clone(wp.codeEditor.defaultSettings) : {};
        codeMirrorSettings.codemirror = _.extend({}, codeMirrorSettings.codemirror, {
            mode: 'htmlmixed',
            lineNumbers: true,
            indentUnit: 2,
            tabSize: 2,
            lint: false, // Disable lint marker
            theme: 'solarized dark'
        });
        wp.codeEditor.initialize(textareaElement, codeMirrorSettings);
    }
    $("#el_count_button").click(function() {
        // AJAX request to trigger the count operation
        $.post(el_script_vars.ajaxurl, {
            action: "el_count_activities",
            post_id: $(this).data('post-id'),
            nonce: el_script_vars.nonce
        }, function(response) {
            // Update the counts
            $("#el_total_activities").text(response.total_activities);
        }, "json");
    });

    $('#el_upload_image_button').click(function(e) {
        e.preventDefault();
        var image_ids = $('#el_image_ids').val().split(',').map(function(id) {
            return parseInt(id, 10);
        });
    
        var file_frame = wp.media.frames.file_frame = wp.media({
            title: 'Upload Practice',
            button: {
                text: 'Attach to Lesson'
            },
            multiple: true
        });
    
        file_frame.on('open', function() {
            var selection = file_frame.state().get('selection');
            image_ids.forEach(function(id) {
                var attachment = wp.media.attachment(id);
                attachment.fetch();
                selection.add(attachment ? [attachment] : []);
            });
        });
    
        file_frame.on('select', function() {
            var selection = file_frame.state().get('selection');
            var image_ids = [];
            $('#el_uploaded_images').empty();
            selection.map(function(attachment) {
                attachment = attachment.toJSON();
                image_ids.push(attachment.id);
                $('#el_uploaded_images').append('<div><img src="' + attachment.url + '" style="max-width:100%;"></div>');
            });
            $('#el_image_ids').val(image_ids.join(','));
        });
    
        file_frame.open();
    });
});