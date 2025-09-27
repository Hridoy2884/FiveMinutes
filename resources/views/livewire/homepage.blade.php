<div class="min-h-screen bg-gray-50 flex flex-col items-center justify-start space-y-16">
  <section class="relative w-full h-screen bg-gray-50 flex flex-col md:flex-row items-center justify-center overflow-hidden px-6 md:px-16">

    <!-- Floating Shapes -->
    <div class="absolute top-10 left-10 w-12 h-12 md:w-20 md:h-20 bg-yellow-400 rounded-full animate-pulse opacity-50"></div>
    <div class="absolute top-32 right-10 md:right-20 w-12 h-12 md:w-16 md:h-16 bg-red-500 rounded-full animate-pulse opacity-50"></div>
    <div class="absolute bottom-20 left-1/4 md:left-1/3 w-12 h-12 md:w-16 md:h-16 bg-red-500 rounded-full animate-pulse opacity-50"></div>

    <!-- Hero Text -->

    <!-- Hero Text -->
<div class="z-20 max-w-xl text-left md:mr-16 mb-10 md:mb-0 animate-fade-in-left">
  <!-- Small top text -->
  <p class="text-red-500 font-medium text-xs sm:text-sm md:text-base uppercase mb-2 opacity-0 animate-fade-in-delay">
    Online Food Delivery
  </p>

  <!-- Headline with typing effect -->
  <h1 class="text-3xl sm:text-4xl md:text-6xl font-extrabold text-gray-900 leading-tight mb-4">
    <span class="typing-text text-red-500">Don’t Starve </span><span class="text-gray-900">Just Order</span>
  </h1>

  <!-- Paragraph -->
<p class="text-gray-500 mt-4 sm:mt-6 text-xs sm:text-sm md:text-base opacity-0 animate-fade-in-delay-2">
    Experience the best of convenience and quality with 5-Minutes — your one-stop destination for fresh products, daily deals, and unbeatable offers delivered right to your doorstep.
</p>


  <!-- Buttons -->
<div class="mt-6 flex flex-wrap gap-4 opacity-0 animate-fade-in-delay-3">
    @auth
        <!-- User is logged in, redirect to products page -->
        <a href="/products" 
           class="px-4 sm:px-6 py-2 sm:py-3 bg-red-500 text-white font-semibold rounded-lg shadow hover:bg-red-600 transition text-sm sm:text-base">
            Order Now
        </a>
    @else
        <!-- User is not logged in, redirect to login page -->
        <a href="{{ route('login') }}" 
           class="px-4 sm:px-6 py-2 sm:py-3 bg-red-500 text-white font-semibold rounded-lg shadow hover:bg-red-600 transition text-sm sm:text-base">
            Order Now
        </a>
    @endauth

    <!-- Know More Button (unchanged) -->
    <a href="#more" 
       class="relative px-4 sm:px-6 py-2 sm:py-3 text-red-500 font-semibold rounded-lg text-sm sm:text-base
              border-2 border-transparent bg-white hover:bg-red-50 transition overflow-hidden">
        Know more
        <!-- Animated RGB Border -->
        <span class="absolute inset-0 rounded-lg border-2 border-transparent animate-rgb-border pointer-events-none"></span>
    </a>
</div>


<style>
@keyframes rgbBorder {
  0% { border-color: rgb(255, 0, 0); }
  25% { border-color: rgb(255, 165, 0); }
  50% { border-color: rgb(0, 255, 0); }
  75% { border-color: rgb(0, 255, 255); }
  100% { border-color: rgb(255, 0, 0); }
}

.animate-rgb-border {
  border-width: 2px;
  border-style: solid;
  animation: rgbBorder 3s linear infinite;
}
</style>

</div>

<!-- Tailwind + Custom CSS Animations -->
<style>
/* Fade-in from left */
@keyframes fadeInLeft {
  0% { opacity: 0; transform: translateX(-30px); }
  100% { opacity: 1; transform: translateX(0); }
}

.animate-fade-in-left {
  animation: fadeInLeft 1s ease forwards;
}

/* Staggered fade-in for child elements */
.animate-fade-in-delay {
  animation: fadeInLeft 1s ease forwards;
  animation-delay: 0.3s;
}
.animate-fade-in-delay-2 {
  animation: fadeInLeft 1s ease forwards;
  animation-delay: 0.6s;
}
.animate-fade-in-delay-3 {
  animation: fadeInLeft 1s ease forwards;
  animation-delay: 0.9s;
}

