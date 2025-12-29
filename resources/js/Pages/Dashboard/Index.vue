<script setup>
import { ref } from 'vue';
import MainLayout from '@/Layouts/MainLayout.vue';
import CreateTicketModal from '@/Components/Dashboard/CreateTicketModal.vue'; // MODIF : Import de la modale
import { Head, Link } from '@inertiajs/vue3';
import { PhPaperPlaneRight, PhSquaresFour, PhTicket, PhXCircle, PhReceipt, PhPlus, PhClock, PhCheckCircle, PhWarningCircle, PhCaretRight, PhDownloadSimple } from '@phosphor-icons/vue';

const props = defineProps({
    auth: Object,
    projects: Array,
    stats: Object,
    quotes: Array
});

const activeTab = ref('overview'); // overview, billing
const isTicketModalOpen = ref(false); // MODIF : État pour ouvrir/fermer la modale

// Fonction utilitaire pour les statuts
const getStatusColor = (status) => {
    const map = {
        'pending': 'bg-gray-500/20 text-gray-400 border-gray-500/30',
        'in_progress': 'bg-blue-500/20 text-blue-400 border-blue-500/30',
        'completed': 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30',
        'maintenance': 'bg-purple-500/20 text-purple-400 border-purple-500/30',
    };
    return map[status] || map['pending'];
};

const getStatusLabel = (status) => {
    const map = {
        'pending': 'En attente',
        'in_progress': 'En cours',
        'completed': 'En ligne',
        'maintenance': 'Maintenance',
    };
    return map[status] || status;
};
</script>

