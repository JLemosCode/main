import Alpine from 'alpinejs';
import { registerStores } from './site/stores';
import { initScene } from './site/scene';
import { initFullpage } from './site/fullpage';
import { initEffects } from './site/effects';

window.Alpine = Alpine;

if (window.__PANEL__) {
    registerStores(Alpine, window.__PANEL__, window.__ROUTES__);
}

Alpine.start();

if (document.getElementById('stage')) {
    initScene();
    initFullpage();
    initEffects();
}
