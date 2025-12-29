<script setup>
import { onMounted } from 'vue';
import MainLayout from '@/Layouts/MainLayout.vue';
import { useSimulatorStore } from '@/Stores/useSimulatorStore';
import SelectionCard from '@/Components/Simulator/SelectionCard.vue';
import { PhBrowsers, PhStorefront, PhRocket, PhArrowRight, PhArrowLeft, PhCheck, PhAtom, PhPaintBucket, PhMagicWand } from '@phosphor-icons/vue';
import { storeToRefs } from 'pinia';
import gsap from 'gsap';

const store = useSimulatorStore();
// On extrait les refs pour garder la réactivité
const { currentStep, catalog, projectType, designLevel, features, subtotal, taxAmount, totalTTC, loading } = storeToRefs(store);

const formatPrice = store.formattedPrice;

// Animation d'entrée
onMounted(() => {
    gsap.from('.simulator-panel', {
        y: 50,
        opacity: 0,
        duration: 0.8,
        ease: 'power3.out'
    });
});
</script>

<template>
    <MainLayout title="Simulateur de Devis">
        <div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8 relative">
            
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-12">
                    <h1 class="text-4xl md:text-5xl font-bold text-white mb-4 tracking-tight">Estimez votre projet</h1>
                    <p class="text-slate-400 text-lg">Configuration sur mesure & tarif immédiat</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <div class="lg:col-span-2 space-y-6">
                        <div class="bg-white/5 rounded-full h-1 w-full overflow-hidden mb-8">
                            <div 
                                class="h-full bg-brand-primary transition-all duration-500 ease-out"
                                :style="{ width: `${(currentStep / store.totalSteps) * 100}%` }"
                            ></div>
                        </div>

                        <div class="simulator-panel min-h-[400px]">
                            
                            <div v-if="currentStep === 1" class="space-y-6">
                                <h2 class="text-2xl font-semibold text-white">Quel est votre type de projet ?</h2>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <SelectionCard 
                                        v-for="type in catalog.types" 
                                        :key="type.id"
                                        :title="type.label"
                                        :description="type.desc"
                                        :price="type.basePrice"
                                        :selected="projectType === type.id"
                                        @select="store.setProjectType(type.id)"
                                    >
                                        <template #icon>
                                            <component :is="type.id === 'showcase' ? PhBrowsers : (type.id === 'ecommerce' ? PhStorefront : PhRocket)" class="w-8 h-8" />
                                        </template>
                                    </SelectionCard>
                                </div>
                            </div>

                            <div v-else-if="currentStep === 2" class="space-y-6">
                                <h2 class="text-2xl font-semibold text-white">Niveau de finition visuelle</h2>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <SelectionCard 
                                        v-for="level in catalog.design" 
                                        :key="level.id"
                                        :title="level.label"
                                        :description="level.desc"
                                        :price="level.price"
                                        :is-feature="true"
                                        :selected="designLevel === level.id"
                                        @select="designLevel = level.id"
                                    >
                                        <template #icon>
                                            <component :is="level.id === 'template' ? PhAtom : (level.id === 'custom' ? PhPaintBucket : PhMagicWand)" class="w-8 h-8" />
                                        </template>
                                    </SelectionCard>
                                </div>
                            </div>

                            <div v-else-if="currentStep === 3" class="space-y-6">
                                <h2 class="text-2xl font-semibold text-white">Fonctionnalités additionnelles</h2>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <SelectionCard 
                                        v-for="feat in catalog.features" 
                                        :key="feat.id"
                                        :title="feat.label"
                                        :description="feat.desc"
                                        :price="feat.price"
                                        :is-feature="true"
                                        :selected="features.includes(feat.id)"
                                        @select="store.toggleFeature(feat.id)"
                                    >
                                        <template #icon>
                                            <PhCheck class="w-6 h-6" />
                                        </template>
                                    </SelectionCard>
                                </div>
                            </div>

                            <div v-else-if="currentStep === 4" class="space-y-6">
                                <h2 class="text-2xl font-semibold text-white">Finaliser mon devis</h2>
                                <div class="glass-panel p-6 rounded-2xl space-y-4">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm text-slate-400 mb-1">Nom complet</label>
                                            <input v-model="store.contact.name" type="text" class="w-full bg-white/5 border border-white/10 rounded-lg p-3 text-white focus:border-brand-primary focus:ring-1 focus:ring-brand-primary outline-none">
                                        </div>
                                        <div>
                                            <label class="block text-sm text-slate-400 mb-1">Email professionnel</label>
                                            <input v-model="store.contact.email" type="email" class="w-full bg-white/5 border border-white/10 rounded-lg p-3 text-white focus:border-brand-primary focus:ring-1 focus:ring-brand-primary outline-none">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm text-slate-400 mb-1">Entreprise (Optionnel)</label>
                                        <input v-model="store.contact.company" type="text" class="w-full bg-white/5 border border-white/10 rounded-lg p-3 text-white focus:border-brand-primary focus:ring-1 focus:ring-brand-primary outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-sm text-slate-400 mb-1">Message ou précisions</label>
                                        <textarea v-model="store.contact.message" rows="3" class="w-full bg-white/5 border border-white/10 rounded-lg p-3 text-white focus:border-brand-primary focus:ring-1 focus:ring-brand-primary outline-none"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="flex justify-between pt-8 border-t border-white/10 mt-8">
                                <button 
                                    v-if="currentStep > 1"
                                    @click="store.prevStep"
                                    class="flex items-center gap-2 text-slate-400 hover:text-white px-4 py-2 rounded-lg hover:bg-white/5 transition-colors"
                                >
                                    <PhArrowLeft class="w-4 h-4" /> Retour
                                </button>
                                <div v-else></div> <button 
                                    v-if="currentStep < store.totalSteps"
                                    @click="store.nextStep"
                                    :disabled="currentStep === 1 && !projectType"
                                    class="flex items-center gap-2 bg-brand-primary text-white px-6 py-3 rounded-xl font-semibold shadow-lg shadow-brand-primary/20 hover:shadow-brand-primary/40 hover:-translate-y-1 transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                    Suivant <PhArrowRight class="w-4 h-4" />
                                </button>

                                <button 
                                    v-else
                                    @click="store.submitQuote"
                                    :disabled="loading || !store.contact.email"
                                    class="flex items-center gap-2 bg-gradient-to-r from-brand-primary to-blue-600 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-brand-primary/20 hover:shadow-brand-primary/40 hover:-translate-y-1 transition-all disabled:opacity-50"
                                >
                                    <span v-if="loading">Génération...</span>
                                    <span v-else>Recevoir mon devis PDF</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-1">
                        <div class="sticky top-28 glass-panel p-6 rounded-2xl border-t-4 border-t-brand-primary">
                            <h3 class="text-xl font-bold text-white mb-6">Récapitulatif</h3>
                            
                            <div class="space-y-4 text-sm mb-6 min-h-[200px]">
                                <div class="flex justify-between items-start pb-4 border-b border-white/10">
                                    <span class="text-slate-400">Projet</span>
                                    <div class="text-right">
                                        <div class="text-white font-medium">{{ projectType ? catalog.types[projectType].label : '...' }}</div>
                                        <div v-if="projectType" class="text-xs text-brand-primary font-mono">{{ formatPrice(catalog.types[projectType].basePrice) }}</div>
                                    </div>
                                </div>

                                <div v-if="designLevel !== 'template'" class="flex justify-between items-start pb-4 border-b border-white/10 animate-pulse-once">
                                    <span class="text-slate-400">Design</span>
                                    <div class="text-right">
                                        <div class="text-white font-medium">{{ catalog.design[designLevel].label }}</div>
                                        <div class="text-xs text-brand-primary font-mono">+ {{ formatPrice(catalog.design[designLevel].price) }}</div>
                                    </div>
                                </div>

                                <div v-if="features.length > 0" class="space-y-2">
                                    <span class="text-slate-400 block mb-2">Options</span>
                                    <div v-for="featId in features" :key="featId" class="flex justify-between text-xs">
                                        <span class="text-slate-300">{{ catalog.features.find(f => f.id === featId).label }}</span>
                                        <span class="text-brand-primary font-mono">+ {{ formatPrice(catalog.features.find(f => f.id === featId).price) }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-2 pt-4 bg-black/20 -mx-6 -mb-6 p-6 rounded-b-2xl">
                                <div class="flex justify-between text-slate-400 text-sm">
                                    <span>Sous-total HT</span>
                                    <span>{{ formatPrice(subtotal) }}</span>
                                </div>
                                <div class="flex justify-between text-slate-400 text-sm">
                                    <span>TVA (8.5%)</span>
                                    <span>{{ formatPrice(taxAmount) }}</span>
                                </div>
                                <div class="flex justify-between items-center pt-2 mt-2 border-t border-white/10">
                                    <span class="font-bold text-white">Total Estimé</span>
                                    <span class="text-2xl font-bold text-brand-primary font-mono">{{ formatPrice(totalTTC) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </MainLayout>
</template>

<style scoped>
/* Petite animation pour l'ajout d'items dans le récap */
@keyframes pulse-once {
    0% { background-color: rgba(14, 165, 233, 0.2); }
    100% { background-color: transparent; }
}
.animate-pulse-once {
    animation: pulse-once 0.5s ease-out;
}
</style>