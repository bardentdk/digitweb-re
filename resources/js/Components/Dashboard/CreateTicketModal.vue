<script setup>
import { computed } from 'vue';
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue';
import { useForm } from '@inertiajs/vue3';
import { PhX, PhPaperPlaneRight, PhWarningCircle } from '@phosphor-icons/vue';

const props = defineProps({
    isOpen: Boolean,
    projects: Array
});

const emit = defineEmits(['close']);

const form = useForm({
    project_id: '',
    subject: '',
    priority: 'medium',
    content: ''
});

const submit = () => {
    form.post('/tickets', {
        onSuccess: () => {
            form.reset();
            emit('close');
        }
    });
};

const priorities = [
    { value: 'low', label: 'Basse (Question)', color: 'text-blue-400' },
    { value: 'medium', label: 'Moyenne (Bug mineur)', color: 'text-yellow-400' },
    { value: 'high', label: 'Haute (Bug bloquant)', color: 'text-orange-400' },
    { value: 'critical', label: 'Critique (Site HS)', color: 'text-red-500' },
];
</script>

<template>
    <TransitionRoot appear :show="isOpen" as="template">
        <Dialog as="div" @close="$emit('close')" class="relative z-50">
            <TransitionChild
                as="template"
                enter="duration-300 ease-out"
                enter-from="opacity-0"
                enter-to="opacity-100"
                leave="duration-200 ease-in"
                leave-from="opacity-100"
                leave-to="opacity-0"
            >
                <div class="fixed inset-0 bg-black/80 backdrop-blur-sm" />
            </TransitionChild>

            <div class="fixed inset-0 overflow-y-auto">
                <div class="flex min-h-full items-center justify-center p-4 text-center">
                    <TransitionChild
                        as="template"
                        enter="duration-300 ease-out"
                        enter-from="opacity-0 scale-95"
                        enter-to="opacity-100 scale-100"
                        leave="duration-200 ease-in"
                        leave-from="opacity-100 scale-100"
                        leave-to="opacity-0 scale-95"
                    >
                        <DialogPanel class="w-full max-w-lg transform overflow-hidden rounded-2xl bg-[#1e293b] border border-white/10 p-6 text-left align-middle shadow-xl transition-all">
                            
                            <div class="flex justify-between items-start mb-6">
                                <DialogTitle as="h3" class="text-lg font-bold leading-6 text-white">
                                    Ouvrir un nouveau ticket
                                </DialogTitle>
                                <button @click="$emit('close')" class="text-slate-400 hover:text-white transition-colors">
                                    <X class="w-5 h-5" />
                                </button>
                            </div>

                            <form @submit.prevent="submit" class="space-y-4">
                                
                                <div>
                                    <label class="block text-xs font-semibold text-slate-400 uppercase mb-1">Projet concerné</label>
                                    <select v-model="form.project_id" class="w-full bg-black/20 border border-white/10 rounded-lg p-2.5 text-white focus:ring-1 focus:ring-brand-primary outline-none">
                                        <option value="" disabled>Choisir un projet...</option>
                                        <option v-for="p in projects" :key="p.id" :value="p.id">{{ p.name }}</option>
                                    </select>
                                    <div v-if="form.errors.project_id" class="text-red-500 text-xs mt-1">{{ form.errors.project_id }}</div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div class="md:col-span-1">
                                        <label class="block text-xs font-semibold text-slate-400 uppercase mb-1">Priorité</label>
                                        <select v-model="form.priority" class="w-full bg-black/20 border border-white/10 rounded-lg p-2.5 text-white focus:ring-1 focus:ring-brand-primary outline-none">
                                            <option v-for="p in priorities" :key="p.value" :value="p.value">{{ p.label }}</option>
                                        </select>
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-xs font-semibold text-slate-400 uppercase mb-1">Sujet</label>
                                        <input v-model="form.subject" type="text" placeholder="Ex: Erreur sur le formulaire..." class="w-full bg-black/20 border border-white/10 rounded-lg p-2.5 text-white focus:ring-1 focus:ring-brand-primary outline-none">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-400 uppercase mb-1">Description détaillée</label>
                                    <textarea v-model="form.content" rows="4" class="w-full bg-black/20 border border-white/10 rounded-lg p-2.5 text-white focus:ring-1 focus:ring-brand-primary outline-none placeholder-slate-600" placeholder="Décrivez le problème et les étapes pour le reproduire..."></textarea>
                                </div>

                                <div class="mt-8 flex justify-end gap-3">
                                    <button type="button" @click="$emit('close')" class="px-4 py-2 text-sm text-slate-300 hover:text-white transition-colors">
                                        Annuler
                                    </button>
                                    <button 
                                        type="submit" 
                                        :disabled="form.processing"
                                        class="px-6 py-2 bg-brand-primary hover:bg-brand-primary/90 text-white rounded-lg text-sm font-bold shadow-lg shadow-brand-primary/20 flex items-center gap-2 transition-all"
                                    >
                                        <span v-if="form.processing">Envoi...</span>
                                        <span v-else class="flex items-center gap-2">Envoyer la demande <PaperPlaneRight weight="fill" /></span>
                                    </button>
                                </div>

                            </form>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>