<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import DashboardLayout from '@/Layouts/DashboardLayout.vue'
import axiosClient from '@/axios'

const router = useRouter()
const route  = useRoute()

//State
const itineraries   = ref([])
const loading       = ref(true)
const error         = ref(null)

// Detail view state
const selected      = ref(null)   
const detailLoading = ref(false)
const detailError   = ref(null)

const deleteLoading = ref(null)   

//Load list
onMounted(async () => {
    await loadList()
    const openId = route.query.open
    if (openId) openDetail(Number(openId))
})

async function loadList() {
    loading.value = true
    error.value   = null
    try {
        const res = await axiosClient.get('/api/user/dashboard')
        itineraries.value = res.data.itineraries
    } catch {
        error.value = 'Could not load itineraries.'
    } finally {
        loading.value = false
    }
}

// Open detail
async function openDetail(id) {
    detailLoading.value = true
    detailError.value   = null
    selected.value      = null
    try {
        const res = await axiosClient.get(`/api/user/itineraries/${id}`)
        selected.value = res.data
    } catch {
        detailError.value = 'Could not load itinerary details.'
    } finally {
        detailLoading.value = false
    }
}

function closeDetail() {
    selected.value    = null
    detailError.value = null
}

//Delete
async function deleteItinerary(id) {
    if (!confirm('Delete this itinerary? This cannot be undone.')) return
    deleteLoading.value = id
    try {
        await axiosClient.delete(`/api/user/itineraries/${id}`)
        itineraries.value = itineraries.value.filter(it => it.id !== id)
        if (selected.value?.id === id) selected.value = null
    } catch {
        alert('Could not delete the itinerary.')
    } finally {
        deleteLoading.value = null
    }
}

// Helpers
function formatDate(str) {
    if (!str) return '—'
    return new Date(str).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
}

function stopDotColor(order) {
    const hues = ['#00ed64', '#3b82f6', '#f59e0b', '#8b5cf6', '#ec4899',
                  '#06b6d4', '#10b981', '#f97316', '#6366f1', '#14b8a6']
    return hues[(order - 1) % hues.length]
}

const hasFeasibilityWarning = computed(() => {
    const note = selected.value?.ai_result?.feasibility_note
    return note && note !== 'null' && note.trim() !== ''
})
</script>

