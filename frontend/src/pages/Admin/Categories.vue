<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { ref, onMounted, computed } from 'vue';
import axiosClient from '@/axios';

// State
const categories   = ref([]);
const loading      = ref(true);
const saving       = ref(false);
const deletingId   = ref(null);
const error        = ref(null);
const successMsg   = ref('');

// Modal state
const showModal  = ref(false);
const isEditing  = ref(false);
const formError  = ref('');
const form = ref({ id: null, category_name: '' });

// Delete 
const showDeleteConfirm = ref(false);
const pendingDelete     = ref(null);

//  Search 
const search   = ref('');
const sortBy   = ref('category_name');
const sortDir  = ref('asc');

const filtered = computed(() => {
    let list = categories.value;
    if (search.value.trim()) {
        const q = search.value.trim().toLowerCase();
        list = list.filter(c => c.category_name.toLowerCase().includes(q));
    }
    return [...list].sort((a, b) => {
        const factor = sortDir.value === 'asc' ? 1 : -1;
        if (sortBy.value === 'places_count') return (a.places_count - b.places_count) * factor;
        return a.category_name.localeCompare(b.category_name) * factor;
    });
});

// Fetch
async function fetchCategories() {
    loading.value = true;
    error.value   = null;
    try {
        const res = await axiosClient.get('/api/admin/categories');
        categories.value = res.data;
    } catch {
        error.value = 'Failed to load categories.';
    } finally {
        loading.value = false;
    }
}
onMounted(fetchCategories);

// Modal helpers
function openCreate() {
    form.value     = { id: null, category_name: '' };
    isEditing.value = false;
    formError.value = '';
    showModal.value = true;
}

function openEdit(cat) {
    form.value     = { id: cat.id, category_name: cat.category_name };
    isEditing.value = true;
    formError.value = '';
    showModal.value = true;
}

function closeModal() {
    showModal.value = false;
}

// Save
async function saveCategory() {
    formError.value = '';
    if (!form.value.category_name.trim()) {
        formError.value = 'Category name is required.';
        return;
    }
    saving.value = true;
    try {
        if (isEditing.value) {
            const res = await axiosClient.put(`/api/admin/categories/${form.value.id}`, {
                category_name: form.value.category_name,
            });
            const idx = categories.value.findIndex(c => c.id === form.value.id);
            if (idx !== -1) categories.value[idx] = res.data;
        } else {
            const res = await axiosClient.post('/api/admin/categories', {
                category_name: form.value.category_name,
            });
            categories.value.push(res.data);
        }
        flash(isEditing.value ? 'Category updated.' : 'Category created.');
        closeModal();
    } catch (e) {
        const msg = e.response?.data?.errors?.category_name?.[0]
            || e.response?.data?.message
            || 'An error occurred.';
        formError.value = msg;
    } finally {
        saving.value = false;
    }
}

// Delete
function confirmDelete(cat) {
    pendingDelete.value     = cat;
    showDeleteConfirm.value = true;
}

function cancelDelete() {
    pendingDelete.value     = null;
    showDeleteConfirm.value = false;
}

async function doDelete() {
    if (!pendingDelete.value) return;
    deletingId.value = pendingDelete.value.id;
    showDeleteConfirm.value = false;
    try {
        await axiosClient.delete(`/api/admin/categories/${pendingDelete.value.id}`);
        categories.value = categories.value.filter(c => c.id !== pendingDelete.value.id);
        flash('Category deleted.');
    } catch (e) {
        error.value = e.response?.data?.message || 'Failed to delete category.';
    } finally {
        deletingId.value = null;
        pendingDelete.value = null;
    }
}

// Sort toggle
function toggleSort(col) {
    if (sortBy.value === col) {
        sortDir.value = sortDir.value === 'asc' ? 'desc' : 'asc';
    } else {
        sortBy.value  = col;
        sortDir.value = 'asc';
    }
}

//Flash message
function flash(msg) {
    successMsg.value = msg;
    setTimeout(() => (successMsg.value = ''), 3000);
}

//Color palette helpers
const palette = [
    { from: '#6366f1', to: '#818cf8' },
    { from: '#0ea5e9', to: '#38bdf8' },
    { from: '#10b981', to: '#34d399' },
    { from: '#f59e0b', to: '#fbbf24' },
    { from: '#ec4899', to: '#f472b6' },
    { from: '#8b5cf6', to: '#a78bfa' },
    { from: '#f43f5e', to: '#fb7185' },
    { from: '#14b8a6', to: '#2dd4bf' },
];
function colorFor(idx) {
    return palette[idx % palette.length];
}
</script>

