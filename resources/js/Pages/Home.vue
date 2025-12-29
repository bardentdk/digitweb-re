<script setup>
import { onMounted } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import BentoCard from '@/Components/Home/BentoCard.vue';
import { PhArrowRight, PhCode, PhPaintBrush, PhRocketLaunch, PhDeviceMobile, PhChartLineUp, PhShieldCheck } from '@phosphor-icons/vue';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

onMounted(() => {
    // 1. Hero Animation (Entrée séquentielle)
    const tl = gsap.timeline();
    tl.from('.hero-text span', {
        y: 100,
        opacity: 0,
        duration: 1,
        stagger: 0.1,
        ease: 'power4.out'
    })
    .from('.hero-sub', { opacity: 0, y: 20, duration: 0.8 }, '-=0.5')
    .from('.hero-cta', { opacity: 0, scale: 0.9, duration: 0.8 }, '-=0.6');

    // 2. Parallax sur le fond abstrait
    gsap.to('.hero-glow', {
        scrollTrigger: {
            trigger: '.hero-section',
            start: 'top top',
            end: 'bottom top',
            scrub: 1
        },
        y: 200,
        opacity: 0
    });

    // 3. Révélation de la Bento Grid au scroll
    gsap.from('.bento-card', {
        scrollTrigger: {
            trigger: '.services-grid',
            start: 'top 80%',
        },
        y: 50,
        opacity: 0,
        duration: 0.8,
        stagger: 0.1,
        ease: 'power2.out'
    });
});
</script>

