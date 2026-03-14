<script setup>
defineProps({
    type: {
        type: String,
        default: 'button',
    },
});
</script>

<template>
    <button
        :type="type"
        class="inline-flex items-center rounded-xl border-2 border-slate-200 bg-white px-6 py-3 text-sm font-bold tracking-wide text-secondary shadow-sm transition-all duration-300 ease-in-out hover:bg-slate-50 hover:border-slate-300 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 disabled:opacity-25"
    >
        <slot />
    </button>
</template>