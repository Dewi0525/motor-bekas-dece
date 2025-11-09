<?php
session_start();

// If already logged in, redirect to index
if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

include('koneksi.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        // In a real application, you would want to use password_hash() for storing passwords
        // and password_verify() for checking them
        $query = "SELECT * FROM users WHERE username = ? AND password = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ss", $username, $password);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            $_SESSION['user'] = $username;
            header('Location: index.php');
            exit();
        } else {
            $error = 'Username atau password salah!';
        }
    } else {
        $error = 'Silakan isi username dan password!';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Sistem Penjualan Motor Bekas</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Favicon (inline SVG emoji) -->
    <link rel="icon" href="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect fill='%23fef3c7' width='100' height='100'/><text x='50' y='65' font-size='75' text-anchor='middle'>🔑</text></svg>">
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideIn {
            from { transform: translateX(-100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }

        @keyframes shimmer {
            0% { background-position: -100% 0; }
            100% { background-position: 100% 0; }
        }

        @keyframes gradientBG {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }

        @keyframes floatingParticles {
            0% {
                transform: translateY(0) translateX(0);
            }
            50% {
                transform: translateY(-10px) translateX(5px);
            }
            100% {
                transform: translateY(0) translateX(0);
            }
        }

        .bg-particle {
            position: fixed;
            width: 3px;
            height: 3px;
            background: rgba(255, 255, 255, 0.5);
            pointer-events: none;
            border-radius: 50%;
            animation: floatingParticles 3s infinite;
        }

        .bg-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                135deg, 
                rgba(76, 175, 80, 0.1) 0%,
                rgba(0, 0, 0, 0.7) 50%,
                rgba(76, 175, 80, 0.1) 100%
            );
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            z-index: -1;
        }

        body { 
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
                        url('motor bekas.jpg');
            background-size: cover;
            background-attachment: fixed;
            background-position: center;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: fadeIn 1s ease-out;
            position: relative;
            overflow: hidden;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 10px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            animation: slideIn 0.8s ease-out;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .login-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px 0 rgba(31, 38, 135, 0.45);
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
            animation: fadeIn 1s ease-out 0.3s backwards;
        }

        .login-header h1 {
            font-size: 2em;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            background: linear-gradient(90deg, #fff, #4CAF50, #fff);
            background-size: 200% 100%;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: shimmer 3s infinite;
        }

        .login-header p {
            animation: fadeIn 1s ease-out 0.5s backwards;
            opacity: 0.9;
        }

        .form-group {
            margin-bottom: 20px;
            animation: slideIn 0.5s ease-out;
            animation-fill-mode: backwards;
        }

        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .form-group:nth-child(3) { animation-delay: 0.4s; }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            transform: translateX(0);
            transition: transform 0.3s ease, color 0.3s ease;
        }

        .form-group input:focus + label {
            transform: translateX(5px);
            color: #4CAF50;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid transparent;
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            font-size: 16px;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.3);
            border-color: #4CAF50;
            box-shadow: 0 0 15px rgba(76, 175, 80, 0.3);
        }

        .form-group input::placeholder {
            color: rgba(255, 255, 255, 0.7);
            transition: opacity 0.3s ease;
        }

        .form-group input:focus::placeholder {
            opacity: 0.5;
        }

        .login-button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            background: #4CAF50;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            animation: fadeIn 0.5s ease-out 0.6s backwards;
            position: relative;
            overflow: hidden;
        }

        .login-button:hover {
            background: #45a049;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.4);
        }

        .login-button:active {
            transform: translateY(0);
        }

        .login-button::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s ease, height 0.6s ease;
        }

        .login-button:active::after {
            width: 300px;
            height: 300px;
            opacity: 0;
        }

        .error-message {
            color: #ff6b6b;
            text-align: center;
            margin-bottom: 20px;
            padding: 10px;
            background: rgba(255, 0, 0, 0.1);
            border-radius: 5px;
            animation: shake 0.5s ease-out;
            display: <?php echo $error ? 'block' : 'none'; ?>;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Create animated background overlay
            const overlay = document.createElement('div');
            overlay.className = 'bg-overlay';
            document.body.appendChild(overlay);

            // Create floating particles
            for (let i = 0; i < 50; i++) {
                createParticle();
            }

            function createParticle() {
                const particle = document.createElement('div');
                particle.className = 'bg-particle';
                
                // Random position
                particle.style.left = Math.random() * 100 + 'vw';
                particle.style.top = Math.random() * 100 + 'vh';
                
                // Random size
                const size = Math.random() * 3;
                particle.style.width = size + 'px';
                particle.style.height = size + 'px';
                
                // Random animation duration and delay
                particle.style.animationDuration = (Math.random() * 3 + 2) + 's';
                particle.style.animationDelay = Math.random() * 2 + 's';
                
                // Random opacity
                particle.style.opacity = Math.random() * 0.5 + 0.2;
                
                document.body.appendChild(particle);

                // Remove and recreate particle after animation
                setTimeout(() => {
                    particle.remove();
                    createParticle();
                }, 5000);
            }
        });

        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>Sistem Penjualan Motor Bekas</h1>
            <p>Silakan login untuk melanjutkan</p>
        </div>

        <form method="POST" action="">
            <div class="error-message">
                <?php echo htmlspecialchars($error); ?>
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div style="position: relative;">
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                    <i class="fas fa-eye toggle-password" id="toggleIcon" onclick="togglePassword()" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; color: rgba(255, 255, 255, 0.7);"></i>
                </div>
            </div>

            <button type="submit" class="login-button">Login</button>
        </form>
    </div>
</body>
</html>