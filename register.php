<?php
session_start();
require 'includes/config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = 'customer';  // Default role for register page

    if ($username && $email && $password && $confirm_password) {
        if ($password !== $confirm_password) {
            $error = "Passwords do not match.";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // Check existing user by email or username
            $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = :email OR username = :username");
            $stmt->execute(['email' => $email, 'username' => $username]);
            if ($stmt->rowCount() === 0) {
                // Insert new user
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (:username, :email, :password_hash, :role)");
                $inserted = $stmt->execute([
                    'username' => $username,
                    'email' => $email,
                    'password_hash' => $password_hash,
                    'role' => $role,
                ]);
                if ($inserted) {
                    $_SESSION['success'] = "Registration successful! Please login.";
                    header('Location: login.php');
                    exit;
                } else {
                    $error = "Error inserting user.";
                }
            } else {
                $error = "Username or Email already taken.";
            }
        }
    } else {
        $error = "Please fill all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-900">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register - DriveMint</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        #video-overlay {
            background: rgba(20, 20, 30, 0.6);
            position: fixed;
            inset: 0;
            z-index: 10;
        }
        .glass {
            background: rgba(255 255 255 / 0.1);
            backdrop-filter: saturate(180%) blur(15px);
            -webkit-backdrop-filter: saturate(180%) blur(15px);
            border: 1px solid rgba(255 255 255 / 0.2);
        }
        @keyframes shake {
          0%, 100% { transform: translateX(0); }
          20%, 60% { transform: translateX(-8px); }
          40%, 80% { transform: translateX(8px); }
        }
        .shake {
          animation: shake 0.4s ease;
        }
    </style>
</head>
<body class="h-full relative overflow-hidden">

    <video autoplay muted loop playsinline class="fixed inset-0 w-full h-full object-cover z-0" id="bg-video">
        <source src="assets/videos/car_rental_bg.mp4" type="video/mp4" />
        <img src="assets/images/car_rental_bg.jpg" alt="Background" />
    </video>
    <div id="video-overlay"></div>

    <div class="relative z-20 flex items-center justify-center min-h-screen px-4">
        <div id="register-card" class="glass max-w-md w-full rounded-3xl p-10 shadow-lg text-white" role="main" aria-live="polite">
            <h1 class="text-4xl font-extrabold mb-8 text-center drop-shadow-lg">Create Your Account</h1>

            <?php if ($error): ?>
                <div id="error-msg" class="mb-6 p-4 bg-red-600 bg-opacity-80 rounded-lg text-sm font-semibold shadow-lg" role="alert">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form id="registerForm" method="POST" action="" class="space-y-6" novalidate>
                <div>
                    <label for="username" class="block mb-2 font-semibold text-white/90">Username</label>
                    <input
                        type="text"
                        name="username"
                        id="username"
                        required
                        minlength="3"
                        placeholder="Choose a username"
                        autocomplete="username"
                        aria-describedby="username-error"
                        class="w-full rounded-lg border border-white/30 bg-white/10 px-4 py-3 text-white placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-opacity-80 transition"
                    />
                    <p class="mt-1 text-xs text-red-400 hidden" id="username-error">Please enter a valid username (min 3 chars).</p>
                </div>

                <div>
                    <label for="email" class="block mb-2 font-semibold text-white/90">Email</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        required
                        placeholder="you@example.com"
                        autocomplete="email"
                        aria-describedby="email-error"
                        class="w-full rounded-lg border border-white/30 bg-white/10 px-4 py-3 text-white placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-opacity-80 transition"
                    />
                    <p class="mt-1 text-xs text-red-400 hidden" id="email-error">Please enter a valid email address.</p>
                </div>

                <div class="relative">
                    <label for="password" class="block mb-2 font-semibold text-white/90">Password</label>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        required
                        minlength="6"
                        placeholder="Create a password"
                        autocomplete="new-password"
                        aria-describedby="password-error"
                        class="w-full rounded-lg border border-white/30 bg-white/10 px-4 py-3 pr-12 text-white placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-opacity-80 transition"
                    />
                    <button
                        type="button"
                        id="togglePassword"
                        aria-label="Toggle password visibility"
                        class="absolute top-1/2 right-3 -translate-y-1/2 text-white/70 hover:text-white focus:outline-none"
                        tabindex="0"
                    >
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

                <div class="relative">
                    <label for="confirm_password" class="block mb-2 font-semibold text-white/90">Confirm Password</label>
                    <input
                        type="password"
                        name="confirm_password"
                        id="confirm_password"
                        required
                        minlength="6"
                        placeholder="Confirm your password"
                        autocomplete="new-password"
                        aria-describedby="confirm-password-error"
                        class="w-full rounded-lg border border-white/30 bg-white/10 px-4 py-3 pr-12 text-white placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-opacity-80 transition"
                    />
                    <button
                        type="button"
                        id="toggleConfirmPassword"
                        aria-label="Toggle confirm password visibility"
                        class="absolute top-1/2 right-3 -translate-y-1/2 text-white/70 hover:text-white focus:outline-none"
                        tabindex="0"
                    >
                        <svg id="eyeIconConfirm" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                             <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                             <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                    <p class="mt-1 text-xs text-red-400 hidden" id="confirm-password-error">Passwords must match.</p>
                </div>

                <button
                    type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 transition rounded-lg py-3 text-white font-bold flex items-center justify-center gap-3 shadow-lg focus:outline-none focus:ring-4 focus:ring-indigo-500 focus:ring-opacity-75"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 animate-pulse" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                         <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7" />
                    </svg>
                    Register
                </button>
            </form>

            <p class="mt-8 text-center text-white/80 text-sm">
                Already have an account?
                <a href="login.php" class="underline font-semibold text-indigo-400 hover:text-indigo-300 focus:outline-none">Login here</a>
            </p>
        </div>
    </div>

