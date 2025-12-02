import { defineStore } from 'pinia';
import { ref, computed } from 'vue';

export const useLoadingStore = defineStore('loading', () => {
  const activeRequests = ref(0);
  const isLoading = computed(() => activeRequests.value > 0);
  const lastStartTime = ref(null);

function startLoading() {
  if (activeRequests.value === 0) {
    lastStartTime.value = Date.now();
    console.log("[LOADER] START - new loading session");
  }
  activeRequests.value++;
  console.log("[LOADER] activeRequests++ →", activeRequests.value);
}

function stopLoading() {
  if (activeRequests.value > 0) {
    const elapsed = Date.now() - lastStartTime.value;
    const delay = elapsed < 1500 ? 1500 - elapsed : 0;

    setTimeout(() => {
      activeRequests.value--;
      console.log("[LOADER] activeRequests-- →", activeRequests.value);
    }, delay);
  }
}


function initializeFromBody() {
  const transitionActive = sessionStorage.getItem('pageTransitionActive') === '1';
  console.log('[Loader] initializeFromBody → sessionStorage flag:', transitionActive);

  if (transitionActive) {
    startLoading();
    sessionStorage.removeItem('pageTransitionActive'); // pulizia dopo uso
  }
}



  return {
    isLoading,
    startLoading,
    stopLoading,
    initializeFromBody,
  };
});
