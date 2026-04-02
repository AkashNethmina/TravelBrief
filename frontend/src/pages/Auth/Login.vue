<script setup>
import { RouterLink, useRoute } from 'vue-router';
import TextInput from '@/components/TextInput.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import PrimaryButton from '@/components/PrimaryButton.vue';
import Checkbox from '@/components/Checkbox.vue';
import { ref, computed } from 'vue';
import axiosClient from '@/axios';
import router from '@/router.js';
import { useAuthStore } from '@/stores/auth';

const route = useRoute()
const authStore = useAuthStore()

const verified = computed(() => route.query.verified === '1')

const data = ref({
    email: '',
    password: '',
})

const remember = ref(false)

const errors = ref({})
const loading = ref(false)

async function submit() {
    errors.value = {}
    loading.value = true
    try {
        await axiosClient.get("/sanctum/csrf-cookie")
        await axiosClient.post("/login", { ...data.value, remember: remember.value })
        await authStore.fetchUser()

        // Redirect unverified users to the email verification page
        if (!authStore.isVerified) {
            return router.push({ name: 'VerifyEmail' })
        }

        router.push({ name: authStore.isAdmin ? 'AdminDashboard' : 'UserDashboard' })
    } catch (err) {
        if (err.response?.status === 422) {
            errors.value = err.response.data.errors ?? {}
        } else {
            errors.value = { email: ['These credentials do not match our records.'] }
        }
    } finally {
        loading.value = false
    }
}
</script>

<template>
    <GuestLayout>
        <div class="min-h-[calc(100vh-80px)] flex flex-col justify-center relative overflow-hidden bg-slate-50 py-12 sm:px-6 lg:px-8">
            <!-- Background Image -->
            <div class="absolute inset-0 z-0">
                <img 
                    src="https://images.unsplash.com/photo-1506929562872-bb421503ef21?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80" 
                    alt="Tropical beach" 
                    class="w-full h-full object-cover"
                />
                <div class="absolute inset-0 bg-secondary/60 backdrop-blur-sm"></div>
            </div>

            <div class="relative z-10 sm:mx-auto sm:w-full sm:max-w-md">
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-extrabold text-white tracking-tight">Welcome back</h2>
                    <p class="mt-2 text-sm text-white/80">
                        Continue your journey with TravelBrief
                    </p>
                </div>

                <div class="bg-white/95 backdrop-blur-xl py-8 px-4 shadow-[0_8px_30px_rgb(0,0,0,0.12)] sm:rounded-2xl sm:px-10 border border-white/20">

                    <!-- Email verified success banner -->
                    <div v-if="verified" class="mb-5 p-3 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm font-medium flex items-center gap-2">
                        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Email verified! You can now sign in.
                    </div>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div>
                            <label for="email" class="block text-sm font-medium text-secondary">Email address</label>
                            <div class="mt-2">
                                <TextInput 
                                name="email" 
                                id="email" 
                                type="email" 
                                required=""
                                v-model="data.email"
                                placeholder="you@example.com" />
                            </div>
                            <p v-if="errors.email" class="mt-1 text-sm text-red-600">{{ errors.email[0] }}</p>
                        </div>

                        <div>
                            <div class="flex items-center justify-between">
                                <label for="password" class="block text-sm font-medium text-secondary">Password</label>
                            </div>
                            <div class="mt-2">
                                <TextInput 
                                name="password" 
                                id="password" 
                                type="password" 
                                required=""
                                v-model="data.password"
                                placeholder="••••••••" />
                            </div>
                            <p v-if="errors.password" class="mt-1 text-sm text-red-600">{{ errors.password[0] }}</p>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <Checkbox id="remember-me" name="remember-me" v-model:checked="remember" />
                                <label for="remember-me" class="ml-2 block text-sm text-slate-600">Remember me</label>
                            </div>

                            <div class="text-sm">
                                <RouterLink to="/forgot-password" class="font-semibold text-primary hover:text-[#00d652] transition-colors">Forgot password?</RouterLink>
                            </div>
                        </div>

                        <div>
                            <PrimaryButton type="submit" class="w-full" :disabled="loading">
                                <span v-if="loading">Signing in…</span>
                                <span v-else>Sign in</span>
                            </PrimaryButton>
                        </div>
                    </form>

                    <div class="mt-8 relative">
                        <div class="absolute inset-0 flex items-center" aria-hidden="true">
                            <div class="w-full border-t border-slate-200"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-2 bg-white text-slate-500">Or continue with</span>
                        </div>
                    </div>

                    <div class="mt-6">
                        <RouterLink to="/signup" class="w-full flex justify-center rounded-xl border-2 border-slate-200 bg-white px-4 py-3 text-sm font-bold text-secondary shadow-sm hover:bg-slate-50 hover:border-slate-300 transition-all focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
                            Create an account
                        </RouterLink>
                    </div>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>