<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { ref, computed, onMounted } from 'vue';
import { useRoute, RouterLink } from 'vue-router';
import axiosClient from '@/axios';

const route = useRoute();
const place   = ref(null);
const loading = ref(true);
const error   = ref(null);

// Lightbox
const lightboxOpen  = ref(false);
const lightboxIndex = ref(0);

// ── Fetch ────────────────────────────────────────────────────────────────────
onMounted(async () => {
    try {
        const res = await axiosClient.get(`/api/destinations/${route.params.slug}`);
        place.value = res.data;
    } catch (e) {
        error.value = e.response?.status === 404
            ? 'Destination not found.'
            : 'Failed to load destination.';
    } finally {
        loading.value = false;
    }
});

// ── Computed ──────────────────────────────────────────────────────────────────
const allImages = computed(() => {
    if (!place.value) return [];
    const imgs = [];
    if (place.value.thumbnail_url) {
        imgs.push({ url: place.value.thumbnail_url, caption: place.value.name });
    }
    (place.value.images ?? []).forEach(i => imgs.push({ url: i.image_url, caption: i.caption || '' }));
    return imgs;
});

const mainImage = computed(() => allImages.value[0] ?? null);
const galleryImages = computed(() => allImages.value.slice(1));

const difficultyColors = {
    Easy:     { bg: '#dcfce7', text: '#15803d' },
    Moderate: { bg: '#fef9c3', text: '#a16207' },
    Hard:     { bg: '#fed7aa', text: '#c2410c' },
    Expert:   { bg: '#fecaca', text: '#b91c1c' },
};

function openLightbox(index) {
    lightboxIndex.value = index;
    lightboxOpen.value  = true;
}
function closeLightbox() { lightboxOpen.value = false; }
function prevImage() { lightboxIndex.value = (lightboxIndex.value - 1 + allImages.value.length) % allImages.value.length; }
function nextImage() { lightboxIndex.value = (lightboxIndex.value + 1) % allImages.value.length; }
</script>

