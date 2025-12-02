<script setup>
import { onMounted, ref, computed } from "vue";
import PanelMenu from 'primevue/panelmenu';
import axios from 'axios';
import { useI18n } from 'vue-i18n'


// =============================
// Menu principale statico
// =============================
// Struttura del menu, con voci eventualmente protette da permessi.
// Le voci con proprietà "requiredModule" o "requiredFunction" vengono disabilitate se l’utente non ha accesso.

const { t } = useI18n() // Dedicato alle traduzioni
const items = ref([
  {
      label: 'Home',
      icon: 'pi pi-home',
      url: '/dashboard'
  },
  {
    label: 'Controllo di Gestione',
    requiredModule: 'AtkManagementControl',
    items: [
      {
        label: 'Report', 
        icon: 'pi pi-fw pi-box',
        url: '/management-control/report'
      },
      {
        label: 'Riclassificazione', 
        icon: 'pi pi-fw pi-cog',
        url: '/management-control/chart-of-account-reclassified'
      }
    ]
  }
  
]);

// =============================
// Dati utente e permessi
// =============================

// Controllo il tipo di utente
const userType = window.user?.type;

// =============================
// Menu per la gestione utenti
// =============================
const userManagementMenu = computed(() => {
    if(userType == 1 || userType == 2){
        return [
            {
                label:  t('console.userMnagement'),
                icon: 'pi pi-fw pi-user',
                url: '/user/userManagement'
            }
        ];
    }
    return [];
});

// Controlli permessi moduli
const user = window.user || { type: null };

const userAccess = ref({
  modules: new Set(),
  functions: new Set()
});

// =============================
// Funzione che disabilita le voci di menu
// =============================
function markDisabledEntries() {
  if (user.type === 1) return; // superadmin: tutto abilitato

  const walk = (entries) => {
    for (const entry of entries) {
      // Disabilita se modulo richiesto non è presente tra i permessi
      if (entry.requiredModule && !userAccess.value.modules.has(entry.requiredModule)) {
        entry.disabled = true;
      }

      // Disabilita se funzione richiesta non è presente
      if (entry.requiredFunction && !userAccess.value.functions.has(entry.requiredFunction)) {
        entry.disabled = true;
      }

      // Ricorsione sui sottoelementi
      if (entry.items) {
        walk(entry.items);
        // Se tutti i figli sono disabilitati, disabilita anche il genitore
        if (entry.items.every(child => child.disabled)) {
          entry.disabled = true;
        }
      }
    }
  };

  walk(items.value);
}

// =============================
// onMounted: carica permessi utente
// =============================
onMounted(async () => {
  try {
    const response = await axios.get('/user/modules-permissions');
    userAccess.value.modules = new Set(response.data.modules);
    userAccess.value.functions = new Set(response.data.functions);

    markDisabledEntries();
  } catch (error) {
    console.error('Errore nel recupero dei permessi', error);
  }
});


</script>

<template>
  <div class="card flex flex-column justify-center">
      <PanelMenu :model="items" class="w-full md:w-80" />
      
      <Divider v-if="userManagementMenu.length" class="my-4 border-top-1 surface-border" />
      
      <!-- Verrà mostrato solo per gli utenti di tipo SuperAdmin e Admin -->
      <PanelMenu v-if="userManagementMenu.length" :model="userManagementMenu" class="w-full md:w-80" />
  </div>
  
</template>

<style scoped>
</style>
