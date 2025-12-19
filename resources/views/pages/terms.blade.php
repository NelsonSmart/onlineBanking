<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms of Service | Marks International Bank</title>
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
            background-color: var(--light-grey);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .legal-header {
            background: linear-gradient(135deg, var(--primary-purple), var(--light-purple));
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
        }

        .legal-card {
            background-color: white;
            border-radius: 15px;
            padding: 40px;
            margin-bottom: 40px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .legal-nav {
            position: sticky;
            top: 20px;
        }

        .legal-nav .nav-link {
            color: var(--dark-grey);
            padding: 8px 0;
            border-left: 3px solid transparent;
        }

        .legal-nav .nav-link.active {
            color: var(--primary-purple);
            border-left: 3px solid var(--primary-purple);
            font-weight: 500;
        }

        .legal-nav .nav-link:hover {
            color: var(--primary-purple);
        }

        h2.section-title {
            color: var(--primary-purple);
            margin-top: 30px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(106, 13, 173, 0.2);
        }

        h3.subsection-title {
            margin-top: 25px;
            margin-bottom: 15px;
            font-size: 1.3rem;
        }

        .last-updated {
            font-size: 14px;
            color: var(--dark-grey);
            margin-bottom: 30px;
        }

        @media (max-width: 768px) {
            .legal-header {
                padding: 40px 0;
            }

            .legal-card {
                padding: 25px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="https://via.placeholder.com/150x50?text=Marks+Intl+Bank" alt="Marks International Bank" height="30">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('privacy') }}">Privacy Policy</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('terms') }}">Terms of Service</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('index') }}"><i class="fas fa-arrow-left me-1"></i> Back to App</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <div class="legal-header text-center">
        <div class="container">
            <h1>Terms of Service</h1>
            <p class="lead">Last updated: June 15, 2023</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <div class="row">
            <div class="col-lg-3 d-none d-lg-block">
                <div class="legal-card legal-nav">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="#introduction">1. Introduction</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#accounts">2. Accounts</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#services">3. Services</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#fees">4. Fees & Payments</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#privacy">5. Privacy</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#prohibited">6. Prohibited Activities</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#termination">7. Termination</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#disputes">8. Disputes</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#changes">9. Changes to Terms</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#contact">10. Contact Us</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="legal-card">
                    <div class="last-updated">
                        <i class="fas fa-info-circle me-2"></i> Please read these Terms of Service carefully before using our services.
                    </div>

                    <h2 id="introduction" class="section-title">1. Introduction</h2>
                    <p>Welcome to Marks International Bank ("MIB", "we", "us", or "our"). These Terms of Service ("Terms") govern your access to and use of our banking services, website, and mobile applications (collectively, the "Services").</p>
                    <p>By accessing or using our Services, you agree to be bound by these Terms and our Privacy Policy. If you do not agree to these Terms, you may not use our Services.</p>

                    <h2 id="accounts" class="section-title">2. Accounts</h2>
                    <h3 class="subsection-title">2.1 Account Creation</h3>
                    <p>To use our Services, you must create an account by providing accurate and complete information. You must be at least 18 years old to create an account.</p>

                    <h3 class="subsection-title">2.2 Account Security</h3>
                    <p>You are responsible for maintaining the confidentiality of your account credentials and for all activities that occur under your account. Notify us immediately of any unauthorized use of your account.</p>

                    <h2 id="services" class="section-title">3. Services</h2>
                    <p>MIB provides various banking and financial services including but not limited to:</p>
                    <ul>
                        <li>Checking and savings accounts</li>
                        <li>Electronic funds transfers</li>
                        <li>Bill payment services</li>
                        <li>Debit cards and virtual cards</li>
                        <li>Loan products</li>
                    </ul>
                    <p>We reserve the right to modify or discontinue any Service at any time without notice.</p>

                    <h2 id="fees" class="section-title">4. Fees & Payments</h2>
                    <p>Certain Services may be subject to fees as disclosed in our Fee Schedule. You authorize us to deduct any applicable fees from your account balance.</p>
                    <p>You are responsible for paying all taxes associated with your use of our Services.</p>

                    <h2 id="privacy" class="section-title">5. Privacy</h2>
                    <p>Your privacy is important to us. Our <a href="privacy.html">Privacy Policy</a> explains how we collect, use, and protect your personal information.</p>

                    <h2 id="prohibited" class="section-title">6. Prohibited Activities</h2>
                    <p>You agree not to engage in any of the following prohibited activities:</p>
                    <ul>
                        <li>Violating any laws or regulations</li>
                        <li>Fraudulent or deceptive behavior</li>
                        <li>Money laundering or terrorist financing</li>
                        <li>Attempting to gain unauthorized access to our systems</li>
                        <li>Interfering with other users' enjoyment of the Services</li>
                    </ul>

                    <h2 id="termination" class="section-title">7. Termination</h2>
                    <p>We may terminate or suspend your access to the Services at any time, without prior notice, for any reason, including if you breach these Terms.</p>
                    <p>You may terminate your account at any time by contacting customer support.</p>

                    <h2 id="disputes" class="section-title">8. Disputes</h2>
                    <p>Any disputes arising from these Terms or your use of our Services will be governed by the laws of [Jurisdiction], without regard to its conflict of law provisions.</p>

                    <h2 id="changes" class="section-title">9. Changes to Terms</h2>
                    <p>We may update these Terms from time to time. We will notify you of material changes through our Services or by email. Your continued use of our Services constitutes acceptance of the updated Terms.</p>

                    <h2 id="contact" class="section-title">10. Contact Us</h2>
                    <p>If you have any questions about these Terms, please contact us at:</p>
                    <address>
                        Marks International Bank<br>
                        Legal Department<br>
                        123 Financial District<br>
                        New York, NY 10001<br>
                        Email: legal@marksinternationalbank.com<br>
                        Phone: (555) 123-4567
                    </address>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Marks International Bank</h5>
                    <p>Providing secure banking services since 1985.</p>
                </div>
                <div class="col-md-3">
                    <h5>Legal</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('privacy') }}" class="text-white">Privacy Policy</a></li>
                        <li><a href="{{ route('terms') }}" class="text-white">Terms of Service</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Contact</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-phone me-2"></i> (555) 123-4567</li>
                        <li><i class="fas fa-envelope me-2"></i> {{ env('MAIL_FROM_ADDRESS') }}</li>
                    </ul>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p class="mb-0">&copy; 2023 Marks International Bank. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
