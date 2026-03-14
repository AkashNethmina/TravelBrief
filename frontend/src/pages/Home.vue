<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import PrimaryButton from '@/components/PrimaryButton.vue';
import SecondaryButton from '@/components/SecondaryButton.vue';
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const route = useRoute()
const authStore = useAuthStore()
const showVerifiedBanner = ref(false)

onMounted(() => {
    if (route.query.verified === '1') {
        showVerifiedBanner.value = true
        // Refresh user to reflect email_verified_at change
        authStore.fetchUser()
        setTimeout(() => { showVerifiedBanner.value = false }, 6000)
    }
})

const destinations = [
    {
        id: 1,
        title: 'Bali, Indonesia',
        description: 'Experience tropical paradise with pristine beaches and vibrant culture.',
        image: 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
        price: 'From $899'
    },
    {
        id: 2,
        title: 'Swiss Alps',
        description: 'Breathtaking mountain views and world-class skiing destinations.',
        image: 'https://images.unsplash.com/photo-1531366936337-779163f4b4e9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
        price: 'From $1,299'
    },
    {
        id: 3,
        title: 'Maldives',
        description: 'Crystal clear waters and luxurious overwater bungalows.',
        image: 'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
        price: 'From $1,599'
    },
    {
        id: 4,
        title: 'Kyoto, Japan',
        description: 'Ancient temples, beautiful gardens, and traditional tea houses.',
        image: 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
        price: 'From $1,099'
    }
];

const features = [
    {
        title: 'Expert Guides',
        description: 'Our knowledgeable local guides ensure you experience the best of every destination.',
        icon: 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z'
    },
    {
        title: 'Best Prices',
        description: 'We guarantee the most competitive rates for luxury travel experiences without compromise.',
        icon: 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'
    },
    {
        title: '24/7 Support',
        description: 'Our dedicated team is always available to assist you throughout your journey.',
        icon: 'M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z'
    }
];
</script>

