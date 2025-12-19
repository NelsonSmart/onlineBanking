<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | Marks International Bank</title>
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



        .profile-card {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border: none;
        }

        .profile-header {
            background-color: white;
            border-radius: 15px 15px 0 0 !important;
            padding: 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .profile-tabs .nav-link {
            color: var(--dark-grey);
            border: none;
            padding: 12px 20px;
            font-weight: 500;
        }

        .profile-tabs .nav-link.active {
            color: var(--primary-purple);
            border-bottom: 3px solid var(--primary-purple);
            background-color: transparent;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background-color: var(--light-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-purple);
            font-size: 40px;
            font-weight: bold;
            margin: 0 auto 20px;
            position: relative;
            overflow: hidden;
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-avatar-edit {
            position: absolute;
            bottom: 0;
            right: 0;
            background-color: var(--primary-purple);
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .detail-row {
            display: flex;
            margin-bottom: 15px;
        }

        .detail-label {
            flex: 0 0 150px;
            color: var(--dark-grey);
            font-weight: 500;
        }

        .detail-value {
            flex: 1;
            font-weight: 500;
        }

        .detail-actions {
            flex: 0 0 100px;
            text-align: right;
        }

        .security-badge {
            display: inline-flex;
            align-items: center;
            background-color: rgba(40, 167, 69, 0.1);
            color: #28a745;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 14px;
        }

        .security-badge i {
            margin-right: 5px;
        }

        .verification-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 10px;
            background-color: white;
        }

        .verification-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--light-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-purple);
            margin-right: 15px;
            font-size: 18px;
        }

        .verification-info {
            flex: 1;
        }

        .verification-title {
            font-weight: 500;
            margin-bottom: 3px;
        }

        .verification-status {
            font-size: 13px;
            color: var(--dark-grey);
        }

        .verification-action {
            margin-left: 15px;
        }

        .preference-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 10px;
            background-color: white;
        }

        .preference-info {
            flex: 1;
        }

        .preference-title {
            font-weight: 500;
            margin-bottom: 3px;
        }

        .preference-desc {
            font-size: 13px;
            color: var(--dark-grey);
        }

        .btn-edit {
            color: var(--primary-purple);
            background-color: rgba(106, 13, 173, 0.1);
            border: none;
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .btn-edit:hover {
            background-color: rgba(106, 13, 173, 0.2);
        }

        .btn-save {
            background-color: var(--primary-purple);
            color: white;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-save:hover {
            background-color: #5a0b9b;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(106, 13, 173, 0.3);
        }

        @media (max-width: 768px) {
            .profile-tabs .nav-link {
                padding: 10px 15px;
                font-size: 14px;
            }

            .detail-row {
                flex-direction: column;
            }

            .detail-label {
                margin-bottom: 5px;
            }

            .detail-actions {
                text-align: left;
                margin-top: 10px;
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
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="profile-card card mb-4">
                    <div class="card-body text-center py-4">
                        <div class="profile-avatar">
                            <span><?php echo e(strtoupper(substr(Auth::user()->firstname, 0, 1))); ?><?php echo e(strtoupper(substr(Auth::user()->lastname, 0, 1))); ?></span>
                            <div class="profile-avatar-edit">
                                <i class="fas fa-camera"></i>
                            </div>
                        </div>
                        <h4><?php echo e(Auth::user()->firstname); ?> <?php echo e(Auth::user()->lastname); ?></h4>
                        <p class="text-muted">Member since <?php echo e(Auth::user()->created_at->format('F Y')); ?></p>
                        <span class="security-badge">
                            <i class="fas fa-shield-alt"></i> Verified Account
                        </span>
                    </div>
                </div>

                <!-- Profile Tabs -->
                <ul class="nav profile-tabs mb-4" id="profileTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal" type="button" role="tab">
                            <i class="fas fa-user-circle me-2"></i>Personal Info
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button" role="tab">
                            <i class="fas fa-shield-alt me-2"></i>Security
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="preferences-tab" data-bs-toggle="tab" data-bs-target="#preferences" type="button" role="tab">
                            <i class="fas fa-cog me-2"></i>Preferences
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="profileTabContent">
                    <!-- Personal Info Tab -->
                    <div class="tab-pane fade show active" id="personal" role="tabpanel">
                        <div class="profile-card card mb-4">
                            <div class="profile-header">
                                <h5 class="mb-0">Personal Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="detail-row">
                                    <div class="detail-label">Full Name</div>
                                    <div class="detail-value"><?php echo e(Auth::user()->firstname); ?> <?php echo e(Auth::user()->lastname); ?></div>
                                    <div class="detail-actions">
                                        <button class="btn-edit" onclick="editField('name')">
                                            <i class="fas fa-pencil-alt me-1"></i>Edit
                                        </button>
                                    </div>
                                </div>
                                <div class="detail-row">
                                    <div class="detail-label">Username</div>
                                    <div class="detail-value"><?php echo e(Auth::user()->username); ?></div>
                                    <div class="detail-actions">
                                        <button class="btn-edit" onclick="editField('username')">
                                            <i class="fas fa-pencil-alt me-1"></i>Edit
                                        </button>
                                    </div>
                                </div>
                                <div class="detail-row">
                                    <div class="detail-label">Date of Birth</div>
                                    <div class="detail-value"><?php echo e(Auth::user()->dob ?? 'N/A'); ?></div>
                                    <div class="detail-actions">
                                        <button class="btn-edit" disabled>
                                            <i class="fas fa-lock"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="detail-row">
                                    <div class="detail-label">Phone Number</div>
                                    <div class="detail-value"><?php echo e(Auth::user()->phone_number ?? 'N/A'); ?></div>
                                    <div class="detail-actions">
                                        <button class="btn-edit" onclick="editField('phone')">
                                            <i class="fas fa-pencil-alt me-1"></i>Edit
                                        </button>
                                    </div>
                                </div>
                                <div class="detail-row">
                                    <div class="detail-label">Email Address</div>
                                    <div class="detail-value"><?php echo e(Auth::user()->email); ?></div>
                                    <div class="detail-actions">
                                        <button class="btn-edit" onclick="editField('email')">
                                            <i class="fas fa-pencil-alt me-1"></i>Edit
                                        </button>
                                    </div>
                                </div>
                                <div class="detail-row">
                                    <div class="detail-label">Address</div>
                                    <div class="detail-value">
                                        <?php echo nl2br(e(Auth::user()->address ?? 'N/A')); ?>

                                    </div>
                                    <div class="detail-actions">
                                        <button class="btn-edit" onclick="editField('address')">
                                            <i class="fas fa-pencil-alt me-1"></i>Edit
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="profile-card card">
                            <div class="profile-header">
                                <h5 class="mb-0">Identification Documents</h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Your documents are securely stored and encrypted for your protection.
                                </div>

                                <div class="detail-row">
                                    <div class="detail-label">Government ID</div>
                                    <div class="detail-value">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        Verified
                                    </div>
                                    <div class="detail-actions">
                                        <button class="btn-edit">
                                            <i class="fas fa-eye me-1"></i>View
                                        </button>
                                    </div>
                                </div>
                                <div class="detail-row">
                                    <div class="detail-label">Proof of Address</div>
                                    <div class="detail-value">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        Verified
                                    </div>
                                    <div class="detail-actions">
                                        <button class="btn-edit">
                                            <i class="fas fa-eye me-1"></i>View
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Security Tab -->
                    <div class="tab-pane fade" id="security" role="tabpanel">
                        <div class="profile-card card mb-4">
                            <div class="profile-header">
                                <h5 class="mb-0">Login & Security</h5>
                            </div>
                            <div class="card-body">
                                <div class="verification-item">
                                    <div class="verification-icon">
                                        <i class="fas fa-lock"></i>
                                    </div>
                                    <div class="verification-info">
                                        <div class="verification-title">Password</div>
                                        <div class="verification-status">Last changed 3 months ago</div>
                                    </div>
                                    <div class="verification-action">
                                        <button class="btn-edit" onclick="changePassword()">
                                            Change
                                        </button>
                                    </div>
                                </div>

                                <div class="verification-item">
                                    <div class="verification-icon">
                                        <i class="fas fa-mobile-alt"></i>
                                    </div>
                                    <div class="verification-info">
                                        <div class="verification-title">Two-Factor Authentication</div>
                                        <div class="verification-status">SMS verification enabled</div>
                                    </div>
                                    <div class="verification-action">
                                        <button class="btn-edit" onclick="manage2FA()">
                                            Manage
                                        </button>
                                    </div>
                                </div>

                                <div class="verification-item">
                                    <div class="verification-icon">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                    <div class="verification-info">
                                        <div class="verification-title">Security Questions</div>
                                        <div class="verification-status">3 questions set up</div>
                                    </div>
                                    <div class="verification-action">
                                        <button class="btn-edit" onclick="editSecurityQuestions()">
                                            Edit
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>

                    <!-- Preferences Tab -->
                    <div class="tab-pane fade" id="preferences" role="tabpanel">
                        <div class="profile-card card mb-4">
                            <div class="profile-header">
                                <h5 class="mb-0">Notification Preferences</h5>
                            </div>
                            <div class="card-body">
                                <div class="preference-item">
                                    <div class="preference-info">
                                        <div class="preference-title">Email Notifications</div>
                                        <div class="preference-desc">Receive important account notifications via email</div>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="emailNotifications" checked>
                                    </div>
                                </div>

                                <div class="preference-item">
                                    <div class="preference-info">
                                        <div class="preference-title">SMS Alerts</div>
                                        <div class="preference-desc">Get text messages for transactions and security alerts</div>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="smsAlerts" checked>
                                    </div>
                                </div>

                                <div class="preference-item">
                                    <div class="preference-info">
                                        <div class="preference-title">Push Notifications</div>
                                        <div class="preference-desc">Enable app notifications on your devices</div>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="pushNotifications">
                                    </div>
                                </div>

                                <div class="preference-item">
                                    <div class="preference-info">
                                        <div class="preference-title">Marketing Communications</div>
                                        <div class="preference-desc">Receive offers and updates from Marks International Bank</div>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="marketingComms">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="profile-card card mb-4">
                            <div class="profile-header">
                                <h5 class="mb-0">Privacy Settings</h5>
                            </div>
                            <div class="card-body">
                                <div class="preference-item">
                                    <div class="preference-info">
                                        <div class="preference-title">Data Sharing</div>
                                        <div class="preference-desc">Allow anonymized data to help improve our services</div>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="dataSharing" checked>
                                    </div>
                                </div>

                                <div class="preference-item">
                                    <div class="preference-info">
                                        <div class="preference-title">Personalized Ads</div>
                                        <div class="preference-desc">See relevant offers based on your banking activity</div>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="personalizedAds">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="profile-card card">
                            <div class="profile-header">
                                <h5 class="mb-0">Account Preferences</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="languagePref" class="form-label">Language</label>
                                    <select class="form-select" id="languagePref">
                                        <option selected>English</option>
                                        <option>Español</option>
                                        <option>Français</option>
                                        <option>Deutsch</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="timezonePref" class="form-label">Timezone</label>
                                    <select class="form-select" id="timezonePref">
                                        <option selected>(GMT-05:00) Eastern Time</option>
                                        <option>(GMT-06:00) Central Time</option>
                                        <option>(GMT-07:00) Mountain Time</option>
                                        <option>(GMT-08:00) Pacific Time</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="dateFormat" class="form-label">Date Format</label>
                                    <select class="form-select" id="dateFormat">
                                        <option selected>MM/DD/YYYY</option>
                                        <option>DD/MM/YYYY</option>
                                        <option>YYYY-MM-DD</option>
                                    </select>
                                </div>

                                <button class="btn btn-save">
                                    <i class="fas fa-save me-2"></i> Save Preferences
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
        // Edit field functions
        function editField(field) {
            // In a real app, this would open a modal or inline edit form
            alert(`Editing ${field} field - this would open an edit form in a real application`);
        }

        // Security functions
        function changePassword() {
            alert('Password change form would appear here');
        }

        function manage2FA() {
            alert('Two-factor authentication management would appear here');
        }

        function editSecurityQuestions() {
            alert('Security questions edit form would appear here');
        }

        function viewLoginHistory() {
            alert('Login history would be displayed here');
        }

        function revokeDevice(button) {
            if (confirm('Are you sure you want to revoke access for this device?')) {
                const deviceItem = button.closest('.verification-item');
                deviceItem.style.opacity = '0.5';
                button.disabled = true;
                button.textContent = 'Revoked';
                button.classList.remove('text-danger');
                button.classList.add('text-muted');

                // In a real app, you would send a request to revoke the device
                setTimeout(() => {
                    deviceItem.remove();
                }, 1000);
            }
        }

        // Save preferences
        document.querySelector('.btn-save').addEventListener('click', function() {
            alert('Preferences saved successfully!');
        });

        // Avatar upload (simplified example)
        document.querySelector('.profile-avatar-edit').addEventListener('click', function() {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = 'image/*';
            input.onchange = e => {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        const avatar = document.querySelector('.profile-avatar');
                        avatar.innerHTML = `<img src="${event.target.result}" alt="Profile Photo">`;
                        avatar.innerHTML += '<div class="profile-avatar-edit"><i class="fas fa-camera"></i></div>';
                        // Reattach event listener to new edit button
                        document.querySelector('.profile-avatar-edit').addEventListener('click', arguments.callee);
                    };
                    reader.readAsDataURL(file);
                }
            };
            input.click();
        });
    </script>
</body>
</html>
<?php /**PATH C:\Users\user\Desktop\MIB\resources\views/users/profile.blade.php ENDPATH**/ ?>