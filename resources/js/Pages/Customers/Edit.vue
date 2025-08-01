<script setup>
import { Head, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/Admin/AppLayout.vue';
import BreadCrumb from '@/Components/BreadCrumb.vue';
import { ref } from 'vue';
import { Button, InputText, Textarea, Select } from 'primevue';
import { useToast } from 'primevue/usetoast';

const props = defineProps({
    customer: Object,
    countries: Array,
});

const toast = useToast();

const loading = ref(false);

const breadcrumbs = ref([
    { 'value': 'Home', 'route': route('dashboard') },
    { 'value': 'Customers', 'route': route('customers.index') },
    { 'value': 'Edit Customer', 'route': '' },
]);

const form = useForm({
    name: props.customer.name,
    email: props.customer.email,
    phone: props.customer.phone || '',
    company_name: props.customer.company_name || '',
    notes: props.customer.notes || '',
    status: props.customer.status,
    password: '',
    password_confirmation: '',
    // Address fields - load from default address if exists
    address_line_1: props.customer.addresses[0]?.address_line_1 || '',
    address_line_2: props.customer.addresses[0]?.address_line_2 || '',
    city: props.customer.addresses[0]?.city || '',
    state: props.customer.addresses[0]?.state || '',
    postal_code: props.customer.addresses[0]?.postal_code || '',
    country_id: props.customer.addresses[0]?.country_id || '',
});


function save() {
    loading.value = true;
    form.put(route('customers.update', props.customer.id), {
        preserveScroll: true,
        onSuccess: () => {
            loading.value = false;
            toast.add({
                severity: 'success',
                summary: 'Success',
                detail: 'Customer updated successfully',
                life: 3000,
            });
            router.get(route('customers.index'));
        },
        onError: () => {
            loading.value = false;
            toast.add({
                severity: 'error',
                summary: 'Error',
                detail: 'Please check the form for errors',
                life: 3000,
            });
        },
    });
}
</script>

<template>
    <Head title="Edit Customer" />

    <AppLayout>
        <template #title>
            <span>Edit Customer</span>
        </template>

        <template #breadcrumb>
            <BreadCrumb :data="breadcrumbs" class="me-7" />
        </template>

        <div class="card mt-4 mx-6">
            <div class="flex gap-4 mt-4">
                <div class="w-full">
                    <label for="name" class="block font-bold mb-1">Name</label>
                    <InputText id="name" v-model.trim="form.name" required="true" autofocus
                        :invalid="form.errors.name" fluid />
                    <small v-if="form.errors.name" class="text-red-500">{{ form.errors.name }}</small>
                </div>
                <div class="w-full">
                    <label for="email" class="block font-bold mb-1">Email</label>
                    <InputText id="email" v-model.trim="form.email" required="true" autofocus
                        :invalid="form.errors.email" fluid />
                    <small v-if="form.errors.email" class="text-red-500">{{ form.errors.email }}</small>
                </div>
            </div>

            <div class="flex gap-4 mt-4">
                <div class="w-full">
                    <label for="phone" class="block font-bold mb-1">Phone</label>
                    <InputText id="phone" v-model.trim="form.phone" required="true" autofocus
                        :invalid="form.errors.phone" fluid />
                    <small v-if="form.errors.phone" class="text-red-500">{{ form.errors.phone }}</small>
                </div>
                <div class="w-full">
                    <label for="company_name" class="block font-bold mb-1">Company Name</label>
                    <InputText id="company_name" v-model.trim="form.company_name" required="true" autofocus
                        :invalid="form.errors.company_name" fluid />
                    <small v-if="form.errors.company_name" class="text-red-500">{{ form.errors.company_name }}</small>
                </div>
            </div>
            <!-- Address Section -->
            <div class="flex gap-4 mt-4">
                <div class="w-full">
                    <label for="address_line_1" class="block font-bold mb-1">Address Line 1</label>
                    <InputText id="address_line_1" v-model.trim="form.address_line_1" required="true" autofocus
                        :invalid="form.errors.address_line_1" fluid />
                    <small v-if="form.errors.address_line_1" class="text-red-500">{{ form.errors.address_line_1 }}</small>
                </div>
                <div class="w-full">
                    <label for="address_line_2" class="block font-bold mb-1">Address Line 2</label>
                    <InputText id="address_line_2" v-model.trim="form.address_line_2" autofocus
                        :invalid="form.errors.address_line_2" fluid />
                    <small v-if="form.errors.address_line_2" class="text-red-500">{{ form.errors.address_line_2 }}</small>
                </div>
            </div>

            <div class="flex gap-4 mt-4">
                <div class="w-full">
                    <label for="city" class="block font-bold mb-1">City</label>
                    <InputText id="city" v-model.trim="form.city" required="true" autofocus
                        :invalid="form.errors.city" fluid />
                    <small v-if="form.errors.city" class="text-red-500">{{ form.errors.city }}</small>
                </div>
                <div class="w-full">
                    <label for="state" class="block font-bold mb-1">State/Province</label>
                    <InputText id="state" v-model.trim="form.state" autofocus
                        :invalid="form.errors.state" fluid />
                    <small v-if="form.errors.state" class="text-red-500">{{ form.errors.state }}</small>
                </div>
            </div>

            <div class="flex gap-4 mt-4">
                <div class="w-full">
                    <label for="postal_code" class="block font-bold mb-1">Postal Code</label>
                    <InputText id="postal_code" v-model.trim="form.postal_code" autofocus
                        :invalid="form.errors.postal_code" fluid />
                    <small v-if="form.errors.postal_code" class="text-red-500">{{ form.errors.postal_code }}</small>
                </div>
                <div class="w-full">
                    <label for="country_id" class="block font-bold mb-1">Country</label>
                    <Select v-model="form.country_id" :options="props.countries" optionLabel="name" optionValue="id"
                        placeholder="Select Country" class="w-full" :invalid="form.errors.country_id" />
                    <small v-if="form.errors.country_id" class="text-red-500">{{ form.errors.country_id }}</small>
                </div>
            </div>



            <div class="flex gap-4 mt-4">
                <div class="w-full">
                    <label for="password" class="block font-bold mb-1">New Password (Leave blank to keep current)</label>
                    <InputText id="password" v-model.trim="form.password" type="password" autofocus
                        :invalid="form.errors.password" fluid />
                    <small v-if="form.errors.password" class="text-red-500">{{ form.errors.password }}</small>
                </div>
                <div class="w-full">
                    <label for="password_confirmation" class="block font-bold mb-1">Confirm New Password</label>
                    <InputText id="password_confirmation" v-model.trim="form.password_confirmation" type="password" autofocus
                        :invalid="form.errors.password_confirmation" fluid />
                    <small v-if="form.errors.password_confirmation" class="text-red-500">{{ form.errors.password_confirmation }}</small>
                </div>
            </div>

            <div class="flex gap-4 mt-4">
                <div class="w-full">
                    <label for="notes" class="block font-bold mb-1">Notes</label>
                    <Textarea v-model="form.notes" rows="5" cols="30" />
                    <small v-if="form.errors.notes" class="text-red-500">{{ form.errors.notes }}</small>
                </div>
            </div>

            <div class="flex justify-end mt-2">
                <Button label="Save" @click="save()" />
            </div>
        </div>
    </AppLayout>
</template> 