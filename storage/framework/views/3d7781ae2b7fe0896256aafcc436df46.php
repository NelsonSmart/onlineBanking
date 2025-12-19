<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deposit | Marks International Bank</title>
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


        .deposit-method {
            position: relative;
            border: 2px solid #dee2e6;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .deposit-method:hover {
            border-color: var(--light-purple);
            background-color: rgba(156, 111, 222, 0.05);
        }

        .deposit-method.selected {
            border-color: var(--primary-purple);
            background-color: rgba(106, 13, 173, 0.05);
        }

        .deposit-method input[type="radio"] {
            position: absolute;
            opacity: 0;
        }

        .method-icon {
            font-size: 2rem;
            margin-bottom: 10px;
            color: var(--primary-purple);
        }

        .amount-input {
            position: relative;
        }

        .amount-input input {
            padding-left: 40px;
            font-size: 1.2rem;
            height: 50px;
        }

        .amount-input .currency {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-weight: bold;
            color: var(--primary-purple);
        }

        .deposit-details {
            display: none;
            animation: fadeIn 0.5s;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .countdown-timer {
            background-color: #fff8e1;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .countdown-text {
            font-weight: bold;
            color: #d32f2f;
        }

        .detail-card {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .detail-label {
            color: var(--dark-grey);
            font-weight: 500;
        }

        .detail-value {
            font-weight: 600;
            word-break: break-all;
        }

        .copy-btn {
            cursor: pointer;
            color: var(--primary-purple);
        }

        .copy-btn:hover {
            color: var(--light-purple);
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
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h4 class="mb-0">Make a Deposit</h4>
                    </div>
                    <div class="card-body">
                        <!-- Deposit Method Selection -->
                        <div id="methodSelection">
                            <h5 class="mb-4">Select Deposit Method</h5>
                            <form action="<?php echo e(route('process.deposit')); ?>" method="POST" id="depositForm">
                                <?php echo csrf_field(); ?>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="deposit-method w-100">
                                            <input type="radio" name="depositMethod" value="usdt" class="d-none">
                                            <div class="method-icon">
                                                <i class="fab fa-ethereum"></i>
                                            </div>
                                            <h5>USDT</h5>
                                            <p class="text-muted">Tether (ERC20 Network)</p>
                                            <div class="text-end">
                                                <span class="badge bg-success">Fast</span>
                                            </div>
                                        </label>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="deposit-method w-100">
                                            <input type="radio" name="depositMethod" value="bank" class="d-none">
                                            <div class="method-icon">
                                                <i class="fas fa-university"></i>
                                            </div>
                                            <h5>Bank Transfer</h5>
                                            <p class="text-muted">Direct bank transfer</p>
                                            <div class="text-end">
                                                <span class="badge bg-info">1-3 Days</span>
                                            </div>
                                        </label>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="deposit-method w-100">
                                            <input type="radio" name="depositMethod" value="paypal" class="d-none">
                                            <div class="method-icon">
                                                <i class="fab fa-paypal"></i>
                                            </div>
                                            <h5>PayPal</h5>
                                            <p class="text-muted">Instant PayPal deposit</p>
                                            <div class="text-end">
                                                <span class="badge bg-success">Instant</span>
                                            </div>
                                        </label>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="deposit-method w-100">
                                            <input type="radio" name="depositMethod" value="bitcoin" class="d-none">
                                            <div class="method-icon">
                                                <i class="fab fa-bitcoin"></i>
                                            </div>
                                            <h5>Bitcoin</h5>
                                            <p class="text-muted">BTC (Bitcoin Network)</p>
                                            <div class="text-end">
                                                <span class="badge bg-warning text-dark">3+ Confirmations</span>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <!-- Amount Input -->
                                <div class="mt-5">
                                    <h5 class="mb-3">Deposit Amount</h5>
                                    <div class="amount-input mb-3">
                                        <span class="currency">$</span>
                                        <input type="number" class="form-control form-control-lg" id="depositAmount" placeholder="0.00" min="10" step="0.01" name="amount" required>
                                    </div>
                                    <div class="d-flex justify-content-between text-muted small mb-4">
                                        <span>Minimum: $10.00</span>
                                        <span>No fees</span>
                                    </div>

                                    <button id="continueBtn" class="btn btn-primary btn-lg w-100" disabled type="submit">
                                        Continue
                                    </button>
                                </div>
                            </form>

                            <!-- No need for this script block anymore, logic is handled in main script below -->
                        </div>

                        <!-- Deposit Details (shown after method selection) -->
                        <div id="depositDetails" class="deposit-details mt-4">
                            <div class="countdown-timer">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <span class="countdown-text">Do not close this page until you complete the deposit or the timer expires (05:00)</span>
                            </div>

                            <h5 class="mb-4">Deposit Instructions</h5>

                             <?php if(session('message')): ?>
                                <div class="alert alert-success">
                                    <?php echo e(session('message')); ?>

                                </div>

                            <?php endif; ?>

                            <!-- USDT Deposit Details -->
                            <div id="usdtDetails" class="method-details">
                                <div class="detail-card">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h6 class="mb-0">Send USDT to this address</h6>
                                        <button class="btn btn-sm btn-outline-primary copy-btn" data-target="usdtAddress">
                                            <i class="fas fa-copy me-1"></i> Copy
                                        </button>
                                    </div>
                                    <div class="bg-light p-3 rounded mb-3">
                                        <code id="usdtAddress" class="detail-value"><?php echo e(env('USDT_ADDRESS')); ?></code>
                                    </div>
                                    <div class="text-center mb-3">
                                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?php echo e(env('USDT_ADDRESS')); ?>" alt="USDT QR Code" class="img-fluid" style="max-width: 150px;">
                                    </div>
                                    <p class="text-muted small">Send only USDT (ERC20) to this address. Sending other assets may result in permanent loss.</p>
                                </div>

                                <div class="detail-card">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <div class="detail-label">Network</div>
                                            <div class="detail-value">ERC20</div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <div class="detail-label">Minimum Deposit</div>
                                            <div class="detail-value">10 USDT</div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="detail-label">Expected Arrival</div>
                                            <div class="detail-value">1-3 network confirmations</div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="detail-label">Expected Credit</div>
                                            <div class="detail-value">5-30 minutes</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    After making the transfer, please wait for the network confirmation. Do not close this page.
                                </div>
                            </div>

                            <!-- Bank Transfer Details -->
                            <div id="bankDetails" class="method-details">
                                <div class="detail-card">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <div class="detail-label">Bank Name</div>
                                            <div class="detail-value">Marks International Bank</div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <div class="detail-label">Account Number</div>
                                            <div class="detail-value">**********</div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <div class="detail-label">Routing Number</div>
                                            <div class="detail-value">*********</div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <div class="detail-label">SWIFT Code</div>
                                            <div class="detail-value">MIBKUS33</div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="detail-label">Reference/Note</div>
                                            <div class="detail-value">DEP-USER1234</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Please include the reference code in your transfer. Transfers without the reference may take longer to process.
                                </div>
                            </div>

                            <!-- PayPal Details -->
                            <div id="paypalDetails" class="method-details">
                                <div class="text-center py-4">
                                    <i class="fab fa-paypal text-primary mb-3" style="font-size: 3rem;"></i>
                                    <h5>You will be redirected to PayPal</h5>
                                    <p class="text-muted">Click the button below to complete your deposit via PayPal</p>
                                    <button class="btn btn-primary btn-lg mt-3">
                                        Proceed to PayPal
                                    </button>
                                </div>
                            </div>

                            <!-- Bitcoin Details -->
                            <div id="bitcoinDetails" class="method-details">
                                <div class="detail-card">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h6 class="mb-0">Send Bitcoin to this address</h6>
                                        <button class="btn btn-sm btn-outline-primary copy-btn" data-target="btcAddress">
                                            <i class="fas fa-copy me-1"></i> Copy
                                        </button>
                                    </div>
                                    <div class="bg-light p-3 rounded mb-3">
                                        <code id="btcAddress" class="detail-value"><?php echo e(env('BTC_ADDRESS')); ?></code>
                                    </div>
                                    <div class="text-center mb-3">
                                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?php echo e(env('BTC_ADDRESS')); ?>" alt="BTC QR Code" class="img-fluid" style="max-width: 150px;">
                                    </div>
                                    <p class="text-muted small">Send only Bitcoin to this address. Minimum deposit: 0.001 BTC</p>
                                </div>

                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Bitcoin transactions require 3+ network confirmations. This may take 10-60 minutes.
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <button id="backBtn" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i> Back
                                </button>
                                <button class="btn btn-success" disabled>
                                    <i class="fas fa-check-circle me-2"></i> I've Made This Deposit
                                </button>
                            </div>
                        </div>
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
        // Method Selection
        const depositMethods = document.querySelectorAll('.deposit-method');
        const continueBtn = document.getElementById('continueBtn');
        const depositAmount = document.getElementById('depositAmount');
        const methodSelection = document.getElementById('methodSelection');
        const depositDetails = document.getElementById('depositDetails');
        const methodDetails = document.querySelectorAll('.method-details');
        const backBtn = document.getElementById('backBtn');

        let selectedMethod = null;
        let countdownInterval;
        let timeLeft = 300; // 5 minutes in seconds

        // Handle method selection
        depositMethods.forEach(method => {
            method.addEventListener('click', function() {
                // Remove selected class from all methods
                depositMethods.forEach(m => m.classList.remove('selected'));

                // Add selected class to clicked method
                this.classList.add('selected');

                // Get the selected method value
                selectedMethod = this.querySelector('input').value;

                // Enable continue button if amount is valid
                if (depositAmount.value >= 10) {
                    continueBtn.disabled = false;
                }
            });
        });

        // Handle amount input
        depositAmount.addEventListener('input', function() {
            if (this.value >= 10 && selectedMethod) {
                continueBtn.disabled = false;
            } else {
                continueBtn.disabled = true;
            }
        });

        // Handle form submission to show deposit details instead of submitting immediately
        document.getElementById('depositForm').addEventListener('submit', function(e) {
            e.preventDefault();
            // Prepare form data
            const formData = new FormData(this);

            // Submit via AJAX
            fetch(this.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Accept': 'application/json'
            },
            body: formData
            })
            .then(data => {
            // Optionally handle server response (show errors, etc.)
            methodSelection.style.display = 'none';
            depositDetails.style.display = 'block';

            // Hide all method details
            methodDetails.forEach(detail => detail.style.display = 'none');

            // Show selected method details
            document.getElementById(`${selectedMethod}Details`).style.display = 'block';

            // Start countdown timer
            startCountdown();
            })

        });

        // Back button click
        backBtn.addEventListener('click', function() {
            methodSelection.style.display = 'block';
            depositDetails.style.display = 'none';

            // Clear countdown
            clearInterval(countdownInterval);
            document.querySelector('.countdown-text').textContent =
                'Do not close this page until you complete the deposit or the timer expires (05:00)';
            timeLeft = 300;
        });

        // Copy buttons
        document.querySelectorAll('.copy-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const textToCopy = document.getElementById(targetId).textContent;
                navigator.clipboard.writeText(textToCopy);

                // Change button text temporarily
                const originalHtml = this.innerHTML;
                this.innerHTML = '<i class="fas fa-check me-1"></i> Copied';
                setTimeout(() => {
                    this.innerHTML = originalHtml;
                }, 2000);
            });
        });

        // Countdown function
        function startCountdown() {
            countdownInterval = setInterval(() => {
                timeLeft--;

                const minutes = Math.floor(timeLeft / 60);
                const seconds = timeLeft % 60;

                document.querySelector('.countdown-text').textContent =
                    `Do not close this page until you complete the deposit or the timer expires (${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')})`;

                if (timeLeft <= 0) {
                    clearInterval(countdownInterval);
                    document.querySelector('.countdown-text').textContent =
                        'Timer expired. Please refresh the page if you still need to make a deposit.';
                }
            }, 1000);
        }
    </script>
</body>
</html>
<?php /**PATH C:\Users\user\Desktop\MIB\resources\views/users/deposit.blade.php ENDPATH**/ ?>