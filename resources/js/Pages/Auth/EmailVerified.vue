<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    status: {
        type: String,
    },
});
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-primary-50 to-secondary-50 flex flex-col">
        <Head title="Email Verified" />
        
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

        <!-- Success Container -->
        <div class="flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-8">
            <div class="w-full max-w-md">
                <!-- Card -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl p-8 sm:p-10 border border-white/20">
                    <!-- Success Icon -->
                    <div class="text-center mb-6">
                        <div class="w-20 h-20 bg-gradient-to-r from-green-400 to-green-500 rounded-full mx-auto flex items-center justify-center shadow-lg mb-4 animate-bounce-once">
                            <span class="text-white text-4xl">✓</span>
                        </div>
                        <h2 class="text-3xl font-bold text-primary-500 mb-2">Email Verified!</h2>
                        <p class="text-slate-600">Your email has been successfully verified</p>
                    </div>

                    <!-- Success Message -->
                    <div class="mb-6 p-4 bg-green-50 rounded-lg border border-green-200">
                        <p class="text-sm text-green-700 leading-relaxed text-center">
                            Thank you for verifying your email address! You can now log in to your account and start booking cleaning services.
                        </p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="space-y-3">
                        <Link
                            :href="route('login')"
                            class="block w-full bg-gradient-to-r from-primary-500 to-secondary-300 text-white py-3 px-4 rounded-xl hover:shadow-lg hover:scale-[1.02] transition-all duration-200 font-semibold text-center"
                        >
                            Log In to Your Account
                        </Link>

                        <Link
                            href="/"
                            class="block w-full bg-white border-2 border-primary-200 text-primary-600 py-3 px-4 rounded-xl hover:bg-primary-50 transition-all duration-200 font-semibold text-center"
                        >
                            Back to Home
                        </Link>
                    </div>

                    <!-- Features Info -->
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <p class="text-center text-sm text-slate-600 mb-4">What you can do now:</p>
                        <ul class="space-y-2">
                            <li class="flex items-start gap-2">
                                <span class="text-green-500 mt-0.5">✓</span>
                                <span class="text-sm text-slate-600">Book cleaning services instantly</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-green-500 mt-0.5">✓</span>
                                <span class="text-sm text-slate-600">Track your bookings in real-time</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-green-500 mt-0.5">✓</span>
                                <span class="text-sm text-slate-600">Manage your cleaning schedule</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
@keyframes bounce-once {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-10px);
    }
}

.animate-bounce-once {
    animation: bounce-once 0.5s ease-in-out;
}
</style>