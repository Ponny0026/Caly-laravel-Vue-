import { nextTick } from "vue";
import { useLoadingStore } from "../stores/loadingStore";
import {
  loadingExclusions,
  loadingClassExclusions,
  loadingClassActivations
} from "../stores/excludeLoading";

export function setupPageNavigatorInterceptor() {
  const loadingStore = useLoadingStore();

  // Costruzione dinamica del selettore
  const activationSelector = ['a', ...loadingClassActivations.map(cls => '.' + cls)].join(', ');

  document.addEventListener("click", (event) => {
    const el = event.target.closest(activationSelector);
    if (!el) return;

    const href = el.getAttribute("href") || "";
    const tag = el.tagName.toLowerCase();

    const shouldSkipURL = loadingExclusions.some((ex) => href.includes(ex));
    const hasExcludedClass = loadingClassExclusions.some((cls) =>
      el.classList.contains(cls)
    );
    const hasActivationClass = loadingClassActivations.some((cls) =>
      el.classList.contains(cls)
    );

    if ((tag === 'a' && href && !shouldSkipURL && !hasExcludedClass) || hasActivationClass) {
      
      // Salvo in sessione lo stato del body in modo che non venga perso il loader
      sessionStorage.setItem("pageTransitionActive", "1");
      document.body.classList.add("page-transition");

      
      loadingStore.startLoading();

      // imposto una classe nel body in modo da poter attivare l'animazione mentre sta caricando la pagina

    }
  });

window.addEventListener("pageshow", () => {
  // Dopo un ritorno indietro nel browser, forza la chiusura del loader
  requestAnimationFrame(() => {
    setTimeout(() => {
      const loadingStore = useLoadingStore();

      // Rimozione forzata del loader
      loadingStore.stopLoading();
      document.body.classList.remove("page-transition");
    }, 300); // eventualmente puoi aumentare se necessario
  });
});

}
