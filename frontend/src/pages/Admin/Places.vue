<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { ref, onMounted, computed } from 'vue';
import axiosClient from '@/axios';

// ──────────────────────────────────────────
// State
// ──────────────────────────────────────────
const places     = ref([]);
const categories = ref([]);
const loading    = ref(true);
const saving     = ref(false);
const deletingId = ref(null);
const error      = ref(null);
const successMsg = ref('');

// Modal
const showModal  = ref(false);
const isEditing  = ref(false);
const formErrors = ref({});

const emptyForm = () => ({
    id: null,
    category_id: '',
    name: '',
    description: '',
    distance_km: '',
    map_link: '',
    lat: '',
    lng: '',
    opening_times: '',
    entry_fee: '',
    dress_code: '',
    trail_difficulty: '',
    photography_rules: '',
    travel_tips: '',
    // thumbnail state
    thumbnailFile: null,
    thumbnailPreview: null,
    // existing images (when editing)
    images: [],
});

const form = ref(emptyForm());

// Gallery upload state
const galleryFiles        = ref([]);   // File objects selected for upload
const galleryPreviews     = ref([]);   // { url, name } for preview
const galleryUploading    = ref(false);
const deletingImageId     = ref(null);

// Delete confirm
const showDeleteConfirm = ref(false);
const pendingDelete     = ref(null);

// Search / Sort
const search  = ref('');
const sortBy  = ref('name');
const sortDir = ref('asc');

// ──────────────────────────────────────────
// Computed
// ──────────────────────────────────────────
const filtered = computed(() => {
    let list = places.value;
    if (search.value.trim()) {
        const q = search.value.trim().toLowerCase();
        list = list.filter(p =>
            p.name.toLowerCase().includes(q) ||
            p.category?.category_name?.toLowerCase().includes(q)
        );
    }
    return [...list].sort((a, b) => {
        const factor = sortDir.value === 'asc' ? 1 : -1;
        if (sortBy.value === 'category')
            return (a.category?.category_name || '').localeCompare(b.category?.category_name || '') * factor;
        if (sortBy.value === 'distance_km')
            return (parseFloat(a.distance_km) - parseFloat(b.distance_km)) * factor;
        return a.name.localeCompare(b.name) * factor;
    });
});

// ──────────────────────────────────────────
// Fetch
// ──────────────────────────────────────────
async function fetchPlaces() {
    loading.value = true;
    error.value   = null;
    try {
        const [placesRes, catsRes] = await Promise.all([
            axiosClient.get('/api/admin/places'),
            axiosClient.get('/api/admin/places/categories'),
        ]);
        places.value     = placesRes.data;
        categories.value = catsRes.data;
    } catch {
        error.value = 'Failed to load places.';
    } finally {
        loading.value = false;
    }
}
onMounted(fetchPlaces);

// ──────────────────────────────────────────
// Modal helpers
// ──────────────────────────────────────────
function openCreate() {
    form.value        = emptyForm();
    isEditing.value   = false;
    formErrors.value  = {};
    galleryFiles.value    = [];
    galleryPreviews.value = [];
    showModal.value   = true;
}

function openEdit(place) {
    form.value = {
        id:               place.id,
        category_id:      place.category_id,
        name:             place.name,
        description:      place.description,
        distance_km:      place.distance_km,
        map_link:         place.map_link ?? '',
        lat:              place.lat ?? '',
        lng:              place.lng ?? '',
        opening_times:    place.opening_times ?? '',
        entry_fee:        place.entry_fee ?? '',
        dress_code:       place.dress_code ?? '',
        trail_difficulty: place.trail_difficulty ?? '',
        photography_rules:place.photography_rules ?? '',
        travel_tips:      place.travel_tips ?? '',
        thumbnailFile:    null,
        thumbnailPreview: place.thumbnail_url ?? null,
        images:           place.images ?? [],
    };
    isEditing.value   = true;
    formErrors.value  = {};
    galleryFiles.value    = [];
    galleryPreviews.value = [];
    showModal.value   = true;
}

function closeModal() {
    showModal.value = false;
}

