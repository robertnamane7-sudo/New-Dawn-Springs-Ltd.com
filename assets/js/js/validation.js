// =====================================================
// NEW DAWN SPRINGS - FORM VALIDATION
// =====================================================

$(document).ready(function() {
    
    // ===== REGISTRATION FORM VALIDATION =====
    $('#register-form').on('submit', function(e) {
        let isValid = true;
        let errors = [];
        
        // Full Name validation
        let fullName = $('#full_name').val().trim();
        if(fullName.length < 3) {
            errors.push('Full name must be at least 3 characters');
            $('#full_name').addClass('is-invalid');
            isValid = false;
        } else {
            $('#full_name').removeClass('is-invalid').addClass('is-valid');
        }
        
        // Email validation
        let email = $('#email').val().trim();
        let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if(!emailRegex.test(email)) {
            errors.push('Please enter a valid email address');
            $('#email').addClass('is-invalid');
            isValid = false;
        } else {
            $('#email').removeClass('is-invalid').addClass('is-valid');
        }
        
        // Phone validation
        let phone = $('#phone').val().trim();
        let phoneRegex = /^[0-9]{7,15}$/;
        if(!phoneRegex.test(phone)) {
            errors.push('Phone number must be 7-15 digits');
            $('#phone').addClass('is-invalid');
            isValid = false;
        } else {
            $('#phone').removeClass('is-invalid').addClass('is-valid');
        }
        
        // Password validation
        let password = $('#password').val();
        if(password.length < 6) {
            errors.push('Password must be at least 6 characters');
            $('#password').addClass('is-invalid');
            isValid = false;
        } else {
            $('#password').removeClass('is-invalid').addClass('is-valid');
        }
        
        // Confirm password validation
        let confirmPassword = $('#confirm_password').val();
        if(password !== confirmPassword) {
            errors.push('Passwords do not match');
            $('#confirm_password').addClass('is-invalid');
            isValid = false;
        } else if(confirmPassword.length > 0) {
            $('#confirm_password').removeClass('is-invalid').addClass('is-valid');
        }
        
        // Location validation
        let location = $('#location').val().trim();
        if(location.length < 2) {
            errors.push('Please enter your location');
            $('#location').addClass('is-invalid');
            isValid = false;
        } else {
            $('#location').removeClass('is-invalid').addClass('is-valid');
        }
        
        if(!isValid) {
            e.preventDefault();
            showValidationErrors(errors);
        }
    });
    
    // ===== LOGIN FORM VALIDATION =====
    $('#login-form').on('submit', function(e) {
        let isValid = true;
        let errors = [];
        
        let email = $('#email').val().trim();
        let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if(!emailRegex.test(email)) {
            errors.push('Please enter a valid email address');
            $('#email').addClass('is-invalid');
            isValid = false;
        } else {
            $('#email').removeClass('is-invalid').addClass('is-valid');
        }
        
        let password = $('#password').val();
        if(password.length < 1) {
            errors.push('Please enter your password');
            $('#password').addClass('is-invalid');
            isValid = false;
        } else {
            $('#password').removeClass('is-invalid').addClass('is-valid');
        }
        
        if(!isValid) {
            e.preventDefault();
            showValidationErrors(errors);
        }
    });
    
    // ===== CHECKOUT FORM VALIDATION =====
    $('#checkout-form').on('submit', function(e) {
        let isValid = true;
        let errors = [];
        
        // Full name
        let fullName = $('#full_name').val().trim();
        if(fullName.length < 3) {
            errors.push('Please enter your full name');
            $('#full_name').addClass('is-invalid');
            isValid = false;
        } else {
            $('#full_name').removeClass('is-invalid').addClass('is-valid');
        }
        
        // Email
        let email = $('#email').val().trim();
        let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if(!emailRegex.test(email)) {
            errors.push('Please enter a valid email address');
            $('#email').addClass('is-invalid');
            isValid = false;
        } else {
            $('#email').removeClass('is-invalid').addClass('is-valid');
        }
        
        // Phone
        let phone = $('#phone').val().trim();
        let phoneRegex = /^[0-9]{7,15}$/;
        if(!phoneRegex.test(phone)) {
            errors.push('Please enter a valid phone number');
            $('#phone').addClass('is-invalid');
            isValid = false;
        } else {
            $('#phone').removeClass('is-invalid').addClass('is-valid');
        }
        
        // Address
        let address = $('#address').val().trim();
        if(address.length < 5) {
            errors.push('Please enter your full address');
            $('#address').addClass('is-invalid');
            isValid = false;
        } else {
            $('#address').removeClass('is-invalid').addClass('is-valid');
        }
        
        if(!isValid) {
            e.preventDefault();
            showValidationErrors(errors);
            $('html, body').animate({ scrollTop: 0 }, 500);
        }
    });
    
    // ===== REVIEW FORM VALIDATION =====
    $('#review-form').on('submit', function(e) {
        let isValid = true;
        let errors = [];
        
        let rating = $('input[name="rating"]:checked').val();
        if(!rating) {
            errors.push('Please select a rating');
            isValid = false;
        }
        
        let comment = $('#comment').val().trim();
        if(comment.length < 10) {
            errors.push('Please write a review of at least 10 characters');
            $('#comment').addClass('is-invalid');
            isValid = false;
        } else {
            $('#comment').removeClass('is-invalid').addClass('is-valid');
        }
        
        if(!isValid) {
            e.preventDefault();
            showValidationErrors(errors);
        }
    });
    
    // ===== PROFILE EDIT FORM VALIDATION =====
    $('#profile-form').on('submit', function(e) {
        let isValid = true;
        let errors = [];
        
        let fullName = $('#full_name').val().trim();
        if(fullName.length < 3) {
            errors.push('Full name must be at least 3 characters');
            $('#full_name').addClass('is-invalid');
            isValid = false;
        } else {
            $('#full_name').removeClass('is-invalid').addClass('is-valid');
        }
        
        let phone = $('#phone').val().trim();
        let phoneRegex = /^[0-9]{7,15}$/;
        if(!phoneRegex.test(phone)) {
            errors.push('Please enter a valid phone number');
            $('#phone').addClass('is-invalid');
            isValid = false;
        } else {
            $('#phone').removeClass('is-invalid').addClass('is-valid');
        }
        
        let location = $('#location').val().trim();
        if(location.length < 2) {
            errors.push('Please enter your location');
            $('#location').addClass('is-invalid');
            isValid = false;
        } else {
            $('#location').removeClass('is-invalid').addClass('is-valid');
        }
        
        if(!isValid) {
            e.preventDefault();
            showValidationErrors(errors);
        }
    });
    
    // ===== REAL-TIME VALIDATION =====
    $('#email').on('blur', function() {
        let email = $(this).val().trim();
        let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if(emailRegex.test(email)) {
            $(this).removeClass('is-invalid').addClass('is-valid');
            checkEmailAvailability(email);
        } else if(email.length > 0) {
            $(this).removeClass('is-valid').addClass('is-invalid');
        }
    });
    
    $('#password').on('keyup', function() {
        let password = $(this).val();
        if(password.length >= 6) {
            $(this).removeClass('is-invalid').addClass('is-valid');
        } else if(password.length > 0) {
            $(this).removeClass('is-valid').addClass('is-invalid');
        }
    });
    
    $('#confirm_password').on('keyup', function() {
        let password = $('#password').val();
        let confirm = $(this).val();
        if(password === confirm && confirm.length > 0) {
            $(this).removeClass('is-invalid').addClass('is-valid');
        } else if(confirm.length > 0) {
            $(this).removeClass('is-valid').addClass('is-invalid');
        }
    });
    
    // ===== HELPER FUNCTIONS =====
    function showValidationErrors(errors) {
        let errorHtml = '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
        errorHtml += '<strong>Please fix the following errors:</strong><ul>';
        errors.forEach(function(error) {
            errorHtml += '<li>' + error + '</li>';
        });
        errorHtml += '</ul><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        
        $('.validation-errors').remove();
        $('form').first().before('<div class="validation-errors">' + errorHtml + '</div>');
        
        $('html, body').animate({ scrollTop: 0 }, 300);
    }
    
    function checkEmailAvailability(email) {
        if(email && email.includes('@')) {
            $.ajax({
                url: '../user/check-email.php',
                type: 'POST',
                data: { email: email },
                success: function(response) {
                    if(response === 'exists') {
                        $('#email').removeClass('is-valid').addClass('is-invalid');
                        $('#email-error').remove();
                        $('#email').after('<small id="email-error" class="text-danger">Email already registered</small>');
                    }
                }
            });
        }
    }
    
    // ===== REMOVE VALIDATION ON INPUT =====
    $('input, select, textarea').on('input', function() {
        $(this).removeClass('is-invalid is-valid');
    });
    
});