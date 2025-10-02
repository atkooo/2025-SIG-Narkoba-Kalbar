<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Ditolak - SIG NARKOBA KALBAR</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .error-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            position: relative;
            z-index: 1;
        }
        .error-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            max-width: 500px;
            width: 100%;
            position: relative;
            z-index: 2;
        }
        .error-icon {
            font-size: 80px;
            color: #e74c3c;
            margin-bottom: 20px;
        }
        .error-title {
            font-size: 28px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 15px;
        }
        .error-message {
            font-size: 16px;
            color: #7f8c8d;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        .btn-home {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 500;
            transition: transform 0.3s ease;
            position: relative;
            z-index: 10;
            display: inline-block;
            cursor: pointer;
        }
        .btn-home:hover {
            transform: translateY(-2px);
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-card">
            <div class="error-icon">
                <i class="fas fa-shield-alt"></i>
            </div>
            <h1 class="error-title">Akses Ditolak</h1>
            <p class="error-message">
                Maaf, Anda tidak memiliki izin untuk mengakses halaman ini. 
                Halaman dashboard hanya dapat diakses oleh admin, investigator, dan reporter.
            </p>
            <a href="{{ url('/') }}" class="btn-home">
                <i class="fas fa-home me-2"></i>
                Kembali ke Beranda
            </a>
        </div>
    </div>
    
    <script>
        // Ensure the home button is clickable
        document.addEventListener('DOMContentLoaded', function() {
            const homeButton = document.querySelector('.btn-home');
            if (homeButton) {
                // Remove any potential event blocking
                homeButton.style.pointerEvents = 'auto';
                homeButton.style.cursor = 'pointer';
                
                // Add click event listener as backup
                homeButton.addEventListener('click', function(e) {
                    // Allow the default link behavior
                    window.location.href = this.href;
                });
            }
        });
    </script>
</body>
</html>
