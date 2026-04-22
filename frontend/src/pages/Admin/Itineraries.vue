<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { ref, computed, onMounted } from 'vue';
import axiosClient from '@/axios';

// ── State ──────────────────────────────────────────────────────────────────
const itineraries  = ref([]);
const loading      = ref(true);
const error        = ref(null);
const successMsg   = ref('');

const search       = ref('');
const typeFilter   = ref('');      // '' | 'ai' | 'manual'
const sortBy       = ref('created_at');
const sortDir      = ref('desc');

// Delete confirm
const showDeleteConfirm = ref(false);
const pendingDelete     = ref(null);
const deletingId        = ref(null);

// Detail modal
const showDetail   = ref(false);
const detailItem   = ref(null);

// ── Fetch ──────────────────────────────────────────────────────────────────
async function fetchItineraries() {
    loading.value = true;
    error.value   = null;
    try {
        const res = await axiosClient.get('/api/admin/itineraries');
        itineraries.value = res.data;
    } catch {
        error.value = 'Failed to load itineraries.';
    } finally {
        loading.value = false;
    }
}
onMounted(fetchItineraries);

// ── Computed ───────────────────────────────────────────────────────────────
const filtered = computed(() => {
    let list = itineraries.value;

    if (search.value.trim()) {
        const q = search.value.trim().toLowerCase();
        list = list.filter(it =>
            it.plan_name?.toLowerCase().includes(q) ||
            it.user?.name?.toLowerCase().includes(q) ||
            it.user?.email?.toLowerCase().includes(q)
        );
    }

    if (typeFilter.value === 'ai')     list = list.filter(it => it.is_ai_generated);
    if (typeFilter.value === 'manual') list = list.filter(it => !it.is_ai_generated);

    return [...list].sort((a, b) => {
        const factor = sortDir.value === 'asc' ? 1 : -1;
        if (sortBy.value === 'plan_name') return (a.plan_name || '').localeCompare(b.plan_name || '') * factor;
        if (sortBy.value === 'places')    return (a.place_count - b.place_count) * factor;
        return (new Date(a.created_at) - new Date(b.created_at)) * factor;
    });
});

const aiCount     = computed(() => itineraries.value.filter(i => i.is_ai_generated).length);
const manualCount = computed(() => itineraries.value.filter(i => !i.is_ai_generated).length);

// ── Delete ─────────────────────────────────────────────────────────────────
function confirmDelete(it) {
    pendingDelete.value     = it;
    showDeleteConfirm.value = true;
}
function cancelDelete() {
    pendingDelete.value     = null;
    showDeleteConfirm.value = false;
}
async function doDelete() {
    if (!pendingDelete.value) return;
    deletingId.value        = pendingDelete.value.id;
    showDeleteConfirm.value = false;
    try {
        await axiosClient.delete(`/api/admin/itineraries/${pendingDelete.value.id}`);
        itineraries.value = itineraries.value.filter(i => i.id !== pendingDelete.value.id);
        flash('Itinerary deleted.');
    } catch (e) {
        error.value = e.response?.data?.message || 'Failed to delete itinerary.';
    } finally {
        deletingId.value    = null;
        pendingDelete.value = null;
    }
}

// ── Detail modal ────────────────────────────────────────────────────────────
function openDetail(it) {
    detailItem.value = it;
    showDetail.value = true;
}
function closeDetail() {
    showDetail.value = false;
    detailItem.value = null;
}

// ── Helpers ────────────────────────────────────────────────────────────────
function toggleSort(col) {
    if (sortBy.value === col) {
        sortDir.value = sortDir.value === 'asc' ? 'desc' : 'asc';
    } else {
        sortBy.value  = col;
        sortDir.value = 'asc';
    }
}

function flash(msg) {
    successMsg.value = msg;
    setTimeout(() => (successMsg.value = ''), 3000);
}

function formatDate(d) {
    if (!d) return '—';
    return new Date(d).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
}

function formatTime(t) {
    if (!t) return '—';
    return t;
}

function avatarColor(name) {
    const colors = ['bg-blue-500', 'bg-violet-500', 'bg-amber-500', 'bg-rose-500', 'bg-teal-500'];
    return name ? colors[name.charCodeAt(0) % colors.length] : 'bg-slate-400';
}
</script>

