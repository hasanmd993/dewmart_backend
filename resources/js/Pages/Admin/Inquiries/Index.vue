<script setup>
import { ref, watch } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import CustomSelect from '@/Components/CustomSelect.vue';
import Pagination from '@/Components/Pagination.vue';
import ActionMenu from '@/Components/ActionMenu.vue';
import {
    Mail,
    MailOpen,
    CheckCircle2,
    Search,
    Eye,
    Trash2,
    X,
} from 'lucide-vue-next';

const props = defineProps({
    inquiries: Object,
    metrics: Object,
    filters: Object,
});

const searchQuery = ref(props.filters?.search || '');
const statusFilter = ref(props.filters?.status || '');

const statusOptions = [
    { value: '', label: 'All Statuses' },
    { value: 'unread', label: 'Unread' },
    { value: 'read', label: 'Read' },
    { value: 'replied', label: 'Replied' },
    { value: 'archived', label: 'Archived' },
];

const modalStatusOptions = [
    { value: 'unread', label: 'Unread' },
    { value: 'read', label: 'Read' },
    { value: 'replied', label: 'Replied' },
    { value: 'archived', label: 'Archived' },
];

function applyFilters() {
    router.get(
        route('admin.inquiries.index'),
        {
            search: searchQuery.value || undefined,
            status: statusFilter.value || undefined,
        },
        { preserveState: true, replace: true }
    );
}

watch(statusFilter, () => applyFilters());

const selectedInquiry = ref(null);
const showModal = ref(false);

const form = useForm({
    status: 'read',
    admin_notes: '',
});

function openInquiry(inquiry) {
    selectedInquiry.value = inquiry;
    form.status = inquiry.status === 'unread' ? 'read' : inquiry.status;
    form.admin_notes = inquiry.admin_notes || '';
    form.clearErrors();
    showModal.value = true;
}

function submitUpdate() {
    if (!selectedInquiry.value) return;
    form.patch(route('admin.inquiries.update', selectedInquiry.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            showModal.value = false;
        },
    });
}

function quickMark(inquiry, status) {
    router.patch(
        route('admin.inquiries.update', inquiry.id),
        { status, admin_notes: inquiry.admin_notes },
        { preserveScroll: true }
    );
}

function deleteInquiry(inquiry) {
    if (!confirm(`Delete inquiry from "${inquiry.name}"?`)) {
        return;
    }
    router.delete(route('admin.inquiries.destroy', inquiry.id), { preserveScroll: true });
}

function statusBadgeClass(status) {
    switch (status) {
        case 'unread':
            return 'bg-rose-50 text-rose-700 dark:bg-rose-950/50 dark:text-rose-400';
        case 'replied':
            return 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-400';
        case 'archived':
            return 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400';
        default:
            return 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/50 dark:text-indigo-400';
    }
}

function formatDate(dateStr) {
    if (!dateStr) return '—';
    return new Date(dateStr).toLocaleString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
}
</script>

