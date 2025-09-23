<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-primary-50 to-secondary-50">
        <Head title="CleanPro Dashboard" />
        
        <!-- Main Content -->
        <main class="pb-20"> <!-- Add bottom padding for dock -->
            <!-- Header -->
            <div class="backdrop-blur-sm border-b border-white/20">
                <div class="container mx-auto px-6 py-6">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-3xl font-bold text-primary">CleanPro Dashboard</h1>
                            <p class="text-base-content/70 mt-1">Manage your availability and assignments</p>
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

            <!-- Availability Section -->
            <div class="container mx-auto px-6 py-8">
                <h2 class="text-2xl font-bold text-primary mb-6">My Weekly Availability</h2>
                
                <!-- Weekly Availability Form -->
                <div class="card bg-white/80 backdrop-blur-sm shadow-xl border border-white/20">
                    <div class="card-body">
                        <h3 class="card-title text-primary mb-4">Set Your Available Hours</h3>
                        
                        <form @submit.prevent="saveAvailability">
                            <div class="space-y-4">
                                <!-- Day rows -->
                                <div v-for="day in weekDays" :key="day.value" 
                                     class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4 p-4 rounded-lg"
                                     :class="availability[day.value].available ? 'bg-primary/5' : 'bg-base-200/50'">
                                    
                                    <!-- Day name and checkbox -->
                                    <div class="w-full sm:w-32 flex items-center">
                                        <label class="flex items-center gap-3 cursor-pointer">
                                            <input 
                                                type="checkbox" 
                                                v-model="availability[day.value].available"
                                                class="w-5 h-5 rounded border-gray-300 text-primary-500 focus:ring-0 focus:ring-offset-0"
                                            />
                                            <span class="font-medium text-base">
                                                {{ day.label }}
                                            </span>
                                        </label>
                                    </div>
                                    
                                    <!-- Time inputs -->
                                    <div v-if="availability[day.value].available" class="flex flex-col sm:flex-row items-start sm:items-center gap-2 sm:gap-3 flex-1 mt-2 sm:mt-0">
                                        <div class="flex items-center gap-2 w-full sm:w-auto">
                                            <span class="text-sm sm:text-base text-base-content/70 min-w-[35px]">From:</span>
                                            <select 
                                                v-model="availability[day.value].from"
                                                class="select select-bordered select-sm sm:select-md bg-white text-gray-900 border-gray-300 focus:border-primary-500 focus:ring-primary-500 w-full sm:w-auto sm:min-w-[110px] text-xs sm:text-sm"
                                                required
                                            >
                                                <option disabled value="">Select time</option>
                                                <option 
                                                    v-for="time in availableTimes" 
                                                    :key="'from-' + time" 
                                                    :value="time"
                                                >
                                                    {{ time }}
                                                </option>
                                            </select>
                                        </div>
                                        <div class="flex items-center gap-2 w-full sm:w-auto">
                                            <span class="text-sm sm:text-base text-base-content/70 min-w-[35px] sm:min-w-[25px]">To:</span>
                                            <select 
                                                v-model="availability[day.value].to"
                                                class="select select-bordered select-sm sm:select-md bg-white text-gray-900 border-gray-300 focus:border-primary-500 focus:ring-primary-500 w-full sm:w-auto sm:min-w-[110px] text-xs sm:text-sm"
                                                required
                                            >
                                                <option disabled value="">Select time</option>
                                                <option 
                                                    v-for="time in availableTimes" 
                                                    :key="'to-' + time" 
                                                    :value="time"
                                                >
                                                    {{ time }}
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <!-- Unavailable message -->
                                    <div v-else class="flex-1 flex items-center text-base-content/50">
                                        Not available
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Save button -->
                            <div class="mt-6 flex justify-end">
                                <button 
                                    type="submit" 
                                    class="btn btn-primary"
                                    :disabled="form.processing"
                                >
                                    <span v-if="form.processing" class="loading loading-spinner"></span>
                                    Save Availability
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Upcoming Assignments -->
                <div class="mt-8">
                    <h2 class="text-2xl font-bold text-primary mb-6">Upcoming Assignments</h2>
                    <div class="card bg-white/80 backdrop-blur-sm shadow-xl border border-white/20">
                        <div class="card-body">
                            <div v-if="assignments.length === 0" class="text-center py-8 text-base-content/60">
                                No assignments scheduled yet
                            </div>
                            <div v-else class="space-y-3">
                                <div v-for="assignment in assignments.slice(0, 3)" :key="assignment.id" 
                                     class="flex items-center justify-between p-4 rounded-lg bg-base-100/50 hover:bg-base-100/70 transition-colors">
                                    <div>
                                        <p class="font-medium">{{ assignment.service }}</p>
                                        <p class="text-sm text-base-content/70">{{ formatDate(assignment.date) }} at {{ formatTime(assignment.time) }}</p>
                                        <p class="text-sm text-base-content/60">{{ assignment.address }}</p>
                                    </div>
                                    <div class="badge badge-primary">{{ assignment.duration }} hours</div>
                                </div>
                                <div v-if="assignments.length > 3" class="text-center">
                                    <p class="text-sm text-base-content/60">...and {{ assignments.length - 3 }} more</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Success/Error Alerts -->
        <div v-if="showAlert" class="toast toast-top toast-end">
            <div class="alert" :class="alertType === 'success' ? 'alert-success' : 'alert-error'">
                <span>{{ alertMessage }}</span>
            </div>
        </div>

        <!-- Dock Navigation -->
        <Dock :user="user" v-model:current-tab="currentTab" />
    </div>
