<?php
session_start();

// Only allow admin/owner roles here
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'owner'])) {
    header('Location: ../login.php');
    exit;
}

require '../includes/config.php';

$username = $_SESSION['username'];

// Handle return action
if (isset($_GET['return_booking'])) {
    $booking_id = (int)$_GET['return_booking'];

    // Get car_id for the booking
    $stmt = $pdo->prepare("SELECT car_id FROM bookings WHERE booking_id = :booking_id AND status = 'booked'");
    $stmt->execute(['booking_id' => $booking_id]);
    $booking = $stmt->fetch();

    if ($booking) {
        // Mark booking completed
        $pdo->prepare("UPDATE bookings SET status = 'completed' WHERE booking_id = :booking_id")
            ->execute(['booking_id' => $booking_id]);

        // Make car available again
        $pdo->prepare("UPDATE cars SET available = TRUE WHERE car_id = :car_id")
            ->execute(['car_id' => $booking['car_id']]);
    }

    header("Location: return_dashboard.php");
    exit;
}

// Fetch all booked bookings
$stmt = $pdo->prepare("
    SELECT b.booking_id, b.pickup_date, b.return_date, u.username, c.car_name, c.brand, c.model, c.image_path
    FROM bookings b
    JOIN users u ON b.user_id = u.user_id
    JOIN cars c ON b.car_id = c.car_id
    WHERE b.status = 'booked'
    ORDER BY b.pickup_date ASC
");
$stmt->execute();
$bookings = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Return Car Dashboard - DriveMint</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- Header -->
<nav class="bg-indigo-600 text-white p-4 flex justify-between">
    <h1 class="text-2xl font-bold">Return Car Dashboard</h1>
    <div>
        Logged in as <strong><?= htmlspecialchars($username) ?></strong> |
        <a href="../logout.php" class="underline">Logout</a>
    </div>
</nav>

<div class="max-w-6xl mx-auto p-6">
    <h2 class="text-xl font-semibold mb-4">Cars Currently Booked</h2>

    <?php if ($bookings): ?>
        <table class="min-w-full bg-white shadow rounded-lg overflow-hidden">
            <thead class="bg-indigo-500 text-white">
                <tr>
                    <th class="p-3 text-left">Car</th>
                    <th class="p-3">Brand</th>
                    <th class="p-3">Model</th>
                    <th class="p-3">Customer</th>
                    <th class="p-3">Pickup Date</th>
                    <th class="p-3">Return Date</th>
                    <th class="p-3">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $booking): ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3 flex items-center gap-2">
                            <?php if (!empty($booking['image_path']) && file_exists(__DIR__ . '/../' . $booking['image_path'])): ?>
                                <img src="../<?= htmlspecialchars($booking['image_path']) ?>" alt="" class="w-16 h-12 object-cover rounded">
                            <?php else: ?>
                                <div class="w-16 h-12 bg-gray-300 flex items-center justify-center rounded">No Img</div>
                            <?php endif; ?>
                            <?= htmlspecialchars($booking['car_name']) ?>
                        </td>
                        <td class="p-3"><?= htmlspecialchars($booking['brand']) ?></td>
                        <td class="p-3"><?= htmlspecialchars($booking['model']) ?></td>
                        <td class="p-3"><?= htmlspecialchars($booking['username']) ?></td>
                        <td class="p-3"><?= htmlspecialchars(date('M d, Y', strtotime($booking['pickup_date']))) ?></td>
                        <td class="p-3"><?= htmlspecialchars(date('M d, Y', strtotime($booking['return_date']))) ?></td>
                        <td class="p-3">
                            <a href="?return_booking=<?= $booking['booking_id'] ?>"
                               class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded"
                               onclick="return confirm('Mark this car as returned?');">
                               Mark Returned
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-gray-600">No cars currently booked.</p>
    <?php endif; ?>
</div>

</body>
</html>
