// Chiamate backand escludere
export const loadingExclusions = [
  // === Esclusione chiamate AXIOS ===
  '/caly/ping',
  '/user/modules-permissions',
  // '/api/status',
  // === Esclusione chiamate jQuery AJAX === 
  // === Da veririficare l'uso del percorso di questo tipo asyncPath + "con... ===

];

// eventuali classi da ESCLUDERE
export const loadingClassExclusions = [
  'no-loader',
  // 'skip-loader',// Non in uso
  // 'silent-link', // Non in uso
  // 'flex-grow', // Non in uso
];

// Classi che ATTIVERANNO il loader
export const loadingClassActivations = [
  'caly300Loader',
]