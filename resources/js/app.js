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
initWebMcp();

if (document.getElementById('stage')) {
    initScene();
    initAmbientScene();
    initFullpage();
    initEffects();
}
