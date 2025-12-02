<script setup>
import { ref, onMounted, computed  } from "vue";
import Dialog from 'primevue/dialog';
import InputText from 'primevue/inputtext';

const visible = ref(false);
const password = ref('');
const error = ref(null);
const action = ref(null); // 👈 qui salviamo il tipo di azione

// Metodo pubblico
const open = (actionType = null) => {
  password.value = '';
  error.value = null;
  action.value = actionType;
  visible.value = true;
};

const close = () => {
  visible.value = false;
};

// Espone il metodo al global scope
onMounted(() => {
  window.openConfirmPasswordModal = open;
});

const confirmPassword = async () => {
  try {
    const res = await fetch('/user/confirm-password', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json',
      },
      body: JSON.stringify({ password: password.value }),
    });

    if (!res.ok) {
      const data = await res.json();
      throw new Error(data.message || 'Password errata');
    }

    // 🎉 Scateniamo un evento con l’azione attuale
    window.dispatchEvent(new CustomEvent('password-confirmed', {
      detail: { action: action.value }
    }));

    close();
  } catch (err) {
    error.value = err.message;
  }
};
</script>

<template>
  <Dialog v-model:visible="visible" pt:mask:class="backdrop-blur-sm" modal :header="$t('users.confirmpsw')">
      <div class="flex flex-col px-8 py-8 gap-6 rounded-2xl">
        <form @submit.prevent="confirmPassword">
          <p>{{ $t('users.continueconfirmpsw') }}</p>

          <div class="inline-flex flex-col gap-2">
            <InputText
              id="password"
              name="password"
              type="password"
              v-model="password"
              :placeholder="$t('users.insertpsw')"
              required
            />
          </div>

          <div v-if="error" class="error text-red-400">{{ error }}</div>

          <div class="flex items-center gap-4 mt-3">
            <Button :label="$t('confirm')" type="submit"/>
          </div>
        </form>
      </div>
  </Dialog>
</template>


<script>
export default {
  name: 'ConfirmPasswordModal',
};
</script>