/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries.
 */
import './bootstrap';

import { createApp } from 'vue';
import ExampleComponent from './components/ExampleComponent.vue';

/**
 * Mount Vue only on pages that have an #app element, so other pages
 * are not affected.
 */
const el = document.getElementById('app');

if (el) {
    const app = createApp({});
    app.component('example-component', ExampleComponent);
    app.mount(el);
}
