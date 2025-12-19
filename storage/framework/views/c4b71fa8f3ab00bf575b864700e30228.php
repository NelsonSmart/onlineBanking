<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transactions | Marks International Bank</title>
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


        .transaction-card {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border: none;
        }

        .transaction-header {
            background-color: white;
            border-radius: 15px 15px 0 0 !important;
            padding: 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .transaction-item {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.2s;
            cursor: pointer;
        }

        .transaction-item:hover {
            background-color: rgba(106, 13, 173, 0.03);
        }

        .transaction-item:last-child {
            border-bottom: none;
            border-radius: 0 0 15px 15px;
        }

        .transaction-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 18px;
        }

        .credit .transaction-icon {
            background-color: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }

        .debit .transaction-icon {
            background-color: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }

        .transfer .transaction-icon {
            background-color: rgba(13, 110, 253, 0.1);
            color: #0d6efd;
        }

        .transaction-info {
            flex: 1;
        }

        .transaction-title {
            font-weight: 500;
            margin-bottom: 3px;
        }

        .transaction-meta {
            font-size: 13px;
            color: var(--dark-grey);
        }

        .transaction-amount {
            font-weight: 500;
            text-align: right;
        }

        .credit .transaction-amount {
            color: #28a745;
        }

        .debit .transaction-amount {
            color: #dc3545;
        }

        .transaction-status {
            font-size: 12px;
            padding: 3px 8px;
            border-radius: 12px;
            margin-top: 3px;
            display: inline-block;
        }

        .status-completed {
            background-color: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }

        .status-pending {
            background-color: rgba(255, 193, 7, 0.1);
            color: #ffc107;
        }

        .status-failed {
            background-color: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }

        .filter-tabs .nav-link {
            color: var(--dark-grey);
            border: none;
            padding: 10px 15px;
            font-weight: 500;
        }

        .filter-tabs .nav-link.active {
            color: var(--primary-purple);
            border-bottom: 3px solid var(--primary-purple);
            background-color: transparent;
        }

        .detail-card {
            background-color: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .detail-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .detail-title {
            font-weight: 600;
            margin-bottom: 0;
        }

        .detail-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .detail-amount {
            font-size: 28px;
            font-weight: 600;
            margin: 20px 0;
            text-align: center;
        }

        .detail-row {
            display: flex;
            margin-bottom: 15px;
        }

        .detail-label {
            flex: 0 0 120px;
            color: var(--dark-grey);
            font-weight: 500;
        }

        .detail-value {
            flex: 1;
            font-weight: 500;
            word-break: break-word;
        }

        .timeline {
            position: relative;
            padding-left: 30px;
            margin-top: 20px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 7px;
            top: 0;
            bottom: 0;
            width: 2px;
            background-color: #e9ecef;
        }

        .timeline-item {
            position: relative;
            padding-bottom: 20px;
        }

        .timeline-item:last-child {
            padding-bottom: 0;
        }

        .timeline-dot {
            position: absolute;
            left: -30px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background-color: var(--primary-purple);
            border: 3px solid white;
        }

        .timeline-date {
            font-size: 13px;
            color: var(--dark-grey);
            margin-bottom: 5px;
        }

        .timeline-content {
            font-size: 14px;
        }

        .btn-dispute {
            background-color: white;
            border: 1px solid #dc3545;
            color: #dc3545;
            transition: all 0.3s;
        }

        .btn-dispute:hover {
            background-color: #dc3545;
            color: white;
        }

        .receipt-preview {
            border: 1px dashed #dee2e6;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .receipt-preview:hover {
            border-color: var(--light-purple);
            background-color: rgba(156, 111, 222, 0.05);
        }

        .receipt-icon {
            font-size: 40px;
            color: var(--primary-purple);
            margin-bottom: 15px;
        }

        @media (max-width: 768px) {
            .filter-tabs .nav-link {
                padding: 8px 10px;
                font-size: 14px;
            }

            .detail-row {
                flex-direction: column;
            }

            .detail-label {
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body> <!-- Top Navigation Bar -->

    <?php echo $__env->make('inc.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Sidebar Navigation -->
    <?php echo $__env->make('inc.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Transaction Detail Page (hidden by default) -->
        <div id="transactionDetailPage" style="display: block;">
            <div class="d-flex align-items-center mb-4">
                <a href="<?php echo e(route('history')); ?>" class="btn btn-outline-secondary me-3">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
                <h4 class="mb-0">Transaction Details</h4>
            </div>
            <!-- Transaction Summary Card -->
            <?php if(isset($transaction)): ?>
                <div class="detail-card">
                    <div class="detail-header">
                        <h5 class="detail-title"><?php echo e($transaction->type ?? ucfirst($transaction->type)); ?></h5>
                        <div class="transaction-status status-<?php echo e($transaction->status); ?>">
                            <?php echo e(ucfirst($transaction->status)); ?>

                        </div>
                    </div>

                    <div class="text-center">
                        <div class="detail-icon"
                            <?php if($transaction->type == 'credit'): ?>
                                style="background-color: rgba(40, 167, 69, 0.1); color: #28a745;"
                            <?php elseif($transaction->type == 'debit'): ?>
                                style="background-color: rgba(220, 53, 69, 0.1); color: #dc3545;"
                            <?php elseif($transaction->category == 'transfer'): ?>
                                style="background-color: rgba(13, 110, 253, 0.1); color: #0d6efd;"
                            <?php else: ?>
                                style="background-color: #f8f9fa; color: #343a40;"
                            <?php endif; ?>
                        >
                            <?php if($transaction->type == 'credit'): ?>
                                <i class="fas fa-arrow-down"></i>
                            <?php elseif($transaction->type == 'debit'): ?>
                                <i class="fas fa-arrow-up"></i>
                            <?php elseif($transaction->category == 'transfer'): ?>
                                <i class="fas fa-exchange-alt"></i>
                            <?php else: ?>
                                <i class="fas fa-receipt"></i>
                            <?php endif; ?>
                        </div>
                        <div class="detail-amount
                            <?php if($transaction->type == 'credit'): ?> text-success
                            <?php elseif($transaction->type == 'debit'): ?> text-danger
                            <?php endif; ?>
                        ">
                            <?php if($transaction->type == 'credit'): ?>
                                +<?php echo e(number_format($transaction->amount, 2)); ?>

                            <?php else: ?>
                                -<?php echo e(number_format($transaction->amount, 2)); ?>

                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label">Date</div>
                        <div class="detail-value">
                            <?php echo e(\Carbon\Carbon::parse($transaction->created_at)->format('F d, Y \a\t h:i A')); ?>

                        </div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Transaction ID</div>
                        <div class="detail-value"><?php echo e($transaction->reference); ?></div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Description</div>
                        <div class="detail-value"><?php echo e($transaction->description ?? 'Transaction'); ?></div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Category</div>
                        <div class="detail-value"><?php echo e(ucfirst($transaction->recipient_name)); ?></div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Payment Method</div>
                        <div class="detail-value"><?php echo e($transaction->recipient_account ?? 'N/A'); ?></div>
                    </div>
                    <?php if(!empty($transaction->merchant)): ?>
                    <div class="detail-row">
                        <div class="detail-label">Merchant</div>
                        <div class="detail-value"><?php echo e($transaction->merchant); ?></div>
                    </div>
                    <?php endif; ?>
                    <?php if(!empty($transaction->location)): ?>
                    <div class="detail-row">
                        <div class="detail-label">Location</div>
                        <div class="detail-value"><?php echo e($transaction->location); ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    Select a transaction to view details.
                </div>
            <?php endif; ?>

            <!-- Actions Card -->
            <div class="detail-card">
                <h5 class="detail-title mb-4">Actions</h5>

                <div class="d-flex flex-wrap gap-3">
                    <button class="btn btn-outline-primary flex-grow-1">
                        <i class="fas fa-share-alt me-2"></i> Share Details
                    </button>
                    <button class="btn btn-outline-secondary flex-grow-1">
                        <i class="fas fa-print me-2"></i> Print
                    </button>
                    <button class="btn btn-dispute flex-grow-1">
                        <i class="fas fa-flag me-2"></i> Dispute Transaction
                    </button>
                </div>
            </div>
        </div>
    </div>


    </div>



    <!-- Bottom Navigation (Mobile Only) -->
   <?php echo $__env->make('inc.mobar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>
<?php /**PATH C:\Users\user\Desktop\MIB\resources\views/users/history-detail.blade.php ENDPATH**/ ?>