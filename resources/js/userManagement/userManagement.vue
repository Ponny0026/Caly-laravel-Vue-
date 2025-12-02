<script setup>
    import Button        from 'primevue/button';
    import Dialog        from 'primevue/dialog'
    import ToggleSwitch  from 'primevue/toggleswitch'
    // import { locale as primevueLocale } from 'primevue/api'; // Serve per le traduzioni dei filtri dei datatable
    import { useI18n }   from 'vue-i18n' // Serve per le traduzioni
    import { FilterMatchMode, FilterOperator } from '@primevue/core/api';
    import { ref, onMounted, watch, getCurrentInstance } from 'vue';
    import { computed }  from 'vue'; // serve per creare la logica dei toggle
    import { useToast }  from 'primevue/usetoast'
    import { FormField } from '@primevue/forms';
    import { reactive }  from 'vue'; // Importazioni per gestire la reattività del form 
    import { zodResolver } from '@primevue/forms/resolvers/zod'; // ^ 
    import { z } from 'zod'; // ^ CONSIDERARE LA POSSIBILITA DI USARE ANCHE YUP E VALIBOT PER LA VALIDAZIONE PIù DINAMICA DEGLI ERRORI
    // import { Divider }   from 'primevue';
    // import { $t } from '@primevue/themes';
    
    const { t, locale }    = useI18n()
    const toast    = useToast();
    const filters  = ref({});
    const loading  = ref(true);
    const userRole = ref(window.user.type); // Ruolo del utente loggato, serve per poter determinare il grado di gestione degli utenti come assegnazioni dei ruoli
    const sviluppo = ref(window.user.email)
    const rawUsers = ref([]); // Serve per manipolare meglio i dati che arrivano dal database
    const { proxy }      = getCurrentInstance();
    const customers      = ref([]);
    const selectedUser   = ref(null); // Serve anche per tenere come riferimento e disabilitare i campi di modifica se è diverso da superadmin
    const showEditDialog = ref(false);
    const showDeleteDialog       = ref(false);
    const showNewUserDialog      = ref(false);
    const showResetPswDialog     = ref(false);
    const showActivateDialog     = ref(false);
    const desiredActivationState = ref(false); // Ref di appoggio per gestire lo stato del toggle

    // Funzione per le regole di validazione dei form
    const getUserSchema = (t) => z.object({
    email: z.string().email({ message: t('validationForm.email') }),
    name: z.string().min(1, { message: t('validationForm.name') }),
    lastname: z.string().min(1, { message: t('validationForm.lastname') }),
    telephone: z.preprocess(
        (val) => val === '' || val === null ? undefined : val,
        z.string().optional()
    ),
    telephone_mobile: z.preprocess(
        (val) => val === '' || val === null ? undefined : val,
        z.string().optional()
    ),
    type: z.union([z.literal(1), z.literal(2), z.literal(3)], {
        errorMap: () => ({ message: t('validationForm.rule') })
    })
    });

    // ⛳ inizializza il resolver in un ref
    const resolver = ref(zodResolver(getUserSchema(t)));

    watch(locale, (newLocale) => {
    resolver.value = zodResolver(getUserSchema(t));
    });


    const openResetPswDialog = (user) => {
        selectedUser.value = user;
        showResetPswDialog.value = true;
    };

    const openNewUserDialog = () => {
        showNewUserDialog.value = true;
    };

    // Apre modale di modifica con i dati dell'utente
    const openEditDialog = async (user) => {
        try {
            const { data } = await proxy.$axios.get(`/api/utenti/${user.id}`);
            selectedUser.value = { ...data };
            showEditDialog.value = true;
        } catch (error) {
            console.error('Errore durante il caricamento dell\'utente:', error);
        }
    };

    // Apre modalae con i dati dell'utente per gestire i toggle e Attivare | Disattivare | Sbloccare
    const openActivateDialog = (user) => {
        selectedUser.value = { ...user };
        
        // Imposto il valore iniziale corretto
        if (user.active && !user.is_blocked) {
            // Utente attivo e non bloccato
            desiredActivationState.value = true;
        } else {
            // In tutti gli altri casi (bloccato, disattivato...)
            desiredActivationState.value = false;
        }
        
        showActivateDialog.value = true;
    };

    // Apre modale di eliminazione con i dati
    const openDeleteDialog = (user) => {
        selectedUser.value = user;
        showDeleteDialog.value = true;
    };

    // Mappatura dei dati aggiornati Serve ad aggiornare la tabella con i dati appena aggiornati inseriti o modificati
    const mapUserToCustomer = (user) => ({
        id: user.id,
        name: user.name,
        lastname: user.lastname,
        representative: {
            name: user.email,
            image: `data:image/png;base64,${user.photo}`
        },
        type: user.type,
        status: getRoleLabel(user.type),
        active: user.active === 1,
        is_blocked: user.is_blocked !== 0,
        userStatus: 
            user.active && !user.is_blocked
                ? 'active'
                : user.active && user.is_blocked
                    ? 'blocked_login'
                    : 'blocked_admin',
    });

    // al caricamento della pagina fà una richiesta al database con tutti i dati per popolare la tabella
    onMounted(async () => {
        try {
            const response = await proxy.$axios.get('/api/get-users');
            // console.log('Risposta API:', response.data);
            
            const filtered = response.data.filter(user => {
                const currentUser = window.user

                // Escludi sempre sé stesso
                if (user.id === currentUser.id) {
                    return false
                }

                // può vedere tutti tranne sé stesso (già escluso sopra)
                if (currentUser.email === '') {
                    return true
                }

                // Nessuno può vedere  (tranne lui stesso, già escluso sopra)
                if (user.email === '') {
                    return false
                }

                // Superadmin può vedere solo Admin e Utenti
                if (currentUser.type === 1) {
                    return user.type !== 1
                }

                // Admin può vedere solo Admin e Utenti (già escluso sé stesso e sviluppo)
                if (currentUser.type === 2) {
                    return user.type !== 1
                }

                // Fallback di sicurezza (es. utente generico) non vede nessuno
                return false
            })

            rawUsers.value = filtered
            customers.value = filtered.map(user => mapUserToCustomer(user))

            initFilters()
            loading.value = false

        } catch (error) {
            console.error('Errore API', error)
        }
    })

    const getRoleLabel = (type) =>{
        switch (type){
            case 1:
                return 'Superadmin';
            case 2:
                return 'Admin';
            case 3:
                return 'Utente';
            default:
                return 'Sconosciuto';
        }
    };

    // Tutti i ruoli disponibili utili per assegnare o filtrare gli utenti ed escludere dalla select a seconda del ruolo del utente loggato
    const statuses = [
    // { label: 'Superadmin', value: 1 },
    { label: 'Admin', value: 2 },
    { label: 'Utente', value: 3 }
    ];
    const statusesSuperAdmin = [
    { label: 'Superadmin', value: 1 },
    { label: 'Admin', value: 2 },
    { label: 'Utente', value: 3 }
    ];

    const typeUserSelect = computed(() => {
        
        return window.user.email === sviluppo.value ? statusesSuperAdmin : statuses;
    });
    
    // Filtro per la select ci permette di escludere i ruoli a seconda del ruolo del utente loggato (Serve nella select della creazione di un nuovo utente)
    const filteredStatuses = computed(() => {
        if (userRole.value === 1) {
            return statusesSuperAdmin // tutti visibili
        } else if (userRole.value === 2) {
            return statuses.filter(status => status.value >= 2) // Admin, Utente
        } else {
            return statuses.filter(status => status.value === 3) // solo Utente
        }
    })

    // Filtro per la select ci permette di escludere i ruoli a seconda del ruolo del utente loggato (Serve nella select della modifica di un utente)
    const filteredStatusesModify = computed(() => {
    return userRole.value === 1
        ? statusesSuperAdmin                     // Superadmin tutti i ruoli
        : statusesSuperAdmin.filter(r => r.value !== 1) // altri nessun Superadmin
    })

    // Serve nel caso in cui volessimo vedere i dati dei superadmin ma senza poterli modificare solo viene applicato isReadOnly al attributo disabled
    const isReadOnly = computed(() => {
        return selectedUser.value?.type === 1 && userRole.value !== 1; // Se il ruolo è Superadmin e l'utente loggato non è Superadmin, non può modificare i dati del utente superadmin Admin e utente si
    });

    const initFilters = () => {
        filters.value = {
            global: { value: null, matchMode: FilterMatchMode.CONTAINS },
            name: { operator: FilterOperator.AND, constraints: [{ value: null, matchMode: FilterMatchMode.STARTS_WITH }] },
            lastname: { operator: FilterOperator.AND, constraints: [{ value: null, matchMode: FilterMatchMode.STARTS_WITH }] },
            'representative.name': {operator: FilterOperator.AND,constraints: [{ value: null, matchMode: FilterMatchMode.STARTS_WITH }]},
             type: { value: null, matchMode: FilterMatchMode.EQUALS }, // ✅ usa "type", non "status"
            status: { operator: FilterOperator.OR, constraints: [{ value: null }] },
            // status: { value: null, matchMode: FilterMatchMode.EQUALS },
            verified: { value: null, matchMode: FilterMatchMode.EQUALS },
            active: { value: [], matchMode: FilterMatchMode.IN },
            userStatus: { value: [], matchMode: FilterMatchMode.IN },
        };

    };

    initFilters();

    const clearFilter = () => {
        initFilters();
    };
    // Colora i filtri a seconda dello stato dell'utente
    const getSeverity = (status) => {
        switch (status) {
            case 'unqualified':
                return 'danger';

            case 'Superadmin':
                return 'success';

            case 'Utente':
                return 'info';

            case 'Admin':
                return 'warn';

            // case 'renewal':
                return null;
        }
    };

    // Funzione logica per alternare i toggle a seconda dele condizione del utente (Abilitato | Disabilitato | Bloccato)
    const toggleActionLabel = computed(() => {
        if (!selectedUser.value || !selectedUser.value.id) return '';

        if (selectedUser.value.active && !selectedUser.value.is_blocked) {
            return t('modal.block.confirmDisable');
        }

        if (selectedUser.value.active && selectedUser.value.is_blocked) {
            return t('modal.block.unlock');
        }

        if (!selectedUser.value.active && selectedUser.value.is_blocked) {
            return t('modal.block.confirmReenable');
        }

        return 'Stato utente sconosciuto';
    });

    const getInitials = (name, lastname) => {
        const first = name?.charAt(0).toUpperCase() ?? ''
        const last = lastname?.charAt(0).toUpperCase() ?? ''
        return first + last
    }

    // Creare un nuovo utente
    const createUser = async ({ valid, values }) => {
        if (!valid) return; 
        // console.log('Utente creato:', values);
        try {
            const { data: newUser } = await proxy.$axios.post('/api/utenti/createUser', values);

            // Mappa il nuovo utente come customer (lo stesso schema della tabella)
            const newCustomer = mapUserToCustomer(newUser);

            customers.value.unshift(newCustomer);

            console.log(newCustomer.lastname);
            
            showNewUserDialog.value = false;
            toast.add({
                severity: 'success',
                summary: t('toastr.success.titleCreate'),
                detail: t('toastr.success.msgCreateUser', { name: newCustomer.name, lastname: newCustomer.lastname }),
                life: 3000
            });
        } catch (error) {
            console.error('❌ Errore durante il salvataggio:', error);
            if (error.response?.status === 422) {
                console.warn('Errori di validazione Laravel:', error.response.data.errors);
            }
            toast.add({
                severity: 'error',
                summary: 'Errore',
                detail: t('toastr.error.msgCreateUser', {name: newCustomer.name}),
                life: 3000
            });
        }
    };
    
    // Set dello stato del utente tramite API e Axios (Abilitato | Disabilitato | Bloccato) 
    const setUserStatus = async () => {
        if (!selectedUser.value) return;

        let active = desiredActivationState.value ? 1 : 0;
        let is_blocked = desiredActivationState.value ? 0 : 1;

        const payload = { active, is_blocked };

        try {
            // console.log('Payload inviato:', payload); 

            await proxy.$axios.patch(`/api/utenti/${selectedUser.value.id}/stato`, payload);

            // Subito dopo il salvataggio, ricarica il singolo utente aggiornato
            const { data: updatedUser } = await proxy.$axios.get(`/api/utenti/${selectedUser.value.id}`);

            // Ricostruisci l'oggetto cliente nello stesso formato che usi nella tabella
            const updatedCustomer = mapUserToCustomer(updatedUser);

            // Trova l'indice e aggiorna il record nella lista
            const index = customers.value.findIndex(u => u.id === updatedCustomer.id);
            if (index !== -1) {
                customers.value[index] = updatedCustomer;
            }

            toast.add({ 
                severity: 'success', 
                summary: t('toastr.success.titleUpdateStatus'), 
                detail: t('toastr.success.msgUpdateStateUser', { name: updatedCustomer.name, lastname: updatedCustomer.lastname }), 
                life: 3000 
            });

            showActivateDialog.value = false;
                
        } catch (error) {
            console.error(error);
            toast.add({ 
                severity: 'error', 
                summary: t('toastr.error.titleUpdateStatus'), 
                detail: t('toastr.error.msgUpdateStateUser', { name: updatedCustomer.name, lastname: updatedCustomer.lastname }), 
                life: 3000 
            });
        }
    };


    // Modificare un utente tra cui anche ruolo Superadmin | Admin | Utente
    const updateUserForm = async ({ valid, values }) => {
    if (!valid) return;

    // console.log('Dati inviati al backend:', values);

    try {
        await proxy.$axios.patch(`/api/utenti/${selectedUser.value.id}`, values);

        const { data: updatedUser } = await proxy.$axios.get(`/api/utenti/${selectedUser.value.id}`);
        const updatedCustomer = mapUserToCustomer(updatedUser);

        selectedUser.value = { ...updatedCustomer}; // Aggiorna il ref locale

        const index = customers.value.findIndex(u => u.id === updatedCustomer.id);
        if (index !== -1) {
        customers.value[index] = updatedCustomer;
        }
        
        toast.add({
        severity: 'success',
        // summary: t('toastr.success.titleUpdateData'),
        summary: 'ProvaProva',
        detail: t('toastr.success.msgUpdateDataUser', { name: updatedCustomer.name, lastname: updatedCustomer.lastname }),
        life: 3000
        });

        showEditDialog.value = false;

    } catch (error) {
        console.error('Errore durante il salvataggio:', error);

        if (error.response?.status === 422) {
        console.warn('Errori di validazione Laravel:', error.response.data.errors);
        }

        toast.add({
        severity: 'error',
        summary: t('toastr.success.titleUpdateData'),
        detail: t('toastr.error.msgUpdateDataUser'),
        life: 3000
        });
    }
    };


    // Chiamata API per ELIMINARE l'utente
    const deleteUser = async () => {
        try {
            await proxy.$axios.delete(`/api/utenti/${selectedUser.value.id}`);
            showDeleteDialog.value = false;

            console.log(selectedUser.value.name, selectedUser.value.lastname);
            

            toast.add({ 
                severity: 'success', 
                summary: t('toastr.success.titleDelete'),
                detail: t('toastr.success.msgDeleteUser', { name: selectedUser.value.name, lastname: selectedUser.value.lastname }), 
                life: 3000 
            });

            customers.value = customers.value.filter(u => u.id !== selectedUser.value.id);
            // console.log('Sto eliminando:', selectedUser.value);

        } catch (error) {
            console.error('Errore durante l\'eliminazione', error);
            toast.add({ 
                severity: 'error', 
                summary: t('toastr.error.titleDelete'), 
                detail: t('toastr.error.msgDeleteUser'), 
                life: 3000 
            });
        }
    };




    // Funzione e chiamata Axios per il reset della password
    const resetPsw = async () => {
        // console.log('Reset password:', selectedUser.value);

        try{
            // console.log(selectedUser.value.id);
            await proxy.$axios.post(`/api/utenti/resetPassword/${selectedUser.value.id}`);

            // Subito dopo il salvataggio, ricarica il singolo utente aggiornato
            const { data: updatedUser } = await proxy.$axios.get(`/api/utenti/${selectedUser.value.id}`);

            // Ricostruisci l'oggetto cliente nello stesso formato che usi nella tabella
            const updatedCustomer = mapUserToCustomer(updatedUser);

            // Trova l'indice e aggiorna il record nella lista
            const index = customers.value.findIndex(u => u.id === updatedCustomer.id);
            if (index !== -1) {
                customers.value[index] = updatedCustomer;
            }

            toast.add({
                severity: 'success',
                summary: t('toastr.success.titleResetPsw'),
                // detail: `La password per ${selectedUser.value.name} è stata rigenerata.`,
                detail: t('toastr.success.msgResetPsw', { name: selectedUser.value.name, lastname: selectedUser.value.lastname },),
                life: 3000
            });
            showResetPswDialog.value = false;
        } catch (error) {
            console.error('Errore durante il reset della password:', error);
            toast.add({
                severity: 'error',
                summary: t('toastr.error.titleResetPsw'),
                detail: t('error.msgResetPsw'),
                life: 3000
            });
        }

    };

    // Permette solo numeri nel campo telefono e cellulare
    const allowOnlyNumbers = (e) => {
        const char = e.key;
        if (!/^\d$/.test(char)) {
            e.preventDefault();
        }
    };

    // Blocca la possibilita di incollare caratteri non numerici
    const blockNonNumericPaste = (e) => {
        const pasted = (e.clipboardData || window.clipboardData).getData('text');
        if (!/^\d+$/.test(pasted)) {
            e.preventDefault();
        }
    };
    

