<script setup>
import TextInput from '@/components/TextInput.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import PrimaryButton from '@/components/PrimaryButton.vue';
import { ref } from 'vue';
import axiosClient from '@/axios';
import router from '@/router.js';

const password = ref('')
const errors = ref({})
const loading = ref(false)

async function submit() {
    errors.value = {}
    loading.value = true
    try {
        await axiosClient.post("/confirm-password", { password: password.value })
        // Redirect to originally intended route, fallback to Home
        router.push(router.currentRoute.value.query.redirect ?? { name: 'Home' })
    } catch (err) {
        if (err.response?.status === 422) {
            errors.value = err.response.data.errors ?? {}
        } else if (err.response?.status === 401) {
            errors.value = { password: ['The provided password is incorrect.'] }
        }
    } finally {
        loading.value = false
    }
}
</script>

<template>
    <GuestLayout>
        <div class="min-h-[calc(100vh-80px)] flex flex-col justify-center relative overflow-hidden bg-slate-50 py-12 sm:px-6 lg:px-8">
            <div class="absolute inset-0 z-0">
                <img src="https://images.unsplash.com/photo-1506929562872-bb421503ef21?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80" alt="Tropical beach" class="w-full h-full object-cover" />
                <div class="absolute inset-0 bg-secondary/60 backdrop-blur-sm"></div>
            </div>

            <div class="relative z-10 sm:mx-auto sm:w-full sm:max-w-md">
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-extrabold text-white tracking-tight">Confirm Password</h2>
                    <p class="mt-2 text-sm text-white/80">Secure area — please re-authenticate</p>
                </div>

                <div class="bg-white/95 backdrop-blur-xl py-8 px-4 shadow-[0_8px_30px_rgb(0,0,0,0.12)] sm:rounded-2xl sm:px-10 border border-white/20">
                    <div class="mb-4 text-sm text-slate-600">
                        This is a secure area of the application. Please confirm your password before continuing.
                    </div>

                    <form @submit.prevent="submit" class="space-y-6">
                        <div>
                            <label for="password" class="block text-sm font-medium text-secondary">Password</label>
                            <div class="mt-2">
                                <TextInput id="password" type="password" v-model="password" placeholder="••••••••" required="" />
                            </div>
                            <p v-if="errors.password" class="mt-1 text-sm text-red-600">{{ errors.password[0] }}</p>
                        </div>

                        <div class="flex items-center justify-end">
                            <PrimaryButton type="submit" :disabled="loading">
                                <span v-if="loading">Confirming…</span>
                                <span v-else>Confirm</span>
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>