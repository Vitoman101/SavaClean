<template>
  <div class="relative">
    <button
      @click="isOpen = !isOpen"
      class="flex items-center space-x-2 px-3 py-2 rounded-lg text-slate-600 hover:text-primary-500 hover:bg-slate-100 transition-all"
    >
      <span class="text-lg">{{ currentFlag }}</span>
      <span class="font-medium hidden md:inline">{{ currentLanguageName }}</span>
      <svg
        class="w-4 h-4 transition-transform hidden md:block"
        :class="{ 'rotate-180': isOpen }"
        fill="none"
        stroke="currentColor"
        viewBox="0 0 24 24"
      >
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
      </svg>
    </button>

    <!-- Dropdown Menu -->
    <transition
      enter-active-class="transition ease-out duration-100"
      enter-from-class="transform opacity-0 scale-95"
      enter-to-class="transform opacity-100 scale-100"
      leave-active-class="transition ease-in duration-75"
      leave-from-class="transform opacity-100 scale-100"
      leave-to-class="transform opacity-0 scale-95"
    >
      <div
        v-if="isOpen"
        class="absolute right-0 mt-2 w-40 rounded-lg shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50"
      >
        <div class="py-1">
          <button
            v-for="lang in languages"
            :key="lang.code"
            @click="changeLanguage(lang.code)"
            class="flex items-center w-full px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 transition-colors"
            :class="{ 'bg-primary-50': locale === lang.code }"
          >
            <span class="text-lg mr-3">{{ lang.flag }}</span>
            <span>{{ lang.name }}</span>
            <svg
              v-if="locale === lang.code"
              class="ml-auto w-4 h-4 text-primary-500"
              fill="currentColor"
              viewBox="0 0 20 20"
            >
              <path
                fill-rule="evenodd"
                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                clip-rule="evenodd"
              />
            </svg>
          </button>
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useTranslations } from '@/Composables/useTranslations';

const { locale, changeLanguage } = useTranslations();
const isOpen = ref(false);

const languages = [
  { code: 'en', name: 'English', flag: '🇬🇧' },
  { code: 'sr', name: 'Crnogorski', flag: '🇲🇪' }
];

const currentLanguage = computed(() => 
  languages.find(lang => lang.code === locale.value) || languages[0]
);

const currentFlag = computed(() => currentLanguage.value.flag);
const currentLanguageName = computed(() => currentLanguage.value.name);
</script>