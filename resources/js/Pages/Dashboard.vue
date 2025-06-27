<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-primary-50 to-secondary-50">
        <Head title="Dashboard" />
        
        <!-- Main Content -->
        <main class="pb-20"> <!-- Add bottom padding for dock -->
            <!-- Header -->
            <div class="backdrop-blur-sm border-b border-white/20">
                <div class="container mx-auto px-6 py-6">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-3xl font-bold text-primary">Welcome back!</h1>
                            <p class="text-base-content/70 mt-1">Choose the service you need today</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="avatar placeholder">
                                <div class="bg-primary text-primary-content rounded-full w-12">
                                    <span class="text-xl">{{ userInitials }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Services Section -->
            <div class="container mx-auto px-6 py-8">
                <h2 class="text-2xl font-bold text-primary mb-6">Our Services</h2>
                
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    <!-- Schedule Cleaning -->
                    <CardButton 
                        title="Schedule Cleaning" 
                        subtitle="Book a one-time cleaning service"
                        icon="🧹"
                        additional-classes="hover:bg-primary/5"
                        @click="handleScheduleClick"
                    />

                    <!-- Recurring Cleaning -->
                    <CardButton 
                        title="Recurring Cleaning" 
                        subtitle="Set up regular cleaning schedule"
                        icon="🔄"
                        additional-classes="hover:bg-secondary/5"
                        @click="handleRecurringClick"
                    />

                    <!-- Air Condition Cleaning -->
                    <CardButton 
                        title="AC Cleaning Service" 
                        subtitle="Professional air conditioner cleaning"
                        icon="❄️"
                        additional-classes="hover:bg-accent/5"
                        @click="handleACClick"
                    />
                </div>

                <!-- Recent Activity -->
                <div class="card bg-white/80 backdrop-blur-sm shadow-xl border border-white/20">
                    <div class="card-body">
                        <h3 class="card-title text-primary">Recent Activity</h3>
                        <div class="space-y-3">
                            <div v-for="activity in recentActivity" :key="activity.id" class="flex items-center space-x-3 p-3 rounded-lg bg-base-100/50">
                                <div class="text-2xl">{{ activity.icon }}</div>
                                <div class="flex-1">
                                    <p class="font-medium">{{ activity.title }}</p>
                                    <p class="text-sm text-base-content/70">{{ activity.date }}</p>
                                </div>
                                <div class="badge" :class="{
                                    'badge-success': activity.status === 'Completed',
                                    'badge-warning': activity.status === 'Scheduled',
                                    'badge-error': activity.status === 'Pending'
                                }">{{ activity. status }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- DaisyUI Dock Navigation -->
        <div class="dock fixed bottom-0 left-0 right-0 bg-white/90 backdrop-blur-sm border-t border-white/30">
            <button :class="{ 'dock-active': currentTab === 'dashboard' }" @click="currentTab = 'dashboard'">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-[1.2em]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span class="dock-label">Home</span>
            </button>
            
            <button :class="{ 'dock-active': currentTab === 'bookings' }" @click="handleBookingsClick">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-[1.2em]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="dock-label">Bookings</span>
            </button>
            
            <button :class="{ 'dock-active': currentTab === 'services' }" @click="currentTab = 'services'">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-[1.2em]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                <span class="dock-label">Services</span>
            </button>
            
            <button :class="{ 'dock-active': currentTab === 'profile' }" @click="handleProfileClick">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-[1.2em]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span class="dock-label">Profile</span>
            </button>
        </div>
    </div>
</template>

<script setup>
import { Head } from '@inertiajs/vue3'
import CardButton from '@/Components/CardButton.vue'
import { ref, computed } from 'vue'

// Navigation state
const currentTab = ref('dashboard')

// Mock user data (in real app, this would come from props or API)
const user = ref({
    name: 'John Doe',
    email: 'john@example.com'
})

const userInitials = computed(() => {
    return user.value.name.split(' ').map(n => n[0]).join('').toUpperCase()
})


const recentActivity = ref([
    {
        id: 1,
        icon: '🧹',
        title: 'Regular Cleaning Completed',
        date: 'October 20, 2024',
        status: 'Completed'
    },
    {
        id: 2,
        icon: '📅',
        title: 'Next Cleaning Scheduled',
        date: 'October 25, 2024',
        status: 'Scheduled'
    },
    {
        id: 3,
        icon: '❄️',
        title: 'AC Cleaning Booked',
        date: 'October 18, 2024',
        status: 'Pending'
    }
])

// Service click handlers
const handleScheduleClick = () => {
    window.location.href = '/booking'
}

const handleRecurringClick = () => {
    console.log('Recurring Cleaning clicked!')
    // Navigate to recurring setup page
}

const handleACClick = () => {
    console.log('AC Cleaning clicked!')
    // Navigate to AC service page
}

const handleBookingsClick = () => {
    window.location.href = '/bookings'
}

const handleProfileClick = () => {
    window.location.href = '/profile'
}
</script>

<style scoped>
/* Custom glassmorphism effect */
.backdrop-blur-sm {
    backdrop-filter: blur(10px);
}

/* Let daisyUI handle dock styling */
</style>
