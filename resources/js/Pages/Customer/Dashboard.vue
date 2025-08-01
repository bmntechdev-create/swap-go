<script setup>
import CustomerLayout from '@/Layouts/CustomerLayout.vue';
import Card from 'primevue/card';
import Button from 'primevue/button';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
const customer = page.props.auth.user;
</script>

<template>
    <CustomerLayout>
        <div class="space-y-6">
            <!-- Welcome Section -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-indigo-500 rounded-full flex items-center justify-center">
                                <i class="pi pi-user text-white text-xl"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <h2 class="text-2xl font-bold text-gray-900">
                                Welcome back, {{ customer.name }}!
                            </h2>
                            <p class="text-gray-600">
                                Here's what's happening with your account today.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <Card>
                    <template #content>
                        <div class="text-center">
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="pi pi-check-circle text-green-600 text-xl"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900">Account Status</h3>
                            <p class="text-2xl font-bold text-green-600 capitalize">{{ customer.status }}</p>
                        </div>
                    </template>
                </Card>

                <Card>
                    <template #content>
                        <div class="text-center">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="pi pi-calendar text-blue-600 text-xl"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900">Member Since</h3>
                            <p class="text-2xl font-bold text-blue-600">
                                {{ new Date(customer.created_at).toLocaleDateString() }}
                            </p>
                        </div>
                    </template>
                </Card>

                <Card>
                    <template #content>
                        <div class="text-center">
                            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="pi pi-envelope text-purple-600 text-xl"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900">Email</h3>
                            <p class="text-sm font-medium text-purple-600">{{ customer.email }}</p>
                        </div>
                    </template>
                </Card>
            </div>

            <!-- Customer Information -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <Card>
                    <template #title>
                        <div class="flex items-center">
                            <i class="pi pi-info-circle text-blue-600 mr-2"></i>
                            Personal Information
                        </div>
                    </template>
                    <template #content>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Full Name</label>
                                <p class="mt-1 text-sm text-gray-900">{{ customer.name }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email Address</label>
                                <p class="mt-1 text-sm text-gray-900">{{ customer.email }}</p>
                            </div>
                            
                            <div v-if="customer.phone">
                                <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                                <p class="mt-1 text-sm text-gray-900">{{ customer.phone }}</p>
                            </div>
                            
                            <div v-if="customer.company_name">
                                <label class="block text-sm font-medium text-gray-700">Company</label>
                                <p class="mt-1 text-sm text-gray-900">{{ customer.company_name }}</p>
                            </div>
                        </div>
                    </template>
                </Card>

                <Card>
                    <template #title>
                        <div class="flex items-center">
                            <i class="pi pi-map-marker text-green-600 mr-2"></i>
                            Address Information
                        </div>
                    </template>
                    <template #content>
                        <div class="space-y-4">
                            <div v-if="customer.address">
                                <label class="block text-sm font-medium text-gray-700">Address</label>
                                <p class="mt-1 text-sm text-gray-900">{{ customer.address }}</p>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div v-if="customer.city">
                                    <label class="block text-sm font-medium text-gray-700">City</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ customer.city }}</p>
                                </div>
                                
                                <div v-if="customer.state">
                                    <label class="block text-sm font-medium text-gray-700">State</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ customer.state }}</p>
                                </div>
                                
                                <div v-if="customer.postal_code">
                                    <label class="block text-sm font-medium text-gray-700">Postal Code</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ customer.postal_code }}</p>
                                </div>
                                
                                <div v-if="customer.country">
                                    <label class="block text-sm font-medium text-gray-700">Country</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ customer.country }}</p>
                                </div>
                            </div>
                        </div>
                    </template>
                </Card>
            </div>

            <!-- Quick Actions -->
            <Card>
                <template #title>
                    <div class="flex items-center">
                        <i class="pi pi-cog text-orange-600 mr-2"></i>
                        Quick Actions
                    </div>
                </template>
                <template #content>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <Button
                            label="Update Profile"
                            icon="pi pi-user-edit"
                            class="p-button-outlined"
                            @click="() => {}"
                        />
                        <Button
                            label="Change Password"
                            icon="pi pi-lock"
                            class="p-button-outlined"
                            @click="() => {}"
                        />
                        <Button
                            label="Contact Support"
                            icon="pi pi-comments"
                            class="p-button-outlined"
                            @click="() => {}"
                        />
                    </div>
                </template>
            </Card>
        </div>
    </CustomerLayout>
</template> 