<!-- resources/views/welcome.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abrigo - Ride Your Dream Bike</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        .fade-in { animation: fadeIn 1s ease-in-out; }
        .slide-up { animation: slideUp 0.8s ease-out; }
        .hover-scale { transition: 0.3s; }
        .hover-scale:hover { transform: translateY(-5px) scale(1.03); }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { transform: translateY(40px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    </style>
</head>
<body class="bg-white text-gray-800">

<!-- Header -->
<header class="flex items-center justify-between px-4 sm:px-10 lg:px-20 py-4 shadow-sm sticky top-0 bg-white z-50">
    <div class="text-xl sm:text-2xl font-bold text-green-500">ABRIGO</div>

    <nav class="hidden md:flex space-x-8 text-sm font-medium">
        <a href="#" class="hover:text-green-500">Home</a>
        <a href="#" class="hover:text-green-500">Shop</a>
        <a href="#" class="hover:text-green-500">Categories</a>
        <a href="#" class="hover:text-green-500">About</a>
        <a href="#" class="hover:text-green-500">Contact</a>
    </nav>

    <div class="flex items-center space-x-4 text-gray-600 text-sm">
        <i class="fa fa-search cursor-pointer hover:text-green-500 hidden sm:block"></i>
        <i class="fa fa-shopping-cart cursor-pointer hover:text-green-500"></i>
        <i class="fa fa-user cursor-pointer hover:text-green-500 hidden sm:block"></i>
        <button id="menuBtn" class="md:hidden text-xl">
            <i class="fa fa-bars"></i>
        </button>
    </div>
</header>

<!-- Mobile Menu -->
<div id="mobileMenu" class="hidden md:hidden px-4 pb-4 shadow-sm bg-white text-sm font-medium">
    <a href="#" class="block py-2">Home</a>
    <a href="#" class="block py-2">Shop</a>
    <a href="#" class="block py-2">Categories</a>
    <a href="#" class="block py-2">About</a>
    <a href="#" class="block py-2">Contact</a>
</div>

<script>
    document.getElementById('menuBtn').onclick = () => {
        document.getElementById('mobileMenu').classList.toggle('hidden');
    }
</script>

<!-- Hero Section -->
<section class="grid grid-cols-1 md:grid-cols-2 gap-10 px-4 sm:px-10 lg:px-20 py-10 lg:py-16 items-center">
    <div class="slide-up text-center md:text-left">
        <span class="text-xs bg-green-100 text-green-600 px-3 py-1 rounded-full">Spring Sale - Up to 40% Off</span>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold mt-6 leading-tight">Ride Your <span class="text-green-500">Dream</span><br>Bike Today</h1>
        <p class="text-gray-500 mt-4">Discover premium bicycles engineered for performance, comfort, and style.</p>
        <div class="mt-6 flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
            <button class="bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600">Shop Now</button>
            <button class="border px-6 py-3 rounded-lg hover:bg-gray-100">View Collection</button>
        </div>
    </div>
    <div class="fade-in">
        <img src="https://images.unsplash.com/photo-1485965120184-e220f721d03e" class="rounded-xl shadow-lg w-full" />
    </div>
</section>

<!-- Featured Products -->
<section class="px-4 sm:px-10 lg:px-20 py-10">
    <h2 class="text-2xl font-bold text-center">Featured Bicycles</h2>
    <p class="text-center text-gray-400 mb-10">Handpicked selection of our best‑selling bikes</p>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="border rounded-xl p-4 hover-scale">
            <img src="{{ asset('road_bike.jpg') }}" class="rounded-lg mb-3 w-full h-40 object-cover" />
            <h3 class="font-semibold">Carbon Pro X</h3>
        </div>
        <div class="border rounded-xl p-4 hover-scale">
            <img src="{{ asset('bicycle.jpg') }}" class="rounded-lg mb-3 w-full h-40 object-cover" />
            <h3 class="font-semibold">Speed Master Road</h3>
        </div>
        <div class="border rounded-xl p-4 hover-scale">
            <img src="{{ asset('electric_bike.webp') }}" class="rounded-lg mb-3 w-full h-40 object-cover" />
            <h3 class="font-semibold">E‑Bike Ultra</h3>
        </div>
        <div class="border rounded-xl p-4 hover-scale">
            <img src="{{ asset('kids_bicycle.jpg') }}" class="rounded-lg mb-3 w-full h-40 object-cover" />
            <h3 class="font-semibold">Kids Adventure</h3>
        </div>
    </div>
</section>

<!-- Shop by Category -->
<section class="px-4 sm:px-10 lg:px-20 py-16 bg-gray-50 text-center">
    <h2 class="text-2xl font-bold">Shop by Category</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-10">
        <div class="relative rounded-xl overflow-hidden hover-scale">
            <img src="{{ asset('road_bike.jpg') }}" class="w-full h-48 object-cover" />
            <div class="absolute inset-0 bg-black/30 flex items-end p-4 text-white font-semibold">Road Bikes</div>
        </div>
        <div class="relative rounded-xl overflow-hidden hover-scale">
            <img src="{{ asset('electric_bike.webp') }}" class="w-full h-48 object-cover" />
            <div class="absolute inset-0 bg-black/30 flex items-end p-4 text-white font-semibold">Electric Bikes</div>
        </div>
        <div class="relative rounded-xl overflow-hidden hover-scale">
            <img src="{{ asset('kids_bicycle.jpg') }}" class="w-full h-48 object-cover" />
            <div class="absolute inset-0 bg-black/30 flex items-end p-4 text-white font-semibold">Kids Bikes</div>
        </div>
    </div>
</section>

<!-- Promo Banner -->
<section class="bg-green-500 text-white text-center py-16">
    <h2 class="text-3xl font-bold">Limited Time Offer</h2>
    <p class="mt-2">Get 40% Off on Electric Bikes</p>
</section>

<!-- Testimonials -->
<section class="px-4 sm:px-10 lg:px-20 py-16 bg-gray-50 text-center fade-in">
    <h2 class="text-2xl font-bold">What Our Customers Say</h2>
    <p class="text-gray-400 mt-2">Real experiences from happy riders</p>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-10 text-sm">
        <div class="bg-white p-6 rounded-xl shadow-sm hover-scale">
            <p>"Absolutely love the build quality. The ride feels incredibly smooth and premium."</p>
            <div class="mt-3 font-semibold text-green-500">Rahul Mehta</div>
            <div class="text-xs text-gray-400">Verified Buyer</div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm hover-scale">
            <p>"Fast delivery, excellent packaging, and the bike exceeded my expectations."</p>
            <div class="mt-3 font-semibold text-green-500">Neha Sharma</div>
            <div class="text-xs text-gray-400">Verified Buyer</div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm hover-scale">
            <p>"Best value for money. Customer support was very helpful and responsive."</p>
            <div class="mt-3 font-semibold text-green-500">Amit Patel</div>
            <div class="text-xs text-gray-400">Verified Buyer</div>
        </div>
    </div>
</section>

<!-- Map Section (WORKING) -->
<section class="px-4 sm:px-10 lg:px-20 py-16 text-center">
    <h2 class="text-2xl font-bold mb-6">Visit Our Store</h2>
    <div class="max-w-4xl mx-auto">
        <iframe src="https://maps.google.com/maps?q=Abrigo%20Bicycles%20And%20Toys&t=&z=13&ie=UTF8&iwloc=&output=embed"
                class="w-full h-72 sm:h-80 rounded-xl shadow-md border-0"
                loading="lazy"></iframe>
    </div>
</section>

<!-- Footer -->
<footer class="bg-gray-500 text-black px-4 sm:px-10 lg:px-20 py-10 text-sm text-center">
    <div class="flex justify-center space-x-6 text-2xl mb-4">
        <a href="https://wa.me/917820004747" target="_blank">
            <i class="fab fa-whatsapp cursor-pointer hover:text-green-600"></i>
        </a>
        <a href="https://www.instagram.com/abrigobicycles_" target="_blank">
            <i class="fab fa-instagram cursor-pointer hover:text-pink-600"></i>
        </a>
        <a href="https://www.facebook.com/profile.php?id=61571155970074" target="_blank">
            <i class="fab fa-facebook cursor-pointer hover:text-blue-600"></i>
        </a>
    </div>
    <div>Made Using Laravel</div>
    <div>© 2026 Abrigo. All rights reserved.</div>
</footer>

</body>
</html>
