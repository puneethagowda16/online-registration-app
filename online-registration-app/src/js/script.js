// JavaScript and jQuery code for handling form submission and validation

$(document).ready(function() {
    $('#registrationForm').on('submit', function(event) {
        event.preventDefault(); // Prevent default form submission

        // Validate form fields
        let isValid = true;
        $('input, select, textarea').each(function() {
            if ($(this).val() === '') {
                isValid = false;
                $(this).addClass('error'); // Add error class for styling
            } else {
                $(this).removeClass('error'); // Remove error class if valid
            }
        });

        if (isValid) {
            // Serialize form data
            let formData = $(this).serialize();

            // Send data to PHP script using AJAX
            $.ajax({
                type: 'POST',
                url: 'php/process_form.php',
                data: formData,
                success: function(response) {
                    // Redirect to display result page or show success message
                    window.location.href = 'php/display_result.php';
                },
                error: function() {
                    alert('There was an error processing your request. Please try again.');
                }
            });
        } else {
            alert('Please fill in all required fields.');
        }
    });
});