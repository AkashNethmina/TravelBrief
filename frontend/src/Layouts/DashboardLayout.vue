<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { RouterLink, useRoute } from 'vue-router';
import { useAuthStore } from '@/stores/auth';
import IconLogo from '@/components/IconLogo.vue';

const authStore = useAuthStore();
const route = useRoute();

// Desktop: sidebar collapsed/expanded
const sidebarOpen = ref(true);
// Mobile: drawer open/closed
const mobileOpen = ref(false);

// Detect mobile breakpoint
const isMobile = ref(false);
function checkMobile() {
    isMobile.value = window.innerWidth < 1024;
    if (!isMobile.value) mobileOpen.value = false;
}
onMounted(() => {
    checkMobile();
    window.addEventListener('resize', checkMobile);
});
onUnmounted(() => window.removeEventListener('resize', checkMobile));

function toggleSidebar() {
    if (isMobile.value) {
        mobileOpen.value = !mobileOpen.value;
    } else {
        sidebarOpen.value = !sidebarOpen.value;
    }
}

function closeMobile() {
    mobileOpen.value = false;
}

const adminNavItems = [
    {
        name: 'Dashboard',
        to: '/admin/dashboard',
        icon: `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>`
    },
    {
        name: 'Categories',
        to: '/admin/categories',
        icon: `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h10M7 11h4m-7 8l4-4H5a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2h-3l-4 4z"/></svg>`
    },
    {
        name: 'Places',
        to: '/admin/places',
        icon: `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>`
    },
    {
        name: 'Users',
        to: '/admin/users',
        icon: `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>`
    },
    {
        name: 'Itineraries',
        to: '/admin/itineraries',
        icon: `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>`
    },
];

const userNavItems = [
    {
        name: 'Dashboard',
        to: '/user/dashboard',
        icon: `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>`
    },
    {
        name: 'My Itineraries',
        to: '/user/itineraries',
        icon: `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/></svg>`
    },
    {
        name: 'Explore',
        to: '/',
        icon: `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>`
    },
];

const navItems = computed(() => authStore.isAdmin ? adminNavItems : userNavItems);

function isActive(path) {
    return route.path === path;
}
</script>

<template>
    <div class="flex h-screen bg-slate-100 font-sans overflow-hidden">

        <!-- Mobile Backdrop -->
        <Transition name="backdrop">
            <div
                v-if="mobileOpen"
                class="fixed inset-0 bg-black/50 z-30 lg:hidden"
                @click="closeMobile"
            />
        </Transition>

        <!-- Sidebar -->
        <aside
            :class="[
                'flex flex-col flex-shrink-0 z-40 transition-all duration-300 ease-in-out',
                // Mobile: fixed overlay drawer
                'fixed lg:relative inset-y-0 left-0',
                // Mobile open/close
                isMobile
                    ? (mobileOpen ? 'translate-x-0 w-64' : '-translate-x-full w-64')
                    : (sidebarOpen ? 'w-64' : 'w-20'),
            ]"
            style="background: linear-gradient(160deg, #0e1f3b 0%, #132a50 60%, #1a3a6b 100%);"
        >
            <!-- Logo area -->
            <div class="flex items-center gap-3 px-5 py-5 border-b border-white/10">
                <!-- Mobile close button -->
                <button
                    v-if="isMobile"
                    @click="closeMobile"
                    class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/10 transition-colors mr-1 flex-shrink-0"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

                <Transition name="fade">
                    <span v-if="sidebarOpen || isMobile" class="text-white font-bold text-lg tracking-tight truncate">TravelBrief</span>
                </Transition>
            </div>

            <!-- Nav Items -->
            <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
                <RouterLink
                    v-for="item in navItems"
                    :key="item.name"
                    :to="item.to"
                    @click="closeMobile"
                    :class="[
                        'flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 group',
                        isActive(item.to)
                            ? 'bg-[#00ed64]/20 text-[#00ed64] shadow-sm'
                            : 'text-slate-300 hover:bg-white/10 hover:text-white'
                    ]"
                >
                    <span v-html="item.icon" class="flex-shrink-0" :class="isActive(item.to) ? 'text-[#00ed64]' : 'text-slate-400 group-hover:text-white'" />
                    <Transition name="fade">
                        <span v-if="sidebarOpen || isMobile" class="truncate">{{ item.name }}</span>
                    </Transition>
                </RouterLink>
            </nav>

            <!-- User info / logout -->
            <div class="border-t border-white/10 p-3">
                <div :class="['flex items-center gap-3 px-2 py-2 rounded-xl', (sidebarOpen || isMobile) ? 'justify-between' : 'justify-center']">
                    <div v-if="sidebarOpen || isMobile" class="flex items-center gap-3 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-[#00ed64]/20 border border-[#00ed64]/30 flex items-center justify-center flex-shrink-0">
                            <span class="text-[#00ed64] text-xs font-bold">{{ (authStore.user?.name || 'U')[0].toUpperCase() }}</span>
                        </div>
                        <div class="min-w-0">
                            <div class="text-white text-xs font-semibold truncate">{{ authStore.user?.name }}</div>
                            <div class="text-slate-400 text-xs truncate">{{ authStore.isAdmin ? 'Administrator' : 'Traveler' }}</div>
                        </div>
                    </div>
                    <button
                        @click="authStore.logout()"
                        title="Log out"
                        class="p-2 rounded-lg text-slate-400 hover:text-red-400 hover:bg-red-400/10 transition-colors flex-shrink-0"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </div>
            </div>
        </aside>

        <!-- Main content area -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

            <!-- Top bar -->
            <header class="bg-white border-b border-slate-200 flex items-center justify-between px-4 sm:px-6 py-3 flex-shrink-0 shadow-sm">
                <div class="flex items-center gap-3 sm:gap-4">
                    <!-- Hamburger / collapse toggle -->
                    <button
                        @click="toggleSidebar"
                        class="p-2 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors"
                        :aria-label="isMobile ? 'Open menu' : (sidebarOpen ? 'Collapse sidebar' : 'Expand sidebar')"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <slot name="breadcrumb">
                        <h1 class="text-lg font-semibold text-slate-800">Dashboard</h1>
                    </slot>
                </div>

                <div class="flex items-center gap-2 sm:gap-3">
                    <span v-if="authStore.isAdmin" class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 border border-amber-200">
                        Admin
                    </span>
                    <div class="w-8 h-8 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center">
                        <span class="text-slate-600 text-xs font-bold">{{ (authStore.user?.name || 'U')[0].toUpperCase() }}</span>
                    </div>
                </div>
            </header>

            <!-- Page content -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-6 bg-slate-50">
                <slot />
            </main>
        </div>
    </div>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.15s ease;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}

.backdrop-enter-active,
.backdrop-leave-active {
    transition: opacity 0.25s ease;
}
.backdrop-enter-from,
.backdrop-leave-to {
    opacity: 0;
}
</style>
