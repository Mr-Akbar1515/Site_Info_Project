<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Dashboard</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div v-if="$page.props.auth.user.roles.includes('Director')">
                            <h3 class="text-lg font-medium">Welcome, Director!</h3>
                            <p class="mt-2">This is your dashboard where you can review and manage project submissions. The list of pending projects will appear here.</p>
                        </div>
                        <div v-else-if="$page.props.auth.user.roles.includes('Surveyor')">
                             <h3 class="text-lg font-medium">Welcome, Surveyor!</h3>
                             <p class="mt-2">You have successfully logged in. Use the "New Project" link in the navigation to start a new survey report.</p>
                             <!-- A list of surveyor's own projects could go here -->
                        </div>
                         <div v-else>
                            You're logged in!
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
