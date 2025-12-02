
import { createApp } from "vue";

// Import Pinia serve per monitorare le attività come chiamate Axios, Ajax, stato dell'applicazione, cambio pagina. In questo modo verrà reso visibile in tutta l'applicazione il loader.
import { createPinia } from 'pinia';


// PrimeIcons e PrimeFLex
import 'primeicons/primeicons.css';
import 'primeflex/primeflex.css';

// Css globale di test
import '../css/global.css'; 

// import Axios
import axios from 'axios';

// Logica per intercettare:: chiamate Ajax Axios e navitazione tra pagine
import { setupjQueryInterceptor } from './src/stores/ajaxInterceptor';
import { setupAxiosInterceptor } from "./src/stores/axiosInterceptor";
import { setupPageNavigatorInterceptor } from './src/stores/pageNavigatorInterceptor';

// Parte grafica del loader
import GlobalLoader from './Components/GlobalLoader.vue';
// Traduzioni
import i18n from './i18n';

// Componenti
import Crm from "./Modules/Crm/Crm.vue";
import Topbar from './Components/Topbar.vue';
import AtikOre from "./Modules/Risorse/AtikOre.vue";
import Connector from "./Modules/Connector/Connector.vue";
import MyProfile from './Users/MyProfile.vue';
import Dashboard from "./Components/Dashboard.vue";
import PasswordForm from './Components/PasswordForm.vue';
import userManagement from './userManagement/userManagement.vue';
import ManagementControl from "./Components/ManagementControl/ManagementControlApp.vue";



//Datatable
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Tag from 'primevue/tag';
import InputText from 'primevue/inputtext';
import Textarea from 'primevue/textarea';
import Checkbox from 'primevue/checkbox';
import ProgressBar from 'primevue/progressbar';
import MultiSelect from 'primevue/multiselect';
import InputNumber from 'primevue/inputnumber';
import Slider from 'primevue/slider';
import Dropdown from 'primevue/dropdown'; 
import Select from 'primevue/select';
import IconField from 'primevue/iconfield';
import InputIcon from 'primevue/inputicon';  
import FloatLabel from 'primevue/floatlabel';

// Primevue
import PrimeVue from 'primevue/config';
import Aura from '@primevue/themes/aura';

// Componenti Primevue
import Accordion from 'primevue/accordion';
import AccordionContent from 'primevue/accordioncontent';
import AccordionHeader from 'primevue/accordionheader';
import AccordionPanel from 'primevue/accordionpanel';
import { AutoComplete } from 'primevue';
import Badge from 'primevue/badge';
import Button from 'primevue/button';
import Card from 'primevue/card';
import ConfirmDialog from 'primevue/confirmdialog';
import ConfirmationService from 'primevue/confirmationservice';
import Drawer from 'primevue/drawer';
import Menu from 'primevue/menu';
import Toast from 'primevue/toast';
import ToastService from 'primevue/toastservice';
import Tooltip from 'primevue/tooltip';
import ToggleSwitch from 'primevue/toggleswitch';
import Divider from 'primevue/divider' // fa la line tipo tag <hr>
import { Form, FormField } from '@primevue/forms';
import Password from 'primevue/password';
import RadioButton from 'primevue/radiobutton';
import RadioButtonGroup from 'primevue/radiobuttongroup';
import Stepper from 'primevue/stepper';
import StepList from 'primevue/steplist';
import StepPanels from 'primevue/steppanels';
import StepItem from 'primevue/stepitem';
import Step from 'primevue/step';
import StepPanel from 'primevue/steppanel';
import ToggleButton from 'primevue/togglebutton';
import Tabs from 'primevue/tabs';
import TabList from 'primevue/tablist';
import Tab from 'primevue/tab';
import TabPanels from 'primevue/tabpanels';
import TabPanel from 'primevue/tabpanel';
import OverlayBadge from 'primevue/overlaybadge';

import { watch } from 'vue';

import Message from 'primevue/message';
// import PasswordForm from './Components/PasswordForm.vue';

// funziona per gli import globali tranne Navbar e Footer
const app = createApp({});

const pinia = createPinia();
app.use(pinia); // Pinia per lo stato globale dell'applicazione

const loaderContainer = document.getElementById('vue-global-loader')
if (loaderContainer) {
  const loaderApp = createApp(GlobalLoader)
  loaderApp.use(createPinia()) // assicurati che anche qui usi Pinia
  loaderApp.mount(loaderContainer)
}