// ──────────────────────────────────────────
// Thumbnail file picker
// ──────────────────────────────────────────
function onThumbnailPick(e) {
    const file = e.target.files[0];
    if (!file) return;
    form.value.thumbnailFile    = file;
    form.value.thumbnailPreview = URL.createObjectURL(file);
}

function clearThumbnail() {
    form.value.thumbnailFile    = null;
    form.value.thumbnailPreview = null;
    // Reset the file input
    const el = document.getElementById('field-place-thumb');
    if (el) el.value = '';
}

// ──────────────────────────────────────────
// Gallery file picker
// ──────────────────────────────────────────
function onGalleryPick(e) {
    const files = Array.from(e.target.files);
    galleryFiles.value = files;
    galleryPreviews.value = files.map(f => ({
        url:  URL.createObjectURL(f),
        name: f.name,
    }));
}

function removeGalleryPreview(index) {
    galleryFiles.value.splice(index, 1);
    galleryPreviews.value.splice(index, 1);
}

// ──────────────────────────────────────────
// Save place (create / update)
// ──────────────────────────────────────────
async function savePlace() {
    formErrors.value = {};
    saving.value = true;

    // Build FormData so we can attach the file
    const fd = new FormData();
    fd.append('category_id',       form.value.category_id);
    fd.append('name',              form.value.name);
    fd.append('description',       form.value.description);
    fd.append('distance_km',       form.value.distance_km);
    fd.append('map_link',          form.value.map_link         || '');
    if (form.value.lat !== '') fd.append('lat', form.value.lat);
    if (form.value.lng !== '') fd.append('lng', form.value.lng);
    fd.append('opening_times',     form.value.opening_times     || '');
    fd.append('entry_fee',         form.value.entry_fee         || '');
    fd.append('dress_code',        form.value.dress_code        || '');
    fd.append('trail_difficulty',  form.value.trail_difficulty  || '');
    fd.append('photography_rules', form.value.photography_rules || '');
    fd.append('travel_tips',       form.value.travel_tips       || '');

    if (form.value.thumbnailFile) {
        fd.append('thumbnail', form.value.thumbnailFile);
    }

    try {
        if (isEditing.value) {
            // Laravel doesn't support files via PUT — use POST + _method spoofing
            fd.append('_method', 'PUT');
            const res = await axiosClient.post(
                `/api/admin/places/${form.value.id}`,
                fd,
                { headers: { 'Content-Type': 'multipart/form-data' } }
            );
            const idx = places.value.findIndex(p => p.id === form.value.id);
            if (idx !== -1) places.value[idx] = res.data;
            flash('Place updated successfully.');
        } else {
            const res = await axiosClient.post('/api/admin/places', fd, {
                headers: { 'Content-Type': 'multipart/form-data' },
            });
            places.value.push(res.data);
            flash('Place created successfully.');
        }
        closeModal();
    } catch (e) {
        if (e.response?.data?.errors) {
            formErrors.value = e.response.data.errors;
        } else {
            formErrors.value = { general: [e.response?.data?.message || 'An error occurred.'] };
        }
    } finally {
        saving.value = false;
    }
}

// ──────────────────────────────────────────
// Gallery — upload new images
// ──────────────────────────────────────────
async function uploadGalleryImages() {
    if (!galleryFiles.value.length) return;
    galleryUploading.value = true;

    const fd = new FormData();
    galleryFiles.value.forEach(f => fd.append('images[]', f));

    try {
        const res = await axiosClient.post(
            `/api/admin/places/${form.value.id}/images`,
            fd,
            { headers: { 'Content-Type': 'multipart/form-data' } }
        );
        // Append to the local form images list
        form.value.images.push(...res.data);
        // Also update the master places array
        const idx = places.value.findIndex(p => p.id === form.value.id);
        if (idx !== -1) places.value[idx].images = form.value.images;

        // Clear pending picks
        galleryFiles.value    = [];
        galleryPreviews.value = [];
        const el = document.getElementById('field-gallery-pick');
        if (el) el.value = '';
        flash('Images uploaded.');
    } catch (e) {
        error.value = e.response?.data?.message || 'Failed to upload images.';
    } finally {
        galleryUploading.value = false;
    }
}

