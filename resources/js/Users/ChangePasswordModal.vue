<script setup>
import { ref, onMounted, computed  } from "vue";
import Dialog from 'primevue/dialog';
import InputText from 'primevue/inputtext';
import { useI18n } from 'vue-i18n';
import { useToast } from 'primevue/usetoast';
const toast = useToast();

const { t } = useI18n();

const visible = ref(false);
const error = ref(null);

const form = ref({
  current_password: '',
  password: '',
  password_confirmation: '',
})
// Metodo pubblico
const open = () => {
  form.value.current_password = '';
  form.value.password = '';
  form.value.password_confirmation = '';
  error.value = null;
  visible.value = true;
};

const close = () => {
  visible.value = false;
};

// Espone il metodo al global scope
onMounted(() => {
  window.openChangePasswordModal = open;
});

const changePassword = async () => {
  const formData = {
    current_password: form.value.current_password,
    password: form.value.password,
    password_confirmation: form.value.password_confirmation,
  }
  console.log(formData);
  try {
    const res = await fetch('/user/password', {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json',
      },
      body: JSON.stringify(formData),
    });

    if (!res.ok) {
      const data = await res.json();
      throw new Error(data.message || 'Password errata');
    } else {
      toast.add({
          severity: 'success',
          summary: t('users.pswupd'),
          life: 3000
      });
    }

    close();
  } catch (err) {
    error.value = err.message;
  }
};
</script>

<template>
  <Dialog v-model:visible="visible" pt:mask:class="backdrop-blur-sm" modal :header="$t('users.changepsw')">
      <div class="flex flex-col px-8 py-8 gap-6 rounded-2xl">
        <form @submit.prevent="changePassword">

          <div class="inline-flex flex-col gap-2 w-100">
            <InputText
              id="password"
              name="password"
              type="password"
              v-model="form.current_password"
              :placeholder="$t('users.insertpsw')"
              required
            />
            <InputText
              type="password"
              v-model="form.password"
              :placeholder="$t('users.newpsw')"
              required
            />
            <InputText
              type="password"
              v-model="form.password_confirmation"
              :placeholder="$t('users.repeatpsw')"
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
  name: 'ChangePasswordModal',
};
</script>