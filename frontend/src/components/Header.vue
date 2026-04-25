<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { RouterLink } from 'vue-router';
import ApplicationLogo from './ApplicationLogo.vue';
import { useAuthStore } from '@/stores/auth';

const authStore = useAuthStore()

const isScrolled = ref(false);
const isMobileMenuOpen = ref(false);
const isDropdownOpen = ref(false); // Added state for the user dropdown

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
               <div class="flex-shrink-0 flex items-center">
                    <RouterLink to="/" class="flex items-center gap-2 group">
                        <ApplicationLogo class="block h-9 w-auto fill-current transition-transform duration-300 group-hover:scale-110" :class="isScrolled ? 'text-secondary' : 'text-white'" />
                    </RouterLink>
                </div>

                <nav class="hidden md:flex space-x-8 items-center">
                    <RouterLink to="/" class="text-sm font-medium transition-colors hover:text-primary" :class="isScrolled ? 'text-slate-700' : 'text-white hover:text-primary drop-shadow-sm'">Home</RouterLink>
                    <RouterLink to="/destinations" class="text-sm font-medium transition-colors hover:text-primary" :class="isScrolled ? 'text-slate-700' : 'text-white hover:text-primary drop-shadow-sm'">Destinations</RouterLink>
                    <RouterLink to="/travel-map" class="text-sm font-medium transition-colors hover:text-primary" :class="isScrolled ? 'text-slate-700' : 'text-white hover:text-primary drop-shadow-sm'">Travel Map</RouterLink>

                     <template v-if="!authStore.isAuthenticated">
                        <RouterLink to="/login" class="text-sm font-medium transition-colors hover:text-primary" :class="isScrolled ? 'text-slate-700' : 'text-white hover:text-primary drop-shadow-sm'">Log in</RouterLink>
                        <RouterLink to="/signup" class="px-5 py-2.5 rounded-full bg-primary text-secondary font-semibold text-sm hover:bg-[#00d652] hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                            Sign Up
                        </RouterLink>
                    </template>

                   <template v-else>
                        <div class="relative">
                            <button @click="isDropdownOpen = !isDropdownOpen" class="flex items-center gap-2 text-sm font-medium transition-colors focus:outline-none" :class="isScrolled ? 'text-slate-700 hover:text-primary' : 'text-white hover:text-primary drop-shadow-sm'">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                
                                <span>{{ authStore.user?.name }}</span>
                                
                                <svg class="w-4 h-4 transition-transform duration-200" :class="isDropdownOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div v-if="isDropdownOpen" @click="isDropdownOpen = false" class="fixed inset-0 z-40"></div>

                            <div v-show="isDropdownOpen" class="absolute right-0 mt-3 w-48 bg-white rounded-xl shadow-lg py-2 border border-slate-100 z-50 transition-all">
                                <RouterLink :to="authStore.isAdmin ? '/admin/dashboard' : '/user/dashboard'" @click="isDropdownOpen = false" class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-primary transition-colors">
                                    Dashboard
                                </RouterLink>
                                <div class="border-t border-slate-100 my-1"></div>
                                <button @click="authStore.logout(); isDropdownOpen = false" class="block w-full text-left px-4 py-2.5 text-sm font-medium text-red-600 hover:bg-red-50 transition-colors">
                                    Log out
                                </button>
                            </div>
                        </div>
                    </template>
                </nav>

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

        <div :class="{ 'block': isMobileMenuOpen, 'hidden': !isMobileMenuOpen }" class="md:hidden bg-white/95 backdrop-blur-md absolute w-full shadow-lg border-t border-slate-100 transition-all">
            <div class="pt-2 pb-4 space-y-1">
                <RouterLink to="/" class="block pl-3 pr-4 py-3 border-l-4 border-primary text-base font-medium text-secondary bg-primary/10">Home</RouterLink>
                <RouterLink to="/destinations" class="block pl-3 pr-4 py-3 border-l-4 border-transparent text-base font-medium text-slate-600 hover:text-secondary hover:bg-slate-50 hover:border-slate-300 transition-colors">Destinations</RouterLink>
                <RouterLink to="/travel-map" class="block pl-3 pr-4 py-3 border-l-4 border-transparent text-base font-medium text-slate-600 hover:text-secondary hover:bg-slate-50 hover:border-slate-300 transition-colors">Travel Map</RouterLink>

                <template v-if="!authStore.isAuthenticated">
                    <RouterLink to="/login" class="block pl-3 pr-4 py-3 border-l-4 border-transparent text-base font-medium text-slate-600 hover:text-secondary hover:bg-slate-50 hover:border-slate-300 transition-colors">Log in</RouterLink>
                    <div class="px-4 py-3">
                        <RouterLink to="/signup" class="block w-full text-center px-4 py-3 rounded-full bg-primary text-secondary font-semibold hover:bg-[#00d652] transition-colors">
                            Sign Up
                        </RouterLink>
                    </div>
                </template>

                <template v-else>
                    <div class="border-t border-slate-200 mt-2 pt-4 pb-2">
                        <div class="flex items-center px-5 mb-4">
                            <div class="flex-shrink-0">
                                <svg class="h-10 w-10 rounded-full bg-slate-100 text-slate-500 p-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <div class="text-base font-medium text-slate-800">{{ authStore.user?.name }}</div>
                            </div>
                        </div>
                        <div class="space-y-1 px-2">
                            <RouterLink :to="authStore.isAdmin ? '/admin/dashboard' : '/user/dashboard'" @click="isMobileMenuOpen = false" class="block px-3 py-2 rounded-md text-base font-medium text-slate-600 hover:text-secondary hover:bg-slate-50 transition-colors">
                                Dashboard
                            </RouterLink>
                            <button @click="authStore.logout(); isMobileMenuOpen = false" class="block w-full text-left px-3 py-2 rounded-md text-base font-medium text-red-600 hover:bg-red-50 transition-colors">
                                Log out
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </header>
</template>