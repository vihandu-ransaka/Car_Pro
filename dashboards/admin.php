<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

require '../includes/config.php';

$username = $_SESSION['username'];

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['approve_car_id'])) {
        $carId = intval($_POST['approve_car_id']);
        $stmt = $pdo->prepare("SELECT * FROM pending_cars WHERE id = :id");
        $stmt->execute(['id' => $carId]);
        $car = $stmt->fetch();
        if ($car) {
            $insert = $pdo->prepare("
                INSERT INTO cars (owner_id, car_name, brand, model, year, price_per_day, image_path, available, created_at) 
                VALUES (:owner_id, :car_name, :brand, :model, :year, :price_per_day, :image_path, TRUE, NOW())
            ");
            $insert->execute([
                'owner_id'      => $car['owner_id'],
                'car_name'      => $car['car_name'],
                'brand'         => $car['brand'],
                'model'         => $car['model'],
                'year'          => $car['year'],
                'price_per_day' => $car['price_per_day'],
                'image_path'    => $car['image_path'],
            ]);
            $pdo->prepare("DELETE FROM pending_cars WHERE id = :id")->execute(['id' => $carId]);
        }
        header('Location: admin.php');
        exit;
    }

    if (isset($_POST['reject_car_id'])) {
        $pdo->prepare("DELETE FROM pending_cars WHERE id = :id")
            ->execute(['id' => intval($_POST['reject_car_id'])]);
        header('Location: admin.php');
        exit;
    }

    // Delete user
    if (isset($_POST['delete_user_id'])) {
        $userId = intval($_POST['delete_user_id']);
        $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = :id");
        $stmt->execute(['id' => $userId]);
        header('Location: admin.php');
        exit;
    }

    // Delete car
    if (isset($_POST['delete_car_id'])) {
        $pdo->prepare("DELETE FROM cars WHERE car_id = :id")
            ->execute(['id' => intval($_POST['delete_car_id'])]);
        header('Location: admin.php');
        exit;
    }

    // Update booking status
    if (isset($_POST['update_booking_status'])) {
        $newStatus = $_POST['new_status'] ?? '';
        if (in_array($newStatus, ['booked', 'completed', 'cancelled'])) {
            $pdo->prepare("UPDATE bookings SET status = :status WHERE booking_id = :id")
                ->execute(['status' => $newStatus, 'id' => intval($_POST['booking_id'])]);
        }
        header('Location: admin.php');
        exit;
    }

    // Add New User (Driver or Car Owner)
    if (isset($_POST['add_user'])) {
        $newUsername = trim($_POST['new_username']);
        $newEmail    = trim($_POST['new_email']);
        $newPassword = $_POST['new_password'];
        $newRole     = $_POST['new_role'];

        if (!in_array($newRole, ['driver', 'car_owner'])) {
            die('Invalid role selected.');
        }

        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = :email");
        $stmt->execute(['email' => $newEmail]);
        if ($stmt->fetch()) {
            die('Email already exists.');
        }

        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            INSERT INTO users (username, email, password_hash, role, created_at)
            VALUES (:username, :email, :password_hash, :role, NOW())
        ");
        $stmt->execute([
            'username'      => $newUsername,
            'email'         => $newEmail,
            'password_hash' => $passwordHash,
            'role'          => $newRole
        ]);

        header('Location: admin.php');
        exit;
    }
}

