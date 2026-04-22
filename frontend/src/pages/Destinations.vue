<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { ref, computed, onMounted } from 'vue';
import { RouterLink, useRoute } from 'vue-router';
import axiosClient from '@/axios';

const route = useRoute();

// ── State ────────────────────────────────────────────────────────────────────
const places   = ref([]);
const loading  = ref(true);
const error    = ref(null);
const search   = ref('');
const activeCategory = ref('All');

// ── Fetch ────────────────────────────────────────────────────────────────────
onMounted(async () => {
    try {
        const res = await axiosClient.get('/api/destinations');
        places.value = res.data;

        // Pre-select category from query param (slug-based)
        const queryCatSlug = route.query.category;
        if (queryCatSlug) {
            const match = places.value.find(
                p => p.category?.slug === queryCatSlug || p.category?.category_name?.toLowerCase().replace(/[^a-z0-9]+/g, '-') === queryCatSlug
            );
            if (match?.category?.category_name) {
                activeCategory.value = match.category.category_name;
            }
        }
    } catch {
        error.value = 'Failed to load destinations.';
    } finally {
        loading.value = false;
    }
});

// ── Derived ──────────────────────────────────────────────────────────────────
const categories = computed(() => {
    const names = places.value.map(p => p.category?.category_name).filter(Boolean);
    return ['All', ...new Set(names)];
});

const filtered = computed(() => {
    let list = places.value;
    if (activeCategory.value !== 'All') {
        list = list.filter(p => p.category?.category_name === activeCategory.value);
    }
    if (search.value.trim()) {
        const q = search.value.trim().toLowerCase();
        list = list.filter(p =>
            p.name.toLowerCase().includes(q) ||
            p.description?.toLowerCase().includes(q) ||
            p.category?.category_name?.toLowerCase().includes(q)
        );
    }
    return list;
});

const difficultyColors = {
    Easy:     { bg: '#dcfce7', text: '#15803d', label: 'Easy' },
    Moderate: { bg: '#fef9c3', text: '#a16207', label: 'Moderate' },
    Hard:     { bg: '#fed7aa', text: '#c2410c', label: 'Hard' },
    Expert:   { bg: '#fecaca', text: '#b91c1c', label: 'Expert' },
};

function fallbackImage(e) {
    e.target.style.display = 'none';
    e.target.nextElementSibling?.classList.remove('hidden');
}
</script>

