<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-primary-50 to-secondary-50 flex flex-col">
        <Head :title="t('booking_wizard.title')" />
        
        <!-- Navigation -->
        <nav class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <Link href="/dashboard" class="flex items-center space-x-2">
                    <img src="/images/logosavaclean.png" alt="SavaClean Logo" class="h-10 md:h-14 w-auto" />
                </Link>
            </div>
        </nav>

        <!-- Booking Form Container -->
        <div class="flex-1 flex items-start sm:items-center justify-center px-4 sm:px-6 lg:px-8 py-2 sm:py-4">
            <div class="w-full max-w-3xl">
                <!-- Card -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl p-5 m-1 sm:p-6 md:p-8 border border-white/20 overflow-hidden flex flex-col min-h-[500px] sm:min-h-[600px]">
                    <!-- Header -->
                    <div class="text-center mb-4 sm:mb-6">
                        <h2 class="text-xl sm:text-2xl font-bold text-primary mb-1">{{ t('booking_wizard.header') }}</h2>
                        <p class="text-slate-600 text-sm">{{ t('booking_wizard.subtitle') }}</p>
                    </div>

                    <!-- Progress Steps - DaisyUI Steps Component -->
                    <ul class="steps steps-horizontal w-full mb-6">
                        <li class="step" :class="{ 'step-primary': currentStep >= 1 }">
                            <span class="hidden sm:inline">{{ t('booking_wizard.steps.location_time') }}</span>
                            <span class="sm:hidden">{{ t('booking_wizard.steps.location') }}</span>
                        </li>
                        <li class="step" :class="{ 'step-primary': currentStep >= 2 }">
                            <span class="hidden sm:inline">{{ t('booking_wizard.steps.service_type') }}</span>
                            <span class="sm:hidden">{{ t('booking_wizard.steps.service') }}</span>
                        </li>
                        <li class="step" :class="{ 'step-primary': currentStep >= 3 }">
                            <span class="hidden sm:inline">{{ t('booking_wizard.steps.your_details') }}</span>
                            <span class="sm:hidden">{{ t('booking_wizard.steps.details') }}</span>
                        </li>
                        <li class="step" :class="{ 'step-primary': currentStep >= 4 }">
                            <span class="hidden sm:inline">{{ t('booking_wizard.steps.confirmation') }}</span>
                            <span class="sm:hidden">{{ t('booking_wizard.steps.confirm') }}</span>
                        </li>
                    </ul>

                    <!-- Wizard Container -->
                    <div class="relative flex-1 flex flex-col min-h-0">
                        <!-- Step 1: Location & Time -->
                        <div v-show="currentStep === 1" :inert="currentStep !== 1" class="flex flex-col min-h-full">
                                <div class="space-y-4 flex-1 px-1 pb-2 overflow-y-auto">
                                    <div class="text-center mb-4">
                                        <h3 class="text-lg font-semibold text-primary">{{ t('booking_wizard.step1.title') }}</h3>
                                        <p class="text-sm text-slate-600">{{ t('booking_wizard.step1.subtitle') }}</p>
                                    </div>

                                    <!-- City Dropdown -->
                                    <div>
                                        <label for="city" class="block text-primary-500 font-medium mb-1">{{ t('booking_wizard.step1.service_city') }}</label>
                                        <select 
                                            id="city"
                                            v-model="form.city_id" 
                                            class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                            required
                                        >
                                            <option disabled value="">
                                                {{ t('booking_wizard.step1.select_city') }}
                                            </option>
                                            <option 
                                                v-for="city in cities" 
                                                :key="city.id" 
                                                :value="city.id"
                                            >
                                                {{ city.flag }} {{ city.name }}
                                            </option>
                                        </select>
                                    </div>

                                    <!-- Address Input -->
                                    <div>
                                        <label for="address" class="block text-primary-500 font-medium mb-1">{{ t('booking_wizard.step1.service_address') }}</label>
                                        <input 
                                            id="address"
                                            v-model="form.address" 
                                            type="text" 
                                            placeholder="123 Main Street, Apt 4B"
                                            class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                            required
                                        />
                                    </div>

                                    <!-- Date Picker -->
                                    <div>
                                        <label for="date" class="block text-primary-500 font-medium mb-1">{{ t('booking_wizard.step1.preferred_date') }}</label>
                                        <DatePicker 
                                            v-model="form.date"
                                            :min="minDate"
                                            :max="maxDate"
                                            placeholder="Click to select a date"
                                        />
                                        <p class="text-sm text-gray-500 mt-1">{{ t('booking_wizard.step1.date_help') }}</p>
                                    </div>

                                    <!-- Time Picker -->
                                    <div>
                                        <label for="time" class="block text-primary-500 font-medium mb-1">
                                            {{ t('booking_wizard.step1.start_time') }}
                                            <span v-if="checkingAvailability" class="text-xs text-gray-500 ml-2">
                                                ({{ t('booking_wizard.step1.checking_availability') }})
                                            </span>
                                        </label>
                                        <select 
                                            id="time"
                                            v-model="form.time" 
                                            class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                            :disabled="checkingAvailability"
                                        >
                                            <option disabled value="">
                                                {{ checkingAvailability ? t('booking_wizard.step1.checking_availability') : t('booking_wizard.step1.select_time') }}
                                            </option>
                                            <option 
                                                v-for="time in availableTimes" 
                                                :key="time" 
                                                :value="time"
                                                :disabled="form.date && timeSlotAvailability[time] === false"
                                                :class="form.date && timeSlotAvailability[time] === false ? 'text-gray-400' : ''"
                                            >
                                                {{ time }}
                                                <span v-if="form.date && timeSlotAvailability[time] === false"> ({{ t('booking_wizard.step1.no_cleaners') }})</span>
                                                <span v-else-if="form.date && timeSlotAvailability[time] === true" class="text-green-600"> ✓</span>
                                            </option>
                                        </select>
                                        <p v-if="timeWasCleared" class="text-sm text-orange-600 mt-1">
                                            ⚠️ {{ t('booking_wizard.step1.time_unavailable') }}
                                        </p>
                                        <p v-if="Object.keys(timeSlotAvailability).length > 0 && Object.values(timeSlotAvailability).every(available => !available)" 
                                           class="text-sm text-red-600 mt-1">
                                            ⚠️ {{ t('booking_wizard.step1.no_cleaners_date') }}
                                        </p>
                                        <p v-if="form.errors.time" class="text-sm text-red-600 mt-1">
                                            {{ form.errors.time }}
                                        </p>
                                        <p v-if="refreshingAfterConflict" class="text-sm text-blue-600 mt-1 flex items-center">
                                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            🔄 {{ t('booking_wizard.step1.refreshing_availability') }}
                                        </p>
                                    </div>

                                    <!-- Hours Selector -->
                                    <div>
                                        <label class="block text-primary-500 font-medium mb-1">{{ t('booking_wizard.step1.number_of_hours') }}</label>
                                        <div class="flex gap-2">
                                            <button 
                                                v-for="hour in [2, 3, 4, 5]" 
                                                :key="hour"
                                                @click="isHourAvailable(hour) ? form.hours = hour : null"
                                                type="button"
                                                :disabled="!isHourAvailable(hour)"
                                                class="flex-1 px-4 py-2 rounded-xl font-medium transition-all"
                                                :class="[
                                                    form.hours === hour 
                                                        ? 'bg-gradient-to-r from-primary-500 to-secondary-300 text-white' 
                                                        : isHourAvailable(hour)
                                                            ? 'border-2 border-secondary-300 text-primary-500 hover:bg-secondary-50'
                                                            : 'border-2 border-gray-200 text-gray-400 cursor-not-allowed'
                                                ]"                                            >
                                                {{ hour }}h
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Next Button -->
                                <div class="flex justify-end mt-2 sm:mt-6 pb-2 px-1">
                                    <button
                                        @click="nextStep"
                                        type="button"
                                        class="px-4 sm:px-8 py-2 sm:py-3 bg-gradient-to-r from-primary-500 to-secondary-300 text-white rounded-xl font-medium hover:scale-[1.02] transform transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed flex items-center space-x-2 min-w-[100px] sm:min-w-[140px] justify-center text-sm sm:text-base"
                                        :disabled="!isStep1Valid"
                                    >
                                        <span>{{ t('booking_wizard.continue') }}</span>
                                        <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </button>
                                </div>
                        </div>

                        <!-- Step 2: Service Type -->
                        <div v-show="currentStep === 2" :inert="currentStep !== 2" class="flex flex-col min-h-full">
                                <div class="space-y-4 flex-1 px-1 pb-2 overflow-y-auto">
                                    <div class="text-center mb-4">
                                        <h3 class="text-lg font-semibold text-primary">{{ t('booking_wizard.step2.title') }}</h3>
                                        <p class="text-sm text-slate-600">{{ t('booking_wizard.step2.subtitle') }}</p>
                                    </div>

                                    <!-- Pricing Error Message -->
                                    <div v-if="pricingError" class="alert alert-error">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>{{ t('booking_wizard.step2.pricing_error') }}</span>
                                    </div>

                                    <!-- Service Options -->
                                    <div v-if="!pricingError" class="space-y-3 py-2">
                                        <label 
                                            v-for="service in services" 
                                            :key="service.id"
                                            class="card bg-base-100 shadow-md cursor-pointer hover:shadow-lg transition-shadow"
                                            :class="{ 'ring-2 ring-primary': form.serviceType === service.id }"
                                        >
                                            <div class="card-body p-4">
                                                <div class="flex items-start">
                                                    <input 
                                                        type="radio" 
                                                        v-model="form.serviceType" 
                                                        :value="service.id"
                                                        class="radio radio-primary mt-1"
                                                    />
                                                    <div class="ml-4 flex-1">
                                                        <h4 class="font-semibold text-lg">{{ service.name }}</h4>
                                                        <p class="text-sm text-slate-600 mt-1">{{ service.description }}</p>
                                                        <p class="text-primary font-semibold mt-2">{{ formatPrice(service.price) }}/hour</p>
                                                    </div>
                                                    <div class="text-3xl ml-4">{{ service.icon }}</div>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <!-- Navigation Buttons -->
                                <div class="flex justify-between gap-2 mt-2 sm:mt-6 pb-2 px-1">
                                    <button
                                        type="button"
                                        @click="prevStep"
                                        class="px-4 sm:px-8 py-2 sm:py-3 border-2 border-slate-300 text-slate-600 rounded-xl font-medium hover:bg-slate-50 transition-colors duration-200 flex items-center space-x-1 sm:space-x-2 min-w-[90px] sm:min-w-[140px] justify-center text-sm sm:text-base"
                                    >
                                        <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                        </svg>
                                        <span>{{ t('booking_wizard.back') }}</span>
                                    </button>

                                    <button
                                        @click="nextStep"
                                        type="button"
                                        class="px-4 sm:px-8 py-2 sm:py-3 bg-gradient-to-r from-primary-500 to-secondary-300 text-white rounded-xl font-medium hover:scale-[1.02] transform transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed flex items-center space-x-1 sm:space-x-2 min-w-[100px] sm:min-w-[140px] justify-center text-sm sm:text-base"
                                        :disabled="!form.serviceType"
                                    >
                                        <span>{{ t('booking_wizard.continue') }}</span>
                                        <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </button>
                                </div>
                        </div>

                        <!-- Step 3: Customer Details -->
                        <div v-show="currentStep === 3" :inert="currentStep !== 3" class="flex flex-col min-h-full">
                                <div class="space-y-4 flex-1 px-1 pb-2 overflow-y-auto">
                                    <div class="text-center mb-4">
                                        <h3 class="text-lg font-semibold text-primary">{{ t('booking_wizard.step3.title') }}</h3>
                                        <p class="text-sm text-slate-600">{{ t('booking_wizard.step3.subtitle') }}</p>
                                    </div>

                                    <!-- Name Input -->
                                    <div>
                                        <label for="name" class="block text-primary-500 font-medium mb-1">{{ t('booking_wizard.step3.full_name') }}</label>
                                        <input 
                                            id="name"
                                            v-model="form.name" 
                                            type="text" 
                                            placeholder="John Doe"
                                            class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                            required
                                        />
                                    </div>

                                    <!-- Phone Input -->
                                    <div>
                                        <label for="phone" class="block text-primary-500 font-medium mb-1">{{ t('booking_wizard.step3.phone_number') }}</label>
                                        <input 
                                            id="phone"
                                            v-model="form.phone" 
                                            type="tel" 
                                            placeholder="+1 (555) 123-4567"
                                            class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                            @input="handlePhoneInput"
                                            required
                                        />
                                    </div>

                                    <!-- Email Input -->
                                    <div>
                                        <label for="email" class="block text-primary-500 font-medium mb-1">{{ t('booking_wizard.step3.email_address') }}</label>
                                        <input 
                                            id="email"
                                            v-model="form.email" 
                                            type="email" 
                                            placeholder="john@example.com"
                                            :class="['mt-1 block w-full px-3 py-2.5 border rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all', 
                                                     form.email && !isValidEmail ? 'border-red-500' : 'border-gray-200']"
                                            required
                                        />
                                        <p v-if="form.email && !isValidEmail" class="text-sm text-red-500 mt-1">{{ t('booking_wizard.step3.email_invalid') }}</p>
                                    </div>

                                    <!-- Special Instructions -->
                                    <div>
                                        <label for="instructions" class="block text-primary-500 font-medium mb-1">{{ t('booking_wizard.step3.special_instructions') }}</label>
                                        <textarea 
                                            id="instructions"
                                            v-model="form.instructions" 
                                            class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all h-24"
                                            placeholder="Any specific requests or access instructions..."
                                        ></textarea>
                                    </div>
                                </div>

                                <!-- Navigation Buttons -->
                                <div class="flex justify-between gap-2 mt-2 sm:mt-6 pb-2 px-1">
                                    <button
                                        type="button"
                                        @click="prevStep"
                                        class="px-4 sm:px-8 py-2 sm:py-3 border-2 border-slate-300 text-slate-600 rounded-xl font-medium hover:bg-slate-50 transition-colors duration-200 flex items-center space-x-1 sm:space-x-2 min-w-[90px] sm:min-w-[140px] justify-center text-sm sm:text-base"
                                    >
                                        <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                        </svg>
                                        <span>{{ t('booking_wizard.back') }}</span>
                                    </button>

                                    <button
                                        @click="nextStep"
                                        type="button"
                                        class="px-4 sm:px-8 py-2 sm:py-3 bg-gradient-to-r from-primary-500 to-secondary-300 text-white rounded-xl font-medium hover:scale-[1.02] transform transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed flex items-center space-x-1 sm:space-x-2 min-w-[100px] sm:min-w-[140px] justify-center text-sm sm:text-base"
                                        :disabled="!isStep3Valid"
                                    >
                                        <span>{{ t('booking_wizard.step3.review_booking') }}</span>
                                        <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </button>
                                </div>
                        </div>

                        <!-- Step 4: Confirmation -->
                        <div v-show="currentStep === 4" :inert="currentStep !== 4" class="flex flex-col min-h-full">
                                <div class="space-y-4 flex-1 px-1 pb-2 overflow-y-auto">
                                    <div class="text-center mb-4">
                                        <h3 class="text-lg font-semibold text-primary">{{ t('booking_wizard.step4.title') }}</h3>
                                        <p class="text-sm text-slate-600">{{ t('booking_wizard.step4.subtitle') }}</p>
                                    </div>

                                    <!-- Booking Summary Card -->
                                    <div class="card bg-base-100 shadow-lg">
                                        <div class="card-body">
                                            <div class="space-y-3">
                                                <!-- Service Details -->
                                                <div class="flex justify-between items-start">
                                                    <div>
                                                        <p class="font-semibold">{{ currentStep >= 4 ? selectedService?.name : t('booking_wizard.step4.service_selection') }}</p>
                                                        <p class="text-sm text-slate-600">{{ currentStep >= 4 ? form.hours + ' ' + t('booking_wizard.step4.hours') : t('booking_wizard.step4.duration') }}</p>
                                                    </div>
                                                </div>

                                                <!-- City -->
                                                <div>
                                                    <p class="text-sm text-slate-600">{{ t('booking_wizard.step4.city') }}</p>
                                                    <p class="font-medium">{{ currentStep >= 4 && selectedCity ? selectedCity.display_name : t('booking_wizard.step4.to_be_selected') }}</p>
                                                </div>

                                                <!-- Date & Time -->
                                                <div>
                                                    <p class="text-sm text-slate-600">{{ t('booking_wizard.step4.date_time') }}</p>
                                                    <p class="font-medium">{{ currentStep >= 4 ? formatDate(form.date) + ' ' + t('booking_wizard.step4.at') + ' ' + form.time : t('booking_wizard.step4.to_be_selected') }}</p>
                                                </div>

                                                <!-- Address -->
                                                <div>
                                                    <p class="text-sm text-slate-600">{{ t('booking_wizard.step4.service_address') }}</p>
                                                    <p class="font-medium">{{ currentStep >= 4 ? form.address : t('booking_wizard.step4.to_be_provided') }}</p>
                                                </div>

                                                <!-- Contact Info -->
                                                <div>
                                                    <p class="text-sm text-slate-600">{{ t('booking_wizard.step4.contact_information') }}</p>
                                                    <p class="font-medium">{{ currentStep >= 4 ? form.name : t('booking_wizard.step4.your_details') }}</p>
                                                    <p class="text-sm">{{ currentStep >= 4 ? form.phone + ' • ' + form.email : t('booking_wizard.step4.contact_info') }}</p>
                                                </div>

                                                <!-- Special Instructions -->
                                                <div v-if="currentStep >= 4 && form.instructions">
                                                    <p class="text-sm text-slate-600">{{ t('booking_wizard.step4.special_instructions') }}</p>
                                                    <p class="text-sm">{{ form.instructions }}</p>
                                                </div>

                                                <!-- Total Price -->
                                                <div class="flex justify-between items-center text-lg">
                                                    <p class="font-bold">{{ t('booking_wizard.step4.total_amount') }}</p>
                                                    <p class="font-bold text-primary">{{ currentStep >= 4 ? formatPrice(totalPrice) : '---' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Terms Checkbox -->
                                    <div class="form-control">
                                        <label class="cursor-pointer flex items-center gap-3">
                                            <div class="flex-shrink-0">
                                                <Checkbox 
                                                    id="terms"
                                                    v-model:checked="form.termsAccepted" 
                                                    class="w-5 h-5 rounded border-gray-300 text-primary-500 focus:ring-0 focus:ring-offset-0"
                                                />
                                            </div>
                                            <div class="flex-1">
                                                <span class="label-text text-sm leading-relaxed">{{ t('booking_wizard.step4.terms_agreement') }}</span>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <!-- Navigation Buttons -->
                                <div class="flex justify-between gap-2 mt-2 sm:mt-6 pb-2 px-1">
                                    <button
                                        type="button"
                                        @click="prevStep"
                                        class="px-4 sm:px-8 py-2 sm:py-3 border-2 border-slate-300 text-slate-600 rounded-xl font-medium hover:bg-slate-50 transition-colors duration-200 flex items-center space-x-1 sm:space-x-2 min-w-[90px] sm:min-w-[140px] justify-center text-sm sm:text-base"
                                    >
                                        <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                        </svg>
                                        <span>{{ t('booking_wizard.back') }}</span>
                                    </button>

                                    <button
                                        @click="submitBooking"
                                        type="button"
                                        class="px-4 sm:px-8 py-2 sm:py-3 bg-gradient-to-r from-primary-500 to-secondary-300 text-white rounded-xl font-medium hover:scale-[1.02] transform transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed min-w-[100px] sm:min-w-[140px] justify-center text-sm sm:text-base"
                                        :disabled="!form.termsAccepted || form.processing"
                                    >
                                        <span v-if="!form.processing" class="flex items-center justify-center">{{ t('booking_wizard.step4.confirm_booking') }}</span>
                                        <span v-else class="flex items-center justify-center">
                                            <svg class="animate-spin -ml-1 mr-3 h-3 w-3 sm:h-4 sm:w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            Processing...
                                        </span>
                                    </button>
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3'
import { ref, computed, watch, nextTick } from 'vue'
import Checkbox from '@/Components/Checkbox.vue'
import DatePicker from '@/Components/DatePicker.vue'
import { useTranslations } from '@/Composables/useTranslations'

// Props
const props = defineProps({
    cities: {
        type: Array,
        default: () => []
    }
})

const { t } = useTranslations()

// Navigation state
const currentStep = ref(1)
const totalSteps = 4


// Service options - will be populated from city pricing API
const services = ref([])
const cityCurrency = ref('USD') // Default currency

// Available time slots
const availableTimes = ref([
    '8:00 AM', '9:00 AM', '10:00 AM', '11:00 AM',
    '12:00 PM', '1:00 PM', '2:00 PM', '3:00 PM',
    '4:00 PM', '5:00 PM', '6:00 PM', '7:00 PM',
    '8:00 PM'
])

// Form data
const form = useForm({
    // Step 1: Location & Time (includes city)
    city_id: '',
    address: '',
    date: '',
    time: '',
    hours: 2,
    
    // Step 2: Service Type
    serviceType: '',
    
    // Step 3: Customer Details
    name: '',
    phone: '',
    email: '',
    instructions: '',
    
    // Step 4: Terms
    termsAccepted: false
})

// Computed properties
const minDate = computed(() => {
    const tomorrow = new Date()
    tomorrow.setDate(tomorrow.getDate() + 1)
    return tomorrow.toISOString().split('T')[0]
})

const maxDate = computed(() => {
    const today = new Date()
    const oneMonthFromToday = new Date(today.getFullYear(), today.getMonth() + 1, today.getDate())
    return oneMonthFromToday.toISOString().split('T')[0]
})

const selectedService = computed(() => {
    return services.value.find(s => s.id === form.serviceType)
})

const selectedCity = computed(() => {
    return props.cities.find(c => c.id === form.city_id)
})

const totalPrice = computed(() => {
    if (!selectedService.value) return 0
    return selectedService.value.price * form.hours
})

// Validation
const isStep1Valid = computed(() => {
    // Check if all required fields are filled
    const fieldsValid = form.city_id && form.address && form.date && form.time && form.hours
    
    // If fields are not valid, return false
    if (!fieldsValid) return false
    
    // Check if the selected date is within valid range (between minDate and maxDate)
    if (form.date) {
        const selectedDate = new Date(form.date)
        const minDateObj = new Date(minDate.value)
        const maxDateObj = new Date(maxDate.value)
        
        if (selectedDate < minDateObj || selectedDate > maxDateObj) {
            return false
        }
    }
    
    // If we have availability data, check if selected time is available
    if (Object.keys(timeSlotAvailability.value).length > 0) {
        // Check if the selected time slot is available (true) or unavailable (false)
        return timeSlotAvailability.value[form.time] === true
    }
    
    // If we don't have availability data yet (still loading), consider it invalid
    return false
})

const isValidEmail = computed(() => {
    if (!form.email) return true // Don't show error for empty field
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
    return emailRegex.test(form.email)
})

const isStep3Valid = computed(() => {
    return form.name && form.phone && form.email && isValidEmail.value
})

// Availability checking
const timeSlotAvailability = ref({})
const checkingAvailability = ref(false)
const timeWasCleared = ref(false)
const refreshingAfterConflict = ref(false)

// All hour buttons are always clickable - let backend validation handle restrictions
const isHourAvailable = computed(() => {
    return (hour) => {
        return true // All hours always clickable
    }
})

// Client-side cache for availability data (5 minutes)
const availabilityCache = new Map()
const pricingCache = new Map()
const CACHE_DURATION = 5 * 60 * 1000 // 5 minutes in milliseconds

// Loading state for pricing
const loadingPricing = ref(false)
const pricingError = ref(false)

// Currency formatting
const formatPrice = (price) => {
    const currencySymbols = {
        'USD': '$',
        'EUR': '€',
        'GBP': '£'
    }
    const symbol = currencySymbols[cityCurrency.value] || cityCurrency.value
    return `${symbol}${price}`
}

const checkAvailability = async () => {
    if (!form.date || !form.hours || !form.city_id) return
    
    // Create cache key
    const cacheKey = `${form.date}_${form.hours}_${form.city_id}`
    const now = Date.now()
    
    // Check if we have cached data that's still valid
    const cached = availabilityCache.get(cacheKey)
    if (cached && (now - cached.timestamp) < CACHE_DURATION) {
        timeSlotAvailability.value = cached.data
        return
    }
    
    checkingAvailability.value = true
    
    try {
        const response = await fetch(`/api/availability?date=${form.date}&hours=${form.hours}&city_id=${form.city_id}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        
        const data = await response.json()
        if (data.success) {
            timeSlotAvailability.value = data.availability
            
            // Cache the result
            availabilityCache.set(cacheKey, {
                data: data.availability,
                timestamp: now
            })
        }
    } catch (error) {
        console.error('Error checking availability:', error)
        timeSlotAvailability.value = {}
    } finally {
        checkingAvailability.value = false
    }
}


// Force fresh availability check (bypasses cache)
const checkAvailabilityFresh = async () => {
    if (!form.date || !form.hours || !form.city_id) return
    
    // Clear cache for this combination to force fresh data
    const cacheKey = `${form.date}_${form.hours}_${form.city_id}`
    availabilityCache.delete(cacheKey)
    
    // Call regular availability check (will fetch fresh data since cache is cleared)
    await checkAvailability()
}

// Fetch city-specific pricing
const fetchCityPricing = async () => {
    if (!form.city_id) return
    
    // Check cache first
    const cacheKey = `pricing_${form.city_id}`
    const now = Date.now()
    
    const cached = pricingCache.get(cacheKey)
    if (cached && (now - cached.timestamp) < CACHE_DURATION) {
        services.value = cached.data
        cityCurrency.value = cached.currency || 'USD'
        return
    }
    
    loadingPricing.value = true
    pricingError.value = false
    
    try {
        const response = await fetch(`/api/city-pricing/${form.city_id}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        
        if (!response.ok) {
            throw new Error('Failed to fetch pricing')
        }
        
        const data = await response.json()
        if (data.success) {
            services.value = data.data.services
            cityCurrency.value = data.data.currency || 'USD'
            
            // Cache the result
            pricingCache.set(cacheKey, {
                data: data.data.services,
                currency: data.data.currency || 'USD',
                timestamp: now
            })
            pricingError.value = false
        } else {
            throw new Error('Invalid pricing data')
        }
    } catch (error) {
        console.error('Error fetching city pricing:', error)
        pricingError.value = true
        services.value = []
    } finally {
        loadingPricing.value = false
    }
}

// Watch for city changes to fetch pricing
watch(() => form.city_id, async (newCity) => {
    if (newCity) {
        await fetchCityPricing()
    }
})

// Watch for date, hours, or city changes to update availability
watch([() => form.date, () => form.hours, () => form.city_id], async () => {
    if (form.date && form.hours && form.city_id) {
        await checkAvailability()
        
        // After checking availability, clear the selected time if it's no longer available
        if (form.time && timeSlotAvailability.value[form.time] === false) {
            form.time = ''
            timeWasCleared.value = true
            
            // Clear the notification after 5 seconds
            setTimeout(() => {
                timeWasCleared.value = false
            }, 5000)
        }
    }
})

// Watch for time selection changes to clear the warning
watch(() => form.time, () => {
    if (form.time) {
        timeWasCleared.value = false
    }
})

// Date formatting
const formatDate = (date) => {
    if (!date) return ''
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }
    return new Date(date).toLocaleDateString(undefined, options)
}

// Submit booking with error handling
const submitBooking = () => {
    form.post(route('booking.store'), {
        onError: (errors) => {
            // If there's a time slot or city error, scroll back to step 1
            if (errors.time || errors.city_id) {
                currentStep.value = 1
                
                // Clear the selected time since it's likely no longer available
                form.time = ''
                
                // Automatically refresh availability to show updated time slots
                refreshingAfterConflict.value = true
                
                // Small delay to ensure DOM is updated, then fetch fresh availability
                setTimeout(async () => {
                    await checkAvailabilityFresh()
                    refreshingAfterConflict.value = false
                }, 500)
            }
        }
    })
}


// Phone input handler - only allow numbers and common phone characters
const handlePhoneInput = (event) => {
    // Allow: numbers, spaces, dashes, parentheses, plus sign
    const allowedChars = /[0-9\s\-\(\)\+]/g
    const cleaned = event.target.value.match(allowedChars)
    form.phone = cleaned ? cleaned.join('') : ''
}

// Controlled step navigation with validation
const nextStep = () => {
    if (currentStep.value === 1 && !isStep1Valid.value) {
        return // Block navigation if step 1 is invalid
    }
    if (currentStep.value === 2 && !form.serviceType) {
        return // Block navigation if no service selected
    }
    if (currentStep.value === 3 && !isStep3Valid.value) {
        return // Block navigation if step 3 is invalid
    }
    
    if (currentStep.value < totalSteps) {
        currentStep.value++
    }
}

const prevStep = () => {
    if (currentStep.value > 1) {
        currentStep.value--
    }
}
</script>

<style scoped>
/* Custom glassmorphism effect */
.backdrop-blur-sm {
    backdrop-filter: blur(10px);
}

/* Smooth step transitions */
[style*="transform"] {
    transition: transform 0.3s ease-out;
}

/* Ensure proper mobile layout */
@media (max-height: 700px) {
    .min-h-\[500px\] {
        min-height: 400px;
    }
}

/* DaisyUI customizations */
.input:focus,
.select:focus,
.textarea:focus {
    box-shadow: 0 0 0 2px hsl(var(--s) / 0.2);
}

/* Force light theme for all daisyUI components */
.input,
.select,
.textarea,
.btn-outline {
    background-color: white !important;
    color: #1f2937 !important;
}

.input::placeholder,
.textarea::placeholder {
    color: #9ca3af !important;
}

.card {
    background-color: rgba(255, 255, 255, 0.9) !important;
}

.label-text {
    color: #004AAD !important;
}

/* Make steps use our primary blue color */
.step.step-primary::before {
    background-color: #004AAD !important;
    border-color: #004AAD !important;
}

.step.step-primary::after {
    background-color: #004AAD !important;
}

.step.step-primary {
    color: #004AAD !important;
}

/* Remove border from step icons */
.steps .step > .step-icon,
.steps .step:not(:has(.step-icon)):after {
    border: none !important;
}

/* Fix radio button colors to use our theme */
.radio.radio-primary {
    --input-color: #004AAD !important;
    border-color: #004AAD !important;
    --chkbg: #004AAD !important;
    --bc: #004AAD !important;
}

.radio.radio-primary:checked {
    background-color: white;
    border-color: #004AAD !important;
    background-image: none !important;
}

.radio.radio-primary:checked::after {
    background-color: #004AAD !important;
}

.radio.radio-primary:focus {
    outline: none !important;
    box-shadow: none !important;
}

/* Fix selected service card ring color */
.ring-primary {
    --tw-ring-color: #004AAD !important;
}

</style>