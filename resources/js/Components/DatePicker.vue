<template>
    <div class="relative">
        <!-- Input Field -->
        <div class="relative" ref="inputRef">
            <input 
                type="text" 
                :value="displayDate"
                @click="toggleCalendar"
                readonly
                class="mt-1 block w-full px-3 py-2.5 pr-10 border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary-300 focus:border-secondary-300 transition-all cursor-pointer bg-white"
                :placeholder="placeholder"
            />
            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
        </div>

        <!-- Calendar Dropdown (Teleported to body) -->
        <Teleport to="body">
            <transition
                enter-active-class="transition ease-out duration-200"
                enter-from-class="opacity-0 translate-y-1"
                enter-to-class="opacity-100 translate-y-0"
                leave-active-class="transition ease-in duration-150"
                leave-from-class="opacity-100 translate-y-0"
                leave-to-class="opacity-0 translate-y-1"
            >
                <div 
                    v-if="showCalendar" 
                    class="fixed z-[9999] bg-white rounded-xl shadow-xl border border-gray-200 p-4 min-w-[320px]"
                    :style="dropdownStyle"
                >
                <!-- Month/Year Header -->
                <div class="flex items-center justify-between mb-4">
                    <button 
                        @click="previousMonth" 
                        type="button"
                        class="p-2 hover:bg-gray-100 rounded-lg transition-colors"
                        :disabled="!canGoPrevious"
                        :class="{ 'opacity-50 cursor-not-allowed': !canGoPrevious }"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </button>
                    
                    <div class="text-lg font-semibold text-primary-500">
                        {{ monthNames[currentMonth] }} {{ currentYear }}
                    </div>
                    
                    <button 
                        @click="nextMonth" 
                        type="button"
                        class="p-2 hover:bg-gray-100 rounded-lg transition-colors"
                        :disabled="!canGoNext"
                        :class="{ 'opacity-50 cursor-not-allowed': !canGoNext }"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </button>
                </div>

                <!-- Day Labels -->
                <div class="grid grid-cols-7 gap-1 mb-2">
                    <div v-for="day in dayLabels" :key="day" class="text-center text-xs font-medium text-gray-500 py-2">
                        {{ day }}
                    </div>
                </div>

                <!-- Calendar Days -->
                <div class="grid grid-cols-7 gap-1">
                    <!-- Empty cells for days before month starts -->
                    <div v-for="n in firstDayOfMonth" :key="'empty-' + n"></div>
                    
                    <!-- Days of the month -->
                    <button
                        v-for="day in daysInMonth"
                        :key="day"
                        @click="selectDate(day)"
                        type="button"
                        class="p-2 text-sm rounded-lg transition-all hover:bg-secondary-50"
                        :class="{
                            'bg-gradient-to-r from-primary-500 to-secondary-300 text-white hover:scale-105': isSelected(day),
                            'text-gray-400 cursor-not-allowed hover:bg-transparent': !isDateSelectable(day),
                            'text-gray-700': isDateSelectable(day) && !isSelected(day),
                            'font-semibold border-2 border-primary-300': isToday(day) && !isSelected(day)
                        }"
                        :disabled="!isDateSelectable(day)"
                    >
                        {{ day }}
                    </button>
                </div>

                <!-- Today Button -->
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <button
                        @click="selectToday"
                        type="button"
                        class="w-full py-2 text-sm font-medium text-primary-500 hover:bg-primary-50 rounded-lg transition-colors"
                        v-if="isTodaySelectable"
                    >
                        Today
                    </button>
                </div>
            </div>
        </transition>
        
        <!-- Click outside handler (also teleported) -->
        <div v-if="showCalendar" @click="closeCalendar" class="fixed inset-0 z-[9998]"></div>
        </Teleport>
    </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, onBeforeUnmount } from 'vue'

const props = defineProps({
    modelValue: String,
    min: String,
    max: String,
    placeholder: {
        type: String,
        default: 'Select a date'
    }
})

const emit = defineEmits(['update:modelValue'])

const showCalendar = ref(false)
const currentMonth = ref(new Date().getMonth())
const currentYear = ref(new Date().getFullYear())
const inputRef = ref(null)
const dropdownStyle = ref({})

const monthNames = [
    'January', 'February', 'March', 'April', 'May', 'June',
    'July', 'August', 'September', 'October', 'November', 'December'
]

const dayLabels = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']

// Get first day of month (0 = Sunday, 6 = Saturday)
const firstDayOfMonth = computed(() => {
    return new Date(currentYear.value, currentMonth.value, 1).getDay()
})

// Get number of days in current month
const daysInMonth = computed(() => {
    return new Date(currentYear.value, currentMonth.value + 1, 0).getDate()
})

// Format display date
const displayDate = computed(() => {
    if (!props.modelValue) return ''
    const date = new Date(props.modelValue)
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }
    return date.toLocaleDateString(undefined, options)
})

