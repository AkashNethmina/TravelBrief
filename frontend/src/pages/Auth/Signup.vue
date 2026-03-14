<script setup>
import { RouterLink } from 'vue-router';
import TextInput from '@/components/TextInput.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import PrimaryButton from '@/components/PrimaryButton.vue';
import { ref } from 'vue';
import axiosClient from '@/axios';
import router from '@/router.js';

const data = ref({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
})

const errors = ref({})
const loading = ref(false)

async function submit() {
    errors.value = {}
    loading.value = true
    try {
        await axiosClient.get("/sanctum/csrf-cookie")
        await axiosClient.post("/register", data.value)
        router.push({ name: 'VerifyEmail' })
    } catch (err) {
        if (err.response?.status === 422) {
            errors.value = err.response.data.errors ?? {}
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
                    <h2 class="text-3xl font-extrabold text-white tracking-tight">Create an account</h2>
                    <p class="mt-2 text-sm text-white/80">
                        Start your extraordinary journey with us today
                    </p>
                </div>

                <div class="bg-white/95 backdrop-blur-xl py-8 px-4 shadow-[0_8px_30px_rgb(0,0,0,0.12)] sm:rounded-2xl sm:px-10 border border-white/20">
                    <form @submit.prevent="submit" class="space-y-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-secondary">Full Name</label>
                            <div class="mt-2">
                                <TextInput name="name"
                                id="name"
                                required=""
                                v-model="data.name"
                                placeholder="John Doe" />
                            </div>
                            <p v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name[0] }}</p>
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-secondary">Email address</label>
                            <div class="mt-2">
                                <TextInput
                                name="email"
                                id="email" 
                                autocomplete="email"
                                type="email" 
                                v-model="data.email"
                                required=""
                                placeholder="you@example.com" />
                            </div>
                            <p v-if="errors.email" class="mt-1 text-sm text-red-600">{{ errors.email[0] }}</p>
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-secondary">Password</label>
                            <div class="mt-2">
                                <TextInput name="password" 
                                id="password" 
                                type="password"
                                v-model="data.password"
                                placeholder="••••••••"
                                required="" />
                            </div>
                            <p v-if="errors.password" class="mt-1 text-sm text-red-600">{{ errors.password[0] }}</p>
                        </div>
                        
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-secondary">Confirm Password</label>
                            <div class="mt-2">
                               <TextInput 
                               id="password_confirmation" 
                               type="password"
                               v-model="data.password_confirmation"
                               placeholder="••••••••"
                               required
                               />
                            </div>
                        </div>

                        <div>
                            <PrimaryButton type="submit" class="w-full" :disabled="loading">
                                <span v-if="loading">Creating account…</span>
                                <span v-else>Sign up</span>
                            </PrimaryButton>
                        </div>
                    </form>

                    <div class="mt-8 text-center text-sm">
                        <span class="text-slate-600">Already have an account?</span>
                        <RouterLink to="/login" class="font-semibold text-primary hover:text-[#00d652] ml-1 transition-colors">
                            Sign in instead
                        </RouterLink>
                    </div>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>