</template>

<script setup>
import { Head, useForm } from '@inertiajs/vue3'
import { ref, computed } from 'vue'
import Dock from '@/Components/Dock.vue'

// Props
const props = defineProps({
    user: Object,
    availability: {
        type: Object,
        default: () => ({})
    },
    assignments: {
        type: Array,
        default: () => []
    }
})

// Navigation state
const currentTab = ref('availability')

// Alert state
const showAlert = ref(false)
const alertMessage = ref('')
const alertType = ref('success')

// User data
const user = ref(props.user || { first_name: 'CleanPro', last_name: 'User' })
const userInitials = computed(() => {
    return (user.value.first_name[0] + user.value.last_name[0]).toUpperCase()
})

// Week days
const weekDays = [
    { value: 'monday', label: 'Monday' },
    { value: 'tuesday', label: 'Tuesday' },
    { value: 'wednesday', label: 'Wednesday' },
    { value: 'thursday', label: 'Thursday' },
    { value: 'friday', label: 'Friday' },
    { value: 'saturday', label: 'Saturday' },
    { value: 'sunday', label: 'Sunday' }
]

// Available time slots (8AM to 11PM)
const availableTimes = [
    '8:00 AM', '9:00 AM', '10:00 AM', '11:00 AM',
    '12:00 PM', '1:00 PM', '2:00 PM', '3:00 PM',
    '4:00 PM', '5:00 PM', '6:00 PM', '7:00 PM',
    '8:00 PM', '9:00 PM', '10:00 PM', '11:00 PM'
]

// Helper functions for time conversion
const convertTo24Hour = (time12h) => {
    if (!time12h) return '09:00'
    
    const [time, modifier] = time12h.split(' ')
    let [hours, minutes] = time.split(':')
    
    if (hours === '12') {
        hours = '00'
    }
    if (modifier === 'PM') {
        hours = parseInt(hours, 10) + 12
    }
    
    return `${hours.toString().padStart(2, '0')}:${minutes}`
}

const convertTo12Hour = (time24h) => {
    if (!time24h) return '9:00 AM'
    
    const [hours, minutes] = time24h.split(':')
    const hour = parseInt(hours, 10)
    
    if (hour === 0) {
        return `12:${minutes} AM`
    } else if (hour < 12) {
        return `${hour}:${minutes} AM`
    } else if (hour === 12) {
        return `12:${minutes} PM`
    } else {
        return `${hour - 12}:${minutes} PM`
    }
}

// Helper functions for date formatting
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
    if (!timeString) return ''
    
    // If it's already in HH:MM format
    if (/^\d{2}:\d{2}$/.test(timeString)) {
        return convertTo12Hour(timeString)
    }
    
    // If it's in HH:MM:SS format
    if (/^\d{2}:\d{2}:\d{2}$/.test(timeString)) {
        const [hours, minutes] = timeString.split(':')
        return convertTo12Hour(`${hours}:${minutes}`)
    }
    
    return timeString
}

// Initialize availability data
const availability = ref({})
weekDays.forEach(day => {
    const existingAvailability = props.availability[day.value]
    availability.value[day.value] = {
        available: existingAvailability?.available || false,
        from: existingAvailability?.from ? convertTo12Hour(existingAvailability.from) : '9:00 AM',
        to: existingAvailability?.to ? convertTo12Hour(existingAvailability.to) : '5:00 PM'
    }
})

// Form handling
const form = useForm({
    availability: availability.value
})

const showAlertMessage = (message, type = 'success') => {
    alertMessage.value = message
    alertType.value = type
    showAlert.value = true
    setTimeout(() => {
        showAlert.value = false
    }, 3000)
}

const saveAvailability = () => {
    // Convert 12-hour format to 24-hour format for backend
    const formattedAvailability = {}
    Object.keys(availability.value).forEach(day => {
        const dayAvailability = availability.value[day]
        formattedAvailability[day] = {
            available: dayAvailability.available,
            from: dayAvailability.available ? convertTo24Hour(dayAvailability.from) : null,
            to: dayAvailability.available ? convertTo24Hour(dayAvailability.to) : null
        }
    })
    
    // Update form data with converted availability
    form.availability = formattedAvailability
    
    form.post('/cleaner/availability', {
        preserveScroll: true,
        onSuccess: () => {
            showAlertMessage('Availability updated successfully!')
        },
        onError: () => {
            showAlertMessage('Failed to update availability. Please try again.', 'error')
        }
    })
}

</script>

<style scoped>
/* Custom glassmorphism effect */
.backdrop-blur-sm {
    backdrop-filter: blur(10px);
}

/* Let daisyUI handle dock styling */
</style>