<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dispute Transaction | Marks International Bank</title>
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



        .dispute-card {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border: none;
        }

        .dispute-header {
            background-color: white;
            border-radius: 15px 15px 0 0 !important;
            padding: 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .transaction-mini {
            background-color: rgba(106, 13, 173, 0.05);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .transaction-title {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .transaction-meta {
            font-size: 14px;
            color: var(--dark-grey);
        }

        .transaction-amount {
            font-weight: 600;
            color: #dc3545;
        }

        .upload-area {
            border: 2px dashed #dee2e6;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 20px;
        }

        .upload-area:hover {
            border-color: var(--light-purple);
            background-color: rgba(156, 111, 222, 0.05);
        }

        .upload-icon {
            font-size: 40px;
            color: var(--primary-purple);
            margin-bottom: 15px;
        }

        .file-preview {
            display: none;
            margin-top: 20px;
        }

        .file-preview-item {
            display: flex;
            align-items: center;
            background-color: white;
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .file-preview-icon {
            width: 40px;
            height: 40px;
            border-radius: 6px;
            background-color: var(--light-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-purple);
            margin-right: 15px;
            font-size: 18px;
        }

        .file-preview-info {
            flex: 1;
        }

        .file-preview-name {
            font-weight: 500;
            margin-bottom: 3px;
        }

        .file-preview-size {
            font-size: 12px;
            color: var(--dark-grey);
        }

        .file-preview-remove {
            color: #dc3545;
            cursor: pointer;
            margin-left: 15px;
        }

        .dispute-reason {
            margin-bottom: 20px;
        }

        .dispute-reason label {
            font-weight: 500;
            margin-bottom: 8px;
        }

        .dispute-reason textarea {
            min-height: 120px;
        }

        .btn-submit-dispute {
            background-color: var(--primary-purple);
            color: white;
            padding: 12px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-submit-dispute:hover {
            background-color: #5a0b9b;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(106, 13, 173, 0.3);
        }

        .dispute-process {
            background-color: #fff8e1;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <!-- Top Navigation Bar -->

    @include('inc.navbar')

    <!-- Sidebar Navigation -->
    @include('inc.sidebar')

    <!-- Main Content -->
    <div class="main-content">
        <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="d-flex align-items-center mb-4">
                    <button class="btn btn-outline-secondary me-3" onclick="window.history.back()">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </button>
                    <h4 class="mb-0">Dispute Transaction</h4>
                </div>

                <div class="dispute-process">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Dispute Process:</strong> Please provide details about why you're disputing this transaction.
                    Our team will review your claim within 5-7 business days.
                </div>

                <div class="dispute-card card mb-4">
                    <div class="dispute-header">
                        <h5 class="mb-0">Transaction Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="transaction-mini">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="transaction-title">Amazon Purchase</div>
                                    <div class="transaction-meta">June 15, 2023 • Transaction ID: TX4892038475029384</div>
                                </div>
                                <div class="transaction-amount">-$129.99</div>
                            </div>
                        </div>

                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Please submit your dispute within 60 days of the transaction date to ensure eligibility.
                        </div>
                    </div>
                </div>

                <div class="dispute-card card mb-4">
                    <div class="dispute-header">
                        <h5 class="mb-0">Dispute Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="dispute-reason">
                            <label for="disputeType" class="form-label">Reason for Dispute</label>
                            <select class="form-select mb-3" id="disputeType">
                                <option selected disabled>Select a reason</option>
                                <option>Unauthorized transaction</option>
                                <option>Duplicate charge</option>
                                <option>Incorrect amount charged</option>
                                <option>Product not received</option>
                                <option>Product not as described</option>
                                <option>Merchant dispute</option>
                                <option>Other</option>
                            </select>

                            <label for="disputeDescription" class="form-label">Please describe the issue in detail</label>
                            <textarea class="form-control" id="disputeDescription" placeholder="Provide as much detail as possible about why you're disputing this transaction..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="dispute-card card mb-4">
                    <div class="dispute-header">
                        <h5 class="mb-0">Supporting Documents</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-4">
                            Upload any supporting documents such as receipts, invoices, or correspondence with the merchant.
                            This will help us process your dispute faster.
                        </p>

                        <input type="file" id="fileUpload" accept="image/*,.pdf" multiple style="display: none;">

                        <div class="upload-area" onclick="document.getElementById('fileUpload').click()">
                            <div class="upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <h5>Upload Receipt or Document</h5>
                            <p class="text-muted">Click to browse or drag and drop files here</p>
                            <small class="text-muted">Supports JPG, PNG, PDF (Max 5MB each)</small>
                        </div>

                        <div class="file-preview" id="filePreview">
                            <!-- Files will appear here -->
                        </div>
                    </div>
                </div>

                <div class="dispute-card card mb-4">
                    <div class="dispute-header">
                        <h5 class="mb-0">Contact Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="contactEmail" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="contactEmail" value="john.doe@example.com">
                        </div>
                        <div class="mb-3">
                            <label for="contactPhone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="contactPhone" value="(555) 123-4567">
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="contactPref">
                            <label class="form-check-label" for="contactPref">
                                Prefer phone call over email for updates
                            </label>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button class="btn btn-submit-dispute btn-lg" id="submitDispute">
                        <i class="fas fa-paper-plane me-2"></i> Submit Dispute
                    </button>
                    <button class="btn btn-outline-secondary">
                        Save as Draft
                    </button>
                </div>
            </div>
        </div>
    </div>


    </div>


     <!-- Bottom Navigation (Mobile Only) -->
    @include('inc.mobar')
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // File upload handling
        document.getElementById('fileUpload').addEventListener('change', function(e) {
            const files = e.target.files;
            const filePreview = document.getElementById('filePreview');

            if (files.length > 0) {
                filePreview.style.display = 'block';
                filePreview.innerHTML = '';

                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    const fileType = file.type.split('/')[0];
                    let iconClass = 'fa-file';

                    if (fileType === 'image') {
                        iconClass = 'fa-image';
                    } else if (fileType === 'application' && file.type.includes('pdf')) {
                        iconClass = 'fa-file-pdf';
                    }

                    const fileSize = (file.size / (1024 * 1024)).toFixed(2); // MB

                    const fileItem = document.createElement('div');
                    fileItem.className = 'file-preview-item';
                    fileItem.innerHTML = `
                        <div class="file-preview-icon">
                            <i class="fas ${iconClass}"></i>
                        </div>
                        <div class="file-preview-info">
                            <div class="file-preview-name">${file.name}</div>
                            <div class="file-preview-size">${fileSize} MB</div>
                        </div>
                        <div class="file-preview-remove" onclick="removeFile(this, ${i})">
                            <i class="fas fa-times"></i>
                        </div>
                    `;

                    filePreview.appendChild(fileItem);
                }
            } else {
                filePreview.style.display = 'none';
            }
        });

        // Remove file from preview
        function removeFile(element, index) {
            const fileInput = document.getElementById('fileUpload');
            const files = Array.from(fileInput.files);
            files.splice(index, 1);

            // Create new DataTransfer to update files
            const dataTransfer = new DataTransfer();
            files.forEach(file => dataTransfer.items.add(file));
            fileInput.files = dataTransfer.files;

            // Trigger change event to update preview
            const event = new Event('change');
            fileInput.dispatchEvent(event);
        }

        // Form submission
        document.getElementById('submitDispute').addEventListener('click', function() {
            const disputeType = document.getElementById('disputeType').value;
            const disputeDescription = document.getElementById('disputeDescription').value;
            const files = document.getElementById('fileUpload').files;

            if (!disputeType || disputeType === 'Select a reason') {
                alert('Please select a reason for your dispute');
                return;
            }

            if (!disputeDescription) {
                alert('Please describe your dispute in detail');
                return;
            }

            // In a real app, you would submit this data to your server
            console.log('Submitting dispute:', {
                disputeType,
                disputeDescription,
                files: files.length
            });

            // Show success message (in a real app, you might redirect or show a modal)
            alert('Your dispute has been submitted successfully. Our team will review it and contact you within 5-7 business days.');
            window.location.href = 'transactions.html'; // Redirect back to transactions
        });
    </script>
</body>
</html>
