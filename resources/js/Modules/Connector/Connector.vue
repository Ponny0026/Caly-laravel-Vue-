<script setup>
</script>

<template>
    <a href="/connector">
        <Card style="overflow: hidden">
            <template #title>
                <h2 class="text-lg tracking-wide">
                    CONNECTOR
                </h2>
            </template>
            <template #content>
                <div class="flex flex-col">
                    <a href="/connector/ordini" class="hover-effect">
                        <i class="pi pi-box mr-2 icon-wiggle"></i>
                        {{ $t('connector.orders') }}
                    </a>
                    <a href="/connector/transcodifiche" class="hover-effect">
                        <i class="pi pi-barcode mr-2 icon-wiggle"></i>
                        {{ $t('connector.transcodings') }}
                    </a>
                    <a href="/connector/configurazione" class="hover-effect"> 
                        <i class="pi pi-cog mr-2 icon-wiggle"></i>
                        {{ $t('connector.settings') }}
                    </a>
                </div>
            </template>
        </Card>
    </a>
</template>

<style scoped>
.fancy-border {
  position: relative;
  border-radius: 0.75rem;
  overflow: hidden;
}

/* crea il bordo sfumato attorno */
.fancy-border::before {
  content: "";
  position: absolute;
  inset: 0;
  padding: 2px; /* spessore bordo */
  background: linear-gradient(
    to bottom,
    rgba(30, 64, 175, 0.4),
    rgba(30, 64, 175, 0.2) 25%,
    transparent 50%
  );
  border-radius: inherit;
  -webkit-mask:
    linear-gradient(#000 0 0) content-box,
    linear-gradient(#000 0 0);
  -webkit-mask-composite: xor;
  mask-composite: exclude;
  pointer-events: none;
  z-index: 10;
}
</style>