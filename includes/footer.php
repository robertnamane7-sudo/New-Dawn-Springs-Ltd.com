    <!-- Footer -->
    <footer class="bg-dark text-white mt-5 pt-5 pb-3">
        <div class="container">
            <div class="row">
                <!-- About Column -->
                <div class="col-md-4 mb-4">
                    <img src="<?php echo SITE_URL; ?>/assets/images/logo/logo-white.png" alt="New Dawn Springs" height="40" class="mb-3">
                    <p class="text-white-50">Pure spring water from the Goroka Highlands. Every drop brings hope to Aratiufa and beyond.</p>
                    <p class="text-white-50 mt-3">
                        <i class="fas fa-tag"></i> "Refresh. Rise. Renew."
                    </p>
                </div>
                
                <!-- Quick Links Column -->
                <div class="col-md-2 mb-4">
                    <h5 class="text-white mb-3">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/index.php" class="text-white-50 text-decoration-none hover-text-white">Home</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/pages/products.php" class="text-white-50 text-decoration-none hover-text-white">Our Waters</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/pages/impact.php" class="text-white-50 text-decoration-none hover-text-white">Our Impact</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/pages/about.php" class="text-white-50 text-decoration-none hover-text-white">Our Mission</a></li>
                    </ul>
                </div>
                
                <!-- Impact Column -->
                <div class="col-md-3 mb-4">
                    <h5 class="text-white mb-3">Your Impact</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-graduation-cap text-success"></i>
                            <span class="text-white-50"> Education Fund</span>
                            <br><small class="text-white-50">Keeping children in school</small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-hospital-user text-danger"></i>
                            <span class="text-white-50"> Medical Support</span>
                            <br><small class="text-white-50">Helping mothers access care</small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-hand-holding-heart text-warning"></i>
                            <span class="text-white-50"> Community Employment</span>
                            <br><small class="text-white-50">Local jobs in Goroka</small>
                        </li>
                    </ul>
                </div>
                
                <!-- Contact/Quote Column -->
                <div class="col-md-3 mb-4">
                    <h5 class="text-white mb-3">Our Promise</h5>
                    <blockquote class="blockquote text-white-50">
                        <p class="mb-2">"When parents have income and children stay in school, a new dawn truly begins."</p>
                        <p class="mb-0">"No mother should die because she couldn't afford treatment."</p>
                        <footer class="blockquote-footer text-white-50 mt-2">New Dawn Springs Mission</footer>
                    </blockquote>
                </div>
            </div>
            
            <hr class="bg-white-50">
            
            <!-- Copyright Row -->
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="text-white-50 small mb-0">&copy; <?php echo date('Y'); ?> New Dawn Springs. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="text-white-50 small mb-0">
                        <i class="fas fa-tint"></i> Pure Water | 
                        <i class="fas fa-heart text-danger"></i> Pure Purpose
                    </p>
                </div>
            </div>
            
            <!-- Admin Demo Link Row (visible only on localhost) -->
            <?php if ($_SERVER['SERVER_NAME'] == 'localhost' || $_SERVER['SERVER_ADDR'] == '127.0.0.1'): ?>
            <div class="row mt-3">
                <div class="col-12 text-center">
                    <a href="<?php echo SITE_URL; ?>/admin/login.php" class="text-white-50 small text-decoration-none">
                        <i class="fas fa-shield-alt"></i> Admin Login (Demo)
                    </a>
                </div>
            </div>
            <?php endif; ?>
            
        </div>
    </footer>