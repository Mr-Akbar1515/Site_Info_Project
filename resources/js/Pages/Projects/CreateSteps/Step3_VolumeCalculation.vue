<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue'; // I'll create this next
import SecondaryButton from '@/Components/SecondaryButton.vue'; // and this one too

const props = defineProps({
    form: {
        type: Object,
        required: true,
    },
    predefinedMaterials: {
        type: Array,
        required: true,
    }
});

const addItem = () => {
    props.form.volume_items.push({
        description: '',
        length: 0,
        width: 0,
        material_name: props.predefinedMaterials[0]
    });
};

const removeItem = (index) => {
    props.form.volume_items.splice(index, 1);
};

const calculatedArea = (item) => {
    const length = parseFloat(item.length) || 0;
    const width = parseFloat(item.width) || 0;
    return (length * width).toFixed(2);
};

</script>

<template>
    <div>
        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
            Step 3: Volume of Quantity Calculation
        </h3>
        <div class="space-y-4">
            <div v-for="(item, index) in form.volume_items" :key="index" class="p-4 border dark:border-gray-700 rounded-lg space-y-4 relative">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <InputLabel :for="'description_' + index" value="Work Item Description" />
                        <TextInput
                            :id="'description_' + index"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="item.description"
                        />
                        <InputError class="mt-2" :message="form.errors[`volume_items.${index}.description`]" />
                    </div>
                     <div>
                        <InputLabel :for="'material_' + index" value="Material Used" />
                        <select
                            :id="'material_' + index"
                            v-model="item.material_name"
                            class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                        >
                            <option v-for="material in predefinedMaterials" :key="material" :value="material">
                                {{ material }}
                            </option>
                        </select>
                         <InputError class="mt-2" :message="form.errors[`volume_items.${index}.material_name`]" />
                    </div>
                </div>
                 <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                     <div>
                        <InputLabel :for="'length_' + index" value="Length (m)" />
                        <TextInput
                            :id="'length_' + index"
                            type="number"
                            class="mt-1 block w-full"
                            v-model="item.length"
                            step="0.01"
                        />
                        <InputError class="mt-2" :message="form.errors[`volume_items.${index}.length`]" />
                    </div>
                     <div>
                        <InputLabel :for="'width_' + index" value="Width (m)" />
                        <TextInput
                            :id="'width_' + index"
                            type="number"
                            class="mt-1 block w-full"
                            v-model="item.width"
                            step="0.01"
                        />
                        <InputError class="mt-2" :message="form.errors[`volume_items.${index}.width`]" />
                    </div>
                     <div>
                        <InputLabel value="Calculated Area (m²)" />
                        <div class="mt-1 px-3 py-2 block w-full bg-gray-100 dark:bg-gray-700 rounded-md">
                           {{ calculatedArea(item) }}
                        </div>
                    </div>
                </div>

                <div class="absolute top-2 right-2">
                     <button @click="removeItem(index)" v-if="form.volume_items.length > 1"
                        class="text-red-500 hover:text-red-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                     </button>
                </div>
            </div>

            <div>
                 <SecondaryButton @click="addItem">
                    Add Item
                </SecondaryButton>
                 <InputError class="mt-2" :message="form.errors.volume_items" />
            </div>
        </div>
    </div>
</template>
