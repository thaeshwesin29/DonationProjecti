<section x-data="fadeCarousel()" x-init="startAutoSlide()" @mouseenter="pauseAutoSlide()" @mouseleave="startAutoSlide()"
  class="relative min-h-[600px] pt-32 pb-20 px-4 sm:px-6 lg:px-8 flex items-center justify-center select-none overflow-hidden">

  <!-- Background Images -->
  <template x-for="(img, index) in images" :key="index">
    <div @click="next(true)"
      class="absolute inset-0 bg-center bg-cover cursor-pointer transition-opacity duration-1000"
      :class="{ 'opacity-100': currentIndex === index, 'opacity-0': currentIndex !== index }"
      :style="`background-image: url('${img}')`" role="img" tabindex="0"
      @keydown.enter.prevent="next(true)" @keydown.space.prevent="next(true)">
    </div>
  </template>

  <!-- Overlay Content -->
  <div class="relative z-10 text-white text-center max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pointer-events-none">
    <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold mb-6 drop-shadow-lg leading-tight">
      Help Us Make a Difference
    </h1>
    <p class="text-lg sm:text-xl text-teal-100 mb-8 drop-shadow-lg max-w-3xl mx-auto">
      Join our mission to create positive change through compassionate giving. Every donation counts.
    </p>
    <div class="flex flex-wrap justify-center gap-4 pointer-events-auto">
      <button @click="authModalOpen = true; activeForm = 'register'"
        class="bg-teal-600 px-6 sm:px-8 py-3 rounded-full text-lg hover:bg-teal-700 transition">
        Donate Now
      </button>
      <a href="#campaigns"
        class="border-2 border-white px-6 sm:px-8 py-3 rounded-full text-lg hover:bg-white hover:text-teal-600 transition">
        Watch Video
      </a>
    </div>
  </div>

  <!-- Left Arrow -->
  <button @click="prev(true)"
    class="absolute left-2 sm:left-4 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-40 hover:bg-opacity-70 text-white rounded-full p-2 sm:p-3 focus:outline-none z-20"
    aria-label="Previous Slide" title="Previous Slide">
    <svg class="w-5 sm:w-6 h-5 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
    </svg>
  </button>

  <!-- Right Arrow -->
  <button @click="next(true)"
    class="absolute right-2 sm:right-4 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-40 hover:bg-opacity-70 text-white rounded-full p-2 sm:p-3 focus:outline-none z-20"
    aria-label="Next Slide" title="Next Slide">
    <svg class="w-5 sm:w-6 h-5 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
    </svg>
  </button>
</section>

<script>
    function fadeCarousel() {
      return {
        images: [
          'https://images.unsplash.com/photo-1725203653086-b774ec111109?q=80&w=1925&auto=format&fit=crop',
          'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1920&q=80',
          'https://images.unsplash.com/photo-1465101046530-73398c7f28ca?auto=format&fit=crop&w=1920&q=80'
        ],
        currentIndex: 0,
        interval: null,

        startAutoSlide() {
          this.clearInterval();
          this.interval = setInterval(() => {
            this.next(false);
          }, 4000);
        },

        pauseAutoSlide() {
          this.clearInterval();
        },

        clearInterval() {
          if (this.interval) {
            clearInterval(this.interval);
            this.interval = null;
          }
        },

        next(manual = false) {
          this.currentIndex = (this.currentIndex + 1) % this.images.length;
          if (manual) this.restartAutoSlide();
        },

        prev(manual = false) {
          this.currentIndex = (this.currentIndex - 1 + this.images.length) % this.images.length;
          if (manual) this.restartAutoSlide();
        },

        restartAutoSlide() {
          this.clearInterval();
          this.startAutoSlide();
        }
      }
    }
  </script>