/* Typing effect */
.typing-text {
  display: inline-block;
  overflow: hidden;
  white-space: nowrap;
  border-right: 3px solid #f9444b;
  animation: typing 2s steps(20) 1 forwards, blink 0.7s infinite;
}

@keyframes typing {
  from { width: 0; }
  to { width: 100%; }
}

@keyframes blink {
  0%, 50%, 100% { border-color: #f9444b; }
  25%, 75% { border-color: transparent; }
}
</style>

{{-- hero text end --}}

    <!-- Image Slider on Right -->
    <div id="image-slider" class="w-full sm:w-3/4 md:w-full max-w-lg h-64 sm:h-80 md:h-[500px] rounded-lg flex items-center justify-center overflow-hidden relative ">
        <img id="slider-image" src="{{ asset('images/Snack-PNG.png') }}" alt="Food Image" class="object-contain w-full h-full p-2 sm:p-4 transition-transform duration-700 ease-in-out" />
    </div>

<!-- Social Icons -->
<div class="fixed top-1/2 right-0 transform -translate-y-1/2 z-50">

  <!-- Desktop Icons -->
  <div class="flex flex-col gap-4 bg-red-500 rounded-l-2xl px-3 py-6 max-sm:hidden">
    <a href="https://twitter.com" target="_blank" class="text-white text-xl hover:text-gray-200 transition"><i class="fab fa-twitter"></i></a>
    <a href="https://facebook.com" target="_blank" class="text-white text-xl hover:text-gray-200 transition"><i class="fab fa-facebook-f"></i></a>
    <a href="https://instagram.com" target="_blank" class="text-white text-xl hover:text-gray-200 transition"><i class="fab fa-instagram"></i></a>
    <a href="https://youtube.com" target="_blank" class="text-white text-xl hover:text-gray-200 transition"><i class="fab fa-youtube"></i></a>
  </div>

  <!-- Mobile Disk -->
  <div class="hidden max-sm:flex items-center justify-center w-14 h-14 rounded-full bg-red-500 shadow-lg">
    <i class="fas fa-share-alt text-white text-2xl"></i>
  </div>
</div>



  </section>


 {{-- Include Livewire Component --}}
        <livewire:categories />









<!-- Tailwind + Scroll Animations -->
<style>
/* Hidden initially */
.scroll-animate {
  opacity: 0;
  transform: translateY(20px);
  transition: opacity 0.8s ease, transform 0.8s ease;
}

/* Class applied when in view */
.scroll-animate.in-view {
  opacity: 1;
  transform: translateY(0);
}
</style>

<!-- Intersection Observer Script -->
<script>
document.addEventListener('DOMContentLoaded', () => {
  const elements = document.querySelectorAll('.scroll-animate');

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if(entry.isIntersecting){
        entry.target.classList.add('in-view');
      }
    });
  }, { threshold: 0.2 });

  elements.forEach(el => observer.observe(el));
});
</script>




{{-- banner section --}}

<!-- Banner Section -->
<section id="banner" class="w-full py-16 bg-gray-100">
  <div class="max-w-7xl mx-auto px-6 md:px-16">
    <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 text-center mb-8">
      Latest Offers & Promotions
    </h2>

    <!-- Banner Slider -->
    <div class="relative w-full overflow-hidden rounded-2xl shadow-lg">
      <div id="banner-slider" class="flex transition-transform duration-700 ease-in-out">
        <!-- Banner 1 -->
        <div class="min-w-full">
          <img src="{{ asset('images/banner1.png') }}" alt="Banner 1" class="w-full h-64 md:h-96 object-cover rounded-2xl">
        </div>
        <!-- Banner 2 -->
        <div class="min-w-full">
          <img src="{{ asset('images/banner2.png') }}" alt="Banner 2" class="w-full h-64 md:h-96 object-cover rounded-2xl">
        </div>
        <!-- Banner 3 -->
        <div class="min-w-full">
          <img src="{{ asset('images/banner3.png') }}" alt="Banner 3" class="w-full h-64 md:h-96 object-cover rounded-2xl">
        </div>
      </div>

      <!-- Slider Controls -->
      <button id="prevBanner" class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-white p-2 rounded-full shadow hover:bg-gray-100 transition">
        <i class="fas fa-chevron-left text-gray-800"></i>
      </button>
      <button id="nextBanner" class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-white p-2 rounded-full shadow hover:bg-gray-100 transition">
        <i class="fas fa-chevron-right text-gray-800"></i>
      </button>
    </div>
  </div>
