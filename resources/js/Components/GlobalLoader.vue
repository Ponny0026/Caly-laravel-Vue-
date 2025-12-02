<script setup>
import { useLoadingStore } from '../src/stores/loadingStore'
import { computed, onMounted, watch } from 'vue'

const loadingStore = useLoadingStore()
const isLoading = computed(() => loadingStore.isLoading)

onMounted(() => {
  loadingStore.initializeFromBody()
  console.log("[Loader] Montato. Stato iniziale:", isLoading.value)
})

watch(isLoading, (newVal) => {
  console.log("[Loader] Stato cambiato →", newVal)
})
</script>

<template>
  <div v-if="isLoading" class="loader-overlay">
    <div class="orbit-container">
      <div class="ball-wrapper angle-0"><div class="orbit-ball color1"></div></div>
      <div class="ball-wrapper angle-90"><div class="orbit-ball color2"></div></div>
      <div class="ball-wrapper angle-180"><div class="orbit-ball color3"></div></div>
      <div class="ball-wrapper angle-270"><div class="orbit-ball color4"></div></div>
    </div>
  </div>
</template>

<style scoped>
.loader-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background-color: rgba(174, 196, 238, 0.411);
  backdrop-filter: blur(3px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 999999;
}

/* Contenitore centrale con rotazione fluida e costante */
.orbit-container {
  position: relative;
  width: 100px;
  height: 100px;
  animation: rotate 1s linear infinite;
}

/* Wrapper: mantiene la direzione (0, 90, 180, 270) */
.ball-wrapper {
  position: absolute;
  top: 50%;
  left: 50%;
  transform-origin: center center;
  width: 0;
  height: 0;
}

/* Rotazioni fisse per ogni direzione */
.angle-0   { transform: rotate(0deg); }
.angle-90  { transform: rotate(90deg); }
.angle-180 { transform: rotate(180deg); }
.angle-270 { transform: rotate(270deg); }

/* Le palline partono dal centro e si muovono in su (poi ruotate) */
.orbit-ball {
  width: 15px;
  height: 15px;
  border-radius: 50%;
  background-color: #000;
  animation: moveOut 2s ease-in-out infinite alternate;
  transform: translate(-50%, -50%);
  position: absolute;
  top: 0;
  left: 0;
}

/* Colori per palline */
.color1 { background-color: rgb(232, 69, 26); }
.color2 { background-color: rgb(229, 132, 25); }
.color3 { background-color: rgb(9, 110, 127); }
.color4 { background-color: rgb(124, 185, 41); }

/* Rotazione continua e fluida, senso orario */
@keyframes rotate {
  0%   { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

/* Movimento della pallina dal centro verso l’alto (traslato) */
@keyframes moveOut {
  0% {
    transform: translate(-50%, -50%) scale(1);
  }
  100% {
    transform: translate(-50%, -40px) scale(1.8); /* ingrandimento progressivo */
  }
}

</style>
