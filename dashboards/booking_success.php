<?php
session_start();
require '../includes/config.php';

if (!isset($_GET['booking_id'])) {
    die("No booking specified.");
}

$booking_id = (int)$_GET['booking_id'];

$stmt = $pdo->prepare("
    SELECT b.*, c.car_name, c.brand, c.model, 
           p.amount, p.payment_status, p.transaction_id, p.payment_method
    FROM bookings b
    JOIN cars c ON b.car_id = c.car_id
    JOIN payments p ON p.booking_id = b.booking_id
    WHERE b.booking_id = :booking_id AND b.user_id = :user_id
");
$stmt->execute([
    'booking_id' => $booking_id,
    'user_id' => $_SESSION['user_id']
]);
$booking = $stmt->fetch();

if (!$booking) {
    die("Booking not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Booking Success - DriveMint</title>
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
        padding: 2rem;
        color: #f0f0f0;
        animation: fadeIn 0.8s ease-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
</head>
<body class="font-sans antialiased">
<div id="overlay"></div>
<div id="content" class="flex items-center justify-center p-6">

    <div class="glass-card max-w-2xl w-full text-center">
        <div class="flex justify-center mb-4">
            <!-- Success Icon -->
            <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 text-green-400 animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
        </div>
        <h1 class="text-4xl font-extrabold text-green-400 mb-3">Booking Confirmed!</h1>
        <p class="text-indigo-200 mb-6 text-lg">Your booking has been successfully processed. Details are below.</p>

        <div class="bg-white/10 rounded-lg p-5 text-left space-y-2 max-w-md mx-auto">
            <p><span class="font-semibold">Car:</span> <?= htmlspecialchars($booking['car_name'] ?? '') ?> (<?= htmlspecialchars($booking['brand'] ?? '') ?> - <?= htmlspecialchars($booking['model'] ?? '') ?>)</p>
            <p><span class="font-semibold">Pickup Date:</span> <?= htmlspecialchars($booking['pickup_date'] ?? '') ?></p>
            <p><span class="font-semibold">Return Date:</span> <?= htmlspecialchars($booking['return_date'] ?? '') ?></p>
            <p><span class="font-semibold">Need Driver:</span> <?= htmlspecialchars(ucfirst($booking['need_driver'] ?? 'no')) ?></p>
            <p class="text-lg font-bold text-green-300">Total Paid: Rs <?= number_format($booking['amount'] ?? 0, 2) ?></p>
            <p><span class="font-semibold">Payment Status:</span> <?= htmlspecialchars($booking['payment_status'] ?? '') ?></p>
            <p><span class="font-semibold">Payment Method:</span> <?= htmlspecialchars(ucfirst($booking['payment_method'] ?? '')) ?></p>

            <?php if (!empty($booking['transaction_id']) && strtolower($booking['payment_method']) !== 'cash'): ?>
                <p><span class="font-semibold">Transaction ID:</span> <?= htmlspecialchars($booking['transaction_id']) ?></p>
            <?php endif; ?>
        </div>

        <div class="mt-8">
            <a href="customerr.php" 
               class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-lg shadow-lg transform transition hover:scale-105">
               Back to Dashboard
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Subtle fade-in animation for content
    const card = document.querySelector('.glass-card');
    card.style.opacity = 0;
    setTimeout(() => {
        card.style.opacity = 1;
        card.style.transition = 'opacity 1s ease-in-out';
    }, 200);
});
</script>
</body>
</html>