// Parse min/max dates
const minDate = computed(() => props.min ? new Date(props.min) : null)
const maxDate = computed(() => props.max ? new Date(props.max) : null)

// Check if date is selectable
const isDateSelectable = (day) => {
    const date = new Date(currentYear.value, currentMonth.value, day)
    date.setHours(0, 0, 0, 0)
    
    if (minDate.value) {
        const min = new Date(minDate.value)
        min.setHours(0, 0, 0, 0)
        if (date < min) return false
    }
    
    if (maxDate.value) {
        const max = new Date(maxDate.value)
        max.setHours(0, 0, 0, 0)
        if (date > max) return false
    }
    
    return true
}

// Check if date is selected
const isSelected = (day) => {
    if (!props.modelValue) return false
    const selected = new Date(props.modelValue)
    return selected.getDate() === day && 
           selected.getMonth() === currentMonth.value && 
           selected.getFullYear() === currentYear.value
}

// Check if date is today
const isToday = (day) => {
    const today = new Date()
    return today.getDate() === day && 
           today.getMonth() === currentMonth.value && 
           today.getFullYear() === currentYear.value
}

// Check if today is selectable
const isTodaySelectable = computed(() => {
    const today = new Date()
    today.setHours(0, 0, 0, 0)
    
    if (minDate.value) {
        const min = new Date(minDate.value)
        min.setHours(0, 0, 0, 0)
        if (today < min) return false
    }
    
    if (maxDate.value) {
        const max = new Date(maxDate.value)
        max.setHours(0, 0, 0, 0)
        if (today > max) return false
    }
    
    return true
})

// Navigation controls
const canGoPrevious = computed(() => {
    if (!minDate.value) return true
    const firstDay = new Date(currentYear.value, currentMonth.value, 1)
    return firstDay >= minDate.value
})

const canGoNext = computed(() => {
    if (!maxDate.value) return true
    const lastDay = new Date(currentYear.value, currentMonth.value + 1, 0)
    return lastDay <= maxDate.value
})

// Calculate dropdown position
const calculateDropdownPosition = () => {
    if (!inputRef.value) return
    
    const rect = inputRef.value.getBoundingClientRect()
    const spaceBelow = window.innerHeight - rect.bottom
    const spaceAbove = rect.top
    const dropdownHeight = 400 // Approximate height of calendar
    
    // Position horizontally centered or left-aligned based on space
    let left = rect.left
    const dropdownWidth = 320 // min-width of calendar
    if (rect.left + dropdownWidth > window.innerWidth) {
        left = window.innerWidth - dropdownWidth - 20
    }
    
    // Position vertically - prefer below, but show above if not enough space
    if (spaceBelow >= dropdownHeight || spaceBelow > spaceAbove) {
        dropdownStyle.value = {
            top: `${rect.bottom + 8}px`,
            left: `${left}px`
        }
    } else {
        dropdownStyle.value = {
            bottom: `${window.innerHeight - rect.top + 8}px`,
            left: `${left}px`
        }
    }
}

// Methods
const toggleCalendar = () => {
    showCalendar.value = !showCalendar.value
    if (showCalendar.value) {
        if (props.modelValue) {
            const date = new Date(props.modelValue)
            currentMonth.value = date.getMonth()
            currentYear.value = date.getFullYear()
        }
        calculateDropdownPosition()
    }
}

const closeCalendar = () => {
    showCalendar.value = false
}

const selectDate = (day) => {
    if (!isDateSelectable(day)) return
    
    const date = new Date(currentYear.value, currentMonth.value, day)
    const year = date.getFullYear()
    const month = String(date.getMonth() + 1).padStart(2, '0')
    const dayStr = String(day).padStart(2, '0')
    
    emit('update:modelValue', `${year}-${month}-${dayStr}`)
    closeCalendar()
}

const selectToday = () => {
    const today = new Date()
    const year = today.getFullYear()
    const month = String(today.getMonth() + 1).padStart(2, '0')
    const day = String(today.getDate()).padStart(2, '0')
    
    currentMonth.value = today.getMonth()
    currentYear.value = today.getFullYear()
    
    emit('update:modelValue', `${year}-${month}-${day}`)
    closeCalendar()
}

const previousMonth = () => {
    if (!canGoPrevious.value) return
    
    if (currentMonth.value === 0) {
        currentMonth.value = 11
        currentYear.value--
    } else {
        currentMonth.value--
    }
}

const nextMonth = () => {
    if (!canGoNext.value) return
    
    if (currentMonth.value === 11) {
        currentMonth.value = 0
        currentYear.value++
    } else {
        currentMonth.value++
    }
}

// Update position on window resize
const handleResize = () => {
    if (showCalendar.value) {
        calculateDropdownPosition()
    }
}

onMounted(() => {
    window.addEventListener('resize', handleResize)
    window.addEventListener('scroll', handleResize, true)
})

onBeforeUnmount(() => {
    window.removeEventListener('resize', handleResize)
    window.removeEventListener('scroll', handleResize, true)
})
</script>