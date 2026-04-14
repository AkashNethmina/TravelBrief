<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { ref, onMounted } from 'vue';
import { useRoute, RouterLink } from 'vue-router';
import { useAuthStore } from '@/stores/auth';
import axiosClient from '@/axios';

const route = useRoute()
const authStore = useAuthStore()
const showVerifiedBanner = ref(false)

// Featured destinations
const destinations = ref([]);
const destLoading  = ref(true);

onMounted(async () => {
    if (route.query.verified === '1') {
        showVerifiedBanner.value = true
        authStore.fetchUser()
        setTimeout(() => { showVerifiedBanner.value = false }, 6000)
    }

    try {
        const res = await axiosClient.get('/api/destinations/featured');
        destinations.value = res.data;
    } catch {
    } finally {
        destLoading.value = false;
    }
})

const features = [
    {
        title: 'Smart Attraction Filtering',
        description: 'Filter places by categories like Nature, Wildlife, History, and Religious sites to quickly find what suits your interests.',
        icon: 'M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z'
    },
    {
        title: 'Detailed Travel Information',
        description: 'Get essential details like opening times, entry fees, dress codes, travel tips, and difficulty levels for each location.',
        icon: 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'
    },
    {
        title: 'Interactive Map View',
        description: 'Visualize all locations on a map and understand distances to plan your journey efficiently.',
        icon: 'M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7'
    },
    {
        title: 'Day-Visit Itinerary Builder',
        description: 'Select multiple attractions and generate a realistic one-day travel plan based on your preferences.',
        icon: 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'
    },
    {
        title: 'AI-Powered Trip Planning',
        description: 'Generate personalized day itineraries using AI based on your selected locations and interests.',
        icon: 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z'
    }
];

const steps = [
    { number: '01', title: 'Browse Attractions', description: 'Explore all 10 curated places around Hatharaliyadda.' },
    { number: '02', title: 'Filter by Interest', description: 'Narrow down by Nature, Wildlife, History, or Religious categories.' },
    { number: '03', title: 'View Travel Details', description: 'Check opening times, fees, dress codes, and tips.' },
    { number: '04', title: 'Build Your List', description: 'Add your favourite places to your day itinerary.' },
    { number: '05', title: 'Generate Your Plan', description: 'Get a realistic, time-efficient one-day travel plan.' },
];

const whyPoints = [
    'Centralized tourism information in one platform',
    'Realistic and time-efficient day-trip planning',
    'Accurate, up-to-date local travel data',
    'Simple interface suitable for all types of travellers',
];

const categories = [
                {
                    label: 'Nature',
                    sub: 'Forests, waterfalls & viewpoints',
                    icon: 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z'
                },
                {
                    label: 'Wildlife',
                    sub: 'Reserves & animal sanctuaries',
                    icon: 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'
                },
                {
                    label: 'History',
                    sub: 'Ancient ruins & landmarks',
                    icon: 'M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z'
                },
                {
                    label: 'Religious',
                    sub: 'Temples, shrines & sacred sites',
                    icon: 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z'
                },
            ];
</script>

