import { defineStore } from 'pinia';
import { router } from '@inertiajs/vue3';

export const useSimulatorStore = defineStore('simulator', {
    state: () => ({
        currentStep: 1,
        totalSteps: 4,
        loading: false,
        
        // Configuration du projet
        projectType: null, // 'showcase', 'ecommerce', 'webapp'
        designLevel: 'template', // 'template', 'custom', 'premium'
        features: [], // Liste des IDs des fonctionnalités
        
        // Données Prospect
        contact: {
            name: '',
            email: '',
            phone: '',
            company: '',
            message: ''
        },

        // Grille Tarifaire (Base Réunion)
        catalog: {
            types: {
                showcase: { 
                    id: 'showcase', 
                    label: 'Site Vitrine', 
                    basePrice: 1490, 
                    desc: 'Présentez votre activité avec élégance.',
                    icon: 'Browsers'
                },
                ecommerce: { 
                    id: 'ecommerce', 
                    label: 'E-Commerce', 
                    basePrice: 2990, 
                    desc: 'Vendez vos produits 24/7.',
                    icon: 'Storefront'
                },
                webapp: { 
                    id: 'webapp', 
                    label: 'Application Web / SaaS', 
                    basePrice: 4990, 
                    desc: 'Fonctionnalités métier sur mesure.',
                    icon: 'Rocket'
                }
            },
            design: {
                template: { id: 'template', label: 'Design Standard', price: 0, desc: 'Adaptation propre de votre charte.' },
                custom: { id: 'custom', label: 'Sur-Mesure', price: 800, desc: 'Direction artistique unique.' },
                premium: { id: 'premium', label: 'Expérience Immersive', price: 1500, desc: 'Animations GSAP, 3D, Motion.' }
            },
            features: [
                { id: 'seo', label: 'Pack SEO Local', price: 450, desc: 'Optimisation Google Business & Mots-clés.' },
                { id: 'cms', label: 'Formation CMS', price: 250, desc: 'Apprenez à gérer votre site.' },
                { id: 'payment', label: 'Paiement en ligne', price: 300, desc: 'Stripe / PayPal / PayPlug.' },
                { id: 'chat', label: 'Live Chat / WhatsApp', price: 150, desc: 'Contact direct client.' },
                { id: 'newsletter', label: 'Newsletter Auto', price: 200, desc: 'Capture de leads & mailing.' },
                { id: 'multilang', label: 'Multilingue', price: 600, desc: 'Anglais / Espagnol / Chinois.' },
            ]
        }
    }),

    getters: {
        // Calcul du sous-total HT
        subtotal: (state) => {
            let total = 0;
            
            // Prix de base
            if (state.projectType) {
                total += state.catalog.types[state.projectType].basePrice;
            }
            
            // Prix Design
            total += state.catalog.design[state.designLevel].price;

            // Prix Features
            state.features.forEach(featId => {
                const feat = state.catalog.features.find(f => f.id === featId);
                if (feat) total += feat.price;
            });

            return total;
        },

        // Calcul TVA DOM (8.5%)
        taxAmount: (state) => {
            return state.subtotal * 0.085;
        },

        totalTTC: (state) => {
            return state.subtotal + state.taxAmount;
        },

        // Formatage pour l'affichage
        formattedPrice: () => (amount) => {
            return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR' }).format(amount);
        }
    },

    actions: {
        setProjectType(type) {
            this.projectType = type;
            this.nextStep();
        },

        toggleFeature(featureId) {
            if (this.features.includes(featureId)) {
                this.features = this.features.filter(id => id !== featureId);
            } else {
                this.features.push(featureId);
            }
        },

        nextStep() {
            if (this.currentStep < this.totalSteps) {
                this.currentStep++;
            }
        },

        prevStep() {
            if (this.currentStep > 1) {
                this.currentStep--;
            }
        },

        // Envoi final vers le Backend Laravel
        async submitQuote() {
            this.loading = true;
            
            router.post('/api/simulator/submit', {
                project_type: this.projectType,
                design_level: this.designLevel,
                features: this.features,
                contact: this.contact,
                estimated_total: this.totalTTC
            }, {
                onFinish: () => this.loading = false,
                preserveState: true
            });
        }
    }
});