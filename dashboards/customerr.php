<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../login.php');
    exit;
}
require '../includes/config.php';

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

/* Handle Car Return Request */
if (isset($_GET['return_booking'])) {
    $booking_id = (int)$_GET['return_booking'];

    $checkStmt = $pdo->prepare("
        SELECT car_id 
        FROM bookings 
        WHERE booking_id = :booking_id 
          AND user_id = :user_id
    ");
    $checkStmt->execute([
        'booking_id' => $booking_id,
        'user_id' => $user_id
    ]);
    $booking = $checkStmt->fetch();

    if ($booking) {
        $pdo->prepare("UPDATE bookings SET status = 'completed' WHERE booking_id = :booking_id")
            ->execute(['booking_id' => $booking_id]);

        $pdo->prepare("UPDATE cars SET available = TRUE WHERE car_id = :car_id")
            ->execute(['car_id' => $booking['car_id']]);
    }

    header("Location: customerr.php");
    exit;
}

/* Fetch User Profile */
$stmt = $pdo->prepare("SELECT username, email FROM users WHERE user_id = :user_id");
$stmt->execute(['user_id' => $user_id]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: ../logout.php');
    exit;
}

$profile_msg = '';
$profile_err = '';

/* Handle Profile Update */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $new_username = trim($_POST['username'] ?? '');
    $new_email = trim($_POST['email'] ?? '');

    if (filter_var($new_email, FILTER_VALIDATE_EMAIL) && strlen($new_username) >= 3) {
        $update = $pdo->prepare("UPDATE users SET username = :username, email = :email WHERE user_id = :user_id");
        $update->execute([
            'username' => $new_username,
            'email' => $new_email,
            'user_id' => $user_id,
        ]);
        $profile_msg = "Profile updated successfully.";
        $username = $new_username;
        $user['username'] = $new_username;
        $user['email'] = $new_email;
        $_SESSION['username'] = $new_username;
    } else {
        $profile_err = "Please enter a valid username (3+ chars) and email address.";
    }
}

/* Fetch Available Cars */
$cars = $pdo->query("SELECT * FROM cars WHERE available = TRUE ORDER BY created_at DESC")->fetchAll();

