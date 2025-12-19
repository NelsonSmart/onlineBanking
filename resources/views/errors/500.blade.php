<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server Error | Marks International Bank</title>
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
            color: #dc3545;
            margin-bottom: 1.5rem;
        }
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        .technical-details {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            text-align: left;
            font-family: monospace;
            font-size: 0.9rem;
            display: none;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-card">
            <div class="error-icon">
                <i class="fas fa-server"></i>
            </div>
            <h1 class="display-4">500 - Server Error</h1>
            <p class="lead">We're experiencing technical difficulties.</p>
            <p>Our team has been notified and we're working to fix this issue.</p>

            <div class="mt-4">
                <a href="{{ url('/') }}" class="btn btn-primary btn-lg px-4">
                    <i class="fas fa-home me-2"></i> Return to Home
                </a>
                <button onclick="toggleDetails()" class="btn btn-outline-secondary btn-lg px-4 ms-2">
                    <i class="fas fa-info-circle me-2"></i> Technical Details
                </button>
            </div>

            <div id="technicalDetails" class="technical-details mt-3">
                <p><strong>Error Reference:</strong> {{ $exception->getMessage() ?? 'N/A' }}</p>
                <p><strong>Time:</strong> {{ now()->format('Y-m-d H:i:s') }}</p>
                @if(app()->environment('local'))
                    <pre>{{ $exception->getTraceAsString() }}</pre>
                @endif
            </div>
        </div>
    </div>

    <!-- Font Awesome -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

    <script>
        function toggleDetails() {
            const details = document.getElementById('technicalDetails');
            details.style.display = details.style.display === 'none' ? 'block' : 'none';
        }
    </script>
</body>
</html>