</script>

<template class="m-5">
    <!-- <Toast position="bottom-center" /> -->
    <main class="w-full h-full p-4">
        <h2 class="text-2xl">
            {{ t('userManagement.userManagement') }}
        </h2>
        <div class="w-full flex justify-content-end">
        <Button class="mb-3 mx-3" @click="openNewUserDialog" label="Secondary">
            <i class="pi pi-user-plus mr-2"></i>
            {{ t('userManagement.addUser') }}
        </Button>
        </div>

        <DataTable v-model:filters="filters" :value="customers" paginator showGridlines :rows="10" dataKey="id"
                filterDisplay="menu" :loading="loading" :globalFilterFields="['name', 'lastname', 'country.name', 'representative.name', 'status']">
            <template #header>
                <div class="flex justify-between">
                    <Button type="button" icon="pi pi-filter-slash" :label="t('datatable.filterClear')" outlined @click="clearFilter()" />
                    <IconField>
                        <InputIcon>
                            <i class="pi pi-search" />
                        </InputIcon>
                        <InputText v-model="filters['global'].value" :placeholder="t('datatable.keywordSearch')" />
                    </IconField>
                </div>
            </template>
            <template #empty> {{ t('datatable.notFound') }} </template>
            <!-- <template #loading> Caricamento dati in corso... </template> -->

            <!-- Prima colonna | EMAIL -->
            <Column 
                field="representative.name" 
                :header="t('customer.email')" 
                style="min-width: 14rem" 
                :showFilterOperator="false"
            >
                <template #body="{ data }">
                    <div class="flex items-center gap-2">
                        <template v-if="data.representative.image">
                            <img
                                class="imgAvatar"
                                :alt="data.representative.name"
                                :src="data.representative.image"
                                @error="event => {
                                event.target.style.display = 'none'
                                event.target.nextElementSibling.style.display = 'flex'
                                }"
                            />
                            <div
                                class="avatarFallback"
                                style="display: none;"
                            >
                                {{ getInitials(data.name, data.lastname) }}
                            </div>
                        </template>
                        <template v-else>
                            <div class="avatarFallback">
                                {{ getInitials(data.name, data.lastname) }}
                            </div>
                        </template>

                    <span>{{ data.representative.name }}</span>
                    </div>
                </template>
                <template #filter="{ filterModel }">
                    <InputText
                    v-model="filterModel.value"
                    type="text"
                    :placeholder="t('datatable.placeholderEmail')"
                    class="w-full"
                />
                </template>
            </Column>

            <!-- Seconda colonna | NOME -->
            <Column 
                field="name" 
                :header="t('customer.name')" 
                style="min-width: 12rem"
                :showFilterOperator="false"
            >
                <template #body="{ data }">
                    {{ data.name }}
                </template>
                <template #filter="{ filterModel }">
                    <InputText v-model="filterModel.value" type="text" :placeholder="t('datatable.placeholderName')" />
                </template>
            </Column>

            <!-- Terza colonna | COGNOME -->
            <Column 
                field="lastname" 
                :header="t('customer.lastname')" 
                style="min-width: 12rem"
                :showFilterOperator="false"
                >
                <template #body="{ data }">
                    {{ data.lastname }}
                </template>
                <template #filter="{ filterModel }">
                    <InputText v-model="filterModel.value" type="text" :placeholder="t('datatable.placeholderLastname')" />
                </template>
            </Column>
            
            <!-- Quarta colonna | RUOLO -->
            <Column 
                field="type" 
                :header="t('customer.rule')" 
                :filterMenuStyle="{ width: '14rem' }" 
                style="min-width: 12rem"
                :showFilterMatchModes="false" 
                :showFilterOperator="false"
            >
                <template #body="{ data }">
                    <Tag :value="data.status" :severity="getSeverity(data.status)" />
                </template>
                <template #filter="{ filterModel }">
                    <Select
                        v-model="filterModel.value"
                        :options="typeUserSelect"
                        optionLabel="label"
                        optionValue="value"
                        :placeholder="t('customer.selectRule')"
                        showClear
                    >
                        <template #option="slotProps">
                            <Tag :value="slotProps.option.label" :severity="getSeverity(slotProps.option.label)" />
                        </template>
                    </Select>

                </template>
            </Column>

            <!-- Quinta colonna STATO | colonna Attivo/disattivo/bloccato -->
            <Column
                :header="t('customer.userStatus')"
                bodyClass="text-center"
                style="min-width: 10rem"
                field="userStatus"
                :filter="true"
                :showFilterMatchModes="false" 
                :showFilterOperator="false"   
                filterMatchMode="in"          
            >
                <template #body="{ data }">
                    <div 
                        class="flex justify-center items-center" 
                        v-tooltip="{
                            value: data.active && !data.is_blocked 
                                ? t('datatable.active')
                                : data.active && data.is_blocked 
                                    ? t('datatable.block') 
                                    : t('datatable.disabled'),
                            showDelay: 500,
                            hideDelay: 300
                        }"
                        style="height: 100%; width: 100%; cursor: pointer;"
                    >
                        <i
                            class="pi"
                            :class="{
                                'pi-check-circle text-green-500': data.active && !data.is_blocked,   
                                'pi-exclamation-triangle text-yellow-500': data.active && data.is_blocked,
                                'pi-ban text-red-500': !data.active && data.is_blocked
                            }"
                            style="font-size: 1.5rem;"
                        ></i>
                    </div>
                </template>

                <!-- Filtro con Checkbox -->
                <template #filter="{ filterModel }">
                    <div class="flex flex-column gap-2 p-2">
                        <div class="flex align-items-center gap-2">
                            <Checkbox inputId="attivo" :value="'active'" v-model="filterModel.value" />
                            <label for="attivo"> {{ t('datatable.active') }} </label>
                        </div>
                        <div class="flex align-items-center gap-2">
                            <Checkbox inputId="bloccati_login" :value="'blocked_login'" v-model="filterModel.value" />
                            <label for="bloccati_login"> {{ t('datatable.blocked') }} </label>
                        </div>
                        <div class="flex align-items-center gap-2">
                            <Checkbox inputId="bloccati_admin" :value="'blocked_admin'" v-model="filterModel.value" />
                            <label for="bloccati_admin"> {{ t('datatable.disabled') }} </label>
                        </div>
                    </div>
                </template>
            </Column>

            <!-- Sesta colonna | AZIONI -->
            <Column :header="t('customer.actions')" bodyClass="text-center" style="min-width: 12rem">
                <template #body="slotProps">
                    <div class="flex justify-start gap-2">
                        <Button 
                            v-tooltip="{value: t('datatable.update')}"
                            icon="pi pi-user-edit" 
                            class="p-button-rounded p-button-text p-button-success"
                            @click="() => openEditDialog(slotProps.data)"
                        />
                        <Button 
                            v-tooltip="{value: t('datatable.permission')}"
                            icon="pi pi-cog" 
                            class="p-button-rounded p-button-text p-button-success"
                            @click="() => openActivateDialog(slotProps.data)"
                        />
                        <Button 
                            v-tooltip="{value: t('datatable.delete')}"
                            icon="pi pi-trash" 
                            class="p-button-rounded p-button-text p-button-danger"
                            @click="() => openDeleteDialog(slotProps.data)"
                        />
                        <Button
                            v-tooltip="{value: t('datatable.reset')}"
                            v-if="slotProps.data.active == 1"
                            icon="pi pi-undo" 
                            class="p-button-rounded p-button-text text-yellow-500"
                            @click="() => openResetPswDialog(slotProps.data)"
                        />

                    </div>
                </template>
            </Column>
        </DataTable>
    </main>

    <!-- Modale per la CREAZIONE di un nuovo utente -->
    <Dialog v-model:visible="showNewUserDialog" modal :header="t('modal.newUser')" style="width: 30rem" pt:mask:class="backdrop-blur-sm">
        <div class="card flex justify-center p-4">
            <Form :resolver="resolver" @submit="createUser" class="flex flex-col gap-4 w-full sm:w-80">
                <FormField v-slot="$field" name="email" class="flex flex-col gap-1">
                    <label for="email">Email</label>
                    <InputText id="email" v-bind="$field" />
                    <Message v-if="$field.invalid" severity="error">{{ $field.error?.message }}</Message>
                </FormField>

                <FormField v-slot="$field" name="name" class="flex flex-col gap-1">
                    <label for="name">{{ t('customer.name') }}</label>
                    <InputText id="name" v-bind="$field" />
                    <Message v-if="$field.invalid" severity="error">{{ $field.error?.message }}</Message>
                </FormField>

                <FormField v-slot="$field" name="lastname" class="flex flex-col gap-1">
                    <label for="lastname">{{ t('customer.lastname') }}</label>
                    <InputText id="lastname" v-bind="$field" />
                    <Message v-if="$field.invalid" severity="error">{{ $field.error?.message }}</Message>
                </FormField>
                
                <FormField v-slot="$field" name="type" class="flex flex-col gap-1">
                    <label for="type">{{ t('customer.rule') }}</label>
                    <Select
                        id="type"
                        v-bind="$field"
                        :options="filteredStatuses"
                        optionLabel="label"
                        optionValue="value"
                        :placeholder="t('customer.selectRule')"
                    />
                    <Message v-if="$field.invalid" severity="error">{{ $field.error?.message }}</Message>
                </FormField>
                
                <FormField v-slot="$field" name="telephone" class="flex flex-col gap-1">
                    <label for="telephone">{{ t('customer.tel') }}</label>
                    <InputText 
                        id="telephone" 
                        v-bind="$field" 
                        @keypress="allowOnlyNumbers"
                        @paste="blockNonNumericPaste"
                    />
                    <Message v-if="$field.invalid" severity="error">{{ $field.error?.message }}</Message>
                </FormField>

                <FormField v-slot="$field" name="telephone_mobile" class="flex flex-col gap-1">
                    <label for="telephone_mobile">{{ t('customer.cel') }}</label>
                    <InputText 
                        id="telephone_mobile" 
                        v-bind="$field" 
                        @keypress="allowOnlyNumbers"
                        @paste="blockNonNumericPaste"
                    />
                    <Message v-if="$field.invalid" severity="error">{{ $field.error?.message }}</Message>
                </FormField>

                <div class="flex justify-between pt-4">
                    <Button type="submit" :label="t('save')" icon="pi pi-check" class="p-button-success" />
                    <Button type="button" :label="t('cancel')" icon="pi pi-times" class="p-button-secondary" @click="() => showNewUserDialog = false" />
                </div>
            </Form>
        </div>
    </Dialog>

    <!-- modale per la MODIFICA dei dati del utente -->
    <Dialog v-model:visible="showEditDialog" modal :header="t('datatable.update')" style="width: 30rem" pt:mask:class="backdrop-blur-sm">
        <div class="card flex justify-center p-4">
            <Form :initial-values="selectedUser" :resolver="resolver" @submit="updateUserForm" class="flex flex-col gap-4 w-full sm:w-80">

                <FormField v-slot="$field" name="email" class="flex flex-col gap-1">
                    <label for="email">Email</label>
                    <InputText id="email" v-bind="$field" :disabled="isReadOnly"/>
                    <Message v-if="$field.invalid" severity="error">{{ $field.error?.message }}</Message>
                </FormField>

                <FormField v-slot="$field" name="name" class="flex flex-col gap-1">
                    <label for="name">{{ t('customer.name') }}</label>
                    <InputText id="name" v-bind="$field" />
                    <Message v-if="$field.invalid" severity="error">{{ $field.error?.message }}</Message>
                </FormField>

                <FormField v-slot="$field" name="lastname" class="flex flex-col gap-1">
                    <label for="lastname">{{ t('customer.lastname') }}</label>
                    <InputText id="lastname" v-bind="$field" />
                    <Message v-if="$field.invalid" severity="error">{{ $field.error?.message }}</Message>
                </FormField>
                
                <FormField v-slot="$field" name="type" class="flex flex-col gap-1">
                    <label for="type">{{ t('customer.rule') }}</label>
                    <Select
                        id="type"
                        v-bind="$field"
                        :options="filteredStatusesModify"
                        :disabled="isReadOnly"
                        optionLabel="label"
                        optionValue="value"
                        placeholder="Seleziona un ruolo"
                    />
                    <Message v-if="$field.invalid" severity="error">{{ $field.error?.message }}</Message>
                </FormField>
                
                <FormField v-slot="$field" name="telephone" class="flex flex-col gap-1">
                    <label for="telephone">{{ t('customer.tel') }}</label>
                    <InputText
                        id="telephone"
                        v-bind="$field"
                        @keypress="allowOnlyNumbers"
                        @paste="blockNonNumericPaste"
                        placeholder="Solo numeri"
                    />
                    <Message v-if="$field.invalid" severity="error">{{ $field.error?.message }}</Message>
                </FormField>

                <FormField v-slot="$field" name="telephone_mobile" class="flex flex-col gap-1">
                    <label for="telephone_mobile">{{ t('customer.cel') }}</label>
                    <InputText
                        id="telephone_mobile"
                        v-bind="$field"
                        @keypress="allowOnlyNumbers"
                        @paste="blockNonNumericPaste"
                        placeholder="Solo numeri"
                    />
                    <Message v-if="$field.invalid" severity="error">{{ $field.error?.message }}</Message>
                </FormField>
                <div class="flex justify-between pt-4">
                    <Button type="button" :label="t('cancel')" icon="pi pi-times" class="p-button-secondary" @click="() => showEditDialog = false" />
                    <Button type="submit" :label="t('save')" icon="pi pi-check" class="p-button-success" />
                </div>
            </Form>
        </div>
    </Dialog>


    <!-- Modale per BLOCCARE SBLOCCARE l'utente -->