<template>
    <GuestLayout>

        <transition name="slide-down">
            <div
                v-if="showVerifiedBanner"
                class="fixed top-24 left-1/2 -translate-x-1/2 z-50 flex items-center gap-3 bg-secondary text-white px-6 py-3.5 rounded-2xl shadow-2xl text-sm font-semibold"
            >
                <svg class="w-5 h-5 text-primary flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                Your email has been verified! Welcome to TravelBrief.
            </div>
        </transition>

        <div class="relative h-screen min-h-[600px] flex items-center justify-center overflow-hidden">
            <div class="absolute inset-0 z-0">
                <img
                    src="https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80"
                    alt="Hatharaliyadda landscape"
                    class="w-full h-full object-cover scale-105 animate-[kenburns_20s_ease-in-out_infinite_alternate]"
                />
                <div class="absolute inset-0 bg-gradient-to-b from-secondary/70 via-secondary/40 to-slate-50"></div>
            </div>

            <div class="relative z-10 text-center px-4 max-w-5xl mx-auto pt-20">
                <div class="inline-block mb-6 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-sm font-medium animate-fade-in-up">
                    <span class="text-primary mr-2">✦</span> Hatharaliyadda Local Attraction Planner
                </div>
                <h1 class="text-5xl md:text-7xl font-extrabold text-white tracking-tight mb-8 drop-shadow-lg animate-fade-in-up" style="animation-delay: 0.1s;">
                    Plan Your Perfect Day Trip <br />
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-[#00a842]">in Hatharaliyadda</span>
                </h1>
                <p class="text-lg md:text-xl text-white/90 mb-10 max-w-2xl mx-auto leading-relaxed drop-shadow-md animate-fade-in-up" style="animation-delay: 0.2s;">
                    Discover the best local attractions within a 25&nbsp;km radius. Filter places, explore detailed travel information, and create a realistic one-day itinerary — all in one place.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 animate-fade-in-up" style="animation-delay: 0.3s;">
                    <a href="#destinations" class="px-8 py-4 w-full sm:w-auto text-center rounded-full bg-primary text-secondary font-bold text-lg hover:bg-[#00d652] hover:shadow-[0_0_20px_rgba(0,235,91,0.4)] hover:-translate-y-1 transition-all duration-300">
                        Explore Places
                    </a>
                    <RouterLink to="/plan-my-day" class="px-8 py-4 w-full sm:w-auto text-center rounded-full bg-white/5 backdrop-blur-md border border-white/30 text-white font-bold text-lg hover:bg-white/20 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        Build Your Day Plan
                    </RouterLink>
                </div>
            </div>

        </div>

        <section class="py-20 bg-white border-b border-slate-100">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div>
                        <h2 class="text-primary font-semibold tracking-wider uppercase text-sm mb-2">The Problem We Solve</h2>
                        <h3 class="text-3xl md:text-4xl font-bold text-secondary mb-5 leading-tight">Why Use This Planner?</h3>
                        <p class="text-slate-600 text-lg mb-8 leading-relaxed">
                            Tourists often struggle to plan day trips because local travel information is scattered and incomplete. This system brings everything together into one simple platform.
                        </p>
                        <ul class="space-y-4">
                            <li
                                v-for="(point, i) in whyPoints"
                                :key="i"
                                class="flex items-center gap-3 text-slate-700 font-medium"
                            >
                                <span class="flex-shrink-0 w-6 h-6 rounded-full bg-primary/20 flex items-center justify-center">
                                    <svg class="w-3.5 h-3.5 text-primary" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </span>
                                {{ point }}
                            </li>
                        </ul>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2 bg-gradient-to-br from-primary/10 to-primary/5 rounded-2xl p-6 text-center border border-primary/20">
                            <p class="text-5xl font-extrabold text-secondary mb-1">10</p>
                            <p class="text-slate-600 font-medium">Curated Local Attractions</p>
                        </div>
                        <div class="bg-slate-50 rounded-2xl p-6 text-center border border-slate-100">
                            <p class="text-4xl font-extrabold text-secondary mb-1">25<span class="text-xl">km</span></p>
                            <p class="text-slate-600 font-medium text-sm">Coverage Radius</p>
                        </div>
                        <div class="bg-slate-50 rounded-2xl p-6 text-center border border-slate-100">
                            <p class="text-4xl font-extrabold text-secondary mb-1">1</p>
                            <p class="text-slate-600 font-medium text-sm">Perfect Day Plan</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="destinations" class="py-24 bg-slate-50 relative z-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-primary font-semibold tracking-wider uppercase text-sm mb-2">Top Picks</h2>
                    <h3 class="text-3xl md:text-4xl font-bold text-secondary mb-4">Explore Local Attractions</h3>
                    <p class="text-slate-600 text-lg">Browse 10 carefully selected places including nature, wildlife, history, and religious sites around Hatharaliyadda.</p>
                </div>

                <div v-if="destLoading" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div v-for="i in 3" :key="i" class="bg-white rounded-2xl overflow-hidden animate-pulse border border-slate-100">
                        <div class="h-56 bg-slate-200"></div>
                        <div class="p-5 space-y-3">
                            <div class="h-4 bg-slate-200 rounded w-3/4"></div>
                            <div class="h-3 bg-slate-100 rounded w-full"></div>
                        </div>
                    </div>
                </div>

                <div v-else-if="destinations.length" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <RouterLink
                        v-for="place in destinations"
                        :key="place.id"
                        :to="{ name: 'DestinationDetail', params: { slug: place.slug } }"
                        class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-slate-100 flex flex-col h-full"
                    >
                        <div class="relative h-56 overflow-hidden bg-slate-100">
                            <img
                                v-if="place.thumbnail_url"
                                :src="place.thumbnail_url"
                                :alt="place.name"
                                class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-out"
                            />
                            <div v-else class="w-full h-full flex items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200">
                                <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>

                            <div class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-sm text-xs font-semibold text-slate-700">
                                {{ place.category?.category_name }}
                            </div>
                        </div>
                        <div class="p-5 flex-grow flex flex-col">
                            <div class="flex items-center gap-2 mb-1">
                                <svg class="h-4 w-4 text-primary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <h4 class="text-lg font-bold text-secondary group-hover:text-primary transition-colors">{{ place.name }}</h4>
                            </div>
                            <p class="text-slate-500 text-sm mb-4 flex-grow line-clamp-2">{{ place.description }}</p>
                            <div class="flex items-center justify-between text-xs text-slate-400">
                                <span>{{ place.distance_km }} km away</span>
                                <span class="text-primary font-semibold flex items-center gap-1 group-hover:gap-2 transition-all">
                                    Explore
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </RouterLink>
                </div>

                <div class="text-center mt-12">
                    <RouterLink
                        :to="{ name: 'Destinations' }"
                        class="inline-flex items-center text-secondary font-semibold hover:text-primary transition-colors group"
                    >
                        See All Attractions
                        <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </RouterLink>
                </div>
            </div>
        </section>

        <section id="about" class="py-24 bg-white relative overflow-hidden">
 
        <!-- Decorative background blobs -->
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-primary/5 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-primary/5 rounded-full blur-3xl pointer-events-none"></div>
 
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
 
            <!-- Section label + heading -->
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-primary font-semibold tracking-wider uppercase text-sm mb-2">About the Project</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-secondary mb-5 leading-tight">
                    What Is TravelBrief?
                </h3>
                <p class="text-slate-600 text-lg leading-relaxed">
                    TravelBrief is a web-based local tourism information and day-trip planning system built for the Hatharaliyadda area in Sri Lanka's Kandy District. It was developed to solve a real problem — the lack of a single, reliable source of travel information for visitors to this region.
                </p>
            </div>
 
            <!-- Two-column layout: story + image -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center mb-20">
 
                <!-- Left: Story text -->
                <div class="space-y-6 text-slate-600 text-base leading-relaxed">
                    <p>
                        Hatharaliyadda is home to a rich mix of natural landscapes, wildlife, historic landmarks, and sacred religious sites. Yet for most visitors, finding accurate, up-to-date information about these places — including opening hours, entry fees, dress requirements, and travel tips — meant searching across multiple unreliable sources.
                    </p>
                    <p>
                        TravelBrief was built to change that. The platform brings together <strong class="text-secondary font-semibold">10 carefully curated attractions</strong> within a <strong class="text-secondary font-semibold">25&nbsp;km radius</strong> of Hatharaliyadda, presenting everything a traveller needs in one clean, easy-to-use interface.
                    </p>
                    <p>
                        Beyond simply listing places, TravelBrief helps you <strong class="text-secondary font-semibold">plan a complete one-day itinerary</strong> — selecting attractions that interest you, understanding how long each visit takes, and generating a realistic schedule you can actually follow.
                    </p>
 
                    <!-- Inline stat row -->
                    <div class="grid grid-cols-3 gap-4 pt-4">
                        <div class="text-center bg-slate-50 rounded-2xl py-5 px-3 border border-slate-100">
                            <p class="text-3xl font-extrabold text-secondary">10</p>
                            <p class="text-xs text-slate-500 mt-1 font-medium">Local Attractions</p>
                        </div>
                        <div class="text-center bg-slate-50 rounded-2xl py-5 px-3 border border-slate-100">
                            <p class="text-3xl font-extrabold text-secondary">25<span class="text-lg">km</span></p>
                            <p class="text-xs text-slate-500 mt-1 font-medium">Coverage Radius</p>
                        </div>
                        <div class="text-center bg-slate-50 rounded-2xl py-5 px-3 border border-slate-100">
                            <p class="text-3xl font-extrabold text-secondary">4</p>
                            <p class="text-xs text-slate-500 mt-1 font-medium">Place Categories</p>
                        </div>
                    </div>
                </div>
 
                <!-- Right: Image with overlay badge -->
                <div class="relative">
                    <div class="absolute inset-0 bg-primary/15 rounded-3xl transform -rotate-2 scale-105"></div>
                    <img
                        src="https://images.unsplash.com/photo-1586348943529-beaae6c28db9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        alt="Scenic view near Hatharaliyadda"
                        class="relative rounded-3xl shadow-2xl z-10 w-full object-cover h-[420px]"
                    />
                    <!-- Floating label -->
                    <div class="absolute -bottom-5 -right-5 bg-white px-5 py-4 rounded-2xl shadow-xl z-20 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-secondary font-bold text-sm">Hatharaliyadda</p>
                            <p class="text-slate-500 text-xs">Kandy District, Sri Lanka</p>
                        </div>
                    </div>
                </div>
            </div>
 
            <!-- Categories strip -->
            <div class="border-t border-slate-100 pt-16">
                <p class="text-center text-sm font-semibold text-slate-400 uppercase tracking-widest mb-10">Browse by Category</p>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                    <div
                        v-for="cat in categories"
                        :key="cat.label"
                        class="group flex flex-col items-center gap-3 p-6 rounded-2xl bg-slate-50 border border-slate-100 hover:border-primary/30 hover:bg-primary/5 transition-all duration-300 cursor-pointer hover:-translate-y-1"
                    >
                        <div class="w-12 h-12 rounded-full bg-white shadow-sm flex items-center justify-center group-hover:bg-primary/10 transition-colors border border-slate-100">
                            <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" :d="cat.icon" />
                            </svg>
                        </div>
                        <div class="text-center">
                            <p class="font-bold text-secondary text-sm group-hover:text-primary transition-colors">{{ cat.label }}</p>
                            <p class="text-slate-400 text-xs mt-0.5">{{ cat.sub }}</p>
                        </div>
                    </div>
                </div>
            </div>
 
        </div>
    </section>

        <section class="py-24 bg-white border-y border-slate-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-primary font-semibold tracking-wider uppercase text-sm mb-2">What We Offer</h2>
                    <h3 class="text-3xl md:text-4xl font-bold text-secondary mb-4">Everything You Need to Plan</h3>
                    <p class="text-slate-600 text-lg">All the tools to make your day trip simple, informed, and memorable.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div
                        v-for="(feature, index) in features"
                        :key="index"
                        class="group bg-slate-50 hover:bg-primary/5 border border-slate-100 hover:border-primary/20 rounded-2xl p-7 transition-all duration-300 hover:-translate-y-1 hover:shadow-md"
                    >
                        <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-primary/10 text-primary mb-5 group-hover:bg-primary/20 transition-colors">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="feature.icon" />
                            </svg>
                        </div>
                        <h4 class="text-lg font-bold text-secondary mb-2">{{ feature.title }}</h4>
                        <p class="text-slate-600 text-sm leading-relaxed">{{ feature.description }}</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-24 bg-slate-50">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-16">
                    <h2 class="text-primary font-semibold tracking-wider uppercase text-sm mb-2">Simple Steps</h2>
                    <h3 class="text-3xl md:text-4xl font-bold text-secondary mb-4">How It Works</h3>
                    <p class="text-slate-600 text-lg">From discovery to a full day plan in just five easy steps.</p>
                </div>

                <div class="relative">

                    <div class="hidden lg:block absolute top-8 left-[calc(10%+1.5rem)] right-[calc(10%+1.5rem)] h-0.5 bg-primary/20"></div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-5 gap-8">
                        <div
                            v-for="step in steps"
                            :key="step.number"
                            class="flex flex-col items-center text-center"
                        >
                            <div class="relative w-16 h-16 rounded-full bg-white border-2 border-primary/30 flex items-center justify-center mb-4 shadow-sm z-10">
                                <span class="text-primary font-extrabold text-lg">{{ step.number }}</span>
                            </div>
                            <h4 class="font-bold text-secondary mb-1 text-sm">{{ step.title }}</h4>
                            <p class="text-slate-500 text-xs leading-relaxed">{{ step.description }}</p>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-14">
                    <RouterLink
                        :to="{ name: 'Destinations' }"
                        class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-primary text-secondary font-bold text-base hover:bg-[#00d652] hover:shadow-[0_0_20px_rgba(0,235,91,0.4)] hover:-translate-y-1 transition-all duration-300"
                    >
                        Start Exploring Now
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </RouterLink>
                </div>
            </div>
        </section>

        <section class="py-20 bg-secondary relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="grid-pattern" width="40" height="40" patternUnits="userSpaceOnUse">
                            <path d="M 40 0 L 0 0 0 40" fill="none" stroke="currentColor" stroke-width="1" />
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#grid-pattern)" />
                </svg>
            </div>
            <div class="max-w-4xl mx-auto px-4 text-center relative z-10">
                <h2 class="text-4xl font-bold text-white mb-6">Start Planning Your Day Now</h2>
                <p class="text-xl text-white/80 mb-10">Create a simple, realistic travel plan and explore the best of Hatharaliyadda in just one day.</p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <RouterLink
                        :to="{ name: 'Destinations' }"
                        class="px-8 py-4 rounded-full bg-primary text-secondary font-bold text-lg hover:bg-[#00d652] hover:shadow-[0_0_20px_rgba(0,235,91,0.4)] hover:-translate-y-1 transition-all duration-300"
                    >
                        Explore Places
                    </RouterLink>
                    <RouterLink
                        to="/itinerary"
                        class="px-8 py-4 rounded-full bg-white/10 text-white font-bold text-lg hover:bg-white/20 transition-all duration-300 border border-white/20"
                    >
                        Build Itinerary
                    </RouterLink>
                </div>
            </div>
        </section>

        <component :is="'style'">
            @keyframes kenburns {
                0% { transform: scale(1); }
                100% { transform: scale(1.1); }
            }
            .animate-\[kenburns_20s_ease-in-out_infinite_alternate\] {
                animation: kenburns 20s ease-in-out infinite alternate;
            }
            @keyframes fade-in-up {
                0% { opacity: 0; transform: translateY(20px); }
                100% { opacity: 1; transform: translateY(0); }
            }
            .animate-fade-in-up {
                animation: fade-in-up 1s ease-out forwards;
                opacity: 0;
            }
            .line-clamp-2 {
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
        </component>
    </GuestLayout>
</template>