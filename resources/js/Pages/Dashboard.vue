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
                                    'badge-warning': activity.status === 'Pending' || activity.status === 'Finding Cleaner',
                                    'badge-primary': activity.status === 'Cleaner Assigned',
                                    'badge-info': activity.status === 'Confirmed' || activity.status === 'In Progress',
                                    'badge-error': activity.status === 'Cancelled',
                                    'badge-ghost': activity.status === 'Getting Started'
                                }">{{ activity.status }}</div>
                            </div>
                            <div v-if="props.recentBookings && props.recentBookings.length > 0" class="mt-4">
                                <a href="/bookings" class="text-sm text-primary hover:underline">View all bookings →</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Dock Navigation Component -->
        <Dock :user="props.user" v-model:current-tab="currentTab" />
    </div>
</template>

<script setup>
import { Head } from '@inertiajs/vue3'
import CardButton from '@/Components/CardButton.vue'
import Dock from '@/Components/Dock.vue'
import { ref, computed } from 'vue'

// Navigation state
const currentTab = ref('dashboard')

// Props
const props = defineProps({
    user: {
        type: Object,
        required: true
    },
    recentBookings: {
        type: Array,
        default: () => []
    }
})

const userInitials = computed(() => {
    if (!props.user) return 'U'
    const name = props.user.name || `${props.user.first_name || ''} ${props.user.last_name || ''}`.trim()
    return name.split(' ').map(n => n[0]).join('').toUpperCase()
})


const recentActivity = computed(() => {
    if (props.recentBookings && props.recentBookings.length > 0) {
        return props.recentBookings
    }
    
    // Fallback message when no bookings exist
    return [{
        id: 'empty',
        icon: '📅',
        title: 'No recent bookings',
        date: 'Book your first cleaning service',
        status: 'Getting Started'
    }]
})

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

</script>

<style scoped>
/* Custom glassmorphism effect */
.backdrop-blur-sm {
    backdrop-filter: blur(10px);
}

/* Let daisyUI handle dock styling */
</style>
