<template>
  <!-- Hero Section - Full Screen -->
  <div class="h-screen bg-gradient-to-br from-slate-50 via-primary-50 to-secondary-50 flex flex-col relative overflow-hidden">
    <!-- Animated Background Bubbles -->
    <div class="absolute inset-0 z-0">
      <div class="bubble bubble-1"></div>
      <div class="bubble bubble-2"></div>
      <div class="bubble bubble-3"></div>
      <div class="bubble bubble-4"></div>
      <div class="bubble bubble-5"></div>
      <div class="bubble bubble-6"></div>
    </div>
    <!-- Navigation -->
    <nav class="container mx-auto px-6 py-4 relative z-10">
      <div class="flex justify-between items-center">
        <div class="flex items-center space-x-2">
          <div class="w-10 h-10 bg-gradient-to-r from-primary-500 to-secondary-300 rounded-lg flex items-center justify-center shadow-lg">
            <span class="text-white font-bold text-xl">✨</span>
          </div>
          <span class="text-2xl font-bold text-primary-500">SavaClean</span>
        </div>
        <div class="space-x-4">
          <Link :href="route('login')" class="text-slate-600 hover:text-primary-500 font-medium transition-colors">Login</Link>
          <Link :href="route('register')" class="px-6 py-2 bg-gradient-to-r from-primary-500 to-secondary-300 text-white rounded-lg hover:shadow-lg transition-all">
            Sign Up
          </Link>
        </div>
      </div>
    </nav>

    <!-- Hero Content - Centered -->
    <div class="flex-1 flex items-center justify-center relative z-10">
      <div class="container mx-auto px-6">
        <div class="text-center max-w-4xl mx-auto">
          <h1 class="text-6xl font-bold text-primary-500 mb-6 animate-fade-in">
            Your Home Deserves 
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-500 to-secondary-300">
              Professional Care
            </span>
          </h1>
          <p class="text-xl text-slate-600 mb-8 max-w-2xl mx-auto leading-relaxed">
            Book trusted cleaning professionals for your apartment. Sparkling clean results, every time. 
            Schedule your service in just a few clicks.
          </p>
          
          <!-- CTA Buttons -->
          <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
            <button class="px-8 py-4 bg-gradient-to-r from-primary-500 to-secondary-300 text-white rounded-xl font-semibold hover:scale-105 transform transition-all duration-200 shadow-lg hover:shadow-xl">
              Book Cleaning Now
            </button>
            <button class="px-8 py-4 border-2 border-secondary-300 text-primary-500 rounded-xl font-semibold hover:bg-secondary-50 transition-all duration-200">
              View Our Services
            </button>
          </div>

          <!-- Trust Indicators -->
          <div class="flex flex-wrap justify-center items-center gap-8 text-slate-500">
            <div class="flex items-center space-x-2">
              <span class="text-secondary-300">✓</span>
              <span>Licensed & Insured</span>
            </div>
            <div class="flex items-center space-x-2">
              <span class="text-secondary-300">✓</span>
              <span>Background Checked</span>
            </div>
            <div class="flex items-center space-x-2">
              <span class="text-secondary-300">✓</span>
              <span>Same Day Service</span>
            </div>
            <div class="flex items-center space-x-2">
              <span class="text-secondary-300">✓</span>
              <span>100% Satisfaction</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

    <!-- Features Section -->
    <div class="container mx-auto px-6 py-16">
      <div class="text-center mb-12">
        <h2 class="text-4xl font-bold text-primary-500 mb-4">Why Choose SavaClean?</h2>
        <p class="text-xl text-slate-600 max-w-2xl mx-auto">Professional cleaning services designed specifically for your apartment lifestyle</p>
      </div>
      
      <div class="grid lg:grid-cols-2 gap-12 items-center">
        <!-- Left side: Features -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-1 gap-6">
          <!-- Feature 1 -->
          <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-shadow border border-white/20">
            <div class="flex items-center gap-4">
              <div class="w-12 h-12 bg-gradient-to-br from-blue-100 to-cyan-50 rounded-xl flex items-center justify-center flex-shrink-0">
                <span class="text-2xl">🏠</span>
              </div>
              <div>
                <h3 class="text-lg font-bold text-primary-500 mb-2">Apartment Specialists</h3>
                <p class="text-slate-600 text-sm">
                  Our team specializes in apartment cleaning, knowing exactly what your space needs.
                </p>
              </div>
            </div>
          </div>

          <!-- Feature 2 -->
          <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-shadow border border-white/20">
            <div class="flex items-center gap-4">
              <div class="w-12 h-12 bg-gradient-to-br from-cyan-100 to-blue-50 rounded-xl flex items-center justify-center flex-shrink-0">
                <span class="text-2xl">📱</span>
              </div>
              <div>
                <h3 class="text-lg font-bold text-primary-500 mb-2">Easy Booking</h3>
                <p class="text-slate-600 text-sm">
                  Schedule your cleaning service in minutes. Choose your date, time, and needs.
                </p>
              </div>
            </div>
          </div>

          <!-- Feature 3 -->
          <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg hover:shadow-xl transition-shadow border border-white/20">
            <div class="flex items-center gap-4">
              <div class="w-12 h-12 bg-gradient-to-br from-blue-100 to-cyan-50 rounded-xl flex items-center justify-center flex-shrink-0">
                <span class="text-2xl">⭐</span>
              </div>
              <div>
                <h3 class="text-lg font-bold text-primary-500 mb-2">Quality Guaranteed</h3>
                <p class="text-slate-600 text-sm">
                  Not satisfied? We'll come back and make it right. Your happiness is our priority.
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- Right side: Cleaner Image with Text -->
        <div class="flex flex-col items-center lg:items-end space-y-6">
          <!-- Cleaner Image -->
          <div class="relative">
            <img 
              src="/images/cleaner1.png" 
              alt="Professional Cleaner" 
              class="w-80 h-auto max-w-full drop-shadow-2xl"
              onerror="this.style.display='none'"
            >
            <!-- Decorative background circle -->
            <div class="absolute -z-10 top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-gradient-to-br from-primary-100 to-secondary-100 rounded-full opacity-20"></div>
          </div>
          
          <!-- Text Card -->
          <div class="bg-white/90 backdrop-blur-sm rounded-2xl p-6 shadow-xl border border-white/30 max-w-sm">
            <div class="flex items-start gap-3">
              <div class="w-10 h-10 bg-gradient-to-br from-secondary-400 to-primary-500 rounded-full flex items-center justify-center flex-shrink-0">
                <span class="text-white text-lg">👋</span>
              </div>
              <div>
                <h4 class="font-semibold text-primary-600 mb-2">Meet Our Professional Team</h4>
                <p class="text-slate-600 text-sm leading-relaxed">
                  "Hi! I'm one of SavaClean's certified cleaning professionals. We're trained, insured, and ready to make your home sparkle. Book with confidence!"
                </p>
                <div class="mt-3">
                  <span class="inline-flex items-center gap-1 text-xs text-secondary-600 font-medium">
                    <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                    Available Today
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Booking Section -->
    <div class="container mx-auto px-6 py-16">
      <div class="bg-gradient-to-r from-primary-500 to-secondary-300 rounded-3xl p-12 text-center text-white">
        <h2 class="text-4xl font-bold mb-4">Ready for a Spotless Home?</h2>
        <p class="text-xl mb-8 opacity-90">Get your instant quote and book your cleaning service today</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center max-w-md mx-auto">
          <input 
            type="text" 
            placeholder="Enter your zip code"
            class="px-6 py-3 rounded-xl text-slate-800 flex-1 focus:outline-none focus:ring-4 focus:ring-white/30"
          >
          <button class="px-8 py-3 bg-white text-primary-500 rounded-xl font-semibold hover:bg-gray-100 transition-colors">
            Get Quote
          </button>
        </div>
      </div>
    </div>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3'
