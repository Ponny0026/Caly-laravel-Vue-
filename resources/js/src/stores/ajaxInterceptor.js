import { useLoadingStore } from '../stores/loadingStore';

import { loadingExclusions } from '../stores/excludeLoading'; // chiamate da escludere

export function setupjQueryInterceptor() {
  const loadingStore = useLoadingStore();

  // === jQuery AJAX ===
  if (!window.jQuery) {
    console.warn('[Loader] jQuery non trovato. Intercettazione AJAX non attiva.');
  } else {
    $(document).ajaxSend((event, jqXHR, settings) => {
      const shouldSkip = loadingExclusions.some(skip =>
        settings.url.includes(skip)
      );

      if (!shouldSkip) {
        loadingStore.startLoading();
        jqXHR._useLoader = true;
      }
    });

    $(document).ajaxComplete((event, jqXHR) => {
      if (jqXHR._useLoader) {
        loadingStore.stopLoading();
      }
    });

    $(document).ajaxError((event, jqXHR) => {
      if (jqXHR._useLoader) {
        loadingStore.stopLoading();
      }
    });
  }

  // === Native fetch API ===
  if (window.fetch && !window.__fetchIntercepted) {
    const originalFetch = window.fetch;
    window.__fetchIntercepted = true;

    window.fetch = async function (...args) {
      const [input] = args;
      const url = typeof input === 'string' ? input : input?.url || '';
      const shouldSkip = loadingExclusions.some(skip =>
        url.includes(skip)
      );

      if (!shouldSkip) {
        loadingStore.startLoading();
      }

      try {
        const response = await originalFetch(...args);
        return response;
      } catch (error) {
        throw error;
      } finally {
        if (!shouldSkip) {
          loadingStore.stopLoading();
        }
      }
    };
  }
}
