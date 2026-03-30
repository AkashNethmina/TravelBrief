import { createRouter, createWebHistory } from "vue-router"
import DefaultLayout from "./Layouts/DefaultLayout.vue";
import Signup from "./pages/Auth/Signup.vue";
import Login from "./pages/Auth/Login.vue";
import Home from "./pages/Home.vue";
import ForgotPassword from "./pages/Auth/ForgotPassword.vue";
import ResetPassword from "./pages/Auth/ResetPassword.vue";
import VerifyEmail from "./pages/Auth/VerifyEmail.vue";
import ConfirmPassword from "./pages/Auth/ConfirmPassword.vue";
import Dashboard from "./pages/User/Dashboard.vue";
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
        name: 'Dashboard',
        component: Dashboard,
        meta: { requiresAuth: true }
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

// Navigation guard — runs after auth store is hydrated
router.beforeEach((to, from, next) => {
    // Dynamically import to avoid circular dependency
    import('./stores/auth').then(({ useAuthStore }) => {
        const authStore = useAuthStore()

        // Wait for initial fetch to ensure user state is accurate
        if (to.meta.requiresGuest && authStore.isAuthenticated) {
            return next({ name: 'Dashboard' })
        }

        if (to.meta.requiresAuth && !authStore.isAuthenticated) {
            return next({ name: 'Login' })
        }

        next()
    })
})

export default router;