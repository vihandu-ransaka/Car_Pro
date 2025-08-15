<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'driver') {
    header('Location: ../login.php');
    exit;
}
require '../includes/config.php';

$driver_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

/* -------------------------
   Accept Booking Logic
------------------------- */
if (isset($_GET['accept']) && is_numeric($_GET['accept'])) {
    $booking_id = (int)$_GET['accept'];

    $stmt = $pdo->prepare("UPDATE bookings 
                           SET driver_id = :driver_id, status = 'driver_assigned' 
                           WHERE booking_id = :booking_id 
                             AND (need_driver = 'yes' OR driver_needed = TRUE) 
                             AND driver_id IS NULL");
    $stmt->execute([
        'driver_id' => $driver_id,
        'booking_id' => $booking_id
    ]);
    header("Location: driver.php");
    exit;
}

/* -------------------------
   Get Unassigned Bookings
------------------------- */
$sql = "SELECT b.booking_id, u.username AS customer, c.car_name, 
               b.pickup_date, b.return_date, b.status
        FROM bookings b
        JOIN users u ON b.user_id = u.user_id
        JOIN cars c ON b.car_id = c.car_id
        WHERE b.status = 'booked' 
          AND (b.need_driver = 'yes' OR b.driver_needed = TRUE)
          AND b.driver_id IS NULL
        ORDER BY b.pickup_date ASC";
$unassignedBookings = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

/* -------------------------
   Get My Accepted Bookings
------------------------- */
$sqlMy = "SELECT b.booking_id, u.username AS customer, c.car_name, 
                 b.pickup_date, b.return_date, b.status
          FROM bookings b
          JOIN users u ON b.user_id = u.user_id
          JOIN cars c ON b.car_id = c.car_id
          WHERE b.driver_id = :driver_id
          ORDER BY b.pickup_date ASC";
$stmtMy = $pdo->prepare($sqlMy);
$stmtMy->execute(['driver_id' => $driver_id]);
$myBookings = $stmtMy->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Driver Dashboard - DriveMint</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
    body {
        background: url('../assets/images/car_dashboard_bg.jpg') no-repeat center center fixed;
        background-size: cover;
    }
    #overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.7);
        z-index: 0;
    }
    #content {
        position: relative;
        z-index: 10;
        min-height: 100vh;
    }
    .glass-card {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(20px) saturate(180%);
        border-radius: 1rem;
        border: 1.5px solid rgba(255, 255, 255, 0.2);
        padding: 1.5rem;
        color: #f0f0f0;
        animation: fadeIn 0.8s ease-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }
    table th {
        background: rgba(99, 102, 241, 0.9);
        color: white;
        padding: 0.5rem;
    }
    table td {
        background: rgba(255, 255, 255, 0.15);
        color: #f0f0f0;
        padding: 0.5rem;
        border-radius: 0.5rem;
    }
    tbody tr:hover td {
        background: rgba(99, 102, 241, 0.3);
    }
</style>
</head>
<body class="font-sans antialiased">
<div id="overlay"></div>
<div id="content" class="flex flex-col min-h-screen">

<!-- Navbar -->
<nav class="p-5 flex justify-between items-center sticky top-0 z-20 bg-transparent">
  <div class="text-3xl font-extrabold text-white">DriveMint - Driver</div>
  <div class="flex items-center gap-6">
    <span class="text-lg text-white">Welcome, <span class="font-semibold"><?= htmlspecialchars($username) ?></span></span>

    <!-- Premium Logout Button -->
    <a href="../logout.php"
       class="relative inline-flex items-center justify-center px-5 py-2 overflow-hidden font-semibold text-white transition-all duration-300 rounded-lg group bg-gradient-to-r from-pink-500 via-red-500 to-yellow-500 hover:from-yellow-500 hover:via-red-500 hover:to-pink-500 shadow-lg shadow-pink-500/30"
       onclick="return confirm('Are you sure you want to logout?');">
        <span class="absolute inset-0 w-full h-full bg-gradient-to-r from-purple-500 to-pink-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
        <svg class="w-5 h-5 mr-2 transition-transform duration-300 group-hover:translate-x-1"
             fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round"
             viewBox="0 0 24 24">
            <path d="M17 16l4-4m0 0l-4-4m4 4H7"/>
            <path d="M3 21V3"/>
        </svg>
        Logout
    </a>
  </div>
</nav>

<main class="flex-grow p-6 max-w-7xl mx-auto space-y-10">

  <!-- Unassigned Bookings -->
  <section class="glass-card">
    <h2 class="text-3xl font-semibold mb-6 text-indigo-200">Bookings Needing a Driver</h2>
    <?php if (count($unassignedBookings) === 0): ?>
      <p class="text-center text-indigo-300 italic">No bookings needing a driver right now.</p>
    <?php else: ?>
      <div class="overflow-x-auto">
        <table class="min-w-full text-sm sm:text-base">
          <thead>
            <tr>
              <th>Booking ID</th>
              <th>Customer</th>
              <th>Car</th>
              <th>Pickup</th>
              <th>Return</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($unassignedBookings as $b): ?>
              <tr>
                <td><?= htmlspecialchars($b['booking_id']) ?></td>
                <td><?= htmlspecialchars($b['customer']) ?></td>
                <td><?= htmlspecialchars($b['car_name']) ?></td>
                <td><?= htmlspecialchars($b['pickup_date']) ?></td>
                <td><?= htmlspecialchars($b['return_date']) ?></td>
                <td><?= htmlspecialchars($b['status']) ?></td>
                <td>
                  <a href="?accept=<?= $b['booking_id'] ?>" 
                     class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded transition"
                     onclick="return confirm('Accept this booking?');">
                     Accept
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>

  <!-- My Accepted Bookings -->
  <section class="glass-card">
    <h2 class="text-3xl font-semibold mb-6 text-green-300">My Accepted Bookings</h2>
    <?php if (count($myBookings) === 0): ?>
      <p class="text-center text-indigo-300 italic">You have no accepted bookings yet.</p>
    <?php else: ?>
      <div class="overflow-x-auto">
        <table class="min-w-full text-sm sm:text-base">
          <thead>
            <tr>
              <th>Booking ID</th>
              <th>Customer</th>
              <th>Car</th>
              <th>Pickup</th>
              <th>Return</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($myBookings as $b): ?>
              <tr>
                <td><?= htmlspecialchars($b['booking_id']) ?></td>
                <td><?= htmlspecialchars($b['customer']) ?></td>
                <td><?= htmlspecialchars($b['car_name']) ?></td>
                <td><?= htmlspecialchars($b['pickup_date']) ?></td>
                <td><?= htmlspecialchars($b['return_date']) ?></td>
                <td><?= htmlspecialchars($b['status']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>

</main>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.glass-card').forEach((card, i) => {
        card.style.opacity = 0;
        setTimeout(() => {
            card.style.opacity = 1;
            card.style.transition = 'opacity 1s ease-in-out';
        }, i * 200);
    });
});
</script>
</body>
</html>
