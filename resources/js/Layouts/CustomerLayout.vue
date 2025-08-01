<script setup>
import { router } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Menu from 'primevue/menu';
import { ref } from 'vue';

const page = usePage();
const menu = ref();

const toggleMenu = (event) => {
    menu.value.toggle(event);
};

const logout = () => {
    router.post(route('customer:logout'));
};

const menuItems = ref([
    {
        label: 'Dashboard',
        icon: 'pi pi-home',
        command: () => router.get(route('customer:dashboard'))
    },
    {
        separator: true
    },
    {
        label: 'Profile',
        icon: 'pi pi-user',
        command: () => {
            // Add profile route when needed
        }
    },
    {
        label: 'Logout',
        icon: 'pi pi-sign-out',
        command: logout
    }
]);
</script>

<template>
    <div class="min-h-screen bg-gray-50">
        <!-- Header -->
        <header class="bg-white shadow-sm border-b">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center">
                        <h1 class="text-xl font-semibold text-gray-900">
                            Battery as a Service
                        </h1>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-700">
                            Welcome, {{ page.props?.auth?.user?.name }}
                        </span>
                        
                        <Button
                            icon="pi pi-user"
                            class="p-button-text"
                            @click="toggleMenu"
                            aria-haspopup="true"
                            aria-controls="user-menu"
                        />
                        
                        <Menu
                            ref="menu"
                            id="user-menu"
                            :model="menuItems"
                            :popup="true"
                        />
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
            <slot />
        </main>
    </div>
</template> 