import { createRouter, createWebHistory } from 'vue-router'

import Login from '../pages/Login.vue'
import Claims from '../pages/Claims.vue'

const routes = [

{
path: '/',
component: Login
},

{
path: '/claims',
component: Claims
}

]

const router = createRouter({
history: createWebHistory(),
routes
})

export default router