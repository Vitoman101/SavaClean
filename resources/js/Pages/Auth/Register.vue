<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import Checkbox from '@/Components/Checkbox.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref, computed, reactive } from 'vue';

const currentStep = ref(1);
const totalSteps = 2;

const form = useForm({
    first_name: '',
    last_name: '',
    email: '',
    phone: '',
    password: '',
    password_confirmation: '',
    address: '',
    city: '',
    zip_code: '',
    terms_accepted: false,
});

const step1Errors = reactive({
    first_name: '',
    last_name: '',
    email: '',
    phone: '',
    password: '',
    password_confirmation: '',
});

const validateStep1 = () => {
    // Clear previous errors
    Object.keys(step1Errors).forEach(key => step1Errors[key] = '');
    
    let hasErrors = false;
    
    // First name validation
    if (!form.first_name.trim()) {
        step1Errors.first_name = 'First name is required';
        hasErrors = true;
    } else if (form.first_name.length > 255) {
        step1Errors.first_name = 'First name must not exceed 255 characters';
        hasErrors = true;
    }
    
    // Last name validation
    if (!form.last_name.trim()) {
        step1Errors.last_name = 'Last name is required';
        hasErrors = true;
    } else if (form.last_name.length > 255) {
        step1Errors.last_name = 'Last name must not exceed 255 characters';
        hasErrors = true;
    }
    
    // Email validation
    if (!form.email.trim()) {
        step1Errors.email = 'Email is required';
        hasErrors = true;
    } else {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(form.email)) {
            step1Errors.email = 'Please enter a valid email address';
            hasErrors = true;
        } else if (form.email.length > 255) {
            step1Errors.email = 'Email must not exceed 255 characters';
            hasErrors = true;
        }
    }
    
    // Phone validation
    if (!form.phone.trim()) {
        step1Errors.phone = 'Phone number is required';
        hasErrors = true;
    } else if (form.phone.length > 20) {
        step1Errors.phone = 'Phone number must not exceed 20 characters';
        hasErrors = true;
    }
    
    // Password validation
    if (!form.password) {
        step1Errors.password = 'Password is required';
        hasErrors = true;
    } else if (form.password.length < 8) {
        step1Errors.password = 'Password must be at least 8 characters long';
        hasErrors = true;
    }
    
    // Password confirmation validation
    if (!form.password_confirmation) {
        step1Errors.password_confirmation = 'Password confirmation is required';
        hasErrors = true;
    } else if (form.password !== form.password_confirmation) {
        step1Errors.password_confirmation = 'Passwords do not match';
        hasErrors = true;
    }
    
    return !hasErrors;
};

const isStep1Valid = computed(() => {
    return form.first_name && 
           form.last_name && 
           form.email && 
           form.phone && 
           form.password && 
           form.password_confirmation;
});

const nextStep = () => {
    if (currentStep.value < totalSteps) {
        if (validateStep1()) {
            currentStep.value++;
        }
    }
};