<template>
    <MainLayout title="Mon Espace">
        <div class="min-h-screen pb-20 px-4 md:px-8 max-w-7xl mx-auto">
            
            <div class="py-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <h1 class="text-3xl font-bold text-white mb-1">Bonjour, {{ auth.user.name }}</h1>
                    <p class="text-slate-400">Voici ce qui se passe sur vos projets aujourd'hui.</p>
                </div>
                <div class="flex gap-3">
                    <Link 
                        href="/logout" 
                        method="post" 
                        as="button" 
                        class="px-4 py-2 text-sm text-slate-400 hover:text-white border border-white/10 rounded-lg hover:bg-white/5 transition-colors"
                    >
                        Déconnexion
                    </Link>
                    
                    <button 
                        @click="isTicketModalOpen = true"
                        class="px-4 py-2 text-sm bg-brand-primary text-white rounded-lg hover:bg-brand-primary/90 transition-colors shadow-lg shadow-brand-primary/20 flex items-center gap-2"
                    >
                        <PhPlus weight="bold" /> Nouveau Ticket
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                <div class="glass-panel p-6 rounded-2xl flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-blue-500/20 flex items-center justify-center text-blue-400">
                        <PhSquaresFour class="w-6 h-6" />
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-white">{{ stats.active_projects }}</div>
                        <div class="text-xs text-slate-400 uppercase tracking-wider">Projets Actifs</div>
                    </div>
                </div>

                <div class="glass-panel p-6 rounded-2xl flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-orange-500/20 flex items-center justify-center text-orange-400">
                        <PhTicket class="w-6 h-6" />
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-white">{{ stats.open_tickets }}</div>
                        <div class="text-xs text-slate-400 uppercase tracking-wider">Tickets Ouverts</div>
                    </div>
                </div>

                <div class="glass-panel p-6 rounded-2xl flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-emerald-500/20 flex items-center justify-center text-emerald-400">
                        <PhReceipt class="w-6 h-6" />
                    </div>
                    <div>
                        <div class="text-sm font-bold text-white font-mono">{{ stats.next_invoice }}</div>
                        <div class="text-xs text-slate-400 uppercase tracking-wider">Prochaine Facture</div>
                    </div>
                </div>
            </div>

            <div class="border-b border-white/10 mb-8 flex gap-8">
                <button 
                    @click="activeTab = 'overview'" 
                    class="pb-4 text-sm font-medium transition-colors relative"
                    :class="activeTab === 'overview' ? 'text-white' : 'text-slate-500 hover:text-slate-300'"
                >
                    Mes Projets
                    <span v-if="activeTab === 'overview'" class="absolute bottom-0 left-0 w-full h-[2px] bg-brand-primary rounded-t-full"></span>
                </button>
                <button 
                    @click="activeTab = 'billing'" 
                    class="pb-4 text-sm font-medium transition-colors relative"
                    :class="activeTab === 'billing' ? 'text-white' : 'text-slate-500 hover:text-slate-300'"
                >
                    Facturation (Abby)
                    <span v-if="activeTab === 'billing'" class="absolute bottom-0 left-0 w-full h-[2px] bg-brand-primary rounded-t-full"></span>
                </button>
            </div>

            <div v-if="activeTab === 'overview'" class="space-y-6">
                
                <div v-if="projects.length === 0" class="text-center py-20 bg-white/5 rounded-2xl border border-dashed border-white/10">
                    <div class="inline-flex p-4 rounded-full bg-white/5 mb-4">
                        <PhClock class="w-8 h-8 text-slate-500" />
                    </div>
                    <h3 class="text-white font-semibold">Aucun projet pour le moment</h3>
                    <p class="text-slate-400 text-sm mt-2 mb-6">Votre devis est en cours de validation ou de création.</p>
                    <Link href="/simulator" class="text-brand-primary hover:underline">Faire une nouvelle demande</Link>
                </div>

                <div v-for="project in projects" :key="project.id" class="glass-panel rounded-2xl overflow-hidden group hover:border-white/20 transition-colors">
                    <div class="p-6 md:p-8 border-b border-white/5 flex flex-col md:flex-row justify-between md:items-center gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-slate-700 to-slate-800 flex items-center justify-center text-white font-bold text-xl">
                                {{ project.name.charAt(0) }}
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">{{ project.name }}</h3>
                                <a v-if="project.domain_url" :href="project.domain_url" target="_blank" class="text-sm text-brand-primary hover:underline flex items-center gap-1">
                                    {{ project.domain_url }} <PhCaretRight class="w-3 h-3" />
                                </a>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold border" :class="getStatusColor(project.status)">
                                {{ getStatusLabel(project.status) }}
                            </span>
                            <button class="text-sm text-slate-400 hover:text-white transition-colors">Gérer</button>
                        </div>
                    </div>

                    <div class="p-6 md:p-8 bg-black/20 grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <h4 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-4">Derniers Tickets Support</h4>
                            <div class="space-y-3">
                                <div v-if="project.tickets.length === 0" class="text-sm text-slate-500 italic">Aucun ticket récent.</div>
                                <div v-for="ticket in project.tickets" :key="ticket.id" class="flex justify-between items-center text-sm p-3 rounded bg-white/5 hover:bg-white/10 cursor-pointer transition-colors">
                                    <div class="flex items-center gap-3">
                                        <div class="w-2 h-2 rounded-full" :class="ticket.status === 'open' ? 'bg-orange-500' : 'bg-green-500'"></div>
                                        <span class="text-slate-300 truncate max-w-[200px]">{{ ticket.subject }}</span>
                                    </div>
                                    <span class="text-slate-500 text-xs">{{ new Date(ticket.created_at).toLocaleDateString() }}</span>
                                </div>
                            </div>
                        </div>

                        <div>
                             <h4 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-4">Tech Stack</h4>
                             <div class="flex flex-wrap gap-2">
                                <span v-for="tech in project.tech_stack" :key="tech" class="px-2 py-1 bg-white/5 border border-white/10 rounded text-xs text-slate-300">
                                    {{ tech }}
                                </span>
                                <span v-if="!project.tech_stack" class="text-sm text-slate-500 italic">Non définie</span>
                             </div>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="activeTab === 'billing'" class="glass-panel rounded-2xl overflow-hidden">

                <div v-if="quotes.length === 0" class="p-12 text-center flex flex-col items-center justify-center">
                    <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mb-4 text-slate-500">
                        <Receipt class="w-8 h-8" />
                    </div>
                    <h3 class="text-white font-medium">Aucun document</h3>
                    <p class="text-slate-500 text-sm mt-1">Vos devis et factures apparaîtront ici.</p>
                </div>

                <table v-else class="w-full text-left text-sm text-slate-400">
                    <thead class="bg-white/5 text-white uppercase font-semibold text-xs">
                        <tr>
                            <th class="p-4">Référence</th>
                            <th class="p-4">Date</th>
                            <th class="p-4">Montant</th>
                            <th class="p-4">Statut</th>
                            <th class="p-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <tr v-for="quote in quotes" :key="quote.id" class="hover:bg-white/[0.02] transition-colors">
                            <td class="p-4 font-mono text-white">{{ quote.reference }}</td>
                            <td class="p-4">{{ quote.date }}</td>
                            <td class="p-4 font-mono text-brand-primary font-bold">{{ quote.amount }}</td>
                            <td class="p-4">
                                <span v-if="quote.status === 'accepted'" class="inline-flex items-center gap-1 text-emerald-400 bg-emerald-400/10 px-2 py-1 rounded-md text-xs font-bold border border-emerald-400/20">
                                    <CheckCircle weight="fill" /> Signé
                                </span>
                                <span v-else-if="quote.status === 'sent'" class="inline-flex items-center gap-1 text-blue-400 bg-blue-400/10 px-2 py-1 rounded-md text-xs font-bold border border-blue-400/20">
                                    <PaperPlaneRight weight="fill" /> Envoyé
                                </span>
                                <span v-else-if="quote.status === 'rejected'" class="inline-flex items-center gap-1 text-red-400 bg-red-400/10 px-2 py-1 rounded-md text-xs font-bold border border-red-400/20">
                                    <XCircle weight="fill" /> Refusé
                                </span>
                                <span v-else class="inline-flex items-center gap-1 text-slate-400 bg-slate-400/10 px-2 py-1 rounded-md text-xs font-bold border border-slate-400/20">
                                    Brouillon
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <a 
                                    v-if="quote.download_url" 
                                    :href="quote.download_url" 
                                    target="_blank"
                                    class="inline-flex items-center gap-2 text-slate-300 hover:text-white transition-colors text-xs border border-white/10 px-3 py-1.5 rounded-lg hover:bg-white/10"
                                >
                                    <DownloadSimple class="w-4 h-4" /> PDF
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <CreateTicketModal 
                :is-open="isTicketModalOpen" 
                :projects="projects"
                @close="isTicketModalOpen = false"
            />

        </div>
    </MainLayout>
</template>