<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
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
    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo e(route('admin.dashboard')); ?>">
                <img src="#" alt="Marks International Bank" style="height: 40px;">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item dropdown">
                        <a class="btn btn-danger w-100" href="<?php echo e(route('logout')); ?>" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"> <i class="fas fa-sign-out-alt"></i> Logout</a>

                    </li>
                </ul>
            </div>
        </div>
    </nav>

            <nav class="col-md-2 d-none d-md-block bg-light sidebar">
                <div class="sidebar-sticky">
                    <h1 class="sidebar-title">Admin Dashboard</h1>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link " href="<?php echo e(route('admin.dashboard')); ?>">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('admin.users')); ?>">
                                <i class="fas fa-users"></i> Users
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('admin.transactions')); ?>">
                                <i class="fas fa-exchange-alt"></i> Transactions
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fas fa-credit-card"></i> Cards
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('admin.recipients')); ?>">
                                <i class="fas fa-address-book"></i> Recipients
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fas fa-gavel"></i> Disputes
                            </a>
                        </li>
                    </ul>


                    <div class="sidebar-footer mt-5">
                        <a href="<?php echo e(route('logout')); ?>" class="btn btn-danger w-100" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                        <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
                            <?php echo csrf_field(); ?>
                        </form>
                </div>
            </nav>

                <?php echo $__env->yieldContent('content'); ?>
    <nav class="bottom-nav d-lg-none">
        <div class="container">
            <ul class="nav justify-content-between w-100">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('admin.dashboard')); ?>">
                        <i class="fas fa-tachometer-alt"></i>
                        <span class="d-block">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('admin.users')); ?>">
                        <i class="fas fa-users"></i>
                        <span class="d-block">Users</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('admin.transactions')); ?>">
                        <i class="fas fa-exchange-alt"></i>
                        <span class="d-block">Transactions</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-credit-card"></i>
                        <span class="d-block">Cards</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('admin.recipients')); ?>">
                        <i class="fas fa-address-book"></i>
                        <span class="d-block">Recipients</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize tooltips
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
     <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize any JavaScript functionality here if needed
        });
    </script>
</body>
</html>
<!-- This is the admin dashboard view for Marks International Bank. It displays key metrics and recent transactions for administrators. The layout includes a sidebar for navigation and a main content area for displaying statistics and transaction
<?php /**PATH C:\Users\user\Desktop\MIB\resources\views/admin/inc/base.blade.php ENDPATH**/ ?>