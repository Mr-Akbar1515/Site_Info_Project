<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import Modal from '@/Components/Modal.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import InputLabel from '@/Components/InputLabel.vue';
import Textarea from '@/Components/Textarea.vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps({
    project: Object,
});

const showRevisionModal = ref(false);

const revisionForm = useForm({
    notes: '',
});

const approveProject = () => {
    if (confirm('Are you sure you want to approve this project?')) {
        router.patch(route('director.projects.approve', props.project.id), {}, {
            preserveScroll: true,
        });
    }
};

const openRevisionModal = () => {
    showRevisionModal.value = true;
};

const submitRevision = () => {
    revisionForm.post(route('director.projects.revision', props.project.id), {
        preserveScroll: true,
        onSuccess: () => {
            showRevisionModal.value = false;
            revisionForm.reset();
        }
    });
};

const totalArea = computed(() => {
    if (!props.project.survey || !props.project.survey.volume_items) return '0.00';
    return props.project.survey.volume_items.reduce((total, item) => {
        const length = parseFloat(item.length) || 0;
        const width = parseFloat(item.width) || 0;
        return total + (length * width);
    }, 0).toFixed(2);
});

const calculatedArea = (item) => {
    const length = parseFloat(item.length) || 0;
    const width = parseFloat(item.width) || 0;
    return (length * width).toFixed(2);
};
</script>

<template>
    <Head :title="'Project - ' + project.name" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Project Review: {{ project.name }}
                </h2>
                <div class="space-x-3">
                    <SecondaryButton @click="openRevisionModal">Request Revision</SecondaryButton>
                    <PrimaryButton @click="approveProject">Approve Project</PrimaryButton>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

                <!-- Client & Project Info -->
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Project & Client Details</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-700 dark:text-gray-300">
                        <div><strong>Project Name:</strong> <p>{{ project.name }}</p></div>
                        <div><strong>Client Name:</strong> <p>{{ project.client.name }}</p></div>
                        <div class="md:col-span-2"><strong>Client Address:</strong> <p>{{ project.client.address }}</p></div>
                        <div><strong>Surveyor:</strong> <p>{{ project.user.name }}</p></div>
                        <div><strong>Status:</strong> <p class="font-bold" :class="{ 'text-green-500': project.status === 'Approved', 'text-yellow-500': project.status === 'Pending Review' }">{{ project.status }}</p></div>
                    </div>
                </div>

                <!-- Site Visit Details -->
                 <div v-if="project.survey" class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Site Visit Details</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-700 dark:text-gray-300">
                        <div><strong>Visit Date:</strong> <p>{{ new Date(project.survey.visit_date).toLocaleDateString() }}</p></div>
                        <div><strong>Client PIC:</strong> <p>{{ project.survey.client_pic_on_site }}</p></div>
                        <div class="md:col-span-2"><strong>Initial Notes:</strong> <p class="whitespace-pre-wrap">{{ project.survey.notes || 'N/A' }}</p></div>
                    </div>
                </div>

                <!-- Image Gallery -->
                <div v-if="project.survey && project.survey.photos.length" class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Image Gallery</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        <div v-for="photo in project.survey.photos" :key="photo.id">
                            <a :href="photo.url" target="_blank">
                                <img :src="photo.url" alt="Site Photo" class="w-full h-40 object-cover rounded-lg shadow-md hover:opacity-80 transition-opacity">
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Volume of Quantity -->
                <div v-if="project.survey && project.survey.volume_items.length" class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                     <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Volume of Quantity</h3>
                     <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600 text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Description</th>
                                    <th scope="col" class="px-6 py-3 text-left font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Material</th>
                                    <th scope="col" class="px-6 py-3 text-right font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Length (m)</th>
                                    <th scope="col" class="px-6 py-3 text-right font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Width (m)</th>
                                    <th scope="col" class="px-6 py-3 text-right font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Area (m²)</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                <tr v-for="item in project.survey.volume_items" :key="item.id">
                                    <td class="px-6 py-4 whitespace-nowrap">{{ item.description }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ item.material_name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">{{ item.length }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">{{ item.width }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">{{ calculatedArea(item) }}</td>
                                </tr>
                            </tbody>
                            <tfoot class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <td colspan="4" class="px-6 py-3 text-right font-bold uppercase">Total Area</td>
                                    <td class="px-6 py-3 text-right font-bold">{{ totalArea }} m²</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

            </div>
        </div>

        <!-- Revision Modal -->
        <Modal :show="showRevisionModal" @close="showRevisionModal = false">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">Request Revision</h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    Please provide clear and concise notes for the surveyor regarding the required revisions.
                </p>
                <form @submit.prevent="submitRevision" class="mt-6 space-y-4">
                    <div>
                        <InputLabel for="revision_notes" value="Revision Notes" />
                        <Textarea id="revision_notes" v-model="revisionForm.notes" class="mt-1 block w-full" rows="6" />
                        <InputError :message="revisionForm.errors.notes" class="mt-2" />
                    </div>
                    <div class="flex justify-end space-x-3">
                        <SecondaryButton @click="showRevisionModal = false">Cancel</SecondaryButton>
                        <PrimaryButton :disabled="revisionForm.processing">Submit Revision Request</PrimaryButton>
                    </div>
                </form>
            </div>
        </Modal>

    </AuthenticatedLayout>
</template>
