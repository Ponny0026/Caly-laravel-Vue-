<script setup>
</script>

<template>
   <a href="/risorse">
        <Card style="overflow: hidden">
            <template #title>
                <h2 class="text-lg tracking-wide">
                    RISORSE
                </h2>
            </template>
            <template #content>
              <div class="flex flex-col">
                    <a href="/risorse/paginaUno">Pagina 1</a>
                    <a href="/risorse/paginaDue">Pagina 2</a>
                    <a href="/risorse/configurazione">
                        <i class="pi pi-cog mr-2"></i>
                        Configurazione
                    </a>
                </div>
            </template>
        </Card>
    </a>
</template>

<style scoped>

</style>