<Dialog 
  v-model:visible="showActivateDialog" 
  modal 
  :style="{ width: '30rem' }" 
  class="rounded-xl shadow-md"
>
  <!-- Header personalizzato con sfondo distinto -->
  <template #header>
    <div class="w-full px-4 py-3 rounded-t-xl font-semibold text-lg 
                bg-gray-100 text-gray-900 
                dark:bg-gray-800 dark:text-white">
      {{ t('modal.block.header') }}
    </div>
  </template>

  <!-- Corpo -->
    <div class="flex flex-col gap-4 p-4">
        <p class="text-base">
            {{ t('modal.block.msg') }}
        </p>
        <h2 class="text-xl font-semibold">
            {{ selectedUser.name }}&nbsp;{{ selectedUser.lastname }}
        </h2>
        <div class="flex items-center justify-between bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3">
            <label class="font-medium text-gray-800 dark:text-gray-200">
            {{ toggleActionLabel }}
            </label>
            <ToggleSwitch v-model="desiredActivationState" />
        </div>
    </div>
  <!-- Footer -->
  <template #footer>
    <div class="flex justify-between items-center w-full px-4 py-3 border-t border-gray-200 dark:border-gray-700 bg-gray dark:bg-gray rounded-b-xl">
      <Button 
        :label="t('cancel')" 
        icon="pi pi-times" 
        class="p-button-secondary" 
        @click="() => showActivateDialog = false" 
      />
      <Button 
        :label="t('confirm')" 
        icon="pi pi-check" 
        class="p-button-success" 
        @click="setUserStatus" 
      />
    </div>
  </template>