</section>

<!-- Banner Slider Script -->
<script>
document.addEventListener('DOMContentLoaded', () => {
  const slider = document.getElementById('banner-slider');
  const slides = slider.children;
  const total = slides.length;
  let current = 0;

  function showSlide(index) {
    slider.style.transform = `translateX(-${index * 100}%)`;
  }

  document.getElementById('prevBanner').addEventListener('click', () => {
    current = (current - 1 + total) % total;
    showSlide(current);
  });

  document.getElementById('nextBanner').addEventListener('click', () => {
    current = (current + 1) % total;
    showSlide(current);
  });

  // Auto slide every 5s
  setInterval(() => {
    current = (current + 1) % total;
    showSlide(current);
  }, 5000);
});
</script>





{{-- banner section end --}}

{{-- why choose us section --}}

<!-- Stay Connected Section -->
<section id="stay-connected" class="w-full py-20 bg-gray-50">
  <div class="max-w-7xl mx-auto px-6 md:px-16 text-center">
    <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-6 scroll-up">
      Stay Connected
    </h2>
    <p class="text-gray-500 mb-12 scroll-down">
      Follow us on social media to get the latest updates, offers, and news.
    </p>

    <div class="flex justify-center flex-wrap gap-6 scroll-up">
      <!-- X / Twitter -->
      <a href="https://twitter.com" target="_blank" class="text-blue-400 text-3xl hover:text-blue-500 transition transform hover:scale-110">
        <i class="fab fa-twitter"></i>
      </a>
      <!-- Instagram -->
      <a href="https://instagram.com" target="_blank" class="text-pink-500 text-3xl hover:text-pink-600 transition transform hover:scale-110">
        <i class="fab fa-instagram"></i>
      </a>
      <!-- Facebook -->
      <a href="https://facebook.com" target="_blank" class="text-blue-600 text-3xl hover:text-blue-700 transition transform hover:scale-110">
        <i class="fab fa-facebook-f"></i>
      </a>
      <!-- YouTube -->
      <a href="https://youtube.com" target="_blank" class="text-red-600 text-3xl hover:text-red-700 transition transform hover:scale-110">
        <i class="fab fa-youtube"></i>
      </a>
      <!-- LinkedIn -->
      <a href="https://linkedin.com" target="_blank" class="text-blue-700 text-3xl hover:text-blue-800 transition transform hover:scale-110">
        <i class="fab fa-linkedin-in"></i>
      </a>
      <!-- TikTok -->
      <a href="https://www.tiktok.com" target="_blank" class="text-black text-3xl hover:text-gray-800 transition transform hover:scale-110">
        <i class="fab fa-tiktok"></i>
      </a>
    </div>
  </div>
</section>

<!-- Scroll Animations -->
<style>
.scroll-up, .scroll-down {
  opacity: 0;
  transform: translateY(20px);
  transition: opacity 0.8s ease, transform 0.8s ease;
}
.scroll-down {
  transform: translateY(-20px);
}
.scroll-up.in-view, .scroll-down.in-view {
  opacity: 1;
  transform: translateY(0);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const elements = document.querySelectorAll('.scroll-up, .scroll-down');
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if(entry.isIntersecting){
        entry.target.classList.add('in-view');
      }
    });
  }, { threshold: 0.2 });
  elements.forEach(el => observer.observe(el));
});
</script>


<!-- Why Choose Us Section end -->

</div>



<!-- Slider Script -->
<script>
  const images = [
      "{{ asset('images/Snack-PNG.png') }}",
      "{{ asset('images/Snack-PNG-Transparent.png') }}",
      "{{ asset('images/Snack-PNG-Free-Download.png') }}"
  ];
  
  let current = 0;
  const sliderImage = document.getElementById('slider-image');

  function slideImages() {
      current = (current + 1) % images.length;
      sliderImage.src = images[current];
  }

  setInterval(slideImages, 3000); // Change every 3 seconds
</script>