// ──────────────────────────────────────────
// Gallery — delete an existing image
// ──────────────────────────────────────────
async function deleteGalleryImage(image) {
    deletingImageId.value = image.id;
    try {
        await axiosClient.delete(`/api/admin/place-images/${image.id}`);
        form.value.images = form.value.images.filter(i => i.id !== image.id);
        // Sync master array
        const idx = places.value.findIndex(p => p.id === form.value.id);
        if (idx !== -1) places.value[idx].images = form.value.images;
        flash('Image deleted.');
    } catch (e) {
        error.value = e.response?.data?.message || 'Failed to delete image.';
    } finally {
        deletingImageId.value = null;
    }
}

// ──────────────────────────────────────────
// Delete place
// ──────────────────────────────────────────
function confirmDelete(place) {
    pendingDelete.value     = place;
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
        await axiosClient.delete(`/api/admin/places/${pendingDelete.value.id}`);
        places.value = places.value.filter(p => p.id !== pendingDelete.value.id);
        flash('Place deleted.');
    } catch (e) {
        error.value = e.response?.data?.message || 'Failed to delete place.';
    } finally {
        deletingId.value  = null;
        pendingDelete.value = null;
    }
}

// ──────────────────────────────────────────
// Sort / Flash / Helpers
// ──────────────────────────────────────────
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

const difficultyColors = {
    Easy:     { bg: '#bbf7d0', text: '#15803d' },
    Moderate: { bg: '#fef9c3', text: '#a16207' },
    Hard:     { bg: '#fed7aa', text: '#c2410c' },
    Expert:   { bg: '#fecaca', text: '#b91c1c' },
};

function fieldError(field) {
    return formErrors.value[field]?.[0] ?? '';
}
</script>

