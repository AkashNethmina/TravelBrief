<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { useAuthStore } from '@/stores/auth';
import { onMounted } from 'vue';

const authStore = useAuthStore()

onMounted(async () => {
    if (!authStore.user) {
        await authStore.fetchUser()
    }
})
</script>

<template>
    <GuestLayout>
        <div class="min-h-[calc(100vh-80px)] bg-slate-50 pt-24 pb-12 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Welcome Section -->
                <div class="mb-8">
                    <h1 class="text-3xl font-extrabold text-secondary tracking-tight">
                        Welcome back, {{ authStore.user?.name || 'Traveler' }}!
                    </h1>
                    <p class="mt-2 text-sm text-slate-600">
                        Here's an overview of your upcoming journeys and saved destinations.
                    </p>
                </div>

                <!-- Dashboard Content Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    
                    <!-- Upcoming Trips Card -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 md:col-span-2 relative overflow-hidden group hover:shadow-md transition-shadow">
                         <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-primary/10 rounded-full blur-2xl group-hover:bg-primary/20 transition-colors"></div>
                        <h2 class="text-xl font-bold text-secondary mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Your Next Adventure
                        </h2>
                        
                        <div class="flex flex-col sm:flex-row items-center gap-6 bg-slate-50 rounded-xl p-4 border border-slate-100">
                            <div class="w-full sm:w-1/3 h-32 rounded-lg overflow-hidden bg-slate-200">
                                <img src="https://images.unsplash.com/photo-1518684079-3c830dcef090?auto=format&fit=crop&q=80&w=800" alt="Dubai" class="w-full h-full object-cover">
                            </div>
                            <div class="w-full sm:w-2/3">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <h3 class="font-bold text-lg text-secondary">Dubai City Tour</h3>
                                        <p class="text-sm text-slate-500">United Arab Emirates</p>
                                    </div>
                                    <span class="px-2.5 py-1 bg-primary/10 text-primary text-xs font-bold rounded-full">In 12 Days</span>
                                </div>
                                <div class="flex items-center gap-4 text-sm text-slate-600 mt-4">
                                    <div class="flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        Oct 15 - Oct 22
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                        2 Travelers
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Stats / Actions -->
                    <div class="space-y-6">
                        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 relative overflow-hidden group hover:shadow-md transition-shadow">
                             <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-20 h-20 bg-secondary/5 rounded-full blur-xl group-hover:bg-secondary/10 transition-colors"></div>
                            <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-4">Travel Stats</h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <div class="text-3xl font-extrabold text-secondary">3</div>
                                    <div class="text-xs font-medium text-slate-500 mt-1">Past Trips</div>
                                </div>
                                <div>
                                    <div class="text-3xl font-extrabold text-secondary">12</div>
                                    <div class="text-xs font-medium text-slate-500 mt-1">Saved Places</div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                            <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-4">Quick Actions</h3>
                            <button class="w-full mb-3 flex items-center justify-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-sm font-bold text-secondary hover:bg-[#00d652] hover:shadow-md transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                Explore Destinations
                            </button>
                             <button class="w-full flex items-center justify-center gap-2 rounded-xl bg-white border-2 border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-600 hover:bg-slate-50 hover:border-slate-300 hover:text-secondary transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                View Saved
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>
