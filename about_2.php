<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>About Us - DriveMint</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .fade-in { opacity: 0; transform: translateY(20px); animation: fadeInUp 0.6s ease forwards; }
        @keyframes fadeInUp { to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

<!-- NAVBAR -->
<header id="navbar" class="fixed w-full bg-transparent transition-all duration-300 z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <a href="index.php" class="text-white font-extrabold text-2xl tracking-wide">🚗 DriveMint</a>
        <nav class="space-x-6 text-white hidden md:flex font-medium">
            <a href="index.php#home" class="hover:text-yellow-300 transition">Home</a>
            <a href="about.php" class="hover:text-yellow-300 transition">About</a>
            <a href="index.php#features" class="hover:text-yellow-300 transition">Features</a>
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
        <a href="index.php#home" class="block px-6 py-3 hover:bg-indigo-100">Home</a>
        <a href="about.php" class="block px-6 py-3 hover:bg-indigo-100">About</a>
        <a href="index.php#features" class="block px-6 py-3 hover:bg-indigo-100">Features</a>
        <a href="login.php" class="block px-6 py-3 hover:bg-indigo-100">Login</a>
        <a href="register.php" class="block px-6 py-3 hover:bg-indigo-100">Register</a>
    </nav>
</header>

<!-- HERO SECTION -->
<section class="relative h-96 flex items-center justify-center bg-indigo-800 text-white">
    <div class="absolute inset-0 bg-black bg-opacity-50"></div>
    <div class="relative z-10 text-center px-6 fade-in">
        <h1 class="text-5xl font-extrabold mb-4">About DriveMint</h1>
        <p class="max-w-2xl mx-auto text-lg text-gray-200">
            Your trusted partner for hassle-free car rentals and fleet management.
        </p>
    </div>
</section>

<!-- OUR STORY -->
<section class="max-w-7xl mx-auto px-6 py-16 fade-in">
    <h2 class="text-4xl font-extrabold mb-8 text-center text-indigo-700">Our Story</h2>
    <p class="text-lg leading-relaxed text-gray-700 max-w-4xl mx-auto text-center">
        Founded with a passion for connecting people to reliable transportation, 
        <span class="font-semibold">DriveMint</span> simplifies the car rental process for customers, 
        car owners, drivers, and admins alike. 
        We combine cutting-edge technology with a user-first approach to ensure 
        every journey is smooth, affordable, and stress-free.
    </p>
</section>

<!-- MISSION & VALUES -->
<section class="bg-gradient-to-r from-yellow-100 to-yellow-200 py-16 fade-in">
    <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-3 gap-10 text-center">
        <div class="p-6 bg-white rounded-xl shadow hover:shadow-lg transition">
            <h3 class="text-2xl font-bold mb-3">🎯 Our Mission</h3>
            <p>To make car rentals accessible, transparent, and enjoyable for everyone, everywhere.</p>
        </div>
        <div class="p-6 bg-white rounded-xl shadow hover:shadow-lg transition">
            <h3 class="text-2xl font-bold mb-3">🌍 Our Vision</h3>
            <p>To become the go-to platform for vehicle rentals and management worldwide.</p>
        </div>
        <div class="p-6 bg-white rounded-xl shadow hover:shadow-lg transition">
            <h3 class="text-2xl font-bold mb-3">💡 Our Values</h3>
            <p>Integrity, customer satisfaction, innovation, and environmental responsibility.</p>
        </div>
    </div>
</section>

<!-- TEAM -->
<section class="max-w-7xl mx-auto px-6 py-16 fade-in">
    <h2 class="text-4xl font-extrabold mb-12 text-center text-indigo-700">Meet the Team</h2>
    <div class="grid md:grid-cols-3 gap-8 text-center">
        <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition">
            <img src="assets/images/team1.jpg" alt="Dulshan" class="w-32 h-32 mx-auto rounded-full mb-4 object-cover border-4 border-yellow-400">
            <h3 class="text-xl font-semibold">Dulshan</h3>
            <p class="text-gray-500">Operations Manager</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition">
            <img src="assets/images/IMG_6125.jpg" alt="Vihandu" class="w-32 h-32 mx-auto rounded-full mb-4 object-cover border-4 border-yellow-400">
            <h3 class="text-xl font-semibold">Vihandu</h3>
            <p class="text-gray-500">Founder & CEO</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition">
            <img src="assets/images/image.png" alt="Sheron" class="w-32 h-32 mx-auto rounded-full mb-4 object-cover border-4 border-yellow-400">
            <h3 class="text-xl font-semibold">Anuhas</h3>
            <p class="text-gray-500">Lead Developer</p>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-black bg-opacity-50 text-center p-6 text-gray-300">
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
