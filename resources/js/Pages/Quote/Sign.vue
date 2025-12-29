<script setup>
import { ref, onMounted } from 'vue';
import { useForm, Head } from '@inertiajs/vue3';
import SignaturePad from 'signature_pad';

const props = defineProps({ quote: Object });
const canvas = ref(null);
let signaturePad = null;

const form = useForm({
    signature: null, // Stockera le base64 de l'image
});

onMounted(() => {
    signaturePad = new SignaturePad(canvas.value, { penColor: 'rgb(14, 165, 233)' }); // Bleu Lagon
});

const clear = () => signaturePad.clear();

const submit = () => {
    if (signaturePad.isEmpty()) {
        alert("Veuillez signer le document.");
        return;
    }
    form.signature = signaturePad.toDataURL('image/png');
    form.post(route('quote.sign.store', props.quote.id));
};
</script>

<template>
    <Head title="Signer le devis" />
    
    <div class="min-h-screen bg-slate-900 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden max-w-lg w-full">
            
            <div class="p-6 bg-slate-50 border-b border-slate-100 text-center">
                <h1 class="text-xl font-bold text-slate-800">Devis #{{ quote.reference_number }}</h1>
                <p class="text-slate-500 text-sm mt-1">Montant à valider : <span class="font-bold text-brand-primary">{{ quote.total_amount }} €</span></p>
            </div>

            <div class="p-6">
                <p class="text-sm text-slate-600 mb-2">Veuillez signer dans le cadre ci-dessous pour valider l'accord :</p>
                <div class="border-2 border-dashed border-slate-300 rounded-lg bg-slate-50 touch-none">
                    <canvas ref="canvas" class="w-full h-48 block rounded-lg"></canvas>
                </div>
                <button @click="clear" class="text-xs text-slate-400 underline mt-2 hover:text-red-500">Effacer et recommencer</button>
            </div>

            <div class="p-6 pt-0 flex gap-4">
                <button 
                    @click="submit" 
                    :disabled="form.processing"
                    class="flex-1 bg-brand-primary hover:bg-sky-600 text-white font-bold py-3 rounded-xl transition-all shadow-lg shadow-sky-500/30 flex justify-center items-center gap-2"
                >
                    <span v-if="form.processing">Traitement...</span>
                    <span v-else>Valider et Signer</span>
                </button>
            </div>
        </div>
    </div>
</template>