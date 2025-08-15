<?php
session_start();
require 'includes/config.php'; // provides $pdo

// Fetch cars from DB
try {
    $stmt = $pdo->query("SELECT * FROM cars ORDER BY created_at DESC");
    $cars = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $cars = [];
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>DriveMint - Car Rental Management System</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
    .fade-in { opacity: 0; transform: translateY(20px); animation: fadeInUp 0.6s ease forwards; }
    @keyframes fadeInUp { to { opacity: 1; transform: translateY(0); } }
    .video-bg { position: absolute; top:0; left:0; width:100%; height:100%; object-fit:cover; z-index:-1; }
</style>
</head>
<body class="bg-gray-50 text-gray-800">

<!-- NAVBAR -->
<header id="navbar" class="fixed w-full bg-transparent transition-all duration-300 z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <a href="#" class="text-white font-extrabold text-2xl tracking-wide">🚗 DriveMint</a>
        <nav class="space-x-6 text-white hidden md:flex font-medium">
            <a href="#home" class="hover:text-yellow-300 transition">Home</a>
            <a href="about_2.php" class="hover:text-yellow-300 transition">About</a>
            <a href="#features" class="hover:text-yellow-300 transition">Features</a>
            <a href="login.php" class="hover:text-yellow-300 transition">Login</a>
            <a href="register.php" class="hover:text-yellow-300 transition">Register</a>
        </nav>
        <button id="nav-toggle" class="md:hidden text-white focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                 <path d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>
    <nav id="mobile-menu" class="hidden md:hidden bg-white shadow-lg">
        <a href="#home" class="block px-6 py-3 hover:bg-indigo-100">Home</a>
        <a href="about_2.php" class="block px-6 py-3 hover:bg-indigo-100">About</a>
        <a href="#features" class="block px-6 py-3 hover:bg-indigo-100">Features</a>
        <a href="login.php" class="block px-6 py-3 hover:bg-indigo-100">Login</a>
        <a href="register.php" class="block px-6 py-3 hover:bg-indigo-100">Register</a>
    </nav>
</header>

<!-- HERO SECTION -->
<section id="home" class="relative h-screen flex items-center justify-center text-center text-white overflow-hidden">
    <video autoplay muted loop class="video-bg">
        <source src="assets/videos/132058-752303202_small.mp4" type="video/mp4">
    </video>
    <div class="absolute inset-0 bg-black bg-opacity-50"></div>
    <div class="relative z-10 max-w-3xl px-6 fade-in">
        <h1 class="text-5xl md:text-6xl font-extrabold mb-6 drop-shadow-lg">
            Rent Your Perfect Car, Anytime, Anywhere
        </h1>
        <p class="text-lg text-gray-200 mb-8">
            Easy and reliable car rentals for customers, with full management tools for owners and admins.
        </p>
        <a href="register.php" class="bg-gradient-to-r from-yellow-400 to-orange-400 text-black font-bold px-8 py-3 rounded-lg shadow-lg hover:from-yellow-300 hover:to-orange-300 transition">
            🚀 Get Started
        </a>
    </div>
</section>

<!-- BROWSE CARS -->
<section id="browse" class="max-w-7xl mx-auto px-6 py-16 fade-in">
    <h2 class="text-4xl font-extrabold text-center mb-12">Browse Available Cars</h2>
    <?php if ($cars): ?>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php foreach ($cars as $car): ?>
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:scale-105 transform transition-all duration-300 border border-gray-200">
                    <img src="<?= htmlspecialchars($car['image_path'] ?: 'uploads/cars/default_car.jpg') ?>" 
                         alt="<?= htmlspecialchars($car['car_name']) ?>" 
                         class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-xl font-semibold"><?= htmlspecialchars($car['car_name']) ?></h3>
                        <p class="text-gray-500"><?= htmlspecialchars($car['brand']) ?> - <?= htmlspecialchars($car['model']) ?></p>
                        <p class="mt-2 font-bold text-green-600">Rs <?= number_format($car['price_per_day'], 2) ?>/day</p>
                        <a href="dashboards/book.php?car_id=<?= $car['car_id'] ?>" 
                           class="mt-4 inline-block bg-gradient-to-r from-yellow-400 to-orange-400 text-black px-4 py-2 rounded hover:from-yellow-300 hover:to-orange-300 transition font-semibold">
                            Book Now
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-center text-gray-500">No cars available at the moment.</p>
    <?php endif; ?>
</section>

<!-- FEATURES -->
<section id="features" class="bg-gradient-to-r from-yellow-100 to-yellow-200 py-20 px-6 fade-in">
    <div class="max-w-7xl mx-auto text-center">
        <h2 class="text-4xl font-extrabold mb-12 text-indigo-700">Why Choose DriveMint?</h2>
        <div class="grid md:grid-cols-3 gap-12 max-w-5xl mx-auto text-left">
            <div class="p-6 bg-white rounded-xl shadow-md hover:shadow-lg transition">
                <h3 class="text-2xl font-semibold mb-4">⚡ Easy Booking</h3>
                <p>Search and book vehicles quickly with an intuitive interface designed for all users.</p>
            </div>
            <div class="p-6 bg-white rounded-xl shadow-md hover:shadow-lg transition">
                <h3 class="text-2xl font-semibold mb-4">📊 Role-Based Dashboards</h3>
                <p>Dedicated dashboards for customers, car owners, drivers, and admins for streamlined management.</p>
            </div>
            <div class="p-6 bg-white rounded-xl shadow-md hover:shadow-lg transition">
                <h3 class="text-2xl font-semibold mb-4">🔒 Secure Payments</h3>
                <p>Handle payments securely online with an integrated payment or mock system.</p>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section id="contact" class="max-w-7xl mx-auto px-6 py-20 fade-in">
    <h2 class="text-4xl font-extrabold text-center mb-12">Contact Us</h2>
    <form class="max-w-xl mx-auto bg-white rounded-2xl shadow-lg p-8 space-y-6 border border-gray-200"
          method="POST" action="contact_submit.php">
        
        <div class="text-center mb-6">
            <h3 class="text-2xl font-bold text-indigo-700">Get in Touch</h3>
            <p class="text-gray-500">We usually respond within 24 hours.</p>
        </div>

        <div>
            <label for="name" class="block font-semibold mb-1">Your Name</label>
            <input type="text" id="name" name="name" required
                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
        </div>

        <div>
            <label for="email" class="block font-semibold mb-1">Your Email</label>
            <input type="email" id="email" name="email" required
                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
        </div>

        <div>
            <label for="subject" class="block font-semibold mb-1">Subject</label>
            <input type="text" id="subject" name="subject"
                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
        </div>

        <div>
            <label for="message" class="block font-semibold mb-1">Message</label>
            <textarea id="message" name="message" rows="5" required
                      class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
        </div>

        <button type="submit" 
                class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold py-3 rounded-lg shadow-lg hover:from-purple-600 hover:to-indigo-600 transition-all duration-300">
            ✉ Send Message
        </button>
    </form>
</section>

<!-- FOOTER -->
<footer class="bg-black bg-opacity-70 text-center p-6 text-gray-300 mt-10">
    &copy; <?= date('Y') ?> DriveMint. All rights reserved.
</footer>

<script>
    // Navbar scroll effect
    window.addEventListener("scroll", () => {
        const navbar = document.getElementById("navbar");
        if (window.scrollY > 50) {
            navbar.classList.remove("bg-transparent");
            navbar.classList.add("bg-black", "bg-opacity-80", "shadow-md");
        } else {
            navbar.classList.add("bg-transparent");
            navbar.classList.remove("bg-black", "bg-opacity-80", "shadow-md");
        }
    });

    // Mobile menu toggle
    document.getElementById('nav-toggle').addEventListener('click', () => {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });

    // Fade-in animation delay
    document.addEventListener("DOMContentLoaded", () => {
        document.querySelectorAll('.fade-in').forEach((el, i) => {
            el.style.animationDelay = `${i * 0.2}s`;
        });
    });
</script>

</body>
</html>
