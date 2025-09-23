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
          <img src="/images/logosavaclean.png" alt="SavaClean Logo" class="h-10 md:h-14 w-auto" />
        </div>
        <div class="flex items-center space-x-4">
          <LanguageSwitcher />
          <Link :href="route('login')" class="text-slate-600 hover:text-primary-500 font-medium transition-colors">{{ t('nav.login') }}</Link>
          <Link :href="route('register')" class="px-6 py-2 bg-gradient-to-r from-primary-500 to-secondary-300 text-white rounded-lg hover:shadow-lg transition-all">
            {{ t('nav.signup') }}
          </Link>
        </div>
      </div>
    </nav>

    <!-- Hero Content - Centered -->
    <div class="flex-1 flex items-center justify-center relative">
      <div class="container mx-auto px-6">
        <div class="text-center max-w-4xl mx-auto">
          <h1 class="text-6xl font-bold text-primary-500 mb-6 animate-fade-in">
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-500 to-secondary-300">
              {{ t('welcome.hero_title') }}
            </span>
            <br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-500 to-secondary-300">
              {{ t('welcome.hero_subtitle') }}
            </span>
          </h1>
          <ul class="text-base text-slate-600 mb-8 max-w-2xl mx-auto leading-relaxed text-left list-disc list-inside space-y-3">
            <li><strong>{{ t('welcome.tap_title') }}:</strong> {{ t('welcome.tap_desc') }}</li>
            <li><strong>{{ t('welcome.schedule_title') }}:</strong> {{ t('welcome.schedule_desc') }}</li>
            <li><strong>{{ t('welcome.sparkle_title') }}:</strong> {{ t('welcome.sparkle_desc') }}</li>
          </ul>

          <!-- CTA Buttons -->
          <div class="flex flex-col sm:flex-row gap-4 justify-center mb-4">
            <div class="text-center">
              <button @click="$inertia.visit(route('register'))" class="px-8 py-4 bg-gradient-to-br from-[#38b6ff] via-[#5ac4ff] to-[#a0d8ff] text-[#1800ad] rounded-xl font-semibold hover:opacity-90 transition-all duration-200 shadow-lg hover:shadow-xl block w-full mb-2">
                {{ t('welcome.basic_cleaning') }}
              </button>
              <button @click="showBasicCleaningInfo" class="text-blue-600 hover:text-blue-800 text-sm underline">
                {{ t('welcome.whats_included') }}
              </button>
            </div>
            <div class="text-center">
              <button @click="$inertia.visit(route('register'))" class="px-8 py-4 bg-gradient-to-br from-[#5ce1e6] via-[#7fe8ed] to-[#b3f3f5] text-[#1800ad] rounded-xl font-semibold hover:opacity-90 transition-all duration-200 shadow-lg hover:shadow-xl block w-full mb-2">
                {{ t('welcome.deep_cleaning') }}
              </button>
              <button @click="showDeepCleaningInfo" class="text-blue-600 hover:text-blue-800 text-sm underline">
                {{ t('welcome.whats_included') }}
              </button>
            </div>
          </div>

          <!-- Airbnb Owner Link -->
          <div class="text-center mb-12">
            <a href="#contact-form" class="text-sm text-slate-600 hover:text-primary-500 transition-colors duration-200 underline-offset-2 hover:underline">
              {{ t('welcome.airbnb_link') }}
            </a>
          </div>

          <!-- Trust Indicators -->
          <div class="flex flex-wrap justify-center items-center gap-8 text-slate-500">
            <div class="flex items-center space-x-2">
              <span class="text-secondary-300">✓</span>
              <span>{{ t('welcome.features.hassle_free') }}</span>
            </div>
            <div class="flex items-center space-x-2">
              <span class="text-secondary-300">✓</span>
              <span>{{ t('welcome.features.flexible') }}</span>
            </div>
            <div class="flex items-center space-x-2">
              <span class="text-secondary-300">✓</span>
              <span>{{ t('welcome.features.affordable') }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

    <!-- FAQ Section -->
    <div class="container mx-auto px-6 py-16">
      <div class="text-center mb-12">
        <h2 class="text-4xl font-bold text-primary-500 mb-4">{{ t('welcome.faq_title') }}</h2>
        <p class="text-xl text-slate-600 max-w-2xl mx-auto">{{ t('welcome.faq_subtitle') }}</p>
      </div>

      <div class="max-w-4xl mx-auto">
        <div class="space-y-4">
          <!-- FAQ Item 1 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(0)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">{{ t('welcome.faq.q1') }}</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 0 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 0" class="px-6 pb-5">
              <div class="text-slate-600 leading-relaxed" v-html="t('welcome.faq.a1')"></div>
            </div>
          </div>

          <!-- FAQ Item 2 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(1)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">{{ t('welcome.faq.q2') }}</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 1 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 1" class="px-6 pb-5">
              <div class="text-slate-600 leading-relaxed space-y-3" v-html="t('welcome.faq.a2')"></div>
            </div>
          </div>

          <!-- FAQ Item 3 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(2)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">{{ t('welcome.faq.q3') }}</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 2 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 2" class="px-6 pb-5">
              <div class="text-slate-600 leading-relaxed" v-html="t('welcome.faq.a3')"></div>
            </div>
          </div>

          <!-- FAQ Item 4 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(3)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">{{ t('welcome.faq.q4') }}</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 3 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 3" class="px-6 pb-5">
              <div class="text-slate-600 leading-relaxed space-y-3">
                <p>
                  {{ t('welcome.faq.a4_part1') }}
                  <button 
                    @click="showCleaningSuppliesList" 
                    class="text-blue-600 hover:text-blue-800 underline cursor-pointer mx-1"
                  >
                    {{ t('welcome.faq.a4_link') }}
                  </button>
                  {{ t('welcome.faq.a4_part2') }}
                </p>
                <p>{{ t('welcome.faq.a4_part3') }}</p>
              </div>
            </div>
          </div>

          <!-- FAQ Item 5 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(4)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">{{ t('welcome.faq.q5') }}</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 4 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 4" class="px-6 pb-5">
              <div class="text-slate-600 leading-relaxed" v-html="t('welcome.faq.a5')"></div>
            </div>
          </div>

          <!-- Booking & Payment Section Header -->
          <div class="mt-8 mb-4">
            <h3 class="text-xl font-bold text-primary-600 text-center">{{ t('welcome.faq_categories.booking') }}</h3>
          </div>

          <!-- FAQ Item 6 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(5)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">{{ t('welcome.faq.q6') }}</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 5 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 5" class="px-6 pb-5">
              <div class="text-slate-600 leading-relaxed" v-html="t('welcome.faq.a6')"></div>
            </div>
          </div>

          <!-- FAQ Item 7 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(6)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">{{ t('welcome.faq.q7') }}</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 6 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 6" class="px-6 pb-5">
              <div class="text-slate-600 leading-relaxed" v-html="t('welcome.faq.a7')"></div>
            </div>
          </div>

          <!-- FAQ Item 8 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(7)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">{{ t('welcome.faq.q8') }}</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 7 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 7" class="px-6 pb-5">
              <div class="text-slate-600 leading-relaxed" v-html="t('welcome.faq.a8')"></div>
            </div>
          </div>

          <!-- FAQ Item 9 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(8)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">{{ t('welcome.faq.q9') }}</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 8 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 8" class="px-6 pb-5">
              <div class="text-slate-600 leading-relaxed" v-html="t('welcome.faq.a9')"></div>
            </div>
          </div>

          <!-- Safety Section Header -->
          <div class="mt-8 mb-4">
            <h3 class="text-xl font-bold text-primary-600 text-center">{{ t('welcome.faq_categories.safety') }}</h3>
          </div>

          <!-- FAQ Item 10 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(9)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">{{ t('welcome.faq.q10') }}</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 9 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 9" class="px-6 pb-5">
              <div class="text-slate-600 leading-relaxed" v-html="t('welcome.faq.a10')"></div>
            </div>
          </div>

          <!-- FAQ Item 11 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(10)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">{{ t('welcome.faq.q11') }}</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 10 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 10" class="px-6 pb-5">
              <div class="text-slate-600 leading-relaxed" v-html="t('welcome.faq.a11')"></div>
            </div>
          </div>

          <!-- CleanPro Section Header -->
          <div class="mt-8 mb-4">
            <h3 class="text-xl font-bold text-primary-600 text-center">{{ t('welcome.faq_categories.cleanpro') }}</h3>
          </div>

          <!-- FAQ Item 12 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(11)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">{{ t('welcome.faq.q12') }}</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 11 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 11" class="px-6 pb-5">
              <div class="text-slate-600 leading-relaxed" v-html="t('welcome.faq.a12')"></div>
            </div>
          </div>

          <!-- FAQ Item 13 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(12)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">{{ t('welcome.faq.q13') }}</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 12 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 12" class="px-6 pb-5">
              <div class="text-slate-600 leading-relaxed" v-html="t('welcome.faq.a13')"></div>
            </div>
          </div>

          <!-- Other Questions Section Header -->
          <div class="mt-8 mb-4">
            <h3 class="text-xl font-bold text-primary-600 text-center">{{ t('welcome.faq_categories.other') }}</h3>
          </div>

          <!-- FAQ Item 14 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(13)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">{{ t('welcome.faq.q14') }}</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 13 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 13" class="px-6 pb-5">
              <div class="text-slate-600 leading-relaxed" v-html="t('welcome.faq.a14')"></div>
            </div>
          </div>

          <!-- FAQ Item 15 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(14)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">{{ t('welcome.faq.q15') }}</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 14 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 14" class="px-6 pb-5">
              <div class="text-slate-600 leading-relaxed" v-html="t('welcome.faq.a15')"></div>
            </div>
          </div>

          <!-- FAQ Item 16 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(15)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">{{ t('welcome.faq.q16') }}</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 15 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 15" class="px-6 pb-5">
              <div class="text-slate-600 leading-relaxed" v-html="t('welcome.faq.a16')"></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Mission Section -->
    <div class="bg-gradient-to-br from-white via-primary-50/20 to-secondary-50/20 py-20">
      <div class="container mx-auto px-6">
        <div class="max-w-4xl mx-auto text-center">
          <h2 class="text-4xl font-bold text-primary-500 mb-8">{{ t('welcome.our_mission') }}</h2>

          <p class="text-xl text-slate-700 mb-10 leading-relaxed">
            {{ t('welcome.mission_text') }}
          </p>

          <div class="grid md:grid-cols-2 gap-8 text-left">
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-8 shadow-lg border border-white/20">
              <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-gradient-to-br from-primary-100 to-secondary-100 rounded-xl flex items-center justify-center flex-shrink-0">
                  <span class="text-2xl">🤝</span>
                </div>
                <div>
                  <h3 class="text-lg font-semibold text-primary-600 mb-3">{{ t('welcome.mission_cards.respect_title') }}</h3>
                  <p class="text-slate-600 leading-relaxed">
                    {{ t('welcome.mission_cards.respect_text') }}
                  </p>
                </div>
              </div>
            </div>

            <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-8 shadow-lg border border-white/20">
              <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-gradient-to-br from-primary-100 to-secondary-100 rounded-xl flex items-center justify-center flex-shrink-0">
                  <span class="text-2xl">💪</span>
                </div>
                <div>
                  <h3 class="text-lg font-semibold text-primary-600 mb-3">{{ t('welcome.mission_cards.opportunities_title') }}</h3>
                  <p class="text-slate-600 leading-relaxed">
                    {{ t('welcome.mission_cards.opportunities_text') }}
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- SAFWA Values Section -->
    <div class="relative bg-gradient-to-br from-slate-50 via-primary-50/30 to-secondary-50/30 py-20">

      <div class="container mx-auto px-6 relative z-10">
        <div class="text-center mb-16">
          <h2 class="text-5xl font-bold text-primary-500 mb-6">{{ t('welcome.safwa_title') }}</h2>
          <div class="text-6xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-primary-500 to-secondary-300 tracking-wider mb-4">
            SAFWA
          </div>
          <div class="max-w-2xl mx-auto mb-6">
            <p class="text-base text-slate-500 italic mb-2">
              {{ t('welcome.safwa_subtitle') }}
            </p>
          </div>
          <div class="flex flex-wrap justify-center items-center gap-2 text-sm text-slate-600">
            {{ t('welcome.safwa_categories') }}
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 max-w-7xl mx-auto">
          <!-- Success -->
          <div class="value-card value-card-delay-1">
            <div class="value-card-inner">
              <div class="value-letter">S</div>
              <h3 class="value-title">{{ t('welcome.safwa_values.success_title') }}<br><span class="text-sm font-normal text-slate-500">{{ t('welcome.safwa_values.success_subtitle') }}</span></h3>
              <p class="value-description">
                {{ t('welcome.safwa_values.success_desc') }}
              </p>
            </div>
          </div>

          <!-- Adaptability -->
          <div class="value-card value-card-delay-2">
            <div class="value-card-inner">
              <div class="value-letter">A</div>
              <h3 class="value-title">{{ t('welcome.safwa_values.adaptability_title') }}<br><span class="text-sm font-normal text-slate-500">{{ t('welcome.safwa_values.adaptability_subtitle') }}</span></h3>
              <p class="value-description">
                {{ t('welcome.safwa_values.adaptability_desc') }}
              </p>
            </div>
          </div>

          <!-- Family -->
          <div class="value-card value-card-delay-3">
            <div class="value-card-inner">
              <div class="value-letter">F</div>
              <h3 class="value-title">{{ t('welcome.safwa_values.family_title') }}<br><span class="text-sm font-normal text-slate-500">{{ t('welcome.safwa_values.family_subtitle') }}</span></h3>
              <p class="value-description">
                {{ t('welcome.safwa_values.family_desc') }}
              </p>
            </div>
          </div>

          <!-- Worthy -->
          <div class="value-card value-card-delay-4">
            <div class="value-card-inner">
              <div class="value-letter">W</div>
              <h3 class="value-title">{{ t('welcome.safwa_values.worthy_title') }}</h3>
              <p class="value-description">
                {{ t('welcome.safwa_values.worthy_desc') }}
              </p>
            </div>
          </div>

          <!-- Abundance -->
          <div class="value-card value-card-delay-5">
            <div class="value-card-inner">
              <div class="value-letter">A</div>
              <h3 class="value-title">{{ t('welcome.safwa_values.aspiring_title') }}<br><span class="text-sm font-normal text-slate-500">{{ t('welcome.safwa_values.aspiring_subtitle') }}</span></h3>
              <p class="value-description">
                {{ t('welcome.safwa_values.aspiring_desc') }}
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Contact Section -->
    <div id="contact-form" class="container mx-auto px-6 py-16">
      <div class="max-w-2xl mx-auto">
        <div class="text-center mb-12">
          <h2 class="text-4xl font-bold text-primary-500 mb-4">{{ t('welcome.contact_title') }}</h2>
        </div>

        <form @submit.prevent="submitContact" class="bg-white/80 backdrop-blur-sm rounded-2xl p-8 shadow-xl border border-white/20">
          <!-- Name Field -->
          <div class="mb-6">
            <label for="name" class="block text-sm font-semibold text-primary-600 mb-2">
              {{ t('welcome.contact_form.name_label') }} <span class="text-red-500">*</span>
            </label>
            <input
              type="text"
              id="name"
              v-model="form.name"
              @blur="validateField('name')"
              class="w-full px-4 py-3 rounded-xl border transition-all duration-200"
              :class="errors.name ? 'border-red-300 focus:border-red-400' : 'border-gray-200 focus:border-primary-400'"
              :placeholder="t('welcome.contact_form.name_placeholder')"
              required
            >
            <p v-if="errors.name" class="mt-1 text-sm text-red-500">{{ errors.name }}</p>
          </div>

          <!-- Email Field -->
          <div class="mb-6">
            <label for="email" class="block text-sm font-semibold text-primary-600 mb-2">
              {{ t('welcome.contact_form.email_label') }} <span class="text-red-500">*</span>
            </label>
            <input
              type="email"
              id="email"
              v-model="form.email"
              @blur="validateField('email')"
              class="w-full px-4 py-3 rounded-xl border transition-all duration-200"
              :class="errors.email ? 'border-red-300 focus:border-red-400' : 'border-gray-200 focus:border-primary-400'"
              :placeholder="t('welcome.contact_form.email_placeholder')"
              required
            >
            <p v-if="errors.email" class="mt-1 text-sm text-red-500">{{ errors.email }}</p>
          </div>

          <!-- Phone Field -->
          <div class="mb-6">
            <label for="phone" class="block text-sm font-semibold text-primary-600 mb-2">
              {{ t('welcome.contact_form.phone_label') }}
            </label>
            <input
              type="tel"
              id="phone"
              v-model="form.phone"
              @blur="validateField('phone')"
              class="w-full px-4 py-3 rounded-xl border transition-all duration-200"
              :class="errors.phone ? 'border-red-300 focus:border-red-400' : 'border-gray-200 focus:border-primary-400'"
              :placeholder="t('welcome.contact_form.phone_placeholder')"
            >
            <p v-if="errors.phone" class="mt-1 text-sm text-red-500">{{ errors.phone }}</p>
          </div>

          <!-- Subject Field -->
          <div class="mb-6">
            <label for="subject" class="block text-sm font-semibold text-primary-600 mb-2">
              {{ t('welcome.contact_form.subject_label') }} <span class="text-red-500">*</span>
            </label>
            <select
              id="subject"
              v-model="form.subject"
              @blur="validateField('subject')"
              class="w-full px-4 py-3 rounded-xl border transition-all duration-200"
              :class="errors.subject ? 'border-red-300 focus:border-red-400' : 'border-gray-200 focus:border-primary-400'"
              required
            >
              <option value="">{{ t('welcome.contact_form.subject_placeholder') }}</option>
              <option value="general">{{ t('welcome.contact_form.subject_options.general') }}</option>
              <option value="booking">{{ t('welcome.contact_form.subject_options.booking') }}</option>
              <option value="support">{{ t('welcome.contact_form.subject_options.support') }}</option>
              <option value="partnership">{{ t('welcome.contact_form.subject_options.partnership') }}</option>
              <option value="feedback">{{ t('welcome.contact_form.subject_options.feedback') }}</option>
            </select>
            <p v-if="errors.subject" class="mt-1 text-sm text-red-500">{{ errors.subject }}</p>
          </div>

          <!-- Message Field -->
          <div class="mb-6">
            <label for="message" class="block text-sm font-semibold text-primary-600 mb-2">
              {{ t('welcome.contact_form.message_label') }} <span class="text-red-500">*</span>
            </label>
            <textarea
              id="message"
              v-model="form.message"
              @blur="validateField('message')"
              rows="5"
              class="w-full px-4 py-3 rounded-xl border transition-all duration-200 resize-none"
              :class="errors.message ? 'border-red-300 focus:border-red-400' : 'border-gray-200 focus:border-primary-400'"
              :placeholder="t('welcome.contact_form.message_placeholder')"
              required
            ></textarea>
            <p v-if="errors.message" class="mt-1 text-sm text-red-500">{{ errors.message }}</p>
          </div>

          <!-- Honeypot Field (Anti-spam) -->
          <div class="hidden">
            <input
              type="text"
              name="honeypot"
              v-model="form.honeypot"
              tabindex="-1"
              autocomplete="off"
            >
          </div>

          <!-- Submit Button -->
          <div class="flex items-center justify-between">
            <p class="text-sm text-slate-500">
              <span class="text-red-500">*</span> {{ t('welcome.contact_form.required_fields') }}
            </p>
            <button
              type="submit"
              :disabled="isSubmitting"
              class="px-8 py-3 bg-gradient-to-r from-primary-500 to-secondary-300 text-white rounded-xl font-semibold transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
              :class="!isSubmitting && 'hover:shadow-lg transform hover:-translate-y-0.5'"
            >
              <span v-if="!isSubmitting">{{ t('welcome.contact_form.send') }}</span>
              <span v-else class="flex items-center">
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                {{ t('welcome.contact_form.sending') }}
              </span>
            </button>
          </div>

          <!-- Success/Error Messages -->
          <div v-if="submitMessage" class="mt-6 p-4 rounded-xl" :class="submitSuccess ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700'">
            {{ submitMessage }}
          </div>
        </form>
      </div>
    </div>

    <!-- Cleaning Supplies Modal -->
    <div v-if="showSuppliesModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" @click="closeSuppliesModal">
      <div class="bg-white rounded-2xl p-6 max-w-4xl max-h-[90vh] overflow-auto m-4" @click.stop>
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-2xl font-bold text-primary-500">{{ t('welcome.cleaning_supplies_title') }}</h3>
          <button @click="closeSuppliesModal" class="text-gray-500 hover:text-gray-700 text-2xl font-bold">&times;</button>
        </div>
        <div class="text-center">
          <img :src="suppliesImageUrl" alt="Cleaning Supplies List" class="max-w-full h-auto rounded-lg shadow-lg mx-auto">
        </div>
      </div>
    </div>

    <!-- Basic Cleaning Modal -->
    <div v-if="showBasicModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" @click="closeBasicModal">
      <div class="bg-white rounded-2xl p-6 max-w-6xl max-h-[90vh] overflow-auto m-4" @click.stop>
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-2xl font-bold text-primary-500">{{ t('welcome.basic_cleaning_title') }}</h3>
          <button @click="closeBasicModal" class="text-gray-500 hover:text-gray-700 text-2xl font-bold">&times;</button>
        </div>
        <div class="space-y-4">
          <img v-for="(image, index) in basicCleaningImages" 
               :key="index" 
               :src="image" 
               :alt="`Basic Cleaning Info ${index + 1}`" 
               class="w-full h-auto rounded-lg shadow-lg">
        </div>
      </div>
    </div>

    <!-- Deep Cleaning Modal -->
    <div v-if="showDeepModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" @click="closeDeepModal">
      <div class="bg-white rounded-2xl p-6 max-w-6xl max-h-[90vh] overflow-auto m-4" @click.stop>
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-2xl font-bold text-primary-500">{{ t('welcome.deep_cleaning_title') }}</h3>
          <button @click="closeDeepModal" class="text-gray-500 hover:text-gray-700 text-2xl font-bold">&times;</button>
        </div>
        <div class="space-y-4">
          <img v-for="(image, index) in deepCleaningImages" 
               :key="index" 
               :src="image" 
               :alt="`Deep Cleaning Info ${index + 1}`" 
               class="w-full h-auto rounded-lg shadow-lg">
        </div>
      </div>
    </div>

</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3'
import { ref, reactive } from 'vue'
import { router } from '@inertiajs/vue3'
import LanguageSwitcher from '@/Components/LanguageSwitcher.vue'
import { useTranslations } from '@/Composables/useTranslations'

const { t } = useTranslations()

// Form data
const form = reactive({
  name: '',
  email: '',
  phone: '',
  subject: '',
  message: '',
  honeypot: '' // Anti-spam field
})

// Form state
const errors = reactive({
  name: '',
  email: '',
  phone: '',
  subject: '',
  message: ''
})

const isSubmitting = ref(false)
const submitMessage = ref('')
const submitSuccess = ref(false)

// FAQ state
const activeFaq = ref(null)

// Cleaning supplies modal state
const showSuppliesModal = ref(false)
const suppliesImageUrl = ref('/images/cleaning_supplies.png')

// Cleaning service info modal state
const showBasicModal = ref(false)
const showDeepModal = ref(false)
const basicCleaningImages = ref([
  '/images/bd1.jpg',
  '/images/bd2.jpg'
])
const deepCleaningImages = ref([
  '/images/bd3.jpg',
  '/images/bd4.jpg'
])

// Toggle FAQ item
const toggleFaq = (index) => {
  activeFaq.value = activeFaq.value === index ? null : index
}

// Cleaning supplies modal functions
const showCleaningSuppliesList = () => {
  showSuppliesModal.value = true
}

const closeSuppliesModal = () => {
  showSuppliesModal.value = false
}

// Cleaning service info modal functions
const showBasicCleaningInfo = () => {
  showBasicModal.value = true
}

const showDeepCleaningInfo = () => {
  showDeepModal.value = true
}

const closeBasicModal = () => {
  showBasicModal.value = false
}

const closeDeepModal = () => {
  showDeepModal.value = false
}

// Validation rules
const validateField = (field) => {
  switch (field) {
    case 'name':
      if (!form.name) {
        errors.name = 'Name is required'
      } else if (form.name.length < 2) {
        errors.name = 'Name must be at least 2 characters'
      } else if (!/^[a-zA-Z\s'-]+$/.test(form.name)) {
        errors.name = 'Name can only contain letters, spaces, hyphens and apostrophes'
      } else {
        errors.name = ''
      }
      break

    case 'email':
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
      if (!form.email) {
        errors.email = 'Email is required'
      } else if (!emailRegex.test(form.email)) {
        errors.email = 'Please enter a valid email address'
      } else {
        errors.email = ''
      }
      break

    case 'phone':
      if (form.phone && !/^[\d\s\-\+\(\)]+$/.test(form.phone)) {
        errors.phone = 'Please enter a valid phone number'
      } else {
        errors.phone = ''
      }
      break

    case 'subject':
      if (!form.subject) {
        errors.subject = 'Please select a subject'
      } else {
        errors.subject = ''
      }
      break

    case 'message':
      if (!form.message) {
        errors.message = 'Message is required'
      } else if (form.message.length < 10) {
        errors.message = 'Message must be at least 10 characters'
      } else if (form.message.length > 1000) {
        errors.message = 'Message must be less than 1000 characters'
      } else {
        errors.message = ''
      }
      break
  }
}

// Validate all fields
const validateForm = () => {
  validateField('name')
  validateField('email')
  validateField('phone')
  validateField('subject')
  validateField('message')

  return !errors.name && !errors.email && !errors.phone && !errors.subject && !errors.message
}

// Sanitize input
const sanitizeInput = (input) => {
  return input
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#x27;')
    .replace(/\//g, '&#x2F;')
}

// Submit form
const submitContact = async () => {
  // Reset messages
  submitMessage.value = ''
  submitSuccess.value = false

  // Validate form
  if (!validateForm()) {
    return
  }

  // Check honeypot (anti-spam)
  if (form.honeypot) {
    console.warn('Spam detected')
    return
  }

  // Start submission
  isSubmitting.value = true

  try {
    // Sanitize inputs
    const sanitizedData = {
      name: sanitizeInput(form.name),
      email: sanitizeInput(form.email),
      phone: sanitizeInput(form.phone),
      subject: form.subject,
      message: sanitizeInput(form.message)
    }

    // Submit using Inertia
    router.post('/contact', sanitizedData, {
      preserveScroll: true,
      onSuccess: () => {
        submitSuccess.value = true
        submitMessage.value = t('welcome.contact_form.success')

        // Reset form
        Object.keys(form).forEach(key => {
          if (key !== 'honeypot') {
            form[key] = ''
          }
        })
      },
      onError: (errors) => {
        submitSuccess.value = false
        submitMessage.value = t('welcome.contact_form.error')

        // Handle validation errors from server
        if (errors) {
          Object.keys(errors).forEach(key => {
            if (errors[key] && errors[key].length > 0) {
              errors[key] = errors[key][0]
            }
          })
        }
      },
      onFinish: () => {
        isSubmitting.value = false
      }
    })
  } catch (error) {
    isSubmitting.value = false
    submitSuccess.value = false
    submitMessage.value = t('welcome.contact_form.error')
  }
}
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

/* CleanPro image animation */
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

/* SAFWA Values Section Styles */
.value-card {
  @apply transform transition-all duration-700 ease-out;
  @apply opacity-0 translate-y-8;
  animation: slideInValue 0.8s ease-out forwards;
}

.value-card-delay-1 { animation-delay: 0.1s; }
.value-card-delay-2 { animation-delay: 0.2s; }
.value-card-delay-3 { animation-delay: 0.3s; }
.value-card-delay-4 { animation-delay: 0.4s; }
.value-card-delay-5 { animation-delay: 0.5s; }

.value-card-inner {
  @apply relative bg-white/80 backdrop-blur-sm rounded-2xl p-6 h-full;
  @apply border border-white/20 shadow-lg;
  @apply transition-all duration-500 ease-out;
  @apply hover:transform hover:scale-105 hover:shadow-2xl;
  @apply hover:bg-white/90;
  overflow: hidden;
}

.value-card-inner::before {
  content: '';
  @apply absolute inset-0 opacity-0 transition-opacity duration-500;
  background: linear-gradient(135deg,
    rgba(59, 130, 246, 0.1) 0%,
    rgba(34, 197, 194, 0.1) 50%,
    rgba(0, 74, 173, 0.1) 100%);
  border-radius: inherit;
}

.value-card:hover .value-card-inner::before {
  @apply opacity-100;
}

.value-letter {
  @apply text-4xl font-bold text-transparent bg-clip-text;
  @apply bg-gradient-to-r from-primary-500 to-secondary-300;
  @apply mb-3 transition-all duration-300;
  font-family: 'Arial Black', sans-serif;
}

.value-card:hover .value-letter {
  @apply transform scale-110;
}


.value-title {
  @apply text-xl font-bold text-primary-500 mb-3;
  @apply transition-colors duration-300;
}

.value-card:hover .value-title {
  @apply text-secondary-400;
}

.value-description {
  @apply text-sm text-slate-600 leading-relaxed;
  @apply transition-colors duration-300;
}

.value-card:hover .value-description {
  @apply text-slate-700;
}

@keyframes slideInValue {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Mobile responsiveness for values section */
@media (max-width: 1024px) {
  .value-card-inner {
    @apply p-5;
  }

  .value-letter {
    @apply text-3xl;
  }


  .value-title {
    @apply text-lg;
  }

  .value-description {
    @apply text-xs;
  }
}

/* Contact Form Styles */
input:focus,
textarea:focus,
select:focus {
  outline: none;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

input:focus.border-primary-400,
textarea:focus.border-primary-400,
select:focus.border-primary-400 {
  border-color: #3b82f6;
}

input:focus.border-red-400,
textarea:focus.border-red-400,
select:focus.border-red-400 {
  border-color: #f87171;
}

/* Smooth transitions for form elements */
input, textarea, select {
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

/* Loading spinner animation is already defined by Tailwind's animate-spin */

/* Smooth scrolling for anchor links */
html {
  scroll-behavior: smooth;
}

/* FAQ Accordion Styles */
.faq-item {
  transition: all 0.3s ease;
}

.faq-item:hover {
  transform: translateY(-2px);
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

.faq-item button svg {
  transition: transform 0.3s ease;
}

.faq-item > div:last-child {
  animation: slideDown 0.3s ease-out;
}

@keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

</style>
