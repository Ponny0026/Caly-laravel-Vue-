<script setup>
import { ref, onMounted, computed } from "vue";
import Sidebar from "./Sidebar.vue";
import OverlayPanel from 'primevue/overlaypanel';
import Avatar from 'primevue/avatar';
import { useToast } from 'primevue/usetoast';
const toast = useToast();

import { useI18n } from 'vue-i18n';
import axios from 'axios';




// Logout =================================================
function logout() {
  document.getElementById('logout-form')?.submit()
}



//Lingue ===================================
const { locale, t } = useI18n();

const languageItems = computed(() => [
  {
    label: 'English',
    icon: 'pi pi-language',
    locale: 'en',
    class: locale.value === 'en' ? 'selected-locale' : '',
    command: () => changeLocale('en'),
  },
  {
    label: 'Italiano',
    icon: 'pi pi-language',
    locale: 'it',
    class: locale.value === 'it' ? 'selected-locale' : '',
    command: () => changeLocale('it'),
  }
]);

const languageMenu = ref(null);
const toggleLanguageMenu = (event) => {
  languageMenu.value?.toggle(event);
};

const changeLocale = (newLocale) => {
  locale.value = newLocale;

  // Aggiorna anche l'attributo nel DOM
  const el = document.getElementById('app') || document.getElementById('topbar');
  if (el) el.dataset.locale = newLocale;

  // Salva nel backend + cookie
  axios.patch('/user/change-locale', { locale: newLocale }, { withCredentials: true })
    .then(() => {
      console.log('Lingua aggiornata anche nel backend');
      toast.add({
        severity: 'success',
        summary: t('languages.messages.updatedTitle'),
        detail: t('languages.messages.updated', { lang: newLocale.toUpperCase() }),
        life: 3000
      });
    })
    .catch(() => {
      console.warn('Errore nel salvataggio della lingua');
    });

  // Chiudi il menu
  languageMenu.value?.hide();
};



// Dark-Light mode ===================================
const isDark = ref(false);
const isLoaded = ref(false);
/*function toggleDarkMode() {
  document.documentElement.classList.add('theme-transition');
  isDark.value = !isDark.value;
  document.documentElement.classList.toggle('my-app-dark');
  localStorage.setItem('theme', isDark.value ? 'dark' : 'light');
  setTimeout(() => {
    document.documentElement.classList.remove('theme-transition');
  }, 1600);
}*/
function toggleDarkMode() {
  // Cambia il tema (dal tema chiaro a quello scuro o viceversa)
  isDark.value = !isDark.value;

  // Aggiungi o rimuovi la classe per il tema
  document.documentElement.classList.toggle('my-app-dark', isDark.value);
  document.documentElement.classList.toggle('my-app-light', !isDark.value);

  // Salva il tema nell'archivio locale
  localStorage.setItem('theme', isDark.value ? 'dark' : 'light');
}




// All'avvio, inizializza il tema e l'icona corretta
onMounted(() => {
  const theme = localStorage.getItem('theme');
  
  if (theme === 'dark') {
    document.documentElement.classList.add('my-app-dark');
    document.documentElement.classList.remove('my-app-light');
    isDark.value = true;
  } else if (theme === 'light') {
    document.documentElement.classList.add('my-app-light');
    document.documentElement.classList.remove('my-app-dark');
    isDark.value = false;
  } else {
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    isDark.value = prefersDark;
    if (prefersDark) {
      document.documentElement.classList.add('my-app-dark');
      document.documentElement.classList.remove('my-app-light');
    }  else {
      document.documentElement.classList.add('my-app-light');
      document.documentElement.classList.remove('my-app-dark');
    }
  }

  // Ritardo di un ciclo per evitare animazioni al caricamento
  setTimeout(() => {
    isLoaded.value = true; // Ora l'animazione può partire dopo che il tema è stato caricato
  }, 0);
});


// Sidebar=================================================
const sidebarVisible = ref(false)



//Menu User
const op = ref(null)
const user = ref(null)
const fullname = ref('')
const initials = ref('')
const userHasPhoto = ref(false)
const userPhoto = ref(null)


