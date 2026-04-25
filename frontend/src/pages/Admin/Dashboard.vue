<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { useAuthStore } from '@/stores/auth';
import { ref, onMounted, computed } from 'vue';
import axiosClient from '@/axios';

const authStore = useAuthStore();

const loading = ref(true);
const stats = ref({ total_users: 0, total_places: 0, total_itineraries: 0, ai_generated: 0 });
const placesByCategory = ref([]);
const recentUsers = ref([]);
const recentItineraries = ref([]);
const error = ref(null);

const maxCategoryCount = computed(() =>
    placesByCategory.value.reduce((max, c) => Math.max(max, c.count), 1)
);

onMounted(async () => {
    if (!authStore.user) await authStore.fetchUser();
    try {
        const res = await axiosClient.get('/api/admin/dashboard');
        stats.value = res.data.stats;
        placesByCategory.value = res.data.places_by_category;
        recentUsers.value = res.data.recent_users;
        recentItineraries.value = res.data.recent_itineraries;
    } catch (e) {
        error.value = 'Could not load admin dashboard data.';
    } finally {
        loading.value = false;
    }
});

function formatDate(dateStr) {
    if (!dateStr) return '—';
    return new Date(dateStr).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
}

const categoryColors = {
    'Nature/Adventure': 'bg-emerald-500',
    'Wildlife':         'bg-amber-500',
    'Religious':        'bg-purple-500',
    'History':          'bg-blue-500',
    'Industrial':       'bg-rose-500',
};

function barColor(name) {
    return categoryColors[name] || 'bg-slate-400';
}
</script>

