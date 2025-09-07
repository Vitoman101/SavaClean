<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { useTranslations } from '@/Composables/useTranslations';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
    message: {
        type: String,
    },
});

const { t } = useTranslations();

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-primary-50 to-secondary-50 flex flex-col">
        <Head :title="t('login.title')" />
        
        <!-- Navigation -->
        <nav class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <Link href="/" class="flex items-center space-x-2">
                    <img src="/images/logosavaclean.png" alt="SavaClean Logo" class="h-10 md:h-14 w-auto" />
                </Link>
                <div class="space-x-4">
                    <Link :href="route('register')" class="text-slate-600 hover:text-primary-500 font-medium transition-colors">{{ t('nav.signup') }}</Link>
                </div>
            </div>
        </nav>

        <!-- Login Form Container -->
        <div class="flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-8">
            <div class="w-full max-w-md">
                <!-- Card -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl p-8 sm:p-10 border border-white/20">
                    <!-- Header -->
                    <div class="text-center mb-8">
                        <h2 class="text-3xl font-bold text-primary-500 mb-2">{{ t('login.header') }}</h2>
                        <p class="text-slate-600">{{ t('login.subtitle') }}</p>
                    </div>

                    <!-- Status Message -->
                    <div v-if="status === 'verification-link-sent'" class="mb-4 p-4 bg-green-50 border border-green-300 rounded-lg">
                        <p class="text-sm font-medium text-green-800">
                            ✅ {{ message ? message : t('login.registration_success') }}
                        </p>
                    </div>
                    <div v-else-if="message" class="mb-4 p-4 bg-green-50 border border-green-300 rounded-lg">
                        <p class="text-sm font-medium text-green-800">
                            ✅ {{ message }}
                        </p>
                    </div>
                    <div v-else-if="status" class="mb-4 p-3 bg-secondary-50 border border-secondary-300 rounded-lg text-sm font-medium text-primary-500">
                        {{ status }}
                    </div>

                    <!-- Form -->
                    <form @submit.prevent="submit" class="space-y-6">
                        <!-- Email Field -->
                        <div>
                            <InputLabel for="email" :value="t('login.email')" class="text-primary-500 font-medium mb-2" />
                            <TextInput
                                id="email"
                                type="email"
                                class="mt-1 block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                v-model="form.email"
                                required
                                autofocus
                                autocomplete="username"
                                :placeholder="t('login.email_placeholder')"
                            />
                            <InputError class="mt-2" :message="form.errors.email" />
                        </div>

                        <!-- Password Field -->
                        <div>
                            <InputLabel for="password" :value="t('login.password')" class="text-primary-500 font-medium mb-2" />
                            <TextInput
                                id="password"
                                type="password"
                                class="mt-1 block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                v-model="form.password"
                                required
                                autocomplete="current-password"
                                :placeholder="t('login.password_placeholder')"
                            />
                            <InputError class="mt-2" :message="form.errors.password" />
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="flex items-center justify-between">
                            <label class="flex items-center">
                                <Checkbox name="remember" v-model:checked="form.remember" class="rounded border-gray-300 text-primary-500 focus:ring-secondary-300" />
                                <span class="ms-2 text-sm text-slate-600">{{ t('login.remember_me') }}</span>
                            </label>
                            <Link
                                v-if="canResetPassword"
                                :href="route('password.request')"
                                class="text-sm text-primary-500 hover:text-secondary-300 font-medium transition-colors"
                            >
                                {{ t('login.forgot_password') }}
                            </Link>
                        </div>

                        <!-- Submit Button -->
                        <button
                            type="submit"
                            class="w-full px-6 py-3 bg-gradient-to-r from-primary-500 to-secondary-300 text-white rounded-xl font-semibold hover:scale-[1.02] transform transition-all duration-200 shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed"
                            :disabled="form.processing"
                        >
                            <span v-if="!form.processing">{{ t('login.sign_in') }}</span>
                            <span v-else class="flex items-center justify-center">
                                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                {{ t('login.signing_in') }}
                            </span>
                        </button>
                    </form>

                    <!-- Sign Up Link -->
                    <div class="mt-6 text-center">
                        <p class="text-slate-600">
                            {{ t('login.dont_have_account') }} 
                            <Link :href="route('register')" class="text-primary-500 hover:text-secondary-300 font-medium transition-colors">
                                {{ t('login.sign_up') }}
                            </Link>
                        </p>
                    </div>
                </div>

                <!-- Trust Indicators -->
                <div class="mt-8 flex flex-wrap justify-center items-center gap-4 text-sm text-slate-500">
                    <div class="flex items-center space-x-1">
                        <span class="text-secondary-300">✓</span>
                        <span>{{ t('login.trust_indicators.secure_login') }}</span>
                    </div>
                    <div class="flex items-center space-x-1">
                        <span class="text-secondary-300">✓</span>
                        <span>{{ t('login.trust_indicators.ssl_protected') }}</span>
                    </div>
                    <div class="flex items-center space-x-1">
                        <span class="text-secondary-300">✓</span>
                        <span>{{ t('login.trust_indicators.privacy_guaranteed') }}</span>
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