<template>
    <GuestLayout>
        <!-- Page Hero -->
        <div class="relative h-72 md:h-96 flex items-end overflow-hidden">
            <div class="absolute inset-0 z-0">
                <img
                    src="@/assets/Alagalla_mountain_range_14.jpg"
                    alt="Destinations"
                    class="w-full h-full object-cover scale-105"
                    style="animation: kenburns 20s ease-in-out infinite alternate;"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/40 to-transparent"></div>
            </div>
            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10 w-full">
                <p class="text-[#00ed64] text-sm font-semibold uppercase tracking-widest mb-2">Explore</p>
                <h1 class="text-4xl md:text-5xl font-extrabold text-white drop-shadow-lg">Destinations</h1>
                <p class="text-white/70 mt-2 text-lg max-w-xl">
                    Discover remarkable places around Hatharaliyadda village.
                </p>
            </div>
        </div>

        <!-- Filter bar -->
        <div class="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-100 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row gap-4 items-center justify-between">
                <!-- Category pills -->
                <div class="flex gap-2 flex-wrap">
                    <button
                        v-for="cat in categories"
                        :key="cat"
                        @click="activeCategory = cat"
                        class="px-4 py-1.5 rounded-full text-sm font-semibold transition-all duration-200"
                        :class="activeCategory === cat
                            ? 'bg-[#00ed64] text-slate-900 shadow-sm'
                            : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                    >
                        {{ cat }}
                    </button>
                </div>

                <!-- Search -->
                <div class="relative w-full sm:w-64">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search destinations…"
                        class="w-full pl-9 pr-4 py-2 rounded-xl border border-slate-200 text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#00ed64]/40 focus:border-[#00ed64] transition bg-white"
                    />
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

            <!-- Error -->
            <div v-if="error" class="bg-red-50 border border-red-200 text-red-700 rounded-2xl px-6 py-5 text-sm">
                {{ error }}
            </div>

            <!-- Skeleton -->
            <div v-else-if="loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <div v-for="i in 6" :key="i" class="bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm animate-pulse">
                    <div class="h-56 bg-slate-200"></div>
                    <div class="p-5 space-y-3">
                        <div class="h-4 bg-slate-200 rounded w-3/4"></div>
                        <div class="h-3 bg-slate-100 rounded w-full"></div>
                        <div class="h-3 bg-slate-100 rounded w-5/6"></div>
                    </div>
                </div>
            </div>

            <!-- Empty -->
            <div v-else-if="filtered.length === 0" class="flex flex-col items-center justify-center py-24 text-center">
                <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <p class="text-slate-600 font-semibold text-lg">No destinations found</p>
                <p class="text-slate-400 text-sm mt-1">Try a different category or search term.</p>
            </div>

            <!-- Grid -->
            <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <RouterLink
                    v-for="place in filtered"
                    :key="place.id"
                    :to="{ name: 'DestinationDetail', params: { slug: place.slug } }"
                    class="group bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300 flex flex-col"
                >
                    <!-- Image -->
                    <div class="relative h-56 overflow-hidden bg-slate-100">
                        <img
                            v-if="place.thumbnail_url"
                            :src="place.thumbnail_url"
                            :alt="place.name"
                            @error="fallbackImage"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out"
                        />
                        <!-- Placeholder icon shown if no image / broken -->
                        <div
                            :class="place.thumbnail_url ? 'hidden' : 'flex'"
                            class="absolute inset-0 items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200"
                        >
                            <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>

                        <!-- Category badge -->
                        <div class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-sm text-xs font-semibold text-slate-700 shadow-sm">
                            {{ place.category?.category_name }}
                        </div>

                        <!-- Difficulty badge -->
                        <div
                            v-if="place.trail_difficulty"
                            class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-xs font-bold shadow-sm"
                            :style="`background:${difficultyColors[place.trail_difficulty]?.bg};color:${difficultyColors[place.trail_difficulty]?.text}`"
                        >
                            {{ place.trail_difficulty }}
                        </div>

                        <!-- Gallery count -->
                        <div v-if="place.images?.length" class="absolute bottom-3 right-3 flex items-center gap-1 px-2 py-1 rounded-full bg-black/40 backdrop-blur-sm text-white text-xs font-medium">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            {{ place.images.length }}
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="p-5 flex flex-col flex-grow">
                        <div class="flex items-start justify-between gap-2 mb-2">
                            <h2 class="text-lg font-bold text-slate-800 leading-snug group-hover:text-[#00a842] transition-colors">
                                {{ place.name }}
                            </h2>
                            <span class="flex-shrink-0 text-xs font-medium text-slate-400 bg-slate-50 px-2 py-1 rounded-lg border border-slate-100 whitespace-nowrap">
                                {{ place.distance_km }} km
                            </span>
                        </div>
                        <p class="text-slate-500 text-sm leading-relaxed flex-grow line-clamp-2">{{ place.description }}</p>

                        <!-- Footer meta -->
                        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-3 text-xs text-slate-400">
                                <span v-if="place.entry_fee" class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                                    </svg>
                                    {{ place.entry_fee }}
                                </span>
                                <span v-if="place.opening_times" class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ place.opening_times }}
                                </span>
                            </div>
                            <span class="text-[#00a842] font-semibold text-xs flex items-center gap-1 group-hover:gap-2 transition-all">
                                View
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                </RouterLink>
            </div>

            <!-- Result count -->
            <p v-if="!loading && filtered.length > 0" class="mt-8 text-center text-xs text-slate-400">
                Showing {{ filtered.length }} of {{ places.length }} destinations
            </p>
        </div>

        
    </GuestLayout>
</template>

<style scoped>
            @keyframes kenburns {
                0% { transform: scale(1); }
                100% { transform: scale(1.08); }
            }
            .line-clamp-2 {
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
        </style>
