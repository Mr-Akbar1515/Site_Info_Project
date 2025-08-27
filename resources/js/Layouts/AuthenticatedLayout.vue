<script setup>
import { ref, computed, watch } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import axios from 'axios';

const showingNavigationDropdown = ref(false);
const page = usePage();

const flash = ref({
    success: page.props.flash.success,
    error: page.props.flash.error,
});

watch(() => page.props.flash, (newFlash) => {
    flash.value = {
        success: newFlash.success,
        error: newFlash.error,
    };
    if (newFlash.success || newFlash.error) {
        setTimeout(() => {
            flash.value = { success: null, error: null };
        }, 5000);
    }
}, { deep: true });


// --- NOTIFICATION LOGIC ---
const showNotifications = ref(false);
const notifications = ref([]);
const loadingNotifications = ref(false);

const unreadCount = computed(() => page.props.auth.user.unreadNotifications);

const fetchNotifications = async () => {
    if (showNotifications.value) { // only fetch if opening
        loadingNotifications.value = true;
        try {
            const response = await axios.get(route('notifications.index'));
            notifications.value = response.data;
        } catch (error) {
            console.error("Failed to fetch notifications:", error);
        } finally {
            loadingNotifications.value = false;
        }
    }
};

const markNotificationAsRead = (notification) => {
    router.visit(getNotificationLink(notification), {
        onSuccess: () => {
            if (!notification.read_at) {
                 axios.patch(route('notifications.read', notification.id));
            }
        }
    });
};

const getNotificationLink = (notification) => {
    // This logic should be more robust in a real app
    // For now, it links directors to the project show page.
    if (page.props.auth.user.roles.includes('Director')) {
        return route('director.projects.show', notification.data.project_id);
    }
    // Surveyors are linked to their dashboard.
    return route('dashboard');
};

const markAllAsRead = async () => {
    try {
        await axios.post(route('notifications.read.all'));
        page.props.auth.user.unreadNotifications = 0;
        notifications.value.forEach(n => n.read_at = new Date().toISOString());
    } catch (error) {
        console.error("Failed to mark all notifications as read:", error);
    }
}

</script>

