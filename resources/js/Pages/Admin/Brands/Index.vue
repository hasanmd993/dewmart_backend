<script setup>
import { ref, watch } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import CustomSelect from '@/Components/CustomSelect.vue';
import Pagination from '@/Components/Pagination.vue';
import ActionMenu from '@/Components/ActionMenu.vue';
import {
    Award,
    CheckCircle2,
    XCircle,
    Package,
    Search,
    Plus,
    Edit2,
    Trash2,
    Power,
    UploadCloud,
    X,
    ExternalLink,
    Loader2,
} from 'lucide-vue-next';

const props = defineProps({
    brands: Object,
    metrics: Object,
    filters: Object,
});

const searchQuery = ref(props.filters?.search || '');
const statusFilter = ref(props.filters?.status || '');

const statusOptions = [
    { value: '', label: 'All Statuses' },
    { value: 'active', label: 'Active' },
    { value: 'inactive', label: 'Inactive' },
];

function applyFilters() {
    router.get(
        route('admin.brands.index'),
        {
            search: searchQuery.value || undefined,
            status: statusFilter.value || undefined,
        },
        { preserveState: true, replace: true }
    );
}

watch(statusFilter, () => applyFilters());

const showModal = ref(false);
const editingBrand = ref(null);
const uploadingLogo = ref(false);
const logoInput = ref(null);

const form = useForm({
    name: '',
    slug: '',
    logo: '',
    website: '',
    description: '',
    is_active: true,
});

function openCreateModal() {
    editingBrand.value = null;
    form.reset();
    form.is_active = true;
    form.clearErrors();
    showModal.value = true;
}

function openEditModal(brand) {
    editingBrand.value = brand;
    form.name = brand.name || '';
    form.slug = brand.slug || '';
    form.logo = brand.logo || '';
    form.website = brand.website || '';
    form.description = brand.description || '';
    form.is_active = Boolean(brand.is_active);
    form.clearErrors();
    showModal.value = true;
}

async function handleLogoUpload(e) {
    const file = e.target.files?.[0];
    if (!file) return;

    uploadingLogo.value = true;
    const data = new FormData();
    data.append('logo', file);

    try {
        const res = await fetch(route('admin.brands.upload-logo'), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                Accept: 'application/json',
            },
            body: data,
        });
        const json = await res.json();
        if (res.ok && json.url) {
            form.logo = json.url;
        }
    } finally {
        uploadingLogo.value = false;
        if (logoInput.value) logoInput.value.value = '';
    }
}

function submitForm() {
    if (editingBrand.value) {
        form.put(route('admin.brands.update', editingBrand.value.id), {
            preserveScroll: true,
            onSuccess: () => {
                showModal.value = false;
            },
        });
    } else {
        form.post(route('admin.brands.store'), {
            preserveScroll: true,
            onSuccess: () => {
                showModal.value = false;
                form.reset();
            },
        });
    }
}

function toggleStatus(brand) {
    router.patch(route('admin.brands.toggle-status', brand.id), {}, { preserveScroll: true });
}

function deleteBrand(brand) {
    if (!confirm(`Delete brand "${brand.name}"? Linked products will keep their data without a brand.`)) {
        return;
    }
    router.delete(route('admin.brands.destroy', brand.id), { preserveScroll: true });
}
</script>

