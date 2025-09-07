<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import Checkbox from '@/Components/Checkbox.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref, computed, reactive } from 'vue';
import { useTranslations } from '@/Composables/useTranslations';

const { t } = useTranslations();

const currentStep = ref(1);
const showTermsModal = ref(false);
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
        step1Errors.first_name = t('register.validation.first_name_required');
        hasErrors = true;
    } else if (form.first_name.length > 255) {
        step1Errors.first_name = t('register.validation.first_name_max');
        hasErrors = true;
    }
    
    // Last name validation
    if (!form.last_name.trim()) {
        step1Errors.last_name = t('register.validation.last_name_required');
        hasErrors = true;
    } else if (form.last_name.length > 255) {
        step1Errors.last_name = t('register.validation.last_name_max');
        hasErrors = true;
    }
    
    // Email validation
    if (!form.email.trim()) {
        step1Errors.email = t('register.validation.email_required');
        hasErrors = true;
    } else {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(form.email)) {
            step1Errors.email = t('register.validation.email_invalid');
            hasErrors = true;
        } else if (form.email.length > 255) {
            step1Errors.email = t('register.validation.email_max');
            hasErrors = true;
        }
    }
    
    // Phone validation
    if (!form.phone.trim()) {
        step1Errors.phone = t('register.validation.phone_required');
        hasErrors = true;
    } else if (form.phone.length > 20) {
        step1Errors.phone = t('register.validation.phone_max');
        hasErrors = true;
    }
    
    // Password validation
    if (!form.password) {
        step1Errors.password = t('register.validation.password_required');
        hasErrors = true;
    } else if (form.password.length < 8) {
        step1Errors.password = t('register.validation.password_min');
        hasErrors = true;
    }
    
    // Password confirmation validation
    if (!form.password_confirmation) {
        step1Errors.password_confirmation = t('register.validation.password_confirmation_required');
        hasErrors = true;
    } else if (form.password !== form.password_confirmation) {
        step1Errors.password_confirmation = t('register.validation.passwords_not_match');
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
        <Head :title="t('register.title')" />
        
        <!-- Navigation -->
        <nav class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <Link href="/" class="flex items-center space-x-2">
                    <img src="/images/logosavaclean.png" alt="SavaClean Logo" class="h-10 md:h-14 w-auto" />
                </Link>
                <div class="space-x-4">
                    <Link :href="route('login')" class="text-slate-600 hover:text-primary-500 font-medium transition-colors">{{ t('nav.login') }}</Link>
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
                        <h2 class="text-xl sm:text-2xl font-bold text-primary-500 mb-1">{{ t('register.header') }}</h2>
                        <p class="text-slate-600 text-sm">{{ t('register.subtitle') }}</p>
                    </div>

                    <!-- Progress Bar -->
                    <div class="mb-4 sm:mb-6">
                        <div class="flex items-center justify-between text-sm text-slate-600 mb-2">
                            <span :class="currentStep >= 1 ? 'text-primary-500 font-medium' : ''">{{ t('register.steps.personal_info') }}</span>
                            <span :class="currentStep >= 2 ? 'text-primary-500 font-medium' : ''">{{ t('register.steps.service_address') }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div 
                                class="bg-gradient-to-r from-primary-500 to-secondary-300 h-2 rounded-full transition-all duration-500 ease-out"
                                :style="{ width: (currentStep / totalSteps) * 100 + '%' }"
                            ></div>
                        </div>
                        <div class="text-center mt-2 text-sm text-slate-500">
{{ t('register.steps.step_counter', { current: currentStep, total: totalSteps }) }}
                        </div>
                    </div>

                    <!-- Wizard Container -->
                    <div class="relative overflow-hidden flex-1 flex flex-col">
                        <div 
                            class="flex flex-1"
                            :style="{ transform: `translateX(-${(currentStep - 1) * 100}%)` }"
                        >
                            <!-- Step 1: Personal Information -->
                            <div class="w-full flex-shrink-0 flex flex-col" :inert="currentStep !== 1">
                                <div class="space-y-3 sm:space-y-4 flex-1 px-1">
                                    <div class="text-center mb-3 sm:mb-4">
                                        <h3 class="text-base sm:text-lg font-semibold text-primary-500">{{ t('register.step1.title') }}</h3>
                                        <p class="text-slate-600 text-sm">{{ t('register.step1.subtitle') }}</p>
                                    </div>

                                    <!-- Name Row -->
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <InputLabel for="first_name" :value="t('register.step1.first_name')" class="text-primary-500 font-medium mb-1" />
                                            <TextInput
                                                id="first_name"
                                                type="text"
                                                class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                                v-model="form.first_name"
                                                required
                                                autofocus
                                                autocomplete="given-name"
                                                :placeholder="t('register.step1.first_name_placeholder')"
                                            />
                                            <InputError class="mt-1" :message="step1Errors.first_name || form.errors.first_name" />
                                        </div>

                                        <div>
                                            <InputLabel for="last_name" :value="t('register.step1.last_name')" class="text-primary-500 font-medium mb-1" />
                                            <TextInput
                                                id="last_name"
                                                type="text"
                                                class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                                v-model="form.last_name"
                                                required
                                                autocomplete="family-name"
                                                :placeholder="t('register.step1.last_name_placeholder')"
                                            />
                                            <InputError class="mt-1" :message="step1Errors.last_name || form.errors.last_name" />
                                        </div>
                                    </div>

                                    <!-- Contact Row -->
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <InputLabel for="email" :value="t('register.step1.email')" class="text-primary-500 font-medium mb-1" />
                                            <TextInput
                                                id="email"
                                                type="email"
                                                class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                                v-model="form.email"
                                                required
                                                autocomplete="email"
                                                :placeholder="t('register.step1.email_placeholder')"
                                            />
                                            <InputError class="mt-1" :message="step1Errors.email || form.errors.email" />
                                        </div>

                                        <div>
                                            <InputLabel for="phone" :value="t('register.step1.phone')" class="text-primary-500 font-medium mb-1" />
                                            <TextInput
                                                id="phone"
                                                type="tel"
                                                class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                                v-model="form.phone"
                                                required
                                                autocomplete="tel"
                                                :placeholder="t('register.step1.phone_placeholder')"
                                            />
                                            <InputError class="mt-1" :message="step1Errors.phone || form.errors.phone" />
                                        </div>
                                    </div>

                                    <!-- Password Section -->
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <InputLabel for="password" :value="t('register.step1.password')" class="text-primary-500 font-medium mb-1" />
                                            <TextInput
                                                id="password"
                                                type="password"
                                                class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                                v-model="form.password"
                                                required
                                                autocomplete="new-password"
                                                :placeholder="t('register.step1.password_placeholder')"
                                            />
                                            <InputError class="mt-1" :message="step1Errors.password || form.errors.password" />
                                            <p class="text-sm text-slate-500 mt-1">{{ t('register.step1.password_help') }}</p>
                                        </div>

                                        <div>
                                            <InputLabel for="password_confirmation" :value="t('register.step1.password_confirmation')" class="text-primary-500 font-medium mb-1" />
                                            <TextInput
                                                id="password_confirmation"
                                                type="password"
                                                class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                                v-model="form.password_confirmation"
                                                required
                                                autocomplete="new-password"
                                                :placeholder="t('register.step1.password_placeholder')"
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
                                        <span>{{ t('register.step1.continue') }}</span>
                                        <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Step 2: Service Address -->
                            <div class="w-full flex-shrink-0 flex flex-col" :inert="currentStep !== 2">
                                <div class="space-y-3 sm:space-y-4 flex-1 px-1">
                                    <div class="text-center mb-3 sm:mb-4">
                                        <h3 class="text-base sm:text-lg font-semibold text-primary-500">{{ t('register.step2.title') }}</h3>
                                        <p class="text-slate-600 text-sm">{{ t('register.step2.subtitle') }}</p>
                                    </div>

                                    <div>
                                        <InputLabel for="address" :value="t('register.step2.address')" class="text-primary-500 font-medium mb-1" />
                                        <TextInput
                                            id="address"
                                            type="text"
                                            class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                            v-model="form.address"
                                            required
                                            autocomplete="street-address"
                                            :placeholder="t('register.step2.address_placeholder')"
                                        />
                                        <InputError class="mt-1" :message="form.errors.address" />
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <InputLabel for="city" :value="t('register.step2.city')" class="text-primary-500 font-medium mb-1" />
                                            <TextInput
                                                id="city"
                                                type="text"
                                                class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                                v-model="form.city"
                                                required
                                                autocomplete="address-level2"
                                                :placeholder="t('register.step2.city_placeholder')"
                                            />
                                            <InputError class="mt-1" :message="form.errors.city" />
                                        </div>

                                        <div>
                                            <InputLabel for="zip_code" :value="t('register.step2.zip_code')" class="text-primary-500 font-medium mb-1" />
                                            <TextInput
                                                id="zip_code"
                                                type="text"
                                                class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                                v-model="form.zip_code"
                                                required
                                                autocomplete="postal-code"
                                                :placeholder="t('register.step2.zip_code_placeholder')"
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
                                            {{ t('register.step2.terms_text') }} 
                                            <button @click.prevent="showTermsModal = true" class="text-primary-500 hover:text-secondary-300 font-medium underline">{{ t('register.step2.terms_of_service') }}</button>
                                            {{ t('register.step2.and') }} 
                                            <button @click.prevent="showTermsModal = true" class="text-primary-500 hover:text-secondary-300 font-medium underline">{{ t('register.step2.privacy_policy') }}</button>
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
                                        <span>{{ t('register.step2.back') }}</span>
                                    </button>

                                    <button
                                        type="submit"
                                        @click="submit"
                                        class="px-6 sm:px-8 py-2.5 sm:py-3 bg-gradient-to-r from-primary-500 to-secondary-300 text-white rounded-xl font-medium hover:scale-[1.02] transform transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed min-w-[120px] sm:min-w-[140px] justify-center text-sm sm:text-base"
                                        :disabled="form.processing || !form.terms_accepted"
                                    >
                                        <span v-if="!form.processing" class="flex items-center justify-center">{{ t('register.step2.create_account') }}</span>
                                        <span v-else class="flex items-center justify-center">
                                            <svg class="animate-spin -ml-1 mr-3 h-3 w-3 sm:h-4 sm:w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            {{ t('register.step2.creating') }}
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Login Link -->
                    <div class="text-center mt-3 sm:mt-4">
                        <p class="text-slate-600 text-sm">
                            {{ t('register.already_have_account') }} 
                            <Link :href="route('login')" class="text-primary-500 hover:text-secondary-300 font-medium transition-colors">
                                {{ t('register.sign_in') }}
                            </Link>
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Terms Modal -->
    <div v-if="showTermsModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4" @click="showTermsModal = false">
        <div class="bg-white rounded-lg max-w-2xl w-full max-h-[80vh] flex flex-col" @click.stop>
            <div class="p-6 border-b">
                <h3 class="text-lg font-bold text-primary-500">{{ t('register.step2.terms_of_service') }}</h3>
            </div>
            <div class="p-6 overflow-y-auto flex-1">
                <div class="text-slate-600 space-y-4 whitespace-pre-line">
                    <div v-html="t('register.step2.terms_content').replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')"></div>
                </div>
            </div>
            <div class="p-6 border-t text-right">
                <button @click="showTermsModal = false" class="bg-primary-500 text-white px-6 py-2 rounded hover:bg-primary-600 transition-colors">
                    Close
                </button>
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