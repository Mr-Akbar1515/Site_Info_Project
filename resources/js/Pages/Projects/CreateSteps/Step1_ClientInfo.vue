<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import Textarea from '@/Components/Textarea.vue'; // I'll need to create this component next

const props = defineProps({
    form: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <div>
        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
            Step 1: Client & Project Information
        </h3>
        <div class="space-y-6">
            <div>
                <InputLabel for="project_name" value="Project Name" />
                <TextInput
                    id="project_name"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.project_name"
                    required
                    autofocus
                    autocomplete="project-name"
                />
                <InputError class="mt-2" :message="form.errors.project_name" />
            </div>

            <div>
                <InputLabel for="client_name" value="Client Name" />
                <TextInput
                    id="client_name"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.client_name"
                    required
                    autocomplete="client-name"
                />
                <InputError class="mt-2" :message="form.errors.client_name" />
            </div>

            <div>
                <InputLabel for="client_address" value="Client Address" />
                <Textarea
                    id="client_address"
                    class="mt-1 block w-full"
                    v-model="form.client_address"
                    required
                />
                <InputError class="mt-2" :message="form.errors.client_address" />
            </div>
        </div>
    </div>
</template>