<template>
    <DashboardLayout>
        <template #breadcrumb>
            <div>
                <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Admin Panel</p>
                <h1 class="text-base sm:text-lg font-semibold text-slate-800">Overview</h1>
            </div>
        </template>

        <!-- Loading skeleton -->
        <div v-if="loading" class="space-y-4 sm:space-y-6 animate-pulse">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
                <div v-for="i in 4" :key="i" class="h-24 sm:h-28 bg-white rounded-2xl shadow-sm"></div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                <div class="h-48 sm:h-56 bg-white rounded-2xl shadow-sm"></div>
                <div class="h-48 sm:h-56 bg-white rounded-2xl shadow-sm"></div>
            </div>
            <div class="h-48 sm:h-56 bg-white rounded-2xl shadow-sm"></div>
        </div>

        <div v-else class="space-y-4 sm:space-y-6">

            <!-- Error -->
            <div v-if="error" class="bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 sm:px-5 py-3 sm:py-4 text-sm">
                {{ error }}
            </div>

            <!-- Stats Row -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
                <!-- Total Users -->
                <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-slate-100 p-4 sm:p-5 group hover:shadow-md transition-shadow">
                    <div class="absolute -top-3 -right-3 w-16 h-16 bg-blue-500/10 rounded-full blur-xl group-hover:scale-125 transition-transform"></div>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-blue-500/10 flex items-center justify-center mb-2 sm:mb-3">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <div class="text-xl sm:text-2xl font-extrabold text-slate-800">{{ stats.total_users }}</div>
                    <div class="text-xs font-medium text-slate-500 mt-0.5">Total Users</div>
                </div>

                <!-- Total Places -->
                <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-slate-100 p-4 sm:p-5 group hover:shadow-md transition-shadow">
                    <div class="absolute -top-3 -right-3 w-16 h-16 bg-[#00ed64]/10 rounded-full blur-xl group-hover:scale-125 transition-transform"></div>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-[#00ed64]/15 flex items-center justify-center mb-2 sm:mb-3">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#00b84f]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div class="text-xl sm:text-2xl font-extrabold text-slate-800">{{ stats.total_places }}</div>
                    <div class="text-xs font-medium text-slate-500 mt-0.5">Total Places</div>
                </div>

                <!-- Total Itineraries -->
                <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-slate-100 p-4 sm:p-5 group hover:shadow-md transition-shadow">
                    <div class="absolute -top-3 -right-3 w-16 h-16 bg-amber-500/10 rounded-full blur-xl group-hover:scale-125 transition-transform"></div>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-amber-500/10 flex items-center justify-center mb-2 sm:mb-3">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
                        </svg>
                    </div>
                    <div class="text-xl sm:text-2xl font-extrabold text-slate-800">{{ stats.total_itineraries }}</div>
                    <div class="text-xs font-medium text-slate-500 mt-0.5">Itineraries</div>
                </div>

                <!-- AI Generated -->
                <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-slate-100 p-4 sm:p-5 group hover:shadow-md transition-shadow">
                    <div class="absolute -top-3 -right-3 w-16 h-16 bg-violet-500/10 rounded-full blur-xl group-hover:scale-125 transition-transform"></div>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-violet-500/10 flex items-center justify-center mb-2 sm:mb-3">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                    </div>
                    <div class="text-xl sm:text-2xl font-extrabold text-slate-800">{{ stats.ai_generated }}</div>
                    <div class="text-xs font-medium text-slate-500 mt-0.5">AI Generated</div>
                </div>
            </div>

            <!-- Middle row: Category chart + Recent Users -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">

                <!-- Places by Category -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 sm:p-6">
                    <h2 class="text-sm font-semibold text-slate-800 mb-4 sm:mb-5 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-[#00ed64]"></span>
                        Places by Category
                    </h2>
                    <div class="space-y-3 sm:space-y-4">
                        <div v-for="cat in placesByCategory" :key="cat.name">
                            <div class="flex justify-between items-center mb-1.5">
                                <span class="text-xs font-medium text-slate-600">{{ cat.name }}</span>
                                <span class="text-xs font-bold text-slate-800">{{ cat.count }}</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                <div
                                    :class="['h-full rounded-full transition-all duration-700', barColor(cat.name)]"
                                    :style="{ width: maxCategoryCount > 0 ? `${(cat.count / maxCategoryCount) * 100}%` : '0%' }"
                                ></div>
                            </div>
                        </div>
                        <p v-if="placesByCategory.length === 0" class="text-sm text-slate-400 text-center py-4">No category data available.</p>
                    </div>
                </div>

                <!-- Recent Users -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-slate-100">
                        <h2 class="text-sm font-semibold text-slate-800 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                            Recent Users
                        </h2>
                    </div>
                    <ul class="divide-y divide-slate-50">
                        <li v-for="u in recentUsers" :key="u.id" class="flex items-center gap-3 px-4 sm:px-6 py-3 sm:py-3.5 hover:bg-slate-50 transition-colors">
                            <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center flex-shrink-0">
                                <span class="text-xs font-bold text-slate-600">{{ u.name[0].toUpperCase() }}</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <p class="text-sm font-medium text-slate-800 truncate">{{ u.name }}</p>
                                    <span v-if="u.is_admin" class="px-1.5 py-0.5 rounded text-xs font-bold bg-amber-100 text-amber-700 shrink-0">Admin</span>
                                </div>
                                <p class="text-xs text-slate-500 truncate">{{ u.email }}</p>
                            </div>
                            <span class="text-xs text-slate-400 shrink-0 hidden sm:block">{{ formatDate(u.created_at) }}</span>
                        </li>
                        <li v-if="recentUsers.length === 0" class="px-6 py-8 text-center text-sm text-slate-400">No users yet.</li>
                    </ul>
                </div>
            </div>

            <!-- Recent Itineraries -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-slate-100">
                    <h2 class="text-sm font-semibold text-slate-800 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                        Recent Itineraries
                    </h2>
                </div>

                <!-- Mobile card view (< sm) -->
                <ul class="divide-y divide-slate-100 sm:hidden">
                    <li v-for="it in recentItineraries" :key="it.id" class="px-4 py-4 space-y-1">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-sm font-semibold text-slate-800 truncate">{{ it.plan_name }}</p>
                            <span
                                :class="it.is_ai_generated ? 'bg-violet-100 text-violet-700' : 'bg-slate-100 text-slate-600'"
                                class="px-2 py-0.5 rounded-full text-xs font-bold shrink-0"
                            >
                                {{ it.is_ai_generated ? 'AI' : 'Manual' }}
                            </span>
                        </div>
                        <p v-if="it.user" class="text-xs text-slate-500">{{ it.user.name }} · {{ it.user.email }}</p>
                        <p class="text-xs text-slate-400">{{ it.place_count }} places · {{ formatDate(it.created_at) }}</p>
                    </li>
                    <li v-if="recentItineraries.length === 0" class="px-6 py-10 text-center text-sm text-slate-400">No itineraries yet.</li>
                </ul>

                <!-- Desktop table view (>= sm) -->
                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50">
                                <th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Plan Name</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">User</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Places</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Type</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Created</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <tr v-for="it in recentItineraries" :key="it.id" class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 font-medium text-slate-800 max-w-[180px] truncate">{{ it.plan_name }}</td>
                                <td class="px-6 py-4 text-slate-500">
                                    <div v-if="it.user">
                                        <p class="font-medium text-slate-700">{{ it.user.name }}</p>
                                        <p class="text-xs text-slate-400">{{ it.user.email }}</p>
                                    </div>
                                    <span v-else class="text-slate-400">—</span>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ it.place_count }}</td>
                                <td class="px-6 py-4">
                                    <span
                                        :class="it.is_ai_generated ? 'bg-violet-100 text-violet-700' : 'bg-slate-100 text-slate-600'"
                                        class="px-2.5 py-1 rounded-full text-xs font-bold"
                                    >
                                        {{ it.is_ai_generated ? 'AI' : 'Manual' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-500 text-xs">{{ formatDate(it.created_at) }}</td>
                            </tr>
                            <tr v-if="recentItineraries.length === 0">
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-400">No itineraries yet.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </DashboardLayout>
</template>
