<script setup>
import Connector from '../Modules/Connector/Connector.vue';
import AtikOre from '../Modules/Risorse/AtikOre.vue';
import Crm from '../Modules/Crm/Crm.vue';
import ManagementControl from '../Modules/ManagementControl/ManagementControl.vue';

import axios from 'axios';

import Console from '../Components/Console.vue'
import Drawer from 'primevue/drawer'

import { onMounted, ref } from 'vue';

const drawervisible = ref(false);
const drawerHeader = ref('Console');

if (window.user) {
  drawerHeader.value = `Console ${window.user.name} ${window.user.lastname}`
}

const user = window.user || { type: null };

const userAccess = ref({
  modules: new Set(),
  functions: new Set()
});

onMounted(async () => {
  try {
    const response = await axios.get('user/modules-permissions');
    userAccess.value.modules = new Set(response.data.modules);
    userAccess.value.functions = new Set(response.data.functions);
    // console.log('USERACCESS:', userAccess.value);
    // console.log('USER', user)
  } catch (error) {
    console.error('Errore nel recupero dei permessi utente', error);
  }
})

</script>


<template>
  <div id="dashboard_container" class="grid px-3 py-3 mx-0">

    <!-- Container moduli -->
    <div id="modules_container" class="col-12 md:col-8 grid">
      <div class="col-12 sm:col-12 md:col-6 lg:col-4">
        <ManagementControl />
      </div>
    </div>

    
  </div>
</template>


<style scoped>
.customConsole {
  width: 100%;
  height: 40px;
  background-color: #ecd87d;
  border-radius: 5px;
}
</style>