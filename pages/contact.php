<?php
// =====================================================
// NEW DAWN SPRINGS - CONTACT PAGE
// =====================================================

session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';

$page_title = 'Contact Us';
require_once '../includes/header.php';

$success_msg = '';
$error_msg = '';

// Handle contact form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);
    
    // Validate inputs
    if(empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error_msg = "Please fill in all fields.";
    } elseif(!validateEmail($email)) {
        $error_msg = "Please enter a valid email address.";
    } else {
        // Save to database
        $created_at = date('Y-m-d H:i:s');
        $status = 'unread';
        
        $insert_query = "INSERT INTO contact_messages (name, email, subject, message, status, created_at) 
                         VALUES ('$name', '$email', '$subject', '$message', '$status', '$created_at')";
        
        if(mysqli_query($conn, $insert_query)) {
            // Optional: Send email notification
            $to = "info@newdawnsprings.com";
            $email_subject = "New Contact Message: $subject";
            $email_body = "Name: $name\nEmail: $email\n\nMessage:\n$message";
            $headers = "Reply-To: $email";
            
            // Uncomment to enable email sending
            // mail($to, $email_subject, $email_body, $headers);
            
            $success_msg = "Thank you for your message! We'll get back to you soon.";
            
            // Clear form data
            $_POST = array();
        } else {
            $error_msg = "Error sending message. Please try again.";
        }
    }
}
?>

<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12 text-center">
        <h1 class="display-5 fw-bold">Contact Us</h1>
        <p class="lead">We'd love to hear from you</p>
        <p class="text-muted">Get in touch with questions, feedback, or partnership inquiries</p>
    </div>
</div>

<div class="row">
    <!-- Contact Form -->
    <div class="col-lg-7 mb-4">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="mb-3">Send Us a Message</h4>
                
                <?php if($success_msg): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i> <?php echo $success_msg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if($error_msg): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error_msg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" id="contact-form">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : (isset($_SESSION['full_name']) ? $_SESSION['full_name'] : ''); ?>" 
                                   required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : (isset($_SESSION['user_email']) ? $_SESSION['user_email'] : ''); ?>" 
                                   required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject *</label>
                        <select class="form-select" id="subject" name="subject" required>
                            <option value="">Select a subject...</option>
                            <option value="General Inquiry" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'General Inquiry') ? 'selected' : ''; ?>>General Inquiry</option>
                            <option value="Product Information" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Product Information') ? 'selected' : ''; ?>>Product Information</option>
                            <option value="Order Support" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Order Support') ? 'selected' : ''; ?>>Order Support</option>
                            <option value="Partnership" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Partnership') ? 'selected' : ''; ?>>Partnership / Bulk Orders</option>
                            <option value="Impact Collaboration" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Impact Collaboration') ? 'selected' : ''; ?>>Impact Collaboration</option>
                            <option value="Feedback" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Feedback') ? 'selected' : ''; ?>>Feedback / Suggestion</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="message" class="form-label">Message *</label>
                        <textarea class="form-control" id="message" name="message" rows="6" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                    </div>
                    
                    <?php if(!isLoggedIn()): ?>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="newsletter" name="newsletter">
                            <label class="form-check-label" for="newsletter">
                                Subscribe to our newsletter for impact updates
                            </label>
                        </div>
                    <?php endif; ?>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Contact Info -->
    <div class="col-lg-5 mb-4">
        <!-- Contact Details -->
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <h4 class="mb-3">Contact Information</h4>
                
                <div class="mb-4">
                    <div class="d-flex mb-3">
                        <div class="me-3">
                            <i class="fas fa-map-marker-alt fa-2x text-primary"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Our Location</h6>
                            <p class="text-muted mb-0">Goroka District, Eastern Highlands Province<br>Papua New Guinea</p>
                        </div>
                    </div>
                    
                    <div class="d-flex mb-3">
                        <div class="me-3">
                            <i class="fas fa-phone fa-2x text-primary"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Phone Number</h6>
                            <p class="text-muted mb-0">+675 1234 5678</p>
                            <p class="text-muted small">Mon-Fri, 9am - 5pm</p>
                        </div>
                    </div>
                    
                    <div class="d-flex mb-3">
                        <div class="me-3">
                            <i class="fas fa-envelope fa-2x text-primary"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Email Address</h6>
                            <p class="text-muted mb-0">info@newdawnsprings.com</p>
                            <p class="text-muted">support@newdawnsprings.com</p>
                        </div>
                    </div>
                </div>
                
                <hr>
                
                <div class="text-center">
                    <h6>Follow Us</h6>
                    <div class="d-flex justify-content-center gap-3 mt-2">
                        <a href="#" class="btn btn-outline-primary btn-sm rounded-circle" style="width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center;">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="btn btn-outline-info btn-sm rounded-circle" style="width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center;">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="btn btn-outline-danger btn-sm rounded-circle" style="width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center;">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="btn btn-outline-success btn-sm rounded-circle" style="width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center;">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Business Hours -->
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h5><i class="fas fa-clock me-2"></i> Business Hours</h5>
                <table class="table table-borderless small">
                    <tr>
                        <td>Monday - Friday:</td>
                        <td class="text-end">9:00 AM - 5:00 PM</td>
                    </tr>
                    <tr>
                        <td>Saturday:</td>
                        <td class="text-end">10:00 AM - 2:00 PM</td>
                    </tr>
                    <tr>
                        <td>Sunday:</td>
                        <td class="text-end">Closed</td>
                    </tr>
                    <tr>
                        <td>Public Holidays:</td>
                        <td class="text-end">Closed</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Map Section -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body p-0 overflow-hidden rounded">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d102637.21591035792!2d145.34583462439067!3d-6.083745878861947!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6f5f14c4b9b5d2a3%3A0x6e5a8e2f5c1d6b2!2sGoroka%2C%20Papua%20New%20Guinea!5e0!3m2!1sen!2s!4v1700000000000!5m2!1sen!2s" 
                    width="100%" 
                    height="300" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </div>
