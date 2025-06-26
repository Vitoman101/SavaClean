<template>
    <button
        @click="$emit('click')"
        class="card shadow-xl hover:shadow-2xl transition-all duration-200 overflow-hidden group hover:scale-[1.02] transform min-h-[120px] w-full relative border border-white/20"
        :class="additionalClasses"
        style="background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px);"
    >
        <!-- Unified layout: side by side for both mobile and desktop -->
        <div class="card-body p-4 sm:p-6 flex items-center justify-center h-full">
            <div class="flex items-center space-x-4 w-full">
                <!-- Icon on left -->
                <div class="flex-shrink-0">
                    <div class="text-5xl sm:text-6xl opacity-20 group-hover:opacity-30 transition-opacity" style="color: #004AAD;">
                        {{ icon }}
                    </div>
                </div>
                
                <!-- Text on right -->
                <div class="flex-1 text-left">
                    <h3 class="text-base sm:text-lg font-bold group-hover:text-secondary transition-colors leading-tight" style="color: #004AAD;">
                        {{ title }}
                    </h3>
                    <p v-if="subtitle" class="text-xs sm:text-sm mt-1 leading-tight" style="color: #64748b;">
                        {{ subtitle }}
                    </p>
                </div>
            </div>

            <!-- Optional content area -->
            <div v-if="$slots.default" class="mt-3">
                <slot></slot>
            </div>
        </div>
    </button>
</template>

<script setup>
defineProps({
    title: {
        type: String,
        required: true
    },
    subtitle: {
        type: String,
        default: ''
    },
    icon: {
        type: String,
        required: true
    },
    additionalClasses: {
        type: String,
        default: ''
    }
});

defineEmits(['click']);
</script>

<style scoped>
/* Custom glassmorphism effect */
.backdrop-blur-sm {
    backdrop-filter: blur(10px);
}
</style>