<template>
    <DashboardLayout>
        <template #breadcrumb>
            <div>
                <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Admin Panel</p>
                <h1 class="text-lg font-semibold text-slate-800">Itineraries</h1>
            </div>
        </template>

        <!-- Toast -->
        <Transition name="toast">
            <div v-if="successMsg"
                class="fixed top-5 right-5 z-50 flex items-center gap-3 bg-emerald-600 text-white px-5 py-3 rounded-xl shadow-lg text-sm font-medium"
            >
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                {{ successMsg }}
            </div>
        </Transition>

        <!-- Stats row -->
        <div class="grid grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-extrabold text-slate-800 leading-none">{{ itineraries.length }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">Total</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-violet-50 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-extrabold text-slate-800 leading-none">{{ aiCount }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">AI Generated</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-extrabold text-slate-800 leading-none">{{ manualCount }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">Manual</p>
                </div>
            </div>
        </div>

        <!-- Toolbar -->
        <div class="flex flex-col sm:flex-row sm:items-center gap-3 mb-6">
            <div class="relative flex-1 sm:max-w-xs">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input
                    id="itinerary-search"
                    v-model="search"
                    type="text"
                    placeholder="Search by plan name or user…"
                    class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#00ed64]/40 focus:border-[#00ed64] transition"
                />
            </div>

            <div class="flex items-center gap-2">
                <button
                    v-for="opt in [{ label: 'All', value: '' }, { label: 'AI', value: 'ai' }, { label: 'Manual', value: 'manual' }]"
                    :key="opt.value"
                    @click="typeFilter = opt.value"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-all"
                    :class="typeFilter === opt.value
                        ? 'bg-slate-900 text-white'
                        : 'bg-white border border-slate-200 text-slate-600 hover:border-slate-300'"
                >{{ opt.label }}</button>
            </div>

            <span class="ml-auto text-xs text-slate-400 font-medium">
                {{ filtered.length }} of {{ itineraries.length }}
            </span>
        </div>

        <!-- Error banner -->
        <div v-if="error" class="mb-4 bg-red-50 border border-red-200 text-red-700 rounded-xl px-5 py-4 text-sm flex items-center gap-3">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
            </svg>
            {{ error }}
        </div>

        <!-- Skeleton -->
        <div v-if="loading" class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden animate-pulse">
            <div class="h-10 bg-slate-100 border-b border-slate-100"></div>
            <div v-for="i in 6" :key="i" class="h-16 border-b border-slate-50 bg-white"></div>
        </div>

        <!-- Empty -->
        <div v-else-if="filtered.length === 0 && !error"
            class="bg-white rounded-2xl border border-slate-100 shadow-sm flex flex-col items-center justify-center py-20 px-6 text-center"
        >
            <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
                <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
                </svg>
            </div>
            <p class="text-slate-600 font-medium text-sm">No itineraries found</p>
            <p class="text-slate-400 text-xs mt-1">Try adjusting your search or filter.</p>
        </div>

        <!-- Table -->
        <div v-else class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            <th class="px-5 py-3.5 text-left">
                                <button @click="toggleSort('plan_name')" class="flex items-center gap-1 hover:text-slate-800 transition-colors">
                                    Plan Name
                                    <span v-if="sortBy === 'plan_name'" class="text-[#00c853]">{{ sortDir === 'asc' ? '↑' : '↓' }}</span>
                                </button>
                            </th>
                            <th class="px-5 py-3.5 text-left">User</th>
                            <th class="px-5 py-3.5 text-left">
                                <button @click="toggleSort('places')" class="flex items-center gap-1 hover:text-slate-800 transition-colors">
                                    Places
                                    <span v-if="sortBy === 'places'" class="text-[#00c853]">{{ sortDir === 'asc' ? '↑' : '↓' }}</span>
                                </button>
                            </th>
                            <th class="px-5 py-3.5 text-left">Type</th>
                            <th class="px-5 py-3.5 text-left">Start</th>
                            <th class="px-5 py-3.5 text-left">
                                <button @click="toggleSort('created_at')" class="flex items-center gap-1 hover:text-slate-800 transition-colors">
                                    Created
                                    <span v-if="sortBy === 'created_at'" class="text-[#00c853]">{{ sortDir === 'asc' ? '↑' : '↓' }}</span>
                                </button>
                            </th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <tr
                            v-for="it in filtered"
                            :key="it.id"
                            class="group hover:bg-slate-50/60 transition-colors"
                            :class="{ 'opacity-50 pointer-events-none': deletingId === it.id }"
                        >
                            <!-- Plan name -->
                            <td class="px-5 py-4">
                                <button
                                    @click="openDetail(it)"
                                    class="font-semibold text-slate-800 text-left hover:text-[#00a842] transition-colors max-w-[200px] truncate block"
                                    :title="it.plan_name"
                                >
                                    {{ it.plan_name || '—' }}
                                </button>
                            </td>
                            <!-- User -->
                            <td class="px-5 py-4">
                                <div v-if="it.user" class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 text-white text-xs font-bold" :class="avatarColor(it.user.name)">
                                        {{ it.user.name[0]?.toUpperCase() }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-slate-700 truncate">{{ it.user.name }}</p>
                                        <p class="text-xs text-slate-400 truncate">{{ it.user.email }}</p>
                                    </div>
                                </div>
                                <span v-else class="text-slate-400 text-xs">Guest</span>
                            </td>
                            <!-- Places -->
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1 text-xs font-semibold bg-slate-100 text-slate-600 px-2.5 py-1 rounded-full">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    </svg>
                                    {{ it.place_count }}
                                </span>
                            </td>
                            <!-- Type -->
                            <td class="px-5 py-4">
                                <span
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold"
                                    :class="it.is_ai_generated ? 'bg-violet-100 text-violet-700' : 'bg-slate-100 text-slate-600'"
                                >
                                    <svg v-if="it.is_ai_generated" class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                    </svg>
                                    {{ it.is_ai_generated ? 'AI' : 'Manual' }}
                                </span>
                            </td>
                            <!-- Start time -->
                            <td class="px-5 py-4 text-slate-500 text-xs">{{ formatTime(it.start_time) }}</td>
                            <!-- Created -->
                            <td class="px-5 py-4 text-slate-400 text-xs">{{ formatDate(it.created_at) }}</td>
                            <!-- Actions -->
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity duration-150">
                                    <!-- View detail -->
                                    <button
                                        @click="openDetail(it)"
                                        title="View Details"
                                        class="p-1.5 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-colors"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>
                                    <!-- Delete -->
                                    <button
                                        :id="`btn-delete-itinerary-${it.id}`"
                                        @click="confirmDelete(it)"
                                        title="Delete"
                                        class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Detail Modal -->
        <Transition name="modal">
            <div v-if="showDetail && detailItem" class="fixed inset-0 z-40 flex items-center justify-center p-4">
                <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" @click="closeDetail"></div>
                <div class="relative z-10 bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
                    <!-- Header -->
                    <div class="px-6 py-5 border-b border-slate-100 flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-0.5">Itinerary Detail</p>
                            <h3 class="font-bold text-slate-900 text-base leading-snug truncate">{{ detailItem.plan_name }}</h3>
                        </div>
                        <button @click="closeDetail" class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition-colors flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <!-- Body -->
                    <div class="px-6 py-5 space-y-4">
                        <!-- User -->
                        <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-xl">
                            <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0" :class="avatarColor(detailItem.user?.name || '')">
                                {{ (detailItem.user?.name || 'G')[0].toUpperCase() }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-800 truncate">{{ detailItem.user?.name || 'Guest' }}</p>
                                <p class="text-xs text-slate-400 truncate">{{ detailItem.user?.email || '—' }}</p>
                            </div>
                        </div>
                        <!-- Stats grid -->
                        <div class="grid grid-cols-3 gap-3">
                            <div class="text-center bg-slate-50 rounded-xl p-3">
                                <p class="text-xl font-extrabold text-slate-800">{{ detailItem.place_count }}</p>
                                <p class="text-xs text-slate-400 mt-0.5">Places</p>
                            </div>
                            <div class="text-center bg-slate-50 rounded-xl p-3">
                                <p class="text-xs font-bold text-slate-700 mt-1 leading-tight">{{ formatTime(detailItem.start_time) || '—' }}</p>
                                <p class="text-xs text-slate-400 mt-0.5">Start</p>
                            </div>
                            <div class="text-center rounded-xl p-3" :class="detailItem.is_ai_generated ? 'bg-violet-50' : 'bg-slate-50'">
                                <p class="text-xs font-bold mt-1" :class="detailItem.is_ai_generated ? 'text-violet-700' : 'text-slate-600'">
                                    {{ detailItem.is_ai_generated ? 'AI' : 'Manual' }}
                                </p>
                                <p class="text-xs text-slate-400 mt-0.5">Type</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 text-xs text-slate-400 pt-1">
                            <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Created {{ formatDate(detailItem.created_at) }}
                        </div>
                    </div>
                    <!-- Footer -->
                    <div class="px-6 pb-5">
                        <button
                            @click="() => { confirmDelete(detailItem); closeDetail(); }"
                            class="w-full py-2.5 rounded-xl border border-red-200 text-red-600 font-semibold text-sm hover:bg-red-50 transition-colors flex items-center justify-center gap-2"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Delete this itinerary
                        </button>
                    </div>
                </div>
            </div>
        </Transition>

        <!-- Delete Confirm Modal -->
        <Transition name="modal">
            <div v-if="showDeleteConfirm" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" @click="cancelDelete"></div>
                <div class="relative z-10 bg-white rounded-2xl shadow-2xl p-6 w-full max-w-sm">
                    <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-800 text-center mb-1">Delete Itinerary?</h3>
                    <p class="text-sm text-slate-500 text-center mb-6">
                        <strong>{{ pendingDelete?.plan_name }}</strong> will be permanently removed.
                    </p>
                    <div class="flex gap-3">
                        <button @click="cancelDelete" class="flex-1 py-2.5 rounded-xl border border-slate-200 text-slate-700 font-semibold text-sm hover:bg-slate-50 transition-colors">Cancel</button>
                        <button @click="doDelete" class="flex-1 py-2.5 rounded-xl bg-red-600 text-white font-semibold text-sm hover:bg-red-700 transition-colors">Delete</button>
                    </div>
                </div>
            </div>
        </Transition>
    </DashboardLayout>
</template>

<style scoped>
.toast-enter-active, .toast-leave-active { transition: all 0.3s ease; }
.toast-enter-from, .toast-leave-to { opacity: 0; transform: translateY(-8px); }

.modal-enter-active, .modal-leave-active { transition: opacity 0.2s ease; }
.modal-enter-from, .modal-leave-to { opacity: 0; }
</style>
