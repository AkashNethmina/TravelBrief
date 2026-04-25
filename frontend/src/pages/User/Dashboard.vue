<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { useAuthStore } from '@/stores/auth';
import { ref, onMounted } from 'vue';
import axiosClient from '@/axios';
import { RouterLink } from 'vue-router';

const authStore = useAuthStore();

const loading = ref(true);
const stats = ref({ total_itineraries: 0, total_places: 0, ai_generated: 0 });
const itineraries = ref([]);
const error = ref(null);

onMounted(async () => {
    if (!authStore.user) await authStore.fetchUser();
    try {
        const res = await axiosClient.get('/api/user/dashboard');
        stats.value = res.data.stats;
        itineraries.value = res.data.itineraries;
    } catch (e) {
        error.value = 'Could not load dashboard data.';
    } finally {
        loading.value = false;
    }
});

function formatDate(dateStr) {
    if (!dateStr) return '—';
    return new Date(dateStr).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
}
</script>

<template>
    <DashboardLayout>
        <template #breadcrumb>
            <div>
                <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Welcome back</p>
                <h1 class="text-base sm:text-lg font-semibold text-slate-800">{{ authStore.user?.name || 'Traveler' }}</h1>
            </div>
        </template>

        <!-- Loading -->
        <div v-if="loading" class="space-y-4 sm:space-y-6 animate-pulse">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-5">
                <div v-for="i in 3" :key="i" class="h-24 sm:h-28 bg-white rounded-2xl shadow-sm"></div>
            </div>
            <div class="h-56 sm:h-64 bg-white rounded-2xl shadow-sm"></div>
        </div>

        <div v-else class="space-y-4 sm:space-y-6">

            <!-- Error -->
            <div v-if="error" class="bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 sm:px-5 py-3 sm:py-4 text-sm">
                {{ error }}
            </div>

            <!-- Stats Row -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-5">
                <!-- Itineraries -->
                <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-slate-100 p-4 sm:p-6 group hover:shadow-md transition-shadow">
                    <div class="absolute -top-4 -right-4 w-20 h-20 bg-[#00ed64]/10 rounded-full blur-xl group-hover:bg-[#00ed64]/20 transition-colors"></div>
                    <div class="flex items-center gap-3 sm:gap-4">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-[#00ed64]/15 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-[#00b84f]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-2xl sm:text-3xl font-extrabold text-slate-800">{{ stats.total_itineraries }}</div>
                            <div class="text-xs font-medium text-slate-500 mt-0.5">My Itineraries</div>
                        </div>
                    </div>
                </div>

                <!-- Places -->
                <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-slate-100 p-4 sm:p-6 group hover:shadow-md transition-shadow">
                    <div class="absolute -top-4 -right-4 w-20 h-20 bg-blue-500/10 rounded-full blur-xl group-hover:bg-blue-500/20 transition-colors"></div>
                    <div class="flex items-center gap-3 sm:gap-4">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-blue-500/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-2xl sm:text-3xl font-extrabold text-slate-800">{{ stats.total_places }}</div>
                            <div class="text-xs font-medium text-slate-500 mt-0.5">Places Planned</div>
                        </div>
                    </div>
                </div>

                <!-- AI Generated -->
                <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-slate-100 p-4 sm:p-6 group hover:shadow-md transition-shadow">
                    <div class="absolute -top-4 -right-4 w-20 h-20 bg-violet-500/10 rounded-full blur-xl group-hover:bg-violet-500/20 transition-colors"></div>
                    <div class="flex items-center gap-3 sm:gap-4">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-violet-500/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-2xl sm:text-3xl font-extrabold text-slate-800">{{ stats.ai_generated }}</div>
                            <div class="text-xs font-medium text-slate-500 mt-0.5">AI Generated</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Itineraries Table / Empty State -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-slate-100 flex items-center justify-between gap-3">
                    <h2 class="text-sm sm:text-base font-semibold text-slate-800 flex items-center gap-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#00b84f]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
                        </svg>
                        My Itineraries
                    </h2>
                    <RouterLink to="/" class="text-xs font-semibold text-[#00b84f] hover:text-[#00ed64] transition-colors whitespace-nowrap">
                        + Explore →
                    </RouterLink>
                </div>

                <!-- Empty state -->
                <div v-if="itineraries.length === 0" class="flex flex-col items-center justify-center py-12 sm:py-16 px-6 text-center">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
                        <svg class="w-7 h-7 sm:w-8 sm:h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-slate-700 font-semibold text-sm sm:text-base mb-1.5">No itineraries yet</h3>
                    <p class="text-slate-500 text-xs sm:text-sm max-w-xs">Start exploring destinations and build your first travel itinerary.</p>
                    <RouterLink to="/" class="mt-4 sm:mt-5 inline-flex items-center gap-2 px-4 sm:px-5 py-2 sm:py-2.5 rounded-xl bg-[#00ed64] text-[#0e1f3b] text-sm font-bold hover:bg-[#00d652] hover:shadow-md transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        Explore Now
                    </RouterLink>
                </div>

                <!-- Itineraries list -->
                <ul v-else class="divide-y divide-slate-100">
                    <li v-for="it in itineraries" :key="it.id">
                        <RouterLink
                            :to="`/user/itineraries?open=${it.id}`"
                            class="flex items-center gap-3 sm:gap-4 px-4 sm:px-6 py-3 sm:py-4 hover:bg-slate-50 transition-colors"
                        >
                            <div
                                class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                                :class="it.is_ai_generated ? 'bg-violet-100' : 'bg-[#00ed64]/15'"
                            >
                                <svg v-if="it.is_ai_generated" class="w-4 h-4 sm:w-5 sm:h-5 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                </svg>
                                <svg v-else class="w-4 h-4 sm:w-5 sm:h-5 text-[#00b84f]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
                                </svg>
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <p class="text-sm font-semibold text-slate-800 truncate">{{ it.plan_name }}</p>
                                    <span v-if="it.is_ai_generated" class="px-1.5 sm:px-2 py-0.5 rounded-full text-xs font-bold bg-violet-100 text-violet-600 shrink-0">AI</span>
                                </div>
                                <p class="text-xs text-slate-500 mt-0.5">{{ it.place_count }} place{{ it.place_count !== 1 ? 's' : '' }} · {{ formatDate(it.created_at) }}</p>
                            </div>

                            <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </RouterLink>
                    </li>
                </ul>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                <RouterLink to="/" class="group flex items-center gap-3 sm:gap-4 bg-white rounded-2xl border border-slate-100 shadow-sm px-4 sm:px-6 py-4 sm:py-5 hover:shadow-md hover:border-[#00ed64]/30 transition-all">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-[#00ed64]/15 flex items-center justify-center group-hover:bg-[#00ed64]/25 transition-colors flex-shrink-0">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#00b84f]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-slate-800">Explore Destinations</p>
                        <p class="text-xs text-slate-500">Browse all places in Sri Lanka</p>
                    </div>
                    <svg class="w-4 h-4 text-slate-400 ml-auto group-hover:text-[#00b84f] transition-colors flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </RouterLink>
            </div>

        </div>
    </DashboardLayout>
</template>
