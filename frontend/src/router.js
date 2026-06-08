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
import { useSeo } from "./composables/useSeo";

const routes = [
    {
        path: "/",
        component: DefaultLayout,
        children: [
            {
                path: '/', name: 'Home', component: Home,
                meta: {
                    seo: {
                        title: 'Hatharaliyadda Day-Trip Planner',
                        description: 'Discover the best attractions, waterfalls, temples, and wildlife within 25 km of Hatharaliyadda, Central Province, Sri Lanka. Plan your perfect day trip with TravelBrief.',
                    }
                }
            },
            {
                path: '/destinations', name: 'Destinations', component: Destinations,
                meta: {
                    seo: {
                        title: 'Destinations',
                        description: 'Browse all curated attractions near Hatharaliyadda — nature hikes, wildlife sanctuaries, historical forts, religious centres, tea factories, and more.',
                    }
                }
            },
            {
                path: '/destinations/:slug', name: 'DestinationDetail', component: DestinationDetail,
                meta: {
                    // Dynamic SEO is applied inside DestinationDetail.vue after the API response.
                    // This fallback is shown while the page is loading.
                    seo: {
                        title: 'Destination',
                        description: 'Explore this curated attraction near Hatharaliyadda, Sri Lanka — opening times, entry fees, travel tips, and more.',
                    }
                }
            },
            {
                path: '/plan-my-day', name: 'ItineraryBuilder', component: ItineraryBuilder,
                meta: {
                    seo: {
                        title: 'AI Day Planner',
                        description: 'Pick your favourite spots and let our AI craft a personalised one-day itinerary for Hatharaliyadda — optimised for opening times, travel distances, and your preferences.',
                    }
                }
            },
            {
                path: '/travel-map', name: 'Map', component: Map,
                meta: {
                    seo: {
                        title: 'Travel Map',
                        description: 'Interactive map of all attractions, hospitals, railway stations, bus stands, and fuel stations within 25 km of Hatharaliyadda, Central Province, Sri Lanka.',
                    }
                }
            },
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
        meta: { requiresAuth: true, requiresVerified: true, seo: { title: 'My Dashboard' } }
    },
    {
        path: '/user/itineraries',
        name: 'UserItineraries',
        component: UserItineraries,
        meta: { requiresAuth: true, requiresVerified: true, seo: { title: 'My Itineraries' } }
    },
    {
        path: '/admin/dashboard',
        name: 'AdminDashboard',
        component: AdminDashboard,
        meta: { requiresAuth: true, requiresVerified: true, requiresAdmin: true, seo: { title: 'Admin Dashboard' } }
    },
    {
        path: '/admin/categories',
        name: 'AdminCategories',
        component: AdminCategories,
        meta: { requiresAuth: true, requiresVerified: true, requiresAdmin: true, seo: { title: 'Manage Categories' } }
    },
    {
        path: '/admin/places',
        name: 'AdminPlaces',
        component: AdminPlaces,
        meta: { requiresAuth: true, requiresVerified: true, requiresAdmin: true, seo: { title: 'Manage Places' } }
    },
    {
        path: '/admin/users',
        name: 'AdminUsers',
        component: AdminUsers,
        meta: { requiresAuth: true, requiresVerified: true, requiresAdmin: true, seo: { title: 'Manage Users' } }
    },
    {
        path: '/admin/itineraries',
        name: 'AdminItineraries',
        component: AdminItineraries,
        meta: { requiresAuth: true, requiresVerified: true, requiresAdmin: true, seo: { title: 'Manage Itineraries' } }
    },
    {
        path: '/login',
        name: 'Login',
        component: Login,
        meta: {
            requiresGuest: true,
            seo: { title: 'Sign In', description: 'Sign in to your TravelBrief account to save and manage your Hatharaliyadda day-trip itineraries.' }
        }
    },
    {
        path: '/signup',
        name: 'Signup',
        component: Signup,
        meta: {
            requiresGuest: true,
            seo: { title: 'Create Account', description: 'Create a free TravelBrief account and start planning your perfect day trip around Hatharaliyadda.' }
        }
    },
    {
        path: '/forgot-password',
        name: 'ForgotPassword',
        component: ForgotPassword,
        meta: { requiresGuest: true, seo: { title: 'Forgot Password' } }
    },
    {
        path: '/reset-password',
        name: 'ResetPassword',
        component: ResetPassword,
        meta: { requiresGuest: true, seo: { title: 'Reset Password' } }
    },
    {
        path: '/verify-email',
        name: 'VerifyEmail',
        component: VerifyEmail,
        meta: { seo: { title: 'Verify Your Email' } }
    },
    {
        path: '/confirm-password',
        name: 'ConfirmPassword',
        component: ConfirmPassword,
        meta: { seo: { title: 'Confirm Password' } }
    },
    {
        path: '/:pathMatch(.*)*',
        name: 'NotFound',
        component: NotFound,
        meta: { seo: { title: 'Page Not Found', description: 'The page you are looking for does not exist.' } }
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes
})

// ── Apply SEO meta on every navigation ───────────────────────────────────────
// DestinationDetail overrides this with real place data after its API call.
router.afterEach((to) => {
    const seo = to.meta?.seo ?? {}
    useSeo({
        title:       seo.title       ?? '',
        description: seo.description ?? '',
    })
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