import './bootstrap';
import { createApp } from 'vue';
import './echo';
import TaskComponent from './components/TaskComponent.vue';

createApp({})
    .component('TaskComponent', TaskComponent)
    .mount('#app')