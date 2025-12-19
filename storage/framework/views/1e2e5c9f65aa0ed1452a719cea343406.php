<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marks International Bank - Digital Banking Solutions</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-purple: #6a0dad;
            --light-purple: #9c6fde;
            --light-blue: #e6f2ff;
            --light-grey: #f8f9fa;
            --dark-grey: #343a40;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--dark-grey);
        }

        /* Header/Navbar */
        .navbar {
            padding: 20px 0;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand img {
            height: 40px;
        }

        .nav-link {
            font-weight: 500;
            color: var(--dark-grey);
            margin: 0 10px;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--primary-purple);
        }

        .btn-primary {
            background-color: var(--primary-purple);
            border-color: var(--primary-purple);
            padding: 10px 20px;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: #5a0b9b;
            border-color: #5a0b9b;
        }

        .btn-outline {
            color: var(--primary-purple);
            border-color: var(--primary-purple);
            padding: 10px 20px;
            font-weight: 500;
        }

        .btn-outline:hover {
            background-color: var(--light-blue);
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-purple), var(--light-purple));
            color: white;
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .hero-bg-pattern {
            position: absolute;
            top: 0;
            right: 0;
            height: 100%;
            opacity: 0.1;
            z-index: 1;
        }

        /* Features Section */
        .features-section {
            padding: 80px 0;
            background-color: white;
        }

        .section-title {
            color: var(--primary-purple);
            font-weight: 700;
            margin-bottom: 15px;
        }

        .section-subtitle {
            color: var(--dark-grey);
            margin-bottom: 50px;
            font-size: 1.1rem;
        }

        .feature-card {
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            transition: all 0.3s;
            height: 100%;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background-color: var(--light-blue);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-purple);
            font-size: 24px;
            margin-bottom: 20px;
        }

        .feature-title {
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--dark-grey);
        }

        .feature-desc {
            color: var(--dark-grey);
            opacity: 0.8;
        }

        /* How It Works */
        .how-it-works {
            padding: 80px 0;
            background-color: var(--light-grey);
        }

        .step-card {
            position: relative;
            padding: 30px;
            background-color: white;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .step-number {
            position: absolute;
            top: -20px;
            left: 20px;
            width: 40px;
            height: 40px;
            background-color: var(--primary-purple);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        /* Testimonials */
        .testimonials {
            padding: 80px 0;
            background-color: white;
        }

        .testimonial-card {
            padding: 30px;
            border-radius: 10px;
            background-color: var(--light-grey);
            margin: 15px;
            position: relative;
        }

        .testimonial-card:before {
            content: "";
            position: absolute;
            top: 20px;
            left: 20px;
            font-size: 60px;
            color: rgba(106, 13, 173, 0.1);
            font-family: Georgia, serif;
            line-height: 1;
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 20px;
            position: relative;
            z-index: 2;
        }

        .testimonial-author {
            font-weight: 600;
        }

        .testimonial-role {
            color: var(--dark-grey);
            opacity: 0.7;
            font-size: 0.9rem;
        }

        /* CTA Section */
        .cta-section {
            padding: 80px 0;
            background: linear-gradient(135deg, var(--primary-purple), var(--light-purple));
            color: white;
            text-align: center;
        }

        .cta-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .cta-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 30px;
        }

        /* Footer */
        .footer {
            background-color: var(--dark-grey);
            color: white;
            padding: 60px 0 30px;
        }

        .footer-logo {
            height: 40px;
            margin-bottom: 20px;
        }

        .footer-title {
            font-weight: 600;
            margin-bottom: 20px;
            font-size: 1.1rem;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s;
        }

        .footer-links a:hover {
            color: white;
            padding-left: 5px;
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            margin-right: 10px;
            transition: all 0.3s;
        }

        .social-links a:hover {
            background-color: var(--primary-purple);
            transform: translateY(-3px);
        }

        .copyright {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 30px;
            margin-top: 50px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.2rem;
            }

            .hero-subtitle {
                font-size: 1rem;
            }

            .hero-section, .features-section, .how-it-works, .testimonials, .cta-section {
                padding: 60px 0;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="https://via.placeholder.com/150x50?text=Marks+Intl+Bank" alt="Marks International Bank">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="<?php echo e(route('index')); ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Personal</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Business</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Contact</a>
                    </li>
                </ul>


                 <?php if(Route::has('login')): ?>

                    <div class="ms-lg-3 mt-3 mt-lg-0">

                        <?php if(auth()->guard()->check()): ?>
                            <a href="<?php echo e(url('/dashboard')); ?>" class="btn btn-outline me-2"> Dashboard</a>
                            <a href="<?php echo e(route('logout')); ?>" class="btn btn-primary">Logout</a>
                        <?php else: ?>

                             <a href="<?php echo e(route('login')); ?>" class="btn btn-outline me-2">Login</a>

                            <?php if(Route::has('register')): ?>

                                 <a href="<?php echo e(route('register')); ?>" class="btn btn-primary">Register</a>
                            <?php endif; ?>
                         <?php endif; ?>

                    </div>

                 <?php endif; ?>
            </div>
        </div>
    </nav>

   <?php echo $__env->yieldContent('content'); ?>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-5 mb-lg-0">
                    <img src="https://via.placeholder.com/150x50?text=Marks+Intl+Bank" alt="Marks International Bank" class="footer-logo">
                    <p>Marks International Bank is a leading digital banking platform committed to providing secure, innovative financial solutions for individuals and businesses worldwide.</p>
                    <div class="social-links mt-4">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-2 mb-4 mb-md-0">
                    <h4 class="footer-title">Products</h4>
                    <ul class="footer-links">
                        <li><a href="#">Personal Banking</a></li>
                        <li><a href="#">Business Banking</a></li>
                        <li><a href="#">Savings Accounts</a></li>
                        <li><a href="#">Loans</a></li>
                        <li><a href="#">Credit Cards</a></li>
                    </ul>
                </div>
                <div class="col-md-4 col-lg-2 mb-4 mb-md-0">
                    <h4 class="footer-title">Company</h4>
                    <ul class="footer-links">
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Careers</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Press</a></li>
                        <li><a href="#">Partners</a></li>
                    </ul>
                </div>
                <div class="col-md-4 col-lg-2 mb-4 mb-md-0">
                    <h4 class="footer-title">Support</h4>
                    <ul class="footer-links">
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="#">Security</a></li>
                        <li><a href="<?php echo e(route('privacy')); ?>">Privacy Policy</a></li>
                        <li><a href="<?php echo e(route('terms')); ?>">Terms of Service</a></li>
                    </ul>
                </div>
                <div class="col-md-4 col-lg-2">
                    <h4 class="footer-title">Contact</h4>
                    <ul class="footer-links">
                        <li><i class="fas fa-map-marker-alt me-2"></i> 123 Financial District, NY 10001</li>
                        <li><i class="fas fa-phone me-2"></i> (555) 123-4567</li>
                        <li><i class="fas fa-envelope me-2"></i> <?php echo e(env('MAIL_FROM_ADDRESS')); ?></li>
                    </ul>
                </div>
            </div>
            <div class="copyright text-center">
                <p>&copy; 2023 - <?php echo e(date('Y')); ?> Marks International Bank. All rights reserved. FDIC insured.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\Users\user\Desktop\MIB\resources\views/layouts/base.blade.php ENDPATH**/ ?>