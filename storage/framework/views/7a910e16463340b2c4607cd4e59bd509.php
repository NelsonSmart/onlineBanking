<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found | Marks International Bank</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #6a0dad;
            --secondary: #f8f9fa;
            --accent: #add8e6;
        }
        body {
            background-color: var(--secondary);
            font-family: 'Arial', sans-serif;
        }
        .error-container {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .error-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            padding: 3rem;
            max-width: 600px;
            width: 100%;
        }
        .error-icon {
            font-size: 5rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
        }
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-card">
            <div class="error-icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <h1 class="display-4">404 - Page Not Found</h1>
            <p class="lead">The page you're looking for doesn't exist or has been moved.</p>
            <p>Please check the URL or return to our homepage.</p>
            <div class="mt-4">
                <a href="<?php echo e(url('/')); ?>" class="btn btn-primary btn-lg px-4">
                    <i class="fas fa-home me-2"></i> Return to Home
                </a>
                <a href="#" class="btn btn-outline-primary btn-lg px-4 ms-2">
                    <i class="fas fa-headset me-2"></i> Contact Support
                </a>
            </div>
        </div>
    </div>

    <!-- Font Awesome -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>
<?php /**PATH C:\Users\user\Desktop\MIB\resources\views/errors/404.blade.php ENDPATH**/ ?>