onMounted(() => {
  user.value = window.user;
  fullname.value = user.value.name + " " + user.value.lastname;

  initials.value = computed(() => {
    return fullname.value
      .split(' ')
      .map(word => word.charAt(0).toUpperCase())
      .join('')
  })

  if (user.value.photo != null) {
    userPhoto.value = "data:image/png;base64," + user.value.photo;
    userHasPhoto.value = true
  } else {
    userHasPhoto.value = false
  }


})

const toggleMenu = (event) => {
  op.value.toggle(event)
}


// Logo=================================================
const logoSrc = computed(() => {
  return isDark.value ? '/storage/img/caly_300_white.png' : '/storage/img/caly_300.png';
});



// PING CAL ogni 30 secondi per mantenere la sessione viva=================================================
onMounted(() => {
  setInterval(() => {
    axios.post('/caly/ping', {}, {
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
      }
    })
    .then(() => {
      // console.log('[CALY] Ping CAL OK');
    })
    .catch((err) => {
      console.warn('[CALY] Errore ping CAL:', err.message);
    });
  }, 30000); // ogni 30 secondi
});


import {  watch } from 'vue'
import ColorPicker from 'primevue/colorpicker'

const primaryColor = ref('#42A5F5') // fallback

onMounted(() => {
  const storedColor = localStorage.getItem('primary-color')
  const cssPrimary = getComputedStyle(document.documentElement).getPropertyValue('--p-primary-color').trim()
  if(storedColor){
    primaryColor.value = storedColor
  }
  else if (cssPrimary) {
    primaryColor.value = cssPrimary
  }
})

watch(primaryColor, (newColor) => {
  let safeColor = newColor.startsWith('#') ? newColor : `#${newColor}`
  document.documentElement.style.setProperty('--p-primary-color', safeColor) 
  document.documentElement.style.setProperty('--p-button-primary-color', getTextColor(safeColor))
  document.documentElement.style.setProperty('--p-button-primary-hover-color', getTextColor(safeColor))
  document.documentElement.style.setProperty('--p-button-primary-hover-background', getHoverColor(safeColor))
  document.documentElement.style.setProperty('--p-button-primary-hover-border-color', getBorderColor(safeColor))
  document.documentElement.style.setProperty('--p-button-outlined-primary-border-color', getBorderColor(safeColor))
  localStorage.setItem('primary-color', safeColor)
})

function getTextColor(hex) {
  const r = parseInt(hex.substr(1, 2), 16)
  const g = parseInt(hex.substr(3, 2), 16)
  const b = parseInt(hex.substr(5, 2), 16)
  const brightness = (r * 299 + g * 587 + b * 114) / 1000
  return brightness > 128 ? '#000' : '#fff'
}

function darkenHex(hex, percent) {
  let r = parseInt(hex.slice(1, 3), 16)
  let g = parseInt(hex.slice(3, 5), 16)
  let b = parseInt(hex.slice(5, 7), 16)

  r = Math.max(0, r - (r * percent / 100))
  g = Math.max(0, g - (g * percent / 100))
  b = Math.max(0, b - (b * percent / 100))

  return `#${[r, g, b].map(c => Math.round(c).toString(16).padStart(2, '0')).join('')}`
}

function lightenHex(hex, percent) {
  let r = parseInt(hex.slice(1, 3), 16)
  let g = parseInt(hex.slice(3, 5), 16)
  let b = parseInt(hex.slice(5, 7), 16)

  r = Math.min(255, r + (255 - r) * (percent / 100))
  g = Math.min(255, g + (255 - g) * (percent / 100))
  b = Math.min(255, b + (255 - b) * (percent / 100))

  return `#${[r, g, b].map(c => Math.round(c).toString(16).padStart(2, '0')).join('')}`
}

// Hover color: più scuro del 10%
function getHoverColor(hex) {
  return darkenHex(hex, 10)
}

// Border color: più scuro del 20%
function getBorderColor(hex) {
  return darkenHex(hex, 20)
}

</script>