setupAxiosInterceptor();         // Chiamo la funzione per intercettare le chiamate Axios
setupjQueryInterceptor();        // Chiamo la funzione per intercettare le chiamate Ajax con jQuery
setupPageNavigatorInterceptor(); // Chiamo la funzione per intercettare le chiamate di navigazione tra pagine


console.log( ManagementControl );

// Componente globale per il loader
app.component('GlobalLoader', GlobalLoader);

app.component("Crm", Crm);
app.component("AtikOre", AtikOre);
app.component("Connector", Connector);
app.component("management-control", ManagementControl);
app.component("PasswordForm", PasswordForm);
app.component("test-component", Dashboard);
app.component("userManagement", userManagement);
app.component("topbar-component", Topbar);
app.component("myprofile-component", MyProfile);

app.component('Accordion', Accordion),
app.component('AccordionContent', AccordionContent),
app.component('AccordionHeader', AccordionHeader),
app.component('AccordionPanel', AccordionPanel),
app.component('Badge', Badge),
app.component('Card', Card);
app.component('ConfirmDialog', ConfirmDialog);
app.component('Divider', Divider)
app.component('Drawer', Drawer);
app.component('Form', Form);
app.component('FormField', FormField);
app.component('FloatLabel', FloatLabel);
app.component('Menu', Menu);
app.component('Message', Message);
app.component('Password', Password);
app.component('RadioButton', RadioButton);
app.component('RadioButtonGroup',RadioButtonGroup);
app.component('Stepper', Stepper);
app.component('StepList', StepList);
app.component('StepPanels', StepPanels);
app.component('StepItem', StepItem);
app.component('Step', Step);
app.component('StepPanel', StepPanel);
app.component('Toast', Toast);
app.directive('tooltip', Tooltip);
app.component('Tab', Tab);
app.component('TabList', TabList);
app.component('TabPanel', TabPanel);
app.component('TabPanels', TabPanels);
app.component('Tabs', Tabs);
app.component('ToggleButton', ToggleButton);
app.component('ToggleSwitch', ToggleSwitch);


// Componenti datatable
app.component('DataTable', DataTable);
app.component('Column', Column);
app.component('Tag', Tag);
app.component('InputText', InputText);
app.component('Textarea', Textarea);
app.component('Button', Button);
app.component('Checkbox', Checkbox);
app.component('ProgressBar', ProgressBar);
app.component('MultiSelect', MultiSelect);
app.component('InputNumber', InputNumber);
app.component('Slider', Slider);
app.component('Dropdown', Dropdown);
app.component('Select', Select);
app.component('IconField', IconField);
app.component('InputIcon', InputIcon);


app.use(ToastService);
app.use(ConfirmationService);


app.use(i18n); // Cambio lingue

app.use(PrimeVue, {
  locale: i18n.global.getLocaleMessage(i18n.global.locale.value).datatableLocaleFilter,
  // Specifica le opzioni di configurazione qui
  theme: {
    preset: Aura,
    options: {
        lightModeSelector: '.my-app-light',
        darkModeSelector: '.my-app-dark',
    }
  }
});

app.config.globalProperties.$axios = axios; // questo fa si che che axios sia disponibile in tutta la app tranne in navbar e footer

app.mount("#app");

// Fa in modo di vedere i cambiamenti di lingua nella pagina in modo da poter aggiornare anche i filtri del datatable
watch(i18n.global.locale, (newLocale) => {
  app._context.config.globalProperties.$primevue.config.locale =
    i18n.global.getLocaleMessage(newLocale).datatableLocaleFilter;
});



// Mount separato per topbar (se presente) Funzionante solo per gli import nella navbar
const topbarElement = document.getElementById('topbar');
if (topbarElement) {
  const topbarApp = createApp(Topbar);
  topbarApp.component('Button', Button);
  topbarApp.component('Drawer', Drawer);
  topbarApp.component('Menu', Menu);
  topbarApp.component('Toast', Toast);
  topbarApp.directive('tooltip', Tooltip);
  topbarApp.use(ToastService);


  topbarApp.use(i18n); //Cambio lingue
  topbarApp.use(PrimeVue, {
    theme: {
      preset: Aura,
      options: {
        lightModeSelector: '.my-app-light',
        darkModeSelector: '.my-app-dark',
      }
    }
  });
  topbarApp.mount('#topbar');
}