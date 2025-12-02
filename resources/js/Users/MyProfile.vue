<script setup>
import { ref, onMounted, computed  } from "vue";
import Avatar from 'primevue/avatar';
import InputText from 'primevue/inputtext';
import FloatLabel from 'primevue/floatlabel';
import Divider from 'primevue/divider';
import Message from 'primevue/message';
import ConfirmPasswordModal from './ConfirmPasswordModal.vue';
import ChangePasswordModal from './ChangePasswordModal.vue';
import Dialog from 'primevue/dialog'
import { useI18n } from 'vue-i18n';
import { useToast } from 'primevue/usetoast';
const toast = useToast();
const { t } = useI18n();
// User
const user = ref(null)
const firstName = ref('')
const lastName = ref('') 
const fullname = ref('')
const initials = ref('')
const userHasPhoto = ref(false)
const hover = ref(false)
const userPhoto = ref(null)

onMounted(() => {
  user.value = window.user;
  firstName.value = user.value.name;
  lastName.value = user.value.lastname;
  fullname.value = user.value.name+" "+user.value.lastname;

  initials.value=computed(() => {
    return fullname.value 
      .split(' ')
      .map(word => word.charAt(0).toUpperCase())
      .join('')
  })

  
  if(user.value.photo!=null){
    userPhoto.value = "data:image/png;base64,"+user.value.photo;
    userHasPhoto.value = true
  } else {
    userHasPhoto.value = false
  }

  document.getElementById('2fa-div').style.display = '';

})


const showAvatarModal = ref(false)
const fileInput = ref(null)

function triggerFileInput() {
  fileInput.value?.click()
}
 // Handlers
function onFileChange(e) {
  const file = e.target.files[0]
  if (file) {
    const reader = new FileReader()
    reader.onload = (e) => {
      userPhoto.value = e.target.result 
      userHasPhoto.value = true
      showAvatarModal.value = false
    }
    reader.readAsDataURL(file)
  }
}
function removeAvatar() {
  userPhoto.value = ''
  userHasPhoto.value = false
  showAvatarModal.value = false
}


function submitUserData() {
   const payload = {
    first_name: firstName.value,
    last_name: lastName.value,
    photo: userPhoto.value
  }

  try {
    fetch('/user/update-profile', {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(payload)
    })
    .then(() => {
      toast.add({
          severity: 'success',
          summary: t('users.profileupd'),
          life: 3000
      });
      /*setTimeout(() => {
          location.reload();
      }, 3000);*/
    })
    .catch(err => {
      console.error('Errore:', err);
    });

  } catch (err) {
    console.error('Errore invio:', err)
  }
}

</script>

<template>
  <Toast position="bottom-center"/>
  <form class="flex grid w-full px-3 py-3 gap-2" @submit.prevent="submitUserData"> 
      <div class="col">
        <Button class="p-button-rounded p-button-text p-0"
            @mouseenter="hover = true"
            @mouseleave="hover = false"
            @click="showAvatarModal = true"
            title="Cambia foto"
        >
          <transition name="fade">
            <div
              v-if="hover"
              class="absolute inset-0 bg-opacity-40 flex items-center justify-center rounded"
            >
              <i class="pi pi-pencil text-white text-xl"></i>
            </div>
          </transition>
          <template v-if="userHasPhoto">
            <Avatar :image="userPhoto" class="flex items-center justify-center" size="xlarge" style="width:20rem;height:20rem;"/>
          </template>
          <template v-if="!userHasPhoto">
            <Avatar :label="initials" class="flex items-center justify-center" size="xlarge" style="width:20rem;height:20rem;"/>
          </template>
        </Button>
        <input type="hidden" id="photo" name="photo" :value="userPhoto">
      </div>
      <div class="col">
        <FloatLabel  variant="on" class="mb-3 w-100">
          <InputText id="name" name="name" v-model="firstName" />
          <label for="name">{{ $t('users.name') }}</label>
        </FloatLabel>
        <FloatLabel  variant="on"  class="mb-3 w-100">
          <InputText id="lastname" name="lastname" v-model="lastName" />
          <label for="lastname">{{ $t('users.lastname') }}</label>
        </FloatLabel>
        <FloatLabel  variant="on"  class="mb-3 w-100">
          <InputText id="telephone" name="telephone" v-model="telephone" />
          <label for="telephone">{{ $t('users.telephone') }}</label>
        </FloatLabel>
        <FloatLabel  variant="on"  class="mb-3 w-100">
          <InputText id="telephone_mobile" name="telephone_mobile" v-model="telephone_mobile" />
          <label for="telephone_mobile">{{ $t('users.telephone_mobile') }}</label>
        </FloatLabel>
        <Button type="submit" severity="success" :label="$t('save')" icon="pi pi-save"></Button>
        <small style="color:green"></small>
      </div>
      <Divider layout="vertical" />
      <div class="col">
        <FloatLabel  variant="on"  class="mb-3 w-100">
          <InputText id="email" name="email" v-model="user.email" disabled/>
          <label for="email">Email</label>
        </FloatLabel>
        <Button severity="warn" :label="$t('users.changepsw')" icon="pi pi-pencil" onclick="openChangePasswordModal()"></Button>
      </div>
      <div class="col">
      </div>
      <Divider type="solid" />
      <Message severity="error" style="display:none">Error Message</Message>
  </form>

  <ConfirmPasswordModal ref="confirmModal" @confirmed="handleConfirmed" />
  <ChangePasswordModal ref="changePswModal"/>

  <Dialog v-model:visible="showAvatarModal" pt:mask:class="backdrop-blur-sm" modal header="Modifica Avatar">
    <div class="flex flex-col space-y-4">
        <div class="flex flex-col items-center space-y-4">
          <!-- Il file input invisibile -->
          <input
            ref="fileInput"
            type="file"
            accept="image/*"
            class="hidden"
            @change="onFileChange"
          />

          <!-- Bottone stiloso che apre il file input -->
          <Button 
            icon="pi pi-upload"
            label="Carica nuova foto"
            class="p-button-info"
            @click="triggerFileInput"
          />
        </div>
      <Button label="Rimuovi immagine" @click="removeAvatar" class="p-button-danger" />
    </div>
  </Dialog>

</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.bg-opacity-40 {
  background-color: rgba(0, 0, 0, 0.4);
}


</style>

<script>
window.addEventListener('password-confirmed', e => {
  const action = e.detail.action;

  switch (action) {
    case '2fa':
      fetch('/user/enable-two-factor-authentication', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          'Accept': 'application/json'
        }
      })
      .then(res => {
        if (!res.ok) throw new Error('Errore attivazione 2FA');
        return res.json(); // oppure .text() se non c’è body
      })
      .then(() => {
        console.log('2FA attivata');
        location.reload();
      })
      .catch(err => {
        console.error('Errore:', err);
      });
      break;
    case 'otp':
    fetch('/user/enable-otp-authentication', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          'Accept': 'application/json'
        }
      })
      .then(res => {
        if (!res.ok) throw new Error('Errore attivazione 2FA');
        return res.json(); // oppure .text() se non c’è body
      })
      .then(() => {
        console.log('2FA attivata');
        location.reload();
      })
      .catch(err => {
        console.error('Errore:', err);
      });
      console.log('OTP attivata!');
      break;
    default:
      console.log('Nessuna azione specifica');
  }
});
</script>
