<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy | Marks International Bank</title>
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
                        <a class="nav-link active" href="{{ route('privacy') }}">Privacy Policy</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('terms') }}">Terms of Service</a>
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
            <h1>Privacy Policy</h1>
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
                            <a class="nav-link" href="#collection">2. Information We Collect</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#use">3. How We Use Information</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#sharing">4. Information Sharing</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#security">5. Security</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#rights">6. Your Rights</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#cookies">7. Cookies & Tracking</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#children">8. Children's Privacy</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#changes">9. Changes to Policy</a>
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
                        <i class="fas fa-info-circle me-2"></i> This Privacy Policy explains how Marks International Bank collects, uses, and protects your personal information.
                    </div>

                    <h2 id="introduction" class="section-title">1. Introduction</h2>
                    <p>Marks International Bank ("MIB", "we", "us", or "our") is committed to protecting your privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use our banking services, website, and mobile applications (collectively, the "Services").</p>
                    <p>By using our Services, you consent to the data practices described in this policy. If you do not agree with our policies and practices, please do not use our Services.</p>

                    <h2 id="collection" class="section-title">2. Information We Collect</h2>
                    <h3 class="subsection-title">2.1 Personal Information</h3>
                    <p>We may collect the following types of personal information:</p>
                    <ul>
                        <li>Contact information (name, email, phone number, address)</li>
                        <li>Identification information (date of birth, government ID numbers)</li>
                        <li>Financial information (account numbers, transaction history)</li>
                        <li>Employment information (employer name, income)</li>
                        <li>Technical information (IP address, device information)</li>
                    </ul>

                    <h3 class="subsection-title">2.2 How We Collect Information</h3>
                    <p>We collect information when you:</p>
                    <ul>
                        <li>Open an account or apply for services</li>
                        <li>Make transactions or use our banking services</li>
                        <li>Contact customer support</li>
                        <li>Use our website or mobile apps</li>
                    </ul>

                    <h2 id="use" class="section-title">3. How We Use Information</h2>
                    <p>We use your information to:</p>
                    <ul>
                        <li>Provide and maintain our Services</li>
                        <li>Process transactions and prevent fraud</li>
                        <li>Comply with legal and regulatory requirements</li>
                        <li>Improve our products and services</li>
                        <li>Communicate with you about your account</li>
                        <li>Personalize your experience</li>
                    </ul>

                    <h2 id="sharing" class="section-title">4. Information Sharing</h2>
                    <p>We may share your information with:</p>
                    <ul>
                        <li>Service providers who assist in our operations</li>
                        <li>Regulatory authorities as required by law</li>
                        <li>Credit bureaus for identity verification</li>
                        <li>Other financial institutions for payment processing</li>
                    </ul>
                    <p>We do not sell your personal information to third parties.</p>

                    <h2 id="security" class="section-title">5. Security</h2>
                    <p>We implement appropriate technical and organizational measures to protect your personal information, including:</p>
                    <ul>
                        <li>Encryption of sensitive data</li>
                        <li>Secure servers and networks</li>
                        <li>Regular security audits</li>
                        <li>Employee training on data protection</li>
                    </ul>

                    <h2 id="rights" class="section-title">6. Your Rights</h2>
                    <p>Depending on your jurisdiction, you may have the right to:</p>
                    <ul>
                        <li>Access your personal information</li>
                        <li>Request correction of inaccurate data</li>
                        <li>Request deletion of your data</li>
                        <li>Object to certain processing activities</li>
                        <li>Request restriction of processing</li>
                        <li>Data portability</li>
                    </ul>
                    <p>To exercise these rights, please contact us using the information below.</p>

                    <h2 id="cookies" class="section-title">7. Cookies & Tracking</h2>
                    <p>We use cookies and similar tracking technologies to:</p>
                    <ul>
                        <li>Authenticate users and prevent fraud</li>
                        <li>Remember your preferences</li>
                        <li>Analyze website traffic and usage</li>
                    </ul>
                    <p>You can control cookies through your browser settings.</p>

                    <h2 id="children" class="section-title">8. Children's Privacy</h2>
                    <p>Our Services are not directed to children under 13. We do not knowingly collect personal information from children under 13. If we learn we have collected such information, we will delete it.</p>

                    <h2 id="changes" class="section-title">9. Changes to Policy</h2>
                    <p>We may update this Privacy Policy from time to time. We will notify you of material changes through our Services or by email. Your continued use of our Services constitutes acceptance of the updated policy.</p>

                    <h2 id="contact" class="section-title">10. Contact Us</h2>
                    <p>If you have questions about this Privacy Policy or our data practices, please contact us at:</p>
                    <address>
                        Marks International Bank<br>
                        Data Protection Officer<br>
                        123 Financial District<br>
                        New York, NY 10001<br>
                        Email: privacy@marksinternationalbank.com<br>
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
                    <p>Protecting your privacy is our priority.</p>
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
