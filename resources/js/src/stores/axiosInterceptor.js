import axios from 'axios';
import { useLoadingStore } from './loadingStore';
import { loadingExclusions } from './excludeLoading';

export function setupAxiosInterceptor() {
  const loadingStore = useLoadingStore();

  axios.interceptors.request.use(config => {
    const base = window.location.origin;
    const fullUrl = new URL(config.url, base);
    const path = fullUrl.pathname;

    if (loadingExclusions.includes(path)) {
      return config;
    }

    loadingStore.startLoading();
    config._useLoader = true;

    return config;
  }, error => {
    loadingStore.stopLoading();
    return Promise.reject(error);
  });

  axios.interceptors.response.use(response => {
    if (response.config._useLoader) {
      loadingStore.stopLoading();
    }
    return response;
  }, error => {
    if (error.config?._useLoader) {
      loadingStore.stopLoading();
    }
    return Promise.reject(error);
  });
}