<template>
    <DashboardLayout>
        <template #breadcrumb>
            <div>
                <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">My Account</p>
                <h1 class="text-lg font-semibold text-slate-800">Saved Itineraries</h1>
            </div>
        </template>

        <div class="space-y-6">

            <div class="flex items-center justify-between gap-4 flex-wrap">
                <p class="text-sm text-slate-500">
                    {{ itineraries.length }} saved
                    {{ itineraries.length === 1 ? 'itinerary' : 'itineraries' }}
                </p>
                <RouterLink
                    to="/plan-my-day"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#00ed64] text-slate-900 text-sm font-bold hover:bg-[#00d652] hover:shadow-md transition-all"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Plan a New Day
                </RouterLink>
            </div>

            <div v-if="error" class="bg-red-50 border border-red-200 text-red-700 rounded-xl px-5 py-4 text-sm">
                {{ error }}
            </div>

            <div v-if="loading" class="space-y-3">
                <div v-for="i in 4" :key="i" class="h-20 bg-white rounded-2xl shadow-sm animate-pulse border border-slate-100" />
            </div>

            <div
                v-else-if="!loading && itineraries.length === 0"
                class="flex flex-col items-center justify-center py-20 text-center bg-white rounded-2xl border border-dashed border-slate-200 shadow-sm"
            >
                <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                    </svg>
                </div>
                <h3 class="text-slate-700 font-semibold text-base mb-1.5">No saved itineraries yet</h3>
                <p class="text-slate-500 text-sm max-w-xs mb-5">Generate a day plan and save it to revisit it anytime.</p>
                <RouterLink
                    to="/plan-my-day"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#00ed64] text-slate-900 text-sm font-bold hover:bg-[#00d652] hover:shadow-md transition-all"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3l1.5 4.5L11 9l-4.5 1.5L5 15l-1.5-4.5L-1 9l4.5-1.5L5 3z"/>
                    </svg>
                    Plan My Day
                </RouterLink>
            </div>

            <div v-else class="grid grid-cols-1 lg:grid-cols-5 gap-6 items-start">

                <div class="lg:col-span-2 space-y-2">
                    <button
                        v-for="it in itineraries"
                        :key="it.id"
                        @click="openDetail(it.id)"
                        class="w-full text-left bg-white rounded-2xl border shadow-sm p-4 flex items-center gap-4 transition-all duration-200 group"
                        :class="selected?.id === it.id
                            ? 'border-[#00ed64] shadow-[#00ed64]/10 shadow-md'
                            : 'border-slate-100 hover:border-slate-300 hover:shadow-md'"
                    >
                        <div
                            class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0 transition-colors"
                            :class="it.is_ai_generated ? 'bg-violet-100' : 'bg-[#00ed64]/15'"
                        >
                            <svg v-if="it.is_ai_generated" class="w-5 h-5 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                            </svg>
                            <svg v-else class="w-5 h-5 text-[#00b84f]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
                            </svg>
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-0.5">
                                <p class="text-sm font-semibold text-slate-800 truncate">{{ it.plan_name }}</p>
                                <span v-if="it.is_ai_generated" class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-violet-100 text-violet-600 shrink-0">AI</span>
                            </div>
                            <p class="text-xs text-slate-500">{{ it.place_count }} stop{{ it.place_count !== 1 ? 's' : '' }} · {{ formatDate(it.created_at) }}</p>
                        </div>

                        <div class="flex items-center gap-2 flex-shrink-0">
                            <button
                                @click.stop="deleteItinerary(it.id)"
                                :disabled="deleteLoading === it.id"
                                class="w-7 h-7 rounded-lg flex items-center justify-center text-slate-300 hover:text-red-500 hover:bg-red-50 transition-colors opacity-0 group-hover:opacity-100"
                                title="Delete"
                            >
                                <svg v-if="deleteLoading !== it.id" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                <svg v-else class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                                </svg>
                            </button>

                            <svg class="w-4 h-4 text-slate-300 group-hover:text-slate-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                    </button>
                </div>

                <div class="lg:col-span-3">

                    <div v-if="detailLoading" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8 space-y-5 animate-pulse">
                        <div class="h-6 bg-slate-200 rounded-xl w-3/4" />
                        <div class="h-4 bg-slate-100 rounded w-full" />
                        <div class="h-4 bg-slate-100 rounded w-5/6" />
                        <div v-for="i in 3" :key="i" class="flex gap-4 mt-4">
                            <div class="w-10 h-10 rounded-full bg-slate-200 flex-shrink-0" />
                            <div class="flex-1 space-y-2 pt-1">
                                <div class="h-4 bg-slate-200 rounded w-1/2" />
                                <div class="h-3 bg-slate-100 rounded w-full" />
                                <div class="h-3 bg-slate-100 rounded w-4/5" />
                            </div>
                        </div>
                    </div>

                    <div v-else-if="detailError" class="bg-red-50 border border-red-200 text-red-700 rounded-2xl px-5 py-4 text-sm">
                        {{ detailError }}
                    </div>

                    <div
                        v-else-if="!selected"
                        class="flex flex-col items-center justify-center min-h-[320px] text-center bg-white rounded-2xl border-2 border-dashed border-slate-200 p-10"
                    >
                        <div class="w-14 h-14 rounded-2xl bg-[#00ed64]/10 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7 text-[#00a842]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5"/>
                            </svg>
                        </div>
                        <p class="text-slate-500 text-sm">Select an itinerary from the list to view its full details.</p>
                    </div>

                    <Transition name="slide-up">
                        <div v-if="selected && !detailLoading" class="space-y-5">

                            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                                <div class="h-2 bg-gradient-to-r from-[#00ed64] via-[#00c853] to-[#00a842]" />
                                <div class="p-6">
                                    <div class="flex items-start justify-between gap-3 flex-wrap mb-1">
                                        <div class="flex-1 min-w-0">
                                            <p class="text-[#00a842] text-xs font-semibold uppercase tracking-widest mb-1">AI-Generated Itinerary</p>
                                            <h2 class="text-xl font-extrabold text-slate-900 leading-tight">{{ selected.ai_result?.itinerary_title ?? selected.plan_name }}</h2>
                                        </div>
                                        <button @click="closeDetail" class="text-slate-400 hover:text-slate-600 lg:hidden">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="flex flex-wrap gap-2 mt-3 mb-4">
                                        <span v-if="selected.ai_result?.start_time" class="text-xs bg-slate-100 text-slate-600 px-3 py-1.5 rounded-full font-medium flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            {{ selected.ai_result.start_time }} – {{ selected.ai_result.estimated_end_time }}
                                        </span>
                                        <span v-if="selected.ai_result?.total_driving_minutes" class="text-xs bg-blue-50 text-blue-700 px-3 py-1.5 rounded-full font-medium flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16H6l-2-6h15l-1 6zM5 10V7a1 1 0 011-1h2l2 3H5z"/></svg>
                                            {{ selected.ai_result.total_driving_minutes }} min driving
                                        </span>
                                        <span class="text-xs bg-slate-50 text-slate-500 px-3 py-1.5 rounded-full font-medium">
                                            Saved {{ formatDate(selected.created_at) }}
                                        </span>
                                    </div>

                                    <p class="text-sm text-slate-600 leading-relaxed">{{ selected.ai_result?.summary }}</p>

                                    <div
                                        v-if="hasFeasibilityWarning"
                                        class="mt-4 flex items-start gap-2.5 bg-amber-50 border border-amber-200 rounded-xl px-4 py-3"
                                    >
                                        <svg class="w-4 h-4 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                                        </svg>
                                        <p class="text-sm text-amber-800 leading-relaxed">{{ selected.ai_result.feasibility_note }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                                <h3 class="text-sm font-bold text-slate-800 mb-6">Day Timeline</h3>

                                <div class="relative">
                                    <div class="absolute left-5 top-0 bottom-0 w-0.5 bg-slate-100" />
                                    <div class="space-y-0">
                                        <template v-for="(stop, idx) in selected.ai_result?.stops" :key="stop.order">

                                            <div class="relative flex gap-5 pb-8">
                                                <div class="flex-shrink-0 z-10">
                                                    <div
                                                        class="w-10 h-10 rounded-full border-4 border-white shadow-md flex items-center justify-center text-white text-xs font-bold"
                                                        :style="`background:${stopDotColor(stop.order)}`"
                                                    >{{ stop.order }}</div>
                                                </div>
                                                <div class="flex-1 min-w-0 bg-slate-50 rounded-2xl p-4 border border-slate-100">
                                                    <h4 class="font-bold text-slate-900 text-sm leading-snug mb-1">{{ stop.place_name }}</h4>
                                                    <div class="flex flex-wrap gap-2 mb-3">
                                                        <span class="text-xs font-semibold bg-slate-200 text-slate-700 px-2.5 py-1 rounded-full flex items-center gap-1">
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                            {{ stop.arrival_time }} – {{ stop.departure_time }}
                                                        </span>
                                                        <span class="text-xs font-medium bg-white border border-slate-200 text-slate-500 px-2.5 py-1 rounded-full">~{{ stop.estimated_duration_minutes }} min</span>
                                                    </div>

                                                    <p class="text-sm text-slate-700 leading-relaxed mb-3">{{ stop.highlights }}</p>

                                                    <div v-if="stop.practical_tips" class="flex gap-2.5 bg-blue-50 border border-blue-100 rounded-xl px-3.5 py-3 mb-3">
                                                        <svg class="w-4 h-4 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m1.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                                                        <p class="text-xs text-blue-800 leading-relaxed">{{ stop.practical_tips }}</p>
                                                    </div>

                                                    <div v-if="stop.time_sensitive_note && stop.time_sensitive_note !== 'null'" class="flex gap-2.5 bg-orange-50 border border-orange-200 rounded-xl px-3.5 py-3 mb-3">
                                                        <svg class="w-4 h-4 text-orange-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118zM6.343 4.343l-1.414-1.414M19.071 4.343l1.414-1.414"/></svg>
                                                        <p class="text-xs text-orange-800 font-medium leading-relaxed">{{ stop.time_sensitive_note }}</p>
                                                    </div>

                                                    <div v-if="stop.travel_note && stop.travel_note !== ''" class="flex gap-2 text-xs text-slate-400 items-start mt-2 pt-2 border-t border-slate-100">
                                                        <svg class="w-3.5 h-3.5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16H6l-2-6h15l-1 6zM5 10V7a1 1 0 011-1h2l2 3H5z"/></svg>
                                                        <span>{{ stop.travel_note }}</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div
                                                v-if="selected.ai_result?.meal_break && idx === Math.floor((selected.ai_result?.stops?.length ?? 0) / 2) - 1"
                                                class="relative flex gap-5 pb-8"
                                            >
                                                <div class="flex-shrink-0 z-10">
                                                    <div class="w-10 h-10 rounded-full border-4 border-white shadow-md flex items-center justify-center" style="background:#fed7aa;">
                                                        <svg class="w-5 h-5 text-orange-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v6c0 1.657 1.343 3 3 3s3-1.343 3-3V3M6 12v9M15 3v18M19 3v4a2 2 0 01-2 2h-1v11"/></svg>
                                                    </div>
                                                </div>
                                                <div class="flex-1 bg-orange-50 border border-orange-200 rounded-2xl p-4">
                                                    <div class="flex items-center gap-2 mb-1.5 flex-wrap">
                                                        <h4 class="font-bold text-orange-900 text-sm">Lunch Break</h4>
                                                        <span class="text-xs font-semibold bg-orange-200 text-orange-800 px-2.5 py-1 rounded-full flex items-center gap-1">
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                            {{ selected.ai_result.meal_break.suggested_time }}
                                                        </span>
                                                    </div>
                                                    <p class="text-sm text-orange-800 flex items-center gap-1.5">
                                                        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                        <strong>{{ selected.ai_result.meal_break.location_suggestion }}</strong>
                                                    </p>
                                                    <p class="text-xs text-orange-700 mt-1">{{ selected.ai_result.meal_break.food_suggestion }}</p>
                                                </div>
                                            </div>

                                        </template>

                                        <div class="relative flex gap-5">
                                            <div class="flex-shrink-0 z-10">
                                                <div class="w-10 h-10 rounded-full border-4 border-white shadow-md bg-slate-200 flex items-center justify-center">
                                                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                                </div>
                                            </div>
                                            <div class="flex-1 flex items-center">
                                                <p class="text-sm text-slate-500 font-medium">
                                                    Back in Hatharaliyadda by <strong class="text-slate-700">{{ selected.ai_result?.estimated_end_time }}</strong>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div
                                v-if="selected.ai_result?.closing_tip"
                                class="bg-gradient-to-br from-[#00ed64]/10 via-white to-[#00a842]/5 border border-[#00ed64]/30 rounded-2xl p-5 flex gap-4 shadow-sm"
                            >
                                <svg class="w-5 h-5 text-[#00a842] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                                <div>
                                    <p class="text-sm font-bold text-slate-800 mb-1">Local Tip for the Day</p>
                                    <p class="text-sm text-slate-700 leading-relaxed">{{ selected.ai_result.closing_tip }}</p>
                                </div>
                            </div>
                            
                            <div class="flex justify-end">
                                <button
                                    @click="deleteItinerary(selected.id)"
                                    :disabled="deleteLoading === selected.id"
                                    class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-red-600 border border-red-200 bg-red-50 hover:bg-red-100 hover:border-red-300 transition-all"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Delete Itinerary
                                </button>
                            </div>

                        </div>
                    </Transition>

                </div>
            </div>

        </div>
    </DashboardLayout>
</template>

<style scoped>
.slide-up-enter-active { transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
.slide-up-enter-from   { opacity: 0; transform: translateY(16px); }
</style>
