<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../login.php');
    exit;
}

require '../includes/config.php';

$car_id = $_GET['car_id'] ?? null;
if (!$car_id) die("Car not specified.");

$stmt = $pdo->prepare("SELECT * FROM cars WHERE car_id = :car_id AND available = TRUE");
$stmt->execute(['car_id' => $car_id]);
$car = $stmt->fetch();
if (!$car) die("Car not available.");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pickup = $_POST['pickup_date'] ?? '';
    $return = $_POST['return_date'] ?? '';
    $need_driver = $_POST['need_driver'] ?? 'no';
    $payment_method = $_POST['payment_method'] ?? 'cash';

    // Fake payment inputs (only if card is selected)
    $card_name = $_POST['card_name'] ?? '';
    $card_number = $_POST['card_number'] ?? '';
    $expiry = $_POST['expiry_date'] ?? '';
    $cvv = $_POST['cvv'] ?? '';

    $days = (strtotime($return) - strtotime($pickup)) / 86400;
    if ($days <= 0) {
        $error = "Return date must be after pickup date.";
    } else {
        $total_price = $days * $car['price_per_day'] + ($need_driver === 'yes' ? $days * 2000 : 0);

        // Insert booking
        $insert = $pdo->prepare("
            INSERT INTO bookings (user_id, car_id, pickup_date, return_date, need_driver, status, total_price)
            VALUES (:user_id, :car_id, :pickup, :return, :need, 'booked', :price)
        ");
        $insert->execute([
            'user_id' => $_SESSION['user_id'],
            'car_id' => $car_id,
            'pickup' => $pickup,
            'return' => $return,
            'need' => $need_driver,
            'price' => $total_price
        ]);
        $booking_id = $pdo->lastInsertId();

        // Mark car unavailable
        $pdo->prepare("UPDATE cars SET available = FALSE WHERE car_id = :car_id")
            ->execute(['car_id' => $car_id]);

        // Insert fake payment
        $pdo->prepare("
            INSERT INTO payments (booking_id, user_id, amount, payment_status, payment_method, transaction_id)
            VALUES (:bid, :uid, :amt, :status, :method, :tx)
        ")->execute([
            'bid' => $booking_id,
            'uid' => $_SESSION['user_id'],
            'amt' => $total_price,
            'status' => $payment_method === 'cash' ? 'pending' : 'paid',
            'method' => $payment_method,
            'tx' => $payment_method === 'cash' ? null : 'TXN' . strtoupper(uniqid())
        ]);

        header("Location: booking_success.php?booking_id={$booking_id}");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book & Pay - DriveMint</title>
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
</style>
</head>
<body class="font-sans antialiased">
<div id="overlay"></div>
<div id="content" class="flex items-center justify-center p-6">

  <div class="glass-card shadow-lg w-full max-w-5xl">
    <div class="grid md:grid-cols-2 gap-8">

      <!-- Left: Car Preview -->
      <div>
        <?php if (!empty($car['image_path']) && file_exists(__DIR__ . '/../' . $car['image_path'])): ?>
          <img src="../<?= htmlspecialchars($car['image_path']) ?>" alt="<?= htmlspecialchars($car['car_name']) ?>" class="rounded-lg shadow-lg mb-4 w-full h-64 object-cover" />
        <?php else: ?>
          <div class="h-64 bg-indigo-900 flex items-center justify-center text-indigo-300 italic mb-4">No Image Available</div>
        <?php endif; ?>
        <h1 class="text-3xl font-bold text-white mb-2"><?= htmlspecialchars($car['car_name']) ?> <span class="text-indigo-300">(<?= htmlspecialchars($car['brand']) ?> - <?= htmlspecialchars($car['model']) ?>)</span></h1>
        <p class="text-indigo-200 mb-4">Year: <?= htmlspecialchars($car['year']) ?> | Price/Day: <span id="pricePerDay" class="font-semibold text-green-400"><?= $car['price_per_day'] ?></span> Rs</p>
      </div>

      <!-- Right: Booking & Payment Form -->
      <div>
        <?php if (!empty($error)): ?>
          <p class="bg-red-600 text-white p-3 rounded mb-4"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
          <label class="block">Pickup Date:
            <input type="date" name="pickup_date" required class="mt-1 w-full rounded border-gray-300 text-black" />
          </label>
          <label class="block">Return Date:
            <input type="date" name="return_date" required class="mt-1 w-full rounded border-gray-300 text-black" />
          </label>
          <label class="block">Need a Driver?
            <select name="need_driver" class="mt-1 w-full rounded border-gray-300 text-black">
              <option value="no">No</option>
              <option value="yes">Yes (+ Rs 2000/day)</option>
            </select>
          </label>

          <div>
            <label class="block">Payment Method:
              <select name="payment_method" id="payment_method" class="mt-1 w-full rounded border-gray-300 text-black">
                <option value="cash">Cash</option>
                <option value="card">Card</option>
              </select>
            </label>
          </div>

          <div id="cardFields">
            <h2 class="text-2xl font-semibold text-white mt-6">Card Details</h2>
            <label class="block">Cardholder Name:
              <input type="text" name="card_name" placeholder="John Doe" class="mt-1 w-full rounded border-gray-300 text-black" />
            </label>
            <label class="block">Card Number:
              <input type="text" name="card_number" maxlength="16" pattern="\d{16}" placeholder="1234123412341234" class="mt-1 w-full rounded border-gray-300 text-black" />
            </label>
            <div class="flex space-x-4">
              <div class="w-1/2">
                <label class="block">Expiry Date:
                  <input type="month" name="expiry_date" class="mt-1 w-full rounded border-gray-300 text-black" />
                </label>
              </div>
              <div class="w-1/2">
                <label class="block">CVV:
                  <input type="text" name="cvv" maxlength="4" pattern="\d{3,4}" class="mt-1 w-full rounded border-gray-300 text-black" />
                </label>
              </div>
            </div>
          </div>

          <div class="bg-white/10 p-3 rounded text-lg font-semibold text-indigo-100">
            Total Price: Rs <span id="totalPrice">0</span>
          </div>

          <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded font-semibold">
            Confirm Booking & Pay
          </button>
        </form>
      </div>

    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const pickupInput = document.querySelector('[name="pickup_date"]');
    const returnInput = document.querySelector('[name="return_date"]');
    const driverSelect = document.querySelector('[name="need_driver"]');
    const totalPriceEl = document.getElementById('totalPrice');
    const paymentMethod = document.getElementById('payment_method');
    const cardFields = document.getElementById('cardFields');

    const pricePerDay = parseFloat(document.getElementById('pricePerDay').textContent);
    const driverPerDay = 2000;

    function calculateTotal() {
        const pickupDate = new Date(pickupInput.value);
        const returnDate = new Date(returnInput.value);

        if (!pickupInput.value || !returnInput.value) {
            totalPriceEl.textContent = 0;
            return;
        }

        const diffTime = returnDate - pickupDate;
        const days = diffTime / (1000 * 60 * 60 * 24);

        if (days <= 0) {
            totalPriceEl.textContent = 0;
            return;
        }

        let total = days * pricePerDay;
        if (driverSelect.value === 'yes') {
            total += days * driverPerDay;
        }

        totalPriceEl.textContent = total.toLocaleString();
    }

    pickupInput.addEventListener('change', calculateTotal);
    returnInput.addEventListener('change', calculateTotal);
    driverSelect.addEventListener('change', calculateTotal);

    paymentMethod.addEventListener('change', function () {
        if (this.value === 'cash') {
            cardFields.style.display = 'none';
            cardFields.querySelectorAll('input').forEach(input => input.required = false);
        } else {
            cardFields.style.display = 'block';
            cardFields.querySelectorAll('input').forEach(input => input.required = true);
        }
    });

    // Initial state
    paymentMethod.dispatchEvent(new Event('change'));
});
</script>
</body>
</html>
