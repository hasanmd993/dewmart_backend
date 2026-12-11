<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    links: {
        type: Array,
        required: true,
    },
});

function formatLabel(label) {
    if (!label) return '';
    return String(label)
        .replace(/&laquo;/g, '«')
        .replace(/&raquo;/g, '»')
        .replace(/&amp;/g, '&');
}
</script>

<template>
    <div v-if="links && links.length > 3" class="flex flex-wrap gap-1.5 justify-end">
        <template v-for="(link, idx) in links" :key="idx">
            <Link
                v-if="link.url"
                :href="link.url"
                :class="[
                    link.active
                        ? 'bg-indigo-600 text-white border-indigo-600'
                        : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700',
                    'px-3 py-1.5 rounded-xl border text-xs font-bold transition'
                ]"
            >
                {{ formatLabel(link.label) }}
            </Link>
            <span
                v-else
                class="px-3 py-1.5 rounded-xl border border-slate-100 dark:border-slate-800 text-xs text-slate-400"
            >
                {{ formatLabel(link.label) }}
            </span>
        </template>
    </div>
</template>
