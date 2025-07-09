<script setup>
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    status: {
        type: String,
    },
});

const form = useForm({});

const submit = () => {
    form.post(route('verification.send'));
};

const verificationLinkSent = computed(
    () => props.status === 'verification-link-sent',
);
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-primary-50 to-secondary-50 flex flex-col">
        <Head title="Email Verification" />
        
        <!-- Navigation -->
        <nav class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <Link href="/" class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-gradient-to-r from-primary-500 to-secondary-300 rounded-lg flex items-center justify-center shadow-lg">
                        <span class="text-white font-bold text-xl">✨</span>
                    </div>
                    <span class="text-2xl font-bold text-primary-500">SavaClean</span>
                </Link>
            </div>
        </nav>

        <!-- Verification Container -->
        <div class="flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-8">
            <div class="w-full max-w-md">
                <!-- Card -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl p-8 sm:p-10 border border-white/20">
                    <!-- Icon -->
                    <div class="text-center mb-6">
                        <div class="w-20 h-20 bg-gradient-to-r from-primary-500 to-secondary-300 rounded-full mx-auto flex items-center justify-center shadow-lg mb-4">
                            <span class="text-white text-3xl">📧</span>
                        </div>
                        <h2 class="text-3xl font-bold text-primary-500 mb-2">Verify Your Email</h2>
                        <p class="text-slate-600">One more step to get started!</p>
                    </div>

                    <!-- Message -->
                    <div class="mb-6 p-4 bg-primary-50 rounded-lg border border-primary-100">
                        <p class="text-sm text-primary-700 leading-relaxed">
                            Thanks for signing up! Before getting started, could you verify your
                            email address by clicking on the link we just emailed to you? If you
                            didn't receive the email, we will gladly send you another.
                        </p>
                    </div>

                    <!-- Success Message -->
                    <div
                        class="mb-6 p-4 bg-green-50 border border-green-300 rounded-lg"
                        v-if="verificationLinkSent"
                    >
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-800">
                                    A new verification link has been sent to your email address!
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Form -->
                    <form @submit.prevent="submit" class="space-y-4">
                        <button
                            type="submit"
                            :class="{ 'opacity-75': form.processing }"
                            :disabled="form.processing"
                            class="w-full bg-gradient-to-r from-primary-500 to-secondary-300 text-white py-3 px-4 rounded-xl hover:shadow-lg hover:scale-[1.02] transition-all duration-200 font-semibold disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            <span v-if="!form.processing">Resend Verification Email</span>
                            <span v-else class="flex items-center justify-center">
                                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Sending...
                            </span>
                        </button>

                        <div class="text-center">
                            <Link
                                :href="route('logout')"
                                method="post"
                                as="button"
                                class="text-sm text-slate-600 hover:text-primary-500 font-medium transition-colors"
                            >
                                Sign out and try a different account
                            </Link>
                        </div>
                    </form>

                    <!-- Help Text -->
                    <div class="mt-6 text-center">
                        <p class="text-xs text-slate-500">
                            Still having trouble? Contact us at 
                            <a href="mailto:support@savaclean.com" class="text-primary-500 hover:underline">support@savaclean.com</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
