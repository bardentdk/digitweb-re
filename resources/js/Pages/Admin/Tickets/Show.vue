<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { PhArrowLeft, PhUser, PhPaperPlaneRight } from '@phosphor-icons/vue';

const props = defineProps({ ticket: Object });

// Simuler la mise à jour du statut
const updateStatus = (newStatus) => {
    useForm({ status: newStatus }).put(route('admin.tickets.update', props.ticket.id));
};
</script>

<template>
    <AdminLayout>
        <div class="max-w-4xl mx-auto">
            <div class="mb-6 flex items-center justify-between">
                <Link :href="route('admin.tickets.index')" class="flex items-center gap-2 text-slate-400 hover:text-white transition-colors">
                    <PhArrowLeft /> Retour à la liste
                </Link>
                
                <div class="flex items-center gap-2">
                    <button 
                        v-if="ticket.status !== 'resolved'"
                        @click="updateStatus('resolved')"
                        class="px-4 py-2 text-xs font-bold text-white bg-green-600 rounded-lg hover:bg-green-500"
                    >
                        Marquer Résolu
                    </button>
                    <button 
                         v-if="ticket.status !== 'closed'"
                        @click="updateStatus('closed')"
                        class="px-4 py-2 text-xs font-bold text-slate-300 bg-white/5 border border-white/10 rounded-lg hover:bg-white/10"
                    >
                        Fermer le ticket
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-6">
                
                <div class="col-span-2 space-y-6">
                    <div class="bg-[#0f172a] p-6 rounded-xl border border-white/5">
                        <div class="flex items-center gap-3 mb-4 border-b border-white/5 pb-4">
                            <div class="w-10 h-10 rounded-full bg-slate-700 flex items-center justify-center font-bold text-white">
                                {{ ticket.Phuser.name.charAt(0) }}
                            </div>
                            <div>
                                <div class="text-white font-bold">{{ ticket.Phuser.name }}</div>
                                <div class="text-xs text-slate-500">{{ ticket.Phuser.email }}</div>
                            </div>
                            <span class="ml-auto text-xs text-slate-500">{{ new Date(ticket.created_at).toLocaleString() }}</span>
                        </div>
                        
                        <h2 class="text-xl font-bold text-white mb-4">{{ ticket.subject }}</h2>
                        <div class="text-slate-300 leading-relaxed whitespace-pre-line">
                            {{ ticket.content }}
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="w-10 h-10 rounded-full bg-brand-primary flex items-center justify-center font-bold text-white shrink-0">
                            A
                        </div>
                        <div class="flex-1">
                            <textarea 
                                class="w-full bg-[#0f172a] border border-white/10 rounded-xl p-4 text-white focus:ring-1 focus:ring-brand-primary outline-none min-h-[150px]"
                                placeholder="Écrire une réponse officielle..."
                            ></textarea>
                            <div class="flex justify-end mt-2">
                                <button class="px-6 py-2 bg-brand-primary text-white rounded-lg font-bold flex items-center gap-2 hover:bg-brand-primary/90">
                                    Envoyer <PhPaperPlaneRight weight="fill" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-span-1 space-y-4">
                    <div class="bg-[#0f172a] p-6 rounded-xl border border-white/5">
                        <h3 class="text-xs font-bold text-slate-500 uppercase mb-4">Contexte Projet</h3>
                        
                        <div class="mb-4">
                            <label class="text-xs text-slate-500 block">Projet</label>
                            <div class="text-white font-medium">{{ ticket.project?.name || 'N/A' }}</div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="text-xs text-slate-500 block">Priorité</label>
                            <span class="text-sm font-bold capitalize" :class="{
                                'text-red-400': ticket.priority === 'critical',
                                'text-orange-400': ticket.priority === 'high',
                                'text-blue-400': ticket.priority === 'low'
                            }">{{ ticket.priority }}</span>
                        </div>

                         <div>
                            <label class="text-xs text-slate-500 block">ID Ticket</label>
                            <div class="font-mono text-xs text-slate-300">#{{ ticket.id }}</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AdminLayout>
</template>