<template>
    <component :is='selectedComponent' @showToast="showToast" />
    
    <Toast position="top-left" group="tl" />
    <Toast position="top-right" group="tr" />
    <Toast position="bottom-left" group="bl" />
    <Toast position="bottom-right" group="br" />

</template>

<script>


import ChartOfAccountReclassified from './ChartOfAccountReclassified/App.vue';
import Toast from 'primevue/toast';

export default {
    components: {
        ChartOfAccountReclassified: ChartOfAccountReclassified, 
        //ADD-ON
        Toast,
    },
    data() {
        return {
            selectedComponent: "",
        };
    },
    methods: {

		/**
	     * Mostra un toast
	     * @param {object} elements - Parametri del toast
	     */
	    showToast(elements) {
	        console.log('Evento showToast ricevuto:', elements); // Debug evento
	        if (!elements || !elements.severityType || !elements.position) {
	            console.error('Parametri toast mancanti o invalidi:', elements); // Log errori
	            return;
	        }
	        this.$toast.add({
	            severity: elements.severityType,
	            summary: elements.titleText || '',
	            detail: elements.bodyText || '',
	            group: elements.position,
	            life: elements.lenghtLife || 3000
	        });
	    },


        /**
         * 
         * @#param {string} severityType SUCCESS | INFO | WARN | ERROR
         * @#param {string} titleText Titolo per il Toast
         * @#param {string} bodyText Body per il Toast
         * @#param {string} position tl => top-left | tr => top-right | bl => bottom-left | br => bottom-right
         * @#param {int} lenghtLife Tempo di vita in millisecondi
         */
         /*
        showToast(elements) {
            this.$toast.add(
                { 
                    severity: elements.severityType, 
                    summary: elements.titleText, 
                    detail: elements.bodyText, 
                    group: elements.position, 
                    life: elements.lenghtLife 
                });
        },*/

    },
    mounted() {
        switch (window.location.pathname) {
            // Pagina principale (Riclassificazione Piano dei Conti)
            case '/management-control/chart-of-account-reclassified':
                this.selectedComponent = ChartOfAccountReclassified;
                break;

            default:
                console.error('Sottopagina non trovata:', window.location.pathname);
        }
    },
};
</script>
