<template>
    <div class="dock fixed bottom-0 left-0 right-0 bg-white/90 backdrop-blur-sm border-t border-white/30">
        <!-- Client Dock (for non-cleaners) -->
        <template v-if="!user?.role || user?.role !== 'cleaner'">
            <button :class="{ 'dock-active': currentTab === 'dashboard' }" @click="navigateTo('/dashboard')">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-[1.2em]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span class="dock-label">Home</span>
            </button>
            
            <button :class="{ 'dock-active': currentTab === 'bookings' }" @click="navigateTo('/bookings')">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-[1.2em]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="dock-label">Bookings</span>
            </button>
            
            <button :class="{ 'dock-active': currentTab === 'services' }" @click="setCurrentTab('services')">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-[1.2em]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                <span class="dock-label">Services</span>
            </button>
        </template>

        <!-- Cleaner Dock -->
        <template v-else>
            <button :class="{ 'dock-active': currentTab === 'dashboard' }" @click="navigateTo('/cleaner/dashboard')">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-[1.2em]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span class="dock-label">Home</span>
            </button>
            
            <button :class="{ 'dock-active': currentTab === 'availability' }" @click="setCurrentTab('availability')">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-[1.2em]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="dock-label">Availability</span>
            </button>
            
            <button :class="{ 'dock-active': currentTab === 'assignments' }" @click="setCurrentTab('assignments')">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-[1.2em]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
                <span class="dock-label">Assignments</span>
            </button>
        </template>
        
        <!-- Profile button (common to both) -->
        <button :class="{ 'dock-active': currentTab === 'profile' }" @click="navigateTo('/profile')">
            <svg xmlns="http://www.w3.org/2000/svg" class="size-[1.2em]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span class="dock-label">Profile</span>
        </button>
    </div>
</template>

<script setup>
import { router } from '@inertiajs/vue3'

// Props
const props = defineProps({
    user: {
        type: Object,
        required: false,
        default: () => ({ role: 'client' })
    },
    currentTab: {
        type: String,
        default: 'dashboard'
    }
})

// Emits
const emit = defineEmits(['update:currentTab'])

// Methods
const navigateTo = (url) => {
    router.visit(url)
}

const setCurrentTab = (tab) => {
    emit('update:currentTab', tab)
}
</script>