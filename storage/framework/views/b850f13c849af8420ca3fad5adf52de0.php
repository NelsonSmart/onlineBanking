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

        <div class="container py-4">
        <!-- Transactions List Page (default view) -->
        <div id="transactionsPage">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">Transactions</h4>
                <div>
                    <button class="btn btn-outline-secondary me-2">
                        <i class="fas fa-download me-1"></i> Export
                    </button>
                    <button class="btn btn-outline-primary">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                </div>
            </div>
            <!-- Filter Tabs -->
            <ul class="nav filter-tabs mb-4" id="transactionFilter" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?php echo e(request('type') == null ? 'active' : ''); ?>" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab"
                        onclick="window.location='<?php echo e(route('history')); ?>'">
                        All Transactions
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?php echo e(request('type') == 'incoming' ? 'active' : ''); ?>" id="incoming-tab" data-bs-toggle="tab" data-bs-target="#incoming" type="button" role="tab"
                        onclick="window.location='<?php echo e(route('history', ['type' => 'incoming'])); ?>'">
                        Incoming
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?php echo e(request('type') == 'outgoing' ? 'active' : ''); ?>" id="outgoing-tab" data-bs-toggle="tab" data-bs-target="#outgoing" type="button" role="tab"
                        onclick="window.location='<?php echo e(route('history', ['type' => 'outgoing'])); ?>'">
                        Outgoing
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?php echo e(request('type') == 'transfers' ? 'active' : ''); ?>" id="transfers-tab" data-bs-toggle="tab" data-bs-target="#transfers" type="button" role="tab"
                        onclick="window.location='<?php echo e(route('history', ['type' => 'transfers'])); ?>'">
                        Transfers
                    </button>
                </li>
            </ul>

            <!-- Date Filter (static for now) -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-secondary active">Last 30 days</button>
                    <button type="button" class="btn btn-outline-secondary">3 months</button>
                    
                </div>
                <div class="text-muted">
                    Showing <?php echo e($transactions->count()); ?> of <?php echo e($transactions->total()); ?> transactions
                </div>
            </div>

            <!-- Transactions List -->
            <?php if($transactions->count()): ?>
                <div class="transaction-card card mb-4" id="transactionsList">
                    <div class="transaction-header">
                        <h5 class="mb-0">
                            <?php echo e(\Carbon\Carbon::parse($transactions->first()->created_at)->format('F Y')); ?>

                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <?php $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('history.detail', $transaction->id)); ?>" class="text-decoration-none text-dark">
                                <div class="transaction-item <?php echo e($transaction->type); ?> <?php echo e($transaction->category == 'transfer' ? 'transfer' : ''); ?>">
                                    <div class="transaction-icon">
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
                                    <div class="transaction-info">
                                        <div class="transaction-title"><?php echo e($transaction->title ?? ucfirst($transaction->category)); ?></div>
                                        <div class="transaction-meta">
                                            <?php echo e($transaction->description ?? 'Transaction'); ?>

                                        </div>
                                        <span class="transaction-status status-<?php echo e($transaction->status); ?>">
                                            <?php echo e(ucfirst($transaction->status)); ?>

                                        </span>
                                    </div>
                                    <div class="transaction-amount">
                                        <?php if($transaction->type == 'credit'): ?>
                                            +<?php echo e(number_format($transaction->amount, 2)); ?>

                                        <?php else: ?>
                                            -<?php echo e(number_format($transaction->amount, 2)); ?>

                                        <?php endif; ?>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    No transactions found.
                </div>
            <?php endif; ?>

            <!-- Pagination -->
            <?php if($transactions->hasPages()): ?>
                <nav class="mt-4">
                    <?php echo e($transactions->links('pagination::bootstrap-5')); ?>

                </nav>
            <?php endif; ?>
        </div>

    </div>


    </div>



    <!-- Bottom Navigation (Mobile Only) -->
   <?php echo $__env->make('inc.mobar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>



        // Hide transaction detail page
        function hideTransactionDetail() {
            document.getElementById('transactionsPage').style.display = 'block';
            document.getElementById('transactionDetailPage').style.display = 'none';
        }

        // In a real implementation, you would have more sophisticated logic
        // to handle different transaction types and populate the detail page
    </script>
</body>
</html>
<?php /**PATH C:\Users\user\Desktop\MIB\resources\views/users/history.blade.php ENDPATH**/ ?>