</script>

<style scoped>
@keyframes fade-in {
  from { 
    opacity: 0; 
    transform: translateY(30px); 
  }
  to { 
    opacity: 1; 
    transform: translateY(0); 
  }
}

.animate-fade-in {
  animation: fade-in 1s ease-out;
}

/* Custom glassmorphism effect */
.backdrop-blur-sm {
  backdrop-filter: blur(10px);
}

/* Lava Lamp Bubble Animations */
@keyframes float-1 {
  0%, 100% {
    transform: translate(0, 0) scale(1);
  }
  33% {
    transform: translate(30px, -30px) scale(1.1);
  }
  66% {
    transform: translate(-20px, 20px) scale(0.9);
  }
}

@keyframes float-2 {
  0%, 100% {
    transform: translate(0, 0) scale(1);
  }
  50% {
    transform: translate(-40px, -20px) scale(1.2);
  }
}

@keyframes float-3 {
  0%, 100% {
    transform: translate(0, 0) scale(1);
  }
  25% {
    transform: translate(20px, 30px) scale(0.8);
  }
  75% {
    transform: translate(-30px, -10px) scale(1.1);
  }
}

.bubble {
  position: absolute;
  border-radius: 50%;
  opacity: 0.4;
  filter: blur(1px);
  animation-timing-function: ease-in-out;
  animation-iteration-count: infinite;
}

