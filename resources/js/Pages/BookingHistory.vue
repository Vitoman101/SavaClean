<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-primary-50 to-secondary-50">
        <Head :title="t('bookings.title')" />
        
        <!-- Header -->
        <div class="backdrop-blur-sm border-b border-white/20">
            <div class="container mx-auto px-6 py-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-primary">{{ t('bookings.title') }}</h1>
                        <p class="text-base-content/70 mt-1">{{ t('bookings.subtitle') }}</p>
                    </div>
                    <div class="flex items-center space-x-4 pr-2 sm:pr-0">
                        <Link href="/booking" class="btn btn-primary">
                            <svg class="w-4 h-4 sm:mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <span class="hidden sm:inline">{{ t('bookings.new_booking') }}</span>
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <main class="pb-20 container mx-auto px-6 py-8">
            <!-- Bookings Table -->
            <div class="card bg-white/80 backdrop-blur-sm shadow-xl border border-white/20">
                <div class="card-body">
                    <h2 class="card-title text-primary mb-4">{{ t('bookings.your_bookings') }}</h2>
                    
                    <div class="overflow-x-auto">
                        <table class="table">
                            <!-- Table Header -->
                            <thead>
                                <tr>
                                    <th class="w-12 sm:w-auto">{{ t('bookings.table_headers.id') }}</th>
                                    <th>{{ t('bookings.table_headers.service') }}</th>
                                    <th class="hidden sm:table-cell">{{ t('bookings.table_headers.date_time') }}</th>
                                    <th class="hidden lg:table-cell">{{ t('bookings.table_headers.duration') }}</th>
                                    <th class="w-20 sm:w-auto">{{ t('bookings.table_headers.status') }}</th>
                                    <th class="hidden sm:table-cell">{{ t('bookings.table_headers.total') }}</th>
                                </tr>
                            </thead>
                            
                            <!-- Table Body -->
                            <tbody>
                                <tr 
                                    v-for="booking in bookings" 
                                    :key="booking.id"
                                    class="hover:bg-base-200/50 cursor-pointer transition-colors"
                                    @click="viewBookingDetails(booking)"
                                >
                                    <td class="w-12 sm:w-auto">
                                        <div class="font-mono text-xs sm:text-sm">{{ booking.id }}</div>
                                    </td>
                                    <td>
                                        <div class="flex items-center space-x-2 sm:space-x-3">
                                            <div class="text-xl sm:text-2xl">{{ booking.service.icon }}</div>
                                            <div class="min-w-0">
                                                <div class="font-bold text-sm sm:text-base truncate">{{ booking.service.name }}</div>
                                                <div class="text-xs sm:text-sm opacity-50 truncate sm:hidden">{{ formatDate(booking.date).split(',')[0] }}</div>
                                                <div class="text-xs opacity-50 hidden sm:block">{{ booking.address }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="hidden sm:table-cell">
                                        <div class="font-medium">{{ formatDate(booking.date) }}</div>
                                        <div class="text-sm opacity-50">{{ booking.time }}</div>
                                    </td>
                                    <td class="hidden lg:table-cell">
                                        <span class="badge badge-outline">{{ booking.hours }}h</span>
                                    </td>
                                    <td class="w-20 sm:w-auto">
                                        <div class="badge badge-sm sm:badge-md text-xs" :class="{
                                            'badge-success': booking.status === 'Completed',
                                            'badge-warning': booking.status === 'Pending' || booking.status === 'Finding CleanPro',
                                            'badge-primary': booking.status === 'CleanPro Assigned',
                                            'badge-info': booking.status === 'Confirmed' || booking.status === 'In Progress',
                                            'badge-error': booking.status === 'Cancelled'
                                        }">
                                            <span class="hidden sm:inline">{{ booking.status }}</span>
                                            <span class="sm:hidden truncate">{{ booking.status }}</span>
                                        </div>
                                    </td>
                                    <td class="hidden sm:table-cell">
                                        <div class="font-bold text-primary">{{ formatPrice(booking.total, booking.currency) }}</div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        
                        <!-- Empty State -->
                        <div v-if="bookings.length === 0" class="text-center py-12">
                            <div class="text-6xl mb-4">
                                <svg class="w-16 h-16 mx-auto text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-primary mb-2">{{ t('bookings.empty_state.title') }}</h3>
                            <p class="text-slate-600 mb-4">{{ t('bookings.empty_state.subtitle') }}</p>
                            <Link href="/booking" class="btn btn-primary">{{ t('bookings.empty_state.book_now') }}</Link>
                        </div>
                    </div>
                    
                    <!-- Pagination -->
                    <div v-if="bookings.length > 0" class="flex justify-between items-center mt-6">
                        <div class="text-sm text-slate-600">
                            {{ t('bookings.pagination.showing', { 
                                start: (currentPage - 1) * itemsPerPage + 1,
                                end: Math.min(currentPage * itemsPerPage, totalBookings),
                                total: totalBookings
                            }) }}
                        </div>
                        <div class="join">
                            <button 
                                class="join-item btn btn-sm"
                                :disabled="currentPage === 1"
                                @click="currentPage--"
                            >
                                «
                            </button>
                            <button 
                                v-for="page in displayedPages" 
                                :key="page"
                                class="join-item btn btn-sm"
                                :class="{ 'btn-active': page === currentPage }"
                                @click="currentPage = page"
                            >
                                {{ page }}
                            </button>
                            <button 
                                class="join-item btn btn-sm"
                                :disabled="currentPage === totalPages"
                                @click="currentPage++"
                            >
                                »
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Booking Details Modal -->
        <dialog id="booking_modal" class="modal">
            <div class="modal-box max-w-2xl">
                <form method="dialog">
                    <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2 text-gray-400 hover:text-gray-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </form>
                
                <h3 class="font-bold text-lg text-primary mb-4">{{ t('bookings.modal.title') }}</h3>
                
                <div v-if="selectedBooking" class="space-y-4">
                    <!-- Booking ID and Status -->
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm text-slate-600">{{ t('bookings.modal.booking_id') }}</p>
                            <p class="font-mono font-semibold">#{{ selectedBooking.id }}</p>
                        </div>
                        <div class="badge text-lg px-4 py-3" :class="{
                            'badge-success': selectedBooking.status === 'Completed',
                            'badge-warning': selectedBooking.status === 'Pending' || selectedBooking.status === 'Finding CleanPro',
                            'badge-primary': selectedBooking.status === 'CleanPro Assigned',
                            'badge-info': selectedBooking.status === 'Confirmed' || selectedBooking.status === 'In Progress',
                            'badge-error': selectedBooking.status === 'Cancelled'
                        }">
                            {{ selectedBooking.status }}
                        </div>
                    </div>

                    <div class="divider"></div>

                    <!-- Service Details -->
                    <div class="bg-base-200/50 rounded-lg p-4">
                        <div class="flex items-center space-x-4">
                            <div class="text-4xl">{{ selectedBooking.service.icon }}</div>
                            <div class="flex-1">
                                <h4 class="font-semibold text-lg">{{ selectedBooking.service.name }}</h4>
                                <p class="text-sm text-slate-600">{{ t('bookings.modal.duration_text', { hours: selectedBooking.hours }) }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-slate-600">{{ t('bookings.modal.total_amount') }}</p>
                                <p class="font-bold text-xl text-primary">{{ formatPrice(selectedBooking.total, selectedBooking.currency) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Date, Time & Location -->
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-slate-600 mb-1">{{ t('bookings.modal.date_time') }}</p>
                            <div class="flex items-center space-x-2">
                                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <span class="font-medium">{{ formatDate(selectedBooking.date) }}</span>
                            </div>
                            <div class="flex items-center space-x-2 mt-1">
                                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="font-medium">{{ selectedBooking.time }}</span>
                            </div>
                        </div>
                        
                        <div>
                            <p class="text-sm text-slate-600 mb-1">{{ t('bookings.modal.service_address') }}</p>
                            <div class="flex items-start space-x-2">
                                <svg class="w-5 h-5 text-primary mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <div>
                                    <span class="font-medium">{{ selectedBooking.address }}</span>
                                    <div v-if="selectedBooking.city" class="text-sm text-slate-600">{{ selectedBooking.city }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Customer Information (if available) -->
                    <div class="space-y-2">
                        <p class="text-sm text-slate-600">{{ t('bookings.modal.customer_information') }}</p>
                        <div class="bg-base-200/50 rounded-lg p-4 space-y-2">
                            <div class="flex items-center space-x-2">
                                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <span>{{ selectedBooking.name }}</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                                <span>{{ selectedBooking.phone }}</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                <span>{{ selectedBooking.email }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Special Instructions -->
                    <div v-if="selectedBooking.instructions" class="space-y-2">
                        <p class="text-sm text-slate-600">{{ t('bookings.modal.special_instructions') }}</p>
                        <div class="bg-base-200/50 rounded-lg p-4">
                            <p class="text-sm">{{ selectedBooking.instructions }}</p>
                        </div>
                    </div>
                </div>

                <!-- Modal Actions -->
                <div class="modal-action">
                    <button v-if="selectedBooking?.status === 'Scheduled'" class="btn btn-error btn-outline">
                        {{ t('bookings.modal.cancel_booking') }}
                    </button>
                    <button v-if="selectedBooking?.status === 'Scheduled'" class="btn btn-primary">
                        {{ t('bookings.modal.reschedule') }}
                    </button>
                    <form method="dialog">
                        <button class="btn btn-outline">{{ t('bookings.modal.close') }}</button>
                    </form>
                </div>
            </div>
            <form method="dialog" class="modal-backdrop">
                <button>close</button>
            </form>
        </dialog>

        <!-- Dock Navigation -->
        <Dock :user="props.user" v-model:current-tab="currentTab" />

        <!-- Success Modal -->
        <div v-if="showSuccessModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4 shadow-2xl">
                <!-- Success Icon -->
                <div class="text-center mb-4">
                    <div class="w-16 h-16 mx-auto bg-green-100 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ t('bookings.success_modal.title') }}</h3>
                </div>

                <!-- Content -->
                <div class="text-center mb-6">
                    <p class="text-gray-600 mb-4">{{ modalData?.message }}</p>
                    <div v-if="modalData?.cleaner_assigned" class="p-3 bg-green-50 rounded-lg mb-4">
                        <p class="text-sm text-green-700">{{ t('bookings.success_modal.cleaner_assigned') }}</p>
                    </div>
                    
                    <div v-else class="p-3 bg-blue-50 rounded-lg mb-4">
                        <p class="text-sm text-blue-700">{{ t('bookings.success_modal.finding_cleaner') }}</p>
                        <p class="text-xs text-blue-600 mt-1">{{ t('bookings.success_modal.notification_info') }}</p>
                        <p class="text-xs text-blue-600">{{ t('bookings.success_modal.time_estimate') }}</p>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="text-center">
                    <button 
                        @click="closeModal"
                        class="w-full px-6 py-3 bg-gradient-to-r from-primary-500 to-secondary-300 text-white rounded-xl font-medium hover:scale-[1.02] transform transition-all duration-200"
                    >
                        {{ t('bookings.success_modal.continue') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3'
import { ref, computed, onMounted } from 'vue'
import Dock from '@/Components/Dock.vue'
import { useTranslations } from '@/Composables/useTranslations'

// Props from backend
const props = defineProps({
    bookings: {
        type: Array,
        default: () => []
    },
    user: {
        type: Object,
        required: true
    }
})

const { t } = useTranslations()

// Currency formatting function
const formatPrice = (price, currency = 'USD') => {
    const currencySymbols = {
        'USD': '$',
        'EUR': '€',
        'GBP': '£'
    }
    const symbol = currencySymbols[currency] || currency
    return `${symbol}${price}`
}

// Navigation state
const currentTab = ref('bookings')

// Pagination state
const currentPage = ref(1)
const itemsPerPage = ref(5)

// Selected booking for modal
const selectedBooking = ref(null)

// Use real booking data from backend
const allBookings = computed(() => props.bookings || [])

// Pagination computed properties
const totalBookings = computed(() => allBookings.value.length)
const totalPages = computed(() => Math.ceil(totalBookings.value / itemsPerPage.value))

// Get paginated bookings
const bookings = computed(() => {
    const start = (currentPage.value - 1) * itemsPerPage.value
    const end = start + itemsPerPage.value
    return allBookings.value.slice(start, end)
})

// Calculate which page numbers to display
const displayedPages = computed(() => {
    const pages = []
    const maxPages = 5 // Maximum number of page buttons to show
    
    if (totalPages.value <= maxPages) {
        // Show all pages if total is less than max
        for (let i = 1; i <= totalPages.value; i++) {
            pages.push(i)
        }
    } else {
        // Show limited pages with ellipsis logic
        if (currentPage.value <= 3) {
            for (let i = 1; i <= 4; i++) pages.push(i)
        } else if (currentPage.value >= totalPages.value - 2) {
            for (let i = totalPages.value - 3; i <= totalPages.value; i++) pages.push(i)
        } else {
            for (let i = currentPage.value - 1; i <= currentPage.value + 1; i++) pages.push(i)
        }
    }
    
    return pages
})

// Modal handling
const showSuccessModal = ref(false)
const modalData = ref(null)

onMounted(() => {
    const urlParams = new URLSearchParams(window.location.search)
    
    console.log('URL params:', Object.fromEntries(urlParams))
    
    if (urlParams.get('success') === '1') {
        modalData.value = {
            success: true,
            booking_id: urlParams.get('booking_id'),
            cleaner_assigned: urlParams.get('cleaner_assigned') === '1',
            message: decodeURIComponent(urlParams.get('message') || '').replace(/\+/g, ' ')
        }
        showSuccessModal.value = true
        
        // Clean up URL after showing modal
        const cleanUrl = window.location.pathname
        window.history.replaceState({}, document.title, cleanUrl)
    }
})

const closeModal = () => {
    showSuccessModal.value = false
}

// Date formatting
const formatDate = (date) => {
    if (!date) return ''
    const options = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' }
    return new Date(date).toLocaleDateString(undefined, options)
}


// Booking details modal
const viewBookingDetails = (booking) => {
    selectedBooking.value = booking
    // Add mock customer data if not present
    if (!booking.customer) {
        selectedBooking.value.customer = {
            name: 'John Doe',
            phone: '+1 (555) 123-4567',
            email: 'john.doe@example.com'
        }
    }
    // Add mock special instructions for some bookings
    if (booking.id === 'BK002' || booking.id === 'BK005') {
        selectedBooking.value.instructions = 'Please use eco-friendly products. Pets in the house - 2 cats.'
    }
    // Open the modal
    document.getElementById('booking_modal').showModal()
}
</script>

<style scoped>
/* Custom glassmorphism effect */
.backdrop-blur-sm {
    backdrop-filter: blur(10px);
}

/* Table hover effects */
.table tbody tr:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

/* Pagination button styling */
.join .btn {
    background-color: white !important;
    border-color: #e5e7eb !important;
    color: #004AAD !important;
}

.join .btn:hover:not(:disabled) {
    background-color: #f3f4f6 !important;
    border-color: #d1d5db !important;
}

.join .btn-active {
    background-color: #004AAD !important;
    border-color: #004AAD !important;
    color: white !important;
}

.join .btn:disabled {
    background-color: #f9fafb !important;
    color: #9ca3af !important;
}

/* Modal styling - force light background */
.modal-box {
    background-color: #ffffff !important;
    color: #1f2937 !important;
}

.modal-box .bg-base-200\/50 {
    background-color: rgba(249, 250, 251, 0.5) !important;
}
</style>