<script setup>
import PanelMenu from 'primevue/panelmenu'
import Dialog from 'primevue/dialog'
import Button from 'primevue/button'
import ToggleSwitch from 'primevue/toggleswitch'
import { ref, onMounted, getCurrentInstance } from 'vue'
import { useI18n } from 'vue-i18n'
import { useToast } from 'primevue/usetoast'

const { t } = useI18n()
const disabledUser = ref([])
const showDialog = ref(false)
const selectedUser = ref(null)
const value = ref(false)
const menuItems = ref([])
const toast = useToast()

const currentUserName = ref('')
const { proxy } = getCurrentInstance()

onMounted(async () => {
  currentUserName.value = window.user?.type || ''

  console.log(window.user);
  

  try {
    const response = await proxy.$axios.get('/api/get-users')
    disabledUser.value = response.data.map(user => ({
      label: `${user.name} ${user.lastname}`,
      icon: 'pi pi-user',
      command: () => {
        selectedUser.value = user
        value.value = user.is_blocked === 0
        showDialog.value = true
      }
    }))

    const gestioneUtenti = []

    if(currentUserName.value === 1){
      menuItems.value = [
        {
          label: t('console.userMnagement'),
          icon: 'pi pi-users',
          items: gestioneUtenti
        },
        {
          label: t('console.blockedUsers'),
          icon: 'pi pi-lock',
          items: [
            { label: t('console.roles'), },
            { label: t('console.accesses'), }
          ]
        }
      ]
    }

    if (currentUserName.value === 1) {
      gestioneUtenti.push({
        label: t('console.disabledUsers'),
        icon: 'pi pi-minus-circle',
        items: disabledUser.value
      })
    }

    if(currentUserName.value === 1){
      gestioneUtenti.push({
        label: t('console.roles'),
        icon: 'pi pi-lock',
        items: [
          { label: 'Utente Uno' },
          { label: 'Utente Due' }
        ]
      })
    }

    if(currentUserName.value === 3){
      menuItems.value = [
        {
          label: 'Avvisi',
          icon: 'pi pi-users',
          items: [
            {label: "Esempio 1"},
            {label: "Esempio 1"}
          ]
        },
        {
          label: 'Notifiche',
          icon: 'pi pi-lock',
          items: [
            { label: 'Esempio 1' },
            { label: 'Esempio 2' }
          ]
        }
      ]
    }
  } catch (error) {
    console.error('Errore nel recupero dati utente o menu', error)
  }
})

const updateUser = async () => {
  try {
    const newValue = value.value ? 0 : 1

    const response = await proxy.$axios.put(`/api/utenti/${selectedUser.value.id}/update-disabled`, {
      is_blocked: newValue
    })

    // if (response.data.message === true) {
    //   toast.add({
    //     severity: 'success',
    //     summary: t('console.reacttiveMsg'),
    //     detail: `Utente: ${selectedUser.value.name} ${selectedUser.value.lastname}`,
    //     life: 4000
    //   })
    // }else{
    //   console.log("Errore nella modifica");
    // }

    showDialog.value = false
    disabledUser.value = disabledUser.value.filter(
      u => u.label !== `${selectedUser.value.name} ${selectedUser.value.lastname}`
    )
  } catch (error) {
    console.error('Errore durante il salvataggio', error)
  }
}

</script>


<template>
  <!-- <Toast position="bottom-center" /> -->
  <div class="p-3">
    <PanelMenu :model="menuItems" class="w-full" />
  </div>

  <!-- Finestra di dialogo per mostrare gli utenti disabilitati -->
  <Dialog class="shadow-6" v-model:visible="showDialog" modal pt:mask:class="custom-blur" pt:root:class="dialog-custom">
      <div class="header-dialog mb-4 ">
        <div class="avatar-foto"></div>
        <div class="flex">
          <p class="text-2xl">{{ selectedUser?.name }} &nbsp;</p>
          <p class="text-2xl">{{ selectedUser?.lastname }}</p>
        </div>
        <p class="text-base font-italic">{{ selectedUser?.email }}</p>
      </div>
      <div class="flex justify-content-between w-full" v-tooltip="t('console.tooltipDisable')">
        <h3>{{ $t('console.reactive') }}</h3>
        <ToggleSwitch v-model="value" />
      </div>
    <template #footer>
      <Button :label="t('save')" severity="success" @click="updateUser" />
      <Button :label="t('cancel')" severity="secondary" @click="showDialog = false" />
    </template>
  </Dialog>
</template>

<style>
  /* ad esempio in un file globale, o in <style scoped> */
  .header-dialog{
    width: 100%;
    height: fit-content;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
  }
  .avatar-foto{
    width: 75px;
    height: 75px;
    border-radius: 50%;
    border: solid 2px grey;
  }
  .dialog-custom{
    width: 350px;
    min-height: 350px;
  }
  .custom-blur {
    backdrop-filter: blur(4px); /* regolabile: 1px, 2px, 5px... */
    -webkit-backdrop-filter: blur(4px); /* per compatibilità Safari */
  }



</style>