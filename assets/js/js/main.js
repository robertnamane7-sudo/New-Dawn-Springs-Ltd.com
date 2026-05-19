// =====================================================
// NEW DAWN SPRINGS - MAIN SCRIPTS
// General interactive functionality
// =====================================================

$(document).ready(function() {
    
    // ===== MOBILE MENU TOGGLE =====
    $('.navbar-toggler').on('click', function() {
        $('.navbar-collapse').toggleClass('show');
    });
    
    // ===== SMOOTH SCROLLING =====
    $('a[href*="#"]:not([href="#"])').on('click', function(e) {
        if(location.pathname.replace(/^\//, '') === this.pathname.replace(/^\//, '') 
            && location.hostname === this.hostname) {
            let target = $(this.hash);
            if(target.length) {
                e.preventDefault();
                $('html, body').animate({
                    scrollTop: target.offset().top - 80
                }, 800);
            }
        }
    });
    
    // ===== BACK TO TOP BUTTON =====
    let backToTop = $('#back-to-top');
    
    $(window).on('scroll', function() {
        if($(this).scrollTop() > 300) {
            backToTop.fadeIn();
        } else {
            backToTop.fadeOut();
        }
    });
    
    backToTop.on('click', function(e) {
        e.preventDefault();
        $('html, body').animate({ scrollTop: 0 }, 500);
    });
    
    // ===== PRODUCT QUANTITY INCREMENT/DECREMENT =====
    $('.qty-btn').on('click', function() {
        let input = $(this).siblings('.qty-input');
        let currentVal = parseInt(input.val());
        
        if($(this).hasClass('plus')) {
            input.val(currentVal + 1);
        } else if($(this).hasClass('minus') && currentVal > 1) {
            input.val(currentVal - 1);
        }
        
        input.trigger('change');
    });
    
    // ===== TOOLTIP INITIALIZATION =====
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // ===== POPOVER INITIALIZATION =====
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function(popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
    
    // ===== AUTO-HIDE ALERTS =====
    setTimeout(function() {
        $('.alert:not(.alert-permanent)').fadeOut('slow');
    }, 5000);
    
    // ===== CONFIRM DELETE MODAL =====
    $('.confirm-delete').on('click', function(e) {
        if(!confirm('Are you sure you want to delete this? This action cannot be undone.')) {
            e.preventDefault();
            return false;
        }
        return true;
    });
    
    // ===== LOADING SPINNER =====
    $('form').on('submit', function() {
        let submitBtn = $(this).find('button[type="submit"]');
        if(!submitBtn.data('no-spinner')) {
            submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Processing...');
            submitBtn.prop('disabled', true);
        }
    });
    
    // ===== PRICE FILTER SLIDER =====
    if($('#price-range').length) {
        $('#price-range').on('input', function() {
            let value = $(this).val();
            $('#price-value').text('K' + value);
            $('.price-filter-value').val(value);
        });
    }
    
    // ===== SEARCH AUTO-SUGGEST =====
    let searchTimeout;
    $('#search-input').on('keyup', function() {
        clearTimeout(searchTimeout);
        let query = $(this).val();
        
        if(query.length > 2) {
            searchTimeout = setTimeout(function() {
                $.ajax({
                    url: '../api/search-suggest.php',
                    type: 'GET',
                    data: { q: query },
                    success: function(response) {
                        $('#search-suggestions').html(response).show();
                    }
                });
            }, 300);
        } else {
            $('#search-suggestions').hide();
        }
    });
    
    // ===== CLICK OUTSIDE TO CLOSE SUGGESTIONS =====
    $(document).on('click', function(e) {
        if(!$(e.target).closest('#search-input').length) {
            $('#search-suggestions').hide();
        }
    });
    
    // ===== LAZY LOAD IMAGES =====
    if('IntersectionObserver' in window) {
        let lazyImages = document.querySelectorAll('img[data-src]');
        let imageObserver = new IntersectionObserver(function(entries, observer) {
            entries.forEach(function(entry) {
                if(entry.isIntersecting) {
                    let img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.add('loaded');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        lazyImages.forEach(function(img) {
            imageObserver.observe(img);
        });
    }
    
    // ===== DARK MODE TOGGLE (Optional) =====
    $('#dark-mode-toggle').on('click', function() {
        $('body').toggleClass('dark-mode');
        let isDark = $('body').hasClass('dark-mode');
        localStorage.setItem('darkMode', isDark);
    });
    
    if(localStorage.getItem('darkMode') === 'true') {
        $('body').addClass('dark-mode');
    }
    
    // ===== ANIMATE ON SCROLL =====
    let aosElements = $('.fade-in, .slide-in');
    
    function checkAOS() {
        aosElements.each(function() {
            let elementTop = $(this).offset().top;
            let viewportBottom = $(window).scrollTop() + $(window).height();
            
            if(elementTop < viewportBottom - 100) {
                $(this).addClass('visible');
            }
        });
    }
    
    $(window).on('scroll', checkAOS);
    checkAOS();
    
    // ===== CURRENCY FORMATTER =====
    function formatCurrency(amount) {
        return 'K' + parseFloat(amount).toFixed(2);
    }
    
    // ===== DATE FORMATTER =====
    function formatDate(dateString) {
        let date = new Date(dateString);
        return date.toLocaleDateString('en-PG', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    }
    
    // ===== LOAD MORE PRODUCTS =====
    let page = 1;
    let loading = false;
    
    $(window).on('scroll', function() {
        if($(window).scrollTop() + $(window).height() >= $(document).height() - 200) {
            if(!loading && $('#load-more').data('has-more')) {
                loading = true;
                page++;
                
                $.ajax({
                    url: '../api/get-products.php',
                    type: 'GET',
                    data: { page: page, limit: 8 },
                    success: function(response) {
                        if(response.data.products.length > 0) {
                            response.data.products.forEach(function(product) {
                                $('#products-grid').append(renderProductCard(product));
                            });
                        } else {
                            $('#load-more').data('has-more', false).hide();
                        }
                        loading = false;
                    }
                });
            }
        }
    });
    
    // ===== RENDER PRODUCT CARD HELPER =====
    function renderProductCard(product) {
        return `
            <div class="col-md-3 mb-4">
                <div class="card product-card h-100">
                    <div class="product-img">
                        <img src="${product.image_url}" alt="${product.product_name}">
                    </div>
                    <div class="card-body text-center">
                        <h5 class="product-title">${product.product_name}</h5>
                        <p class="text-muted">${product.capacity}</p>
                        <h4 class="product-price">${formatCurrency(product.price)}</h4>
                        <button class="btn btn-primary add-to-cart" data-product-id="${product.product_id}">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        `;
    }
    
    // ===== NEWSLETTER SUBSCRIPTION =====
    $('#newsletter-form').on('submit', function(e) {
        e.preventDefault();
        let email = $('#newsletter-email').val();
        
        $.ajax({
            url: '../subscribe.php',
            type: 'POST',
            data: { email: email },
            success: function(response) {
                if(response.success) {
                    showToast('success', 'Thank you for subscribing!');
                    $('#newsletter-email').val('');
                } else {
                    showToast('error', response.message || 'Subscription failed');
                }
            }
        });
    });
    
    // ===== TOAST FUNCTION =====
    function showToast(type, message) {
        if($('.toast-container').length === 0) {
            $('body').append('<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1100;"></div>');
        }
        
        let bgClass = type === 'success' ? 'bg-success' : 'bg-danger';
        let icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
        
        let toast = $(`
            <div class="toast align-items-center text-white ${bgClass} border-0 mb-2" role="alert" data-bs-autohide="true" data-bs-delay="3000">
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
        
        toast.on('hidden.bs.toast', function() {
            $(this).remove();
        });
    }
    
});