<template>
    <DashboardLayout>
        <template #breadcrumb>
            <div>
                <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Admin Panel</p>
                <h1 class="text-lg font-semibold text-slate-800">Categories</h1>
            </div>
        </template>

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

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">

            <div class="relative w-full sm:w-72">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input
                    id="cat-search"
                    v-model="search"
                    type="text"
                    placeholder="Search categories…"
                    class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#00ed64]/40 focus:border-[#00ed64] transition"
                />
            </div>

            <button
                id="btn-add-category"
                @click="openCreate"
                class="flex items-center gap-2 px-4 py-2.5 bg-[#00ed64] hover:bg-[#00c853] active:scale-95 text-slate-900 font-semibold text-sm rounded-xl shadow transition-all duration-150"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                Add Category
            </button>
        </div>

        <div v-if="error" class="mb-4 bg-red-50 border border-red-200 text-red-700 rounded-xl px-5 py-4 text-sm flex items-center gap-3">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
            </svg>
            {{ error }}
        </div>

        <div v-if="loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 animate-pulse">
            <div v-for="i in 6" :key="i" class="h-28 bg-white rounded-2xl shadow-sm border border-slate-100"></div>
        </div>

        <div v-else-if="filtered.length === 0 && !error"
            class="bg-white rounded-2xl border border-slate-100 shadow-sm flex flex-col items-center justify-center py-20 px-6 text-center"
        >
            <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
                <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h10M7 11h4m-7 8l4-4H5a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2h-3l-4 4z"/>
                </svg>
            </div>
            <p class="text-slate-600 font-medium text-sm">No categories found</p>
            <p class="text-slate-400 text-xs mt-1">
                {{ search ? 'Try a different search term.' : 'Click "Add Category" to create your first one.' }}
            </p>
        </div>

        <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div
                v-for="(cat, idx) in filtered"
                :key="cat.id"
                class="relative group bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden hover:shadow-md transition-shadow duration-200"
            >
            
                <div
                    class="h-1.5 w-full"
                    :style="`background: linear-gradient(90deg, ${colorFor(idx).from}, ${colorFor(idx).to})`"
                ></div>

                <div class="p-5">
                   
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                                :style="`background: ${colorFor(idx).from}18`"
                            >
                                <svg class="w-5 h-5" :style="`color: ${colorFor(idx).from}`" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h10M7 11h4m-7 8l4-4H5a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2h-3l-4 4z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-slate-800 text-sm leading-tight">{{ cat.category_name }}</p>
                                <p class="text-xs text-slate-400 mt-0.5">slug: {{ cat.slug }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity duration-150 flex-shrink-0">
                            <button
                                :id="`btn-edit-${cat.id}`"
                                @click="openEdit(cat)"
                                title="Edit"
                                class="p-1.5 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-colors"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </button>
                            <button
                                :id="`btn-delete-${cat.id}`"
                                @click="confirmDelete(cat)"
                                title="Delete"
                                :disabled="deletingId === cat.id"
                                class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors disabled:opacity-40"
                            >
                                <svg v-if="deletingId !== cat.id" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                <svg v-else class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center gap-2">
                        <span
                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold"
                            :style="`background: ${colorFor(idx).from}15; color: ${colorFor(idx).from}`"
                        >
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            {{ cat.places_count }} place{{ cat.places_count !== 1 ? 's' : '' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="!loading && categories.length > 0" class="mt-6 flex items-center justify-between text-xs text-slate-400 px-1">
            <span>{{ filtered.length }} of {{ categories.length }} categories</span>
            <div class="flex items-center gap-2">
                <span>Sort by:</span>
                <button
                    @click="toggleSort('category_name')"
                    :class="sortBy === 'category_name' ? 'text-[#00c853] font-semibold' : 'hover:text-slate-600'"
                    class="transition-colors"
                >
                    Name {{ sortBy === 'category_name' ? (sortDir === 'asc' ? '↑' : '↓') : '' }}
                </button>
                <span>·</span>
                <button
                    @click="toggleSort('places_count')"
                    :class="sortBy === 'places_count' ? 'text-[#00c853] font-semibold' : 'hover:text-slate-600'"
                    class="transition-colors"
                >
                    Places {{ sortBy === 'places_count' ? (sortDir === 'asc' ? '↑' : '↓') : '' }}
                </button>
            </div>
        </div>

        <Transition name="modal">
            <div v-if="showModal" class="fixed inset-0 z-40 flex items-center justify-center p-4">
            
                <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" @click="closeModal"></div>
               
                <div class="relative z-10 w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden">
                 
                    <div class="px-6 pt-6 pb-4 border-b border-slate-100 flex items-center justify-between">
                        <h2 class="text-base font-bold text-slate-800">
                            {{ isEditing ? 'Edit Category' : 'New Category' }}
                        </h2>
                        <button @click="closeModal" class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <div class="px-6 py-5 space-y-4">
                        <div>
                            <label for="field-category-name" class="block text-xs font-semibold text-slate-600 mb-1.5">
                                Category Name <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="field-category-name"
                                v-model="form.category_name"
                                type="text"
                                placeholder="e.g. Nature/Adventure"
                                @keyup.enter="saveCategory"
                                class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#00ed64]/40 focus:border-[#00ed64] transition"
                                :class="formError ? 'border-red-300 bg-red-50' : 'border-slate-200 bg-white'"
                            />
                            <p v-if="formError" class="mt-1.5 text-xs text-red-600">{{ formError }}</p>
                        </div>

                        <div v-if="form.category_name.trim()" class="flex items-center gap-2 text-xs text-slate-500 bg-slate-50 rounded-lg px-3 py-2">
                            <span class="font-medium text-slate-400">Slug:</span>
                            <code class="text-slate-600">{{ form.category_name.trim().toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') }}</code>
                        </div>
                    </div>

                    <div class="px-6 pb-6 flex items-center justify-end gap-3">
                        <button
                            @click="closeModal"
                            class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50 transition-colors"
                        >
                            Cancel
                        </button>
                        <button
                            id="btn-save-category"
                            @click="saveCategory"
                            :disabled="saving"
                            class="flex items-center gap-2 px-5 py-2.5 bg-[#00ed64] hover:bg-[#00c853] disabled:opacity-60 text-slate-900 font-semibold text-sm rounded-xl transition-all duration-150 active:scale-95"
                        >
                            <svg v-if="saving" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                            </svg>
                            {{ saving ? 'Saving…' : (isEditing ? 'Update' : 'Create') }}
                        </button>
                    </div>
                </div>
            </div>
        </Transition>

        <Transition name="modal">
            <div v-if="showDeleteConfirm" class="fixed inset-0 z-40 flex items-center justify-center p-4">
                <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" @click="cancelDelete"></div>
                <div class="relative z-10 w-full max-w-sm bg-white rounded-2xl shadow-2xl overflow-hidden">
                    <div class="p-6">
                        <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-800 text-center mb-1">Delete Category?</h3>
                        <p class="text-sm text-slate-500 text-center">
                            "<span class="font-semibold text-slate-700">{{ pendingDelete?.category_name }}</span>" will be permanently removed. This cannot be undone.
                        </p>
                    </div>
                    <div class="px-6 pb-6 flex gap-3">
                        <button
                            @click="cancelDelete"
                            class="flex-1 py-2.5 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50 transition-colors"
                        >
                            Cancel
                        </button>
                        <button
                            id="btn-confirm-delete"
                            @click="doDelete"
                            class="flex-1 py-2.5 rounded-xl bg-red-500 hover:bg-red-600 text-white text-sm font-semibold transition-colors active:scale-95"
                        >
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        </Transition>
    </DashboardLayout>
</template>

<style scoped>

.toast-enter-active, .toast-leave-active { transition: all 0.3s ease; }
.toast-enter-from, .toast-leave-to { opacity: 0; transform: translateY(-12px) translateX(8px); }

.modal-enter-active { transition: opacity 0.2s ease; }
.modal-leave-active { transition: opacity 0.15s ease; }
.modal-enter-from, .modal-leave-to { opacity: 0; }
.modal-enter-active .relative,
.modal-leave-active .relative { transition: transform 0.2s ease; }
.modal-enter-from .relative { transform: scale(0.95); }
.modal-leave-to .relative { transform: scale(0.95); }
</style>
