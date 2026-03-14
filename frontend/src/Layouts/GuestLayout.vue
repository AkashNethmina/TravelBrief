<script setup>
import Header from '@/components/Header.vue';
import Footer from '@/components/Footer.vue';
</script>

<template>
    <div class="min-h-screen bg-slate-50 flex flex-col font-sans text-slate-900 selection:bg-primary/30 selection:text-secondary">
        <Header />
        
        <main class="flex-grow">
            <!-- Specific page content will be injected here -->
            <slot></slot>
        </main>

        <Footer />
    </div>
</template>