<template>
    <GuestLayout>
        <!-- Loading skeleton -->
        <div v-if="loading" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16 animate-pulse space-y-6">
            <div class="h-72 bg-slate-200 rounded-3xl"></div>
            <div class="h-8 bg-slate-200 rounded w-1/2"></div>
            <div class="h-4 bg-slate-100 rounded w-full"></div>
            <div class="h-4 bg-slate-100 rounded w-5/6"></div>
            <div class="h-4 bg-slate-100 rounded w-4/6"></div>
        </div>

        <!-- Error -->
        <div v-else-if="error" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-24 text-center">
            <div class="w-16 h-16 rounded-2xl bg-red-50 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                </svg>
            </div>
            <h2 class="text-xl font-bold text-slate-700 mb-2">{{ error }}</h2>
            <RouterLink :to="{ name: 'Destinations' }" class="text-[#00a842] font-semibold hover:underline text-sm">
                ← Back to Destinations
            </RouterLink>
        </div>

        <!-- Content -->
        <template v-else-if="place">

            <!-- Hero Image -->
            <div class="relative w-full h-80 md:h-[480px] overflow-hidden bg-slate-200 cursor-pointer" @click="openLightbox(0)">
                <img
                    v-if="mainImage"
                    :src="mainImage.url"
                    :alt="place.name"
                    class="w-full h-full object-cover"
                />
                <div v-else class="w-full h-full flex items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200">
                    <svg class="w-16 h-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <!-- Gradient overlay -->
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent pointer-events-none"></div>

                <!-- Breadcrumb inside hero -->
                <div class="absolute top-5 left-5 flex items-center gap-2 text-white/80 text-sm">
                    <RouterLink :to="{ name: 'Destinations' }" class="hover:text-white transition-colors">Destinations</RouterLink>
                    <svg class="w-4 h-4 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                    <span class="text-white font-medium truncate max-w-[200px]">{{ place.name }}</span>
                </div>

                <!-- Photo count pill -->
                <div v-if="allImages.length > 1" class="absolute bottom-4 right-4 flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-black/50 backdrop-blur-sm text-white text-xs font-medium">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    View all {{ allImages.length }} photos
                </div>
            </div>

            <!-- Main content -->
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

                    <!-- Left: Details -->
                    <div class="lg:col-span-2 space-y-8">

                        <!-- Title + badges -->
                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-3">
                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#00ed64]/10 text-[#00a842] text-xs font-semibold">
                                    {{ place.category?.category_name }}
                                </span>
                                <span
                                    v-if="place.trail_difficulty"
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold"
                                    :style="`background:${difficultyColors[place.trail_difficulty]?.bg};color:${difficultyColors[place.trail_difficulty]?.text}`"
                                >
                                    {{ place.trail_difficulty }} Trail
                                </span>
                            </div>
                            <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 leading-tight">{{ place.name }}</h1>
                            <div class="flex items-center gap-4 mt-3 text-sm text-slate-500">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-[#00a842]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    {{ place.distance_km }} km away
                                </span>
                            </div>
                        </div>

                        <!-- Description -->
                        <div>
                            <h2 class="text-lg font-bold text-slate-800 mb-3">About this place</h2>
                            <p class="text-slate-600 leading-relaxed text-base whitespace-pre-line">{{ place.description }}</p>
                        </div>

                        <!-- Travel Tips -->
                        <div v-if="place.travel_tips">
                            <h2 class="text-lg font-bold text-slate-800 mb-3 flex items-center gap-2">
                                <svg class="w-5 h-5 text-[#00a842]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                </svg>
                                Travel Tips
                            </h2>
                            <div class="bg-[#00ed64]/5 border border-[#00ed64]/20 rounded-2xl p-5">
                                <p class="text-slate-700 text-sm leading-relaxed whitespace-pre-line">{{ place.travel_tips }}</p>
                            </div>
                        </div>

                        <!-- Gallery -->
                        <div v-if="galleryImages.length">
                            <h2 class="text-lg font-bold text-slate-800 mb-3">Gallery</h2>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                <div
                                    v-for="(img, i) in galleryImages"
                                    :key="i"
                                    class="aspect-square rounded-xl overflow-hidden cursor-pointer group"
                                    @click="openLightbox(i + 1)"
                                >
                                    <img
                                        :src="img.url"
                                        :alt="img.caption || 'Gallery image'"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                    />
                                </div>
                            </div>
                        </div>

                        <!-- Embedded Map -->
                        <div>
                            <h2 class="text-lg font-bold text-slate-800 mb-3">Location</h2>
                            <div class="rounded-2xl overflow-hidden border border-slate-100 shadow-sm" style="height:300px;">
                                <iframe
                                    :src="`https://maps.google.com/maps?q=${encodeURIComponent(place.name + ', Sri Lanka')}&output=embed&z=14`"
                                    class="w-full h-full border-0"
                                    loading="lazy"
                                    allowfullscreen
                                    referrerpolicy="no-referrer-when-downgrade"
                                    title="Map location"
                                ></iframe>
                            </div>
                            <a
                                v-if="place.map_link"
                                :href="place.map_link"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="mt-3 flex items-center justify-center gap-2 w-full py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-sm transition-all hover:-translate-y-0.5 active:scale-95"
                            >
                                <svg class="w-4 h-4 text-[#00a842]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                                Open in Google Maps
                            </a>
                        </div>
                    </div>

                    <!-- Right: Info sidebar -->
                    <div class="space-y-4">
                        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 space-y-4 sticky top-20">
                            <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wider">Quick Info</h3>

                            <!-- Entry Fee -->
                            <div v-if="place.entry_fee" class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-lg bg-[#00ed64]/10 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-[#00a842]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400 font-medium">Entry Fee</p>
                                    <p class="text-sm text-slate-700 font-semibold mt-0.5">{{ place.entry_fee }}</p>
                                </div>
                            </div>

                            <!-- Opening Times -->
                            <div v-if="place.opening_times" class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400 font-medium">Opening Times</p>
                                    <p class="text-sm text-slate-700 font-semibold mt-0.5">{{ place.opening_times }}</p>
                                </div>
                            </div>

                            <!-- Dress Code -->
                            <div v-if="place.dress_code" class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-lg bg-purple-50 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400 font-medium">Dress Code</p>
                                    <p class="text-sm text-slate-700 font-semibold mt-0.5">{{ place.dress_code }}</p>
                                </div>
                            </div>

                            <!-- Photography Rules -->
                            <div v-if="place.photography_rules" class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-lg bg-amber-50 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400 font-medium">Photography</p>
                                    <p class="text-sm text-slate-700 font-semibold mt-0.5">{{ place.photography_rules }}</p>
                                </div>
                            </div>

                            <div v-if="place.map_link" class="border-t border-slate-100 pt-4">
                                <a
                                    :href="place.map_link"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl bg-[#00ed64] hover:bg-[#00d652] text-slate-900 font-bold text-sm transition-all hover:-translate-y-0.5 active:scale-95"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    Open in Maps
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <!-- ── Lightbox ─────────────────────────────────────────────────────────── -->
        <Teleport to="body">
            <Transition name="lightbox">
                <div
                    v-if="lightboxOpen"
                    class="fixed inset-0 z-50 bg-black/95 flex items-center justify-center p-4"
                    @click.self="closeLightbox"
                    @keydown.esc="closeLightbox"
                >
                    <!-- Close -->
                    <button
                        @click="closeLightbox"
                        class="absolute top-4 right-4 p-2 rounded-full bg-white/10 hover:bg-white/20 text-white transition-colors"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>

                    <!-- Prev -->
                    <button
                        v-if="allImages.length > 1"
                        @click="prevImage"
                        class="absolute left-4 p-3 rounded-full bg-white/10 hover:bg-white/20 text-white transition-colors"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>

                    <!-- Image -->
                    <div class="max-w-4xl max-h-[80vh] w-full flex flex-col items-center gap-3">
                        <img
                            :key="lightboxIndex"
                            :src="allImages[lightboxIndex]?.url"
                            :alt="allImages[lightboxIndex]?.caption"
                            class="max-h-[75vh] w-auto rounded-xl object-contain"
                        />
                        <p v-if="allImages[lightboxIndex]?.caption" class="text-white/70 text-sm text-center">
                            {{ allImages[lightboxIndex].caption }}
                        </p>
                        <p class="text-white/40 text-xs">{{ lightboxIndex + 1 }} / {{ allImages.length }}</p>
                    </div>

                    <!-- Next -->
                    <button
                        v-if="allImages.length > 1"
                        @click="nextImage"
                        class="absolute right-4 p-3 rounded-full bg-white/10 hover:bg-white/20 text-white transition-colors"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>
            </Transition>
        </Teleport>


    </GuestLayout>
</template>

<style scoped>
.lightbox-enter-active,
.lightbox-leave-active {
    transition: opacity 0.2s ease;
}

.lightbox-enter-from,
.lightbox-leave-to {
    opacity: 0;
}
</style>
