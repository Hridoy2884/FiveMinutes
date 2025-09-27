<!-- Navbar -->
<header class="sticky top-0 z-50 bg-white shadow-md">
  <nav class="max-w-7xl mx-auto flex items-center justify-between px-6 py-4">

    <!-- Brand -->
    <a href="{{ route('homepage') }}" class="text-3xl font-extrabold tracking-tight text-[#f9444b]">
      5-Minutes
    </a>

    <!-- Desktop Menu -->
    <div class="hidden md:flex items-center gap-6">

      <a href="{{ route('homepage') }}" class="text-gray-800 hover:text-[#f9444b] font-medium">Home</a>
      <a href="/products" class="text-gray-800 hover:text-[#f9444b] font-medium">Products</a>
      <a href="/offers" class="text-gray-800 hover:text-[#f9444b] font-medium">Offers</a>
      <a href="/contact" class="text-gray-800 hover:text-[#f9444b] font-medium">Lottery</a>

      <!-- Cart Icon -->
      {{-- <a href="{{ route('cart') }}" class="relative flex items-center text-gray-800 hover:text-[#f9444b]">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.6 8H19m-7-8V6a2 2 0 1 1 4 0v7" />
        </svg>
        <span class="absolute -top-2 -right-2 text-white text-xs font-bold rounded-full px-1.5 bg-[#f9444b]">
          {{ \App\Models\Cart::where('user_id', auth()->id() ?? 0)->count() }}
        </span>
      </a> --}}

      <!-- Login Icon -->
<!-- Login / User Dropdown -->
<div x-data="{ open: false }" class="relative">
    @auth
        @php
            // Get first name or first letter as short name
            $userName = auth()->user()->name;
            $shortName = explode(' ', $userName)[0]; // first word of name
        @endphp
        <button @click="open = !open" class="px-3 py-1 bg-[#f9444b] text-white rounded-full font-semibold hover:bg-[#d33438]">
            {{ $shortName }}
        </button>
        <div x-show="open" @click.outside="open = false"
            class="absolute right-0 mt-2 w-40 bg-white border rounded-lg shadow-lg py-2 z-50">
            <a href="{{ route('profile') }}" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">Profile</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2 text-gray-800 hover:bg-gray-100">Logout</button>
            </form>
        </div>
    @else
        <button @click="open = !open" class="text-gray-800 hover:text-[#f9444b]">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M5.121 17.804A4 4 0 0112 15a4 4 0 016.879 2.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
        </button>
        <div x-show="open" @click.outside="open = false"
            class="absolute right-0 mt-2 w-40 bg-white border rounded-lg shadow-lg py-2 z-50">
            <a href="{{ route('login') }}" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">Log in</a>
            @if(Route::has('register'))
                <a href="{{ route('register') }}" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">Register</a>
            @endif
        </div>
    @endauth
</div>


    </div>

    <!-- Mobile Menu Button -->
    <button id="menu-btn" class="md:hidden text-gray-800 hover:text-[#f9444b] focus:outline-none">
      <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
      </svg>
    </button>

  </nav>

  <!-- Mobile Overlay -->
  <div id="overlay" class="fixed inset-0 bg-black bg-opacity-40 hidden z-40"></div>

  <!-- Mobile Slide Menu -->
  <div id="mobile-menu"
    class="fixed top-0 right-0 h-full w-64 bg-[#f9444b] text-white shadow-lg transform translate-x-full transition-transform duration-300 ease-in-out z-50">
    <div class="flex justify-between items-center p-4 border-b border-white/20">
      <h2 class="text-xl font-bold">Menu</h2>
      <button id="close-btn" class="text-white text-2xl">&times;</button>
    </div>
    <div class="flex flex-col gap-6 p-6">
      <a href="{{ route('homepage') }}" class="hover:underline">Home</a>
      <a href="/products" class="hover:underline">Products</a>
      <a href="/offers" class="hover:underline">Offers</a>
      <a href="/contact" class="hover:underline">Lottery</a>

      {{-- cart --}}
      {{-- <a href="{{ route('cart') }}" class="hover:underline">Cart ({{ \App\Models\Cart::where('user_id', auth()->id() ?? 0)->count() }})</a> --}}

      @auth
        <a href="{{ route('profile') }}" class="px-4 py-2 bg-white text-[#f9444b] rounded-lg text-center font-semibold">Profile</a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="w-full px-4 py-2 bg-white text-[#f9444b] rounded-lg font-semibold">Logout</button>
        </form>
      @else
        <a href="{{ route('login') }}" class="px-4 py-2 bg-white text-[#f9444b] rounded-lg text-center font-semibold">Log in</a>
        @if(Route::has('register'))
          <a href="{{ route('register') }}" class="px-4 py-2 bg-white text-[#f9444b] rounded-lg text-center font-semibold">Register</a>
        @endif
      @endauth
    </div>
  </div>
</header>

<!-- JS for Mobile Toggle -->
<script>
  const menuBtn = document.getElementById("menu-btn");
  const closeBtn = document.getElementById("close-btn");
  const mobileMenu = document.getElementById("mobile-menu");
  const overlay = document.getElementById("overlay");

  const openMenu = () => {
    mobileMenu.classList.remove("translate-x-full");
    mobileMenu.classList.add("translate-x-0");
    overlay.classList.remove("hidden");
  };

  const closeMenu = () => {
    mobileMenu.classList.add("translate-x-full");
    mobileMenu.classList.remove("translate-x-0");
    overlay.classList.add("hidden");
  };

  menuBtn.addEventListener("click", openMenu);
  closeBtn.addEventListener("click", closeMenu);
  overlay.addEventListener("click", closeMenu);
</script>

<!-- Alpine.js for login dropdown -->
<script src="//unpkg.com/alpinejs" defer></script>
