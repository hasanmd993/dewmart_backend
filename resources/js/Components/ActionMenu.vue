<script setup>
import { nextTick, onMounted, onUnmounted, ref } from 'vue';

const open = ref(false);
const triggerRef = ref(null);
const menuStyle = ref({ top: '0px', left: '0px' });

const updatePosition = () => {
    if (!triggerRef.value) return;
    const rect = triggerRef.value.getBoundingClientRect();
    const menuWidth = 176;
    const estimatedHeight = 160;
    const spaceBelow = window.innerHeight - rect.bottom;
    const top =
        spaceBelow < estimatedHeight && rect.top > estimatedHeight
            ? Math.max(8, rect.top - estimatedHeight)
            : rect.bottom + 6;
    const left = Math.min(
        window.innerWidth - menuWidth - 8,
        Math.max(8, rect.right - menuWidth)
    );
    menuStyle.value = {
        top: `${top}px`,
        left: `${left}px`,
    };
};

const toggle = async () => {
    open.value = !open.value;
    if (open.value) {
        await nextTick();
        updatePosition();
    }
};

const close = () => {
    open.value = false;
};

const onKeyDown = (e) => {
    if (open.value && e.key === 'Escape') {
        close();
    }
};

const onScroll = () => {
    if (open.value) {
        close();
    }
};

onMounted(() => {
    document.addEventListener('keydown', onKeyDown);
    window.addEventListener('scroll', onScroll, true);
});

onUnmounted(() => {
    document.removeEventListener('keydown', onKeyDown);
    window.removeEventListener('scroll', onScroll, true);
});
</script>

<template>
    <div class="inline-flex justify-end">
        <button
            ref="triggerRef"
            type="button"
            aria-label="Row actions"
            :aria-expanded="open"
            @click.stop="toggle"
            class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 cursor-pointer"
        >
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path d="M10 6a1.75 1.75 0 1 0 0-3.5A1.75 1.75 0 0 0 10 6Zm0 5.75a1.75 1.75 0 1 0 0-3.5 1.75 1.75 0 0 0 0 3.5Zm0 5.75a1.75 1.75 0 1 0 0-3.5 1.75 1.75 0 0 0 0 3.5Z" />
            </svg>
        </button>

        <Teleport to="body">
            <div v-if="open" class="fixed inset-0 z-[9990]" @click="close"></div>
            <div
                v-if="open"
                :style="menuStyle"
                @click="close"
                class="fixed z-[9991] w-44 rounded-xl border border-slate-200 bg-white py-1.5 shadow-xl ring-1 ring-black/5 dark:border-slate-700 dark:bg-slate-800"
            >
                <div class="flex flex-col text-left text-xs font-semibold text-slate-700 dark:text-slate-200">
                    <slot />
                </div>
            </div>
        </Teleport>
    </div>
</template>
