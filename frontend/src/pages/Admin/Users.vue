<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { ref, computed, onMounted } from 'vue';
import axiosClient from '@/axios';
import { useAuthStore } from '@/stores/auth';

const authStore = useAuthStore();

//State 
const users     = ref([]);
const loading   = ref(true);
const error     = ref(null);
const successMsg = ref('');

const search    = ref('');
const roleFilter = ref('');    
const sortBy    = ref('created_at');
const sortDir   = ref('desc');

// Delete confirm
const showDeleteConfirm = ref(false);
const pendingDelete     = ref(null);
const deletingId        = ref(null);

// Toggle loading
const togglingId = ref(null);

//Fetch
async function fetchUsers() {
    loading.value = true;
    error.value   = null;
    try {
        const res = await axiosClient.get('/api/admin/users');
        users.value = res.data;
    } catch {
        error.value = 'Failed to load users.';
    } finally {
        loading.value = false;
    }
}
onMounted(fetchUsers);

//Computed
const filtered = computed(() => {
    let list = users.value;

    if (search.value.trim()) {
        const q = search.value.trim().toLowerCase();
        list = list.filter(u =>
            u.name.toLowerCase().includes(q) ||
            u.email.toLowerCase().includes(q)
        );
    }

    if (roleFilter.value === 'admin') list = list.filter(u => u.is_admin);
    if (roleFilter.value === 'user')  list = list.filter(u => !u.is_admin);

    return [...list].sort((a, b) => {
        const factor = sortDir.value === 'asc' ? 1 : -1;
        if (sortBy.value === 'name') return a.name.localeCompare(b.name) * factor;
        if (sortBy.value === 'email') return a.email.localeCompare(b.email) * factor;
        return (new Date(a.created_at) - new Date(b.created_at)) * factor;
    });
});

//Toggle Admin
async function toggleAdmin(user) {
    if (user.id === authStore.user?.id) return;
    togglingId.value = user.id;
    try {
        const res = await axiosClient.patch(`/api/admin/users/${user.id}/toggle-admin`);
        const idx = users.value.findIndex(u => u.id === user.id);
        if (idx !== -1) users.value[idx] = { ...users.value[idx], ...res.data };
        flash(res.data.is_admin ? `${user.name} is now an Admin.` : `${user.name} is now a regular user.`);
    } catch (e) {
        error.value = e.response?.data?.message || 'Could not update role.';
    } finally {
        togglingId.value = null;
    }
}

//Delete
function confirmDelete(user) {
    pendingDelete.value     = user;
    showDeleteConfirm.value = true;
}
function cancelDelete() {
    pendingDelete.value     = null;
    showDeleteConfirm.value = false;
}
async function doDelete() {
    if (!pendingDelete.value) return;
    deletingId.value        = pendingDelete.value.id;
    showDeleteConfirm.value = false;
    try {
        await axiosClient.delete(`/api/admin/users/${pendingDelete.value.id}`);
        users.value = users.value.filter(u => u.id !== pendingDelete.value.id);
        flash('User deleted successfully.');
    } catch (e) {
        error.value = e.response?.data?.message || 'Failed to delete user.';
    } finally {
        deletingId.value  = null;
        pendingDelete.value = null;
    }
}

//Helpers
function toggleSort(col) {
    if (sortBy.value === col) {
        sortDir.value = sortDir.value === 'asc' ? 'desc' : 'asc';
    } else {
        sortBy.value  = col;
        sortDir.value = 'asc';
    }
}

function flash(msg) {
    successMsg.value = msg;
    setTimeout(() => (successMsg.value = ''), 3000);
}

function formatDate(d) {
    if (!d) return '—';
    return new Date(d).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
}

function avatarColor(name) {
    const colors = ['bg-blue-500', 'bg-violet-500', 'bg-amber-500', 'bg-rose-500', 'bg-teal-500', 'bg-indigo-500'];
    return colors[name.charCodeAt(0) % colors.length];
}
</script>

