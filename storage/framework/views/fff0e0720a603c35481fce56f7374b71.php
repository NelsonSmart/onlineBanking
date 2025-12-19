<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Virtual Cards | Marks International Bank</title>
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

         .navbar {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar {
            background-color: white;
            height: 100vh;
            position: fixed;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar .nav-link {
            color: var(--dark-grey);
            padding: 12px 20px;
            border-radius: 5px;
            margin-bottom: 5px;
        }

        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: var(--light-blue);
            color: var(--primary-purple);
        }

        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .main-content {
            margin-left: 250px;
            padding: 20px;
        }

         .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: white;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
            display: none;
        }

        .bottom-nav .nav-link {
            color: var(--dark-grey);
            text-align: center;
            padding: 10px 0;
        }

        .bottom-nav .nav-link.active {
            color: var(--primary-purple);
        }

        .deposit-btn {
            background-color: var(--primary-purple);
            color: white;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: -20px auto 0;
            box-shadow: 0 5px 15px rgba(106, 13, 173, 0.4);
        }

        .deposit-btn i {
            animation: pulse 2s infinite;
        }

         @media (max-width: 992px) {
            .sidebar {
                display: none;
            }

            .main-content {
                margin-left: 0;
                padding-bottom: 80px;
            }

            .bottom-nav {
                display: flex;
            }
        }

        .card-container {
            perspective: 1000px;
            margin-bottom: 30px;
        }

        .virtual-card {
            position: relative;
            width: 100%;
            height: 220px;
            border-radius: 15px;
            overflow: hidden;
            transform-style: preserve-3d;
            transition: all 0.5s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .virtual-card.flipped {
            transform: rotateY(180deg);
        }

        .card-front, .card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card-front {
            background: linear-gradient(135deg, var(--primary-purple), var(--light-purple));
            color: white;
        }

        .card-back {
            background: linear-gradient(135deg, #4a4a4a, #2a2a2a);
            color: white;
            transform: rotateY(180deg);
        }

        .card-logo {
            text-align: right;
            font-weight: bold;
            font-size: 18px;
        }

        .card-chip {
            width: 40px;
            margin-bottom: 15px;
        }

        .card-number {
            font-size: 18px;
            letter-spacing: 2px;
            margin-bottom: 20px;
            font-family: 'Courier New', monospace;
        }

        .card-details {
            display: flex;
            justify-content: space-between;
        }

        .card-expiry, .card-cvv {
            font-size: 14px;
        }

        .card-expiry-label, .card-cvv-label {
            font-size: 10px;
            opacity: 0.8;
            margin-bottom: 3px;
        }

        .card-name {
            font-size: 16px;
            text-transform: uppercase;
            margin-top: auto;
        }

        .card-magnetic-strip {
            height: 40px;
            background: linear-gradient(to bottom, #1a1a1a, #333);
            margin: 20px -20px;
        }

        .card-signature {
            height: 30px;
            background-color: white;
            margin: 10px 0;
            display: flex;
            align-items: center;
            padding: 0 10px;
            color: #333;
            font-style: italic;
        }

        .card-cvv-display {
            text-align: right;
            padding: 0 20px;
            font-family: 'Courier New', monospace;
        }

        .card-controls {
            position: absolute;
            bottom: 15px;
            right: 15px;
            display: flex;
            gap: 10px;
        }

        .card-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .card-btn:hover {
            background-color: rgba(255, 255, 255, 0.3);
        }

        .card-actions {
            background-color: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .card-features {
            background-color: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .feature-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .feature-item:last-child {
            border-bottom: none;
        }

        .feature-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: rgba(106, 13, 173, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-purple);
            margin-right: 15px;
            font-size: 18px;
        }

        .feature-info {
            flex: 1;
        }

        .feature-title {
            font-weight: 500;
            margin-bottom: 3px;
        }

        .feature-desc {
            font-size: 14px;
            color: var(--dark-grey);
        }

        .btn-card-action {
            background-color: var(--primary-purple);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 15px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-card-action:hover {
            background-color: #5a0b9b;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(106, 13, 173, 0.3);
        }

        .btn-card-action-outline {
            background-color: white;
            color: var(--primary-purple);
            border: 1px solid var(--primary-purple);
            border-radius: 8px;
            padding: 10px 15px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-card-action-outline:hover {
            background-color: rgba(106, 13, 173, 0.1);
        }

        .card-toggle {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .card-toggle-label {
            font-weight: 500;
        }

        .card-status {
            display: inline-flex;
            align-items: center;
            background-color: rgba(40, 167, 69, 0.1);
            color: #28a745;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 14px;
        }

        .card-status i {
            margin-right: 5px;
        }

        .card-status.inactive {
            background-color: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }

        @media (max-width: 768px) {
            .card-number {
                font-size: 16px;
            }

            .card-name {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
     <!-- Top Navigation Bar -->

    <?php echo $__env->make('inc.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Sidebar Navigation -->
    <?php echo $__env->make('inc.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Main Content -->
     <div class="main-content">

        <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Virtual Cards</h4>
            <button class="btn btn-primary">
                <i class="fas fa-plus me-2"></i> Create New Card
            </button>
        </div>

        <div class="row">
            <div class="col-lg-6">
                <!-- Virtual Card Display -->
                <div class="card-container">
                    <div class="virtual-card" id="virtualCard">
                        <div class="card-front">
                            <div class="card-logo">MIB</div>
                            <img src="https://cdn-icons-png.flaticon.com/512/179/179457.png" alt="Chip" class="card-chip">
                            <div class="card-number">•••• •••• •••• 4567</div>
                            <div class="card-details">
                                <div class="card-expiry">
                                    <div class="card-expiry-label">EXPIRES</div>
                                    <div>06/25</div>
                                </div>
                                <div class="card-cvv">
                                    <div class="card-cvv-label">CVV</div>
                                    <div>•••</div>
                                </div>
                            </div>
                            <div class="card-name"><?php echo e(Auth::user()->firstname); ?> <?php echo e(Auth::user()->lastname); ?></div>
                            <div class="card-controls">
                                <button class="card-btn" onclick="flipCard()">
                                    <i class="fas fa-retweet"></i>
                                </button>
                                <button class="card-btn" onclick="showCardNumber()">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-back">
                            <div class="card-magnetic-strip"></div>
                            <div class="card-signature">Authorized Signature</div>
                            <div class="card-cvv-display">CVV: 123</div>
                        </div>
                    </div>
                </div>

                <!-- Card Actions -->
                <div class="card-actions">
                    <div class="card-toggle">
                        <div>
                            <div class="card-toggle-label">Card Status</div>
                            <div class="card-status">
                                <i class="fas fa-check-circle"></i> Active
                            </div>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="cardToggle" checked>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-3">
                        <button class="btn-card-action flex-grow-1">
                            <i class="fas fa-download me-2"></i> Download Card
                        </button>
                        <button class="btn-card-action-outline flex-grow-1">
                            <i class="fas fa-share-alt me-2"></i> Share
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <!-- Card Features -->
                <div class="card-features">
                    <h5 class="mb-4">Card Features</h5>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-lock"></i>
                        </div>
                        <div class="feature-info">
                            <div class="feature-title">Instant Freeze</div>
                            <div class="feature-desc">Temporarily disable your card if misplaced</div>
                        </div>
                        <button class="btn-card-action-outline">
                            Freeze
                        </button>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="feature-info">
                            <div class="feature-title">Spending Limit</div>
                            <div class="feature-desc">Set monthly spending limits for this card</div>
                        </div>
                        <button class="btn-card-action-outline">
                            Set Limit
                        </button>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-globe"></i>
                        </div>
                        <div class="feature-info">
                            <div class="feature-title">International Use</div>
                            <div class="feature-desc">Enable/disable international transactions</div>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="internationalUse" checked>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-bell"></i>
                        </div>
                        <div class="feature-info">
                            <div class="feature-title">Transaction Alerts</div>
                            <div class="feature-desc">Get notified for every transaction</div>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="transactionAlerts" checked>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="feature-info">
                            <div class="feature-title">Auto-Expiry</div>
                            <div class="feature-desc">Card expires automatically after set period</div>
                        </div>
                        <button class="btn-card-action-outline">
                            Change
                        </button>
                    </div>
                </div>
            </div>
        </div>

       
    </div>

     </div>



    <!-- Bottom Navigation (Mobile Only) -->
    <?php echo $__env->make('inc.mobar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Flip card function
        function flipCard() {
            document.getElementById('virtualCard').classList.toggle('flipped');
        }

        // Show card number function
        function showCardNumber() {
            const cardNumber = document.querySelector('.card-number');
            if (cardNumber.textContent.includes('••••')) {
                cardNumber.textContent = '4242 4242 4242 4567';
                setTimeout(() => {
                    cardNumber.textContent = '•••• •••• •••• 4567';
                }, 5000);
            } else {
                cardNumber.textContent = '•••• •••• •••• 4567';
            }
        }

        // Toggle card status
        document.getElementById('cardToggle').addEventListener('change', function() {
            const statusElement = document.querySelector('.card-status');
            if (this.checked) {
                statusElement.innerHTML = '<i class="fas fa-check-circle"></i> Active';
                statusElement.classList.remove('inactive');
                statusElement.classList.add('active');
            } else {
                statusElement.innerHTML = '<i class="fas fa-times-circle"></i> Inactive';
                statusElement.classList.remove('active');
                statusElement.classList.add('inactive');
            }
        });

        // Feature toggles
        document.getElementById('internationalUse').addEventListener('change', function() {
            alert(`International use ${this.checked ? 'enabled' : 'disabled'}`);
        });

        document.getElementById('transactionAlerts').addEventListener('change', function() {
            alert(`Transaction alerts ${this.checked ? 'enabled' : 'disabled'}`);
        });
    </script>
</body>
</html>
<?php /**PATH C:\Users\user\Desktop\MIB\resources\views/users/card.blade.php ENDPATH**/ ?>