const prevStep = () => {
    if (currentStep.value > 1) {
        currentStep.value--;
    }
};

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-primary-50 to-secondary-50 flex flex-col">
        <Head title="Register" />
        
        <!-- Navigation -->
        <nav class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <Link href="/" class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-gradient-to-r from-primary-500 to-secondary-300 rounded-lg flex items-center justify-center shadow-lg">
                        <span class="text-white font-bold text-xl">✨</span>
                    </div>
                    <span class="text-2xl font-bold text-primary-500">SavaClean</span>
                </Link>
                <div class="space-x-4">
                    <Link :href="route('login')" class="text-slate-600 hover:text-primary-500 font-medium transition-colors">Login</Link>
                </div>
            </div>
        </nav>

        <!-- Register Form Container -->
        <div class="flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-8 py-2 sm:py-4">
            <div class="w-full max-w-2xl">
                <!-- Card -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl p-4 sm:p-6 md:p-8 border border-white/20 overflow-hidden flex flex-col">
                    <!-- Header -->
                    <div class="text-center mb-4 sm:mb-6">
                        <h2 class="text-xl sm:text-2xl font-bold text-primary-500 mb-1">Create Your Account</h2>
                        <p class="text-slate-600 text-sm">Join SavaClean and book your first cleaning today</p>
                    </div>

                    <!-- Progress Bar -->
                    <div class="mb-4 sm:mb-6">
                        <div class="flex items-center justify-between text-sm text-slate-600 mb-2">
                            <span :class="currentStep >= 1 ? 'text-primary-500 font-medium' : ''">Personal Info</span>
                            <span :class="currentStep >= 2 ? 'text-primary-500 font-medium' : ''">Service Address</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div 
                                class="bg-gradient-to-r from-primary-500 to-secondary-300 h-2 rounded-full transition-all duration-500 ease-out"
                                :style="{ width: (currentStep / totalSteps) * 100 + '%' }"
                            ></div>
                        </div>
                        <div class="text-center mt-2 text-sm text-slate-500">
                            Step {{ currentStep }} of {{ totalSteps }}
                        </div>
                    </div>

                    <!-- Wizard Container -->
                    <div class="relative overflow-hidden flex-1 flex flex-col">
                        <div 
                            class="flex flex-1"
                            :style="{ transform: `translateX(-${(currentStep - 1) * 100}%)` }"
                        >
                            <!-- Step 1: Personal Information -->
                            <div class="w-full flex-shrink-0 flex flex-col">
                                <div class="space-y-3 sm:space-y-4 flex-1 px-1">
                                    <div class="text-center mb-3 sm:mb-4">
                                        <h3 class="text-base sm:text-lg font-semibold text-primary-500">Personal Information</h3>
                                        <p class="text-slate-600 text-sm">Tell us about yourself</p>
                                    </div>

                                    <!-- Name Row -->
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <InputLabel for="first_name" value="First Name" class="text-primary-500 font-medium mb-1" />
                                            <TextInput
                                                id="first_name"
                                                type="text"
                                                class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                                v-model="form.first_name"
                                                required
                                                autofocus
                                                autocomplete="given-name"
                                                placeholder="John"
                                            />
                                            <InputError class="mt-1" :message="step1Errors.first_name || form.errors.first_name" />
                                        </div>

                                        <div>
                                            <InputLabel for="last_name" value="Last Name" class="text-primary-500 font-medium mb-1" />
                                            <TextInput
                                                id="last_name"
                                                type="text"
                                                class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                                v-model="form.last_name"
                                                required
                                                autocomplete="family-name"
                                                placeholder="Doe"
                                            />
                                            <InputError class="mt-1" :message="step1Errors.last_name || form.errors.last_name" />
                                        </div>
                                    </div>

                                    <!-- Contact Row -->
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <InputLabel for="email" value="Email" class="text-primary-500 font-medium mb-1" />
                                            <TextInput
                                                id="email"
                                                type="email"
                                                class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                                v-model="form.email"
                                                required
                                                autocomplete="email"
                                                placeholder="john@example.com"
                                            />
                                            <InputError class="mt-1" :message="step1Errors.email || form.errors.email" />
                                        </div>

                                        <div>
                                            <InputLabel for="phone" value="Phone Number" class="text-primary-500 font-medium mb-1" />
                                            <TextInput
                                                id="phone"
                                                type="tel"
                                                class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                                v-model="form.phone"
                                                required
                                                autocomplete="tel"
                                                placeholder="+1 (555) 123-4567"
                                            />
                                            <InputError class="mt-1" :message="step1Errors.phone || form.errors.phone" />
                                        </div>
                                    </div>

                                    <!-- Password Section -->
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <InputLabel for="password" value="Password" class="text-primary-500 font-medium mb-1" />
                                            <TextInput
                                                id="password"
                                                type="password"
                                                class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                                v-model="form.password"
                                                required
                                                autocomplete="new-password"
                                                placeholder="••••••••"
                                            />
                                            <InputError class="mt-1" :message="step1Errors.password || form.errors.password" />
                                            <p class="text-sm text-slate-500 mt-1">Password must be at least 8 characters long</p>
                                        </div>

                                        <div>
                                            <InputLabel for="password_confirmation" value="Confirm Password" class="text-primary-500 font-medium mb-1" />
                                            <TextInput
                                                id="password_confirmation"
                                                type="password"
                                                class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                                v-model="form.password_confirmation"
                                                required
                                                autocomplete="new-password"
                                                placeholder="••••••••"
                                            />
                                            <InputError class="mt-1" :message="step1Errors.password_confirmation || form.errors.password_confirmation" />
                                        </div>
                                    </div>

                                </div>
                                
                                <!-- Next Button - Bottom Right -->
                                <div class="flex justify-end mt-4 sm:mt-6">
                                    <button
                                        type="button"
                                        @click="nextStep"
                                        class="px-6 sm:px-8 py-2.5 sm:py-3 bg-gradient-to-r from-primary-500 to-secondary-300 text-white rounded-xl font-medium hover:scale-[1.02] transform transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed flex items-center space-x-2 min-w-[120px] sm:min-w-[140px] justify-center text-sm sm:text-base"
                                        :disabled="!isStep1Valid"
                                    >
                                        <span>Continue</span>
                                        <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Step 2: Service Address -->
                            <div class="w-full flex-shrink-0 flex flex-col">
                                <div class="space-y-3 sm:space-y-4 flex-1 px-1">
                                    <div class="text-center mb-3 sm:mb-4">
                                        <h3 class="text-base sm:text-lg font-semibold text-primary-500">Service Address</h3>
                                        <p class="text-slate-600 text-sm">Where should we clean?</p>
                                    </div>

                                    <div>
                                        <InputLabel for="address" value="Street Address" class="text-primary-500 font-medium mb-1" />
                                        <TextInput
                                            id="address"
                                            type="text"
                                            class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                            v-model="form.address"
                                            required
                                            autocomplete="street-address"
                                            placeholder="123 Main Street, Apt 4B"
                                        />
                                        <InputError class="mt-1" :message="form.errors.address" />
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <InputLabel for="city" value="City" class="text-primary-500 font-medium mb-1" />
                                            <TextInput
                                                id="city"
                                                type="text"
                                                class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                                v-model="form.city"
                                                required
                                                autocomplete="address-level2"
                                                placeholder="New York"
                                            />
                                            <InputError class="mt-1" :message="form.errors.city" />
                                        </div>

                                        <div>
                                            <InputLabel for="zip_code" value="ZIP Code" class="text-primary-500 font-medium mb-1" />
                                            <TextInput
                                                id="zip_code"
                                                type="text"
                                                class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                                v-model="form.zip_code"
                                                required
                                                autocomplete="postal-code"
                                                placeholder="10001"
                                            />
                                            <InputError class="mt-1" :message="form.errors.zip_code" />
                                        </div>
                                    </div>

                                    <!-- Terms and Conditions -->
                                    <div class="flex items-start">
                                        <Checkbox 
                                            id="terms" 
                                            name="terms" 
                                            v-model:checked="form.terms_accepted" 
                                            class="mt-1 rounded border-gray-300 text-primary-500 focus:ring-secondary-300" 
                                        />
                                        <label for="terms" class="ms-3 text-sm text-slate-600">
                                            I agree to the 
                                            <Link href="#" class="text-primary-500 hover:text-secondary-300 font-medium">Terms of Service</Link>
                                            and 
                                            <Link href="#" class="text-primary-500 hover:text-secondary-300 font-medium">Privacy Policy</Link>
                                        </label>
                                    </div>
                                    <InputError class="mt-2" :message="form.errors.terms_accepted" />
                                </div>

                                <!-- Navigation Buttons - Bottom Corners -->
                                <div class="flex justify-between mt-4 sm:mt-6">
                                    <button
                                        type="button"
                                        @click="prevStep"
                                        class="px-6 sm:px-8 py-2.5 sm:py-3 border-2 border-slate-300 text-slate-600 rounded-xl font-medium hover:bg-slate-50 transition-colors duration-200 flex items-center space-x-2 min-w-[120px] sm:min-w-[140px] justify-center text-sm sm:text-base"
                                    >
                                        <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                        </svg>
                                        <span>Back</span>
                                    </button>

                                    <button
                                        type="submit"
                                        @click="submit"
                                        class="px-6 sm:px-8 py-2.5 sm:py-3 bg-gradient-to-r from-primary-500 to-secondary-300 text-white rounded-xl font-medium hover:scale-[1.02] transform transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed min-w-[120px] sm:min-w-[140px] justify-center text-sm sm:text-base"
                                        :disabled="form.processing || !form.terms_accepted"
                                    >
                                        <span v-if="!form.processing" class="flex items-center justify-center">Create Account</span>
                                        <span v-else class="flex items-center justify-center">
                                            <svg class="animate-spin -ml-1 mr-3 h-3 w-3 sm:h-4 sm:w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            Creating...
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Login Link -->
                    <div class="text-center mt-3 sm:mt-4">
                        <p class="text-slate-600 text-sm">
                            Already have an account? 
                            <Link :href="route('login')" class="text-primary-500 hover:text-secondary-300 font-medium transition-colors">
                                Sign in
                            </Link>
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</template>

<style scoped>
/* Custom glassmorphism effect */
.backdrop-blur-sm {
    backdrop-filter: blur(10px);
}

/* Smooth transitions for interactive elements */
input:focus {
    transition: all 0.3s ease;
}

/* Mobile-first responsive design */
@media (max-width: 640px) {
    .container {
        padding-left: 1rem;
        padding-right: 1rem;
    }
}
</style>