import { modules } from './router/router.ts';

console.log('Modules keys:', Object.keys(modules));
console.log('ExternalApi key:', modules['../views/payfees/ExternalApi/index.vue']);
console.log('ExternalApiType key:', modules['../views/payfees/ExternalApiType/index.vue']);
