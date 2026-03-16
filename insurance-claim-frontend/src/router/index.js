import { createRouter, createWebHistory } from 'vue-router'

import Login from '../views/Login.vue'
import Dashboard from '../views/Dashboard.vue'
import ApprovalList from '@/views/approval/ApprovalList.vue'
import SubmitClaim from '@/views/claims/SubmitClaim.vue'
import MyClaims from '@/views/claims/MyClaims.vue'
import VerificationList from '@/views/verification/VerificationList.vue'
import ClaimDetail from '@/views/claims/ClaimDetail.vue'
import VerifDetail from '@/views/verification/VerifDetail.vue'
import ApproveDetail from '@/views/approval/ApproveDetail.vue'
ClaimDetail


const routes = [

{
path: "/login",
component: Login
},

{
path: "/",
component: Dashboard,
meta: { requiresAuth: true }
},

{ path: "/submit-claim", component: SubmitClaim },
{ path: "/my-claims", component: MyClaims },
{ path: "/claims/:id", component: ClaimDetail },
{ path: "/claims-verif/:id", component: VerifDetail },
{ path: "/claims-approve/:id", component: ApproveDetail },
{ path: "/verification", component: VerificationList },
{ path: "/approval", component: ApprovalList },

]

const router = createRouter({
history: createWebHistory(),
routes
})

router.beforeEach((to, from, next) => {

const token = localStorage.getItem("token")

if (to.meta.requiresAuth && !token) {

next("/login")

} else {

next()

}

})

export default router