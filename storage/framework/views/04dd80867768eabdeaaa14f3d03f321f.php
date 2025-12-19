<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Money | Marks International Bank</title>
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


        .transfer-card {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border: none;
        }

        .transfer-header {
            background-color: white;
            border-radius: 15px 15px 0 0 !important;
            padding: 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .transfer-tabs .nav-link {
            color: var(--dark-grey);
            border: none;
            padding: 12px 20px;
            font-weight: 500;
        }

        .transfer-tabs .nav-link.active {
            color: var(--primary-purple);
            border-bottom: 3px solid var(--primary-purple);
            background-color: transparent;
        }

        .recipient-card {
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .recipient-card:hover {
            border-color: var(--light-purple);
            background-color: rgba(156, 111, 222, 0.05);
        }

        .recipient-card.selected {
            border-color: var(--primary-purple);
            background-color: rgba(106, 13, 173, 0.05);
        }

        .recipient-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--light-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-purple);
            font-weight: bold;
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

        .transfer-summary {
            background-color: #f9f9f9;
            border-radius: 10px;
            padding: 20px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .summary-label {
            color: var(--dark-grey);
        }

        .summary-value {
            font-weight: 500;
        }

        .fee-free {
            color: #28a745;
            font-weight: 500;
        }

        .btn-send {
            background-color: var(--primary-purple);
            color: white;
            padding: 12px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-send:hover {
            background-color: #5a0b9b;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(106, 13, 173, 0.3);
        }

        .recent-contact {
            display: flex;
            align-items: center;
            padding: 10px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .recent-contact:hover {
            background-color: rgba(106, 13, 173, 0.05);
        }

        .recent-contact-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: var(--light-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-purple);
            font-weight: bold;
            margin-right: 12px;
            font-size: 14px;
        }

        .transfer-type-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: rgba(106, 13, 173, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-purple);
            font-size: 18px;
            margin-right: 15px;
        }

        .saved-bank {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .saved-bank:hover {
            border-color: var(--light-purple);
            background-color: rgba(156, 111, 222, 0.05);
        }

        .saved-bank.selected {
            border-color: var(--primary-purple);
            background-color: rgba(106, 13, 173, 0.05);
        }

        .bank-logo {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background-color: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            overflow: hidden;
        }

        .bank-logo img {
            max-width: 100%;
            max-height: 100%;
        }

        @media (max-width: 768px) {
            .transfer-tabs .nav-link {
                padding: 10px 15px;
                font-size: 14px;
            }
        }

         /* Add these new styles to your existing CSS */
        .modal-header {
            border-bottom: none;
            padding-bottom: 0;
        }

        .modal-footer {
            border-top: none;
        }

        .form-step {
            display: none;
        }

        .form-step.active {
            display: block;
            animation: fadeIn 0.3s;
        }

        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }

        .step {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #e9ecef;
            color: #6c757d;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 10px;
            font-weight: bold;
        }

        .step.active {
            background-color: var(--primary-purple);
            color: white;
        }

        .step.completed {
            background-color: var(--light-purple);
            color: white;
        }

        .step-connector {
            flex: 1;
            height: 2px;
            background-color: #e9ecef;
            margin: 0 -5px;
            position: relative;
            top: 15px;
        }

        .step-connector.active {
            background-color: var(--light-purple);
        }

        .bank-logo-preview {
            width: 80px;
            height: 80px;
            border-radius: 10px;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            overflow: hidden;
            border: 1px dashed #ced4da;
            cursor: pointer;
        }

        .bank-logo-preview img {
            max-width: 100%;
            max-height: 100%;
        }

        .bank-logo-preview i {
            font-size: 24px;
            color: #6c757d;
        }

        #bankLogoInput {
            display: none;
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
                <div class="col-lg-10">
                    <div class="transfer-card card">
                        <div class="transfer-header">
                            <h4 class="mb-0">Send Money</h4>
                        </div>
                        <div class="card-body">
                            <!-- Transfer Tabs -->
                            <ul class="nav transfer-tabs mb-4" id="transferTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="internal-tab" data-bs-toggle="tab" data-bs-target="#internal" type="button" role="tab">
                                        <i class="fas fa-user-friends me-2"></i>To Another MIB Account
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="external-tab" data-bs-toggle="tab" data-bs-target="#external" type="button" role="tab">
                                        <i class="fas fa-university me-2"></i>To Other Banks
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="international-tab" data-bs-toggle="tab" data-bs-target="#international" type="button" role="tab">
                                        <i class="fas fa-globe me-2"></i>International
                                    </button>
                                </li>
                            </ul>

                            <div class="tab-content" id="transferTabContent">
                                <!-- Internal Transfer Tab -->
                                <div class="tab-pane fade show active" id="internal" role="tabpanel">
                                    <div class="row">
                                        <div class="col-lg-7">
                                            <h5 class="mb-3">Select Recipient</h5>
                                             <?php if(session('message')): ?>
                                                <div class="alert alert-success">
                                                    <?php echo e(session('message')); ?>

                                                </div>

                                             <?php endif; ?>

                                                <?php if(Auth::user()->recipients->count() > 0): ?>
                                                    <h5 class="mb-3">Recent Contacts</h5>
                                                    <div class="mb-4">
                                                        <?php $__currentLoopData = Auth::user()->recipients->sortByDesc('created_at')->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $recipient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <div class="recent-contact" data-recipient-id="<?php echo e($recipient->id); ?>">
                                                                <div class="recent-contact-avatar"><?php echo e(strtoupper(substr($recipient->name, 0, 2))); ?></div>
                                                                <div>
                                                                    <h6 class="mb-1"><?php echo e($recipient->name); ?></h6>
                                                                    <p class="mb-0 text-muted"><?php echo e($recipient->email); ?></p>
                                                                </div>
                                                            </div>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </div>
                                                <?php endif; ?>


                                            <!-- Recipient Selection -->
                                            <div class="mb-4">
                                                <?php if(Auth::user()->recipients->count() > 0): ?>
                                                    <h6 class="text-muted mb-3">Saved Recipients</h6>
                                                    <?php $__currentLoopData = Auth::user()->recipients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $recipient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <?php if($recipient->type != 'bank_account' && $recipient->type != 'external'): ?>
                                                            <div class="recipient-card" data-recipient-id="<?php echo e($recipient->id); ?>" >
                                                                <div class="d-flex align-items-center">
                                                                    <div class="recipient-avatar"><?php echo e(strtoupper(substr($recipient->name, 0, 2))); ?></div>
                                                                    <div class="ms-3">
                                                                        <h6 class="mb-1" id="recipientName"><?php echo e($recipient->name); ?></h6>
                                                                        <p class="mb-0 text-muted" id="recipientDetails"><?php echo e($recipient->email); ?> • <?php echo e($recipient->account_number); ?></p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php endif; ?>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                <?php endif; ?>

                                                <script>
                                                    document.addEventListener('DOMContentLoaded', function () {
                                                        const recipientCards = document.querySelectorAll('.recipient-card');
                                                        recipientCards.forEach(card => {
                                                            card.addEventListener('click', function() {
                                                                recipientCards.forEach(c => c.classList.remove('selected'));
                                                                this.classList.add('selected');
                                                                // Optionally update summary here if needed
                                                            });
                                                        });
                                                    });
                                                </script>

                                            </div>

                                            <!-- New Recipient Button -->
                                            <button class="btn btn-outline-primary w-100 mb-4" data-bs-toggle="modal" data-bs-target="#addRecipientModal">
                                                <i class="fas fa-plus me-2"></i>Add New Recipient
                                            </button>


                                    <form action="<?php echo e(route('transfer.internal')); ?>" method="POST">
                                        <?php echo csrf_field(); ?>


                                        <input type="hidden" name="recipient_id" id="recipientId" value="">

                                        <script>
                                            document.addEventListener('DOMContentLoaded', function () {
                                                const recipientCards = document.querySelectorAll('.recipient-card');
                                                const recipientIdInput = document.getElementById('recipientId');

                                                recipientCards.forEach(card => {
                                                    card.addEventListener('click', function() {
                                                        const selectedId = this.getAttribute('data-recipient-id');
                                                        recipientIdInput.value = selectedId;
                                                    });
                                                });
                                            });
                                        </script>




                                            <!-- Amount Input -->
                                            <h5 class="mb-3">Amount</h5>
                                            <div class="amount-input mb-3">
                                                <span class="currency">$</span>
                                                <input type="number" class="form-control form-control-lg" name="amount" id="internalAmount" placeholder="0.00" min="1" step="0.01">
                                            </div>

                                            <!-- Memo/Note -->
                                            <div class="mb-4">
                                                <label for="internalMemo" class="form-label">Add a note (optional)</label>
                                                <input type="text" class="form-control" id="internalMemo" name="description" placeholder="e.g. Rent payment">
                                            </div>
                                        </div>

                                        <div class="col-lg-5">
                                            <div class="transfer-summary">
                                                <h5 class="mb-4">Transfer Summary</h5>

                                                <div class="summary-item">
                                                    <span class="summary-label">Recipient</span>
                                                    <span class="summary-value"></span>
                                                </div>
                                                <div class="summary-item">
                                                    <span class="summary-label">Account</span>
                                                    <span class="summary-value"></span>
                                                </div>
                                                <div class="summary-item">
                                                    <span class="summary-label">Amount</span>
                                                    <span class="summary-value">$0.00</span>
                                                </div>
                                                <div class="summary-item">
                                                    <span class="summary-label">Fee</span>
                                                    <span class="fee-free">Free</span>
                                                </div>

                                                <hr>

                                                <div class="summary-item">
                                                    <span class="summary-label">Total</span>
                                                    <span class="summary-value fw-bold">$0.00</span>
                                                </div>

                                                <button class="btn btn-send btn-lg w-100 mt-4" disabled>
                                                    <i class="fas fa-paper-plane me-2"></i> Send Money
                                                </button>

                                    </form>


                                                    <?php if($errors->has('insufficient_balance')): ?>
                                                        <div class="alert alert-danger mt-3">
                                                            <?php echo e($errors->first('insufficient_balance')); ?>

                                                        </div>
                                                    <?php endif; ?>

                                                <div class="alert alert-info mt-3">
                                                    <i class="fas fa-info-circle me-2"></i>
                                                    Transfers to MIB accounts are instant and free of charge.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- External Transfer Tab -->
                                <div class="tab-pane fade" id="external" role="tabpanel">
                                    <div class="row">
                                        <div class="col-lg-7">
                                            <h5 class="mb-3">Transfer Details</h5>

                                            <!-- Saved Banks -->
                                            <div class="mb-4">
                                            <?php if(Auth::user()->recipients->count() > 0): ?>
                                                <h6 class="text-muted mb-3">Saved Banks</h6>
                                                <?php $__currentLoopData = Auth::user()->recipients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $recipient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php if($recipient->type != 'user' && $recipient->type != 'external'): ?>
                                                        <div class="saved-bank<?php echo e(old('bank_recipient_id') == $recipient->id ? ' selected' : ''); ?>" data-bank-recipient-id="<?php echo e($recipient->id); ?>">
                                                            <div class="d-flex align-items-center">
                                                                <div class="bank-logo">
                                                                    <?php echo e(strtoupper(substr($recipient->bank_name, 0, 2))); ?>

                                                                </div>
                                                                <div>
                                                                    <h6 class="mb-1"><?php echo e($recipient->bank_name); ?></h6>
                                                                    <p class="mb-0 text-muted"><?php echo e($recipient->account_number); ?></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                             <?php endif; ?>
                                            </div>

                                            <!-- New Bank Button -->
                                            <button class="btn btn-outline-primary w-100 mb-4" data-bs-toggle="modal" data-bs-target="#addBankModal">
                                                <i class="fas fa-plus me-2"></i>Add New Bank Account
                                            </button>

                                             <form action="<?php echo e(route('transfer.external')); ?>" method="POST">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="bank_recipient_id" id="bank_recipientId" value="">

                                            <script>
                                                document.addEventListener('DOMContentLoaded', function () {
                                                    const bankCards = document.querySelectorAll('.saved-bank');
                                                    const bankRecipientIdInput = document.getElementById('bank_recipientId');

                                                    bankCards.forEach(card => {
                                                        card.addEventListener('click', function() {
                                                            const selectedId = this.getAttribute('data-bank-recipient-id');
                                                            bankRecipientIdInput.value = selectedId;
                                                        });
                                                    });
                                                });
                                            </script>


                                            <!-- Amount Input -->
                                            <h5 class="mb-3">Amount</h5>
                                            <div class="amount-input mb-3">
                                                <span class="currency">$</span>
                                                <input type="number" class="form-control form-control-lg" id="externalAmount" placeholder="0.00" min="1" step="0.01" name="amount">
                                            </div>

                                            <!-- Memo/Note -->
                                            <div class="mb-4">
                                                <label for="externalMemo" class="form-label">Add a note (optional)</label>
                                                <input type="text" class="form-control" id="externalMemo" placeholder="e.g. Loan repayment" name="description">
                                            </div>
                                        </div>

                                        <div class="col-lg-5">
                                            <div class="transfer-summary">

                                                <h5 class="mb-4">Transfer Summary</h5>

                                                <div class="summary-item">
                                                    <span class="summary-label">Bank</span>
                                                    <span class="summary-value"></span>
                                                </div>
                                                <div class="summary-item">
                                                    <span class="summary-label">Account</span>
                                                    <span class="summary-value"></span>
                                                </div>
                                                <div class="summary-item">
                                                    <span class="summary-label">Amount</span>
                                                    <span class="summary-value">$0.00</span>
                                                </div>
                                                <div class="summary-item">
                                                    <span class="summary-label">Fee</span>
                                                    <span class="summary-value">$0.00</span>
                                                </div>

                                                <hr>

                                                <div class="summary-item">
                                                    <span class="summary-label">Total</span>
                                                    <span class="summary-value fw-bold">$0.00</span>
                                                </div>

                                                <div class="alert alert-warning">
                                                    <i class="fas fa-clock me-2"></i>
                                                    Transfers typically arrive in 1-3 business days.
                                                </div>

                                                <button class="btn btn-send btn-lg w-100 mt-2" disabled>
                                                    <i class="fas fa-paper-plane me-2"></i> Send Money
                                                </button>
                                            </div>
                                        </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- International Transfer Tab -->
                                <div class="tab-pane fade" id="international" role="tabpanel">
                                    <div class="row">
                                        <div class="col-lg-7">
                                            <h5 class="mb-3">International Transfer</h5>

                                            <form action="<?php echo e(route('process.transfer')); ?>" method="POST">
                                                <?php echo csrf_field(); ?>

                                            <!-- Country Selection -->
                                            <div class="mb-4">
                                                <label for="countrySelect" class="form-label">Recipient's Country</label>
                                                <select class="form-select" id="countrySelect" name="country">
                                                    <option selected disabled>Select country</option>
                                                    <option value="UK">United Kingdom</option>
                                                    <option value="CA">Canada</option>
                                                    <option value="AU">Australia</option>
                                                    <option value="GE">Germany</option>
                                                    <option value="FR">France</option>
                                                </select>
                                            </div>

                                            <!-- Recipient Details -->
                                            <div class="mb-4">
                                                <label for="recipientName" class="form-label">Recipient's Full Name</label>
                                                <input type="text" class="form-control" id="recipientName" placeholder="As it appears on their bank account" name="recipient_name">
                                            </div>

                                            <!-- Bank Details -->
                                            <div class="mb-4">
                                                <label for="bankName" class="form-label">Bank Name</label>
                                                <input type="text" class="form-control" id="bankName" placeholder="Recipient's bank name" name="bank_name">
                                            </div>

                                            <div class="row mb-4">
                                                <div class="col-md-6">
                                                    <label for="accountNumber" class="form-label">Account Number</label>
                                                    <input type="text" class="form-control" id="accountNumber" placeholder="Recipient's account number" name="account_number">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="swiftCode" class="form-label">SWIFT/BIC Code</label>
                                                    <input type="text" class="form-control" id="swiftCode" placeholder="Bank's SWIFT code" name="swift_code">
                                                </div>
                                            </div>

                                            <!-- Amount Input -->
                                            <h5 class="mb-3">Amount</h5>
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <div class="amount-input">
                                                        <span class="currency">$</span>
                                                        <input type="number" class="form-control form-control-lg" id="internationalAmount" placeholder="0.00" min="50" step="0.01" name="amount">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="input-group">
                                                        <span class="input-group-text">≈</span>
                                                        <input type="text" class="form-control form-control-lg" placeholder="0.00" disabled>
                                                        <span class="input-group-text">EUR</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Purpose of Transfer -->
                                            <div class="mb-4">
                                                <label for="transferPurpose" class="form-label">Purpose of Transfer</label>
                                                <select class="form-select" id="transferPurpose" name="purpose">
                                                    <option selected disabled>Select purpose</option>
                                                    <option value="family_support">Family Support</option>
                                                    <option value="education">Education</option>
                                                    <option value="travel">Travel</option>
                                                    <option value="business_payment">Business Payment</option>
                                                    <option value="other">Other</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-5">
                                            <div class="transfer-summary">
                                                <h5 class="mb-4">Transfer Summary</h5>

                                                <div class="summary-item">
                                                    <span class="summary-label">Recipient Country</span>
                                                    <span class="summary-value">-</span>
                                                </div>
                                                <div class="summary-item">
                                                    <span class="summary-label">Amount</span>
                                                    <span class="summary-value">$0.00</span>
                                                </div>
                                                <div class="summary-item">
                                                    <span class="summary-label">Transfer Fee</span>
                                                    <span class="summary-value">$15.00</span>
                                                </div>
                                                <div class="summary-item">
                                                    <span class="summary-label">Exchange Rate</span>
                                                    <span class="summary-value">1 USD = 0.91 EUR</span>
                                                </div>

                                                <hr>

                                                <div class="summary-item">
                                                    <span class="summary-label">Total</span>
                                                    <span class="summary-value fw-bold">$15.00</span>
                                                </div>

                                                <div class="alert alert-warning">
                                                    <i class="fas fa-clock me-2"></i>
                                                    International transfers typically take 3-5 business days.
                                                </div>

                                                <button class="btn btn-send btn-lg w-100 mt-2" disabled>
                                                    <i class="fas fa-paper-plane me-2"></i> Send Internationally
                                                </button>
                                            </div>
                                        </form>
                                        </div>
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



     <!-- Add New Recipient Modal -->
    <div class="modal fade" id="addRecipientModal" tabindex="-1" aria-labelledby="addRecipientModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addRecipientModalLabel">Add New Recipient</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="<?php echo e(route('add.recipient')); ?>" method="POST">

                        <?php echo csrf_field(); ?>


                            <div class="mb-3">
                                <label for="recipientType" class="form-label">Recipient Type</label>
                                <select class="form-select" id="recipientType">
                                    <option value="email">Email Address</option>
                                    <option value="username">MIB Username</option>

                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="recipientIdentifier" class="form-label" id="recipientLabel">Email Address</label>
                                <input type="text" class="form-control" id="recipientIdentifier" name="email" placeholder="Enter recipient's email">
                            </div>
                            <div class="mb-3">
                                <label for="recipientNickname" class="form-label">Nickname (Optional)</label>
                                <input type="text" class="form-control" id="recipientNickname" name="nickname" placeholder="e.g. Mom, Roommate, Business Partner">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Add Recipient</button>
                        </div>

                    </form>
            </div>
        </div>
    </div>

    <!-- Add New Bank Account Modal -->
    <div class="modal fade" id="addBankModal" tabindex="-1" aria-labelledby="addBankModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addBankModalLabel">Add New Bank Account</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="<?php echo e(route('add.bank')); ?>" method="POST" id="bankForm">
                    <?php echo csrf_field(); ?>

                    <div class="step-indicator">
                        <div class="step active">1</div>
                        <div class="step-connector"></div>
                        <div class="step">2</div>
                        <div class="step-connector"></div>
                        <div class="step">3</div>
                    </div>

                    <div class="form-step active" id="step1">
                        <div class="text-center mb-4">
                            <div class="bank-logo-preview" id="bankLogoPreview">
                                <i class="fas fa-landmark"></i>
                            </div>
                            <input type="file" id="bankLogoInput" accept="image/*">
                            <button class="btn btn-sm btn-outline-primary" onclick="document.getElementById('bankLogoInput').click()">
                                <i class="fas fa-upload me-1"></i> Upload Bank Logo
                            </button>
                        </div>

                        <div class="mb-3">
                            <label for="bankNameInput" class="form-label">Bank Name</label>
                            <input type="text" class="form-control" id="bankNameInput" placeholder="e.g. Chase, Bank of America" name="bank_name" required>
                        </div>

                        <div class="mb-3">
                            <label for="bankCountry" class="form-label">Country</label>
                            <select class="form-select" id="bankCountry">
                                <option value="US" selected>United States</option>
                                <option value="GB">United Kingdom</option>
                                <option value="CA">Canada</option>
                                <option value="AU">Australia</option>
                                <option value="DE">Germany</option>
                                <option value="FR">France</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-step" id="step2">
                        <div class="mb-3">
                            <label for="accountNumber" class="form-label">Account Number</label>
                            <input type="text" class="form-control" id="accountNumber" placeholder="Enter account number" name="account_number" required>
                        </div>

                        <div class="mb-3">
                            <label for="routingNumber" class="form-label">Routing Number (USA only)</label>
                            <input type="text" class="form-control" id="routingNumber" placeholder="Enter routing number" name="bank_code">
                        </div>

                        <div class="mb-3">
                            <label for="accountType" class="form-label">Name</label>

                            <input type="text" class="form-control" id="accountType" placeholder="Enter name" name="name" required>
                        </div>
                    </div>

                    <div class="form-step" id="step3">
                        <div class="mb-3">
                            <label for="accountEmail" class="form-label">Name</label>

                            <input type="text" class="form-control" id="accountEmail" placeholder="Enter email" name="email" required>
                        </div>

                        <div class="mb-3">

                            <label for="accountNickname" class="form-label">Account Nickname (Optional)</label>
                            <input type="text" class="form-control" id="accountNickname" placeholder="e.g. Primary Checking, Savings Account" name="nickname">
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            For security, we'll make two small deposits to verify your account (takes 1-3 business days).
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="termsAgreement">
                            <label class="form-check-label" for="termsAgreement">
                                I confirm that I have the authority to link this bank account
                            </label>
                        </div>
                    </div>
                </form>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-outline-secondary" id="prevStepBtn" disabled>Previous</button>
                    <button type="button" class="btn btn-primary" id="nextStepBtn">Next</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Previous JavaScript remains the same

        // Add New Recipient Modal Logic
        const addRecipientModal = new bootstrap.Modal(document.getElementById('addRecipientModal'));
        const addBankModal = new bootstrap.Modal(document.getElementById('addBankModal'));

        // Show Add Recipient Modal when button clicked
        document.querySelectorAll('[data-target="addRecipient"]').forEach(btn => {
            btn.addEventListener('click', () => {
                addRecipientModal.show();
            });
        });

        // Show Add Bank Modal when button clicked
        document.querySelectorAll('[data-target="addBank"]').forEach(btn => {
            btn.addEventListener('click', () => {
                addBankModal.show();
            });
        });

        // Change recipient input label based on type
        document.getElementById('recipientType').addEventListener('change', function() {
            const label = document.getElementById('recipientLabel');
            const input = document.getElementById('recipientIdentifier');

            switch(this.value) {
                case 'email':
                    label.textContent = 'Email Address';
                    input.placeholder = 'Enter recipient\'s email';
                    input.name = 'email';
                    break;
                case 'username':
                    label.textContent = 'MIB Username';
                    input.placeholder = 'Enter recipient\'s username';
                    input.name = 'username';
                    break;

            }
        });



        // Multi-step form logic for bank account
        let currentStep = 1;
        const totalSteps = 3;

        document.getElementById('nextStepBtn').addEventListener('click', function() {
            if (currentStep < totalSteps) {
                // Validate current step before proceeding
                if (currentStep === 1 && !document.getElementById('bankNameInput').value) {
                    alert('Please enter bank name');
                    return;
                }

                // if (currentStep === 2 && !document.getElementById('accountNumber').value) {
                //     alert('Please enter account number');
                //     return;
                // }

                document.getElementById(`step${currentStep}`).classList.remove('active');
                document.querySelector(`.step:nth-child(${currentStep * 2 - 1})`).classList.remove('active');
                document.querySelector(`.step:nth-child(${currentStep * 2 - 1})`).classList.add('completed');

                currentStep++;

                document.getElementById(`step${currentStep}`).classList.add('active');
                document.querySelector(`.step:nth-child(${currentStep * 2 - 1})`).classList.add('active');

                // Update connector between previous and current step
                if (currentStep > 1) {
                    document.querySelector(`.step-connector:nth-child(${(currentStep - 1) * 2})`).classList.add('active');
                }

                // Update button text if last step
                if (currentStep === totalSteps) {
                    this.textContent = 'Submit';
                    this.type = 'submit'; // Change button type to submit

                }

                // Enable previous button
                document.getElementById('prevStepBtn').disabled = false;
            } else {
                // Submit form (in real app, this would send to server)
                if (!document.getElementById('termsAgreement').checked) {
                    alert('Please agree to the terms');
                    return;
                }
                document.querySelector('#bankForm').submit();



            }
        });

        document.getElementById('prevStepBtn').addEventListener('click', function() {
            if (currentStep > 1) {
                document.getElementById(`step${currentStep}`).classList.remove('active');
                document.querySelector(`.step:nth-child(${currentStep * 2 - 1})`).classList.remove('active');

                currentStep--;

                document.getElementById(`step${currentStep}`).classList.add('active');
                document.querySelector(`.step:nth-child(${currentStep * 2 - 1})`).classList.add('active');

                // Update button text if not last step
                document.getElementById('nextStepBtn').textContent = 'Next';

                // Disable previous button if first step
                if (currentStep === 1) {
                    this.disabled = true;
                }
            }
        });

        // Bank logo preview
        document.getElementById('bankLogoInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    document.getElementById('bankLogoPreview').innerHTML = `<img src="${event.target.result}" alt="Bank Logo">`;
                };
                reader.readAsDataURL(file);
            }
        });

        // Reset bank form when modal closes
        addBankModal._element.addEventListener('hidden.bs.modal', function() {
            resetBankForm();
        });

        function resetBankForm() {
            // Reset steps
            document.querySelectorAll('.form-step').forEach(step => step.classList.remove('active'));
            document.getElementById('step1').classList.add('active');

            document.querySelectorAll('.step').forEach((step, index) => {
                step.classList.remove('active', 'completed');
                if (index === 0) step.classList.add('active');
            });

            document.querySelectorAll('.step-connector').forEach(connector => {
                connector.classList.remove('active');
            });

            // Reset form fields
            document.getElementById('bankNameInput').value = '';
            document.getElementById('bankCountry').value = 'US';
            document.getElementById('accountNumber').value = '';
            document.getElementById('routingNumber').value = '';
            document.getElementById('accountType').value = '';
            document.getElementById('accountNickname').value = '';
            document.getElementById('termsAgreement').checked = false;

            // Reset buttons
            document.getElementById('prevStepBtn').disabled = true;
            document.getElementById('nextStepBtn').textContent = 'Next';
            currentStep = 1;

            // Reset logo preview
            document.getElementById('bankLogoPreview').innerHTML = '<i class="fas fa-landmark"></i>';
        }
    </script>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Amount input validation
        const amountInputs = document.querySelectorAll('input[type="number"]');
        const sendButtons = document.querySelectorAll('.btn-send');

        amountInputs.forEach(input => {
            input.addEventListener('input', function() {
                const minAmount = parseInt(this.getAttribute('min')) || 1;
                const parentTab = this.closest('.tab-pane').id;
                const correspondingBtn = document.querySelector(`#${parentTab} .btn-send`);

                if (this.value >= minAmount) {
                    correspondingBtn.disabled = false;

                    // Update summary
                    if (parentTab === 'international') {
                        const summaryAmount = document.querySelector(`#${parentTab} .summary-item:nth-child(3) .summary-value`);
                        summaryAmount.textContent = `$${parseFloat(this.value).toFixed(2)}`;
                    } else {
                        const summaryAmount = document.querySelector(`#${parentTab} .summary-item:nth-child(4) .summary-value`);
                        summaryAmount.textContent = `$${parseFloat(this.value).toFixed(2)}`;
                    }
                    // const summaryAmount = document.querySelector(`#${parentTab} .summary-item:nth-child(4) .summary-value`);
                    // summaryAmount.textContent = `$${parseFloat(this.value).toFixed(2)}`;

                    // Update total (for international transfer)
                    if (parentTab === 'international') {
                        const totalAmount = document.querySelector(`#${parentTab} .summary-item:nth-child(7) .summary-value`);
                        totalAmount.textContent = `$${(parseFloat(this.value) + 15).toFixed(2)}`;
                    } else {
                        const totalAmount = document.querySelector(`#${parentTab} .summary-item:nth-child(7) .summary-value`);
                        totalAmount.textContent = `$${parseFloat(this.value).toFixed(2)}`;
                    }
                } else {
                    correspondingBtn.disabled = true;
                }
            });
        });

        // Recipient selection
        const recipientCards = document.querySelectorAll('.recipient-card');
        recipientCards.forEach(card => {
            card.addEventListener('click', function() {
                recipientCards.forEach(c => c.classList.remove('selected'));
                this.classList.add('selected');

                // Update summary
                const recipientName = this.querySelector('h6').textContent;
                const detailsText = this.querySelector('p').textContent;
                let accountInfo = detailsText.split('•');
                let accountDisplay = accountInfo.length > 1 ? accountInfo[1].trim() : detailsText;

                document.querySelector('#internal .summary-item:nth-child(2) .summary-value').textContent = recipientName;
                document.querySelector('#internal .summary-item:nth-child(3) .summary-value').textContent = accountDisplay;
            });
            });


        // Bank selection
        const bankCards = document.querySelectorAll('.saved-bank');
        bankCards.forEach(card => {
            card.addEventListener('click', function() {
                bankCards.forEach(c => c.classList.remove('selected'));
                this.classList.add('selected');

                // Update summary
                const bankName = this.querySelector('h6').textContent;
                const accountInfo = this.querySelector('p').textContent;

                // Update summary fields for selected bank
                document.querySelector('#external .summary-item:nth-child(2) .summary-value').textContent = bankName;
                document.querySelector('#external .summary-item:nth-child(3) .summary-value').textContent = accountInfo;
            });
            });


        // Country selection for international transfer
        const countrySelect = document.getElementById('countrySelect');
        if (countrySelect) {
            countrySelect.addEventListener('change', function() {
                document.querySelector('#international .summary-item:nth-child(2) .summary-value').textContent =
                    this.options[this.selectedIndex].text;
            });
        }
    </script>
</body>
</html>
<?php /**PATH C:\Users\user\Desktop\MIB\resources\views/users/transfer.blade.php ENDPATH**/ ?>