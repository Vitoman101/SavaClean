<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-primary-50 to-secondary-50">
        <Head title="Profile" />
        
        <!-- Header -->
        <div class="backdrop-blur-sm border-b border-white/20">
            <div class="container mx-auto px-6 py-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-primary">My Profile</h1>
                        <p class="text-base-content/70 mt-1">Manage your account settings and preferences</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <main class="pb-20 container mx-auto px-6 py-8">
            <div class="grid lg:grid-cols-3 gap-6">
                <!-- Left Column - Profile Card -->
                <div class="lg:col-span-1">
                    <div class="card bg-white/80 backdrop-blur-sm shadow-xl border border-white/20">
                        <div class="card-body items-center text-center">
                            
                            <!-- User Info -->
                            <h2 class="card-title text-2xl">{{ props.user.first_name }} {{ props.user.last_name }}</h2>
                            <p class="text-slate-600">{{ props.user.email }}</p>
                            
                            <div class="divider"></div>
                            
                            <!-- Quick Stats -->
                            <div class="w-full space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-slate-600">Member Since</span>
                                    <span class="font-medium">{{ formatDate(props.user.created_at) }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-slate-600">Total Bookings</span>
                                    <span class="font-medium">12</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-slate-600">Status</span>
                                    <span class="badge badge-success">Active</span>
                                </div>
                            </div>
                            
                            <div class="card-actions w-full mt-6">
                                <button @click="handleLogout" class="btn btn-error btn-outline w-full">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                    Logout
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Settings -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Personal Information -->
                    <div class="card bg-white/80 backdrop-blur-sm shadow-xl border border-white/20">
                        <div class="card-body">
                            <h3 class="text-xl font-bold text-primary mb-4">Personal Information</h3>
                            
                            <form @submit.prevent="updateProfile">
                                <div class="grid md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="label">
                                            <span class="label-text text-primary-500 font-medium">First Name</span>
                                        </label>
                                        <input 
                                            type="text" 
                                            v-model="profileForm.first_name"
                                            class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                            :class="{ 'border-red-300': profileForm.errors.first_name }"
                                        />
                                        <span v-if="profileForm.errors.first_name" class="text-error text-sm mt-1">
                                            {{ profileForm.errors.first_name }}
                                        </span>
                                    </div>
                                    
                                    <div>
                                        <label class="label">
                                            <span class="label-text text-primary-500 font-medium">Last Name</span>
                                        </label>
                                        <input 
                                            type="text" 
                                            v-model="profileForm.last_name"
                                            class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                            :class="{ 'border-red-300': profileForm.errors.last_name }"
                                        />
                                    </div>
                                    
                                    <div>
                                        <label class="label">
                                            <span class="label-text text-primary-500 font-medium">Email</span>
                                        </label>
                                        <input 
                                            type="email" 
                                            v-model="profileForm.email"
                                            class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                            :class="{ 'border-red-300': profileForm.errors.email }"
                                        />
                                    </div>
                                    
                                    <div>
                                        <label class="label">
                                            <span class="label-text text-primary-500 font-medium">Phone</span>
                                        </label>
                                        <input 
                                            type="tel" 
                                            v-model="profileForm.phone"
                                            class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                            :class="{ 'border-red-300': profileForm.errors.phone }"
                                        />
                                    </div>
                                    
                                    <div class="md:col-span-2">
                                        <label class="label">
                                            <span class="label-text text-primary-500 font-medium">Address</span>
                                        </label>
                                        <input 
                                            type="text" 
                                            v-model="profileForm.address"
                                            class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                            placeholder="123 Main Street, Apt 4B"
                                        />
                                    </div>
                                    
                                    <div>
                                        <label class="label">
                                            <span class="label-text text-primary-500 font-medium">City</span>
                                        </label>
                                        <input 
                                            type="text" 
                                            v-model="profileForm.city"
                                            class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                        />
                                    </div>
                                    
                                    <div>
                                        <label class="label">
                                            <span class="label-text text-primary-500 font-medium">ZIP Code</span>
                                        </label>
                                        <input 
                                            type="text" 
                                            v-model="profileForm.zip_code"
                                            class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                        />
                                    </div>
                                </div>
                                
                                <div class="flex justify-end mt-6">
                                    <button 
                                        type="submit" 
                                        class="btn btn-primary"
                                        :disabled="profileForm.processing"
                                    >
                                        <span v-if="!profileForm.processing">Save Changes</span>
                                        <span v-else class="loading loading-spinner loading-sm"></span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Security Settings -->
                    <div class="card bg-white/80 backdrop-blur-sm shadow-xl border border-white/20">
                        <div class="card-body">
                            <h3 class="text-xl font-bold text-primary mb-4">Security Settings</h3>
                            
                            <form @submit.prevent="updatePassword">
                                <div class="space-y-4">
                                    <div>
                                        <label class="label">
                                            <span class="label-text text-primary-500 font-medium">Current Password</span>
                                        </label>
                                        <input 
                                            type="password" 
                                            v-model="passwordForm.current_password"
                                            class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                            :class="{ 'border-red-300': passwordForm.errors.current_password }"
                                        />
                                        <span v-if="passwordForm.errors.current_password" class="text-error text-sm mt-1">
                                            {{ passwordForm.errors.current_password }}
                                        </span>
                                    </div>
                                    
                                    <div>
                                        <label class="label">
                                            <span class="label-text text-primary-500 font-medium">New Password</span>
                                        </label>
                                        <input 
                                            type="password" 
                                            v-model="passwordForm.password"
                                            class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                            :class="{ 'border-red-300': passwordForm.errors.password }"
                                        />
                                        <span v-if="passwordForm.errors.password" class="text-error text-sm mt-1">
                                            {{ passwordForm.errors.password }}
                                        </span>
                                        <p class="text-sm text-slate-500 mt-1">Password must be at least 8 characters long</p>
                                    </div>
                                    
                                    <div>
                                        <label class="label">
                                            <span class="label-text text-primary-500 font-medium">Confirm New Password</span>
                                        </label>
                                        <input 
                                            type="password" 
                                            v-model="passwordForm.password_confirmation"
                                            class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                            :class="{ 'border-red-300': passwordForm.errors.password_confirmation }"
                                        />
                                        <span v-if="passwordForm.errors.password_confirmation" class="text-error text-sm mt-1">
                                            {{ passwordForm.errors.password_confirmation }}
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="flex justify-between items-center mt-6">
                                    <p class="text-sm text-slate-600">
                                        Password last changed: <span class="font-medium">{{ formatPasswordDate(props.user.password_updated_at) }}</span>
                                    </p>
                                    <button 
                                        type="submit" 
                                        class="btn btn-primary"
                                        :disabled="passwordForm.processing"
                                    >
                                        Update Password
                                    </button>
                                </div>
                            </form>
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

        <!-- DaisyUI Dock Navigation -->
        <div class="dock fixed bottom-0 left-0 right-0 bg-white/90 backdrop-blur-sm border-t border-white/30">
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
            
            <button :class="{ 'dock-active': currentTab === 'services' }" @click="currentTab = 'services'">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-[1.2em]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                <span class="dock-label">Services</span>
            </button>
            
            <button :class="{ 'dock-active': currentTab === 'profile' }" @click="currentTab = 'profile'">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-[1.2em]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span class="dock-label">Profile</span>
            </button>
        </div>
    </div>
</template>

<script setup>
import { Head, useForm, router } from '@inertiajs/vue3'
import { ref, computed } from 'vue'

// Props
const props = defineProps({
    user: Object,
    mustVerifyEmail: Boolean,
    status: String
})

// Navigation state
const currentTab = ref('profile')

// Alert state
const showAlert = ref(false)
const alertMessage = ref('')
const alertType = ref('success')

// Forms
const profileForm = useForm({
    first_name: props.user.first_name || '',
    last_name: props.user.last_name || '',
    email: props.user.email || '',
    phone: props.user.phone || '',
    address: props.user.address || '',
    city: props.user.city || '',
    zip_code: props.user.zip_code || ''
})

const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: ''
})

// Methods
const formatDate = (date) => {
    if (!date) return ''
    return new Date(date).toLocaleDateString(undefined, { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    })
}

const formatPasswordDate = (date) => {
    if (!date) return 'Never'
    return new Date(date).toLocaleDateString(undefined, { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    })
}

const navigateTo = (url) => {
    window.location.href = url
}

const showAlertMessage = (message, type = 'success') => {
    alertMessage.value = message
    alertType.value = type
    showAlert.value = true
    setTimeout(() => {
        showAlert.value = false
    }, 3000)
}

const updateProfile = () => {
    profileForm.patch(route('profile.update'), {
        preserveScroll: true,
        onSuccess: () => {
            showAlertMessage('Profile updated successfully!')
        },
        onError: () => {
            showAlertMessage('Error updating profile', 'error')
        }
    })
}

const updatePassword = () => {
    passwordForm.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => {
            passwordForm.reset()
            showAlertMessage('Password updated successfully!')
        },
        onError: () => {
            showAlertMessage('Error updating password', 'error')
        }
    })
}

const handleLogout = () => {
    router.post(route('logout'))
}
</script>

<style scoped>
/* Custom glassmorphism effect */
.backdrop-blur-sm {
    backdrop-filter: blur(10px);
}


</style>