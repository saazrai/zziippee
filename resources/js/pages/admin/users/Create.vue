<template>
    <AdminLayout pageTitle="Create New User">
        <div class="container mx-auto px-4 py-8">
            <!-- Header -->
            <div class="mb-8">
                <Link
                    :href="route('admin.users.index')"
                    class="mb-4 flex items-center gap-2 text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300"
                >
                    <ChevronLeft class="h-4 w-4" />
                    Back to Users
                </Link>
                <h1 :class="['text-3xl font-bold', isDarkMode ? 'text-white' : 'text-gray-900']">Create New User</h1>
                <p :class="[isDarkMode ? 'text-gray-300' : 'text-gray-600']">Add a new user to the system</p>
            </div>

            <!-- Form -->
            <div :class="['rounded-lg shadow-sm', isDarkMode ? 'bg-gray-800' : 'bg-white']">
                <form @submit.prevent="createUser" class="space-y-6 p-6">
                    <!-- Basic Information -->
                    <div>
                        <h3 :class="['mb-4 text-lg font-semibold', isDarkMode ? 'text-white' : 'text-gray-900']">Basic Information</h3>
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div>
                                <label for="name" :class="['mb-2 block text-sm font-medium', isDarkMode ? 'text-gray-300' : 'text-gray-700']">
                                    Name <span class="text-red-500">*</span>
                                </label>
                                <input
                                    v-model="form.name"
                                    type="text"
                                    id="name"
                                    :class="[
                                        'block w-full rounded-md border px-3 py-2 shadow-sm transition-colors duration-200',
                                        isDarkMode
                                            ? 'border-gray-600 bg-gray-800 text-white placeholder-gray-400 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400'
                                            : 'border-gray-300 bg-white text-gray-900 placeholder-gray-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500',
                                    ]"
                                    required
                                />
                                <p v-if="form.errors.name" class="mt-2 text-sm text-red-600">{{ form.errors.name }}</p>
                            </div>

                            <div>
                                <label for="email" :class="['mb-2 block text-sm font-medium', isDarkMode ? 'text-gray-300' : 'text-gray-700']">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <input
                                    v-model="form.email"
                                    type="email"
                                    id="email"
                                    :class="[
                                        'block w-full rounded-md border px-3 py-2 shadow-sm transition-colors duration-200',
                                        isDarkMode
                                            ? 'border-gray-600 bg-gray-800 text-white placeholder-gray-400 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400'
                                            : 'border-gray-300 bg-white text-gray-900 placeholder-gray-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500',
                                    ]"
                                    required
                                />
                                <p v-if="form.errors.email" class="mt-2 text-sm text-red-600">{{ form.errors.email }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Password -->
                    <div>
                        <h3 :class="['mb-4 text-lg font-semibold', isDarkMode ? 'text-white' : 'text-gray-900']">Password</h3>
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div>
                                <label for="password" :class="['mb-2 block text-sm font-medium', isDarkMode ? 'text-gray-300' : 'text-gray-700']">
                                    Password <span class="text-red-500">*</span>
                                </label>
                                <input
                                    v-model="form.password"
                                    type="password"
                                    id="password"
                                    :class="[
                                        'block w-full rounded-md border px-3 py-2 shadow-sm transition-colors duration-200',
                                        isDarkMode
                                            ? 'border-gray-600 bg-gray-800 text-white placeholder-gray-400 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400'
                                            : 'border-gray-300 bg-white text-gray-900 placeholder-gray-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500',
                                    ]"
                                    required
                                />
                                <p v-if="form.errors.password" class="mt-2 text-sm text-red-600">{{ form.errors.password }}</p>
                            </div>

                            <div>
                                <label
                                    for="password_confirmation"
                                    :class="['mb-2 block text-sm font-medium', isDarkMode ? 'text-gray-300' : 'text-gray-700']"
                                >
                                    Confirm Password <span class="text-red-500">*</span>
                                </label>
                                <input
                                    v-model="form.password_confirmation"
                                    type="password"
                                    id="password_confirmation"
                                    :class="[
                                        'block w-full rounded-md border px-3 py-2 shadow-sm transition-colors duration-200',
                                        isDarkMode
                                            ? 'border-gray-600 bg-gray-800 text-white placeholder-gray-400 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400'
                                            : 'border-gray-300 bg-white text-gray-900 placeholder-gray-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500',
                                    ]"
                                    required
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Status -->
                    <div>
                        <h3 :class="['mb-4 text-lg font-semibold', isDarkMode ? 'text-white' : 'text-gray-900']">Account Status</h3>
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <input
                                    v-model="form.is_active"
                                    type="checkbox"
                                    id="is_active"
                                    :class="[
                                        'h-4 w-4 rounded border-gray-300 text-indigo-600 transition-colors focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2',
                                        isDarkMode ? 'focus:ring-offset-gray-800' : 'focus:ring-offset-white',
                                    ]"
                                />
                                <label for="is_active" :class="['ml-2 block text-sm', isDarkMode ? 'text-gray-300' : 'text-gray-700']">
                                    Account is active
                                </label>
                            </div>

                            <div class="flex items-center">
                                <input
                                    v-model="form.email_verified"
                                    type="checkbox"
                                    id="email_verified"
                                    :class="[
                                        'h-4 w-4 rounded border-gray-300 text-indigo-600 transition-colors focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2',
                                        isDarkMode ? 'focus:ring-offset-gray-800' : 'focus:ring-offset-white',
                                    ]"
                                />
                                <label for="email_verified" :class="['ml-2 block text-sm', isDarkMode ? 'text-gray-300' : 'text-gray-700']">
                                    Mark email as verified
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Roles -->
                    <div>
                        <h3 :class="['mb-4 text-lg font-semibold', isDarkMode ? 'text-white' : 'text-gray-900']">Roles & Permissions</h3>
                        <div class="space-y-3">
                            <div v-for="role in availableRoles" :key="role" class="flex items-center">
                                <input
                                    :id="`role-${role}`"
                                    v-model="form.roles"
                                    :value="role"
                                    type="checkbox"
                                    :class="[
                                        'h-4 w-4 rounded border-gray-300 text-indigo-600 transition-colors focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2',
                                        isDarkMode ? 'focus:ring-offset-gray-800' : 'focus:ring-offset-white',
                                    ]"
                                />
                                <label :for="`role-${role}`" :class="['ml-2 block text-sm', isDarkMode ? 'text-gray-300' : 'text-gray-700']">
                                    {{ role }}
                                </label>
                            </div>
                        </div>
                        <p v-if="form.errors.roles" class="mt-2 text-sm text-red-600">{{ form.errors.roles }}</p>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex items-center justify-end space-x-4 border-t border-gray-200 pt-6 dark:border-gray-700">
                        <Link
                            :href="route('admin.users.index')"
                            :class="[
                                'rounded-md border px-4 py-2 text-sm font-medium',
                                isDarkMode ? 'border-gray-600 text-gray-300 hover:bg-gray-700' : 'border-gray-300 text-gray-700 hover:bg-gray-50',
                            ]"
                        >
                            Cancel
                        </Link>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            :class="[
                                'rounded-md border border-transparent px-4 py-2 text-sm font-medium text-white',
                                form.processing ? 'cursor-not-allowed bg-indigo-400' : 'bg-indigo-600 hover:bg-indigo-700',
                            ]"
                        >
                            {{ form.processing ? 'Creating...' : 'Create User' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ChevronLeft } from 'lucide-vue-next';
import { onMounted, onUnmounted, ref } from 'vue';

defineProps({
    roles: {
        type: Array,
        default: () => [],
    },
});

// Dark mode handling
const isDarkMode = ref(false);

const updateDarkMode = () => {
    isDarkMode.value = localStorage.getItem('adminDarkMode') === 'true';
};

onMounted(() => {
    updateDarkMode();
    window.addEventListener('storage', updateDarkMode);
    window.addEventListener('adminDarkModeChanged', updateDarkMode);
});

onUnmounted(() => {
    window.removeEventListener('storage', updateDarkMode);
    window.removeEventListener('adminDarkModeChanged', updateDarkMode);
});

// Available roles
const availableRoles = ['super-admin', 'admin', 'moderator', 'user'];

// Form setup
const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    is_active: true,
    email_verified: false,
    roles: ['user'], // Default role
});

// Create user
const createUser = () => {
    form.post(route('admin.users.store'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
        },
    });
};
</script>
