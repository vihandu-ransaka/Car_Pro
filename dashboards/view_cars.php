<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'car_owner') {
    header('Location: ../login.php');
    exit;
}
require '../includes/config.php';

$owner_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

$stmt = $pdo->prepare("SELECT * FROM cars WHERE owner_id = :owner_id ORDER BY created_at DESC");
$stmt->execute(['owner_id' => $owner_id]);
$cars = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-900">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Your Cars - DriveMint</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
  #bg-video { position: fixed; inset: 0; width: 100%; height: 100%; object-fit: cover; z-index: 0; }
  #video-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 5; }
  #content { position: relative; z-index: 10; }
  .glass {
    background: rgba(255 255 255 / 0.15);
    backdrop-filter: saturate(180%) blur(20px);
    border: 1.5px solid rgba(255 255 255 / 0.3);
    border-radius: 1rem;
    box-shadow: 0 8px 32px rgba(0,0,0,0.25);
    color: #f0f0f0;
  }
  .scrollable { max-height: 400px; overflow-y: auto; }
  thead th { position: sticky; top: 0; background: rgba(79 70 229 / 0.95); color: white; }
  .car-img { max-width: 120px; max-height: 80px; object-fit: contain; border-radius: 0.5rem; box-shadow: 0 0 5px rgba(0,0,0,0.5); }
</style>
</head>
<body class="h-full flex flex-col relative overflow-hidden select-none">

<!-- Background Video -->
<video autoplay muted loop playsinline id="bg-video" preload="auto">
  <source src="../assets/videos/car_rental_bg1.mp4" type="video/mp4" />
  <img src="../assets/images/car_rental_bg.jpg" alt="Background" />
</video>
<div id="video-overlay"></div>

<div id="content" class="flex flex-col min-h-screen">

<!-- Navbar -->
<nav class="p-5 flex justify-between items-center sticky top-0 z-20 bg-white/10 backdrop-blur-md border-b border-white/20 shadow-lg">
  <div class="text-2xl font-extrabold text-indigo-200 drop-shadow">DriveMint - Car Owner</div>
  <div class="text-lg text-white">Hello, <span class="font-semibold"><?= htmlspecialchars($username) ?></span></div>
  <div class="flex gap-4">
    <a href="car_owner.php" class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold shadow transition">Dashboard</a>
    <a href="../logout.php" class="px-4 py-2 rounded-lg bg-red-500 hover:bg-red-600 text-white font-semibold shadow transition">Logout</a>
  </div>
</nav>

<!-- Cars Table -->
<main class="flex-grow max-w-5xl mx-auto p-6 glass mt-10">
  <h1 class="text-white text-3xl font-bold mb-8 text-center">Your Cars</h1>

  <div class="scrollable rounded overflow-auto">
    <table class="min-w-full text-white text-sm sm:text-base table-auto">
      <thead>
        <tr>
          <th class="py-3 px-4 text-left font-semibold">Image</th>
          <th class="py-3 px-4 text-left font-semibold">Car Name</th>
          <th class="py-3 px-4 text-left font-semibold">Brand</th>
          <th class="py-3 px-4 text-left font-semibold">Model</th>
          <th class="py-3 px-4 text-left font-semibold">Year</th>
          <th class="py-3 px-4 text-left font-semibold">Price/Day</th>
          <th class="py-3 px-4 text-left font-semibold">Available</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$cars): ?>
          <tr><td colspan="7" class="py-6 text-center text-indigo-200">No cars found.</td></tr>
        <?php else: ?>
          <?php foreach ($cars as $car): ?>
            <tr class="border-b border-indigo-800 hover:bg-indigo-900/50 transition">
              <td class="py-3 px-4">
                <?php 
                $imgPath = $car['image_path'];
                $fullImgPath = __DIR__ . '/../' . $imgPath;
                if (!empty($imgPath) && file_exists($fullImgPath)): ?>
                  <img src="../<?= htmlspecialchars($imgPath) ?>" alt="<?= htmlspecialchars($car['car_name']) ?>" class="car-img" loading="lazy" />
                <?php else: ?>
                  <span class="text-indigo-400 italic">No image</span>
                <?php endif; ?>
              </td>
              <td class="py-3 px-4"><?= htmlspecialchars($car['car_name']) ?></td>
              <td class="py-3 px-4"><?= htmlspecialchars($car['brand']) ?></td>
              <td class="py-3 px-4"><?= htmlspecialchars($car['model']) ?></td>
              <td class="py-3 px-4"><?= htmlspecialchars($car['year']) ?></td>
              <td class="py-3 px-4">$<?= number_format($car['price_per_day'], 2) ?></td>
              <td class="py-3 px-4"><?= $car['available'] ? 'Yes' : 'No' ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</main>

</div>
</body>
</html>
