import { createI18n } from 'vue-i18n';

// Importa i file JSON che contengono le traduzioni
import en from './locales/en.js';
import it from './locales/it.js';
// import altre lingue

// Possibili ID nel DOM dove trovare l'attributo data-locale
const possibleIds = ['app', 'topbar']; // puoi aggiungere altri se servono
let appElement = null;

for (const id of possibleIds) {
    appElement = document.getElementById(id);
    if (appElement) break;
}

// Fallback su 'en' se non c'è il data-locale
const locale = appElement?.dataset.locale || 'en';
// console.log('🌍 Lingua rilevata da data-locale:', locale);


const i18n = createI18n({
    legacy: false,
    locale,
    fallbackLocale: 'en',
    messages: {
        en,
        it
        // altre lingue
    }
});

export default i18n;
