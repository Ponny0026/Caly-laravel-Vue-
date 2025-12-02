<script setup>
import { ref, computed } from 'vue';
import axios from 'axios';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();
const password = ref('');
const confirmation = ref('');
const error = ref('');
const activeField = ref(null); // può essere: 'password', 'confirmation', o null

// Validazioni dinamiche per Nuova password
const isMinLength = computed(() => password.value.length >= 8);
const hasUppercase = computed(() => /[A-Z]/.test(password.value));
const hasLowercase = computed(() => /[a-z]/.test(password.value));
const hasNumber = computed(() => /\d/.test(password.value));
const hasSymbol = computed(() => /[^A-Za-z0-9]/.test(password.value));

// Regole per la conferma password
const confirmIsMinLength = computed(() => confirmation.value.length >= 8);
const confirmHasUppercase = computed(() => /[A-Z]/.test(confirmation.value));
const confirmHasLowercase = computed(() => /[a-z]/.test(confirmation.value));
const confirmHasNumber = computed(() => /\d/.test(confirmation.value));
const confirmHasSymbol = computed(() => /[^A-Za-z0-9]/.test(confirmation.value));
const confirmMatches = computed(() => confirmation.value === password.value);


const allValid = computed(() =>
  isMinLength.value &&
  hasUppercase.value &&
  hasLowercase.value &&
  hasNumber.value &&
  hasSymbol.value
);

const submit = async () => {
  error.value = '';

  if (!allValid.value) {
    error.value = t('changePsw.errors.pswEmpty');
    return;
  }

  if (password.value !== confirmation.value) {
    error.value = t('changePsw.errors.pswMatch');
    return;
  }

  try {
    await axios.post('/password/change', {
      password: password.value,
      password_confirmation: confirmation.value,
    });
    window.location.href = '/dashboard';
  } catch (err) {
    error.value = 'Errore durante l\'aggiornamento della password.';
  }
};
</script>

<template>
   <h2 class="text-2xl font-semibold mb-6 text-center">
      {{ t('changePsw.title') }} XX
  </h2>
  <div id="formNewPassword" class="w-full max-w-md mx-auto mt-10">
    <form @submit.prevent="submit" class="flex flex-col gap-4 relative">
      
      <!-- Nuova password -->
      <div class="relative">
        <label class="block mb-1">{{ t('changePsw.newPsw') }}</label>
        <Password
          v-model="password"
          toggleMask
          :feedback="true"
          :promptLabel="t('changePsw.pswSelect')"
          :weakLabel="t('changePsw.pswWeak')"
          :mediumLabel="t('changePsw.pswStrong')"
          :strongLabel="t('changePsw.pswVeryStrong')"
          class="w-full"
          inputClass="w-full"
          @focus="activeField = 'password'"
        />

        <ul
          v-if="activeField === 'password'"
          class="customList absolute top-0 left-full ml-4 w-64 bg-white border border-gray-200 p-3 shadow-md rounded z-10 text-sm list-disc"
        >
          <li :class="isMinLength ? 'text-green-600' : 'text-red-500'">{{ t('changePsw.pswMin') }}</li>
          <li :class="hasUppercase ? 'text-green-600' : 'text-red-500'">{{ t('changePsw.pswMaiusc') }}</li>
          <li :class="hasLowercase ? 'text-green-600' : 'text-red-500'">{{ t('changePsw.pswMinus') }}</li>
          <li :class="hasNumber ? 'text-green-600' : 'text-red-500'">{{ t('changePsw.pswNumber') }}</li>
          <li :class="hasSymbol ? 'text-green-600' : 'text-red-500'">{{ t('changePsw.pswSpecial') }}</li>
        </ul>
      </div>

      <!-- Conferma password -->
      <div class="relative">
        <label class="block mb-1">{{ t('changePsw.confirmPsw') }}</label>
        <Password
          v-model="confirmation"
          toggleMask
          :feedback="false"
          class="w-full"
          inputClass="w-full"
          @focus="activeField = 'confirmation'"
        />

        <ul
          v-if="activeField === 'confirmation'"
          class="customList absolute top-0 left-full ml-4 w-64 bg-white border border-gray-200 p-3 shadow-md rounded z-10 text-sm list-disc"
        >
          <li :class="confirmIsMinLength ? 'text-green-600' : 'text-red-500'">{{ t('changePsw.pswMin') }}</li>
          <li :class="confirmHasUppercase ? 'text-green-600' : 'text-red-500'">{{ t('changePsw.pswMaiusc') }}</li>
          <li :class="confirmHasLowercase ? 'text-green-600' : 'text-red-500'">{{ t('changePsw.pswMinus') }}</li>
          <li :class="confirmHasNumber ? 'text-green-600' : 'text-red-500'">{{ t('changePsw.pswNumber') }}</li>
          <li :class="confirmHasSymbol ? 'text-green-600' : 'text-red-500'">{{ t('changePsw.pswSpecial') }}</li>
          <li :class="confirmMatches ? 'text-green-600' : 'text-red-500'">{{ t('changePsw.pswMatch') }}</li>
        </ul>


        <p v-if="confirmation && password !== confirmation" class="text-red-500 text-sm mt-1">
          {{ t('changePsw.errors.pswMatch') }}
        </p>
      </div>

      <!-- Errore generale -->
      <p v-if="error" class="text-red-500 text-sm">{{ error }}</p>

      <button class="bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition cursor-pointer caly300Loader">
        {{ t('changePsw.savePsw') }}
      </button>

    </form>
  </div>
</template>

<style scoped>
  .customList li{
    display: flex;
    flex-direction: column;
    justify-content: center;
    margin-left: 20px;
  }
</style>