<script>
    const form = document.getElementById('registerForm');
    const usernameInput = document.getElementById('username');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm_password');

    const usernameError = document.getElementById('username-error');
    const emailError = document.getElementById('email-error');
    const passwordError = document.getElementById('password-error');
    const confirmPasswordError = document.getElementById('confirm-password-error');

    const registerCard = document.getElementById('register-card');

    form.addEventListener('submit', (e) => {
        let valid = true;

        if (!usernameInput.value.trim() || usernameInput.value.trim().length < 3) {
            usernameError.classList.remove('hidden');
            valid = false;
        } else {
            usernameError.classList.add('hidden');
        }

        // Simple email regex for validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailInput.value.trim() || !emailRegex.test(emailInput.value.trim())) {
            emailError.classList.remove('hidden');
            valid = false;
        } else {
            emailError.classList.add('hidden');
        }

        if (!passwordInput.value || passwordInput.value.length < 6) {
            passwordError.classList.remove('hidden');
            valid = false;
        } else {
            passwordError.classList.add('hidden');
        }

        if (confirmPasswordInput.value !== passwordInput.value) {
            confirmPasswordError.classList.remove('hidden');
            valid = false;
        } else {
            confirmPasswordError.classList.add('hidden');
        }

        if (!valid) {
            e.preventDefault();
            registerCard.classList.remove('shake');
            void registerCard.offsetWidth;
            registerCard.classList.add('shake');
        }
    });

    // Toggle password visibility for password
    const togglePasswordBtn = document.getElementById('togglePassword');
    const eyeIcon = document.getElementById('eyeIcon');
    togglePasswordBtn.addEventListener('click', () => {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);

        if (type === 'text') {
            eyeIcon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.27-2.945-9.543-7a10.054 10.054 0 011.667-3.065M3 3l18 18"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.477 10.477a3 3 0 104.243 4.243"/>
            `;
        } else {
            eyeIcon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            `;
        }
    });

    // Toggle password visibility for confirm password
    const toggleConfirmPasswordBtn = document.getElementById('toggleConfirmPassword');
    const eyeIconConfirm = document.getElementById('eyeIconConfirm');
    toggleConfirmPasswordBtn.addEventListener('click', () => {
        const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        confirmPasswordInput.setAttribute('type', type);

        if (type === 'text') {
            eyeIconConfirm.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.27-2.945-9.543-7a10.054 10.054 0 011.667-3.065M3 3l18 18"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.477 10.477a3 3 0 104.243 4.243"/>
            `;
        } else {
            eyeIconConfirm.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            `;
        }
    });
</script>

</body>
</html>