/* Fetch User's Bookings */
$bookingsStmt = $pdo->prepare("
    SELECT b.*, c.car_name, c.brand, c.model, c.image_path 
    FROM bookings b 
    JOIN cars c ON b.car_id = c.car_id
    WHERE b.user_id = :user_id 
    ORDER BY b.created_at DESC
");
$bookingsStmt->execute(['user_id' => $user_id]);
$bookings = $bookingsStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Customer Dashboard - DriveMint</title>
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
  }
  .scrollable {
    max-height: 360px;
    overflow-y: auto;
  }
  table {
    border-collapse: separate;
    border-spacing: 0 0.5rem;
  }
  th {
    background: linear-gradient(to right, #6366f1, #8b5cf6);
    color: white;
    position: sticky;
    top: 0;
    padding: 0.5rem;
  }
  td {
    background: rgba(255, 255, 255, 0.15);
    border-radius: 0.5rem;
    color: #f0f0f0;
    padding: 0.5rem;
  }
  tbody tr:hover td {
    background: rgba(99, 102, 241, 0.3);
  }
  .car-img {
    width: 100%;
    height: 160px;
    object-fit: cover;
    border-radius: 0.75rem;
    transition: transform 0.3s ease;
  }
  .car-img:hover {
    transform: scale(1.03);
  }
  .btn-gradient {
    background: linear-gradient(to right, #6366f1, #8b5cf6);
    transition: all 0.3s ease;
  }
  .btn-gradient:hover {
    background: linear-gradient(to right, #4f46e5, #7c3aed);
    transform: translateY(-2px);
  }
</style>
</head>
<body class="font-sans antialiased">

<div id="overlay"></div>
<div id="content" class="flex flex-col min-h-screen">

<!-- Navigation -->
<nav class="p-5 flex justify-between items-center sticky top-0 z-20 bg-transparent">
  <div class="text-3xl font-extrabold text-white">DriveMint</div>
  <div class="flex items-center gap-6">
    <span class="text-lg text-white">
      Welcome, <span class="font-semibold"><?= htmlspecialchars($username) ?></span>
    </span>
    <a href="../logout.php" class="underline text-indigo-300 hover:text-indigo-500 font-semibold">Logout</a>
  </div>
</nav>

<main class="flex-grow p-6 max-w-7xl mx-auto space-y-10">

  <!-- Profile Section -->
  <section class="glass-card">
    <h2 class="text-3xl font-semibold mb-4 bg-gradient-to-r from-indigo-500 to-purple-500 text-transparent bg-clip-text">Your Profile</h2>
    <?php if ($profile_msg): ?><p class="mb-4 p-3 bg-green-700 rounded"><?= htmlspecialchars($profile_msg) ?></p><?php endif; ?>
    <?php if ($profile_err): ?><p class="mb-4 p-3 bg-red-700 rounded"><?= htmlspecialchars($profile_err) ?></p><?php endif; ?>
    <form method="POST" class="space-y-4 max-w-md">
      <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required minlength="3" placeholder="Username" class="w-full p-3 rounded border border-gray-300 text-black" />
      <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required placeholder="Email address" class="w-full p-3 rounded border border-gray-300 text-black" />
      <button type="submit" name="update_profile" class="btn-gradient text-white font-semibold px-6 py-3 rounded">Update Profile</button>
    </form>
  </section>

  <!-- Available Cars Section -->
  <section class="glass-card">
    <h2 class="text-3xl font-semibold mb-6 bg-gradient-to-r from-indigo-500 to-purple-500 text-transparent bg-clip-text">Available Cars to Book</h2>
    <?php if (count($cars) > 0): ?>
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        <?php foreach ($cars as $car): ?>
          <div class="bg-white bg-opacity-10 rounded-lg p-4 flex flex-col transform transition hover:scale-105">
            <?php if (!empty($car['image_path']) && file_exists(__DIR__ . '/../' . $car['image_path'])): ?>
              <img src="../<?= htmlspecialchars($car['image_path']) ?>" alt="<?= htmlspecialchars($car['car_name']) ?>" class="car-img mb-4" />
            <?php else: ?>
              <div class="h-40 bg-indigo-900 flex items-center justify-center text-indigo-300 italic mb-4">No Image Available</div>
            <?php endif; ?>
            <h3 class="text-xl font-semibold mb-1 text-white"><?= htmlspecialchars($car['car_name']) ?></h3>
            <p class="mb-1 text-indigo-200">Brand: <?= htmlspecialchars($car['brand']) ?></p>
            <p class="mb-1 text-indigo-200">Model: <?= htmlspecialchars($car['model']) ?></p>
            <p class="mb-4 text-indigo-100 font-semibold">Price per day: $<?= number_format($car['price_per_day'], 2) ?></p>
            <a href="book.php?car_id=<?= (int)$car['car_id'] ?>" class="mt-auto btn-gradient text-white text-center py-2 rounded font-semibold">Book Now</a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p class="text-center text-indigo-300 text-lg italic">No cars available currently.</p>
    <?php endif; ?>
  </section>

  <!-- Bookings Section -->
  <section id="bookings" class="glass-card">
    <h2 class="text-3xl font-semibold mb-6 bg-gradient-to-r from-indigo-500 to-purple-500 text-transparent bg-clip-text">Your Bookings</h2>
    <?php if (count($bookings) > 0): ?>
      <div class="scrollable rounded">
        <table class="min-w-full text-indigo-100 text-sm sm:text-base">
          <thead>
            <tr>
              <th>Car</th>
              <th>Brand</th>
              <th>Model</th>
              <th>Pickup Date</th>
              <th>Return Date</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($bookings as $booking): ?>
              <tr>
                <td class="flex items-center gap-2">
                  <?php if (!empty($booking['image_path']) && file_exists(__DIR__ . '/../' . $booking['image_path'])): ?>
                    <img src="../<?= htmlspecialchars($booking['image_path']) ?>" alt="<?= htmlspecialchars($booking['car_name']) ?>" class="w-16 h-12 object-cover rounded" />
                  <?php else: ?>
                    <div class="w-16 h-12 bg-indigo-900 flex items-center justify-center text-indigo-500 italic rounded">No Img</div>
                  <?php endif; ?>
                  <?= htmlspecialchars($booking['car_name']) ?>
                </td>
                <td><?= htmlspecialchars($booking['brand']) ?></td>
                <td><?= htmlspecialchars($booking['model']) ?></td>
                <td><?= htmlspecialchars(date('M d, Y', strtotime($booking['pickup_date']))) ?></td>
                <td><?= htmlspecialchars(date('M d, Y', strtotime($booking['return_date']))) ?></td>
                <td class="capitalize"><?= htmlspecialchars($booking['status']) ?></td>
                <td>
                  <?php if (strtolower($booking['status']) !== 'completed'): ?>
                    <a href="?return_booking=<?= $booking['booking_id'] ?>" 
                       class="btn-gradient px-3 py-1 rounded text-white"
                       onclick="return confirm('Mark this car as returned?');">
                       Return Car
                    </a>
                  <?php else: ?>
                    <span class="text-gray-400">Returned</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="text-center text-indigo-300 text-lg italic">You have no bookings yet.</p>
    <?php endif; ?>
  </section>

</main>
</div>
</body>
</html>
