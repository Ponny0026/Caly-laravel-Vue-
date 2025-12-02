import { createApp } from 'vue';
import PrimeVue from 'primevue/config';
import ToastService from 'primevue/toastservice';
import Toast from 'primevue/toast';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import InputText from 'primevue/inputtext';

// Importa il componente principale
import ChartOfAccountReclassifiedApp from './components/ManagementControl/ChartOfAccountReclassified/App.vue';

const app = createApp(ChartOfAccountReclassifiedApp);

// Configura PrimeVue
app.use(PrimeVue);

// Registra i servizi e i componenti globali di PrimeVue
app.use(ToastService);
app.component('Toast', Toast);
app.component('DataTable', DataTable);
app.component('Column', Column);
app.component('InputText', InputText);

// Monta l'applicazione
app.mount('#management-control');

// Rimuovi il DIV se presente, anche se viene aggiunto dinamicamente
document.addEventListener('DOMContentLoaded', () => {
    const observer = new MutationObserver((mutationsList) => {
        for (const mutation of mutationsList) {
            if (mutation.type === 'childList') {
                const speedDial = document.querySelector('.p-speeddial');
                if (speedDial) {
                    speedDial.remove();
                    observer.disconnect(); // Interrompi l'osservazione dopo la rimozione
                    break;
                }
            }
        }
    });

    // Configura l'osservatore per monitorare aggiunte di nodi al DOM
    observer.observe(document.body, { childList: true, subtree: true });
});


