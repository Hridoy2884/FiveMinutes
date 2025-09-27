<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? '5 Minutes' }}</title>
    @vite('resources/css/app.css')
    @livewireStyles
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

</head>
<body class="">
<div class="sticky top-0 z-50">
    <!-- Breaking News / Top Slogan Bar -->
    <div class="w-full bg-gradient-to-r from-pink-600 via-red-500 to-yellow-500 
                text-white text-sm sm:text-base font-medium py-2 overflow-hidden relative">
        <div id="slogan-container" class="flex items-center justify-center">
            <span id="slogan-text" class="animate-fadeIn"></span>
        </div>
    </div>

    <!-- Navbar Component -->
    @livewire('partials.navbar')

    <main>
        {{ $slot }}
    </main>
    
    <!-- Livewire Scripts -->
    @livewireScripts

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const slogans = [
            "🛒 Welcome to 5 Minutes – Shop Faster, Live Smarter!",
            "🚚 Fresh & Healthy Products – Delivered Daily!",
            "🔥 Great Deals, Best Prices – Only at 5 Minutes!",
            "🥗 Your Everyday Essentials in Just 5 Minutes!"
        ];

        let index = 0;
        const sloganText = document.getElementById("slogan-text");

        function showSlogan() {
            sloganText.textContent = slogans[index];
            sloganText.classList.remove("animate-fadeIn");
            void sloganText.offsetWidth; // restart animation
            sloganText.classList.add("animate-fadeIn");
            index = (index + 1) % slogans.length;
        }

        showSlogan();
        setInterval(showSlogan, 3000);
    });
</script>


</body>
<!-- Footer Component -->
    @livewire('partials.footer')

</html>