</Dialog>


    <!-- Modale per eliminare l'utente -->
    <Dialog 
  v-model:visible="showDeleteDialog" 
  modal 
  :header="t('modal.delete.header')" 
  :style="{ width: '30rem' }" 
  class="rounded-xl shadow-lg"
  pt:mask:class="backdrop-blur-sm"
>
  <div class="p-4">
    <div class="flex flex-col items-center text-center gap-3">
      <i class="pi pi-exclamation-triangle text-3xl text-red-600"></i>

      <p class="text-base font-medium">
        {{ t('modal.delete.msg') }}
      </p>

      <p class="text-lg font-semibold mt-1">
        {{ selectedUser.name }}&nbsp;{{ selectedUser.lastname }}
      </p>

    <p class="text-sm italic text-red-600 dark:text-red-400 bg-white px-3 py-2 rounded">
        {{ t('modal.delete.alert') }}
    </p>
    </div>
  </div>

  <template #footer>
    <div class="flex justify-between w-full px-4 pb-4 border-t border-gray-200 dark:border-gray-700 pt-3">
      <Button 
        :label="t('cancel')" 
        icon="pi pi-times" 
        class="p-button-secondary" 
        @click="() => showDeleteDialog = false" 
      />
      <Button 
        :label="t('delete')" 
        icon="pi pi-trash" 
        class="p-button-danger" 
        @click="deleteUser" 
      />
    </div>
  </template>
