<script setup>
import { onMounted } from 'vue';
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { Code, PaintBrush, DeviceMobile, RocketLaunch, CheckCircle, CaretDown } from '@phosphor-icons/vue';
import { Disclosure, DisclosureButton, DisclosurePanel } from '@headlessui/vue';
import gsap from 'gsap';

onMounted(() => {
    gsap.from('.service-card', {
        y: 50, opacity: 0, duration: 0.8, stagger: 0.1, scrollTrigger: '.service-grid'
    });
});

const services = [
    {
        title: "Développement Web & SaaS",
        desc: "Architecture complexe sous Laravel 12. Nous concevons des plateformes robustes, scalables et sécurisées.",
        icon: Code,
        features: ["API RESTful / GraphQL", "Architecture Modulaire", "Base de données optimisée"]
    },
    {
        title: "UI/UX Design Avancé",
        desc: "Des interfaces qui marquent les esprits. Nous créons des expériences fluides et immersives.",
        icon: PaintBrush,
        features: ["Design System", "Prototypage Figma", "Animations GSAP"]
    },
    {
        title: "Applications Mobiles (PWA)",
        desc: "L'expérience native sans les contraintes des stores. Accessible instantanément sur iOS et Android.",
        icon: DeviceMobile,
        features: ["Mode Hors-ligne", "Notifications Push", "Performance Native"]
    }
];

const faqs = [
    { q: "Travaillez-vous avec des CMS comme WordPress ?", a: "Non. Nous sommes spécialisés dans le développement sur-mesure (Laravel/Vue) pour garantir performance et sécurité absolues." },
    { q: "Quel est le délai moyen pour un projet ?", a: "Un site vitrine premium prend environ 3 semaines. Une application SaaS complète demande entre 2 et 4 mois selon la complexité." },
    { q: "Êtes-vous basés à La Réunion ?", a: "Oui, nos bureaux sont à la Technopole de Saint-Denis. Nous connaissons parfaitement les spécificités du marché local." },
];
</script>

<template>
    <MainLayout title="Nos Expertises">
        
        <div class="pt-32 pb-16 text-center max-w-4xl mx-auto px-6">
            <h1 class="text-4xl md:text-6xl font-bold text-white mb-6">
                Une ingénierie <span class="text-brand-primary">de précision.</span>
            </h1>
            <p class="text-xl text-slate-400">
                Nous ne faisons pas juste des "sites web". Nous construisons des outils digitaux conçus pour la performance commerciale.
            </p>
        </div>

        <section class="py-16 px-6 max-w-7xl mx-auto service-grid">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div 
                    v-for="service in services" 
                    :key="service.title"
                    class="service-card p-8 rounded-3xl bg-white/5 border border-white/10 hover:bg-white/10 transition-colors group"
                >
                    <div class="w-14 h-14 rounded-2xl bg-brand-primary/10 flex items-center justify-center text-brand-primary mb-6 group-hover:scale-110 transition-transform">
                        <component :is="service.icon" weight="duotone" class="w-8 h-8" />
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">{{ service.title }}</h3>
                    <p class="text-slate-400 mb-8 leading-relaxed">{{ service.desc }}</p>
                    
                    <ul class="space-y-3">
                        <li v-for="feat in service.features" :key="feat" class="flex items-center gap-3 text-sm text-slate-300">
                            <CheckCircle class="text-brand-primary w-5 h-5" /> {{ feat }}
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <div class="py-10 border-y border-white/5 bg-black/20 overflow-hidden">
             <div class="flex gap-16 justify-center opacity-40 grayscale">
                <span class="text-2xl font-bold text-white font-mono">LARAVEL</span>
                <span class="text-2xl font-bold text-white font-mono">VUE.JS</span>
                <span class="text-2xl font-bold text-white font-mono">AWS</span>
                <span class="text-2xl font-bold text-white font-mono">STRIPE</span>
                <span class="text-2xl font-bold text-white font-mono">TAILWIND</span>
             </div>
        </div>

        <section class="py-24 max-w-3xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-white mb-12 text-center">Questions Fréquentes</h2>
            <div class="space-y-4">
                <Disclosure v-for="faq in faqs" :key="faq.q" as="div" class="border border-white/10 rounded-xl bg-white/5" v-slot="{ open }">
                    <DisclosureButton class="flex w-full justify-between rounded-xl px-6 py-4 text-left text-sm font-medium text-white hover:bg-white/5 focus:outline-none focus-visible:ring focus-visible:ring-brand-primary/75">
                        <span>{{ faq.q }}</span>
                        <CaretDown :class="open ? 'rotate-180 transform' : ''" class="h-5 w-5 text-brand-primary transition-transform" />
                    </DisclosureButton>
                    <DisclosurePanel class="px-6 pb-4 text-sm text-slate-400 leading-relaxed">
                        {{ faq.a }}
                    </DisclosurePanel>
                </Disclosure>
            </div>
        </section>

        <div class="text-center pb-20">
            <Link href="/simulator" class="inline-flex items-center gap-2 px-8 py-4 bg-brand-primary text-white rounded-full font-bold shadow-lg shadow-brand-primary/25 hover:shadow-brand-primary/40 transition-all hover:-translate-y-1">
                <RocketLaunch class="w-5 h-5" /> Démarrer mon projet
            </Link>
        </div>

    </MainLayout>
</template>