<template>
    <DashboardLayout>
        <template #breadcrumb>
            <div>
                <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Admin Panel</p>
                <h1 class="text-lg font-semibold text-slate-800">Places</h1>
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

        <!-- Top bar: search + add -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="relative w-full sm:w-80">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input
                    id="place-search"
                    v-model="search"
                    type="text"
                    placeholder="Search places or categories…"
                    class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#00ed64]/40 focus:border-[#00ed64] transition"
                />
            </div>

            <button
                id="btn-add-place"
                @click="openCreate"
                class="flex items-center gap-2 px-4 py-2.5 bg-[#00ed64] hover:bg-[#00c853] active:scale-95 text-slate-900 font-semibold text-sm rounded-xl shadow transition-all duration-150"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                Add Place
            </button>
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
            <div v-for="i in 6" :key="i" class="h-14 border-b border-slate-50 bg-white"></div>
        </div>

        <!-- Empty state -->
        <div v-else-if="filtered.length === 0 && !error"
            class="bg-white rounded-2xl border border-slate-100 shadow-sm flex flex-col items-center justify-center py-20 px-6 text-center"
        >
            <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
                <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <p class="text-slate-600 font-medium text-sm">No places found</p>
            <p class="text-slate-400 text-xs mt-1">
                {{ search ? 'Try a different search term.' : 'Click "Add Place" to add the first location.' }}
            </p>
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
                                <button @click="toggleSort('category')" class="flex items-center gap-1 hover:text-slate-800 transition-colors">
                                    Category
                                    <span v-if="sortBy === 'category'" class="text-[#00c853]">{{ sortDir === 'asc' ? '↑' : '↓' }}</span>
                                </button>
                            </th>
                            <th class="px-5 py-3.5 text-left">
                                <button @click="toggleSort('distance_km')" class="flex items-center gap-1 hover:text-slate-800 transition-colors">
                                    Distance
                                    <span v-if="sortBy === 'distance_km'" class="text-[#00c853]">{{ sortDir === 'asc' ? '↑' : '↓' }}</span>
                                </button>
                            </th>
                            <th class="px-5 py-3.5 text-left">Difficulty</th>
                            <th class="px-5 py-3.5 text-left">Entry Fee</th>
                            <th class="px-5 py-3.5 text-left">Gallery</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <tr
                            v-for="place in filtered"
                            :key="place.id"
                            class="group hover:bg-slate-50/60 transition-colors"
                        >
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <!-- Thumbnail -->
                                    <div v-if="place.thumbnail_url"
                                        class="w-9 h-9 rounded-lg overflow-hidden flex-shrink-0 border border-slate-100"
                                    >
                                        <img :src="place.thumbnail_url" :alt="place.name" class="w-full h-full object-cover"/>
                                    </div>
                                    <div v-else class="w-9 h-9 rounded-lg bg-[#00ed64]/10 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4 text-[#00c853]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-800 leading-tight">{{ place.name }}</p>
                                        <p class="text-xs text-slate-400 mt-0.5 truncate max-w-[200px]">{{ place.description }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                                    {{ place.category?.category_name ?? '—' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-slate-600 font-medium">
                                {{ place.distance_km }} km
                            </td>
                            <td class="px-5 py-4">
                                <span
                                    v-if="place.trail_difficulty"
                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold"
                                    :style="`background:${difficultyColors[place.trail_difficulty]?.bg}; color:${difficultyColors[place.trail_difficulty]?.text}`"
                                >
                                    {{ place.trail_difficulty }}
                                </span>
                                <span v-else class="text-slate-400 text-xs">—</span>
                            </td>
                            <td class="px-5 py-4 text-slate-600 text-xs">
                                {{ place.entry_fee || '—' }}
                            </td>
                            <!-- Gallery count with mini strip -->
                            <td class="px-5 py-4">
                                <div v-if="place.images?.length" class="flex items-center gap-1.5">
                                    <div class="flex -space-x-2">
                                        <img
                                            v-for="img in place.images.slice(0, 3)"
                                            :key="img.id"
                                            :src="img.image_url"
                                            class="w-7 h-7 rounded-md object-cover border-2 border-white"
                                        />
                                    </div>
                                    <span v-if="place.images.length > 3" class="text-xs text-slate-400 font-medium">
                                        +{{ place.images.length - 3 }}
                                    </span>
                                </div>
                                <span v-else class="text-slate-300 text-xs">—</span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity duration-150">
                                    <button
                                        :id="`btn-edit-place-${place.id}`"
                                        @click="openEdit(place)"
                                        title="Edit"
                                        class="p-1.5 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-colors"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                    <button
                                        :id="`btn-delete-place-${place.id}`"
                                        @click="confirmDelete(place)"
                                        title="Delete"
                                        :disabled="deletingId === place.id"
                                        class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors disabled:opacity-40"
                                    >
                                        <svg v-if="deletingId !== place.id" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        <svg v-else class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer count -->
        <div v-if="!loading && places.length > 0" class="mt-4 flex items-center justify-between text-xs text-slate-400 px-1">
            <span>{{ filtered.length }} of {{ places.length }} places</span>
        </div>

        <!-- ──────────────────────────────────────────
             Create / Edit Modal
             ────────────────────────────────────────── -->
        <Transition name="modal">
            <div v-if="showModal" class="fixed inset-0 z-40 flex items-center justify-center p-4">
                <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" @click="closeModal"></div>
                <div class="relative z-10 w-full max-w-2xl bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">

                    <!-- Modal header -->
                    <div class="px-6 pt-6 pb-4 border-b border-slate-100 flex items-center justify-between flex-shrink-0">
                        <h2 class="text-base font-bold text-slate-800">
                            {{ isEditing ? 'Edit Place' : 'New Place' }}
                        </h2>
                        <button @click="closeModal" class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Modal body -->
                    <div class="px-6 py-5 space-y-5 overflow-y-auto flex-1">

                        <!-- General error -->
                        <div v-if="formErrors.general" class="bg-red-50 text-red-700 text-sm rounded-xl px-4 py-3 border border-red-200">
                            {{ formErrors.general[0] }}
                        </div>

                        <!-- Section: Core info -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Name -->
                            <div class="sm:col-span-2">
                                <label for="field-place-name" class="block text-xs font-semibold text-slate-600 mb-1.5">
                                    Place Name <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="field-place-name"
                                    v-model="form.name"
                                    type="text"
                                    placeholder="e.g. Knuckles Mountain Range"
                                    class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#00ed64]/40 focus:border-[#00ed64] transition"
                                    :class="fieldError('name') ? 'border-red-300 bg-red-50' : 'border-slate-200'"
                                />
                                <p v-if="fieldError('name')" class="mt-1 text-xs text-red-600">{{ fieldError('name') }}</p>
                            </div>

                            <!-- Category -->
                            <div>
                                <label for="field-place-category" class="block text-xs font-semibold text-slate-600 mb-1.5">
                                    Category <span class="text-red-500">*</span>
                                </label>
                                <select
                                    id="field-place-category"
                                    v-model="form.category_id"
                                    class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#00ed64]/40 focus:border-[#00ed64] transition appearance-none bg-white"
                                    :class="fieldError('category_id') ? 'border-red-300 bg-red-50' : 'border-slate-200'"
                                >
                                    <option value="" disabled>Select a category…</option>
                                    <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                                        {{ cat.category_name }}
                                    </option>
                                </select>
                                <p v-if="fieldError('category_id')" class="mt-1 text-xs text-red-600">{{ fieldError('category_id') }}</p>
                            </div>

                            <!-- Distance -->
                            <div>
                                <label for="field-place-distance" class="block text-xs font-semibold text-slate-600 mb-1.5">
                                    Distance (km) <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="field-place-distance"
                                    v-model="form.distance_km"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    placeholder="e.g. 12.5"
                                    class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#00ed64]/40 focus:border-[#00ed64] transition"
                                    :class="fieldError('distance_km') ? 'border-red-300 bg-red-50' : 'border-slate-200'"
                                />
                                <p v-if="fieldError('distance_km')" class="mt-1 text-xs text-red-600">{{ fieldError('distance_km') }}</p>
                            </div>
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="field-place-desc" class="block text-xs font-semibold text-slate-600 mb-1.5">
                                Description <span class="text-red-500">*</span>
                            </label>
                            <textarea
                                id="field-place-desc"
                                v-model="form.description"
                                rows="3"
                                placeholder="Brief description of the place…"
                                class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#00ed64]/40 focus:border-[#00ed64] transition resize-none"
                                :class="fieldError('description') ? 'border-red-300 bg-red-50' : 'border-slate-200'"
                            ></textarea>
                            <p v-if="fieldError('description')" class="mt-1 text-xs text-red-600">{{ fieldError('description') }}</p>
                        </div>

                        <!-- Google Maps Link + Coordinates -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2">
                                <label for="field-place-maplink" class="block text-xs font-semibold text-slate-600 mb-1.5">
                                    Google Maps Link <span class="text-slate-400 font-normal">(optional)</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </span>
                                    <input
                                        id="field-place-maplink"
                                        v-model="form.map_link"
                                        type="url"
                                        placeholder="https://maps.app.goo.gl/…"
                                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#00ed64]/40 focus:border-[#00ed64] transition"
                                        :class="fieldError('map_link') ? 'border-red-300 bg-red-50' : 'border-slate-200'"
                                    />
                                </div>
                                <p v-if="fieldError('map_link')" class="mt-1 text-xs text-red-600">{{ fieldError('map_link') }}</p>
                                <p v-if="form.map_link" class="mt-1.5 text-xs text-slate-400 flex items-center gap-1">
                                    <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    <a :href="form.map_link" target="_blank" rel="noopener noreferrer" class="truncate text-[#00a842] hover:underline">Open in Google Maps</a>
                                </p>
                            </div>

                            <!-- Latitude -->
                            <div>
                                <label for="field-place-lat" class="block text-xs font-semibold text-slate-600 mb-1.5">
                                    Latitude <span class="text-slate-400 font-normal">(for map marker)</span>
                                </label>
                                <input
                                    id="field-place-lat"
                                    v-model="form.lat"
                                    type="number"
                                    step="0.0000001"
                                    placeholder="e.g. 7.2533"
                                    class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#00ed64]/40 focus:border-[#00ed64] transition"
                                    :class="fieldError('lat') ? 'border-red-300 bg-red-50' : 'border-slate-200'"
                                />
                                <p v-if="fieldError('lat')" class="mt-1 text-xs text-red-600">{{ fieldError('lat') }}</p>
                            </div>

                            <!-- Longitude -->
                            <div>
                                <label for="field-place-lng" class="block text-xs font-semibold text-slate-600 mb-1.5">
                                    Longitude <span class="text-slate-400 font-normal">(for map marker)</span>
                                </label>
                                <input
                                    id="field-place-lng"
                                    v-model="form.lng"
                                    type="number"
                                    step="0.0000001"
                                    placeholder="e.g. 80.4464"
                                    class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#00ed64]/40 focus:border-[#00ed64] transition"
                                    :class="fieldError('lng') ? 'border-red-300 bg-red-50' : 'border-slate-200'"
                                />
                                <p v-if="fieldError('lng')" class="mt-1 text-xs text-red-600">{{ fieldError('lng') }}</p>
                            </div>
                        </div>

                        <!-- Divider: Optional Details -->
                        <div class="relative">
                            <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                <div class="w-full border-t border-slate-100"></div>
                            </div>
                            <div class="relative flex justify-center">
                                <span class="bg-white px-3 text-xs text-slate-400 font-medium uppercase tracking-wider">Optional Details</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Opening Times -->
                            <div>
                                <label for="field-place-opening" class="block text-xs font-semibold text-slate-600 mb-1.5">Opening Times</label>
                                <input id="field-place-opening" v-model="form.opening_times" type="text"
                                    placeholder="e.g. 6 AM – 6 PM daily"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#00ed64]/40 focus:border-[#00ed64] transition"
                                />
                            </div>

                            <!-- Entry Fee -->
                            <div>
                                <label for="field-place-fee" class="block text-xs font-semibold text-slate-600 mb-1.5">Entry Fee</label>
                                <input id="field-place-fee" v-model="form.entry_fee" type="text"
                                    placeholder="e.g. LKR 500 adults, Free"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#00ed64]/40 focus:border-[#00ed64] transition"
                                />
                            </div>

                            <!-- Dress Code -->
                            <div>
                                <label for="field-place-dress" class="block text-xs font-semibold text-slate-600 mb-1.5">Dress Code</label>
                                <input id="field-place-dress" v-model="form.dress_code" type="text"
                                    placeholder="e.g. Modest clothing required"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#00ed64]/40 focus:border-[#00ed64] transition"
                                />
                            </div>

                            <!-- Trail Difficulty -->
                            <div>
                                <label for="field-place-difficulty" class="block text-xs font-semibold text-slate-600 mb-1.5">Trail Difficulty</label>
                                <select id="field-place-difficulty" v-model="form.trail_difficulty"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#00ed64]/40 focus:border-[#00ed64] transition appearance-none bg-white"
                                >
                                    <option value="">None</option>
                                    <option value="Easy">Easy</option>
                                    <option value="Moderate">Moderate</option>
                                    <option value="Hard">Hard</option>
                                    <option value="Expert">Expert</option>
                                </select>
                            </div>

                            <!-- Photography Rules -->
                            <div class="sm:col-span-2">
                                <label for="field-place-photo" class="block text-xs font-semibold text-slate-600 mb-1.5">Photography Rules</label>
                                <input id="field-place-photo" v-model="form.photography_rules" type="text"
                                    placeholder="e.g. No flash photography inside"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#00ed64]/40 focus:border-[#00ed64] transition"
                                />
                            </div>

                            <!-- Travel Tips -->
                            <div class="sm:col-span-2">
                                <label for="field-place-tips" class="block text-xs font-semibold text-slate-600 mb-1.5">Travel Tips</label>
                                <textarea id="field-place-tips" v-model="form.travel_tips" rows="3"
                                    placeholder="Helpful tips for visitors…"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#00ed64]/40 focus:border-[#00ed64] transition resize-none"
                                ></textarea>
                            </div>
                        </div>

                        <!-- Divider: Images -->
                        <div class="relative">
                            <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                <div class="w-full border-t border-slate-100"></div>
                            </div>
                            <div class="relative flex justify-center">
                                <span class="bg-white px-3 text-xs text-slate-400 font-medium uppercase tracking-wider">Images</span>
                            </div>
                        </div>

                        <!-- ── Thumbnail Upload ── -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-2">
                                Thumbnail
                            </label>

                            <!-- Preview -->
                            <div v-if="form.thumbnailPreview" class="relative w-full mb-3 rounded-xl overflow-hidden border border-slate-200 bg-slate-50">
                                <img :src="form.thumbnailPreview" alt="Thumbnail preview" class="w-full h-40 object-cover"/>
                                <button
                                    type="button"
                                    @click="clearThumbnail"
                                    class="absolute top-2 right-2 p-1 rounded-lg bg-white/80 hover:bg-white text-slate-500 hover:text-red-500 shadow transition-colors"
                                    title="Remove thumbnail"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>

                            <!-- Dropzone / file input -->
                            <label
                                for="field-place-thumb"
                                class="flex flex-col items-center justify-center w-full h-24 border-2 border-dashed border-slate-200 rounded-xl cursor-pointer hover:border-[#00ed64] hover:bg-[#00ed64]/5 transition-colors group"
                            >
                                <svg class="w-6 h-6 text-slate-300 group-hover:text-[#00c853] mb-1 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-xs text-slate-400 group-hover:text-slate-600 transition-colors">
                                    {{ form.thumbnailPreview ? 'Change thumbnail' : 'Click to upload thumbnail' }}
                                </span>
                                <span class="text-xs text-slate-300 mt-0.5">JPG, PNG, WebP · max 10 MB</span>
                                <input
                                    id="field-place-thumb"
                                    type="file"
                                    accept="image/*"
                                    class="hidden"
                                    @change="onThumbnailPick"
                                />
                            </label>
                            <p v-if="fieldError('thumbnail')" class="mt-1 text-xs text-red-600">{{ fieldError('thumbnail') }}</p>
                        </div>

                        <!-- ── Gallery Images (edit mode only) ── -->
                        <div v-if="isEditing">
                            <label class="block text-xs font-semibold text-slate-600 mb-2">
                                Gallery Images
                                <span class="ml-1 text-slate-400 font-normal">({{ form.images.length }} uploaded)</span>
                            </label>

                            <!-- Existing images grid -->
                            <div v-if="form.images.length" class="grid grid-cols-3 sm:grid-cols-4 gap-2 mb-3">
                                <div
                                    v-for="img in form.images"
                                    :key="img.id"
                                    class="relative group/img aspect-square rounded-lg overflow-hidden border border-slate-100 bg-slate-50"
                                >
                                    <img :src="img.image_url" :alt="img.caption || 'Gallery image'" class="w-full h-full object-cover"/>
                                    <!-- Delete overlay -->
                                    <div class="absolute inset-0 bg-black/0 group-hover/img:bg-black/40 transition-colors flex items-center justify-center">
                                        <button
                                            type="button"
                                            @click="deleteGalleryImage(img)"
                                            :disabled="deletingImageId === img.id"
                                            class="opacity-0 group-hover/img:opacity-100 transition-opacity p-1.5 rounded-lg bg-red-500 hover:bg-red-600 text-white shadow disabled:opacity-60"
                                            title="Delete image"
                                        >
                                            <svg v-if="deletingImageId !== img.id" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                            <svg v-else class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                                            </svg>
                                        </button>
                                    </div>
                                    <!-- Caption tooltip -->
                                    <div v-if="img.caption" class="absolute bottom-0 inset-x-0 bg-black/50 text-white text-[10px] px-1.5 py-0.5 truncate">
                                        {{ img.caption }}
                                    </div>
                                </div>
                            </div>
                            <p v-else class="text-xs text-slate-400 mb-3">No gallery images yet.</p>

                            <!-- Pending upload previews -->
                            <div v-if="galleryPreviews.length" class="grid grid-cols-3 sm:grid-cols-4 gap-2 mb-3">
                                <div
                                    v-for="(prev, i) in galleryPreviews"
                                    :key="i"
                                    class="relative aspect-square rounded-lg overflow-hidden border-2 border-dashed border-[#00ed64]/60 bg-[#00ed64]/5"
                                >
                                    <img :src="prev.url" :alt="prev.name" class="w-full h-full object-cover opacity-80"/>
                                    <button
                                        type="button"
                                        @click="removeGalleryPreview(i)"
                                        class="absolute top-1 right-1 p-0.5 rounded bg-white/80 text-slate-500 hover:text-red-500 transition-colors"
                                    >
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                    <div class="absolute bottom-0 inset-x-0 bg-[#00ed64]/70 text-white text-[10px] px-1.5 py-0.5 text-center font-medium">
                                        New
                                    </div>
                                </div>
                            </div>

                            <!-- Add images row -->
                            <div class="flex items-center gap-3">
                                <label
                                    for="field-gallery-pick"
                                    class="flex items-center gap-2 px-3 py-2 rounded-xl border border-dashed border-slate-300 hover:border-[#00ed64] hover:bg-[#00ed64]/5 cursor-pointer transition-colors text-xs text-slate-500 hover:text-slate-700"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Add images
                                    <input
                                        id="field-gallery-pick"
                                        type="file"
                                        accept="image/*"
                                        multiple
                                        class="hidden"
                                        @change="onGalleryPick"
                                    />
                                </label>

                                <button
                                    v-if="galleryFiles.length"
                                    type="button"
                                    @click="uploadGalleryImages"
                                    :disabled="galleryUploading"
                                    class="flex items-center gap-1.5 px-3 py-2 rounded-xl bg-[#00ed64] hover:bg-[#00c853] disabled:opacity-60 text-slate-900 font-semibold text-xs transition-all active:scale-95"
                                >
                                    <svg v-if="galleryUploading" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                                    </svg>
                                    <svg v-else class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                    </svg>
                                    {{ galleryUploading ? 'Uploading…' : `Upload ${galleryFiles.length} image${galleryFiles.length > 1 ? 's' : ''}` }}
                                </button>
                            </div>
                        </div>

                        <!-- Gallery hint for new places -->
                        <div v-else class="rounded-xl border border-dashed border-slate-200 px-4 py-3 flex items-start gap-3">
                            <svg class="w-4 h-4 text-slate-300 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20A10 10 0 0012 2z"/>
                            </svg>
                            <p class="text-xs text-slate-400">Gallery images can be added after saving the place.</p>
                        </div>

                    </div>

                    <!-- Modal footer -->
                    <div class="px-6 pb-6 pt-4 border-t border-slate-100 flex items-center justify-end gap-3 flex-shrink-0">
                        <button
                            @click="closeModal"
                            class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50 transition-colors"
                        >
                            Cancel
                        </button>
                        <button
                            id="btn-save-place"
                            @click="savePlace"
                            :disabled="saving"
                            class="flex items-center gap-2 px-5 py-2.5 bg-[#00ed64] hover:bg-[#00c853] disabled:opacity-60 text-slate-900 font-semibold text-sm rounded-xl transition-all duration-150 active:scale-95"
                        >
                            <svg v-if="saving" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                            </svg>
                            {{ saving ? 'Saving…' : (isEditing ? 'Update Place' : 'Create Place') }}
                        </button>
                    </div>
                </div>
            </div>
        </Transition>

        <!-- Delete confirm modal -->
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
                        <h3 class="text-base font-bold text-slate-800 text-center mb-1">Delete Place?</h3>
                        <p class="text-sm text-slate-500 text-center">
                            "<span class="font-semibold text-slate-700">{{ pendingDelete?.name }}</span>" will be permanently removed including all its images. This cannot be undone.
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
                            id="btn-confirm-delete-place"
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
