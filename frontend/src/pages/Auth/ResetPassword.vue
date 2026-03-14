<script setup>
import { RouterLink, useRoute } from 'vue-router';
import TextInput from '@/components/TextInput.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import PrimaryButton from '@/components/PrimaryButton.vue';
import { ref } from 'vue';
import axiosClient from '@/axios';
import router from '@/router.js';

const route = useRoute()

const form = ref({
    token: route.query.token ?? '',
    email: route.query.email ?? '',
    password: '',
    password_confirmation: '',
})

const errors = ref({})
const status = ref('')
const loading = ref(false)

async function submit() {
    errors.value = {}
    status.value = ''
    loading.value = true
    try {
        await axiosClient.get("/sanctum/csrf-cookie")
        const res = await axiosClient.post("/reset-password", form.value)
        status.value = res.data.status
        setTimeout(() => router.push({ name: 'Login' }), 1500)
    } catch (err) {
        if (err.response?.status === 422) {
            errors.value = err.response.data.errors ?? {}
        } else {
            errors.value = { general: 'An unexpected error occurred. Please try again.' }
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
                    <h2 class="text-3xl font-extrabold text-white tracking-tight">Reset Password</h2>
                    <p class="mt-2 text-sm text-white/80">Choose a strong new password</p>
                </div>
                
                <div class="bg-white/95 backdrop-blur-xl py-8 px-4 shadow-[0_8px_30px_rgb(0,0,0,0.12)] sm:rounded-2xl sm:px-10 border border-white/20">

                    <!-- Success banner -->
                    <div v-if="status" class="mb-4 p-3 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm font-medium">
                        {{ status }} Redirecting to login…
                    </div>

                    <!-- General Error banner -->
                    <div v-if="errors.email && !form.email" class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm font-medium">
                        {{ errors.email[0] }}
                    </div>
                     <div v-else-if="errors.general" class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm font-medium">
                        {{ errors.general }}
                    </div>

                    <form @submit.prevent="submit" class="space-y-6">
                        <div>
                            <label for="email" class="block text-sm font-medium text-secondary">Email address</label>
                            <div class="mt-2">
                                <TextInput id="email" type="email" v-model="form.email" placeholder="you@example.com" required="" />
                            </div>
                            <p v-if="errors.email" class="mt-1 text-sm text-red-600">{{ errors.email[0] }}</p>
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-secondary">New Password</label>
                            <div class="mt-2">
                                <TextInput id="password" type="password" v-model="form.password" placeholder="••••••••" required="" />
                            </div>
                            <p v-if="errors.password" class="mt-1 text-sm text-red-600">{{ errors.password[0] }}</p>
                        </div>
                        
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-secondary">Confirm New Password</label>
                            <div class="mt-2">
                                <TextInput id="password_confirmation" type="password" v-model="form.password_confirmation" placeholder="••••••••" required="" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end">
                            <PrimaryButton type="submit" :disabled="loading">
                                <span v-if="loading">Resetting…</span>
                                <span v-else>Reset Password</span>
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>