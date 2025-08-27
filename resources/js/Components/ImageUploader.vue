<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
    modelValue: {
        type: Array,
        required: true,
    },
    error: String,
});

const emit = defineEmits(['update:modelValue']);

const files = ref([...props.modelValue]);
const fileInput = ref(null);

watch(files, (newFiles) => {
    emit('update:modelValue', newFiles);
});

function openFileBrowser() {
    fileInput.value.click();
}

function handleFileChange(event) {
    const newFiles = Array.from(event.target.files);
    addFiles(newFiles);
    fileInput.value.value = ''; // Reset for same file selection
}

function handleDrop(event) {
    event.preventDefault();
    const newFiles = Array.from(event.dataTransfer.files);
    addFiles(newFiles);
}

function addFiles(newFiles) {
    const imageFiles = newFiles.filter(file => file.type.startsWith('image/'));
    files.value = [...files.value, ...imageFiles];
}

function removeFile(index) {
    files.value.splice(index, 1);
}

function getPreviewUrl(file) {
    return URL.createObjectURL(file);
}
</script>

<template>
    <div>
        <div
            @click="openFileBrowser"
            @dragover.prevent
            @drop.prevent="handleDrop"
            class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-md cursor-pointer hover:border-indigo-500 dark:hover:border-indigo-400 transition"
        >
            <div class="space-y-1 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <div class="flex text-sm text-gray-600 dark:text-gray-400">
                    <p class="relative bg-white dark:bg-gray-900 rounded-md font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                        <span>Upload files</span>
                    </p>
                    <input ref="fileInput" type="file" class="sr-only" @change="handleFileChange" multiple accept="image/*">
                    <p class="pl-1">or drag and drop</p>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-500">PNG, JPG, GIF up to 2MB</p>
            </div>
        </div>
        <div v-if="error" class="text-sm text-red-600 dark:text-red-400 mt-2">{{ error }}</div>

        <div v-if="files.length > 0" class="mt-4 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
            <div v-for="(file, index) in files" :key="index" class="relative">
                <img :src="getPreviewUrl(file)" class="h-24 w-full object-cover rounded-md" />
                <button @click="removeFile(index)" class="absolute top-1 right-1 bg-red-500 text-white rounded-full p-1 text-xs leading-none">
                    &times;
                </button>
            </div>
        </div>
    </div>
</template>
