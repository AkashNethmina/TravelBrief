<script setup>
import { ref, computed, onMounted } from 'vue'
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { useItineraryAi } from '@/composables/useItineraryAi'
import { useAuthStore } from '@/stores/auth'
import axiosClient from '@/axios'

// ── Auth ─────────────────────────────────────────────────────────────────────
const authStore = useAuthStore()

// ── Places list ───────────────────────────────────────────────────────────────
const places        = ref([])
const placesLoading = ref(true)
const placesError   = ref(null)

onMounted(async () => {
    try {
        const res = await axiosClient.get('/api/destinations')
        places.value = res.data
    } catch {
        placesError.value = 'Failed to load destinations.'
    } finally {
        placesLoading.value = false
    }
})

// ── Composable ────────────────────────────────────────────────────────────────
const {
    selectedPlaceIds,
    startTime,
    preferences,
    itinerary,
    itineraryId,
    loading,
    error,
    togglePlace,
    generateItinerary,
    reset,
} = useItineraryAi()

// ── Derived ───────────────────────────────────────────────────────────────────
const isSelected  = (id) => selectedPlaceIds.value.includes(id)
const canGenerate = computed(() => selectedPlaceIds.value.length > 0 && !loading.value)

const hasFeasibilityWarning = computed(() => {
    const note = itinerary.value?.feasibility_note
    return note && note !== 'null' && note.trim() !== ''
})

// ── Helpers ───────────────────────────────────────────────────────────────────
const categoryColors = {
    'Nature/Adventure': { bg: '#dcfce7', text: '#15803d' },
    'Wildlife':         { bg: '#dbeafe', text: '#1d4ed8' },
    'Religious':        { bg: '#ede9fe', text: '#7c3aed' },
    'History':          { bg: '#fef9c3', text: '#a16207' },
    'Industrial':       { bg: '#fee2e2', text: '#b91c1c' },
}

function categoryStyle(name) {
    return categoryColors[name] ?? { bg: '#f1f5f9', text: '#475569' }
}

function stopDotColor(order) {
    const hues = ['#00ed64', '#3b82f6', '#f59e0b', '#8b5cf6', '#ec4899',
                  '#06b6d4', '#10b981', '#f97316', '#6366f1', '#14b8a6']
    return hues[(order - 1) % hues.length]
}

function fallbackImage(e) {
    e.target.style.display = 'none'
    e.target.nextElementSibling?.classList.remove('hidden')
}

// ── Save for logged-in users ──────────────────────────────────────────────────
const saveLoading = ref(false)
const saveSuccess = ref(false)

async function handleSave() {
    saveLoading.value = true
    saveSuccess.value = false
    await generateItinerary(true)
    if (!error.value) saveSuccess.value = true
    saveLoading.value = false
}
</script>

