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
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-500 to-secondary-300">
              Tap, Schedule, Sparkle
            </span>
            <br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-500 to-secondary-300">
              i to je to!
            </span>
          </h1>
          <ul class="text-base text-slate-600 mb-8 max-w-2xl mx-auto leading-relaxed text-left list-disc list-inside space-y-3">
            <li><strong>Tap:</strong> "Book now" to choose your preferred cleaning service at your own convenience.</li>
            <li><strong>Schedule:</strong> Pick your dates and duration of cleaning. Fill in the booking details and any special instructions. Once submitted, booking is pending while we automatically assign you to any available CleanPro of your area. CleanPro is immediately notified of your successful booking.</li>
            <li><strong>Sparkle:</strong> Booking is confirmed. Be stress-free as you wait for your CleanPro to come!</li>
          </ul>
          
          <!-- CTA Buttons -->
          <div class="flex flex-col sm:flex-row gap-4 justify-center mb-4">
            <button class="px-8 py-4 bg-gradient-to-br from-[#38b6ff] via-[#5ac4ff] to-[#a0d8ff] text-[#1800ad] rounded-xl font-semibold hover:opacity-90 transition-all duration-200 shadow-lg hover:shadow-xl">
              Basic Cleaning
            </button>
            <button class="px-8 py-4 bg-gradient-to-br from-[#5ce1e6] via-[#7fe8ed] to-[#b3f3f5] text-[#1800ad] rounded-xl font-semibold hover:opacity-90 transition-all duration-200 shadow-lg hover:shadow-xl">
              Deep Cleaning
            </button>
          </div>
          
          <!-- Airbnb Owner Link -->
          <div class="text-center mb-12">
            <a href="#contact-form" class="text-sm text-slate-600 hover:text-primary-500 transition-colors duration-200 underline-offset-2 hover:underline">
              Are you an Airbnb host? Click here for special rates
            </a>
          </div>

          <!-- Trust Indicators -->
          <div class="flex flex-wrap justify-center items-center gap-8 text-slate-500">
            <div class="flex items-center space-x-2">
              <span class="text-secondary-300">✓</span>
              <span>Hassle Free</span>
            </div>
            <div class="flex items-center space-x-2">
              <span class="text-secondary-300">✓</span>
              <span>Flexible</span>
            </div>
            <div class="flex items-center space-x-2">
              <span class="text-secondary-300">✓</span>
              <span>Affordable</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

    <!-- FAQ Section -->
    <div class="container mx-auto px-6 py-16">
      <div class="text-center mb-12">
        <h2 class="text-4xl font-bold text-primary-500 mb-4">Frequently Asked Questions</h2>
        <p class="text-xl text-slate-600 max-w-2xl mx-auto">Everything you need to know about our cleaning services</p>
      </div>
      
      <div class="max-w-3xl mx-auto">
        <div class="space-y-4">
          <!-- FAQ Item 1 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(0)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">How does the booking process work?</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 0 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 0" class="px-6 pb-5">
              <p class="text-slate-600 leading-relaxed">
                Booking is simple: Click "Book Now", select your service type (Basic or Deep Cleaning), choose your preferred date and time, fill in your address and any special instructions, and submit. We'll automatically assign an available CleanPro in your area who will be notified immediately.
              </p>
            </div>
          </div>

          <!-- FAQ Item 2 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(1)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">What's the difference between Basic and Deep Cleaning?</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 1 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 1" class="px-6 pb-5">
              <p class="text-slate-600 leading-relaxed">
                <strong>Basic Cleaning</strong> includes: Dusting surfaces, vacuuming floors, mopping, cleaning bathrooms (toilet, sink, shower), kitchen surfaces, and taking out trash.<br><br>
                <strong>Deep Cleaning</strong> includes everything in Basic plus: Inside appliances (oven, fridge), baseboards, window sills, light fixtures, deep bathroom scrubbing, and moving light furniture to clean underneath.
              </p>
            </div>
          </div>

          <!-- FAQ Item 3 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(2)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">Are your cleaners insured and background-checked?</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 2 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 2" class="px-6 pb-5">
              <p class="text-slate-600 leading-relaxed">
                Yes! All SavaClean professionals are fully insured and undergo thorough background checks before joining our team. We verify identity, check references, and ensure they meet our high standards for trustworthiness and professionalism.
              </p>
            </div>
          </div>

          <!-- FAQ Item 4 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(3)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">What if I need to cancel or reschedule?</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 3 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 3" class="px-6 pb-5">
              <p class="text-slate-600 leading-relaxed">
                You can cancel or reschedule your booking up to 24 hours before your scheduled cleaning at no charge. For cancellations within 24 hours, a small fee may apply. Simply log into your account or contact our support team to make changes.
              </p>
            </div>
          </div>

          <!-- FAQ Item 5 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(4)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">Do I need to provide cleaning supplies?</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 4 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 4" class="px-6 pb-5">
              <p class="text-slate-600 leading-relaxed">
                No, our CleanPros bring all necessary cleaning supplies and equipment. However, if you prefer us to use your specific products (due to allergies or personal preference), just let us know in the booking notes and we'll be happy to use them.
              </p>
            </div>
          </div>

          <!-- FAQ Item 6 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(5)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">What areas do you serve?</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 5 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 5" class="px-6 pb-5">
              <p class="text-slate-600 leading-relaxed">
                We currently serve major metropolitan areas and are expanding rapidly. Enter your zip code when booking to check availability in your area. If we're not in your area yet, join our waitlist and we'll notify you as soon as we launch there!
              </p>
            </div>
          </div>

          <!-- FAQ Item 7 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(6)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">Are there special rates for Airbnb hosts?</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 6 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 6" class="px-6 pb-5">
              <p class="text-slate-600 leading-relaxed">
                Yes! We offer special discounted rates for Airbnb hosts and property managers. Our quick turnaround service ensures your property is guest-ready between bookings. Contact us through the form below or mention it when booking to access our host rates.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Mission Section -->
    <div class="bg-gradient-to-br from-white via-primary-50/20 to-secondary-50/20 py-20">
      <div class="container mx-auto px-6">
        <div class="max-w-4xl mx-auto text-center">
          <h2 class="text-4xl font-bold text-primary-500 mb-8">Our Mission</h2>
          
          <p class="text-xl text-slate-700 mb-10 leading-relaxed">
            To provide clients with hassle-free cleaning services through an accessible digital platform while restoring dignity, purpose, and income to people rebuilding their lives through honest work.
          </p>
          
          <div class="grid md:grid-cols-2 gap-8 text-left">
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-8 shadow-lg border border-white/20">
              <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-gradient-to-br from-primary-100 to-secondary-100 rounded-xl flex items-center justify-center flex-shrink-0">
                  <span class="text-2xl">🤝</span>
                </div>
                <div>
                  <h3 class="text-lg font-semibold text-primary-600 mb-3">Respecting Every Worker</h3>
                  <p class="text-slate-600 leading-relaxed">
                    We believe that all manual labour work deserves respect. No one should feel ashamed for doing what it takes to support themselves and their families. That's why SavaClean aims to create a world where cleaners are empowered, valued and treated with the respect they deserve.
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
                  <h3 class="text-lg font-semibold text-primary-600 mb-3">Creating Opportunities</h3>
                  <p class="text-slate-600 leading-relaxed">
                    By offering flexible freelance cleaning opportunities, we support not only professional cleaners, but also individuals navigating job loss or life transitions to earn meaningful income towards their success.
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
          <h2 class="text-5xl font-bold text-primary-500 mb-6">Our Values</h2>
          <div class="text-6xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-primary-500 to-secondary-300 tracking-wider mb-4">
            SAFWA
          </div>
          <div class="max-w-2xl mx-auto mb-6">
            <p class="text-base text-slate-500 italic mb-2">
              "Safwa" (صفوة) is an Arabic word meaning "the chosen ones" or "the elite"
            </p>
          </div>
          <div class="flex flex-wrap justify-center items-center gap-2 text-sm text-slate-600">
            <span class="font-semibold">Success/Slava</span>
            <span class="text-slate-400">|</span>
            <span class="font-semibold">Adaptability/Agilnost</span>
            <span class="text-slate-400">|</span>
            <span class="font-semibold">Family/Familija</span>
            <span class="text-slate-400">|</span>
            <span class="font-semibold">Worthy</span>
            <span class="text-slate-400">|</span>
            <span class="font-semibold">Aspiring/Aspirativan</span>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 max-w-7xl mx-auto">
          <!-- Success -->
          <div class="value-card value-card-delay-1">
            <div class="value-card-inner">
              <div class="value-letter">S</div>
              <h3 class="value-title">Success<br><span class="text-sm font-normal text-slate-500">Slava</span></h3>
              <p class="value-description">
                We move toward success with every clean home, satisfied client and commitment to high-quality service.
              </p>
            </div>
          </div>

          <!-- Adaptability -->
          <div class="value-card value-card-delay-2">
            <div class="value-card-inner">
              <div class="value-letter">A</div>
              <h3 class="value-title">Adaptability<br><span class="text-sm font-normal text-slate-500">Agilnost</span></h3>
              <p class="value-description">
                We embrace change by evolving with new times, tools, and technologies to better serve our clients and support our CleanPros.
              </p>
            </div>
          </div>

          <!-- Family -->
          <div class="value-card value-card-delay-3">
            <div class="value-card-inner">
              <div class="value-letter">F</div>
              <h3 class="value-title">Family<br><span class="text-sm font-normal text-slate-500">Familija</span></h3>
              <p class="value-description">
                We treat every client's home like the care of our own family. We support our CleanPros like family.
              </p>
            </div>
          </div>

          <!-- Worthy -->
          <div class="value-card value-card-delay-4">
            <div class="value-card-inner">
              <div class="value-letter">W</div>
              <h3 class="value-title">Worthy</h3>
              <p class="value-description">
                We believe every CleanPro deserves to be trusted and respected just as clients value a clean home.
              </p>
            </div>
          </div>

          <!-- Abundance -->
          <div class="value-card value-card-delay-5">
            <div class="value-card-inner">
              <div class="value-letter">A</div>
              <h3 class="value-title">Aspiring<br><span class="text-sm font-normal text-slate-500">Aspirativan</span></h3>
              <p class="value-description">
                We aspire to build a better future as we provide more than just a cleaning service, but also to be of service to help people build their hopes, dreams and growth.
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
          <h2 class="text-4xl font-bold text-primary-500 mb-4">Get in Touch</h2>
          <p class="text-xl text-slate-600">Have questions? We'd love to hear from you</p>
        </div>
        
        <form @submit.prevent="submitContact" class="bg-white/80 backdrop-blur-sm rounded-2xl p-8 shadow-xl border border-white/20">
          <!-- Name Field -->
          <div class="mb-6">
            <label for="name" class="block text-sm font-semibold text-primary-600 mb-2">
              Name <span class="text-red-500">*</span>
            </label>
            <input
              type="text"
              id="name"
              v-model="form.name"
              @blur="validateField('name')"
              class="w-full px-4 py-3 rounded-xl border transition-all duration-200"
              :class="errors.name ? 'border-red-300 focus:border-red-400' : 'border-gray-200 focus:border-primary-400'"
              placeholder="Your full name"
              required
            >
            <p v-if="errors.name" class="mt-1 text-sm text-red-500">{{ errors.name }}</p>
          </div>

          <!-- Email Field -->
          <div class="mb-6">
            <label for="email" class="block text-sm font-semibold text-primary-600 mb-2">
              Email <span class="text-red-500">*</span>
            </label>
            <input
              type="email"
              id="email"
              v-model="form.email"
              @blur="validateField('email')"
              class="w-full px-4 py-3 rounded-xl border transition-all duration-200"
              :class="errors.email ? 'border-red-300 focus:border-red-400' : 'border-gray-200 focus:border-primary-400'"
              placeholder="your@email.com"
              required
            >
            <p v-if="errors.email" class="mt-1 text-sm text-red-500">{{ errors.email }}</p>
          </div>

          <!-- Phone Field -->
          <div class="mb-6">
            <label for="phone" class="block text-sm font-semibold text-primary-600 mb-2">
              Phone (Optional)
            </label>
            <input
              type="tel"
              id="phone"
              v-model="form.phone"
              @blur="validateField('phone')"
              class="w-full px-4 py-3 rounded-xl border transition-all duration-200"
              :class="errors.phone ? 'border-red-300 focus:border-red-400' : 'border-gray-200 focus:border-primary-400'"
              placeholder="+1 (555) 123-4567"
            >
            <p v-if="errors.phone" class="mt-1 text-sm text-red-500">{{ errors.phone }}</p>
          </div>

          <!-- Subject Field -->
          <div class="mb-6">
            <label for="subject" class="block text-sm font-semibold text-primary-600 mb-2">
              Subject <span class="text-red-500">*</span>
            </label>
            <select
              id="subject"
              v-model="form.subject"
              @blur="validateField('subject')"
              class="w-full px-4 py-3 rounded-xl border transition-all duration-200"
              :class="errors.subject ? 'border-red-300 focus:border-red-400' : 'border-gray-200 focus:border-primary-400'"
              required
            >
              <option value="">Select a subject</option>
              <option value="general">General Inquiry</option>
              <option value="booking">Booking Question</option>
              <option value="support">Customer Support</option>
              <option value="partnership">Partnership Opportunity</option>
              <option value="feedback">Feedback</option>
            </select>
            <p v-if="errors.subject" class="mt-1 text-sm text-red-500">{{ errors.subject }}</p>
          </div>

          <!-- Message Field -->
          <div class="mb-6">
            <label for="message" class="block text-sm font-semibold text-primary-600 mb-2">
              Message <span class="text-red-500">*</span>
            </label>
            <textarea
              id="message"
              v-model="form.message"
              @blur="validateField('message')"
              rows="5"
              class="w-full px-4 py-3 rounded-xl border transition-all duration-200 resize-none"
              :class="errors.message ? 'border-red-300 focus:border-red-400' : 'border-gray-200 focus:border-primary-400'"
              placeholder="Tell us how we can help..."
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
              <span class="text-red-500">*</span> Required fields
            </p>
            <button
              type="submit"
              :disabled="isSubmitting"
              class="px-8 py-3 bg-gradient-to-r from-primary-500 to-secondary-300 text-white rounded-xl font-semibold transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
              :class="!isSubmitting && 'hover:shadow-lg transform hover:-translate-y-0.5'"
            >
              <span v-if="!isSubmitting">Send Message</span>
              <span v-else class="flex items-center">
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Sending...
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

</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3'
import { ref, reactive } from 'vue'
import { router } from '@inertiajs/vue3'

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

// Toggle FAQ item
const toggleFaq = (index) => {
  activeFaq.value = activeFaq.value === index ? null : index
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
        submitMessage.value = 'Thank you for your message! We\'ll get back to you soon.'
        
        // Reset form
        Object.keys(form).forEach(key => {
          if (key !== 'honeypot') {
            form[key] = ''
          }
        })
      },
      onError: (errors) => {
        submitSuccess.value = false
        submitMessage.value = 'Sorry, there was an error sending your message. Please try again.'
        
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
    submitMessage.value = 'Sorry, there was an error sending your message. Please try again.'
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