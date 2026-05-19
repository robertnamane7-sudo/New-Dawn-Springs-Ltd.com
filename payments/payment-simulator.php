<?php
// =====================================================
// NEW DAWN SPRINGS - PAYMENT SIMULATOR
// Simulates a payment gateway for testing purposes
// =====================================================

session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

// Require user to be logged in
requireLogin();

// Get cart total
$user_id = $_SESSION['user_id'];
$cart_total = getCartTotal($user_id);

// If cart is empty, redirect to cart page
if($cart_total <= 0) {
    redirectWithMessage('../cart/cart.php', 'Your cart is empty', 'warning');
}

// Get cart items for display
$cart_query = "SELECT c.*, p.product_name, p.price, p.capacity 
               FROM cart c 
               JOIN products p ON c.product_id = p.product_id 
               WHERE c.user_id = $user_id";
$cart_result = mysqli_query($conn, $cart_query);

// Calculate impact (20% of total)
$impact_amount = $cart_total * 0.20;
$education_share = $impact_amount * 0.5;
$medical_share = $impact_amount * 0.5;

$page_title = 'Payment Simulator';
require_once '../includes/header.php';
?>

<div class="container py-4">
    <div class="row">
        <div class="col-12 text-center mb-4">
            <h1 class="display-5 fw-bold">Payment Simulator</h1>
            <p class="text-muted">This is a test payment gateway. No real charges will be made.</p>
        </div>
    </div>
    
    <div class="row">
        <!-- Payment Form -->
        <div class="col-lg-7 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-credit-card me-2"></i> Test Payment Details</h5>
                </div>
                <div class="card-body">
                    <form id="payment-form" method="POST" action="process-payment.php">
                        <!-- Card Type Selection -->
                        <div class="mb-4">
                            <label class="form-label">Select Test Card</label>
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <div class="card border p-2 text-center card-type" data-card="visa">
                                        <i class="fab fa-cc-visa fa-2x text-primary"></i>
                                        <small>Visa</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card border p-2 text-center card-type" data-card="mastercard">
                                        <i class="fab fa-cc-mastercard fa-2x text-danger"></i>
                                        <small>Mastercard</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card border p-2 text-center card-type" data-card="amex">
                                        <i class="fab fa-cc-amex fa-2x text-info"></i>
                                        <small>American Express</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Card Details -->
                        <div class="mb-3">
                            <label for="card_number" class="form-label">Card Number</label>
                            <input type="text" class="form-control" id="card_number" name="card_number" 
                                   placeholder="4242 4242 4242 4242" value="4242 4242 4242 4242">
                            <small class="text-muted">Test: 4242 4242 4242 4242 (Visa)</small>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="expiry_date" class="form-label">Expiry Date</label>
                                <input type="text" class="form-control" id="expiry_date" name="expiry_date" 
                                       placeholder="MM/YY" value="12/25">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="cvv" class="form-label">CVV</label>
                                <input type="text" class="form-control" id="cvv" name="cvv" 
                                       placeholder="123" value="123">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="card_name" class="form-label">Name on Card</label>
                                <input type="text" class="form-control" id="card_name" name="card_name" 
                                       value="<?php echo $_SESSION['full_name']; ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="billing_zip" class="form-label">Billing ZIP Code</label>
                                <input type="text" class="form-control" id="billing_zip" name="billing_zip" 
                                       placeholder="ZIP Code" value="44101">
                            </div>
                        </div>
                        
                        <!-- Test Card Info Alert -->
                        <div class="alert alert-info mt-3">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Test Mode:</strong> Use any test card number. No real charge will be made.
                            <hr class="my-2">
                            <small class="d-block">
                                <strong>Test Cards:</strong><br>
                                Visa: 4242 4242 4242 4242 | Exp: Any future date | CVV: Any 3 digits<br>
                                Mastercard: 5555 5555 5555 4444 | Amex: 3782 822463 10005
                            </small>
                        </div>
                        
                        <input type="hidden" name="payment_method" id="payment_method" value="visa">
                        <input type="hidden" name="amount" value="<?php echo $cart_total; ?>">
                        
                        <button type="submit" class="btn btn-success btn-lg w-100" id="pay-button">
                            <i class="fas fa-lock me-2"></i> Pay K<?php echo number_format($cart_total, 2); ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Order Summary -->
        <div class="col-lg-5 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-shopping-bag me-2"></i> Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <?php while($item = mysqli_fetch_assoc($cart_result)): ?>
                        <div class="d-flex justify-content-between mb-2">
                            <div>
                                <strong><?php echo htmlspecialchars($item['product_name']); ?></strong>
                                <br>
                                <small class="text-muted"><?php echo $item['capacity']; ?> x <?php echo $item['quantity']; ?></small>
                            </div>
                            <span>K<?php echo number_format($item['quantity'] * $item['price'], 2); ?></span>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span>K<?php echo number_format($cart_total, 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping:</span>
                        <span class="text-success">Free</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax:</span>
                        <span>K0.00</span>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total:</strong>
                        <strong class="text-success fs-5">K<?php echo number_format($cart_total, 2); ?></strong>
                    </div>
                    
                    <!-- Impact Breakdown -->
                    <div class="alert alert-success mt-3">
                        <i class="fas fa-hand-holding-heart me-2"></i>
                        <strong>Your Impact Today:</strong>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between small">
                            <span>🌱 Education Fund:</span>
                            <span>K<?php echo number_format($education_share, 2); ?></span>
                        </div>
                        <div class="d-flex justify-content-between small">
                            <span>🏥 Medical Support:</span>
                            <span>K<?php echo number_format($medical_share, 2); ?></span>
                        </div>
                        <div class="d-flex justify-content-between small mt-2">
                            <span>Total Impact:</span>
                            <strong>K<?php echo number_format($impact_amount, 2); ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card-type {
    cursor: pointer;
    transition: all 0.2s ease;
}
.card-type:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
.card-type.selected {
    border-color: #2b6e3c;
    background-color: #e8f5e9;
}
</style>

<script>
$(document).ready(function() {
    // Card type selection
    $('.card-type').on('click', function() {
        $('.card-type').removeClass('selected');
        $(this).addClass('selected');
        
        let cardType = $(this).data('card');
        $('#payment_method').val(cardType);
        
        // Auto-fill card number based on selection
        if(cardType === 'visa') {
            $('#card_number').val('4242 4242 4242 4242');
        } else if(cardType === 'mastercard') {
            $('#card_number').val('5555 5555 5555 4444');
        } else if(cardType === 'amex') {
            $('#card_number').val('3782 822463 10005');
        }
    });
    
    // Format card number with spaces
    $('#card_number').on('input', function() {
        let value = $(this).val().replace(/\s/g, '');
        if(value.length > 0) {
            value = value.match(/.{1,4}/g).join(' ');
            $(this).val(value);
        }
    });
    
    // Format expiry date
    $('#expiry_date').on('input', function() {
        let value = $(this).val().replace(/\//g, '');
        if(value.length >= 2) {
            value = value.substring(0, 2) + '/' + value.substring(2, 4);
            $(this).val(value);
        }
    });
    
    // Only allow numbers for CVV
    $('#cvv').on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '').substring(0, 4);
    });
    
    // Form validation
    $('#payment-form').on('submit', function(e) {
        let isValid = true;
        let errors = [];
        
        let cardNumber = $('#card_number').val().replace(/\s/g, '');
        if(cardNumber.length < 15) {
            errors.push('Please enter a valid card number');
            $('#card_number').addClass('is-invalid');
            isValid = false;
        } else {
            $('#card_number').removeClass('is-invalid').addClass('is-valid');
        }
        
        let expiry = $('#expiry_date').val();
        if(!expiry.match(/^(0[1-9]|1[0-2])\/\d{2}$/)) {
            errors.push('Please enter a valid expiry date (MM/YY)');
            $('#expiry_date').addClass('is-invalid');
            isValid = false;
        } else {
            $('#expiry_date').removeClass('is-invalid').addClass('is-valid');
        }
        
        let cvv = $('#cvv').val();
        if(cvv.length < 3) {
            errors.push('Please enter a valid CVV');
            $('#cvv').addClass('is-invalid');
            isValid = false;
        } else {
            $('#cvv').removeClass('is-invalid').addClass('is-valid');
        }
        
        let cardName = $('#card_name').val().trim();
        if(cardName.length < 3) {
            errors.push('Please enter the name on card');
            $('#card_name').addClass('is-invalid');
            isValid = false;
        } else {
            $('#card_name').removeClass('is-invalid').addClass('is-valid');
        }
        
        if(!isValid) {
            e.preventDefault();
            let errorHtml = '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
            errorHtml += '<strong>Please fix the following:</strong><ul>';
            errors.forEach(function(error) {
                errorHtml += '<li>' + error + '</li>';
            });
            errorHtml += '</ul><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
            
            $('.payment-errors').remove();
            $('#payment-form').before('<div class="payment-errors">' + errorHtml + '</div>');
        } else {
            // Show processing state
            let payBtn = $('#pay-button');
            payBtn.html('<i class="fas fa-spinner fa-spin me-2"></i> Processing...');
            payBtn.prop('disabled', true);
        }
    });
    
    // Remove validation styling on input
    $('#payment-form input').on('input', function() {
        $(this).removeClass('is-invalid is-valid');
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>