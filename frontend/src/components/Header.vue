<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { RouterLink } from 'vue-router';
import ApplicationLogo from './ApplicationLogo.vue';
import { useAuthStore } from '@/stores/auth';

const authStore = useAuthStore()

const isScrolled = ref(false);
const isMobileMenuOpen = ref(false);

const handleScroll = () => {
    isScrolled.value = window.scrollY > 20;
};

onMounted(() => {
    window.addEventListener('scroll', handleScroll);
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
});
</script>

<template>
    <header 
        :class="[
            'fixed w-full top-0 z-50 transition-all duration-300',
            isScrolled ? 'bg-white/90 backdrop-blur-md shadow-sm py-3' : 'bg-transparent py-5'
        ]"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center">
               <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <RouterLink to="/" class="flex items-center gap-2 group">
                        <ApplicationLogo class="block h-9 w-auto fill-current transition-transform duration-300 group-hover:scale-110" :class="isScrolled ? 'text-secondary' : 'text-white'" />
                       
                    </RouterLink>
                </div>

                <!-- Desktop Navigation -->
                <nav class="hidden md:flex space-x-8 items-center">
                    <RouterLink to="/" class="text-sm font-medium transition-colors hover:text-primary" :class="isScrolled ? 'text-slate-700' : 'text-white hover:text-primary drop-shadow-sm'">Home</RouterLink>
                    <RouterLink to="/destinations" class="text-sm font-medium transition-colors hover:text-primary" :class="isScrolled ? 'text-slate-700' : 'text-white hover:text-primary drop-shadow-sm'">Destinations</RouterLink>
                    <RouterLink to="/travel-map" class="text-sm font-medium transition-colors hover:text-primary" :class="isScrolled ? 'text-slate-700' : 'text-white hover:text-primary drop-shadow-sm'">Travel Map</RouterLink>

                     <!-- Guest links -->
                    <template v-if="!authStore.isAuthenticated">
                        <RouterLink to="/login" class="text-sm font-medium transition-colors hover:text-primary" :class="isScrolled ? 'text-slate-700' : 'text-white hover:text-primary drop-shadow-sm'">Log in</RouterLink>
                        <RouterLink to="/signup" class="px-5 py-2.5 rounded-full bg-primary text-secondary font-semibold text-sm hover:bg-[#00d652] hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                            Sign Up
                        </RouterLink>
                    </template>

                   <!-- Authenticated links -->
                    <template v-else>
                        <RouterLink :to="authStore.isAdmin ? '/admin/dashboard' : '/user/dashboard'" class="text-sm font-medium transition-colors hover:text-primary" :class="isScrolled ? 'text-slate-700' : 'text-white hover:text-primary drop-shadow-sm'">
                            Dashboard
                        </RouterLink>
                        <span class="text-sm font-medium" :class="isScrolled ? 'text-slate-700' : 'text-white drop-shadow-sm'">
                            {{ authStore.user?.name }}
                        </span>
                        <button @click="authStore.logout()" class="px-5 py-2.5 rounded-full bg-primary text-secondary font-semibold text-sm hover:bg-[#00d652] hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                            Log out
                        </button>
                    </template>
                </nav>

                <!-- Mobile menu button -->
                <div class="flex items-center md:hidden">
                    <button @click="isMobileMenuOpen = !isMobileMenuOpen" class="inline-flex items-center justify-center p-2 rounded-md transition-colors" :class="isScrolled ? 'text-secondary hover:bg-slate-100' : 'text-white hover:bg-white/20'">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{ 'hidden': isMobileMenuOpen, 'inline-flex': !isMobileMenuOpen }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{ 'hidden': !isMobileMenuOpen, 'inline-flex': isMobileMenuOpen }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div :class="{ 'block': isMobileMenuOpen, 'hidden': !isMobileMenuOpen }" class="md:hidden bg-white/95 backdrop-blur-md absolute w-full shadow-lg border-t border-slate-100 transition-all">
            <div class="pt-2 pb-4 space-y-1">
                <RouterLink to="/" class="block pl-3 pr-4 py-3 border-l-4 border-primary text-base font-medium text-secondary bg-primary/10">Home</RouterLink>
                <RouterLink to="/destinations" class="block pl-3 pr-4 py-3 border-l-4 border-transparent text-base font-medium text-slate-600 hover:text-secondary hover:bg-slate-50 hover:border-slate-300 transition-colors">Destinations</RouterLink>
                <RouterLink to="/travel-map" class="block pl-3 pr-4 py-3 border-l-4 border-transparent text-base font-medium text-slate-600 hover:text-secondary hover:bg-slate-50 hover:border-slate-300 transition-colors">Travel Map</RouterLink>

                <!-- Mobile Guest links -->
                <template v-if="!authStore.isAuthenticated">
                    <RouterLink to="/login" class="block pl-3 pr-4 py-3 border-l-4 border-transparent text-base font-medium text-slate-600 hover:text-secondary hover:bg-slate-50 hover:border-slate-300 transition-colors">Log in</RouterLink>
                    <div class="px-4 py-3">
                        <RouterLink to="/signup" class="block w-full text-center px-4 py-3 rounded-full bg-primary text-secondary font-semibold hover:bg-[#00d652] transition-colors">
                            Sign Up
                        </RouterLink>
                    </div>
                </template>

                <!-- Mobile Authenticated links -->
                <template v-else>
                    <RouterLink :to="authStore.isAdmin ? '/admin/dashboard' : '/user/dashboard'" class="block pl-3 pr-4 py-3 border-l-4 border-transparent text-base font-medium text-slate-600 hover:text-secondary hover:bg-slate-50 hover:border-slate-300 transition-colors">
                        Dashboard
                    </RouterLink>
                    <div class="pl-3 pr-4 py-3 border-l-4 border-transparent text-base font-medium text-slate-600">
                        {{ authStore.user?.name }}
                    </div>
                    <div class="px-4 py-3">
                        <button @click="authStore.logout()" class="block w-full text-center px-4 py-3 rounded-full bg-primary text-secondary font-semibold hover:bg-[#00d652] transition-colors">
                            Log out
                        </button>
                    </div>
                </template>
            </div>
        </div>
    </header>
</template>
