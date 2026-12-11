<script setup>
import { ref, watch } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import CustomSelect from '@/Components/CustomSelect.vue';
import Pagination from '@/Components/Pagination.vue';
import ActionMenu from '@/Components/ActionMenu.vue';
import {
    FileText,
    CheckCircle2,
    FileEdit,
    Search,
    Plus,
    Edit2,
    Trash2,
    Power,
    X,
} from 'lucide-vue-next';

const props = defineProps({
    pages: Object,
    metrics: Object,
    filters: Object,
});

const searchQuery = ref(props.filters?.search || '');
const statusFilter = ref(props.filters?.status || '');

const statusOptions = [
    { value: '', label: 'All Statuses' },
    { value: 'published', label: 'Published' },
    { value: 'draft', label: 'Draft' },
];

function applyFilters() {
    router.get(
        route('admin.pages.index'),
        {
            search: searchQuery.value || undefined,
            status: statusFilter.value || undefined,
        },
        { preserveState: true, replace: true }
    );
}

watch(statusFilter, () => applyFilters());

const showModal = ref(false);
const editingPage = ref(null);

const form = useForm({
    title: '',
    slug: '',
    content: '',
    meta_title: '',
    meta_description: '',
    is_published: true,
});

function openCreateModal() {
    editingPage.value = null;
    form.reset();
    form.is_published = true;
    form.clearErrors();
    showModal.value = true;
}

function openEditModal(cmsPage) {
    editingPage.value = cmsPage;
    form.title = cmsPage.title || '';
    form.slug = cmsPage.slug || '';
    form.content = cmsPage.content || '';
    form.meta_title = cmsPage.meta_title || '';
    form.meta_description = cmsPage.meta_description || '';
    form.is_published = Boolean(cmsPage.is_published);
    form.clearErrors();
    showModal.value = true;
}

function submitForm() {
    if (editingPage.value) {
        form.put(route('admin.pages.update', editingPage.value.id), {
            preserveScroll: true,
            onSuccess: () => {
                showModal.value = false;
            },
        });
    } else {
        form.post(route('admin.pages.store'), {
            preserveScroll: true,
            onSuccess: () => {
                showModal.value = false;
                form.reset();
            },
        });
    }
}

function toggleStatus(cmsPage) {
    router.patch(route('admin.pages.toggle-status', cmsPage.id), {}, { preserveScroll: true });
}

function deletePage(cmsPage) {
    if (!confirm(`Delete CMS page "${cmsPage.title}"?`)) {
        return;
    }
    router.delete(route('admin.pages.destroy', cmsPage.id), { preserveScroll: true });
}

function formatDate(dateStr) {
    if (!dateStr) return '—';
    return new Date(dateStr).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
    });
}
</script>