.bubble::before {
  content: '';
  position: absolute;
  top: 15%;
  left: 15%;
  width: 30%;
  height: 30%;
  background: linear-gradient(135deg, rgba(255, 255, 255, 0.8), rgba(255, 255, 255, 0.2));
  border-radius: 50%;
  filter: blur(1px);
}

.bubble-1 {
  width: 120px;
  height: 120px;
  background: linear-gradient(135deg, rgba(59, 130, 246, 0.3), rgba(34, 197, 194, 0.3));
  top: 10%;
  left: 10%;
  animation: float-1 20s infinite;
}

.bubble-2 {
  width: 200px;
  height: 200px;
  background: linear-gradient(135deg, rgba(34, 197, 194, 0.2), rgba(59, 130, 246, 0.2));
  top: 60%;
  right: 15%;
  animation: float-2 25s infinite reverse;
}

.bubble-3 {
  width: 80px;
  height: 80px;
  background: linear-gradient(135deg, rgba(0, 74, 173, 0.4), rgba(34, 197, 194, 0.3));
  top: 30%;
  right: 30%;
  animation: float-3 18s infinite;
}

.bubble-4 {
  width: 150px;
  height: 150px;
  background: linear-gradient(135deg, rgba(34, 197, 194, 0.25), rgba(59, 130, 246, 0.25));
  bottom: 20%;
  left: 20%;
  animation: float-1 22s infinite reverse;
}

.bubble-5 {
  width: 100px;
  height: 100px;
  background: linear-gradient(135deg, rgba(59, 130, 246, 0.35), rgba(0, 74, 173, 0.25));
  top: 50%;
  left: 50%;
  animation: float-2 19s infinite;
}

.bubble-6 {
  width: 60px;
  height: 60px;
  background: linear-gradient(135deg, rgba(34, 197, 194, 0.4), rgba(59, 130, 246, 0.3));
  bottom: 10%;
  right: 40%;
  animation: float-3 16s infinite reverse;
}

/* Cleaner image animation */
.cleaner-float {
  animation: gentle-float 6s ease-in-out infinite;
}

@keyframes gentle-float {
  0%, 100% {
    transform: translateY(0px);
  }
  50% {
    transform: translateY(-10px);
  }
}

/* Mobile responsiveness for bubbles */
@media (max-width: 768px) {
  .bubble-1 { width: 80px; height: 80px; }
  .bubble-2 { width: 120px; height: 120px; }
  .bubble-3 { width: 60px; height: 60px; }
  .bubble-4 { width: 100px; height: 100px; }
  .bubble-5 { width: 70px; height: 70px; }
  .bubble-6 { width: 50px; height: 50px; }
}
</style>