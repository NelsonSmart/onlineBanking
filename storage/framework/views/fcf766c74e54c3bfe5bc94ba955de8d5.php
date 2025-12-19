<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Marks International Bank</title>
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

         a{
                    text-decoration: none;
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

        .welcome-card {
            background: linear-gradient(135deg, var(--primary-purple), var(--light-purple));
            color: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(106, 13, 173, 0.3);
        }

        .action-btn {
            background-color: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            border-radius: 8px;
            padding: 8px 15px;
            transition: all 0.3s;
        }

        .action-btn:hover {
            background-color: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .card-header {
            background-color: white;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            font-weight: 600;
            border-radius: 15px 15px 0 0 !important;
        }

        .transaction-item {
            border-left: 4px solid var(--primary-purple);
            padding-left: 15px;
            margin-bottom: 15px;
        }

        .credit {
            border-left-color: #28a745;
        }

        .debit {
            border-left-color: #dc3545;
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

        .account-detail-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .account-detail-label {
            color: var(--dark-grey);
            font-weight: 500;
        }

        .account-detail-value {
            font-weight: 500;
            text-align: right;
        }

        .account-number {
            font-family: 'Courier New', monospace;
            letter-spacing: 1px;
        }

        .copy-btn {
            cursor: pointer;
            color: var(--primary-purple);
            margin-left: 10px;
        }

        .copy-btn:hover {
            color: var(--light-purple);
        }

        .modal-header {
            border-bottom: none;
            padding-bottom: 0;
        }

        .modal-footer {
            border-top: none;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.2);
            }
            100% {
                transform: scale(1);
            }
        }

        .stats-item {
            text-align: center;
            padding: 15px;
        }

        .stats-value {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-purple);
        }

        .stats-label {
            font-size: 14px;
            color: var(--dark-grey);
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
    </style>
</head>
<body>
    <!-- Top Navigation Bar -->
    <?php echo $__env->make('inc.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Sidebar Navigation -->
    <?php echo $__env->make('inc.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container-fluid">
            <!-- Welcome Card -->
            <div class="row">
                <div class="col-12">
                    <div class="card welcome-card">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h5 class="card-title">Welcome back, <strong><?php echo e(Auth::user()->username); ?></strong></h5>
                                    <p class="card-text mb-4">Marks International Bank</p>
                                    <h2 class="mb-4">$<?php echo e(number_format(Auth::user()->account->balance, 2)); ?> <small class="fs-6 fw-light">Available Balance</small></h2>

                                    <div class="d-flex flex-wrap gap-3">
                                        <a href="<?php echo e(route('send')); ?>" class="action-btn"><i class="fas fa-paper-plane me-2"></i> Send</a>
                                        <a href="<?php echo e(route('deposit')); ?>" class="action-btn"><i class="fas fa-wallet me-2"></i> Deposit</a>
                                        <a href="<?php echo e(route('card')); ?>"  class="action-btn"><i class="fas fa-credit-card me-2"></i> Cards</a>
                                        <button class="action-btn"  onclick="showAccountDetails()"><i class="fas fa-info-circle me-2"></i> Details</button>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <!-- Recent Activity Card -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header bg-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Recent Activity</h5>
                                <a href="<?php echo e(route('history')); ?>" class="text-decoration-none">View All</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php if(Auth::user()->account->transactions->count() == 0): ?>
                                <div class="text-center text-muted my-5">
                                    <i class="fas fa-exclamation-circle fa-2x mb-3"></i>
                                    <p>No recent transactions found.</p>
                                </div>
                            <?php else: ?>
                                <div class="transaction-list">
                                    <?php $__currentLoopData = Auth::user()->account->transactions->sortByDesc('created_at')->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="transaction-item <?php echo e($transaction->type == 'credit' ? 'credit' : 'debit'); ?>">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <h6 class="mb-1">
                                                        <i class="fas fa-arrow-<?php echo e($transaction->type == 'credit' ? 'down' : 'up'); ?> text-<?php echo e($transaction->type == 'credit' ? 'success' : 'danger'); ?> me-2"></i>
                                                        <?php echo e($transaction->description ?? 'Transaction'); ?>

                                                    </h6>
                                                    <small class="text-muted"><?php echo e($transaction->created_at->diffForHumans()); ?></small>
                                                </div>
                                                <div class="text-end">
                                                    <h6 class="mb-1"><?php echo e($transaction->type == 'credit' ? '+' : '-'); ?>$<?php echo e(number_format($transaction->amount, 2)); ?></h6>
                                                    <small class="badge bg-<?php echo e($transaction->status == 'completed' ? 'success' : 'warning'); ?> bg-opacity-10 text-<?php echo e($transaction->status == 'completed' ? 'success' : ($transaction->status == 'failed' ? 'danger' : 'warning')); ?>">
                                                        <?php echo e(ucfirst($transaction->status)); ?>

                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>

                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Account Statistics Card -->
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">Account Statistics</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-6 mb-4">
                                    <div class="stats-item">
                                        <div class="stats-value">$5,000</div>
                                        <div class="stats-label">Daily Limit</div>
                                    </div>
                                </div>
                                <div class="col-6 mb-4">
                                    <div class="stats-item">
                                        <div class="stats-value">$25,000</div>
                                        <div class="stats-label">Monthly Limit</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="stats-item">
                                        <div class="stats-value">2.5%</div>
                                        <div class="stats-label">Interest Rate</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="stats-item">
                                        <div class="stats-value">
                                            <?php
                                                $created = Auth::user()->account->created_at;
                                                $now = \Carbon\Carbon::now();
                                                $diff = $created->diff($now);
                                                $years = $diff->y;
                                                $months = $diff->m;
                                                $age = '';
                                                if ($years > 0) {
                                                    $age .= $years . ' ' . \Illuminate\Support\Str::plural('year', $years);
                                                }
                                                if ($months > 0) {
                                                    if ($age) $age .= ' ';
                                                    $age .= $months . ' ' . \Illuminate\Support\Str::plural('month', $months);
                                                }
                                                if (!$age) $age = 'Newly Created';
                                            ?>
                                            <?php echo e($age); ?>

                                        </div>
                                        <div class="stats-label">Account Age</div>
                                    </div>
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

     <!-- Account Details Modal -->
    <div class="modal fade" id="accountDetailsModal" tabindex="-1" aria-labelledby="accountDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="accountDetailsModalLabel">Account Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <div style="width: 80px; height: 80px; background-color: var(--light-blue); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; color: var(--primary-purple); font-size: 24px; font-weight: bold;">
                            <?php echo e(strtoupper(substr(Auth::user()->firstname, 0, 1))); ?><?php echo e(strtoupper(substr(Auth::user()->lastname, 0, 1))); ?>

                        </div>
                        <h5> <?php echo e(Auth::user()->firstname); ?> <?php echo e(Auth::user()->lastname); ?></h5>
                        <p class="text-muted">Primary Account</p>
                    </div>

                    <div class="account-detail-item">
                        <span class="account-detail-label">Account Number</span>
                        <span class="account-detail-value">
                            <span class="account-number"><?php echo e(Auth::user()->account->number); ?></span>
                            <span class="copy-btn" onclick="copyToClipboard('<?php echo e(Auth::user()->account->number); ?>')">
                                <i class="fas fa-copy"></i>
                            </span>
                        </span>
                    </div>

                    <div class="account-detail-item">
                        <span class="account-detail-label">Account Type</span>
                        <span class="account-detail-value"><?php echo e(Auth::user()->account->type); ?></span>
                    </div>




                    <div class="account-detail-item" style="border-bottom: none;">
                        <span class="account-detail-label">Opened On</span>
                        <span class="account-detail-value"><?php echo e(Auth::user()->account->created_at->format('F j, Y')); ?></span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">
                        <i class="fas fa-share-alt me-2"></i> Share Details
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
     <script>
        // Function to copy text to clipboard
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                alert('Copied to clipboard: ' + text);
            }, function() {
                alert('Failed to copy text');
            });
        }

        // Initialize modal (add this to your existing script)
        const accountDetailsModal = new bootstrap.Modal(document.getElementById('accountDetailsModal'));

        // Function to trigger modal (call this when Details button is clicked)
        function showAccountDetails() {
            accountDetailsModal.show();
        }
    </script>
</body>
</html>
<?php /**PATH C:\Users\user\Desktop\MIB\resources\views/home.blade.php ENDPATH**/ ?>