<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowUpRight } from '@phosphor-icons/vue';

// Mock Data (À remplacer par une DB 'Project' plus tard si tu veux les afficher dynamiquement)
const projects = [
    {
        id: 1,
        client: "RunMarket",
        category: "E-Commerce",
        image: "https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=2426&auto=format&fit=crop", // Placeholder
        desc: "Refonte complète de l'expérience d'achat en ligne pour le leader local."
    },
    {
        id: 2,
        client: "Lagon Hotel",
        category: "Site Vitrine & Booking",
        image: "https://images.unsplash.com/photo-1561501900-3701fa6a3693?q=80&w=2340&auto=format&fit=crop",
        desc: "Système de réservation directe connecté au PMS de l'hôtel."
    },
    {
        id: 3,
        client: "TechInvest 974",
        category: "Corporate",
        image: "https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=2340&auto=format&fit=crop",
        desc: "Identité visuelle et portail investisseur sécurisé."
    }
];
</script>

<template>
    <MainLayout title="Nos Réalisations">
        
        <div class="pt-32 pb-12 px-6 max-w-7xl mx-auto">
            <h1 class="text-4xl md:text-7xl font-bold text-white mb-6">Portfolio.</h1>
            <p class="text-xl text-slate-400 max-w-2xl">
                Une sélection de nos projets les plus ambitieux réalisés à La Réunion et dans l'Océan Indien.
            </p>
        </div>

        <section class="pb-32 px-6 max-w-7xl mx-auto">
            <div class="space-y-20 md:space-y-32">
                
                <div 
                    v-for="(project, index) in projects" 
                    :key="project.id"
                    class="group relative"
                >
                    <div class="relative overflow-hidden rounded-3xl aspect-[16/9] md:aspect-[21/9] mb-8 border border-white/10">
                        <div class="absolute inset-0 bg-brand-primary/20 opacity-0 group-hover:opacity-100 transition-opacity z-10 mix-blend-overlay"></div>
                        <img 
                            :src="project.image" 
                            class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-105"
                            alt="Project Preview"
                        />
                    </div>

                    <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4 border-b border-white/10 pb-8">
                        <div>
                            <span class="text-brand-primary font-mono text-sm mb-2 block">0{{ index + 1 }} — {{ project.category }}</span>
                            <h2 class="text-3xl md:text-4xl font-bold text-white mb-2">{{ project.client }}</h2>
                            <p class="text-slate-400 max-w-lg">{{ project.desc }}</p>
                        </div>
                        
                        <button class="flex items-center gap-2 px-6 py-3 rounded-full border border-white/20 text-white hover:bg-white hover:text-black transition-all group/btn">
                            Voir l'étude de cas
                            <ArrowUpRight class="group-hover/btn:rotate-45 transition-transform" />
                        </button>
                    </div>
                </div>

            </div>
        </section>

    </MainLayout>
</template>