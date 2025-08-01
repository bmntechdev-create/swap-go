<script setup>
import { useForm } from '@inertiajs/vue3';
import InputText from 'primevue/inputtext';
import Password from 'primevue/password';
import Button from 'primevue/button';
import Checkbox from 'primevue/checkbox';
import Card from 'primevue/card';
import { useToast } from 'primevue/usetoast';

const toast = useToast();

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('customer:login.store'), {
        onError: (errors) => {
            toast.add({
                severity: 'error',
                summary: 'Login Failed',
                detail: 'Invalid credentials. Please try again.',
                life: 3000,
            });
        },
    });
};
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    Customer Login
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    Sign in to your customer account
                </p>
            </div>

            <Card class="shadow-xl">
                <template #content>
                    <form @submit.prevent="submit" class="space-y-6">
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                Email Address
                            </label>
                            <InputText
                                id="email"
                                v-model="form.email"
                                type="email"
                                class="w-full"
                                :class="{ 'p-invalid': form.errors.email }"
                                placeholder="Enter your email"
                                required
                                autocomplete="email"
                            />
                            <small v-if="form.errors.email" class="p-error">{{ form.errors.email }}</small>
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                Password
                            </label>
                            <Password
                                id="password"
                                v-model="form.password"
                                class="w-full"
                                :class="{ 'p-invalid': form.errors.password }"
                                placeholder="Enter your password"
                                :feedback="false"
                                toggle-mask
                                required
                                autocomplete="current-password"
                            />
                            <small v-if="form.errors.password" class="p-error">{{ form.errors.password }}</small>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <Checkbox
                                    id="remember"
                                    v-model="form.remember"
                                    :binary="true"
                                    class="mr-2"
                                />
                                <label for="remember" class="text-sm text-gray-700">
                                    Remember me
                                </label>
                            </div>
                        </div>

                        <div>
                            <Button
                                type="submit"
                                label="Sign In"
                                icon="pi pi-sign-in"
                                class="w-full p-button-primary"
                                :loading="form.processing"
                                size="large"
                            />
                        </div>

                        <div class="text-center">
                            <p class="text-sm text-gray-600">
                                Don't have an account?
                                <a href="#" class="font-medium text-indigo-600 hover:text-indigo-500">
                                    Contact administrator
                                </a>
                            </p>
                        </div>
                    </form>
                </template>
            </Card>

            <div class="text-center">
                <p class="text-xs text-gray-500">
                    <a href="/admin/login" class="text-indigo-600 hover:text-indigo-500">
                        Admin Login
                    </a>
                </p>
            </div>
        </div>
    </div>
</template>

<style scoped>
.p-card {
    border-radius: 1rem;
}

.p-card .p-card-content {
    padding: 2rem;
}
</style> 