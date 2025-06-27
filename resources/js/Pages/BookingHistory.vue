<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-primary-50 to-secondary-50">
        <Head title="Booking History" />
        
        <!-- Header -->
        <div class="backdrop-blur-sm border-b border-white/20">
            <div class="container mx-auto px-6 py-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-primary">Booking History</h1>
                        <p class="text-base-content/70 mt-1">View all your past and upcoming bookings</p>
                    </div>
                    <div class="flex items-center space-x-4 pr-2 sm:pr-0">
                        <Link href="/booking" class="btn btn-primary">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            New Booking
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
                    <h2 class="card-title text-primary mb-4">Your Bookings</h2>
                    
                    <div class="overflow-x-auto">
                        <table class="table">
                            <!-- Table Header -->
                            <thead>
                                <tr>
                                    <th class="w-16 sm:w-auto">ID</th>
                                    <th>Service</th>
                                    <th class="hidden sm:table-cell">Date & Time</th>
                                    <th class="hidden lg:table-cell">Duration</th>
                                    <th>Status</th>
                                    <th class="hidden sm:table-cell">Total</th>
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
                                    <td class="w-16 sm:w-auto">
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
                                    <td>
                                        <div class="badge badge-sm sm:badge-md" :class="{
                                            'badge-success': booking.status === 'Completed',
                                            'badge-warning': booking.status === 'Scheduled',
                                            'badge-info': booking.status === 'In Progress',
                                            'badge-error': booking.status === 'Cancelled'
                                        }">
                                            <span class="hidden sm:inline">{{ booking.status }}</span>
                                            <span class="sm:hidden">{{ booking.status.substring(0, 4) }}</span>
                                        </div>
                                    </td>
                                    <td class="hidden sm:table-cell">
                                        <div class="font-bold text-primary">${{ booking.total }}</div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        
                        <!-- Empty State -->
                        <div v-if="bookings.length === 0" class="text-center py-12">
                            <div class="text-6xl mb-4">📅</div>
                            <h3 class="text-xl font-semibold text-primary mb-2">No bookings yet</h3>
                            <p class="text-slate-600 mb-4">Start by booking your first cleaning service</p>
                            <Link href="/booking" class="btn btn-primary">Book Now</Link>
                        </div>
                    </div>
                    
                    <!-- Pagination -->
                    <div v-if="bookings.length > 0" class="flex justify-between items-center mt-6">
                        <div class="text-sm text-slate-600">
                            Showing {{ (currentPage - 1) * itemsPerPage + 1 }} to {{ Math.min(currentPage * itemsPerPage, totalBookings) }} of {{ totalBookings }} bookings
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
                    <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2 text-gray-400 hover:text-gray-600">✕</button>
                </form>
                
                <h3 class="font-bold text-lg text-primary mb-4">Booking Details</h3>
                
                <div v-if="selectedBooking" class="space-y-4">
                    <!-- Booking ID and Status -->
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm text-slate-600">Booking ID</p>
                            <p class="font-mono font-semibold">#{{ selectedBooking.id }}</p>
                        </div>
                        <div class="badge text-lg px-4 py-3" :class="{
                            'badge-success': selectedBooking.status === 'Completed',
                            'badge-warning': selectedBooking.status === 'Scheduled',
                            'badge-info': selectedBooking.status === 'In Progress',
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
                                <p class="text-sm text-slate-600">Duration: {{ selectedBooking.hours }} hours</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-slate-600">Total Amount</p>
                                <p class="font-bold text-xl text-primary">${{ selectedBooking.total }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Date, Time & Location -->
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-slate-600 mb-1">Date & Time</p>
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
                            <p class="text-sm text-slate-600 mb-1">Service Address</p>
                            <div class="flex items-start space-x-2">
                                <svg class="w-5 h-5 text-primary mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span class="font-medium">{{ selectedBooking.address }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Customer Information (if available) -->
                    <div v-if="selectedBooking.customer" class="space-y-2">
                        <p class="text-sm text-slate-600">Customer Information</p>
                        <div class="bg-base-200/50 rounded-lg p-4 space-y-2">
                            <div class="flex items-center space-x-2">
                                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <span>{{ selectedBooking.customer?.name || 'Customer Name' }}</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                                <span>{{ selectedBooking.customer?.phone || '+1 (555) 123-4567' }}</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                <span>{{ selectedBooking.customer?.email || 'customer@example.com' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Special Instructions -->
                    <div v-if="selectedBooking.instructions" class="space-y-2">
                        <p class="text-sm text-slate-600">Special Instructions</p>
                        <div class="bg-base-200/50 rounded-lg p-4">
                            <p class="text-sm">{{ selectedBooking.instructions }}</p>
                        </div>
                    </div>
                </div>

                <!-- Modal Actions -->
                <div class="modal-action">
                    <button v-if="selectedBooking?.status === 'Scheduled'" class="btn btn-error btn-outline">
                        Cancel Booking
                    </button>
                    <button v-if="selectedBooking?.status === 'Scheduled'" class="btn btn-primary">
                        Reschedule
                    </button>
                    <form method="dialog">
                        <button class="btn btn-outline">Close</button>
                    </form>
                </div>
            </div>
            <form method="dialog" class="modal-backdrop">
                <button>close</button>
            </form>
        </dialog>

        <!-- DaisyUI Dock Navigation -->
        <div class="dock fixed bottom-0 left-0 right-0 bg-white/90 backdrop-blur-sm border-t border-white/30">
            <button :class="{ 'dock-active': currentTab === 'dashboard' }" @click="navigateTo('/dashboard')">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-[1.2em]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span class="dock-label">Home</span>
            </button>
            
            <button :class="{ 'dock-active': currentTab === 'bookings' }" @click="currentTab = 'bookings'">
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
            
            <button :class="{ 'dock-active': currentTab === 'profile' }" @click="navigateTo('/profile')">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-[1.2em]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span class="dock-label">Profile</span>
            </button>
        </div>
    </div>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3'
import { ref, computed } from 'vue'

// Navigation state
const currentTab = ref('bookings')

// Pagination state
const currentPage = ref(1)
const itemsPerPage = ref(5)

// Selected booking for modal
const selectedBooking = ref(null)

// Mock booking data (in real app, this would come from props or API)
const allBookings = ref([
    {
        id: 'BK001',
        service: {
            name: 'Basic Cleaning',
            icon: '🧹'
        },
        date: '2024-12-28',
        time: '10:00 AM',
        hours: 3,
        address: '123 Main Street, Apt 4B',
        status: 'Scheduled',
        total: 90
    },
    {
        id: 'BK002',
        service: {
            name: 'Deep Cleaning',
            icon: '✨'
        },
        date: '2024-12-20',
        time: '2:00 PM',
        hours: 4,
        address: '456 Oak Avenue',
        status: 'Completed',
        total: 180
    },
    {
        id: 'BK003',
        service: {
            name: 'Move-in/Move-out',
            icon: '📦'
        },
        date: '2024-12-15',
        time: '9:00 AM',
        hours: 5,
        address: '789 Pine Street',
        status: 'Completed',
        total: 250
    },
    {
        id: 'BK004',
        service: {
            name: 'Basic Cleaning',
            icon: '🧹'
        },
        date: '2025-01-05',
        time: '11:00 AM',
        hours: 2,
        address: '321 Elm Drive',
        status: 'Scheduled',
        total: 60
    },
    // Add more mock data for pagination demo
    {
        id: 'BK005',
        service: { name: 'Deep Cleaning', icon: '✨' },
        date: '2024-12-10',
        time: '3:00 PM',
        hours: 4,
        address: '555 Maple Lane',
        status: 'Completed',
        total: 180
    },
    {
        id: 'BK006',
        service: { name: 'Basic Cleaning', icon: '🧹' },
        date: '2024-12-05',
        time: '9:00 AM',
        hours: 2,
        address: '777 Cedar Court',
        status: 'Completed',
        total: 60
    },
    {
        id: 'BK007',
        service: { name: 'Move-in/Move-out', icon: '📦' },
        date: '2024-11-30',
        time: '10:00 AM',
        hours: 6,
        address: '999 Birch Boulevard',
        status: 'Completed',
        total: 300
    }
])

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

// Date formatting
const formatDate = (date) => {
    if (!date) return ''
    const options = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' }
    return new Date(date).toLocaleDateString(undefined, options)
}

// Navigation
const navigateTo = (url) => {
    window.location.href = url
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