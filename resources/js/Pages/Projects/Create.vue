<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

// Import step components
import Step1ClientInfo from '@/Pages/Projects/CreateSteps/Step1_ClientInfo.vue';
import Step2SiteVisit from '@/Pages/Projects/CreateSteps/Step2_SiteVisit.vue';
import Step3VolumeCalculation from '@/Pages/Projects/CreateSteps/Step3_VolumeCalculation.vue';
import Step4Review from '@/Pages/Projects/CreateSteps/Step4_Review.vue';

const props = defineProps({
    predefinedMaterials: Array,
});

const currentStep = ref(1);
const totalSteps = 4;

const form = useForm({
    // Step 1
    project_name: '',
    client_name: '',
    client_address: '',

    // Step 2
    visit_date: '',
    client_pic: '',
    initial_notes: '',
    photos: [],

    // Step 3
    volume_items: [
        { description: '', length: 0, width: 0, material_name: props.predefinedMaterials[0] }
    ],

    // Submission type
    action: 'submit', // 'submit' or 'draft'
});

const nextStep = () => {
    if (currentStep.value < totalSteps) {
        currentStep.value++;
    }
};

const prevStep = () => {
    if (currentStep.value > 1) {
        currentStep.value--;
    }
};

const submitForm = (action) => {
    form.action = action;
    form.post(route('projects.store'), {
        onSuccess: () => {
            // Handle success, maybe show a toast notification
        },
        onError: (errors) => {
            // Handle validation errors
            // console.error(errors);
        },
        onFinish: () => {
            form.processing = false;
        }
    });
};

const steps = [
    Step1ClientInfo,
    Step2SiteVisit,
    Step3VolumeCalculation,
    Step4Review,
];

</script>

<template>
    <Head title="Create New Project" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Create New Project</h2>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <!-- Progress Bar -->
                        <div class="mb-8">
                            <div class="flex justify-between mb-1">
                                <span class="text-base font-medium text-blue-700 dark:text-white">Step {{ currentStep }} of {{ totalSteps }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">
                                <div class="bg-blue-600 h-2.5 rounded-full" :style="{ width: (currentStep / totalSteps * 100) + '%' }"></div>
                            </div>
                        </div>

                        <!-- Wizard Content -->
                        <div class="wizard-content">
                            <transition name="fade" mode="out-in">
                                <component :is="steps[currentStep - 1]" :form="form" :predefinedMaterials="predefinedMaterials" />
                            </transition>
                        </div>

                        <!-- Navigation Buttons -->
                        <div class="mt-8 flex justify-between">
                            <button @click="prevStep" v-if="currentStep > 1"
                                class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 disabled:opacity-50"
                                :disabled="form.processing">
                                Previous
                            </button>
                            <div v-else></div> <!-- Placeholder for alignment -->

                            <button @click="nextStep" v-if="currentStep < totalSteps"
                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50"
                                :disabled="form.processing">
                                Next
                            </button>

                            <div v-if="currentStep === totalSteps" class="space-x-4">
                               <button @click="submitForm('draft')"
                                    class="px-4 py-2 bg-green-700 text-white rounded-md hover:bg-green-800 disabled:opacity-50"
                                    :disabled="form.processing">
                                    Save as Draft
                                </button>
                                <button @click="submitForm('submit')"
                                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50"
                                    :disabled="form.processing">
                                    Submit for Review
                                </button>
                            </div>
                        </div>
                         <div v-if="form.progress" class="mt-4">
                            <div class="w-full bg-gray-200 rounded-full">
                                <div class="bg-blue-600 text-xs font-medium text-blue-100 text-center p-0.5 leading-none rounded-full" :style="{ width: form.progress.percentage + '%' }">
                                    {{ form.progress.percentage }}%
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.3s ease;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}
</style>
