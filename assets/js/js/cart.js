// =====================================================
// NEW DAWN SPRINGS - CART FUNCTIONALITY
// Handles: Add to cart, update quantity, remove items, cart count, checkout
// =====================================================

$(document).ready(function() {
    
    // ===== ADD TO CART =====
    $('.add-to-cart').click(function(e) {
        e.preventDefault();
        
        let productId = $(this).data('product-id');
        let quantity = $(this).data('quantity') || 1;
        let button = $(this);
        
        // Show loading state
        let originalText = button.html();
        button.html('<i class="fas fa-spinner fa-spin"></i> Adding...');
        button.prop('disabled', true);
        
        $.ajax({
            url: '../cart/add-to-cart.php',
            type: 'POST',
            data: { 
                product_id: productId, 
                quantity: quantity 
            },
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    // Show success message
                    showToast('success', response.message || 'Added to cart!');
                    
                    // Update cart count in navbar
                    updateCartCount();
                    
                    // Change button temporarily
                    button.html('<i class="fas fa-check"></i> Added!');
                    setTimeout(function() {
                        button.html(originalText);
                        button.prop('disabled', false);
                    }, 1500);
                } else {
                    showToast('error', response.message || 'Error adding to cart');
                    button.html(originalText);
                    button.prop('disabled', false);
                }
            },
            error: function() {
                showToast('error', 'Something went wrong. Please try again.');
                button.html(originalText);
                button.prop('disabled', false);
            }
        });
    });
    
    // ===== UPDATE CART QUANTITY =====
    $(document).on('change', '.cart-quantity', function() {
        let cartId = $(this).data('cart-id');
        let newQuantity = parseInt($(this).val());
        let row = $(this).closest('tr');
        
        if(newQuantity < 1) {
            newQuantity = 1;
            $(this).val(1);
        }
        
        $.ajax({
            url: '../cart/update-cart.php',
            type: 'POST',
            data: {
                cart_id: cartId,
                quantity: newQuantity
            },
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    // Update subtotal for this row
                    row.find('.item-subtotal').text('K' + response.item_subtotal.toFixed(2));
                    
                    // Update cart total
                    $('.cart-total').text('K' + response.cart_total.toFixed(2));
                    
                    // Update cart count in navbar
                    updateCartCount();
                    
                    showToast('success', 'Cart updated');
                } else {
                    showToast('error', response.message || 'Update failed');
                }
            }
        });
    });
    
    // ===== REMOVE FROM CART =====
    $(document).on('click', '.remove-from-cart', function(e) {
        e.preventDefault();
        
        let cartId = $(this).data('cart-id');
        let row = $(this).closest('tr');
        
        if(confirm('Remove this item from cart?')) {
            $.ajax({
                url: '../cart/remove-from-cart.php',
                type: 'POST',
                data: { cart_id: cartId },
                dataType: 'json',
                success: function(response) {
                    if(response.success) {
                        // Remove row with fade effect
                        row.fadeOut(300, function() {
                            $(this).remove();
                            
                            // Update cart total
                            $('.cart-total').text('K' + response.cart_total.toFixed(2));
                            
                            // Update cart count
                            updateCartCount();
                            
                            // If cart is empty, show empty message
                            if($('.cart-table tbody tr').length === 0) {
                                location.reload();
                            }
                        });
                        
                        showToast('success', 'Item removed');
                    } else {
                        showToast('error', response.message || 'Remove failed');
                    }
                }
            });
        }
    });
    
    // ===== APPLY COUPON =====
    $(document).on('click', '.apply-coupon', function() {
        let couponCode = $('#coupon-code').val();
        
        $.ajax({
            url: '../cart/apply-coupon.php',
            type: 'POST',
            data: { coupon_code: couponCode },
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    $('.discount-row').removeClass('d-none');
                    $('.discount-amount').text('-K' + response.discount.toFixed(2));
                    $('.cart-total').text('K' + response.new_total.toFixed(2));
                    showToast('success', 'Coupon applied!');
                } else {
                    showToast('error', response.message || 'Invalid coupon');
                }
            }
        });
    });
    
    // ===== UPDATE CART COUNT IN NAVBAR =====
    function updateCartCount() {
        $.ajax({
            url: '../cart/get-cart-count.php',
            dataType: 'json',
            success: function(response) {
                $('.cart-badge').remove();
                if(response.count > 0) {
                    $('.fa-shopping-cart').parent().append(
                        '<span class="cart-badge">' + response.count + '</span>'
                    );
                }
            }
        });
    }
    
    // ===== SHOW TOAST NOTIFICATION =====
    function showToast(type, message) {
        // Check if toast container exists, if not create it
        if($('.toast-container').length === 0) {
            $('body').append('<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1100;"></div>');
        }
        
        let bgClass = type === 'success' ? 'bg-success' : 'bg-danger';
        let icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
        
        let toast = $(`
            <div class="toast align-items-center text-white ${bgClass} border-0 mb-2" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="true" data-bs-delay="3000">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas ${icon} me-2"></i> ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        `);
        
        $('.toast-container').append(toast);
        let bsToast = new bootstrap.Toast(toast);
        bsToast.show();
        
        // Remove toast after it hides
        toast.on('hidden.bs.toast', function() {
            $(this).remove();
        });
    }
    
    // ===== LOAD CART SUMMARY ON CHECKOUT PAGE =====
    if($('#checkout-summary').length) {
        loadCheckoutSummary();
    }
    
    function loadCheckoutSummary() {
        $.ajax({
            url: '../cart/get-cart-summary.php',
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    let html = '';
                    response.items.forEach(function(item) {
                        html += `
                            <div class="d-flex justify-content-between mb-2">
                                <span>${item.product_name} (${item.quantity})</span>
                                <span>K${item.subtotal.toFixed(2)}</span>
                            </div>
                        `;
                    });
                    html += '<hr>';
                    html += `<div class="d-flex justify-content-between fw-bold">
                                <span>Total</span>
                                <span>K${response.total.toFixed(2)}</span>
                            </div>`;
                    
                    $('#checkout-summary').html(html);
                }
            }
        });
    }
    
    // ===== PROCESS CHECKOUT =====
    $('#checkout-form').submit(function(e) {
        e.preventDefault();
        
        let submitBtn = $(this).find('button[type="submit"]');
        let originalText = submitBtn.html();
        submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Processing...');
        submitBtn.prop('disabled', true);
        
        $.ajax({
            url: '../cart/process-checkout.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    showToast('success', 'Order placed successfully!');
                    setTimeout(function() {
                        window.location.href = '../order-confirmation.php?id=' + response.order_id;
                    }, 1500);
                } else {
                    showToast('error', response.message || 'Checkout failed');
                    submitBtn.html(originalText);
                    submitBtn.prop('disabled', false);
                }
            },
            error: function() {
                showToast('error', 'Something went wrong. Please try again.');
                submitBtn.html(originalText);
                submitBtn.prop('disabled', false);
            }
        });
    });
    
    // ===== INITIALIZE CART COUNT ON PAGE LOAD =====
    updateCartCount();
    
});