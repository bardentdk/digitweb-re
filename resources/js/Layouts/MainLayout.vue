<script setup>
import { onMounted } from 'vue';
import Navbar from '@/Components/Navbar.vue';
import Footer from '@/Components/Footer.vue';
import { Head } from '@inertiajs/vue3';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

// Enregistrement des plugins GSAP pour toute l'app
gsap.registerPlugin(ScrollTrigger);

const props = defineProps({
    title: String,
});

// Animation d'entrée douce à chaque changement de page (Page Transition)
onMounted(() => {
    gsap.fromTo(
        '.page-content', 
        { opacity: 0, y: 20 }, 
        { opacity: 1, y: 0, duration: 0.8, ease: 'power3.out' }
    );
});
</script>

<template>
    <Head :title="title" />

    <div class="relative min-h-screen flex flex-col overflow-hidden">
        <div class="fixed inset-0 z-0 pointer-events-none">
            <div class="absolute top-[-10%] left-[-10%] w-[40vw] h-[40vw] bg-brand-primary/10 rounded-full blur-[120px] mix-blend-screen animate-float"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[35vw] h-[35vw] bg-brand-accent/5 rounded-full blur-[100px] mix-blend-screen animate-float" style="animation-delay: -3s;"></div>
        </div>

        <Navbar class="z-50" />

        <main class="flex-grow z-10 page-content pt-24">
            <slot />
        </main>

        <Footer class="z-10" />
    </div>
</template>