<template>
  <Toast position="bottom-center" />
  <div class="topbar flex justify-content-between w-full px-3 py-2 cs-navbar navbar-fixed">
    <!-- Logo container e hamburger menu  -->
    <div class="menu-logo-container flex align-items-center gap-2">
      <Button icon="pi pi-bars" variant="text" rounded aria-label="Menu" @click="sidebarVisible = true" />
      <a href="/dashboard">
        <img :src="logoSrc" alt="Logo" class="topbar-logo" />
      </a>  
    </div>

    <!-- Altri pulsanti (gestione lingue, dark/light mode, profilo) -->
    <div class="flex gap-3">


      <div class="flex justify-center items-center">
      <ColorPicker v-model="primaryColor" format="hex" />
       </div> 
        

      <Button type="button" icon="pi pi-language" text rounded @click="toggleLanguageMenu" aria-haspopup="true"
        aria-controls="language_menu" />

      <Menu ref="languageMenu" id="language_menu" :model="languageItems" :popup="true">
        <template #item="{ item, props }">
          <a v-bind="props.action" class="flex items-center px-2 py-1 w-full" v-ripple>
            <i :class="item.icon" class="mr-2" />
            <span :class="['p-menuitem-text', item.class]">
              {{ item.label }}
            </span>
          </a>
        </template>
      </Menu>


      
      <Button 
        :icon="isDark ? 'pi pi-moon' : 'pi pi-sun'" 
        variant="text" 
        rounded 
        aria-label="DarkLight"
        @click="toggleDarkMode">
        <transition name="icon-swap" mode="out-in">
          <span :key="isDark ? 'moon' : 'sun'" class="icon-wrapper" v-tooltip.bottom="$t(isDark ? 'theme.changeToLight' : 'theme.changeToDark')"  v-if="isLoaded">
            <i :class="isDark ? 'pi pi-moon' : 'pi pi-sun'"></i>
          </span>
        </transition>
      </Button>

      

      <Button aria-haspopup="true" @click="toggleMenu" class="p-button-rounded p-button-text p-0">
        <template v-if="userHasPhoto" #icon>
          <Avatar :image="userPhoto" class="flex items-center justify-center" size="small" shape="circle" />
        </template>
        <template v-if="!userHasPhoto" #icon>
          <Avatar :label="initials" class="flex items-center justify-center" size="small" shape="circle" />
        </template>
      </Button>
      <OverlayPanel ref="op">
        <div class="flex flex-column gap-2 items-center">
          <Avatar v-if="userHasPhoto" :image="userPhoto" class="flex items-center justify-center" size="large"
            shape="circle" />
          <Avatar v-if="!userHasPhoto" :label="initials" class="flex items-center justify-center" size="large"
            shape="circle" />
          {{ fullname }}
          <a href="/user/myprofile" class="p-button p-component p-button-primary p-button-text">
            <i class="pi pi-user"></i>{{ $t('users.myprofile') }}
          </a>
          <Button class="caly300Loader" label="Logout" icon="pi pi-sign-out" variant="text" aria-label="Logout" @click="logout"
            severity="danger" />
        </div>
      </OverlayPanel>

    </div>
  </div>

  <!-- Sidebar visibile quando sidebarVisible è true -->
  <Drawer v-model:visible="sidebarVisible" header="Menu">
    <Sidebar @link-clicked="sidebarVisible = false" />
  </Drawer>

</template>

<style scoped>
.avatar-img {
  width: 1.5rem;
  height: 1.5rem;
  border-radius: 50%;
  object-fit: cover;
}

.topbar-logo {
  height: 40px;
}

.selected-locale {
  font-weight: bold;
  color: var(--primary-color);
}

.icon-wrapper {
  display: inline-block;
  position: relative;
}

.icon-swap-enter-active, .icon-swap-leave-active {
  transition: transform 0.25s ease-in-out;
}

.icon-swap-enter, .icon-swap-leave-to {
  transform: translateY(20px); /* Entrano dal basso */
}

.icon-swap-enter-to, .icon-swap-leave {
  transform: translateY(-3px); /* Escono verso l'alto */
}


</style>