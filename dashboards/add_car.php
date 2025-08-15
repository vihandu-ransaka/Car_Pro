<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'car_owner') {
    header('Location: ../login.php');
    exit;
}
require '../includes/config.php';

$owner_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

$error = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $car_name = trim($_POST['car_name'] ?? '');
    $brand = trim($_POST['brand'] ?? '');
    $model = trim($_POST['model'] ?? '');
    $year = intval($_POST['year'] ?? 0);
    $price_per_day = floatval($_POST['price_per_day'] ?? 0);

    $image_path = '';

    if (!empty($_FILES['car_image']['name'])) {
        $uploadDir = __DIR__ . '/../uploads/cars/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileTmp = $_FILES['car_image']['tmp_name'];
        $fileName = basename($_FILES['car_image']['name']);
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileExt, $allowed)) {
            $newFileName = uniqid('car_', true) . '.' . $fileExt;
            $targetPath = $uploadDir . $newFileName;

            if (move_uploaded_file($fileTmp, $targetPath)) {
                $image_path = 'uploads/cars/' . $newFileName;
            } else {
                $error = "Failed to upload image.";
            }
        } else {
            $error = "Invalid image format. Allowed types: jpg, jpeg, png, gif.";
        }
    } else {
        $error = "Please upload an image of the car.";
    }

    if (!$error && $car_name && $brand && $model && $year && $price_per_day) {
        $stmt = $pdo->prepare("INSERT INTO pending_cars 
            (owner_id, car_name, brand, model, year, price_per_day, image_path, status, available, created_at)
            VALUES (:owner_id, :car_name, :brand, :model, :year, :price_per_day, :image_path, 'pending', FALSE, NOW())");
        $stmt->execute([
            'owner_id' => $owner_id,
            'car_name' => $car_name,
            'brand' => $brand,
            'model' => $model,
            'year' => $year,
            'price_per_day' => $price_per_day,
            'image_path' => $image_path,
        ]);
        $message = "Car submitted successfully for admin approval.";
    } elseif (!$error) {
        $error = "Please fill in all required fields correctly.";
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-900">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Add New Car - DriveMint</title>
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

<!-- Form -->
<main class="flex-grow max-w-lg mx-auto p-6 glass mt-10">
  <h1 class="text-white text-3xl font-bold mb-8 text-center">Add New Car</h1>

  <?php if ($message): ?>
    <p class="mb-6 p-4 bg-green-600 bg-opacity-80 rounded text-green-100"><?= htmlspecialchars($message) ?></p>
  <?php endif; ?>
  <?php if ($error): ?>
    <p class="mb-6 p-4 bg-red-600 bg-opacity-80 rounded text-red-100"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data" class="space-y-5" novalidate>
    <input type="text" name="car_name" placeholder="Car Name" required minlength="2"
      class="w-full rounded bg-white/20 border border-gray-300 text-white placeholder-white/60 px-4 py-3 focus:ring-2 focus:ring-indigo-500" />
    <input type="text" name="brand" placeholder="Brand" required minlength="2"
      class="w-full rounded bg-white/20 border border-gray-300 text-white placeholder-white/60 px-4 py-3 focus:ring-2 focus:ring-indigo-500" />
    <input type="text" name="model" placeholder="Model" required
      class="w-full rounded bg-white/20 border border-gray-300 text-white placeholder-white/60 px-4 py-3 focus:ring-2 focus:ring-indigo-500" />
    <input type="number" name="year" placeholder="Year" min="1900" max="<?= date('Y') ?>" required
      class="w-full rounded bg-white/20 border border-gray-300 text-white placeholder-white/60 px-4 py-3 focus:ring-2 focus:ring-indigo-500" />
    <input type="number" step="0.01" name="price_per_day" placeholder="Price per Day" min="0" required
      class="w-full rounded bg-white/20 border border-gray-300 text-white placeholder-white/60 px-4 py-3 focus:ring-2 focus:ring-indigo-500" />

    <label class="block text-white font-semibold">Upload Car Image<span class="text-red-500">*</span></label>
    <input type="file" name="car_image" accept="image/*" required
      class="w-full rounded bg-white/20 border border-gray-300 text-white px-4 py-3 focus:ring-2 focus:ring-indigo-500" />

    <button type="submit" class="w-full py-3 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-bold shadow-md transition">
      Submit for Approval
    </button>
  </form>
</main>

</div>
</body>
</html>
