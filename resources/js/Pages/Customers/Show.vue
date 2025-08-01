<script setup>
import AppLayout from '@/Layouts/Admin/AppLayout.vue';
import Button from 'primevue/button';
import Card from 'primevue/card';
import Tag from 'primevue/tag';
import Divider from 'primevue/divider';

const props = defineProps({
    customer: Object,
});

const getStatusSeverity = (status) => {
    return status ? 'success' : 'danger';
};

const getStatusLabel = (status) => {
    return status ? 'Active' : 'Inactive';
};

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};
</script>

<template>
    <AppLayout title="Customer Details">
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Customer Details: {{ customer.name }}
                </h2>
                <div class="flex gap-2">
                    <Button
                        label="Edit Customer"
                        icon="pi pi-pencil"
                        @click="$inertia.get(route('customers.edit', customer.id))"
                        class="p-button-primary"
                    />
                    <Button
                        label="Back to Customers"
                        icon="pi pi-arrow-left"
                        @click="$inertia.get(route('customers.index'))"
                        class="p-button-secondary"
                    />
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Hero Section -->
                <Card class="mb-8 bg-gradient-to-r from-blue-500 to-purple-600 text-white">
                    <template #content>
                        <div class="text-center py-8">
                            <div class="mb-4">
                                <i class="pi pi-user text-6xl opacity-80"></i>
                            </div>
                            <h1 class="text-4xl font-bold mb-2">{{ customer.name }}</h1>
                            <p class="text-xl opacity-90 mb-4">{{ customer.email }}</p>
                            <Tag 
                                :value="getStatusLabel(customer.status)" 
                                :severity="getStatusSeverity(customer.status)"
                                class="text-lg px-4 py-2"
                            />
                        </div>
                    </template>
                </Card>

                <!-- Quick Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <Card class="text-center bg-gradient-to-br from-green-50 to-green-100 border-green-200">
                        <template #content>
                            <div class="py-4">
                                <i class="pi pi-calendar text-3xl text-green-600 mb-2"></i>
                                <h3 class="text-lg font-semibold text-gray-800 mb-1">Member Since</h3>
                                <p class="text-green-600 font-medium">{{ formatDate(customer.created_at) }}</p>
                            </div>
                        </template>
                    </Card>

                    <Card class="text-center bg-gradient-to-br from-blue-50 to-blue-100 border-blue-200">
                        <template #content>
                            <div class="py-4">
                                <i class="pi pi-clock text-3xl text-blue-600 mb-2"></i>
                                <h3 class="text-lg font-semibold text-gray-800 mb-1">Last Updated</h3>
                                <p class="text-blue-600 font-medium">{{ formatDate(customer.updated_at) }}</p>
                            </div>
                        </template>
                    </Card>

                    <Card class="text-center bg-gradient-to-br from-purple-50 to-purple-100 border-purple-200">
                        <template #content>
                            <div class="py-4">
                                <i class="pi pi-id-card text-3xl text-purple-600 mb-2"></i>
                                <h3 class="text-lg font-semibold text-gray-800 mb-1">Customer ID</h3>
                                <p class="text-purple-600 font-medium">#{{ customer.id }}</p>
                            </div>
                        </template>
                    </Card>
                </div>

                <!-- Main Content Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Personal Information Card -->
                    <Card class="shadow-lg border-0">
                        <template #title>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                    <i class="pi pi-user text-blue-600"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-800">Personal Information</h3>
                                    <p class="text-sm text-gray-500">Basic customer details</p>
                                </div>
                            </div>
                        </template>
                        <template #content>
                            <div class="space-y-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="bg-gray-50 p-4 rounded-lg">
                                        <label class="block text-sm font-medium text-gray-600 mb-1">Full Name</label>
                                        <p class="text-lg font-semibold text-gray-900">{{ customer.name }}</p>
                                    </div>
                                    <div class="bg-gray-50 p-4 rounded-lg">
                                        <label class="block text-sm font-medium text-gray-600 mb-1">Email Address</label>
                                        <p class="text-lg font-semibold text-gray-900">{{ customer.email }}</p>
                                    </div>
                                </div>
                                
                                <div v-if="customer.phone" class="bg-gray-50 p-4 rounded-lg">
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Phone Number</label>
                                    <p class="text-lg font-semibold text-gray-900">{{ customer.phone }}</p>
                                </div>
                                
                                <div v-if="customer.company_name" class="bg-gray-50 p-4 rounded-lg">
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Company</label>
                                    <p class="text-lg font-semibold text-gray-900">{{ customer.company_name }}</p>
                                </div>
                                
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Account Status</label>
                                    <Tag 
                                        :value="getStatusLabel(customer.status)" 
                                        :severity="getStatusSeverity(customer.status)"
                                        class="text-lg px-4 py-2"
                                    />
                                </div>
                            </div>
                        </template>
                    </Card>

                    <!-- Address Information Card -->
                    <Card class="shadow-lg border-0">
                        <template #title>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                    <i class="pi pi-map-marker text-green-600"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-800">Address Information</h3>
                                    <p class="text-sm text-gray-500">Customer location details</p>
                                </div>
                            </div>
                        </template>
                        <template #content>
                            <div v-if="customer.defaultAddress" class="space-y-6">
                                <div class="bg-green-50 p-4 rounded-lg">
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Primary Address</label>
                                    <p class="text-lg font-semibold text-gray-900">{{ customer.defaultAddress.address_line_1 }}</p>
                                    <p v-if="customer.defaultAddress.address_line_2" class="text-gray-600">{{ customer.defaultAddress.address_line_2 }}</p>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div v-if="customer.defaultAddress?.city" class="bg-gray-50 p-4 rounded-lg">
                                        <label class="block text-sm font-medium text-gray-600 mb-1">City</label>
                                        <p class="text-lg font-semibold text-gray-900">{{ customer.defaultAddress.city }}</p>
                                    </div>
                                    <div v-if="customer.defaultAddress?.state" class="bg-gray-50 p-4 rounded-lg">
                                        <label class="block text-sm font-medium text-gray-600 mb-1">State/Province</label>
                                        <p class="text-lg font-semibold text-gray-900">{{ customer.defaultAddress.state }}</p>
                                    </div>
                                    <div v-if="customer.defaultAddress?.postal_code" class="bg-gray-50 p-4 rounded-lg">
                                        <label class="block text-sm font-medium text-gray-600 mb-1">Postal Code</label>
                                        <p class="text-lg font-semibold text-gray-900">{{ customer.defaultAddress.postal_code }}</p>
                                    </div>
                                    <div v-if="customer.defaultAddress?.country" class="bg-gray-50 p-4 rounded-lg">
                                        <label class="block text-sm font-medium text-gray-600 mb-1">Country</label>
                                        <p class="text-lg font-semibold text-gray-900">{{ customer.defaultAddress.country.name }}</p>
                                    </div>
                                </div>
                                
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <label class="block text-sm font-medium text-gray-600 mb-1">Full Address</label>
                                    <p class="text-lg font-semibold text-gray-900">{{ customer.defaultAddress.full_address }}</p>
                                </div>
                            </div>
                            <div v-else class="text-center py-8">
                                <i class="pi pi-map-marker text-4xl text-gray-400 mb-4"></i>
                                <p class="text-gray-500">No address information available</p>
                            </div>
                        </template>
                    </Card>
                </div>

                <!-- Additional Information Card -->
                <Card class="mt-8 shadow-lg border-0">
                    <template #title>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center">
                                <i class="pi pi-file-edit text-orange-600"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-gray-800">Additional Information</h3>
                                <p class="text-sm text-gray-500">Notes and extra details</p>
                            </div>
                        </div>
                    </template>
                    <template #content>
                        <div v-if="customer.notes" class="bg-orange-50 p-6 rounded-lg">
                            <label class="block text-sm font-medium text-gray-600 mb-2">Notes</label>
                            <p class="text-gray-900 whitespace-pre-wrap leading-relaxed">{{ customer.notes }}</p>
                        </div>
                        <div v-else class="text-center py-8">
                            <i class="pi pi-file-edit text-4xl text-gray-400 mb-4"></i>
                            <p class="text-gray-500">No additional notes available for this customer.</p>
                        </div>
                    </template>
                </Card>

                <!-- Account Information Card -->
                <Card class="mt-8 shadow-lg border-0">
                    <template #title>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                                <i class="pi pi-shield text-purple-600"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-gray-800">Account Information</h3>
                                <p class="text-sm text-gray-500">Security and verification details</p>
                            </div>
                        </div>
                    </template>
                    <template #content>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="bg-purple-50 p-4 rounded-lg text-center">
                                <i class="pi pi-id-card text-2xl text-purple-600 mb-2"></i>
                                <label class="block text-sm font-medium text-gray-600 mb-1">Customer ID</label>
                                <p class="text-lg font-semibold text-gray-900">#{{ customer.id }}</p>
                            </div>
                            <div class="bg-yellow-50 p-4 rounded-lg text-center">
                                <i class="pi pi-check-circle text-2xl text-yellow-600 mb-2"></i>
                                <label class="block text-sm font-medium text-gray-600 mb-1">Email Verification</label>
                                <Tag 
                                    :value="customer.email_verified_at ? 'Verified' : 'Not Verified'" 
                                    :severity="customer.email_verified_at ? 'success' : 'warning'"
                                    class="text-lg px-4 py-2"
                                />
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg text-center">
                                <i class="pi pi-shield text-2xl text-green-600 mb-2"></i>
                                <label class="block text-sm font-medium text-gray-600 mb-1">Account Status</label>
                                <Tag 
                                    :value="getStatusLabel(customer.status)" 
                                    :severity="getStatusSeverity(customer.status)"
                                    class="text-lg px-4 py-2"
                                />
                            </div>
                        </div>
                    </template>
                </Card>
            </div>
        </div>
    </AppLayout>
</template> 