<?php $__env->startSection('content'); ?>

 <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <h1 class="hero-title">Banking Made Simple, Secure & Smart</h1>
                        <p class="hero-subtitle">Experience the future of banking with our digital-first approach. Open an account in minutes and manage your finances from anywhere.</p>
                        <div class="d-flex gap-3">
                            <a href="<?php echo e(route('register')); ?>" class="btn btn-light btn-lg">Open Free Account</a>
                            <a href="#" class="btn btn-outline-light btn-lg">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <img src="<?php echo e(asset('image/phone.png')); ?>" alt="Banking App" class="img-fluid">
                </div>
            </div>
        </div>
        <img src="<?php echo e(asset('image/phonBg.png')); ?>" alt="Background Pattern" class="hero-bg-pattern d-none d-lg-block">
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Why Choose Marks International Bank?</h2>
                <p class="section-subtitle">We're redefining banking with innovative features designed for your financial success</p>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h3 class="feature-title">Mobile Banking</h3>
                        <p class="feature-desc">Bank anytime, anywhere with our award-winning mobile app. Transfer funds, pay bills, and manage your accounts with just a few taps.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-lock"></i>
                        </div>
                        <h3 class="feature-title">Advanced Security</h3>
                        <p class="feature-desc">Your security is our top priority. We use military-grade encryption and biometric authentication to protect your accounts.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-percentage"></i>
                        </div>
                        <h3 class="feature-title">Competitive Rates</h3>
                        <p class="feature-desc">Enjoy higher interest rates on savings accounts and lower fees compared to traditional banks.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <h3 class="feature-title">Virtual Cards</h3>
                        <p class="feature-desc">Generate unlimited virtual cards for online shopping with customizable spending limits and expiration dates.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3 class="feature-title">Smart Budgeting</h3>
                        <p class="feature-desc">Our intelligent tools help you track spending, set budgets, and achieve your financial goals faster.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h3 class="feature-title">24/7 Support</h3>
                        <p class="feature-desc">Real humans are ready to help you anytime, day or night, through chat, phone, or email.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">How It Works</h2>
                <p class="section-subtitle">Get started with Marks International Bank in just 3 simple steps</p>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-number">1</div>
                        <h3>Create Your Account</h3>
                        <p>Sign up in minutes with just your basic information. No paperwork or branch visits required.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <h3>Verify Your Identity</h3>
                        <p>Securely verify your identity using your government ID and a quick selfie.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <h3>Start Banking</h3>
                        <p>Fund your account and enjoy all the features of modern banking instantly.</p>
                    </div>
                </div>
            </div>
            <div class="text-center mt-4">
                <a href="<?php echo e(route('register')); ?>" class="btn btn-primary btn-lg">Get Started Now</a>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">What Our Customers Say</h2>
                <p class="section-subtitle">Join thousands of satisfied customers who've switched to digital banking</p>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <p class="testimonial-text">Switching to Marks International Bank was the best financial decision I've made. The app is so intuitive and the customer service is exceptional.</p>
                        <div class="testimonial-author">Sarah Johnson</div>
                        <div class="testimonial-role">Small Business Owner</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <p class="testimonial-text">I love the virtual cards feature! It gives me peace of mind when shopping online. The interest rates are much better than my old bank too.</p>
                        <div class="testimonial-author">Michael Chen</div>
                        <div class="testimonial-role">Freelance Designer</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <p class="testimonial-text">As someone who travels frequently, having a bank that works seamlessly worldwide is invaluable. No more foreign transaction fees!</p>
                        <div class="testimonial-author">Emily Rodriguez</div>
                        <div class="testimonial-role">Digital Nomad</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2 class="cta-title">Ready to Experience Better Banking?</h2>
            <p class="cta-subtitle">Join Marks International Bank today and take control of your financial future</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="<?php echo e(route('register')); ?>" class="btn btn-light btn-lg">Open Free Account</a>
                <a href="#" class="btn btn-outline-light btn-lg">Contact Sales</a>
            </div>
        </div>
    </section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Desktop\MIB\resources\views/welcome.blade.php ENDPATH**/ ?>