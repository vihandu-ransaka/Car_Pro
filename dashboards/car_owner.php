<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'car_owner') {
    header('Location: ../login.php');
    exit;
}
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-900">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Car Owner Dashboard - DriveMint</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
  /* Background Video */
  #bg-video { position: fixed; inset: 0; width: 100%; height: 100%; object-fit: cover; z-index: 0; }
  #video-overlay { position: fixed; inset: 0; background: rgba(7, 7, 7, 0.65); z-index: 5; }

  /* Content Wrapper */
  #content { position: relative; z-index: 10; min-height: 100vh; display: flex; flex-direction: column; }

  /* Navbar - Brighter Glass */
  nav {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: saturate(180%) blur(20px);
    -webkit-backdrop-filter: saturate(180%) blur(20px);
    border-bottom: 1.5px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 2px 15px rgba(0,0,0,0.25);
  }
  nav div, nav span {
    color: #f9fafb;
    text-shadow: 0 0 4px rgba(0,0,0,0.6);
  }

  /* Glass Buttons */
  .glass-btn {
    background: rgba(255, 255, 255, 0.12);
    border: 1.5px solid rgba(255, 255, 255, 0.25);
    backdrop-filter: saturate(180%) blur(20px);
    box-shadow: 0 8px 32px rgba(255, 255, 255, 0.15);
    color: #e0e7ff; font-weight: 700; border-radius: 1rem;
    transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
    position: relative; overflow: hidden; cursor: pointer;
  }
  .glass-btn:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: scale(1.05);
    box-shadow: 0 12px 45px rgba(255, 255, 255, 0.35);
    color: #fff;
  }
  .glass-btn.pulse { animation: pulse-glass 4s ease-in-out infinite; }
  @keyframes pulse-glass {
    0%,100% { box-shadow: 0 8px 32px rgba(255, 255, 255, 0.15);}
    50% { box-shadow: 0 12px 45px rgba(255, 255, 255, 0.30);}
  }

  /* Footer */
  footer {
    background: rgba(255, 255, 255, 0.12);
    border-top: 1.5px solid rgba(255, 255, 255, 0.25);
    backdrop-filter: saturate(180%) blur(20px);
    color: #e0e7ff; text-align: center; padding: 1rem 0; font-weight: 600; font-size: 0.9rem;
  }
  footer a { color: #a5b4fc; text-decoration: underline; }
  footer a:hover { color: #c7d2fe; }
</style>
</head>
<body class="h-full flex flex-col relative overflow-hidden select-none font-sans">

<!-- Background Video -->
<video autoplay muted loop playsinline id="bg-video" preload="auto">
  <source src="../assets/videos/car_rental_bg1.mp4" type="video/mp4" />
  <img src="../assets/images/car_rental_bg.jpg" alt="Background" />
</video>

<!-- Overlay -->
<div id="video-overlay"></div>

<!-- Content -->
<div id="content">

<!-- Navbar -->
<nav class="flex justify-between items-center px-6 py-4 sticky top-0 z-20">
    <div class="font-extrabold text-2xl tracking-wide">DriveMint - Car Owner</div>
    <div class="text-lg">Hello, <span class="font-semibold"><?= htmlspecialchars($username) ?></span></div>
    
    <!-- Premium Logout Button -->
    <button id="logoutBtn"
      class="relative inline-flex items-center justify-center px-4 py-2 overflow-hidden font-semibold text-white transition-all duration-300 rounded-lg group bg-gradient-to-r from-pink-500 via-red-500 to-yellow-500 hover:from-yellow-500 hover:via-red-500 hover:to-pink-500 shadow-lg shadow-pink-500/30">
      <span class="absolute inset-0 w-full h-full bg-gradient-to-r from-purple-500 to-pink-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
      <svg class="w-5 h-5 mr-2 transition-transform duration-300 group-hover:translate-x-1"
           fill="none" stroke="currentColor" stroke-width="2"
           stroke-linecap="round" stroke-linejoin="round"
           viewBox="0 0 24 24">
        <path d="M17 16l4-4m0 0l-4-4m4 4H7"/>
        <path d="M3 21V3"/>
      </svg>
      Logout
    </button>
</nav>

<!-- Main Content -->
<main class="max-w-sm mx-auto p-6 flex flex-col gap-6 justify-center flex-grow">
    <h1 class="text-center text-3xl font-bold text-indigo-200">Car Owner Dashboard</h1>
    <a href="add_car.php" class="glass-btn pulse py-5 text-center text-2xl rounded-lg">Add New Car</a>
    <a href="view_cars.php" class="glass-btn pulse py-5 text-center text-2xl rounded-lg">View Your Cars</a>
    <a href="pending_approvals.php" class="glass-btn pulse py-5 text-center text-2xl rounded-lg">Pending Approvals</a>
</main>

</div>

<!-- Footer -->
<footer>
  &copy; <?= date('Y') ?> DriveMint. All rights reserved. &nbsp;|&nbsp;
  <a href="../privacy.php">Privacy Policy</a> &nbsp;|&nbsp;
  <a href="../terms.php">Terms of Service</a>
</footer>

<!-- AJAX Logout -->
<script>
document.getElementById('logoutBtn').addEventListener('click', () => {
    if (confirm('Are you sure you want to logout?')) {
        fetch('../logout.php', { method: 'POST' })
            .then(() => { window.location.href = '../login.php'; })
            .catch(err => console.error('Logout failed', err));
    }
});
</script>

</body>
</html>