<template>
    <div>
        <!-- Flash Messages -->
        <div v-if="flash.success" class="fixed top-5 right-5 z-50 bg-green-500 text-white text-sm font-bold px-4 py-3 rounded-lg shadow-md animate-fade-in-out">
            <p>{{ flash.success }}</p>
        </div>
        <div v-if="flash.error" class="fixed top-5 right-5 z-50 bg-red-500 text-white text-sm font-bold px-4 py-3 rounded-lg shadow-md animate-fade-in-out">
            <p>{{ flash.error }}</p>
        </div>

        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            <nav class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
                <!-- Primary Navigation Menu -->
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <div class="flex">
                            <!-- Logo -->
                            <div class="shrink-0 flex items-center">
                                <Link :href="route('dashboard')">
                                    <ApplicationLogo
                                        class="block h-9 w-auto fill-current text-gray-800 dark:text-gray-200"
                                    />
                                </Link>
                            </div>

                            <!-- Navigation Links -->
                            <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                                <NavLink v-if="$page.props.auth.user.roles.includes('Surveyor')" :href="route('dashboard')" :active="route().current('dashboard')">
                                    Dashboard
                                </NavLink>
                                <NavLink v-if="$page.props.auth.user.roles.includes('Director')" :href="route('director.dashboard')" :active="route().current('director.dashboard')">
                                    Dashboard
                                </NavLink>
                                <template v-if="$page.props.auth.user.roles.includes('Surveyor')">
                                    <NavLink :href="route('projects.create')" :active="route().current('projects.create')">
                                        New Project
                                    </NavLink>
                                </template>
                            </div>
                        </div>

                        <div class="hidden sm:flex sm:items-center sm:ms-6">
                             <!-- Notifications Bell -->
                            <div class="ms-3 relative">
                                <Dropdown align="right" width="80" @open="fetchNotifications" @close="showNotifications = false">
                                    <template #trigger>
                                        <button @click="showNotifications = !showNotifications" class="relative p-2 text-gray-400 hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300 rounded-full focus:outline-none">
                                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                            </svg>
                                            <span v-if="unreadCount > 0" class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">
                                                {{ unreadCount }}
                                            </span>
                                        </button>
                                    </template>
                                    <template #content>
                                        <div class="p-2 font-bold text-sm text-gray-700 dark:text-gray-200 border-b dark:border-gray-600 flex justify-between items-center">
                                            <span>Notifications</span>
                                            <button @click.stop.prevent="markAllAsRead" class="text-xs text-indigo-600 dark:text-indigo-400 hover:underline">Mark all as read</button>
                                        </div>
                                        <div v-if="loadingNotifications" class="p-4 text-center text-sm text-gray-500">Loading...</div>
                                        <div v-else-if="notifications.length === 0" class="p-4 text-center text-sm text-gray-500">No new notifications.</div>
                                        <div v-else class="max-h-96 overflow-y-auto">
                                             <a v-for="notification in notifications" :key="notification.id" @click.prevent="markNotificationAsRead(notification)"
                                                :class="{'bg-gray-100 dark:bg-gray-900': !notification.read_at}"
                                                class="block w-full px-4 py-3 text-start text-sm leading-5 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-800 transition duration-150 ease-in-out cursor-pointer border-b dark:border-gray-600"
                                            >
                                                <p class="font-semibold">{{ notification.data.project_name }}</p>
                                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ notification.data.message }}</p>
                                            </a>
                                        </div>
                                    </template>
                                </Dropdown>
                            </div>
                            <!-- Settings Dropdown -->
                            <div class="ms-3 relative">
                                <Dropdown align="right" width="48">
                                    <template #trigger>
                                        <span class="inline-flex rounded-md">
                                            <button type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                                                {{ $page.props.auth.user.name }}
                                                <svg class="ms-2 -me-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </span>
                                    </template>
                                    <template #content>
                                        <DropdownLink :href="route('profile.edit')"> Profile </DropdownLink>
                                        <DropdownLink :href="route('logout')" method="post" as="button">
                                            Log Out
                                        </DropdownLink>
                                    </template>
                                </Dropdown>
                            </div>
                        </div>

                        <!-- Hamburger -->
                        <div class="-me-2 flex items-center sm:hidden">
                            <button @click="showingNavigationDropdown = !showingNavigationDropdown" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-900 focus:text-gray-500 dark:focus:text-gray-400 transition duration-150 ease-in-out">
                                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                    <path :class="{'hidden': showingNavigationDropdown, 'inline-flex': !showingNavigationDropdown,}" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                    <path :class="{'hidden': !showingNavigationDropdown, 'inline-flex': showingNavigationDropdown,}" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Responsive Navigation Menu -->
                <div :class="{ block: showingNavigationDropdown, hidden: !showingNavigationDropdown }" class="sm:hidden">
                    <div class="pt-2 pb-3 space-y-1">
                        <ResponsiveNavLink v-if="$page.props.auth.user.roles.includes('Surveyor')" :href="route('dashboard')" :active="route().current('dashboard')">
                            Dashboard
                        </ResponsiveNavLink>
                        <ResponsiveNavLink v-if="$page.props.auth.user.roles.includes('Director')" :href="route('director.dashboard')" :active="route().current('director.dashboard')">
                            Dashboard
                        </ResponsiveNavLink>
                        <template v-if="$page.props.auth.user.roles.includes('Surveyor')">
                            <ResponsiveNavLink :href="route('projects.create')" :active="route().current('projects.create')">
                                New Project
                            </ResponsiveNavLink>
                        </template>
                    </div>
                    <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
                        <div class="px-4">
                            <div class="font-medium text-base text-gray-800 dark:text-gray-200">
                                {{ $page.props.auth.user.name }}
                            </div>
                            <div class="font-medium text-sm text-gray-500">{{ $page.props.auth.user.email }}</div>
                        </div>
                        <div class="mt-3 space-y-1">
                            <ResponsiveNavLink :href="route('profile.edit')"> Profile </ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('logout')" method="post" as="button">
                                Log Out
                            </ResponsiveNavLink>
                        </div>
                    </div>
                </div>
            </nav>

            <header class="bg-white dark:bg-gray-800 shadow" v-if="$slots.header">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    <slot name="header" />
                </div>
            </header>

            <main>
                <slot />
            </main>
        </div>
    </div>
</template>