<template>
    <AdminLayout>
        <Head title="CMS Pages - Admin" />

        <template #header>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-xl font-black text-slate-900 dark:text-white tracking-tight">
                        CMS Pages
                    </h1>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        Manage storefront static pages such as About Us, Privacy Policy, and Terms.
                    </p>
                </div>
            </div>
        </template>

        <div class="space-y-6 pb-12">
            <!-- Metric KPI Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white dark:bg-slate-900 rounded-3xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-xs">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Pages</p>
                            <p class="text-2xl font-black text-slate-900 dark:text-white mt-1">{{ metrics.total_pages }}</p>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">All CMS documents</p>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
                            <FileText class="w-6 h-6" />
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-3xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-xs">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-500">Published</p>
                            <p class="text-2xl font-black text-emerald-600 dark:text-emerald-400 mt-1">{{ metrics.published_pages }}</p>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Live on storefront</p>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                            <CheckCircle2 class="w-6 h-6" />
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-3xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-xs">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-amber-500">Drafts</p>
                            <p class="text-2xl font-black text-amber-600 dark:text-amber-400 mt-1">{{ metrics.draft_pages }}</p>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Hidden from storefront</p>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-amber-500/10 text-amber-500 flex items-center justify-center">
                            <FileEdit class="w-6 h-6" />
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
                            placeholder="Search title, slug, meta title..."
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
                    Add Page
                </button>
            </div>

            <!-- Pages Table -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 dark:border-slate-800 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                <th class="px-6 py-4">Page Title</th>
                                <th class="px-6 py-4">URL Slug</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Last Updated</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-sm">
                            <tr
                                v-for="cmsPage in pages.data"
                                :key="cmsPage.id"
                                class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors"
                            >
                                <td class="px-6 py-4">
                                    <p class="font-bold text-slate-900 dark:text-white">{{ cmsPage.title }}</p>
                                    <p v-if="cmsPage.meta_title" class="text-xs text-slate-500 dark:text-slate-400 truncate max-w-sm">
                                        SEO: {{ cmsPage.meta_title }}
                                    </p>
                                </td>
                                <td class="px-6 py-4 text-xs font-mono text-indigo-600 dark:text-indigo-400">
                                    /pages/{{ cmsPage.slug }}
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        :class="[
                                            cmsPage.is_published
                                                ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-400'
                                                : 'bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-400',
                                            'inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold'
                                        ]"
                                    >
                                        {{ cmsPage.is_published ? 'Published' : 'Draft' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-500 dark:text-slate-400">
                                    {{ formatDate(cmsPage.updated_at) }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <ActionMenu>
                                        <button
                                            type="button"
                                            @click="openEditModal(cmsPage)"
                                            class="flex items-center gap-2 px-3 py-2 hover:bg-slate-50 dark:hover:bg-slate-700/60 text-left w-full"
                                        >
                                            <Edit2 class="w-3.5 h-3.5 text-slate-400" />
                                            Edit Page
                                        </button>
                                        <button
                                            type="button"
                                            @click="toggleStatus(cmsPage)"
                                            class="flex items-center gap-2 px-3 py-2 hover:bg-slate-50 dark:hover:bg-slate-700/60 text-left w-full"
                                        >
                                            <Power class="w-3.5 h-3.5 text-slate-400" />
                                            {{ cmsPage.is_published ? 'Move to Draft' : 'Publish' }}
                                        </button>
                                        <button
                                            type="button"
                                            @click="deletePage(cmsPage)"
                                            class="flex items-center gap-2 px-3 py-2 text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/30 text-left w-full"
                                        >
                                            <Trash2 class="w-3.5 h-3.5" />
                                            Delete
                                        </button>
                                    </ActionMenu>
                                </td>
                            </tr>

                            <tr v-if="!pages.data || pages.data.length === 0">
                                <td colspan="5" class="px-6 py-12 text-center text-slate-400 text-sm">
                                    No CMS pages found. Click "Add Page" to create pages like <code class="text-indigo-500">about-us</code> or <code class="text-indigo-500">privacy-policy</code>.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-if="pages.links && pages.links.length > 3" class="px-6 py-4 border-t border-slate-100 dark:border-slate-800">
                    <Pagination :links="pages.links" />
                </div>
            </div>
        </div>

        <!-- Create / Edit Modal -->
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-800">
                    <h3 class="text-base font-black text-slate-900 dark:text-white">
                        {{ editingPage ? 'Edit CMS Page' : 'Create CMS Page' }}
                    </h3>
                    <button @click="showModal = false" type="button" class="p-1.5 rounded-xl text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800">
                        <X class="w-4 h-4" />
                    </button>
                </div>

                <form @submit.prevent="submitForm" class="p-6 space-y-4 overflow-y-auto">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Page Title *</label>
                            <input
                                v-model="form.title"
                                type="text"
                                required
                                placeholder="e.g., About Us"
                                class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white"
                            />
                            <p v-if="form.errors.title" class="text-xs text-rose-500 mt-1">{{ form.errors.title }}</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Slug (e.g., about-us)</label>
                            <input
                                v-model="form.slug"
                                type="text"
                                placeholder="auto-generated"
                                class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white font-mono"
                            />
                            <p v-if="form.errors.slug" class="text-xs text-rose-500 mt-1">{{ form.errors.slug }}</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Page Content (HTML / Markdown) *</label>
                        <textarea
                            v-model="form.content"
                            rows="8"
                            required
                            placeholder="Write page content here..."
                            class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white font-mono"
                        ></textarea>
                        <p v-if="form.errors.content" class="text-xs text-rose-500 mt-1">{{ form.errors.content }}</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Meta Title (SEO)</label>
                            <input
                                v-model="form.meta_title"
                                type="text"
                                placeholder="Optional SEO title"
                                class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white"
                            />
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Meta Description (SEO)</label>
                            <input
                                v-model="form.meta_description"
                                type="text"
                                placeholder="Optional SEO description"
                                class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white"
                            />
                        </div>
                    </div>

                    <label class="flex items-center gap-2.5 cursor-pointer">
                        <input v-model="form.is_published" type="checkbox" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" />
                        <span class="text-xs font-bold text-slate-700 dark:text-slate-300">Publish page immediately</span>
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
                            {{ form.processing ? 'Saving...' : editingPage ? 'Save Changes' : 'Create Page' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