<template>
    <GuestLayout>
        <!-- ═══════════════════════════════════════════════════════════
             HERO BANNER
        ════════════════════════════════════════════════════════════ -->
        <div class="relative h-64 md:h-80 flex items-end overflow-hidden">
            <div class="absolute inset-0 z-0">
                <img
                    src="https://images.unsplash.com/photo-1566296314736-6eaac1ca0cb9?auto=format&fit=crop&w=2000&q=80"
                    alt="Hatharaliyadda landscape"
                    class="w-full h-full object-cover"
                    style="animation: kenburns 20s ease-in-out infinite alternate;"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/85 via-slate-900/40 to-transparent"></div>
            </div>
            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10 w-full">
                <p class="text-[#00ed64] text-sm font-semibold uppercase tracking-widest mb-2">AI-Powered</p>
                <h1 class="text-4xl md:text-5xl font-extrabold text-white drop-shadow-lg">Plan Your Day</h1>
                <p class="text-white/70 mt-2 text-lg max-w-xl">
                    Pick your favourite spots and let Gemini craft the perfect Hatharaliyadda itinerary for you.
                </p>
            </div>
        </div>

        <!-- ═══════════════════════════════════════════════════════════
             MAIN LAYOUT
        ════════════════════════════════════════════════════════════ -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

                <!-- ─────────────────────────────────────────────────
                     LEFT / TOP COLUMN — Selector + Preferences
                ────────────────────────────────────────────────── -->
                <div class="lg:col-span-1 flex flex-col gap-8">

                    <!-- SECTION A — Place Selector Panel -->
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                            <div>
                                <h2 class="text-base font-bold text-slate-800">Choose Your Stops</h2>
                                <p class="text-xs text-slate-400 mt-0.5">
                                    <span
                                        class="font-semibold transition-colors duration-300"
                                        :class="selectedPlaceIds.length > 0 ? 'text-[#00a842]' : 'text-slate-400'"
                                    >{{ selectedPlaceIds.length }}</span>
                                    of {{ places.length }} places selected
                                </p>
                            </div>
                            <div
                                v-if="selectedPlaceIds.length > 0"
                                class="w-8 h-8 rounded-full flex items-center justify-center text-white text-sm font-bold"
                                style="background: #00ed64;"
                            >
                                {{ selectedPlaceIds.length }}
                            </div>
                        </div>

                        <!-- Loading skeletons -->
                        <div v-if="placesLoading" class="p-3 space-y-2">
                            <div v-for="i in 5" :key="i" class="h-16 bg-slate-100 rounded-xl animate-pulse"></div>
                        </div>

                        <!-- Error -->
                        <div v-else-if="placesError" class="p-5 text-sm text-red-600">
                            {{ placesError }}
                        </div>

                        <!-- Place cards -->
                        <div v-else class="p-3 space-y-2 max-h-[520px] overflow-y-auto scrollbar-thin">
                            <button
                                v-for="place in places"
                                :key="place.id"
                                @click="togglePlace(place.id)"
                                class="place-card w-full text-left rounded-xl border-2 transition-all duration-200 overflow-hidden flex items-center gap-3 p-2.5 group"
                                :class="isSelected(place.id)
                                    ? 'border-[#00ed64] bg-[#f0fdf4] shadow-sm'
                                    : 'border-transparent bg-slate-50 hover:bg-slate-100 hover:border-slate-200'"
                                :id="`place-card-${place.id}`"
                            >
                                <!-- Thumbnail -->
                                <div class="relative w-14 h-14 rounded-lg overflow-hidden flex-shrink-0 bg-slate-200">
                                    <img
                                        v-if="place.thumbnail_url"
                                        :src="place.thumbnail_url"
                                        :alt="place.name"
                                        @error="fallbackImage"
                                        class="w-full h-full object-cover"
                                    />
                                    <div
                                        :class="place.thumbnail_url ? 'hidden' : 'flex'"
                                        class="absolute inset-0 items-center justify-center"
                                    >
                                        <svg class="w-6 h-6 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <!-- Checkmark overlay -->
                                    <Transition name="check-fade">
                                        <div
                                            v-if="isSelected(place.id)"
                                            class="absolute inset-0 bg-[#00ed64]/80 flex items-center justify-center"
                                        >
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </div>
                                    </Transition>
                                </div>

                                <!-- Info -->
                                <div class="flex-grow min-w-0">
                                    <p class="text-sm font-semibold text-slate-800 leading-snug truncate">{{ place.name }}</p>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span
                                            class="text-[10px] font-semibold px-2 py-0.5 rounded-full"
                                            :style="`background:${categoryStyle(place.category?.category_name).bg};color:${categoryStyle(place.category?.category_name).text}`"
                                        >
                                            {{ place.category?.category_name }}
                                        </span>
                                        <span class="text-[10px] text-slate-400 flex items-center gap-0.5">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                            {{ place.distance_km }} km
                                        </span>
                                    </div>
                                </div>

                                <!-- Indicator dot -->
                                <div
                                    class="w-4 h-4 rounded-full border-2 flex-shrink-0 transition-all duration-200"
                                    :class="isSelected(place.id)
                                        ? 'border-[#00ed64] bg-[#00ed64]'
                                        : 'border-slate-300 bg-white group-hover:border-slate-400'"
                                ></div>
                            </button>
                        </div>
                    </div>

                    <!-- SECTION B — Preferences Panel -->
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 space-y-5">
                        <h2 class="text-base font-bold text-slate-800">Trip Preferences</h2>

                        <!-- Start time -->
                        <div>
                            <label for="start-time" class="block text-sm font-medium text-slate-600 mb-1.5">
                                What time do you want to start?
                            </label>
                            <input
                                id="start-time"
                                v-model="startTime"
                                type="time"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#00ed64]/40 focus:border-[#00ed64] transition bg-slate-50"
                            />
                        </div>

                        <!-- Preferences textarea -->
                        <div>
                            <label for="preferences" class="block text-sm font-medium text-slate-600 mb-1.5">
                                Any preferences? <span class="text-slate-400 font-normal">(optional)</span>
                            </label>
                            <textarea
                                id="preferences"
                                v-model="preferences"
                                rows="4"
                                placeholder="e.g. I prefer a relaxed pace, I'm travelling with children, I want to focus on photography, no strenuous hiking please"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#00ed64]/40 focus:border-[#00ed64] transition bg-slate-50 resize-none leading-relaxed"
                            ></textarea>
                        </div>

                        <!-- SECTION C — Generate Button -->
                        <button
                            id="generate-itinerary-btn"
                            @click="generateItinerary(false)"
                            :disabled="!canGenerate"
                            class="w-full flex items-center justify-center gap-2.5 py-3.5 rounded-xl font-bold text-sm transition-all duration-300 shadow-sm"
                            :class="canGenerate
                                ? 'bg-[#00ed64] text-slate-900 hover:bg-[#00c853] hover:shadow-lg hover:shadow-[#00ed64]/25 active:scale-[0.98]'
                                : 'bg-slate-100 text-slate-400 cursor-not-allowed'"
                        >
                            <template v-if="loading">
                                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                                </svg>
                                Planning your perfect day...
                            </template>
                            <template v-else>
                                <span>Generate My Day Plan</span>
                                <!-- Sparkle icon -->
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3l1.5 4.5L11 9l-4.5 1.5L5 15l-1.5-4.5L-1 9l4.5-1.5L5 3zM19 11l1 3 3 1-3 1-1 3-1-3-3-1 3-1 1-3z"/>
                                </svg>
                            </template>
                        </button>

                        <!-- CASE D — inline hint when no places are selected -->
                        <Transition name="fade">
                            <p
                                v-if="selectedPlaceIds.length === 0 && !loading"
                                id="no-places-hint"
                                class="text-xs text-slate-400 text-center flex items-center justify-center gap-1.5"
                            >
                                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Select at least one attraction above to get started
                            </p>
                        </Transition>
                        <div
                            v-if="error"
                            class="flex items-start gap-2 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm"
                        >
                            <!-- Warning icon -->
                            <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                            </svg>
                            <span>{{ error }}</span>
                        </div>
                    </div>
                </div>

                <!-- ─────────────────────────────────────────────────
                     RIGHT / BOTTOM COLUMN — Itinerary Display
                ────────────────────────────────────────────────── -->
                <div class="lg:col-span-2">

                    <!-- Empty state -->
                    <Transition name="fade">
                        <div
                            v-if="!itinerary && !loading"
                            class="h-full min-h-[400px] flex flex-col items-center justify-center text-center rounded-2xl border-2 border-dashed border-slate-200 bg-white/60 p-10 relative overflow-hidden"
                        >
                            <!-- Grid background -->
                            <div class="absolute inset-0 text-slate-200 opacity-60">
                                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                                    <defs>
                                        <pattern id="grid-pattern" width="40" height="40" patternUnits="userSpaceOnUse">
                                            <path d="M 40 0 L 0 0 0 40" fill="none" stroke="currentColor" stroke-width="1" />
                                        </pattern>
                                    </defs>
                                    <rect width="100%" height="100%" fill="url(#grid-pattern)" />
                                </svg>
                            </div>

                            <div class="relative z-10 w-20 h-20 rounded-2xl bg-gradient-to-br from-[#00ed64]/20 to-[#00ed64]/5 flex items-center justify-center mb-5 shadow-inner">
                                <!-- Map icon -->
                                <svg class="w-9 h-9 text-[#00a842]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                </svg>
                            </div>
                            <h3 class="relative z-10 text-lg font-bold text-slate-700 mb-2">Your Itinerary Will Appear Here</h3>
                            <p class="relative z-10 text-slate-400 text-sm max-w-xs leading-relaxed">
                                Select at least one attraction from the left panel and click
                                <strong class="text-slate-600">Generate My Day Plan</strong>
                            </p>
                        </div>
                    </Transition>

                    <!-- ── Loading skeleton ── -->
                    <div v-if="loading" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8 space-y-6">
                        <div class="space-y-3">
                            <div class="h-7 bg-slate-200 rounded-xl w-3/4 animate-pulse"></div>
                            <div class="h-4 bg-slate-100 rounded-lg w-full animate-pulse"></div>
                            <div class="h-4 bg-slate-100 rounded-lg w-5/6 animate-pulse"></div>
                        </div>
                        <div v-for="i in 3" :key="i" class="flex gap-4">
                            <div class="flex flex-col items-center">
                                <div class="w-10 h-10 rounded-full bg-slate-200 animate-pulse"></div>
                                <div class="w-0.5 h-24 bg-slate-100 mt-2 animate-pulse"></div>
                            </div>
                            <div class="flex-1 space-y-2 pt-2">
                                <div class="h-5 bg-slate-200 rounded w-1/2 animate-pulse"></div>
                                <div class="h-3 bg-slate-100 rounded w-full animate-pulse"></div>
                                <div class="h-3 bg-slate-100 rounded w-4/5 animate-pulse"></div>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION D — Itinerary Display Card -->
                    <Transition name="slide-up">
                        <div v-if="itinerary && !loading" class="space-y-6" id="itinerary-result">

                            <!-- Header card -->
                            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                                <div class="h-2 bg-gradient-to-r from-[#00ed64] via-[#00c853] to-[#00a842]"></div>
                                <div class="p-6 sm:p-8">
                                    <div class="flex items-start justify-between gap-4 flex-wrap">
                                        <div class="flex-1 min-w-0">
                                            <p class="text-[#00a842] text-xs font-semibold uppercase tracking-widest mb-1">AI-Generated Itinerary</p>
                                            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">
                                                {{ itinerary.itinerary_title }}
                                            </h2>
                                        </div>
                                        <div class="flex gap-2 flex-shrink-0 flex-wrap">
                                            <span class="text-xs bg-slate-100 text-slate-600 px-3 py-1.5 rounded-full font-medium flex items-center gap-1.5">
                                                <!-- Clock icon -->
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                {{ itinerary.start_time }} – {{ itinerary.estimated_end_time }}
                                            </span>
                                            <span v-if="itinerary.total_driving_minutes" class="text-xs bg-blue-50 text-blue-700 px-3 py-1.5 rounded-full font-medium flex items-center gap-1.5">
                                                <!-- Car icon -->
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16H6l-2-6h15l-1 6zM5 10V7a1 1 0 011-1h2l2 3H5z"/>
                                                </svg>
                                                {{ itinerary.total_driving_minutes }} min driving
                                            </span>
                                        </div>
                                    </div>

                                    <p class="mt-4 text-slate-600 leading-relaxed text-sm">{{ itinerary.summary }}</p>

                                    <!-- Feasibility warning -->
                                    <div
                                        v-if="hasFeasibilityWarning"
                                        class="mt-4 flex items-start gap-2.5 bg-amber-50 border border-amber-200 rounded-xl px-4 py-3"
                                    >
                                        <!-- Warning icon -->
                                        <svg class="w-4 h-4 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                                        </svg>
                                        <p class="text-sm text-amber-800 leading-relaxed">{{ itinerary.feasibility_note }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Timeline card -->
                            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sm:p-8">
                                <h3 class="text-base font-bold text-slate-800 mb-6">Day Timeline</h3>

                                <div class="relative">
                                    <!-- Vertical line -->
                                    <div class="absolute left-5 top-0 bottom-0 w-0.5 bg-slate-100"></div>

                                    <div class="space-y-0">
                                        <template v-for="(stop, idx) in itinerary.stops" :key="stop.order">

                                            <!-- ── Regular stop ── -->
                                            <div class="relative flex gap-5 pb-8">
                                                <!-- Dot -->
                                                <div class="flex-shrink-0 flex flex-col items-center z-10">
                                                    <div
                                                        class="w-10 h-10 rounded-full border-4 border-white shadow-md flex items-center justify-center text-white text-xs font-bold"
                                                        :style="`background:${stopDotColor(stop.order)}`"
                                                    >
                                                        {{ stop.order }}
                                                    </div>
                                                </div>

                                                <!-- Content -->
                                                <div class="flex-1 min-w-0 bg-slate-50 rounded-2xl p-4 border border-slate-100 hover:border-slate-200 hover:shadow-sm transition-all duration-200">
                                                    <!-- Stop header -->
                                                    <div class="flex flex-wrap items-start justify-between gap-2 mb-3">
                                                        <div class="flex-1 min-w-0">
                                                            <h4 class="font-bold text-slate-900 text-base leading-snug">{{ stop.place_name }}</h4>
                                                            <div class="flex items-center gap-2 mt-1 flex-wrap">
                                                                <span class="text-xs font-semibold bg-slate-200 text-slate-700 px-2.5 py-1 rounded-full flex items-center gap-1">
                                                                    <!-- Clock icon -->
                                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                                    </svg>
                                                                    {{ stop.arrival_time }} – {{ stop.departure_time }}
                                                                </span>
                                                                <span class="text-xs font-medium bg-white border border-slate-200 text-slate-500 px-2.5 py-1 rounded-full">
                                                                    ~{{ stop.estimated_duration_minutes }} min
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Highlights -->
                                                    <p class="text-sm text-slate-700 leading-relaxed mb-3">{{ stop.highlights }}</p>

                                                    <!-- Practical tips -->
                                                    <div
                                                        v-if="stop.practical_tips"
                                                        class="flex gap-2.5 bg-blue-50 border border-blue-100 rounded-xl px-3.5 py-3 mb-3"
                                                    >
                                                        <!-- Lightbulb icon -->
                                                        <svg class="w-4 h-4 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m1.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                                        </svg>
                                                        <p class="text-xs text-blue-800 leading-relaxed">{{ stop.practical_tips }}</p>
                                                    </div>

                                                    <!-- Time-sensitive note -->
                                                    <div
                                                        v-if="stop.time_sensitive_note && stop.time_sensitive_note !== 'null'"
                                                        class="flex gap-2.5 bg-orange-50 border border-orange-200 rounded-xl px-3.5 py-3 mb-3"
                                                    >
                                                        <!-- Alarm clock icon -->
                                                        <svg class="w-4 h-4 text-orange-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0zM6.343 4.343l-1.414-1.414M19.071 4.343l1.414-1.414"/>
                                                        </svg>
                                                        <p class="text-xs text-orange-800 font-medium leading-relaxed">{{ stop.time_sensitive_note }}</p>
                                                    </div>

                                                    <!-- Photography note -->
                                                    <div
                                                        v-if="stop.photography_note && stop.photography_note !== 'null'"
                                                        class="flex gap-2.5 bg-purple-50 border border-purple-100 rounded-xl px-3.5 py-3 mb-3"
                                                    >
                                                        <!-- Camera icon -->
                                                        <svg class="w-4 h-4 text-purple-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        </svg>
                                                        <p class="text-xs text-purple-800 leading-relaxed">{{ stop.photography_note }}</p>
                                                    </div>

                                                    <!-- Travel note -->
                                                    <div
                                                        v-if="stop.travel_note && stop.travel_note !== ''"
                                                        class="flex gap-2 text-xs text-slate-400 items-start mt-2 pt-2 border-t border-slate-100"
                                                    >
                                                        <!-- Car icon -->
                                                        <svg class="w-3.5 h-3.5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16H6l-2-6h15l-1 6zM5 10V7a1 1 0 011-1h2l2 3H5z"/>
                                                        </svg>
                                                        <span>{{ stop.travel_note }}</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- ── Meal break node ── -->
                                            <div
                                                v-if="itinerary.meal_break && idx === Math.floor(itinerary.stops.length / 2) - 1"
                                                class="relative flex gap-5 pb-8"
                                            >
                                                <div class="flex-shrink-0 z-10">
                                                    <div class="w-10 h-10 rounded-full border-4 border-white shadow-md flex items-center justify-center"
                                                         style="background:#fed7aa;">
                                                        <!-- Fork & knife icon -->
                                                        <svg class="w-5 h-5 text-orange-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v6c0 1.657 1.343 3 3 3s3-1.343 3-3V3M6 12v9M15 3v18M19 3v4a2 2 0 01-2 2h-1v11"/>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="flex-1 bg-orange-50 border border-orange-200 rounded-2xl p-4">
                                                    <div class="flex items-center gap-2 mb-1.5 flex-wrap">
                                                        <h4 class="font-bold text-orange-900 text-sm">Lunch Break</h4>
                                                        <span class="text-xs font-semibold bg-orange-200 text-orange-800 px-2.5 py-1 rounded-full flex items-center gap-1">
                                                            <!-- Clock icon -->
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                            </svg>
                                                            {{ itinerary.meal_break.suggested_time }}
                                                        </span>
                                                    </div>
                                                    <p class="text-sm text-orange-800 flex items-center gap-1.5">
                                                        <!-- Location pin icon -->
                                                        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        </svg>
                                                        <strong>{{ itinerary.meal_break.location_suggestion }}</strong>
                                                    </p>
                                                    <p class="text-xs text-orange-700 mt-1">{{ itinerary.meal_break.food_suggestion }}</p>
                                                </div>
                                            </div>

                                        </template>

                                        <!-- End marker -->
                                        <div class="relative flex gap-5">
                                            <div class="flex-shrink-0 z-10">
                                                <div class="w-10 h-10 rounded-full border-4 border-white shadow-md bg-slate-200 flex items-center justify-center">
                                                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="flex-1 flex items-center">
                                                <p class="text-sm text-slate-500 font-medium">
                                                    Back in Hatharaliyadda by <strong class="text-slate-700">{{ itinerary.estimated_end_time }}</strong>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Closing tip card -->
                            <div
                                v-if="itinerary.closing_tip"
                                class="bg-gradient-to-br from-[#00ed64]/10 via-white to-[#00a842]/5 border border-[#00ed64]/30 rounded-2xl p-6 flex gap-4 shadow-sm"
                            >
                                <!-- Sparkle / star icon -->
                                <svg class="w-6 h-6 text-[#00a842] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                </svg>
                                <div>
                                    <p class="text-sm font-bold text-slate-800 mb-1">Local Tip for the Day</p>
                                    <p class="text-sm text-slate-700 leading-relaxed">{{ itinerary.closing_tip }}</p>
                                </div>
                            </div>

                            <!-- Action buttons -->
                            <div class="flex flex-wrap gap-3 items-center">
                                <!-- Save button — only for authenticated users -->
                                <button
                                    v-if="authStore.isAuthenticated"
                                    id="save-itinerary-btn"
                                    @click="handleSave"
                                    :disabled="saveLoading || saveSuccess"
                                    class="flex items-center gap-2 px-6 py-3 rounded-xl font-semibold text-sm transition-all duration-200"
                                    :class="saveSuccess
                                        ? 'bg-[#00ed64]/20 text-[#00a842] border border-[#00ed64]/30 cursor-default'
                                        : 'bg-slate-900 text-white hover:bg-slate-700 active:scale-[0.98] shadow-sm'"
                                >
                                    <template v-if="saveLoading">
                                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                                        </svg>
                                        Saving...
                                    </template>
                                    <template v-else-if="saveSuccess">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Saved to your trips
                                    </template>
                                    <template v-else>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                                        </svg>
                                        Save Itinerary
                                    </template>
                                </button>

                                <!-- Start over -->
                                <button
                                    id="start-over-btn"
                                    @click="reset"
                                    class="flex items-center gap-2 px-6 py-3 rounded-xl font-semibold text-sm text-slate-600 border border-slate-200 bg-white hover:bg-slate-50 hover:border-slate-300 transition-all duration-200 active:scale-[0.98]"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                    Start Over
                                </button>
                            </div>
                        </div>
                    </Transition>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>

<style scoped>
@keyframes kenburns {
    0%   { transform: scale(1); }
    100% { transform: scale(1.08); }
}

/* Scrollbar for place list */
.scrollbar-thin::-webkit-scrollbar        { width: 4px; }
.scrollbar-thin::-webkit-scrollbar-track  { background: #f8fafc; }
.scrollbar-thin::-webkit-scrollbar-thumb  { background: #e2e8f0; border-radius: 2px; }

/* Transitions */
.fade-enter-active, .fade-leave-active       { transition: opacity 0.4s ease; }
.fade-enter-from,  .fade-leave-to            { opacity: 0; }

.slide-up-enter-active { transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1); }
.slide-up-enter-from   { opacity: 0; transform: translateY(24px); }

.check-fade-enter-active { transition: opacity 0.2s ease, transform 0.2s ease; }
.check-fade-enter-from   { opacity: 0; transform: scale(0.7); }
.check-fade-leave-active { transition: opacity 0.15s ease; }
.check-fade-leave-to     { opacity: 0; }

/* Place card selected pulse */
.place-card:focus { outline: none; }
</style>