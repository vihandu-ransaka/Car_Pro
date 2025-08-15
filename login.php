<?php
session_start();
require 'includes/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT user_id, password_hash, role FROM users WHERE username = :username");
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $user['role'];

        switch ($user['role']) {
            case 'admin':
                header('Location: dashboards/admin.php');
                break;
            case 'customer':
                header('Location: dashboards/customerr.php');
                break;
            case 'car_owner':
                header('Location: dashboards/car_owner.php');
                break;
            case 'driver':
                header('Location: dashboards/driver.php');
                break;
            default:
                header('Location: index.php');
        }
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-900">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - DriveMint</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Overlay to darken the video for readability */
        #video-overlay {
            background: rgba(20, 20, 30, 0.6);
            position: fixed;
            inset: 0;
            z-index: 10;
        }
        /* Glass effect for login card */
        .glass {
            background: rgba(255 255 255 / 0.1);
            backdrop-filter: saturate(180%) blur(15px);
            -webkit-backdrop-filter: saturate(180%) blur(15px);
            border: 1px solid rgba(255 255 255 / 0.2);
        }
        /* Shake animation for error */
        @keyframes shake {
          0%, 100% { transform: translateX(0); }
          20%, 60% { transform: translateX(-8px); }
          40%, 80% { transform: translateX(8px); }
        }
        .shake {
          animation: shake 0.4s ease;
        }
        /* Premium gradient button */
        .btn-gradient {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: white;
            font-weight: bold;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(37, 117, 252, 0.4);
        }
        .btn-gradient:hover {
            background: linear-gradient(135deg, #2575fc, #6a11cb);
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 6px 20px rgba(37, 117, 252, 0.6);
        }
    </style>
</head>
<body class="h-full relative overflow-hidden">

    <!-- Background Video -->
    <video autoplay muted loop playsinline class="fixed inset-0 w-full h-full object-cover z-0" id="bg-video">
        <source src="assets/videos/car_rental_bg.mp4" type="video/mp4" />
        <img src="assets/images/car_rental_bg.jpg" alt="Background" />
    </video>

    <!-- Overlay -->
    <div id="video-overlay"></div>

    <!-- Centered Login Card -->
    <div class="relative z-20 flex items-center justify-center min-h-screen px-4">
        <div id="login-card" class="glass max-w-md w-full rounded-3xl p-10 shadow-lg text-white" role="main" aria-live="polite">
            <h1 class="text-4xl font-extrabold mb-8 text-center drop-shadow-lg">DriveMint Login</h1>

            <?php if ($error): ?>
                <div id="error-msg" class="mb-6 p-4 bg-red-600 bg-opacity-80 rounded-lg text-sm font-semibold shadow-lg" role="alert">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form id="loginForm" method="POST" action="" class="space-y-6" novalidate>
                <div>
                    <label for="username" class="block mb-2 font-semibold text-white/90">Username</label>
                    <input type="text" name="username" id="username" required minlength="3" placeholder="Enter your username"
                           autocomplete="username" aria-describedby="username-error"
                           class="w-full rounded-lg border border-white/30 bg-white/10 px-4 py-3 text-white placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-opacity-80 transition" />
                    <p class="mt-1 text-xs text-red-400 hidden" id="username-error">Please enter your username (min 3 chars).</p>
                </div>

                <div class="relative">
                    <label for="password" class="block mb-2 font-semibold text-white/90">Password</label>
                    <input type="password" name="password" id="password" required minlength="6" placeholder="Enter your password"
                           autocomplete="current-password" aria-describedby="password-error"
                           class="w-full rounded-lg border border-white/30 bg-white/10 px-4 py-3 pr-12 text-white placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-opacity-80 transition" />
                    <button type="button" id="togglePassword" aria-label="Toggle password visibility"
                            class="absolute top-1/2 right-3 -translate-y-1/2 text-white/70 hover:text-white focus:outline-none" tabindex="0">
                        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                             <path stroke-linecap="round" stroke-linejoin="round"
                                   d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                             <path stroke-linecap="round" stroke-linejoin="round"
                                   d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                    <p class="mt-1 text-xs text-red-400 hidden" id="password-error">Password must be at least 6 characters.</p>
                </div>

                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center text-white/90 select-none cursor-pointer">
                        <input type="checkbox" name="remember" id="remember" class="form-checkbox rounded border-white/30 bg-white/10 text-indigo-500 focus:ring-indigo-400" />
                        <span class="ml-2">Remember me</span>
                    </label>
                    <a href="#" class="text-sm text-indigo-400 hover:text-indigo-300 focus:outline-none focus:underline">Forgot password?</a>
                </div>

                <button type="submit"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 transition rounded-lg py-3 text-white font-bold flex items-center justify-center gap-3 shadow-lg focus:outline-none focus:ring-4 focus:ring-indigo-500 focus:ring-opacity-75">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 animate-pulse" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                         <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7" />
                    </svg>
                    Login
                </button>
            </form>

            <!-- Back to Dashboard Button -->
            <div class="mt-6 text-center">
                <a href="index.php" class="btn-gradient">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                         <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    Back to Dashboard
                </a>
            </div>

            <p class="mt-8 text-center text-white/80 text-sm">
                Don't have an account?
                <a href="register.php" class="underline font-semibold text-indigo-400 hover:text-indigo-300 focus:outline-none">Register here</a>
            </p>
        </div>
    </div>

<script>
    const form = document.getElementById('loginForm');
    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');
    const usernameError = document.getElementById('username-error');
    const passwordError = document.getElementById('password-error');
    const loginCard = document.getElementById('login-card');

    form.addEventListener('submit', (e) => {
        let valid = true;
        if (!usernameInput.value.trim() || usernameInput.value.trim().length < 3) {
            usernameError.classList.remove('hidden'); valid = false;
        } else { usernameError.classList.add('hidden'); }
        if (!passwordInput.value || passwordInput.value.length < 6) {
            passwordError.classList.remove('hidden'); valid = false;
        } else { passwordError.classList.add('hidden'); }
        if (!valid) {
            e.preventDefault();
            loginCard.classList.remove('shake');
            void loginCard.offsetWidth;
            loginCard.classList.add('shake');
        }
    });

    // Toggle password visibility
    const togglePasswordBtn = document.getElementById('togglePassword');
    const eyeIcon = document.getElementById('eyeIcon');
    togglePasswordBtn.addEventListener('click', () => {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
    });
</script>

</body>
</html>
