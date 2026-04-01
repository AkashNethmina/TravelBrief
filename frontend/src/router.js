import { createRouter, createWebHistory } from "vue-router"
import DefaultLayout from "./Layouts/DefaultLayout.vue";
import Signup from "./pages/Auth/Signup.vue";
import Login from "./pages/Auth/Login.vue";
import Home from "./pages/Home.vue";
import ForgotPassword from "./pages/Auth/ForgotPassword.vue";
import ResetPassword from "./pages/Auth/ResetPassword.vue";
import VerifyEmail from "./pages/Auth/VerifyEmail.vue";
import ConfirmPassword from "./pages/Auth/ConfirmPassword.vue";
import UserDashboard from "./pages/User/Dashboard.vue";
import AdminDashboard from "./pages/Admin/Dashboard.vue";
import NotFound from "./pages/NotFound.vue";

const routes = [
    {
        path: "/",
        component: DefaultLayout,
        children: [
            { path: '/', name: 'Home', component: Home },
        ]
    },
    {
        path: '/dashboard',
        redirect: () => '/user/dashboard',
    },
    {
        path: '/user/dashboard',
        name: 'UserDashboard',
        component: UserDashboard,
        meta: { requiresAuth: true }
    },
    {
        path: '/admin/dashboard',
        name: 'AdminDashboard',
        component: AdminDashboard,
        meta: { requiresAuth: true, requiresAdmin: true }
    },
    {
        path: '/login',
        name: 'Login',
        component: Login,
        meta: { requiresGuest: true }
    },
    {
        path: '/signup',
        name: 'Signup',
        component: Signup,
        meta: { requiresGuest: true }
    },
    {
        path: '/forgot-password',
        name: 'ForgotPassword',
        component: ForgotPassword,
        meta: { requiresGuest: true }
    },
    {
        path: '/reset-password',
        name: 'ResetPassword',
        component: ResetPassword,
        meta: { requiresGuest: true }
    },
    {
        path: '/verify-email',
        name: 'VerifyEmail',
        component: VerifyEmail,
    },
    {
        path: '/confirm-password',
        name: 'ConfirmPassword',
        component: ConfirmPassword,
    },
    {
        path: '/:pathMatch(.*)*',
        name: 'NotFound',
        component: NotFound
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes
})


router.beforeEach((to, from, next) => {
    import('./stores/auth').then(({ useAuthStore }) => {
        const authStore = useAuthStore()

        if (to.meta.requiresGuest && authStore.isAuthenticated) {

            return next({ name: authStore.isAdmin ? 'AdminDashboard' : 'UserDashboard' })
        }

        if (to.meta.requiresAuth && !authStore.isAuthenticated) {
            return next({ name: 'Login' })
        }

        if (to.meta.requiresAdmin && !authStore.isAdmin) {
            return next({ name: 'UserDashboard' })
        }

        next()
    })
})

export default router;