<template>
    <AdminLayout>
        <Head title="Contact Inquiries - Admin" />

        <template #header>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-xl font-black text-slate-900 dark:text-white tracking-tight">
                        Contact Inquiries
                    </h1>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        Review and manage customer messages submitted from the storefront Contact Us page.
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
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Inquiries</p>
                            <p class="text-2xl font-black text-slate-900 dark:text-white mt-1">{{ metrics.total_inquiries }}</p>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">All contact submissions</p>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
                            <MailOpen class="w-6 h-6" />
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-3xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-xs">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-rose-500">Unread</p>
                            <p class="text-2xl font-black text-rose-600 dark:text-rose-400 mt-1">{{ metrics.unread_inquiries }}</p>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Needs attention</p>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-rose-500/10 text-rose-600 dark:text-rose-400 flex items-center justify-center">
                            <Mail class="w-6 h-6" />
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-900 rounded-3xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-xs">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-500">Replied</p>
                            <p class="text-2xl font-black text-emerald-600 dark:text-emerald-400 mt-1">{{ metrics.replied_inquiries }}</p>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Resolved messages</p>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                            <CheckCircle2 class="w-6 h-6" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Toolbar & Filter Bar -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-4 shadow-xs flex flex-col sm:flex-row gap-3 items-center justify-between">
                <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto flex-1">
                    <div class="relative w-full sm:w-80">
                        <Search class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                        <input
                            v-model="searchQuery"
                            @keyup.enter="applyFilters"
                            type="text"
                            placeholder="Search name, email, subject, message..."
                            class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl text-xs text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:ring-2 focus:ring-indigo-500"
                        />
                    </div>

                    <div class="w-40">
                        <CustomSelect v-model="statusFilter" :options="statusOptions" />
                    </div>
                </div>
            </div>

            <!-- Inquiries Table -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 dark:border-slate-800 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                <th class="px-6 py-4">Sender</th>
                                <th class="px-6 py-4">Subject & Message</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Received</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-sm">
                            <tr
                                v-for="inq in inquiries.data"
                                :key="inq.id"
                                class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors"
                            >
                                <td class="px-6 py-4">
                                    <p class="font-bold text-slate-900 dark:text-white">{{ inq.name }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ inq.email }}</p>
                                    <p v-if="inq.phone" class="text-[11px] text-slate-400">{{ inq.phone }}</p>
                                </td>
                                <td class="px-6 py-4 max-w-md">
                                    <button type="button" @click="openInquiry(inq)" class="text-left group">
                                        <p class="font-bold text-slate-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition">
                                            {{ inq.subject || 'General Store Inquiry' }}
                                        </p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 truncate max-w-md mt-0.5">
                                            {{ inq.message }}
                                        </p>
                                    </button>
                                </td>
                                <td class="px-6 py-4">
                                    <span :class="[statusBadgeClass(inq.status), 'inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold capitalize']">
                                        {{ inq.status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-500 dark:text-slate-400">
                                    {{ formatDate(inq.created_at) }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <ActionMenu>
                                        <button
                                            type="button"
                                            @click="openInquiry(inq)"
                                            class="flex items-center gap-2 px-3 py-2 hover:bg-slate-50 dark:hover:bg-slate-700/60 text-left w-full"
                                        >
                                            <Eye class="w-3.5 h-3.5 text-slate-400" />
                                            View & Update
                                        </button>
                                        <button
                                            v-if="inq.status !== 'replied'"
                                            type="button"
                                            @click="quickMark(inq, 'replied')"
                                            class="flex items-center gap-2 px-3 py-2 hover:bg-slate-50 dark:hover:bg-slate-700/60 text-left w-full"
                                        >
                                            <CheckCircle2 class="w-3.5 h-3.5 text-emerald-500" />
                                            Mark Replied
                                        </button>
                                        <button
                                            type="button"
                                            @click="deleteInquiry(inq)"
                                            class="flex items-center gap-2 px-3 py-2 text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/30 text-left w-full"
                                        >
                                            <Trash2 class="w-3.5 h-3.5" />
                                            Delete
                                        </button>
                                    </ActionMenu>
                                </td>
                            </tr>

                            <tr v-if="!inquiries.data || inquiries.data.length === 0">
                                <td colspan="5" class="px-6 py-12 text-center text-slate-400 text-sm">
                                    No customer inquiries found.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-if="inquiries.links && inquiries.links.length > 3" class="px-6 py-4 border-t border-slate-100 dark:border-slate-800">
                    <Pagination :links="inquiries.links" />
                </div>
            </div>
        </div>

        <!-- View & Update Modal -->
        <div v-if="showModal && selectedInquiry" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-2xl w-full max-w-xl overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-800">
                    <h3 class="text-base font-black text-slate-900 dark:text-white">
                        {{ selectedInquiry.subject || 'Customer Inquiry' }}
                    </h3>
                    <button @click="showModal = false" type="button" class="p-1.5 rounded-xl text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800">
                        <X class="w-4 h-4" />
                    </button>
                </div>

                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-3 text-xs bg-slate-50 dark:bg-slate-800/60 p-3.5 rounded-2xl">
                        <div>
                            <p class="text-slate-400 font-bold uppercase text-[10px]">From</p>
                            <p class="font-bold text-slate-900 dark:text-white mt-0.5">{{ selectedInquiry.name }}</p>
                            <p class="text-slate-500">{{ selectedInquiry.email }}</p>
                        </div>
                        <div>
                            <p class="text-slate-400 font-bold uppercase text-[10px]">Phone / Received</p>
                            <p class="font-bold text-slate-900 dark:text-white mt-0.5">{{ selectedInquiry.phone || '—' }}</p>
                            <p class="text-slate-500">{{ formatDate(selectedInquiry.created_at) }}</p>
                        </div>
                    </div>

                    <div class="bg-slate-50 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-800 rounded-2xl p-4 text-sm text-slate-700 dark:text-slate-200 whitespace-pre-wrap max-h-48 overflow-y-auto">
                        {{ selectedInquiry.message }}
                    </div>

                    <form @submit.prevent="submitUpdate" class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Status</label>
                            <CustomSelect v-model="form.status" :options="modalStatusOptions" />
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Internal Admin Notes</label>
                            <textarea
                                v-model="form.admin_notes"
                                rows="3"
                                placeholder="Add follow-up notes or resolution details..."
                                class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white"
                            ></textarea>
                        </div>

                        <div class="flex justify-end gap-2.5 pt-1">
                            <button
                                type="button"
                                @click="showModal = false"
                                class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800"
                            >
                                Close
                            </button>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-md shadow-indigo-600/20 disabled:opacity-50"
                            >
                                {{ form.processing ? 'Saving...' : 'Update Inquiry' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
