<script setup>
import { RouterLink } from 'vue-router';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import PrimaryButton from '@/components/PrimaryButton.vue';
import SecondaryButton from '@/components/SecondaryButton.vue';
</script>

<template>
    <GuestLayout>
        <main class="grid min-h-[calc(100vh-80px)] place-items-center bg-slate-50 px-6 py-24 sm:py-32 lg:px-8 relative overflow-hidden">
            <!-- Decorative Background Elements -->
            <div class="absolute top-0 right-0 -translate-y-12 translate-x-1/3 blur-3xl opacity-20 pointer-events-none">
                <div class="aspect-[1097/845] w-[68.5625rem] bg-gradient-to-tr from-primary to-[#00d652] opacity-40"></div>
            </div>
            
            <div class="text-center relative z-10 max-w-2xl mx-auto">
                <div class="mb-8 flex justify-center">
                    <div class="bg-primary/20 text-primary p-6 rounded-full shadow-lg border border-primary/20">
                        <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                
                <p class="text-lg font-bold text-primary uppercase tracking-widest">404 Error</p>
                <h1 class="mt-4 text-5xl font-extrabold tracking-tight text-secondary sm:text-6xl">Lost your way?</h1>
                <p class="mt-6 text-lg leading-8 text-slate-600">
                    It looks like you've ventured off the map. Don't worry, even the most experienced travelers take a wrong turn sometimes.
                </p>
                
                <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
                    <RouterLink to="/">
                        <PrimaryButton class="w-full sm:w-auto">
                            Back to Civilization (Home)
                        </PrimaryButton>
                    </RouterLink>
                    <a href="#support" class="inline-flex items-center text-secondary font-semibold hover:text-primary transition-colors py-3 px-6">
                        Contact Support <span aria-hidden="true" class="ml-2">&rarr;</span>
                    </a>
                </div>
            </div>
        </main>
    </GuestLayout>
</template>