<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import Textarea from '@/Components/Textarea.vue';
import ImageUploader from '@/Components/ImageUploader.vue';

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
            Step 2: Site Visit Details
        </h3>
        <div class="space-y-6">
            <div>
                <InputLabel for="visit_date" value="Visit Date" />
                <TextInput
                    id="visit_date"
                    type="date"
                    class="mt-1 block w-full"
                    v-model="form.visit_date"
                    required
                />
                <InputError class="mt-2" :message="form.errors.visit_date" />
            </div>

            <div>
                <InputLabel for="client_pic" value="Client PIC on Site" />
                <TextInput
                    id="client_pic"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.client_pic"
                    required
                />
                <InputError class="mt-2" :message="form.errors.client_pic" />
            </div>

            <div>
                <InputLabel for="initial_notes" value="Initial Notes" />
                <Textarea
                    id="initial_notes"
                    class="mt-1 block w-full"
                    v-model="form.initial_notes"
                />
                <InputError class="mt-2" :message="form.errors.initial_notes" />
            </div>

            <div>
                <InputLabel value="Site Photos (Mandatory)" />
                <ImageUploader
                    v-model="form.photos"
                    :error="form.errors.photos"
                />
            </div>
        </div>
    </div>
</template>
