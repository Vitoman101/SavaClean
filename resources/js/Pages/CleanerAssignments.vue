<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-primary-50 to-secondary-50">
        <Head title="Assignment History" />
        
        <!-- Main Content -->
        <main class="pb-20"> <!-- Add bottom padding for dock -->
            <!-- Header -->
            <div class="backdrop-blur-sm border-b border-white/20">
                <div class="container mx-auto px-6 py-6">
                    <div>
                        <h1 class="text-3xl font-bold text-primary">Assignment History</h1>
                        <p class="text-base-content/70 mt-1">View all your past and upcoming assignments</p>
                    </div>
                </div>
            </div>

            <!-- Assignments List -->
            <div class="container mx-auto px-6 py-8">
                <div class="space-y-4">
                    <!-- No assignments message -->
                    <div v-if="assignments.length === 0" class="card bg-white/80 backdrop-blur-sm shadow-xl border border-white/20">
                        <div class="card-body text-center py-12">
                            <p class="text-lg text-base-content/60">No assignments found</p>
                        </div>
                    </div>

                    <!-- Assignment cards -->
                    <div v-else v-for="assignment in assignments" :key="assignment.id" 
                         class="card bg-white/80 backdrop-blur-sm shadow-xl border border-white/20 hover:shadow-2xl transition-shadow">
                        <div class="card-body">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                                <!-- Left side: Assignment details -->
                                <div class="flex-1">
                                    <div class="flex items-start gap-3">
                                        <span class="text-2xl">{{ assignment.service_icon }}</span>
                                        <div class="flex-1">
                                            <h3 class="font-semibold text-lg">{{ assignment.service }}</h3>
                                            <p class="text-sm text-base-content/70 mt-1">
                                                {{ formatDate(assignment.date) }} at {{ formatTime(assignment.time) }}
                                            </p>
                                            <p class="text-sm text-base-content/60 mt-1">
                                                Duration: {{ assignment.hours }} hours
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Customer info -->
                                    <div class="mt-4 space-y-1">
                                        <p class="text-sm">
                                            <span class="font-medium">Customer:</span> {{ assignment.customer_name }}
                                        </p>
                                        <p class="text-sm">
                                            <span class="font-medium">Phone:</span> 
                                            <a :href="`tel:${assignment.customer_phone}`" class="link link-primary">
                                                {{ assignment.customer_phone }}
                                            </a>
                                        </p>
                                        <p class="text-sm">
                                            <span class="font-medium">Address:</span> {{ assignment.address }}
                                        </p>
                                        <p v-if="assignment.city" class="text-sm">
                                            <span class="font-medium">City:</span> {{ assignment.city }}
                                        </p>
                                    </div>

                                    <!-- Instructions -->
                                    <div v-if="assignment.instructions" class="mt-3">
                                        <p class="text-sm font-medium">Instructions:</p>
                                        <p class="text-sm text-base-content/70">{{ assignment.instructions }}</p>
                                    </div>
                                </div>

                                <!-- Right side: Status and earnings -->
                                <div class="text-right">
                                    <div class="badge" :class="getStatusBadgeClass(assignment.status)">
                                        {{ assignment.status }}
                                    </div>
                                    <div class="mt-3">
                                        <p class="text-2xl font-bold text-primary">{{ assignment.currency_symbol }}{{ assignment.total_price }}</p>
                                        <p class="text-xs text-base-content/60">Total earnings</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Footer: Assignment timeline -->
                            <div class="mt-4 pt-4 border-t border-base-300/50">
                                <div class="flex flex-wrap gap-4 text-xs text-base-content/60">
                                    <div>
                                        <span class="font-medium">Assigned:</span> {{ formatDateTime(assignment.assigned_at) }}
                                    </div>
                                    <div v-if="assignment.responded_at">
                                        <span class="font-medium">Responded:</span> {{ formatDateTime(assignment.responded_at) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Dock Navigation -->
        <Dock :user="user" v-model:current-tab="currentTab" />
    </div>
</template>

<script setup>
import { Head } from '@inertiajs/vue3'
import { ref } from 'vue'
import Dock from '@/Components/Dock.vue'

// Props
const props = defineProps({
    user: Object,
    assignments: {
        type: Array,
        default: () => []
    }
})

// Navigation state
const currentTab = ref('assignments')

// Helper functions
const formatDate = (dateString) => {
    if (!dateString) return ''
    
    const date = new Date(dateString)
    const options = { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    }
    
    return date.toLocaleDateString('en-US', options)
}

const formatTime = (timeString) => {
    // Time is already formatted from backend (e.g., "9:00 AM")
    return timeString
}

const formatDateTime = (dateTimeString) => {
    if (!dateTimeString) return ''
    
    const date = new Date(dateTimeString)
    const options = { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric',
        hour: 'numeric',
        minute: '2-digit'
    }
    
    return date.toLocaleDateString('en-US', options)
}

const getStatusBadgeClass = (status) => {
    switch (status) {
        case 'Completed':
            return 'badge-success'
        case 'In Progress':
            return 'badge-primary'
        case 'Confirmed':
        case 'Accepted':
            return 'badge-info'
        case 'Pending':
            return 'badge-warning'
        case 'Rejected':
        case 'Expired':
        case 'Cancelled':
            return 'badge-error'
        default:
            return 'badge-ghost'
    }
}
</script>

<style scoped>
/* Custom glassmorphism effect */
.backdrop-blur-sm {
    backdrop-filter: blur(10px);
}

/* Ensure proper bottom padding for dock */
main {
    padding-bottom: 5rem;
}
</style>