</Dialog>




    <!-- Modale per Reset della password -->
    <Dialog 
        v-model:visible="showResetPswDialog" 
        modal 
        header="RESET PASSWORD" 
        :style="{ width: '30rem' }" 
        class="rounded-xl shadow-lg"
        pt:mask:class="backdrop-blur-sm"
    >
        <div class="p-4">
            <div class="flex flex-col items-center text-center gap-3">
            <i class="pi pi-exclamation-triangle text-3xl text-red-600"></i>

            <p class="text-base font-medium">
                {{ t('modal.reset.header') }}
                <!-- Sei sicuro di voler <strong>resettare</strong> la password dell’utente? -->
            </p>

            <p class="text-lg font-semibold">
                {{ selectedUser.name }}&nbsp;{{ selectedUser.lastname }}
            </p>

            <p class="text-sm italic text-red-600 dark:text-red-400 bg-white px-3 py-2 rounded">
                {{ t('modal.reset.alert') }}
            </p>
            <p class="text-sm">
                {{ t('modal.reset.msg') }}
                <!-- L'utente riceverà una nuova password provvisoria via e-mail. -->
            </p>
            </div>
        </div>

        <template #footer>
            <div class="flex justify-between w-full px-4 pb-4 border-t border-gray-200 dark:border-gray-700 pt-3">
            <Button 
                :label="t('cancel')" 
                icon="pi pi-times" 
                class="p-button-secondary" 
                @click="() => showResetPswDialog = false" 
            />
            <Button 
                :label="t('confirm')" 
                icon="pi pi-check" 
                class="p-button-danger" 
                @click="resetPsw" 
            />
            </div>
        </template>
    </Dialog>
</template>

<style>
    .imgAvatar{
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover;
        object-fit: cover;
    }
    .avatarFallback {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background-color: #606060;
        color: white;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

</style>