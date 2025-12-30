<script setup>
import { Head } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue'; // Ou ton layout authentifié si tu en as un autre
import { PhFilePdf, PhCheckCircle, PhClock, PhUser } from '@phosphor-icons/vue';

defineProps({ quotes: Array });

const statusClasses = {
    draft: 'bg-slate-700 text-slate-300',
    sent: 'bg-blue-900/50 text-blue-300 border border-blue-800',
    accepted: 'bg-emerald-900/50 text-emerald-300 border border-emerald-800',
};

const statusLabels = {
    draft: 'Brouillon',
    sent: 'Envoyé',
    accepted: 'Signé ✅',
};
</script>

<template>
    <Head title="Admin Dashboard" />

    <MainLayout>
        <div class="pt-24 pb-12 px-6 max-w-7xl mx-auto">
            
            <div class="flex justify-between items-end mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-white">Tableau de Bord</h1>
                    <p class="text-slate-400 mt-2">Suivi des demandes de devis et signatures.</p>
                </div>
                <div class="text-right">
                    <div class="text-4xl font-bold text-brand-primary">{{ quotes.length }}</div>
                    <div class="text-xs text-slate-500 uppercase tracking-wider font-bold">Total Devis</div>
                </div>
            </div>

            <div class="glass-panel overflow-hidden rounded-xl border border-white/5 bg-slate-900/50 backdrop-blur-md">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-xs text-slate-500 uppercase border-b border-white/5">
                            <th class="p-4 font-semibold">Référence</th>
                            <th class="p-4 font-semibold">Client</th>
                            <th class="p-4 font-semibold">Montant</th>
                            <th class="p-4 font-semibold">Date</th>
                            <th class="p-4 font-semibold">Statut</th>
                            <th class="p-4 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-white/5">
                        <tr v-for="quote in quotes" :key="quote.id" class="hover:bg-white/5 transition-colors group">
                            
                            <td class="p-4 font-mono text-slate-300">
                                {{ quote.reference_number }}
                            </td>

                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center text-slate-400">
                                        <PhUser weight="bold" />
                                    </div>
                                    <div>
                                        <div class="font-medium text-white">{{ quote.client_name }}</div>
                                        <div class="text-xs text-slate-500">{{ quote.client_email }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="p-4 font-bold text-white">
                                {{ quote.total_amount }}
                            </td>

                            <td class="p-4 text-slate-400">
                                <div class="flex flex-col">
                                    <span>Créé le {{ quote.created_at }}</span>
                                    <span v-if="quote.signed_at" class="text-xs text-emerald-400">
                                        Signé le {{ quote.signed_at }}
                                    </span>
                                </div>
                            </td>

                            <td class="p-4">
                                <span :class="['px-3 py-1 rounded-full text-xs font-bold inline-flex items-center gap-1', statusClasses[quote.status] || statusClasses.draft]">
                                    <PhCheckCircle v-if="quote.status === 'accepted'" weight="fill" />
                                    <PhClock v-else />
                                    {{ statusLabels[quote.status] ?? quote.status }}
                                </span>
                            </td>

                            <td class="p-4 text-right">
                                <a 
                                    :href="quote.pdf_url" 
                                    target="_blank"
                                    class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-slate-800 hover:bg-brand-primary hover:text-white text-slate-300 transition-all text-xs font-bold"
                                >
                                    <PhFilePdf size="16" />
                                    PDF
                                </a>
                            </td>
                        </tr>
                        
                        <tr v-if="quotes.length === 0">
                            <td colspan="6" class="p-12 text-center text-slate-500">
                                Aucune demande de devis pour le moment.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </MainLayout>
</template>