<template>
    <GuestLayout>

        <!-- Email verified toast -->
        <transition name="slide-down">
            <div
                v-if="showVerifiedBanner"
                class="fixed top-24 left-1/2 -translate-x-1/2 z-50 flex items-center gap-3 bg-secondary text-white px-6 py-3.5 rounded-2xl shadow-2xl text-sm font-semibold"
            >
                <svg class="w-5 h-5 text-primary flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                Your email has been verified! Welcome to TravelBrief.
            </div>
        </transition>
        <!-- Title automatically handled by Head typically, but we will just provide the template. Note: Vue 3 does not inherently use Head unless using @vueuse/head or Inertia. Ignoring for plain vue-router although imported. -->
        
        <!-- Hero Section -->
        <div class="relative h-screen min-h-[600px] flex items-center justify-center overflow-hidden">
            <!-- Background Image -->
            <div class="absolute inset-0 z-0">
                <img 
                    src="https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80" 
                    alt="Beautiful landscape" 
                    class="w-full h-full object-cover scale-105 animate-[kenburns_20s_ease-in-out_infinite_alternate]"
                />
                <div class="absolute inset-0 bg-gradient-to-b from-secondary/70 via-secondary/40 to-slate-50"></div>
            </div>

            <!-- Hero Content -->
            <div class="relative z-10 text-center px-4 max-w-5xl mx-auto pt-20">
                <div class="inline-block mb-6 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-sm font-medium animate-fade-in-up">
                    <span class="text-primary mr-2">✦</span> Discover the Extraordinary
                </div>
                <h1 class="text-5xl md:text-7xl font-extrabold text-white tracking-tight mb-8 drop-shadow-lg animate-fade-in-up" style="animation-delay: 0.1s;">
                    Your Journey Begins <br />
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-[#00a842]">With Us</span>
                </h1>
                <p class="text-lg md:text-xl text-white/90 mb-10 max-w-2xl mx-auto leading-relaxed drop-shadow-md animate-fade-in-up" style="animation-delay: 0.2s;">
                    Explore breathtaking destinations, immerse yourself in new cultures, and create memories that will last a lifetime.
                </p>
                
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 animate-fade-in-up" style="animation-delay: 0.3s;">
                    <a href="#destinations" class="px-8 py-4 w-full sm:w-auto text-center rounded-full bg-primary text-secondary font-bold text-lg hover:bg-[#00d652] hover:shadow-[0_0_20px_rgba(0,235,91,0.4)] hover:-translate-y-1 transition-all duration-300">
                        Explore Destinations
                    </a>
                    <RouterLink to="/signup" class="px-8 py-4 w-full sm:w-auto text-center rounded-full bg-white/10 backdrop-blur-md border border-white/30 text-white font-bold text-lg hover:bg-white/20 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        Create Account
                    </RouterLink>
                </div>
            </div>
            
            <!-- Scroll indicator -->
            <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 flex flex-col items-center animate-bounce z-10">
                <span class="text-white/60 text-xs tracking-widest uppercase mb-2">Scroll</span>
                <svg class="h-6 w-6 text-white/60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                </svg>
            </div>
        </div>

        <!-- Destinations Section -->
        <section id="destinations" class="py-24 bg-slate-50 relative z-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-primary font-semibold tracking-wider uppercase text-sm mb-2">Top Picks</h2>
                    <h3 class="text-3xl md:text-4xl font-bold text-secondary mb-4">Popular Destinations</h3>
                    <p class="text-slate-600 text-lg">Curated experiences from around the globe, waiting for you to explore.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Cards -->
                    <div v-for="dest in destinations" :key="dest.id" class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-slate-100 flex flex-col h-full">
                        <div class="relative h-64 overflow-hidden">
                            <div class="absolute inset-0 bg-secondary/20 group-hover:bg-transparent transition-colors duration-300 z-10"></div>
                            <img :src="dest.image" :alt="dest.title" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-out" />
                            <div class="absolute top-4 right-4 z-20 bg-white/90 backdrop-blur-sm rounded-full px-3 py-1 text-sm font-bold text-secondary shadow-sm">
                                {{ dest.price }}
                            </div>
                        </div>
                        <div class="p-6 flex-grow flex flex-col">
                            <div class="flex items-center mb-2">
                                <svg class="h-5 w-5 text-primary mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <h4 class="text-xl font-bold text-secondary">{{ dest.title }}</h4>
                            </div>
                            <p class="text-slate-600 mb-6 flex-grow">{{ dest.description }}</p>
                            <button class="w-full py-3 rounded-xl bg-slate-50 text-secondary font-semibold border border-slate-200 group-hover:bg-primary group-hover:text-secondary group-hover:border-primary transition-colors duration-300">
                                View Details
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-12">
                    <button class="inline-flex items-center text-secondary font-semibold hover:text-primary transition-colors group">
                        See All Destinations
                        <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </button>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="py-24 bg-white border-y border-slate-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <div>
                        <h2 class="text-primary font-semibold tracking-wider uppercase text-sm mb-2">Why Choose Us</h2>
                        <h3 class="text-3xl md:text-4xl font-bold text-secondary mb-6 leading-tight">Elevate Your Travel Experience</h3>
                        <p class="text-slate-600 text-lg mb-8 leading-relaxed">
                            We don't just plan trips; we craft unforgettable journeys. With our curated selection, expert guides, and uncompromising commitment to quality, your perfect vacation is guaranteed.
                        </p>
                        
                        <div class="space-y-8">
                            <div v-for="(feature, index) in features" :key="index" class="flex items-start">
                                <div class="flex-shrink-0 flex items-center justify-center w-12 h-12 rounded-full bg-primary/10 text-primary">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="feature.icon" />
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h4 class="text-xl font-bold text-secondary mb-1">{{ feature.title }}</h4>
                                    <p class="text-slate-600">{{ feature.description }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="relative">
                        <div class="absolute inset-0 bg-primary/20 rounded-3xl transform rotate-3 scale-105"></div>
                        <img 
                            src="https://images.unsplash.com/photo-1512453979798-5ea266f8880c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                            alt="Travelers in a city" 
                            class="relative rounded-3xl shadow-2xl z-10 w-full object-cover h-[600px]"
                        />
                        <!-- Floating badge -->
                        <div class="absolute -bottom-6 -left-6 bg-white p-6 rounded-2xl shadow-xl z-20 flex items-center gap-4 animate-bounce" style="animation-duration: 3s;">
                            <div class="bg-primary/20 p-3 rounded-full">
                                <svg class="w-8 h-8 text-primary" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-secondary text-lg">4.9/5</h4>
                                <p class="text-sm text-slate-500">From 10K+ Reviews</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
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
                <h2 class="text-4xl font-bold text-white mb-6">Ready to Start Your Adventure?</h2>
                <p class="text-xl text-white/80 mb-10">Join thousands of travelers who have already discovered their perfect getaway with TravelBrief.</p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <RouterLink to="/signup" class="px-8 py-4 rounded-full bg-primary text-secondary font-bold text-lg hover:bg-[#00d652] hover:shadow-[0_0_20px_rgba(0,235,91,0.4)] hover:-translate-y-1 transition-all duration-300">
                        Get Started for Free
                    </RouterLink>
                    <RouterLink to="/login" class="px-8 py-4 rounded-full bg-white/10 text-white font-bold text-lg hover:bg-white/20 transition-all duration-300 border border-white/20">
                        Sign In Needed
                    </RouterLink>
                </div>
            </div>
        </section>
        
        <!-- Injecting a global animation style that works outside standard Tailwind classes, or simply adding it to tailwind config -->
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
                opacity: 0; /* Starts hidden until animation plays */
            }
        </component>
    </GuestLayout>
</template>