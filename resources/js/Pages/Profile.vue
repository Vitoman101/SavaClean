<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-primary-50 to-secondary-50">
        <Head :title="t('profile.title')" />
        
        <!-- Header -->
        <div class="backdrop-blur-sm border-b border-white/20">
            <div class="container mx-auto px-6 py-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-primary">{{ t('profile.my_profile') }}</h1>
                        <p class="text-base-content/70 mt-1">{{ t('profile.manage_settings') }}</p>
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
                                    <span class="text-slate-600">{{ t('profile.member_since') }}</span>
                                    <span class="font-medium">{{ formatDate(props.user.created_at) }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-slate-600">{{ t('profile.total_bookings') }}</span>
                                    <span class="font-medium">{{ props.bookings_count || 0 }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-slate-600">{{ t('profile.status') }}</span>
                                    <span class="badge badge-success">{{ t('profile.active') }}</span>
                                </div>
                            </div>
                            
                            <div class="card-actions w-full mt-6">
                                <button @click="handleLogout" class="btn btn-error btn-outline w-full">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                    {{ t('profile.logout') }}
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
                            <h3 class="text-xl font-bold text-primary mb-4">{{ t('profile.personal_information') }}</h3>
                            
                            <form @submit.prevent="updateProfile">
                                <div class="grid md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="label">
                                            <span class="label-text text-primary-500 font-medium">{{ t('profile.first_name') }}</span>
                                        </label>
                                        <input 
                                            type="text" 
                                            v-model="profileForm.first_name"
                                            class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                            :class="{ 'border-red-300': profileForm.errors.first_name }"
                                            @input="handleNameInput($event, 'first_name')"
                                            placeholder="John"
                                        />
                                        <span v-if="profileForm.errors.first_name" class="text-error text-sm mt-1">
                                            {{ profileForm.errors.first_name }}
                                        </span>
                                    </div>
                                    
                                    <div>
                                        <label class="label">
                                            <span class="label-text text-primary-500 font-medium">{{ t('profile.last_name') }}</span>
                                        </label>
                                        <input 
                                            type="text" 
                                            v-model="profileForm.last_name"
                                            class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                            :class="{ 'border-red-300': profileForm.errors.last_name }"
                                            @input="handleNameInput($event, 'last_name')"
                                            placeholder="Doe"
                                        />
                                    </div>
                                    
                                    <div>
                                        <label class="label">
                                            <span class="label-text text-primary-500 font-medium">{{ t('profile.email') }}</span>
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
                                            <span class="label-text text-primary-500 font-medium">{{ t('profile.phone') }}</span>
                                        </label>
                                        <input 
                                            type="tel" 
                                            v-model="profileForm.phone"
                                            class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                            :class="{ 'border-red-300': profileForm.errors.phone }"
                                            @input="handlePhoneInput($event)"
                                            placeholder="+1 (555) 123-4567"
                                        />
                                    </div>
                                    
                                    <div class="md:col-span-2">
                                        <label class="label">
                                            <span class="label-text text-primary-500 font-medium">{{ t('profile.address') }}</span>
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
                                            <span class="label-text text-primary-500 font-medium">{{ t('profile.city') }}</span>
                                        </label>
                                        <input 
                                            type="text" 
                                            v-model="profileForm.city"
                                            class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                        />
                                    </div>
                                    
                                    <div>
                                        <label class="label">
                                            <span class="label-text text-primary-500 font-medium">{{ t('profile.zip_code') }}</span>
                                        </label>
                                        <input 
                                            type="text" 
                                            v-model="profileForm.zip_code"
                                            class="mt-1 block w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all"
                                            @input="handleZipCodeInput($event)"
                                            placeholder="12345"
                                        />
                                    </div>
                                </div>
                                
                                <div class="flex justify-end mt-6">
                                    <button 
                                        type="submit" 
                                        class="btn btn-primary"
                                        :disabled="profileForm.processing"
                                    >
                                        <span v-if="!profileForm.processing">{{ t('profile.save_changes') }}</span>
                                        <span v-else class="loading loading-spinner loading-sm"></span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Security Settings -->
                    <div class="card bg-white/80 backdrop-blur-sm shadow-xl border border-white/20">
                        <div class="card-body">
                            <h3 class="text-xl font-bold text-primary mb-4">{{ t('profile.security_settings') }}</h3>
                            
                            <form @submit.prevent="updatePassword">
                                <div class="space-y-4">
                                    <div>
                                        <label class="label">
                                            <span class="label-text text-primary-500 font-medium">{{ t('profile.current_password') }}</span>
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
                                            <span class="label-text text-primary-500 font-medium">{{ t('profile.new_password') }}</span>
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
                                        <p class="text-sm text-slate-500 mt-1">{{ t('profile.password_help') }}</p>
                                    </div>
                                    
                                    <div>
                                        <label class="label">
                                            <span class="label-text text-primary-500 font-medium">{{ t('profile.confirm_password') }}</span>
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
                                        {{ t('profile.password_last_changed') }}: <span class="font-medium">{{ formatPasswordDate(props.user.password_updated_at) }}</span>
                                    </p>
                                    <button 
                                        type="submit" 
                                        class="btn btn-primary"
                                        :disabled="passwordForm.processing"
                                    >
                                        {{ t('profile.update_password') }}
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

        <!-- Dock Navigation -->
        <Dock :user="user" v-model:current-tab="currentTab" />
    </div>
</template>

<script setup>
import { Head, useForm, router } from '@inertiajs/vue3'
import { ref } from 'vue'
import Dock from '@/Components/Dock.vue'
import { useTranslations } from '@/Composables/useTranslations'

// Props
const props = defineProps({
    user: Object,
    bookings_count: Number,
    mustVerifyEmail: Boolean,
    status: String
})

const { t } = useTranslations()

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
            showAlertMessage(t('profile.profile_updated'))
        },
        onError: () => {
            showAlertMessage(t('profile.error_updating_profile'), 'error')
        }
    })
}

const updatePassword = () => {
    passwordForm.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => {
            passwordForm.reset()
            showAlertMessage(t('profile.password_updated'))
        },
        onError: () => {
            showAlertMessage(t('profile.error_updating_password'), 'error')
        }
    })
}

const handleNameInput = (event, fieldName) => {
    const value = event.target.value
    const filteredValue = value.replace(/[0-9]/g, '')
    profileForm[fieldName] = filteredValue
    if (filteredValue !== value) {
        event.target.value = filteredValue
    }
}

const handlePhoneInput = (event) => {
    const value = event.target.value
    const filteredValue = value.replace(/[^0-9+\-\s\(\)]/g, '')
    profileForm.phone = filteredValue
    if (filteredValue !== value) {
        event.target.value = filteredValue
    }
}

const handleZipCodeInput = (event) => {
    const value = event.target.value
    const filteredValue = value.replace(/[^0-9]/g, '')
    profileForm.zip_code = filteredValue
    if (filteredValue !== value) {
        event.target.value = filteredValue
    }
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