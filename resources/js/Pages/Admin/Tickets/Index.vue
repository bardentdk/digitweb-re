<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Link } from '@inertiajs/vue3';
import { PhCircle, PhClock } from '@phosphor-icons/vue';

defineProps({ tickets: Object });

const priorityColor = (p) => {
    return {
        'low': 'text-blue-400 bg-blue-400/10',
        'medium': 'text-yellow-400 bg-yellow-400/10',
        'high': 'text-orange-400 bg-orange-400/10',
        'critical': 'text-red-400 bg-red-400/10'
    }[p];
};
</script>

<template>
    <AdminLayout>
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-2xl font-bold text-white">Support Technique</h1>
            <div class="text-sm text-slate-400">
                <span class="text-white font-bold">{{ tickets.total }}</span> tickets totaux
            </div>
        </div>

        <div class="bg-[#0f172a] rounded-xl border border-white/5 overflow-hidden">
            <table class="w-full text-left text-sm text-slate-400">
                <thead class="bg-black/20 text-xs uppercase font-semibold text-slate-500">
                    <tr>
                        <th class="p-4">Priorité</th>
                        <th class="p-4">Sujet / Projet</th>
                        <th class="p-4">Client</th>
                        <th class="p-4">Statut</th>
                        <th class="p-4">Date</th>
                        <th class="p-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    <tr v-for="ticket in tickets.data" :key="ticket.id" class="hover:bg-white/[0.02] transition-colors">
                        <td class="p-4">
                            <span class="px-2 py-1 rounded text-xs font-bold uppercase" :class="priorityColor(ticket.priority)">
                                {{ ticket.priority }}
                            </span>
                        </td>
                        <td class="p-4">
                            <div class="text-white font-medium mb-1">{{ ticket.subject }}</div>
                            <div class="text-xs text-slate-500">{{ ticket.project?.name || 'Général' }}</div>
                        </td>
                        <td class="p-4">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-slate-700 flex items-center justify-center text-xs text-white">
                                    {{ ticket.user.name.charAt(0) }}
                                </div>
                                <span>{{ ticket.user.name }}</span>
                            </div>
                        </td>
                        <td class="p-4">
                            <div class="flex items-center gap-2">
                                <PhCircle weight="fill" class="w-2 h-2" :class="ticket.status === 'open' ? 'text-green-500' : 'text-slate-500'" />
                                <span class="capitalize">{{ ticket.status }}</span>
                            </div>
                        </td>
                        <td class="p-4">
                            <span class="flex items-center gap-1 text-xs">
                                <PhClock /> {{ new Date(ticket.created_at).toLocaleDateString() }}
                            </span>
                        </td>
                        <td class="p-4 text-right">
                            <Link :href="route('admin.tickets.show', ticket.id)" class="text-brand-primary hover:underline font-medium">
                                Gérer
                            </Link>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AdminLayout>
</template>