<template>
    <MainLayout title="Agence Web Premium Réunion">
        
        <section class="hero-section relative min-h-screen flex items-center pt-20 overflow-hidden">
            <div class="hero-glow absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[60vw] h-[60vw] bg-brand-primary/20 rounded-full blur-[120px] mix-blend-screen pointer-events-none"></div>
            
            <div class="max-w-7xl mx-auto px-6 relative z-10 w-full">
                <div class="max-w-4xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 border border-white/10 text-xs font-mono text-brand-primary mb-6 hero-sub">
                        <span class="relative flex h-2 w-2">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-primary opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-primary"></span>
                        </span>
                        Disponible pour nouveaux projets à La Réunion
                    </div>

                    <h1 class="text-6xl md:text-8xl font-bold text-white tracking-tight leading-[1.1] mb-8 hero-text overflow-hidden">
                        <span class="block">Design Pur.</span>
                        <span class="block text-transparent bg-clip-text bg-gradient-to-r from-white to-slate-500">Code Robuste.</span>
                        <span class="block text-brand-primary">Impact Réel.</span>
                    </h1>

                    <p class="text-xl text-slate-400 max-w-2xl mb-10 hero-sub leading-relaxed">
                        Nous fusionnons l'esthétique du design haut de gamme avec l'ingénierie logicielle avancée (Laravel & Vue). Transformez votre présence digitale à La Réunion.
                    </p>

                    <div class="flex flex-wrap gap-4 hero-cta">
                        <Link 
                            href="/simulator" 
                            class="px-8 py-4 bg-white text-brand-black font-bold rounded-full hover:bg-slate-200 transition-colors flex items-center gap-2"
                        >
                            Lancer mon projet <PhArrowRight weight="bold" />
                        </Link>
                        <Link 
                            href="#services" 
                            class="px-8 py-4 bg-white/5 text-white border border-white/10 font-medium rounded-full hover:bg-white/10 transition-colors backdrop-blur-md"
                        >
                            Explorer nos services
                        </Link>
                    </div>
                </div>
            </div>

            <div class="absolute bottom-10 left-1/2 -translate-x-1/2 animate-bounce text-slate-500">
                <div class="w-6 h-10 border-2 border-slate-600 rounded-full flex justify-center p-1">
                    <div class="w-1 h-2 bg-slate-400 rounded-full animate-[scroll_2s_infinite]"></div>
                </div>
            </div>
        </section>

        <section id="services" class="py-32 relative bg-brand-black">
            <div class="max-w-7xl mx-auto px-6">
                <div class="mb-16 md:flex justify-between items-end">
                    <div>
                        <h2 class="text-3xl md:text-5xl font-bold text-white mb-4">Notre Expertise</h2>
                        <p class="text-slate-400 max-w-md">Une approche holistique du digital, de la conception à la mise en production.</p>
                    </div>
                    <Link href="/simulator" class="hidden md:flex items-center gap-2 text-brand-primary hover:text-white transition-colors mt-4 md:mt-0">
                        Voir tous les tarifs <PhArrowRight />
                    </Link>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 services-grid auto-rows-[300px]">
                    <BentoCard 
                        title="Développement Sur-mesure" 
                        subtitle="Applications SaaS, Portails métiers et architectures complexes sous Laravel."
                        class="md:col-span-2 md:row-span-2 bg-gradient-to-br from-brand-dark to-brand-black"
                    >
                        <template #icon><PhCode class="w-10 h-10" /></template>
                        <template #bg>
                            <div class="absolute right-0 bottom-0 p-8 font-mono text-xs text-brand-primary/20 pointer-events-none select-none">
                                <pre>class Project extends Success {
                                    public function launch() {
                                        return $this->scale();
                                    }
                                }</pre>
                            </div>
                        </template>
                        <template #action>
                            <Link href="/simulator" class="text-brand-primary font-bold flex items-center gap-2">Configurer <PhArrowRight /></Link>
                        </template>
                    </BentoCard>

                    <BentoCard 
                        title="UI/UX Design" 
                        subtitle="Interfaces immersives, Design Systems et Prototypes interactifs."
                    >
                        <template #icon><PhPaintBrush class="w-8 h-8" /></template>
                    </BentoCard>

                    <BentoCard 
                        title="Mobile First" 
                        subtitle="Des expériences PWA (Progressive Web Apps) fluides comme du natif."
                    >
                        <template #icon><PhDeviceMobile class="w-8 h-8" /></template>
                    </BentoCard>

                    <BentoCard 
                        title="SEO & Performance" 
                        subtitle="Optimisation Core Web Vitals pour dominer Google à La Réunion."
                    >
                        <template #icon><PhChartLineUp class="w-8 h-8" /></template>
                    </BentoCard>

                     <BentoCard 
                        title="Maintenance & Sécurité" 
                        subtitle="Mises à jour, sauvegardes et monitoring 24/7."
                    >
                        <template #icon><PhShieldCheck class="w-8 h-8" /></template>
                    </BentoCard>
                </div>
            </div>
        </section>

        <section class="py-20 border-y border-white/5 bg-white/[0.02]">
            <div class="max-w-7xl mx-auto px-6 text-center">
                <p class="text-sm font-mono text-slate-500 mb-8 uppercase tracking-widest">Powered by Modern Tech</p>
                <div class="flex flex-wrap justify-center gap-8 md:gap-16 opacity-50 grayscale hover:grayscale-0 transition-all duration-500">
                    <span class="text-2xl font-bold font-sans text-white">Laravel</span>
                    <span class="text-2xl font-bold font-sans text-white">Vue.js</span>
                    <span class="text-2xl font-bold font-sans text-white">Tailwind</span>
                    <span class="text-2xl font-bold font-sans text-white">Inertia</span>
                    <span class="text-2xl font-bold font-sans text-white">MySQL</span>
                    <span class="text-2xl font-bold font-sans text-white">AWS</span>
                </div>
            </div>
        </section>

        <section class="py-32 relative overflow-hidden">
            <div class="absolute inset-0 bg-brand-primary/10 blur-[100px]"></div>
            <div class="max-w-4xl mx-auto px-6 text-center relative z-10">
                <h2 class="text-4xl md:text-6xl font-bold text-white mb-6">Prêt à digitaliser votre activité ?</h2>
                <p class="text-xl text-slate-300 mb-10">Obtenez une estimation précise de votre projet en moins de 2 minutes grâce à notre configurateur intelligent.</p>
                <Link 
                    href="/simulator" 
                    class="inline-flex items-center gap-3 px-8 py-4 bg-brand-primary hover:bg-brand-primary/90 text-white rounded-full text-lg font-bold transition-all hover:scale-105 shadow-[0_0_40px_rgba(14,165,233,0.4)]"
                >
                    <PhRocketLaunch weight="fill" class="w-6 h-6" />
                    Commencer la simulation
                </Link>
            </div>
        </section>

    </MainLayout>
</template>

<style>
/* Custom Keyframe pour l'indicateur de scroll */
@keyframes scroll {
    0% { transform: translateY(0); opacity: 1; }
    100% { transform: translateY(15px); opacity: 0; }
}
</style>