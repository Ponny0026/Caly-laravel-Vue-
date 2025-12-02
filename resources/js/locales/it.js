export default {
  
  
  cancel: "Annulla",
  save: "Salva",
  confirm: "Conferma",
  delete: "Elimina",
  
  
 
  connector: {
    title: "Connettore",
    orders: "Ordini",
    transcodings: "Transcodifiche",
    settings: "Configurazione"
  },

  languages: {
    messages: {
      updatedTitle: "Lingua aggiornata",
      updated: "Lingua impostata su {lang}"
    }
  },

  theme: {
    changeToDark: "Passa al tema scuro",
    changeToLight: "Passa al tema chiaro"
  },
  
  users: {
    myprofile: "Il Mio Profilo",
    name: "Nome" ,
    lastname: "Cognome",
    telephone: "Telefono",
    telephone_mobile: "Cellulare",
    changepsw: "Cambia Password",
    confirmpsw: "Conferma Password",
    continueconfirmpsw: "Per continuare, conferma la tua password.",
    insertpsw: "Inserisci la Password",
    newpsw: "Nuova Password",
    repeatpsw: "Ripeti Password",
    pswupd: "Password aggiornata con successo",
    profileupd: "Profilo aggiornato con successo"
  },

  console:{
    userMnagement: "Gestione utenti",
    disabledUsers: "Utenti disabilitati",
    blockedUsers:  "Utenti bloccati",
    permissions:   "Permessi",
    roles:   "Ruoli",
    accesses: "Accessi",
    reactive: "Riabilita utente",
    reacttiveMsg: "Riabilitato correttamente",
    tooltipDisable: "Utente disabilitato per troppi tentativi di accesso",
  },
  userManagement:{
    userManagement: "Gestione utenti",
    addUser: "Aggiungi utente",
  },

  datatable:{
    notFound: "Nessun dato trovato",
    //Barra ricerca
    keywordSearch: "Cerca per parola chiave",
    filterClear:"Cancella filtri",
    // Colonne 
    email:"Email",
    name:"Nome",
    lastname:"Cognome",
    rule:"Ruolo",
    userStatus:"Stato",
    actions:"Azioni",
    // Tooltip
    active: "Utente Attivo",
    block: "Account bloccato per tentativi di accesso falliti",
    disabled: "Account disabilitato dall\'amministratore",
    update: "Modifica i dati del\'utente",
    permission: "Gestisci stato del\'utente \n Abilita, Disabilita o Sblocca",
    delete: "Elimina utente",
    reset: "Reset della password del\'utente",
    // placeholder
    placeholderEmail: "Filtra per email",
    placeholderName: "Filtra per nome",
    placeholderLastname: "Filtra per cognome",
    placeholderRule: "Filtra per ruolo",
    placeholderStatus: "Filtra per stato",
    // checkbox
    active: "Attivi",
    disabled: "Disabilitato",
    blocked: "Bloccati (Tentativi errati)",
  },

  datatableLocaleFilter: {
    startsWith: "Inizia con",
    contains: "Contiene",
    notContains: "Non contiene",
    endsWith: "Finisce con",
    equals: "Uguale a",
    notEquals: "Diverso da",
    noFilter: "Nessun filtro",
    filter: "Filtro",
    clear: "Pulisci",
    apply: "Applica",
    matchAll: "Tutti i criteri",
    matchAny: "Qualsiasi criterio",
    addRule: "Aggiungi regola",
    removeRule: "Rimuovi regola",
    accept: "Sì",
    reject: "No"
  },

 customer: {
    email:"Email",
    name:"Nome",
    lastname:"Cognome",
    rule:"Ruolo",
    selectRule:"Selezione un ruolo",
    userStatus:"Stato",
    actions:"Azioni",
    tel:"Telefono",
    cel:"Cellulare",
 },

  modal:{
    newUser: "Nuovo Utente",
    block: {
      header:"Abilita, Disabilita o Sblocca Utente",
      msg:"Gestisci stato di:",
      confirmDisable:"Vuoi disabilitare l'utente?",
      confirmReenable:"Utente disattivato manualmente. Vuoi riattivarlo?",
      unlock:"Utente bloccato per tentativi errati. Vuoi sbloccarlo?" 
    },
    delete: {
      header: "Elimina utente",
      msg: "Sei sicuro di voler ELIMINARE l\'utente?",
      alert: "Questa azione è permanente e non potrà essere annullata!"
    },
    reset: {
      header:"Sei sicuro di voler RESETTARE la password del utente:",
      msg: "L'utente riceverà la password provvisoria direttamente via e-mail",
      alert: "L'azione sarà irreversibile!",
    }
  },

toastr: {
  success: {
    titleCreate: "Creazione Utente",
    titleUpdateData: "Dati Aggiornati",
    titleUpdateStatus: "Stato Aggiornato",
    titleDelete: "Utente Eliminato",
    titleResetPsw: "Reset Password",
    msgCreateUser: "Utente {name} {lastname} creato correttamente.",
    msgUpdateStateUser: "Stato dell'utente {name} {lastname} aggiornato correttamente.",
    msgUpdateDataUser: "Dati dell'utente {name} {lastname} aggiornati correttamente.",
    msgDeleteUser: "Utente {name} {lastname} eliminato correttamente.",
    msgResetPsw: "La password per l'utente {name} {lastname} è stata rigenerata."
  },
  error: {
    titleCreate: "Errore Creazione Utente",
    titleUpdateData: "Errore Aggiornamento Dati",
    titleUpdateStatus: "Errore Aggiornamento Stato",
    titleDelete: "Errore Eliminazione Utente",
    titleResetPsw: "Errore Reset Password",
    msgCreateUser: "Errore durante la creazione dell'utente {name}.",
    msgUpdateStateUser: "Errore durante l'aggiornamento dello stato dell'utente {name}.",
    msgUpdateDataUser: "Errore durante l'aggiornamento dei dati dell'utente.",
    msgDeleteUser: "Errore durante l'eliminazione dell'utente.",
    msgResetPsw: "Errore durante il reset della password!"
  }
},

validationForm: {
  email: "Email non valida",
  name: "Il nome è obbligatorio",
  lastname: "Il cognome è obbligatorio",
  rule: "Il ruolo è obbligatorio",
},


// Sezione per form cambio password
changePsw: {
  title: "Cambia Password",
  newPsw: "Nuova Password",
  confirmPsw: "Conferma Password",
  savePsw: "Aggiorna Password",
  pswSelect: "Scegli una password",
  pswWeak: "Debole",
  pswStrong: "Media",
  pswVeryStrong: "Forte",
  pswMin:"Minimo 8 caratteri",
  pswMaiusc:"Almeno una MAIUSCOLA",
  pswMinus:"Almeno una minuscola",
  pswNumber:"Almeno un numero",
  pswSpecial:"Almeno un carattere speciale",
  pswMatch: "Le password devono corrispondere",
  errors: {
    pwsEmpty:"La password non soddisfa tutti i requisiti.",
    pswMatch: "Le password non corrispondono.",
  }
},

// Sezione per SKU
sku: {

  // SkuConfiguration
  main_title: 'Configurazione SKU',
  tab: {
    father: 'SKU - Padre',
    static: 'SKU - Varianti Statiche',
    dynamic: 'SKU - Varianti Dinamiche',
    lists: 'SKU - Liste'
  },
  confirm_edit: {
    message: 'Sei sicuro di voler abilitare la modifica della configurazione SKU? Potresti compromettere il sistema.',
    header: 'Conferma Modifica',
    accept: 'Sì, modifica',
    reject: 'Annulla'
  },
  validation: {
    title: 'Errore di validazione',
    errors: {
      missing_father: 'È necessario definire almeno un segmento per lo SKU padre.',
      missing_static: 'È necessario definire almeno un segmento per le varianti statiche.',
      empty_name: 'Tutti i segmenti devono avere un nome.',
      invalid_length: s => `La lunghezza del segmento "${s}" deve essere un numero intero positivo.`,
      duplicates: label => `Ci sono nomi duplicati nei segmenti "${label}".`,
      too_long: 'La lunghezza complessiva dello SKU (compresi i separatori) supera i 21 caratteri.'
    }
  },
  save: {
    success_summary: 'Salvataggio riuscito',
    success_detail: 'Tutti i segmenti SKU sono stati salvati correttamente',
    error_summary: 'Errore durante il salvataggio',
    error_detail: 'Si è verificato un problema nel salvataggio centralizzato.'
  },

  edit_warning_existing_structure: 'Attenzione: stai modificando una struttura SKU già esistente. Cambiarla potrebbe compromettere gli SKU già generati.',

  //SkuFather
  label_father: 'Configurazione struttura SKU - Padre',
  default_separator_title: 'Configurazione separatore default',
  default_separator_description: 'Seleziona il separatore che verrà utilizzato tra i segmenti dello SKU padre e delle varianti statiche. Questo carattere non potrà essere riutilizzato come separatore nelle varianti dinamiche.',
  add_segment: 'Aggiungi Segmento',
  segment_configuration: 'Configurazione del segmento dello SKU',
  segment_has_list: "Segmento con lista",
  segment_name: 'Nome segmento',
  segment_length: 'N° max caratteri',
  segment_skip_if_single: "Salta se unico elemento",
  segment_tooltip_drag: 'Trascina per riordinare i segmenti',
  segment_tooltip_delete: 'Elimina segmento',
  segment_tooltip_position: 'Posizione segmento',
  preview_father: 'Anteprima SKU - padre',
  preview_full: 'Anteprima SKU completo',
  preview_father_length: 'Il tuo SKU padre è lungo {length} caratteri.',
  preview_father_warning: 'Lo SKU padre supera i {max} caratteri disponibili. Nessun carattere disponibile per le varianti.',
  preview_father_remaining: 'Ti restano {remaining} caratteri su {max} da utilizzare per le varianti.',
  preview_full_warning: 'La lunghezza complessiva dello SKU (padre + varianti) supera il limite di {max} caratteri.',
  edit_structure: 'Modifica Struttura',
  save_structure: 'Salva Struttura',
  separator: {
    dash: 'Trattino',
    slash: 'Barra',
    pipe: 'Pipe',
    dot: 'Punto',
    underscore: 'Trattino basso'
  },

  // SkuStaticVariant
  label_static: 'Configurazione struttura SKU - Varianti Statiche',
  static_separator_title: 'Separatore',
  static_separator_description: 'Il separatore è lo stesso definito per lo SKU Padre e non è modificabile in questa sezione.',
  preview_static: 'Anteprima SKU - varianti statiche',
  preview_static_length: 'Le varianti statiche dello SKU sono lunghe {length} caratteri.',
  preview_static_warning: 'Le varianti statiche dello SKU superano i {max} caratteri disponibili. Nessun carattere disponibile per padre e varianti dinamiche.',
  preview_static_remaining: 'Ti restano {remaining} caratteri su {max} da utilizzare per il padre e le varianti dinamiche.',

  // SkuDynamicVariant
  label_dynamic: 'Configurazione struttura SKU - Varianti Dinamiche',
  dynamic_separator_title: 'Separatore',
  dynamic_separator_description: 'Il separatore deve essere definito per ogni singolo segmento. Non potrà essere quello scelto in configurazione SKU padre.',
  preview_dynamic: 'Anteprima SKU - varianti dinamiche',
  preview_dynamic_length: 'Le varianti dinamiche dello SKU sono lunghe {length} caratteri.',
  preview_dynamic_warning: 'Le varianti dinamiche dello SKU superano i {max} caratteri disponibili. Nessun carattere disponibile per padre e varianti statiche.',
  preview_dynamic_remaining: 'Ti restano {remaining} caratteri su {max} da utilizzare per il padre e le varianti statiche.',
  preview_dynamic_note: '*Il conteggio è indicativo: le varianti dinamiche possono essere combinate in più modi (combinabili o non combinabili) e non tutte potrebbero essere state selezionate come incluse nella preview dello SKU.',
  segment_preview_label: 'Anteprima segmento:',
  toggle_preview_on: 'Mostra nell\'anteprima',
  toggle_preview_off: 'Non visibile nell\'anteprima',
  toggle_preview_on_icon: 'pi pi-eye',
  toggle_preview_off_icon: 'pi pi-eye-slash',
  combinable_label: 'Combinabile',

  // Generazione SKU
  generation: {
    father: 'Padre',
    static_variant: 'Varianti Statiche',
    dynamic_variant: 'Varianti Dinamiche',

    step1_title: 'Step 1: Selezione segmenti',
    step2_title: 'Step 2: Preview SKU',
    step3_title: 'Step 3: Conferma e salvataggio',

    uom: 'Unità di misura',
    commodity_category: 'Categoria merceologica',
    homogeneous_category: 'Categoria omogenea',
    item_type: 'Tipo articolo',
    select_prompt: 'Seleziona',
    placeholder_input: 'Scrivere il valore (max {max} caratteri)',
    preview_button: 'Visualizza preview SKU',

    // Conferma generazione SKU
    confirmation: {
      title: 'Conferma generazione SKU',
      text: 'Sei sicuro di voler procedere con la generazione degli SKU? I valori configurati verranno salvati definitivamente.',
      summary: {
        products: 'SKU da generare',
        uom: 'U.M.',
        commodity_category: 'Categoria merceologica',
        homogeneous_category: 'Categoria omogenea',
        item_type: 'Tipo articolo'
      },
      buttons: {
        save: 'Salva SKU',
        saving: 'Salvataggio...',
        back: 'Indietro'
      }
    },

    description: 'Descrizione',
      price: 'Prezzo',
      back: 'Indietro',
      next: 'Avanti',
      preview: {
        empty: 'Nessuno SKU da visualizzare. Torna indietro e genera almeno una combinazione.'
      },

    validation: {
      title: "Errore di validazione",
      required: "Campo obbligatorio mancante",
      maxlength: "Valore troppo lungo",
      noFather: "Almeno un segmento padre deve essere selezionato",
      uomRequired: "Seleziona un'unità di misura"
    },
  }
},


};