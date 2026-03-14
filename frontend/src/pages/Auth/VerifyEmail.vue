<script setup>
import { RouterLink } from 'vue-router';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import PrimaryButton from '@/components/PrimaryButton.vue';
import { ref } from 'vue';
import axiosClient from '@/axios';
import { useAuthStore } from '@/stores/auth';
import { useRoute, useRouter } from 'vue-router';
import { onMounted } from 'vue';

const authStore = useAuthStore()
const route = useRoute()
const router = useRouter()

const status = ref('')
const errors = ref({})
const loading = ref(false)
const verifying = ref(false)

onMounted(async () => {
    // If we land on this page with a verify_url query parameter (from the email link),
    // we need to call that backend URL to actually verify the email.
    const verifyUrl = route.query.verify_url;
    if (verifyUrl) {
        verifying.value = true;
        try {
            await axiosClient.get(verifyUrl);
            await authStore.fetchUser();
            router.push({ name: 'Dashboard' });
        } catch (error) {
             errors.value = { general: 'Failed to verify email. The link may be expired or invalid.' }
             verifying.value = false;
        }
    }
})

async function resend() {
    errors.value = {}
    status.value = ''
    loading.value = true
    try {
        const res = await axiosClient.post("/email/verification-notification")
        status.value = res.data.status ?? 'Verification email sent!'
    } catch (err) {
        errors.value = { general: 'Failed to send verification email. Please try again.' }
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
                    <h2 class="text-3xl font-extrabold text-white tracking-tight">Verify your email</h2>
                    <p class="mt-2 text-sm text-white/80">Almost there!</p>
                </div>

                <div class="bg-white/95 backdrop-blur-xl py-8 px-4 shadow-[0_8px_30px_rgb(0,0,0,0.12)] sm:rounded-2xl sm:px-10 border border-white/20">

                    <!-- Success banner -->
                    <div v-if="status" class="mb-4 p-3 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm font-medium">
                        {{ status }}
                    </div>

                    <!-- Error banner -->
                    <div v-if="errors.general" class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                        {{ errors.general }}
                    </div>

                    <div v-if="verifying" class="mb-4 text-center text-sm font-medium text-slate-600">
                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-primary inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Verifying your email address...
                    </div>
                    <div v-else>
                        <div class="mb-4 text-sm text-slate-600">
                            Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.
                        </div>

                        <div class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-4">
                            <PrimaryButton @click="resend" :disabled="loading" class="w-full sm:w-auto">
                                <span v-if="loading">Sending…</span>
                                <span v-else>Resend Verification Email</span>
                            </PrimaryButton>

                            <button
                                @click="authStore.logout()"
                                class="text-sm font-semibold text-secondary hover:text-primary transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary"
                            >
                                Log Out
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>