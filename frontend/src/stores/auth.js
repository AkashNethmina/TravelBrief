import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import axiosClient from '@/axios'
import router from '@/router'

export const useAuthStore = defineStore('auth', () => {
    const user = ref(null)

    const isAuthenticated = computed(() => !!user.value)
    const isAdmin = computed(() => !!user.value?.is_admin)
    const isVerified = computed(() => !!user.value?.email_verified_at)

    async function fetchUser() {
        try {
            const res = await axiosClient.get('/api/user')
            user.value = res.data
        } catch {
            user.value = null
        }
    }

    async function logout() {
        try {
            await axiosClient.post('/logout')
        } catch {

        }
        user.value = null
        router.push({ name: 'Login' })
    }

    return { user, isAuthenticated, isAdmin, isVerified, fetchUser, logout }
})