<template>
    <AdminLayout>
        <Head title="Brands - Admin" />

        <template #header>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-xl font-black text-slate-900 dark:text-white tracking-tight">
                        Brands Directory
                    </h1>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        Manage storefront brands, logos, and product associations.
                    </p>
                </div>
            </div>
        </template>

        <div class="space-y-6 pb-12">
            <!-- Metric KPI Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white dark:bg-slate-900 rounded-3xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-xs">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Brands</p>
                            <p class="text-2xl font-black text-slate-900 dark:text-white mt-1">{{ metrics.total_brands }}</p>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">All registered brands</p>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
                            <Award class="w-6 h-6" />
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-3xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-xs">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-500">Active Brands</p>
                            <p class="text-2xl font-black text-emerald-600 dark:text-emerald-400 mt-1">{{ metrics.active_brands }}</p>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Visible on storefront</p>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                            <CheckCircle2 class="w-6 h-6" />
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-3xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-xs">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Inactive</p>
                            <p class="text-2xl font-black text-slate-700 dark:text-slate-300 mt-1">{{ metrics.inactive_brands }}</p>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Hidden from storefront</p>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-slate-500/10 text-slate-500 flex items-center justify-center">
                            <XCircle class="w-6 h-6" />
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-3xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-xs">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-purple-500">Linked Products</p>
                            <p class="text-2xl font-black text-purple-600 dark:text-purple-400 mt-1">{{ metrics.linked_products }}</p>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Assigned to brands</p>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-purple-500/10 text-purple-600 dark:text-purple-400 flex items-center justify-center">
                            <Package class="w-6 h-6" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Toolbar & Filter Bar -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-4 shadow-xs flex flex-col sm:flex-row gap-3 items-center justify-between">
                <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto flex-1">
                    <div class="relative w-full sm:w-72">
                        <Search class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                        <input
                            v-model="searchQuery"
                            @keyup.enter="applyFilters"
                            type="text"
                            placeholder="Search brand name, slug, website..."
                            class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl text-xs text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:ring-2 focus:ring-indigo-500"
                        />
                    </div>

                    <div class="w-40">
                        <CustomSelect v-model="statusFilter" :options="statusOptions" />
                    </div>
                </div>

                <button
                    @click="openCreateModal"
                    type="button"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-2xl shadow-md shadow-indigo-600/20 transition cursor-pointer"
                >
                    <Plus class="w-4 h-4" />
                    Add Brand
                </button>
            </div>

            <!-- Brands Table -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 dark:border-slate-800 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                <th class="px-6 py-4">Brand</th>
                                <th class="px-6 py-4">Slug</th>
                                <th class="px-6 py-4">Website</th>
                                <th class="px-6 py-4">Products</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-sm">
                            <tr
                                v-for="brand in brands.data"
                                :key="brand.id"
                                class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors"
                            >
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center overflow-hidden shrink-0">
                                            <img v-if="brand.logo" :src="brand.logo" :alt="brand.name" class="w-full h-full object-contain p-1" />
                                            <Award v-else class="w-5 h-5 text-slate-400" />
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-900 dark:text-white">{{ brand.name }}</p>
                                            <p v-if="brand.description" class="text-xs text-slate-500 dark:text-slate-400 truncate max-w-xs">{{ brand.description }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs font-mono text-slate-500 dark:text-slate-400">
                                    {{ brand.slug }}
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <a
                                        v-if="brand.website"
                                        :href="brand.website"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1 text-indigo-600 dark:text-indigo-400 hover:underline"
                                    >
                                        Visit
                                        <ExternalLink class="w-3 h-3" />
                                    </a>
                                    <span v-else class="text-slate-400">—</span>
                                </td>
                                <td class="px-6 py-4 text-xs font-bold text-slate-700 dark:text-slate-300">
                                    {{ brand.products_count ?? 0 }}
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        :class="[
                                            brand.is_active
                                                ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-400'
                                                : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400',
                                            'inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold'
                                        ]"
                                    >
                                        {{ brand.is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <ActionMenu>
                                        <button
                                            type="button"
                                            @click="openEditModal(brand)"
                                            class="flex items-center gap-2 px-3 py-2 hover:bg-slate-50 dark:hover:bg-slate-700/60 text-left w-full"
                                        >
                                            <Edit2 class="w-3.5 h-3.5 text-slate-400" />
                                            Edit Brand
                                        </button>
                                        <button
                                            type="button"
                                            @click="toggleStatus(brand)"
                                            class="flex items-center gap-2 px-3 py-2 hover:bg-slate-50 dark:hover:bg-slate-700/60 text-left w-full"
                                        >
                                            <Power class="w-3.5 h-3.5 text-slate-400" />
                                            {{ brand.is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                        <button
                                            type="button"
                                            @click="deleteBrand(brand)"
                                            class="flex items-center gap-2 px-3 py-2 text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/30 text-left w-full"
                                        >
                                            <Trash2 class="w-3.5 h-3.5" />
                                            Delete
                                        </button>
                                    </ActionMenu>
                                </td>
                            </tr>

                            <tr v-if="!brands.data || brands.data.length === 0">
                                <td colspan="6" class="px-6 py-12 text-center text-slate-400 text-sm">
                                    No brands found. Click "Add Brand" to create your first brand.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-if="brands.links && brands.links.length > 3" class="px-6 py-4 border-t border-slate-100 dark:border-slate-800">
                    <Pagination :links="brands.links" />
                </div>
            </div>
        </div>

        <!-- Create / Edit Modal -->
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-2xl w-full max-w-lg overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-800">
                    <h3 class="text-base font-black text-slate-900 dark:text-white">
                        {{ editingBrand ? 'Edit Brand' : 'Create New Brand' }}
                    </h3>
                    <button @click="showModal = false" type="button" class="p-1.5 rounded-xl text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800">
                        <X class="w-4 h-4" />
                    </button>
                </div>

                <form @submit.prevent="submitForm" class="p-6 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Brand Name *</label>
                            <input
                                v-model="form.name"
                                type="text"
                                required
                                placeholder="e.g., CeraVe"
                                class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white"
                            />
                            <p v-if="form.errors.name" class="text-xs text-rose-500 mt-1">{{ form.errors.name }}</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Slug (optional)</label>
                            <input
                                v-model="form.slug"
                                type="text"
                                placeholder="auto-generated"
                                class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white"
                            />
                            <p v-if="form.errors.slug" class="text-xs text-rose-500 mt-1">{{ form.errors.slug }}</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Brand Logo</label>
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center overflow-hidden shrink-0">
                                <img v-if="form.logo" :src="form.logo" alt="Preview" class="w-full h-full object-contain p-1" />
                                <Award v-else class="w-5 h-5 text-slate-400" />
                            </div>
                            <input
                                v-model="form.logo"
                                type="text"
                                placeholder="/storage/brands/logo.png"
                                class="flex-1 px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white"
                            />
                            <label class="inline-flex items-center gap-1.5 px-3 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-xs font-bold text-slate-700 dark:text-slate-200 cursor-pointer shrink-0">
                                <Loader2 v-if="uploadingLogo" class="w-3.5 h-3.5 animate-spin" />
                                <UploadCloud v-else class="w-3.5 h-3.5" />
                                Upload
                                <input ref="logoInput" type="file" accept="image/*" class="hidden" @change="handleLogoUpload" />
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Website URL</label>
                        <input
                            v-model="form.website"
                            type="url"
                            placeholder="https://example.com"
                            class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white"
                        />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Description</label>
                        <textarea
                            v-model="form.description"
                            rows="3"
                            placeholder="Short brand summary..."
                            class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white"
                        ></textarea>
                    </div>

                    <label class="flex items-center gap-2.5 cursor-pointer">
                        <input v-model="form.is_active" type="checkbox" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" />
                        <span class="text-xs font-bold text-slate-700 dark:text-slate-300">Active (visible on storefront)</span>
                    </label>

                    <div class="flex justify-end gap-2.5 pt-2">
                        <button
                            type="button"
                            @click="showModal = false"
                            class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-md shadow-indigo-600/20 disabled:opacity-50"
                        >
                            {{ form.processing ? 'Saving...' : editingBrand ? 'Save Changes' : 'Create Brand' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
