import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

export function useTranslations() {
    const page = usePage();
    
    // Get translations from page props
    const translations = computed(() => page.props.translations || {});
    const locale = computed(() => page.props.locale || 'en');
    const availableLocales = computed(() => page.props.availableLocales || ['en', 'sr']);
    
    // Translation function
    const t = (key, replacements = {}) => {
        // Split the key by dots to navigate nested object
        const keys = key.split('.');
        let value = translations.value;
        
        for (const k of keys) {
            if (value && typeof value === 'object' && k in value) {
                value = value[k];
            } else {
                // Return the key itself if translation not found
                console.warn(`Translation not found for key: ${key}`);
                return key;
            }
        }
        
        // If value is an array, return it as is
        if (Array.isArray(value)) {
            return value;
        }
        
        // Replace placeholders if value is a string
        if (typeof value === 'string') {
            let result = value;
            for (const [placeholder, replacement] of Object.entries(replacements)) {
                result = result.replace(`:${placeholder}`, replacement);
            }
            return result;
        }
        
        return value;
    };
    
    // Change language function
    const changeLanguage = (newLocale) => {
        if (availableLocales.value.includes(newLocale)) {
            // Use the language switching route
            window.location.href = `/language/${newLocale}`;
        }
    };
    
    // Check if current locale is RTL (for future use)
    const isRTL = computed(() => {
        // Add RTL languages here if needed in future
        const rtlLanguages = ['ar', 'he', 'fa'];
        return rtlLanguages.includes(locale.value);
    });
    
    return {
        t,
        locale,
        availableLocales,
        changeLanguage,
        isRTL,
        translations
    };
}