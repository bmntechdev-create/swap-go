<script setup>
import { Head, router, usePage } from '@inertiajs/vue3';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import { onMounted, ref } from 'vue';
import { FilterMatchMode } from '@primevue/core/api';
import ToggleSwitch from 'primevue/toggleswitch';
import DeleteConfirmationModal from '@/Components/DeleteConfirmationModal.vue';

import BreadCrumb from '@/Components/BreadCrumb.vue';
import AppLayout from '@/Layouts/Admin/AppLayout.vue';
import Button from 'primevue/button';
import InputIcon from 'primevue/inputicon';
import IconField from 'primevue/iconfield';
import InputText from 'primevue/inputtext';
import { OverlayBadge, Tag, Toolbar } from 'primevue';

const props = defineProps({
    customers: Object,
    filters: Object,
});

const deleteModal = ref(null);
const page = usePage();

const filters = ref({
    global: { value: null, matchMode: FilterMatchMode.CONTAINS },
});

const breadcrumbs = ref([
    { 'value': 'Home', 'route': route('dashboard') },
    { 'value': 'Customers', 'route': '' },
]);

function deleteCustomer(data) {
    deleteModal.value.showModal(route('customers.destroy', [data.id]));
}

function updateStatus(data) {
    router.post(
        route("customers.change_status", { customer: data.id }),
        {
            onSuccess: (res) => {
                // Status updated successfully
            },
            onError: (err) => {
                // Handle error
            },
        }
    );
}

const loading = ref(false);
</script>

<template>
    <Head title="Customers" />

    <AppLayout>
        <DeleteConfirmationModal ref="deleteModal" />

        <template #title>
            <span>Customers</span>
        </template>

        <template #breadcrumb>
            <BreadCrumb :data="breadcrumbs" class="me-7" />
        </template>

        <div class="card mt-2">
            <DataTable 
                ref="dt" 
                :value="props.customers.data" 
                dataKey="id" 
                :paginator="true" 
                :rows="10" 
                :filters="filters"
                paginatorTemplate="FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown"
                :rowsPerPageOptions="[5, 10, 25]"
                currentPageReportTemplate="Showing {first} to {last} of {totalRecords} Records"
            >
                <template #header>
                    <div class="flex flex-wrap gap-2 items-center justify-between">
                        <IconField>
                            <InputIcon>
                                <i class="pi pi-search" />
                            </InputIcon>
                            <InputText v-model="filters['global'].value" placeholder="Search..." />
                        </IconField>
                        <div>
                            <Button 
                                label="New Customer" 
                                icon="pi pi-plus" 
                                severity="secondary" 
                                class="mr-2"
                                @click="$inertia.get(route('customers.create'))" 
                                v-if="page.props.auth.permissions.includes('View Dashboard')"
                            />
                        </div>
                    </div>
                </template>

                <Column field="#" header="#">
                    <template #body="{ data, index }">
                        {{ index + 1 }}
                    </template>
                </Column>

                <Column field="name" header="Name" sortable style="min-width: 12rem">
                    <template #body="{ data }">
                        <div class="flex gap-2 items-center">
                            {{ data.name }}
                            <!-- <Tag 
                                :severity="data.status ? 'success' : 'danger'" 
                                :value="data.status ? 'Active' : 'Inactive'" 
                                class="mb-3"
                            /> -->
                        </div>
                    </template>
                </Column>

                <Column field="email" header="Email" sortable style="min-width: 12rem">
                    <template #body="{ data }">
                        {{ data.email }}
                    </template>
                </Column>

                <Column field="phone" header="Phone" sortable style="min-width: 12rem">
                    <template #body="{ data }">
                        {{ data.phone || '-' }}
                    </template>
                </Column>

                <Column field="company_name" header="Company" sortable style="min-width: 12rem">
                    <template #body="{ data }">
                        {{ data.company_name || '-' }}
                    </template>
                </Column>

                <Column field="status" header="Status" style="min-width: 12rem">
                    <template #body="{ data }">
                        <ToggleSwitch 
                            v-model="data.status" 
                            @change="updateStatus(data)" 
                            :disabled="!page.props.auth.permissions.includes('View Dashboard')"
                        />
                    </template>
                </Column>

                <Column :exportable="false" field="actions" header="Actions" style="min-width: 12rem">
                    <template #body="{ data }">
                        <!-- <Button 
                            icon="pi pi-eye" 
                            variant="text" 
                            class="mr-2" 
                            size="medium" 
                            @click="$inertia.get(route('customers.show', data.id))" 
                            v-tooltip.top="'View Details'"
                        /> -->
                        <Button 
                            icon="pi pi-pencil" 
                            variant="text" 
                            class="mr-2" 
                            size="medium" 
                            @click="$inertia.get(route('customers.edit', data.id))" 
                            v-tooltip.top="'Edit Customer'"
                        />
                        <Button 
                            icon="pi pi-trash" 
                            variant="text" 
                            severity="danger" 
                            size="medium"
                            @click="deleteCustomer(data)" 
                            v-if="page.props.auth.permissions.includes('View Dashboard')"
                            v-tooltip.top="'Delete Customer'"
                        />
                    </template>
                </Column>
            </DataTable>
        </div>
    </AppLayout>
</template> 