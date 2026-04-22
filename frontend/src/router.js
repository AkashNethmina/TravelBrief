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
import UserItineraries from "./pages/User/Itineraries.vue";
import AdminDashboard from "./pages/Admin/Dashboard.vue";
import AdminCategories from "./pages/Admin/Categories.vue";
import AdminPlaces from "./pages/Admin/Places.vue";
import AdminUsers from "./pages/Admin/Users.vue";
import AdminItineraries from "./pages/Admin/Itineraries.vue";
import Destinations from "./pages/Destinations.vue";
import DestinationDetail from "./pages/DestinationDetail.vue";
import ItineraryBuilder from "./pages/ItineraryBuilder.vue";
import NotFound from "./pages/NotFound.vue";
import Map from "./pages/Map.vue";

const routes = [
    {
        path: "/",
        component: DefaultLayout,
        children: [
            { path: '/', name: 'Home', component: Home },
            { path: '/destinations', name: 'Destinations', component: Destinations },
            { path: '/destinations/:slug', name: 'DestinationDetail', component: DestinationDetail },
            { path: '/plan-my-day', name: 'ItineraryBuilder', component: ItineraryBuilder },
            { path: '/travel-map', name: 'Map', component: Map }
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
        meta: { requiresAuth: true, requiresVerified: true }
    },
    {
        path: '/user/itineraries',
        name: 'UserItineraries',
        component: UserItineraries,
        meta: { requiresAuth: true, requiresVerified: true }
    },
    {
        path: '/admin/dashboard',
        name: 'AdminDashboard',
        component: AdminDashboard,
        meta: { requiresAuth: true, requiresVerified: true, requiresAdmin: true }
    },
    {
        path: '/admin/categories',
        name: 'AdminCategories',
        component: AdminCategories,
        meta: { requiresAuth: true, requiresVerified: true, requiresAdmin: true }
    },
    {
        path: '/admin/places',
        name: 'AdminPlaces',
        component: AdminPlaces,
        meta: { requiresAuth: true, requiresVerified: true, requiresAdmin: true }
    },
    {
        path: '/admin/users',
        name: 'AdminUsers',
        component: AdminUsers,
        meta: { requiresAuth: true, requiresVerified: true, requiresAdmin: true }
    },
    {
        path: '/admin/itineraries',
        name: 'AdminItineraries',
        component: AdminItineraries,
        meta: { requiresAuth: true, requiresVerified: true, requiresAdmin: true }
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
            if (!authStore.isVerified) return next({ name: 'VerifyEmail' })
            return next({ name: authStore.isAdmin ? 'AdminDashboard' : 'UserDashboard' })
        }

        if (to.meta.requiresAuth && !authStore.isAuthenticated) {
            return next({ name: 'Login' })
        }

        if (to.meta.requiresVerified && authStore.isAuthenticated && !authStore.isVerified) {
            return next({ name: 'VerifyEmail' })
        }

        if (to.meta.requiresAdmin && !authStore.isAdmin) {
            return next({ name: 'UserDashboard' })
        }

        next()
    })
})

export default router;