</div>

<!-- FAQ Section -->
<div class="row mt-5">
    <div class="col-12 text-center mb-4">
        <h3>Frequently Asked Questions</h3>
        <p class="text-muted">Quick answers to common questions</p>
    </div>
    
    <div class="col-md-6 mb-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h6><i class="fas fa-truck text-primary me-2"></i> Do you deliver nationwide?</h6>
                <p class="text-muted small mb-0">Yes! We deliver to all provinces within Papua New Guinea. Delivery times vary by location.</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h6><i class="fas fa-hand-holding-heart text-primary me-2"></i> How does the impact program work?</h6>
                <p class="text-muted small mb-0">20% of every purchase goes directly to education and medical support programs in Goroka District.</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h6><i class="fas fa-store text-primary me-2"></i> Where can I buy your products?</h6>
                <p class="text-muted small mb-0">You can purchase directly on our website or find us at selected retail stores in Goroka.</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h6><i class="fas fa-building text-primary me-2"></i> Are you looking for partners?</h6>
                <p class="text-muted small mb-0">Yes! We're always looking for retail partners and impact collaborators. Contact us for details.</p>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for form validation -->
<script>
$(document).ready(function() {
    $('#contact-form').on('submit', function(e) {
        let isValid = true;
        let errors = [];
        
        let name = $('#name').val().trim();
        if(name.length < 2) {
            errors.push('Please enter your full name');
            $('#name').addClass('is-invalid');
            isValid = false;
        } else {
            $('#name').removeClass('is-invalid').addClass('is-valid');
        }
        
        let email = $('#email').val().trim();
        let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if(!emailRegex.test(email)) {
            errors.push('Please enter a valid email address');
            $('#email').addClass('is-invalid');
            isValid = false;
        } else {
            $('#email').removeClass('is-invalid').addClass('is-valid');
        }
        
        let subject = $('#subject').val();
        if(subject === '') {
            errors.push('Please select a subject');
            $('#subject').addClass('is-invalid');
            isValid = false;
        } else {
            $('#subject').removeClass('is-invalid').addClass('is-valid');
        }
        
        let message = $('#message').val().trim();
        if(message.length < 10) {
            errors.push('Please enter a message (at least 10 characters)');
            $('#message').addClass('is-invalid');
            isValid = false;
        } else {
            $('#message').removeClass('is-invalid').addClass('is-valid');
        }
        
        if(!isValid) {
            e.preventDefault();
            let errorHtml = '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
            errorHtml += '<strong>Please fix the following:</strong><ul>';
            errors.forEach(function(error) {
                errorHtml += '<li>' + error + '</li>';
            });
            errorHtml += '</ul><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
            
            $('.validation-errors').remove();
            $('#contact-form').before('<div class="validation-errors">' + errorHtml + '</div>');
        }
    });
    
    // Remove validation styling on input
    $('#contact-form input, #contact-form select, #contact-form textarea').on('input change', function() {
        $(this).removeClass('is-invalid is-valid');
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>