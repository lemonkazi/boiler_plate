import { createRouter, createWebHistory } from 'vue-router';

import Home from './pages/Home.vue';
import About from './pages/AboutUs.vue';
import Contact from './pages/ContactUs.vue';
import Projects from './pages/Projects.vue';
import SingleService from './pages/SingleService.vue';

const routes = [
    {
        path: '/',
        name: 'home',
        component: Home,
    },
    {
        path: '/about',
        name: 'about',
        component: About,
    },
    {
        path: '/contact',
        name: 'contact',
        component: Contact,
    },
    {
        path: '/projects',
        name: 'projects',
        component: Projects,
    },
    {
        path: '/services/:id',
        name: 'single-service',
        component: SingleService,
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

export default router;
