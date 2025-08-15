<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <script src="https://cdn.tailwindcss.com"></script>
    <title>About Us - DriveMint</title>
    <style>
        .fade-in { opacity: 0; transform: translateY(20px); animation: fadeInUp 0.6s ease forwards; }
        @keyframes fadeInUp { to { opacity: 1; transform: translateY(0); } }
        .video-bg { position: absolute; top:0; left:0; width:100%; height:100%; object-fit:cover; z-index:-1; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

<!-- Navbar -->
<header id="navbar" class="fixed w-full bg-transparent transition-all duration-300 z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <a href="index.php" class="text-white font-extrabold text-2xl">DriveMint</a>
        <nav class="space-x-6 text-white hidden md:flex">
            <a href="index.php#home" class="hover:text-yellow-300">Home</a>
            <a href="about.php" class="text-yellow-300 font-semibold">About</a>
            <a href="index.php#features" class="hover:text-yellow-300">Features</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="logout.php" class="hover:text-red-400">Logout</a>
            <?php else: ?>
                <a href="login.php" class="hover:text-yellow-300">Login</a>
                <a href="register.php" class="hover:text-yellow-300">Register</a>
            <?php endif; ?>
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
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="logout.php" class="block px-6 py-3 hover:bg-red-100">Logout</a>
        <?php else: ?>
            <a href="login.php" class="block px-6 py-3 hover:bg-indigo-100">Login</a>
            <a href="register.php" class="block px-6 py-3 hover:bg-indigo-100">Register</a>
        <?php endif; ?>
    </nav>
</header>

<!-- Hero Section -->
<section class="relative h-screen flex items-center justify-center text-center text-white overflow-hidden">
    <video autoplay muted loop class="video-bg">
        <source src="assets/videos/132058-752303202_small.mp4" type="video/mp4">
    </video>
    <div class="absolute inset-0 bg-black bg-opacity-50"></div>
    <div class="relative z-10 max-w-3xl px-6 fade-in">
        <h1 class="text-5xl md:text-6xl font-extrabold mb-6">About DriveMint</h1>
        <p class="text-lg text-gray-200">
            DriveMint connects customers, car owners, and drivers into one seamless rental platform.  
            Our mission is to make car rentals fast, transparent, and hassle-free.
        </p>
    </div>
</section>

<!-- About Content -->
<section class="max-w-7xl mx-auto px-6 py-16 fade-in">
    <div class="grid md:grid-cols-3 gap-8">
        <div class="bg-white bg-opacity-10 backdrop-blur-md rounded-xl shadow-lg p-6 hover:scale-105 transition">
            <h3 class="text-xl font-semibold mb-4 text-yellow-300">Our Mission</h3>
            <p class="text-white">We aim to simplify transportation by providing a seamless platform for renting cars anytime, anywhere.</p>
        </div>
        <div class="bg-white bg-opacity-10 backdrop-blur-md rounded-xl shadow-lg p-6 hover:scale-105 transition">
            <h3 class="text-xl font-semibold mb-4 text-yellow-300">Our Vision</h3>
            <p class="text-white">To be the most trusted and widely used car rental network in the region.</p>
        </div>
        <div class="bg-white bg-opacity-10 backdrop-blur-md rounded-xl shadow-lg p-6 hover:scale-105 transition">
            <h3 class="text-xl font-semibold mb-4 text-yellow-300">Our Values</h3>
            <p class="text-white">Trust, transparency, and customer satisfaction are at the heart of everything we do.</p>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="bg-gray-900 py-20 px-6 fade-in">
    <div class="max-w-7xl mx-auto text-center">
        <h2 class="text-4xl font-extrabold mb-12 text-yellow-300">Meet Our Team</h2>
        <div class="grid md:grid-cols-3 gap-12">
            <div class="bg-white bg-opacity-10 backdrop-blur-md rounded-lg shadow-lg p-6 hover:scale-105 transition">
                <img src="uploads/team/member2.jpg" alt="Team Member" class="w-32 h-32 mx-auto rounded-full mb-4 object-cover">
                <h4 class="font-semibold text-white">Vihandu</h4>
                <p class="text-gray-300">Operations Manager</p>
            </div>
            <div class="bg-white bg-opacity-10 backdrop-blur-md rounded-lg shadow-lg p-6 hover:scale-105 transition">
                <img src="uploads/team/IMG_6125.jpg" alt="Team Member" class="w-32 h-32 mx-auto rounded-full mb-4 object-cover">
                <h4 class="font-semibold text-white">Vihanfu</h4>
                <p class="text-gray-300">Founder & CEO</p>
            </div>
            <div class="bg-white bg-opacity-10 backdrop-blur-md rounded-lg shadow-lg p-6 hover:scale-105 transition">
                <img src="uploads/team/member3.jpg" alt="Team Member" class="w-32 h-32 mx-auto rounded-full mb-4 object-cover">
                <h4 class="font-semibold text-white">Sheron</h4>
                <p class="text-gray-300">Tech Lead</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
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