// Fetch data
$pendingCars = $pdo->query("
    SELECT pc.*, u.username 
    FROM pending_cars pc 
    JOIN users u ON pc.owner_id = u.user_id 
    ORDER BY pc.created_at DESC
")->fetchAll();

$users = $pdo->query("
    SELECT user_id, username, email, role, created_at 
    FROM users 
    ORDER BY created_at DESC LIMIT 50
")->fetchAll();

$cars = $pdo->query("
    SELECT c.*, u.username 
    FROM cars c 
    JOIN users u ON c.owner_id = u.user_id 
    ORDER BY c.created_at DESC LIMIT 50
")->fetchAll();

$bookings = $pdo->query("
    SELECT b.booking_id, u.username, c.car_name, b.pickup_date, b.return_date, b.status 
    FROM bookings b 
    JOIN users u ON b.user_id = u.user_id 
    JOIN cars c ON b.car_id = c.car_id 
    ORDER BY b.created_at DESC LIMIT 50
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-900 text-white">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Dashboard - DriveMint</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
  body {
    background: url('../assets/images/admin_bg3.jpg') no-repeat center center fixed;
    background-size: cover;
  }
  body::before {
    content: '';
    position: fixed;
    inset: 0;
    background: rgba(17, 24, 39, 0.85);
    z-index: -1;
  }
  .glass {
    background: rgba(255,255,255,0.12);
    backdrop-filter: saturate(180%) blur(15px);
    border: 1.5px solid rgba(255,255,255,0.25);
    border-radius: 1rem;
    box-shadow: 0 8px 32px rgba(99,102,241,0.3);
  }
  .tabs { display: flex; gap: 1.5rem; border-bottom: 2px solid rgba(255,255,255,0.15); }
  .tab { padding: 0.75rem 2rem; cursor: pointer; font-weight: 700; color: rgba(255,255,255,0.6); border-bottom: 4px solid transparent; transition: 0.3s; }
  .tab.active { color: #6366f1; border-bottom-color: #6366f1; }
  .tab-content { display: none; opacity: 0; transition: opacity 0.4s; }
  .tab-content.active { display: block; opacity: 1; }
</style>
<script>
  function showTab(tab) {
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    document.querySelector(`#tab-${tab}`).classList.add('active');
    document.querySelectorAll('.tab-content').forEach(tc => tc.classList.remove('active'));
    document.querySelector(`#content-${tab}`).classList.add('active');
  }
  function confirmAction(msg){return confirm(msg);}
  window.onload = () => showTab('pendingcars');
</script>
</head>
<body class="h-full flex flex-col">

<!-- Navbar -->
<nav class="p-5 flex justify-between items-center sticky top-0 z-20 bg-transparent">
  <div class="text-3xl font-extrabold text-white">DriveMint - Admin</div>
  <div class="flex items-center gap-6">
    <span class="text-lg text-white">Welcome, <span class="font-semibold"><?= htmlspecialchars($username) ?></span></span>
    <a href="../logout.php" onclick="return confirm('Are you sure you want to logout?');"
       class="relative inline-flex items-center justify-center px-5 py-2 font-semibold text-white rounded-lg bg-gradient-to-r from-pink-500 via-red-500 to-yellow-500 hover:from-yellow-500 hover:via-red-500 hover:to-pink-500 shadow-lg shadow-pink-500/30">
        Logout
    </a>
  </div>
</nav>

<main class="flex-grow max-w-7xl mx-auto p-6 flex flex-col gap-6">

  <!-- Tabs -->
  <div class="tabs mb-6">
    <div id="tab-pendingcars" class="tab" onclick="showTab('pendingcars')">Pending Cars</div>
    <div id="tab-users" class="tab" onclick="showTab('users')">Manage Users</div>
    <div id="tab-cars" class="tab" onclick="showTab('cars')">Manage Cars</div>
    <div id="tab-bookings" class="tab" onclick="showTab('bookings')">Manage Bookings</div>
  </div>

  <!-- Pending Cars -->
  <section id="content-pendingcars" class="tab-content glass p-6">
    <h2 class="text-3xl font-semibold mb-6">🚗 Pending Car Approvals</h2>
    <?php if (!$pendingCars): ?>
      <p class="text-indigo-300">No pending cars.</p>
    <?php else: ?>
      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach($pendingCars as $car): ?>
          <?php
            $imgPath = $car['image_path'];
            $fullPath = __DIR__ . '/../' . $imgPath;
            $isNew = (time() - strtotime($car['created_at'])) < 86400;
          ?>
          <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl shadow-lg overflow-hidden hover:shadow-indigo-500/50 transition">
            <?php if (!empty($imgPath) && file_exists($fullPath)): ?>
              <img src="../<?= htmlspecialchars($imgPath) ?>" 
                   alt="<?= htmlspecialchars($car['car_name']) ?>" 
                   class="w-full h-48 object-cover cursor-pointer transition-transform duration-300 hover:scale-105"
                   onclick="openImageModal('../<?= htmlspecialchars($imgPath) ?>')">
            <?php else: ?>
              <div class="w-full h-48 flex items-center justify-center text-gray-400">No image</div>
            <?php endif; ?>

            <div class="p-4 flex flex-col gap-2">
              <div class="flex items-center gap-2 text-xl font-bold">
                <?= htmlspecialchars($car['car_name']) ?>
                <?php if ($isNew): ?>
                  <span class="bg-gradient-to-r from-green-400 to-green-600 text-white text-xs px-2 py-0.5 rounded-full shadow">NEW</span>
                <?php endif; ?>
              </div>
              <div class="text-sm text-gray-300"><?= htmlspecialchars($car['brand']) ?> • <?= htmlspecialchars($car['model']) ?> • <?= htmlspecialchars($car['year']) ?></div>
              <div class="text-lg font-semibold text-indigo-300">$<?= number_format($car['price_per_day'], 2) ?>/day</div>

              <div class="flex items-center text-sm text-gray-400 mt-2">
                👤 <?= htmlspecialchars($car['username']) ?>
              </div>
              <div class="text-xs text-black-500">📅 <?= date('M d, Y H:i', strtotime($car['created_at'])) ?></div>

              <div class="mt-4 flex gap-3">
                <form method="POST" class="flex-1" onsubmit="return confirmAction('Approve this car?')">
                  <input type="hidden" name="approve_car_id" value="<?= $car['id'] ?>">
                  <button class="w-full py-2 rounded-lg bg-gradient-to-r from-green-500 to-green-700 hover:from-green-600 hover:to-green-800 text-white font-bold shadow-lg shadow-green-500/30 flex items-center justify-center gap-2">
                    ✅ Approve
                  </button>
                </form>
                <form method="POST" class="flex-1" onsubmit="return confirmAction('Reject this car?')">
                  <input type="hidden" name="reject_car_id" value="<?= $car['id'] ?>">
                  <button class="w-full py-2 rounded-lg bg-gradient-to-r from-red-500 to-red-700 hover:from-red-600 hover:to-red-800 text-white font-bold shadow-lg shadow-red-500/30 flex items-center justify-center gap-2">
                    ❌ Reject
                  </button>
                </form>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <!-- Image Modal -->
  <div id="imageModal" class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center hidden z-50">
    <span class="absolute top-5 right-8 text-white text-3xl cursor-pointer" onclick="closeImageModal()">&times;</span>
    <img id="modalImage" src="" class="max-w-3xl max-h-[90vh] rounded shadow-lg border-4 border-white">
  </div>
  <script>
    function openImageModal(src) {
      document.getElementById('modalImage').src = src;
      document.getElementById('imageModal').classList.remove('hidden');
    }
    function closeImageModal() {
      document.getElementById('imageModal').classList.add('hidden');
    }
  </script>

  <!-- Users -->
  <section id="content-users" class="tab-content glass p-6">
    <h2 class="text-3xl font-semibold mb-4">Manage Users</h2>

    <!-- Add New User Form -->
    <div class="mb-6 p-4 glass rounded-lg">
      <h3 class="text-xl font-bold mb-4">➕ Add New User</h3>
      <form method="POST" class="grid md:grid-cols-4 gap-4 items-end">
        <div>
          <label class="block mb-1">Username</label>
          <input type="text" name="new_username" required class="w-full px-3 py-2 rounded bg-gray-800 border border-gray-600 text-white">
        </div>
        <div>
          <label class="block mb-1">Email</label>
          <input type="email" name="new_email" required class="w-full px-3 py-2 rounded bg-gray-800 border border-gray-600 text-white">
        </div>
        <div>
          <label class="block mb-1">Password</label>
          <input type="password" name="new_password" required class="w-full px-3 py-2 rounded bg-gray-800 border border-gray-600 text-white">
        </div>
        <div>
          <label class="block mb-1">Role</label>
          <select name="new_role" required class="w-full px-3 py-2 rounded bg-gray-800 border border-gray-600 text-white">
            <option value="">Select role</option>
            <option value="driver">Driver</option>
            <option value="car_owner">Car Owner</option>
          </select>
        </div>
        <div class="md:col-span-4 flex justify-end">
          <button type="submit" name="add_user" class="bg-green-600 hover:bg-green-700 px-5 py-2 rounded-lg font-bold">Add User</button>
        </div>
      </form>
    </div>

    <?php if (!$users): ?>
      <p class="text-indigo-300">No users found.</p>
    <?php else: ?>
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-indigo-600 text-white">
            <tr><th>Username</th><th>Email</th><th>Role</th><th>Joined</th><th>Action</th></tr>
          </thead>
          <tbody>
          <?php foreach($users as $user): ?>
            <tr class="hover:bg-indigo-900/30">
              <td><?= htmlspecialchars($user['username']) ?></td>
              <td><?= htmlspecialchars($user['email']) ?></td>
              <td><?= htmlspecialchars($user['role']) ?></td>
              <td><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
              <td>
                <form method="POST" onsubmit="return confirmAction('Delete this user?')">
                  <input type="hidden" name="delete_user_id" value="<?= $user['user_id'] ?>">
                  <button class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>

  <!-- Cars -->
  <section id="content-cars" class="tab-content glass p-6">
    <h2 class="text-3xl font-semibold mb-4">Manage Cars</h2>
    <?php if (!$cars): ?>
      <p class="text-indigo-300">No cars found.</p>
    <?php else: ?>
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-indigo-600 text-white">
            <tr><th>Car</th><th>Brand</th><th>Model</th><th>Year</th><th>Price/Day</th><th>Owner</th><th>Added</th><th>Action</th></tr>
          </thead>
          <tbody>
          <?php foreach($cars as $car): ?>
            <tr class="hover:bg-indigo-900/30">
              <td><?= htmlspecialchars($car['car_name']) ?></td>
              <td><?= htmlspecialchars($car['brand']) ?></td>
              <td><?= htmlspecialchars($car['model']) ?></td>
              <td><?= htmlspecialchars($car['year']) ?></td>
              <td>$<?= number_format($car['price_per_day'], 2) ?></td>
              <td><?= htmlspecialchars($car['username']) ?></td>
              <td><?= date('M d, Y', strtotime($car['created_at'])) ?></td>
              <td>
                <form method="POST" onsubmit="return confirmAction('Delete this car?')">
                  <input type="hidden" name="delete_car_id" value="<?= $car['car_id'] ?>">
                  <button class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>

  <!-- Bookings -->
  <section id="content-bookings" class="tab-content glass p-6">
    <h2 class="text-3xl font-semibold mb-4">Manage Bookings</h2>
    <?php if (!$bookings): ?>
      <p class="text-indigo-300">No bookings found.</p>
    <?php else: ?>
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-indigo-600 text-white">
            <tr><th>ID</th><th>User</th><th>Car</th><th>Pickup</th><th>Return</th><th>Status</th><th>Action</th></tr>
          </thead>
          <tbody>
          <?php foreach($bookings as $b): ?>
            <tr class="hover:bg-indigo-900/30">
              <td><?= htmlspecialchars($b['booking_id']) ?></td>
              <td><?= htmlspecialchars($b['username']) ?></td>
              <td><?= htmlspecialchars($b['car_name']) ?></td>
              <td><?= htmlspecialchars($b['pickup_date']) ?></td>
              <td><?= htmlspecialchars($b['return_date']) ?></td>
              <td><?= htmlspecialchars($b['status']) ?></td>
              <td>
                <form method="POST" class="flex gap-2" onsubmit="return confirmAction('Update status?')">
                  <input type="hidden" name="booking_id" value="<?= $b['booking_id'] ?>">
                  <select name="new_status" class="bg-gray-900 border border-indigo-600 rounded px-2">
                    <option value="booked" <?= $b['status']==='booked'?'selected':'' ?>>Booked</option>
                    <option value="completed" <?= $b['status']==='completed'?'selected':'' ?>>Completed</option>
                    <option value="cancelled" <?= $b['status']==='cancelled'?'selected':'' ?>>Cancelled</option>
                  </select>
                  <button name="update_booking_status" class="bg-indigo-600 hover:bg-indigo-700 px-3 py-1 rounded">Update</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>

</main>
</body>
</html>
