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
          <img src="/images/logosavaclean.png" alt="SavaClean Logo" class="h-16 w-auto" />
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
              i to je to.
            </span>
          </h1>
          <ul class="text-base text-slate-600 mb-8 max-w-2xl mx-auto leading-relaxed text-left list-disc list-inside space-y-3">
            <li><strong>Tap:</strong> Book now to choose your preferred cleaning service at your own convenience.</li>
            <li><strong>Schedule:</strong> Pick your dates and duration of cleaning. Fill in the booking details and any special instructions. CleanPro is immediately notified of your booking.</li>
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
              <span>Hassle-Free</span>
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
        <p class="text-xl text-slate-600 max-w-2xl mx-auto">E-mail your enquiries or feedback to info@savaclean.com</p>
      </div>

      <div class="max-w-4xl mx-auto">
        <div class="space-y-4">
          <!-- FAQ Item 1 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(0)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">What services do you offer?</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 0 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 0" class="px-6 pb-5">
              <p class="text-slate-600 leading-relaxed">
                SavaClean offers general cleaning and deep cleaning services for your home. Through our digital-based platform, we make cleaning services more accessible to both clients (including Airbnb owners) and CleanPros.<br><br>
                As the platform grows over time, we aim to expand the range of services and areas. Please contact SavaClean at <a href="mailto:info@savaclean.com" class="text-primary-500 hover:underline">info@savaclean.com</a> for more information.
              </p>
            </div>
          </div>

          <!-- FAQ Item 2 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(1)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">Why should I book cleaning services from SavaClean instead of elsewhere?</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 1 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 1" class="px-6 pb-5">
              <div class="text-slate-600 leading-relaxed space-y-3">
                <p><strong>✔︎ Hassle-free:</strong> Instant booking process, no back-and-forth emails or calls from agencies to provide quotations</p>
                <p><strong>✔︎ Flexible:</strong> Book a cleaning session anytime you need at your fingertips.</p>
                <p><strong>✔︎ Affordable:</strong> You can engage CleanPros repeatedly with transparent pricing.</p>
                <p>"Tap, Schedule, Sparkle i to je to." SavaClean is Montenegro's first digital cleaning booking platform. SavaClean was originally developed to fulfill its mission in providing clients with hassle-free cleaning services through an accessible digital cleaning service platform while empowering people to build their lives through honest work.</p>
              </div>
            </div>
          </div>

          <!-- FAQ Item 3 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(2)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">Are your CleanPros trained and background-checked?</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 2 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 2" class="px-6 pb-5">
              <p class="text-slate-600 leading-relaxed">
                Yes. All CleanPros on our platform undergo identity verification, screening, and onboarding to ensure they meet quality and safety standards. While most CleanPros are experienced, we also offer them training to support service delivery.
              </p>
            </div>
          </div>

          <!-- FAQ Item 4 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(3)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">Do I need to provide cleaning supplies?</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 3 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 3" class="px-6 pb-5">
              <p class="text-slate-600 leading-relaxed">
                Our CleanPros use available cleaning supplies at home. Refer to Cleaning Supplies List for our CleanPros to readily use and perform tasks more efficiently. Our resourceful CleanPros are also trained to make homemade cleaners out of common kitchen ingredients.<br><br>
                If you are unable to provide any cleaning supplies, please indicate on "Special Instructions" of your booking form that you request your CleanPro to bring theirs or purchase (subject to additional costs).
              </p>
            </div>
          </div>

          <!-- FAQ Item 5 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(4)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">Can I request the same CleanPro again?</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 4 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 4" class="px-6 pb-5">
              <p class="text-slate-600 leading-relaxed">
                Yes, subject to your CleanPro's availability. Kindly request your preferred CleanPro under "Special Instructions" of your booking form.
              </p>
            </div>
          </div>

          <!-- Booking & Payment Section Header -->
          <div class="mt-8 mb-4">
            <h3 class="text-xl font-bold text-primary-600 text-center">BOOKING & PAYMENT FAQs</h3>
          </div>

          <!-- FAQ Item 6 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(5)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">How do I book a cleaning service?</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 5 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 5" class="px-6 pb-5">
              <p class="text-slate-600 leading-relaxed">
                Simply create an account on our website, fill in the booking form and submit. You'll get matched with a CleanPro available in your area. Tap, schedule, sparkle i to je to.
              </p>
            </div>
          </div>

          <!-- FAQ Item 7 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(6)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">How do I pay for cleaning service?</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 6 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 6" class="px-6 pb-5">
              <p class="text-slate-600 leading-relaxed">
                Payment is due on the same day as your cleaning session. You will receive the payment details beforehand, and you can pay your CleanPro directly via cash or bank transfer.<br><br>
                Note: Special packages (such as Airbnb Partner Package) may have a different payment arrangement. In those cases, SavaClean will inform you and your CleanPro of the payment arrangement in advance.
              </p>
            </div>
          </div>

          <!-- FAQ Item 8 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(7)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">How are the prices and cleaning times determined?</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 7 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 7" class="px-6 pb-5">
              <p class="text-slate-600 leading-relaxed">
                Our services are priced based on the type of cleaning and number of booking hours (minimum 2hours). Prices are transparent with no hidden charges.<br><br>
                If the cleaning on-site requires more time than what was booked, you may ask your CleanPro to extend the service subject to his/her availability. For transparency, all time extensions must be reported to SavaClean to ensure proper billing. Additional time will be charged at an hourly rate under the type of service (refer to Price List)
              </p>
            </div>
          </div>

          <!-- FAQ Item 9 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(8)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">Are there cancellation or rescheduling fees?</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 8 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 8" class="px-6 pb-5">
              <p class="text-slate-600 leading-relaxed">
                You can cancel or reschedule free of charge up to 24 hours before your scheduled appointment by contacting SavaClean directly. Cancellations within 24 hours may incur a late fee imposed in the next booking.<br><br>
                To respect our CleanPro's time and dedication, repeated cancellations within 24hours would incur account penalties and reduced priority for future bookings.
              </p>
            </div>
          </div>

          <!-- Safety Section Header -->
          <div class="mt-8 mb-4">
            <h3 class="text-xl font-bold text-primary-600 text-center">SAFETY FAQs</h3>
          </div>

          <!-- FAQ Item 10 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(9)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">What happens if something is damaged or valuable is lost during the cleaning?</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 9 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 9" class="px-6 pb-5">
              <p class="text-slate-600 leading-relaxed">
                To prevent such rare incidents, we strongly encourage you to remove or lock any valuable/fragile possessions away before your cleaning session. Please inform your CleanPro of areas to avoid cleaning, or decorative pieces to handle with care.<br><br>
                While CleanPros are independent contractors, we take such incidents seriously. Please report any damage/loss as soon as possible. We will work with them to resolve the issue promptly.<br><br>
                Do note that solicitation of services outside the platform is NOT allowed. SavaClean platform cannot take responsibility for incidents or issues that occur outside our knowledge and system.
              </p>
            </div>
          </div>

          <!-- FAQ Item 11 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(10)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">Are the CleanPros insured?</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 10 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 10" class="px-6 pb-5">
              <p class="text-slate-600 leading-relaxed">
                We strongly encourage all CleanPros to carry work insurance. While many CleanPros obtain such coverage, insurance status may vary for each CleanPro.
              </p>
            </div>
          </div>

          <!-- CleanPro Section Header -->
          <div class="mt-8 mb-4">
            <h3 class="text-xl font-bold text-primary-600 text-center">CLEANPRO FAQs</h3>
          </div>

          <!-- FAQ Item 12 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(11)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">What are the minimum job requirements for CleanPro?</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 11 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 11" class="px-6 pb-5">
              <p class="text-slate-600 leading-relaxed">
                If you align with our mission and "SAFWA" values, you are welcome to apply! Join us as a freelance CleanPro - whether you are a student, homemaker or working professional looking to earn extra income. Fill up the application form here. Please indicate your availability and commitment period as accurately as possible.
              </p>
            </div>
          </div>

          <!-- FAQ Item 13 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(12)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">How do I become a CleanPro on the platform?</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 12 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 12" class="px-6 pb-5">
              <p class="text-slate-600 leading-relaxed">
                Join us by submitting the application form here. After a successful screening process, you will complete online onboarding. Once onboarded, you officially join the platform, ready to receive assignments!
              </p>
            </div>
          </div>

          <!-- Other Questions Section Header -->
          <div class="mt-8 mb-4">
            <h3 class="text-xl font-bold text-primary-600 text-center">OTHER COMMON QUESTIONS</h3>
          </div>

          <!-- FAQ Item 14 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(13)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">Do you offer recurring cleaning services?</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 13 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 13" class="px-6 pb-5">
              <p class="text-slate-600 leading-relaxed">
                Yes! You can schedule weekly, bi-weekly, or monthly cleanings in advance with our booking form. You can also request under "Special Instructions" in the booking form and we will arrange accordingly.
              </p>
            </div>
          </div>

          <!-- FAQ Item 15 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(14)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">Can I tip the CleanPro?</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 14 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 14" class="px-6 pb-5">
              <p class="text-slate-600 leading-relaxed">
                Tipping is optional and you can tip in cash directly to your CleanPro after the service is completed. 100% of your tips go to your CleanPro.<br><br>
                Do note that solicitation of services outside the platform is NOT allowed. SavaClean platform cannot take responsibility for incidents or issues that occur outside our knowledge and system.
              </p>
            </div>
          </div>

          <!-- FAQ Item 16 -->
          <div class="faq-item bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
            <button @click="toggleFaq(15)" class="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50/50 transition-colors">
              <h3 class="text-lg font-semibold text-primary-600">Is this service available in my city?</h3>
              <svg class="w-6 h-6 text-primary-500 transition-transform duration-300" :class="{ 'rotate-180': activeFaq === 15 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-show="activeFaq === 15" class="px-6 pb-5">
              <p class="text-slate-600 leading-relaxed">
                Enter your city during booking to check availability in your area. We're currently working on expanding to major cities, and internationally.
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
                  <h3 class="text-lg font-semibold text-primary-600 mb-3">Respect</h3>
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
                    We support not only professional cleaners, but also individuals navigating job loss or life transitions to earn meaningful income towards their success.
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
          <h2 class="text-4xl font-bold text-primary-500 mb-4">Contact us</h2>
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
