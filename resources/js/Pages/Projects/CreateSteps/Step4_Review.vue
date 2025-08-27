<script setup>
import { computed } from 'vue';

const props = defineProps({
    form: {
        type: Object,
        required: true,
    },
});

const getPreviewUrl = (file) => {
    return URL.createObjectURL(file);
};

const totalArea = computed(() => {
    return props.form.volume_items.reduce((total, item) => {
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
    <div>
        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-6">
            Step 4: Review & Submit
        </h3>
        <div class="space-y-8">
            <!-- Client & Project Information -->
            <div class="p-4 border dark:border-gray-700 rounded-lg">
                <h4 class="text-md font-semibold mb-2">Project & Client Details</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div><strong>Project Name:</strong> {{ form.project_name }}</div>
                    <div><strong>Client Name:</strong> {{ form.client_name }}</div>
                    <div class="col-span-2"><strong>Client Address:</strong> {{ form.client_address }}</div>
                </div>
            </div>

            <!-- Site Visit Details -->
            <div class="p-4 border dark:border-gray-700 rounded-lg">
                <h4 class="text-md font-semibold mb-2">Site Visit Details</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div><strong>Visit Date:</strong> {{ form.visit_date }}</div>
                    <div><strong>Client PIC:</strong> {{ form.client_pic }}</div>
                    <div class="col-span-2"><strong>Initial Notes:</strong> {{ form.initial_notes || 'N/A' }}</div>
                </div>
            </div>

            <!-- Site Photos -->
            <div class="p-4 border dark:border-gray-700 rounded-lg">
                 <h4 class="text-md font-semibold mb-2">Site Photos</h4>
                 <div v-if="form.photos.length > 0" class="mt-2 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                     <div v-for="(file, index) in form.photos" :key="index">
                         <img :src="getPreviewUrl(file)" class="h-24 w-full object-cover rounded-md" />
                     </div>
                 </div>
                 <p v-else class="text-sm text-gray-500">No photos uploaded.</p>
            </div>

            <!-- Volume of Quantity -->
            <div class="p-4 border dark:border-gray-700 rounded-lg">
                <h4 class="text-md font-semibold mb-2">Volume of Quantity</h4>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600 text-sm">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Description</th>
                                <th scope="col" class="px-6 py-3 text-left font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Material</th>
                                <th scope="col" class="px-6 py-3 text-right font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Area (m²)</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            <tr v-for="(item, index) in form.volume_items" :key="index">
                                <td class="px-6 py-4 whitespace-nowrap">{{ item.description }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ item.material_name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">{{ calculatedArea(item) }}</td>
                            </tr>
                        </tbody>
                        <tfoot class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <td colspan="2" class="px-6 py-3 text-right font-bold uppercase">Total Area</td>
                                <td class="px-6 py-3 text-right font-bold">{{ totalArea }} m²</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="bg-yellow-100 dark:bg-yellow-900 border-l-4 border-yellow-500 text-yellow-700 dark:text-yellow-200 p-4" role="alert">
                <p class="font-bold">Ready to Go?</p>
                <p>Click "Save as Draft" to save your progress and return later, or "Submit for Review" to send it to the director for approval.</p>
            </div>
        </div>
    </div>
</template>
