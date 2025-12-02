<script setup>
</script>

<template>
   <a href="/crm">
        <Card style="overflow: hidden">
            <template #title>
                <h2 class="text-lg tracking-wide">
                    CRM
                </h2>
            </template>
            <template #content>
              <div class="flex flex-col">
                    <a href="/crm/trattative" class="hover-effect">
                      <i class="pi pi-file mr-2 icon-wiggle"></i>
                      Trattative
                    </a>
                    <a href="/crm/lead" class="hover-effect">
                      <i class="pi pi-briefcase mr-2 icon-wiggle"></i>
                      LEAD
                    </a>
                    <a href="/crm/configurazione" class="hover-effect"> 
                      <i class="pi pi-cog mr-2 icon-wiggle"></i>
                      Configurazione
                    </a>
                </div>
            </template>
        </Card>
    </a>
</template>

<style scoped>
  
</style>