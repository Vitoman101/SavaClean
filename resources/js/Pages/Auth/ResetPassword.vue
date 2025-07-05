<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    email: {
        type: String,
        required: true,
    },
    token: {
        type: String,
        required: true,
    },
});

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('password.store'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-primary-50 to-secondary-50 flex flex-col">
        <Head title="Reset Password" />
        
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
                    <Link :href="route('login')" class="text-slate-600 hover:text-primary-500 font-medium transition-colors">Back to Login</Link>
                </div>
            </div>
        </nav>

        <!-- Reset Form Container -->
        <div class="flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-8">
            <div class="w-full max-w-md">
                <!-- Card -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl p-8 sm:p-10 border border-white/20">
                    <!-- Header -->
                    <div class="text-center mb-8">
                        <h2 class="text-3xl font-bold text-primary-500 mb-2">Set New Password</h2>
                        <p class="text-slate-600">Enter your new password below</p>
                    </div>

                    <!-- Form -->
                    <form @submit.prevent="submit" class="space-y-6">
                        <!-- Password Field -->
                        <div>
                            <InputLabel for="password" value="New Password" class="text-primary-500 font-medium mb-2" />
                            <TextInput
                                id="password"
                                type="password"
                                class="mt-1 block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                v-model="form.password"
                                required
                                autofocus
                                autocomplete="new-password"
                                placeholder="Enter new password"
                            />
                            <InputError class="mt-2" :message="form.errors.password" />
                        </div>

                        <!-- Confirm Password Field -->
                        <div>
                            <InputLabel for="password_confirmation" value="Confirm Password" class="text-primary-500 font-medium mb-2" />
                            <TextInput
                                id="password_confirmation"
                                type="password"
                                class="mt-1 block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                v-model="form.password_confirmation"
                                required
                                autocomplete="new-password"
                                placeholder="Confirm new password"
                            />
                            <InputError class="mt-2" :message="form.errors.password_confirmation" />
                        </div>

                        <!-- Submit Button -->
                        <button
                            type="submit"
                            class="w-full px-6 py-3 bg-gradient-to-r from-primary-500 to-secondary-300 text-white rounded-xl font-semibold hover:scale-[1.02] transform transition-all duration-200 shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed"
                            :disabled="form.processing"
                        >
                            <span v-if="!form.processing">Update Password</span>
                            <span v-else class="flex items-center justify-center">
                                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Updating...
                            </span>
                        </button>
                    </form>

                    <!-- Back to Login Link -->
                    <div class="mt-6 text-center">
                        <p class="text-slate-600">
                            Remember your password? 
                            <Link :href="route('login')" class="text-primary-500 hover:text-secondary-300 font-medium transition-colors">
                                Back to Login
                            </Link>
                        </p>
                    </div>
                </div>

                <!-- Trust Indicators -->
                <div class="mt-8 flex flex-wrap justify-center items-center gap-4 text-sm text-slate-500">
                    <div class="flex items-center space-x-1">
                        <span class="text-secondary-300">✓</span>
                        <span>Secure Reset</span>
                    </div>
                    <div class="flex items-center space-x-1">
                        <span class="text-secondary-300">✓</span>
                        <span>SSL Protected</span>
                    </div>
                    <div class="flex items-center space-x-1">
                        <span class="text-secondary-300">✓</span>
                        <span>Privacy Guaranteed</span>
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