<template>
    <DashboardLayout>
        <template #breadcrumb>
            <div>
                <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Admin Panel</p>
                <h1 class="text-lg font-semibold text-slate-800">Users</h1>
            </div>
        </template>

        <!-- Toast -->
        <Transition name="toast">
            <div v-if="successMsg"
                class="fixed top-5 right-5 z-50 flex items-center gap-3 bg-emerald-600 text-white px-5 py-3 rounded-xl shadow-lg text-sm font-medium"
            >
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                {{ successMsg }}
            </div>
        </Transition>

        <div class="flex flex-col sm:flex-row sm:items-center gap-3 mb-6">
            <!-- Search -->
            <div class="relative flex-1 sm:max-w-xs">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input
                    id="user-search"
                    v-model="search"
                    type="text"
                    placeholder="Search by name or email…"
                    class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#00ed64]/40 focus:border-[#00ed64] transition"
                />
            </div>

            <!-- Role filter -->
            <div class="flex items-center gap-2">
                <button
                    v-for="opt in [{ label: 'All', value: '' }, { label: 'Admins', value: 'admin' }, { label: 'Users', value: 'user' }]"
                    :key="opt.value"
                    @click="roleFilter = opt.value"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-all"
                    :class="roleFilter === opt.value
                        ? 'bg-slate-900 text-white'
                        : 'bg-white border border-slate-200 text-slate-600 hover:border-slate-300'"
                >{{ opt.label }}</button>
            </div>

            <!-- Count-->
            <span class="ml-auto text-xs text-slate-400 font-medium">
                {{ filtered.length }} of {{ users.length }} users
            </span>
        </div>

        <!-- Error banner -->
        <div v-if="error" class="mb-4 bg-red-50 border border-red-200 text-red-700 rounded-xl px-5 py-4 text-sm flex items-center gap-3">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
            </svg>
            {{ error }}
        </div>

        <!-- Skeleton -->
        <div v-if="loading" class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden animate-pulse">
            <div class="h-10 bg-slate-100 border-b border-slate-100"></div>
            <div v-for="i in 6" :key="i" class="h-16 border-b border-slate-50 bg-white"></div>
        </div>

        <!-- Empty -->
        <div v-else-if="filtered.length === 0 && !error"
            class="bg-white rounded-2xl border border-slate-100 shadow-sm flex flex-col items-center justify-center py-20 px-6 text-center"
        >
            <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
                <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <p class="text-slate-600 font-medium text-sm">No users found</p>
            <p class="text-slate-400 text-xs mt-1">Try adjusting your search or filter.</p>
        </div>

        <!-- Table -->
        <div v-else class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            <th class="px-5 py-3.5 text-left">
                                <button @click="toggleSort('name')" class="flex items-center gap-1 hover:text-slate-800 transition-colors">
                                    Name
                                    <span v-if="sortBy === 'name'" class="text-[#00c853]">{{ sortDir === 'asc' ? '↑' : '↓' }}</span>
                                </button>
                            </th>
                            <th class="px-5 py-3.5 text-left">
                                <button @click="toggleSort('email')" class="flex items-center gap-1 hover:text-slate-800 transition-colors">
                                    Email
                                    <span v-if="sortBy === 'email'" class="text-[#00c853]">{{ sortDir === 'asc' ? '↑' : '↓' }}</span>
                                </button>
                            </th>
                            <th class="px-5 py-3.5 text-left">Role</th>
                            <th class="px-5 py-3.5 text-left">Verified</th>
                            <th class="px-5 py-3.5 text-left">
                                <button @click="toggleSort('created_at')" class="flex items-center gap-1 hover:text-slate-800 transition-colors">
                                    Joined
                                    <span v-if="sortBy === 'created_at'" class="text-[#00c853]">{{ sortDir === 'asc' ? '↑' : '↓' }}</span>
                                </button>
                            </th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <tr
                            v-for="user in filtered"
                            :key="user.id"
                            class="group hover:bg-slate-50/60 transition-colors"
                            :class="{ 'opacity-50 pointer-events-none': deletingId === user.id }"
                        >
                            <!-- Avatar + Name -->
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 text-white text-xs font-bold"
                                        :class="avatarColor(user.name)"
                                    >
                                        {{ user.name[0]?.toUpperCase() }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-800 leading-tight">{{ user.name }}</p>
                                        <p v-if="user.id === authStore.user?.id" class="text-[10px] text-slate-400 font-medium">You</p>
                                    </div>
                                </div>
                            </td>
                            <!-- Email -->
                            <td class="px-5 py-4 text-slate-500 text-xs">{{ user.email }}</td>
                            <!-- Role -->
                            <td class="px-5 py-4">
                                <span
                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold"
                                    :class="user.is_admin ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-600'"
                                >
                                    {{ user.is_admin ? 'Admin' : 'User' }}
                                </span>
                            </td>
                            <!-- Verified -->
                            <td class="px-5 py-4">
                                <span
                                    class="inline-flex items-center gap-1 text-xs font-medium"
                                    :class="user.email_verified_at ? 'text-emerald-600' : 'text-slate-400'"
                                >
                                    <svg v-if="user.email_verified_at" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <svg v-else class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    {{ user.email_verified_at ? 'Verified' : 'Unverified' }}
                                </span>
                            </td>
                            <!-- Joined -->
                            <td class="px-5 py-4 text-xs text-slate-400">{{ formatDate(user.created_at) }}</td>
                            <!-- Actions -->
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity duration-150">
                                    <!-- Toggle Admin -->
                                    <button
                                        v-if="user.id !== authStore.user?.id"
                                        :id="`btn-toggle-admin-${user.id}`"
                                        @click="toggleAdmin(user)"
                                        :disabled="togglingId === user.id"
                                        :title="user.is_admin ? 'Remove Admin' : 'Make Admin'"
                                        class="p-1.5 rounded-lg transition-colors text-slate-400 hover:text-amber-600 hover:bg-amber-50 disabled:opacity-40"
                                    >
                                        <svg v-if="togglingId !== user.id" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                        </svg>
                                        <svg v-else class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                                        </svg>
                                    </button>
                                    <!-- Delete -->
                                    <button
                                        v-if="user.id !== authStore.user?.id"
                                        :id="`btn-delete-user-${user.id}`"
                                        @click="confirmDelete(user)"
                                        title="Delete User"
                                        class="p-1.5 rounded-lg transition-colors text-slate-400 hover:text-red-600 hover:bg-red-50"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                    <span v-if="user.id === authStore.user?.id" class="text-[10px] text-slate-300 pr-1">—</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Delete Confirm Modal -->
        <Transition name="modal">
            <div v-if="showDeleteConfirm" class="fixed inset-0 z-40 flex items-center justify-center p-4">
                <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" @click="cancelDelete"></div>
                <div class="relative z-10 bg-white rounded-2xl shadow-2xl p-6 w-full max-w-sm">
                    <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-800 text-center mb-1">Delete User?</h3>
                    <p class="text-sm text-slate-500 text-center mb-6">
                        <strong>{{ pendingDelete?.name }}</strong> and all their data will be permanently removed.
                    </p>
                    <div class="flex gap-3">
                        <button @click="cancelDelete" class="flex-1 py-2.5 rounded-xl border border-slate-200 text-slate-700 font-semibold text-sm hover:bg-slate-50 transition-colors">Cancel</button>
                        <button @click="doDelete" class="flex-1 py-2.5 rounded-xl bg-red-600 text-white font-semibold text-sm hover:bg-red-700 transition-colors">Delete</button>
                    </div>
                </div>
            </div>
        </Transition>
    </DashboardLayout>
</template>

<style scoped>
.toast-enter-active, .toast-leave-active { transition: all 0.3s ease; }
.toast-enter-from, .toast-leave-to { opacity: 0; transform: translateY(-8px); }

.modal-enter-active, .modal-leave-active { transition: opacity 0.2s ease; }
.modal-enter-from, .modal-leave-to { opacity: 0; }
</style>
