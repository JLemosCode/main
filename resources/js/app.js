import Alpine from 'alpinejs';
import { registerStores } from './site/stores';
import { initScene } from './site/scene';
import { initFullpage } from './site/fullpage';
import { initEffects } from './site/effects';
import { initWebMcp } from './site/webmcp';
import { registerAmbient, initAmbientScene } from './site/ambient';

window.Alpine = Alpine;

if (window.__PANEL__) {
    registerStores(Alpine, window.__PANEL__, window.__ROUTES__);
    registerAmbient(Alpine, window.__ROUTES__);
}

Alpine.start();

// Cada parte é isolada: se uma falhar (ex.: API experimental do navegador), as outras continuam.
const safe = (fn) => { try { fn(); } catch (e) { console.error('[init]', e); } };

if (document.getElementById('stage')) {
    safe(initScene);
    safe(initAmbientScene);
    safe(initFullpage);
    safe(initEffects);
}

// WebMCP por último e fora do caminho crítico da página.
(window.requestIdleCallback || ((f) => setTimeout(f, 800)))(() => safe(initWebMcp));
