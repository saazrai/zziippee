<template>
    <AdminLayout>
        <div class="px-4 py-8 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8 sm:flex sm:items-center sm:justify-between">
                <div class="sm:flex-auto">
                    <h1 class="text-3xl font-semibold text-gray-900 dark:text-white">Users</h1>
                    <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">Manage users, assign roles, and control access permissions</p>
                </div>
                <div class="mt-4 sm:mt-0">
                    <button
                        @click="showCreateModal = true"
                        class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700"
                    >
                        Add User
                    </button>
                </div>
            </div>

            <!-- Filters -->
            <div class="mt-8 rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <!-- Search -->
                    <div>
                        <Label for="search">Search</Label>
                        <Input
                            type="text"
                            id="search"
                            v-model="filters.search"
                            @input="debouncedSearch"
                            placeholder="Search users..."
                            class="mt-1 h-10"
                        />
                    </div>

                    <!-- Role Filter -->
                    <div>
                        <Label for="role">Role</Label>
                        <Select v-model="filters.role" @update:model-value="applyFilters">
                            <SelectTrigger id="role" class="mt-1 text-gray-900 dark:text-gray-100">
                                <SelectValue placeholder="All Roles" />
                            </SelectTrigger>
                            <SelectContent class="bg-white dark:bg-gray-800">
                                <SelectItem value="all" class="text-gray-900 dark:text-gray-100">All Roles</SelectItem>
                                <SelectItem v-for="role in availableRoles" :key="role.id" :value="role.name" class="text-gray-900 dark:text-gray-100">
                                    {{ role.name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                    </div>

                    <!-- Status Filter -->
                    <div>
                        <Label for="status">Status</Label>
                        <Select v-model="filters.status" @update:model-value="applyFilters">
                            <SelectTrigger id="status" class="mt-1 text-gray-900 dark:text-gray-100">
                                <SelectValue placeholder="All Status" />
                            </SelectTrigger>
                            <SelectContent class="bg-white dark:bg-gray-800">
                                <SelectItem value="all" class="text-gray-900 dark:text-gray-100">All Status</SelectItem>
                                <SelectItem value="verified" class="text-gray-900 dark:text-gray-100">Verified</SelectItem>
                                <SelectItem value="unverified" class="text-gray-900 dark:text-gray-100">Unverified</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                </div>

                <!-- Clear Filters -->
                <div v-if="hasActiveFilters" class="mt-4">
                    <button
                        @click="clearFilters"
                        class="text-sm text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300"
                    >
                        Clear all filters
                    </button>
                </div>
            </div>

            <!-- Users Table -->
            <div class="mt-8 overflow-hidden rounded-lg bg-white shadow-sm dark:bg-gray-800">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="border-b border-gray-200 bg-gray-100 dark:border-gray-600 dark:bg-gray-700">
                            <tr>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">User</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Roles</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Status</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Joined</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Last Activity</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                            <tr
                                v-for="user in filteredUsers"
                                :key="user.id"
                                class="cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700"
                                @click="editUser(user)"
                            >
                                <td class="px-3 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 flex-shrink-0">
                                            <img
                                                v-if="user.profile?.avatar_url"
                                                class="h-10 w-10 rounded-full"
                                                :src="user.profile.avatar_url"
                                                :alt="user.name"
                                            />
                                            <div v-else class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-300 dark:bg-gray-700">
                                                <span class="text-sm font-medium text-gray-700 dark:text-gray-200">
                                                    {{ user.name.charAt(0).toUpperCase() }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                {{ user.name }}
                                            </div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ user.email }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-4">
                                    <div class="flex flex-wrap gap-1">
                                        <span
                                            v-for="role in user.roles"
                                            :key="role.id"
                                            class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                            :class="getRoleColor(role.name)"
                                        >
                                            {{ role.name }}
                                        </span>
                                        <span v-if="!user.roles || user.roles.length === 0" class="text-xs text-gray-500 dark:text-gray-400">
                                            No roles
                                        </span>
                                    </div>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap">
                                    <span
                                        :class="[
                                            user.email_verified_at
                                                ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400'
                                                : 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',
                                            'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium capitalize',
                                        ]"
                                    >
                                        {{ user.email_verified_at ? 'Verified' : 'Unverified' }}
                                    </span>
                                </td>
                                <td class="px-3 py-4 text-sm whitespace-nowrap text-gray-900 dark:text-white">
                                    {{ formatDate(user.created_at) }}
                                </td>
                                <td class="px-3 py-4 text-sm whitespace-nowrap text-gray-900 dark:text-white">
                                    {{ user.last_login_at ? formatDate(user.last_login_at) : 'Never' }}
                                </td>
                                <td class="px-3 py-4 text-sm whitespace-nowrap text-gray-500 dark:text-gray-400" @click.stop>
                                    <div class="flex items-center gap-2">
                                        <button
                                            @click="manageRoles(user)"
                                            class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300"
                                        >
                                            Roles
                                        </button>
                                        <button
                                            @click="deleteUser(user)"
                                            class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300"
                                        >
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Empty State -->
                <div v-if="filteredUsers.length === 0" class="py-12 text-center">
                    <div class="mx-auto h-12 w-12 text-gray-400">
                        <Users class="h-12 w-12" />
                    </div>
                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No users found</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">No users match your current filters.</p>
                </div>
            </div>

            <!-- Pagination -->
            <div v-if="filteredUsers.length > 0 && users.links.length > 3" class="mt-6">
                <nav class="flex items-center justify-between">
                    <div class="flex flex-1 justify-between sm:hidden">
                        <button
                            v-if="users.prev_page_url"
                            @click.prevent="$inertia.visit(users.prev_page_url)"
                            class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                        >
                            Previous
                        </button>
                        <span
                            v-else
                            class="relative inline-flex cursor-not-allowed items-center rounded-md border border-gray-300 bg-gray-100 px-4 py-2 text-sm font-medium text-gray-400 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-500"
                        >
                            Previous
                        </span>
                        <button
                            v-if="users.next_page_url"
                            @click.prevent="$inertia.visit(users.next_page_url)"
                            class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                        >
                            Next
                        </button>
                        <span
                            v-else
                            class="relative ml-3 inline-flex cursor-not-allowed items-center rounded-md border border-gray-300 bg-gray-100 px-4 py-2 text-sm font-medium text-gray-400 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-500"
                        >
                            Next
                        </span>
                    </div>
                    <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-gray-700 dark:text-gray-300">
                                Showing {{ users.from }} to {{ users.to }} of {{ users.total }} results
                            </p>
                        </div>
                        <div>
                            <nav class="relative z-0 inline-flex -space-x-px rounded-md shadow-sm">
                                <template v-for="link in users.links" :key="link.label">
                                    <button
                                        v-if="link.url !== null"
                                        @click.prevent="$inertia.visit(link.url)"
                                        :class="[
                                            'relative inline-flex items-center border px-4 py-2 text-sm font-medium',
                                            link.active
                                                ? 'z-10 border-indigo-500 bg-indigo-50 text-indigo-600 dark:border-indigo-400 dark:bg-indigo-900/20 dark:text-indigo-300'
                                                : 'border-gray-300 bg-white text-gray-500 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600',
                                        ]"
                                    >
                                        {{ link.label }}
                                    </button>
                                    <span
                                        v-else
                                        class="relative inline-flex cursor-not-allowed items-center border border-gray-300 bg-gray-100 px-4 py-2 text-sm font-medium text-gray-400 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-500"
                                    >
                                        {{ link.label }}
                                    </span>
                                </template>
                            </nav>
                        </div>
                    </div>
                </nav>
            </div>
        </div>

        <!-- Create User Modal -->
        <div v-if="showCreateModal" class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex min-h-screen items-end justify-center px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="bg-opacity-75 fixed inset-0 bg-gray-500 transition-opacity" @click="showCreateModal = false"></div>
                <div
                    class="inline-block transform overflow-hidden rounded-lg text-left align-bottom shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:align-middle"
                >
                    <form @submit.prevent="createUser">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 dark:bg-gray-800">
                            <div class="sm:flex sm:items-start">
                                <div class="mt-3 w-full text-center sm:mt-0 sm:text-left">
                                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">Create New User</h3>
                                    <div class="mt-4 space-y-4">
                                        <div>
                                            <Label for="name">Name</Label>
                                            <Input v-model="createForm.name" type="text" name="name" id="name" required class="mt-1 h-10" />
                                        </div>
                                        <div>
                                            <Label for="email">Email</Label>
                                            <Input v-model="createForm.email" type="email" name="email" id="email" required class="mt-1 h-10" />
                                        </div>
                                        <div>
                                            <Label for="password">Password</Label>
                                            <Input
                                                v-model="createForm.password"
                                                type="password"
                                                name="password"
                                                id="password"
                                                required
                                                class="mt-1 h-10"
                                            />
                                        </div>
                                        <div>
                                            <Label for="role">Role</Label>
                                            <Select v-model="createForm.role" class="mt-1 text-gray-900 dark:text-gray-100">
                                                <SelectTrigger id="role" class="text-gray-900 dark:text-gray-100">
                                                    <SelectValue placeholder="Select a role" />
                                                </SelectTrigger>
                                                <SelectContent class="bg-white dark:bg-gray-800">
                                                    <SelectItem
                                                        v-for="role in availableRoles"
                                                        :key="role.id"
                                                        :value="role.name"
                                                        class="text-gray-900 dark:text-gray-100"
                                                    >
                                                        {{ role.name }}
                                                    </SelectItem>
                                                </SelectContent>
                                            </Select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 dark:bg-gray-700">
                            <button
                                type="submit"
                                class="inline-flex w-full justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-base font-medium text-white shadow-sm hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm"
                            >
                                Create User
                            </button>
                            <button
                                @click="showCreateModal = false"
                                type="button"
                                class="mt-3 inline-flex w-full justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-base font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm dark:border-gray-500 dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500"
                            >
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { Input } from '@/components/shadcn/ui/input';
import { Label } from '@/components/shadcn/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/shadcn/ui/select';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { router } from '@inertiajs/vue3';
import { debounce } from 'lodash';
import { Users } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const props = defineProps({
    users: Object,
    roles: Array,
    filters: Object,
});

const showCreateModal = ref(false);

const filters = ref({
    search: props.filters?.search || '',
    role: props.filters?.role || 'all',
    status: props.filters?.status || 'all',
});

const hasActiveFilters = computed(() => {
    return filters.value.search || (filters.value.role && filters.value.role !== 'all') || (filters.value.status && filters.value.status !== 'all');
});

const availableRoles = computed(() => {
    return props.roles || [];
});

const filteredUsers = computed(() => {
    let filtered = props.users.data || [];

    if (filters.value.search) {
        const searchTerm = filters.value.search.toLowerCase();
        filtered = filtered.filter((user) => user.name.toLowerCase().includes(searchTerm) || user.email.toLowerCase().includes(searchTerm));
    }

    if (filters.value.role && filters.value.role !== 'all') {
        filtered = filtered.filter((user) => user.roles && user.roles.some((role) => role.name === filters.value.role));
    }

    if (filters.value.status && filters.value.status !== 'all') {
        filtered = filtered.filter((user) => {
            if (filters.value.status === 'verified') {
                return user.email_verified_at;
            } else if (filters.value.status === 'unverified') {
                return !user.email_verified_at;
            }
            return true;
        });
    }

    return filtered;
});

const applyFilters = () => {
    const filterData = Object.fromEntries(
        Object.entries({
            search: filters.value.search,
            role: filters.value.role === 'all' ? '' : filters.value.role,
            status: filters.value.status === 'all' ? '' : filters.value.status,
        }).filter(([, value]) => value !== '' && value !== null && value !== undefined),
    );

    router.get(route('admin.users.index'), filterData, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const debouncedSearch = debounce(applyFilters, 300);

const clearFilters = () => {
    filters.value = {
        search: '',
        role: 'all',
        status: 'all',
    };
    applyFilters();
};

const formatDate = (dateString) => {
    if (!dateString) return 'Never';
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};

const getRoleColor = (roleName) => {
    const darkMode = document.documentElement.classList.contains('dark');
    if (darkMode) {
        const darkColors = {
            'super-admin': 'bg-red-900 text-red-200',
            admin: 'bg-purple-900 text-purple-200',
            moderator: 'bg-blue-900 text-blue-200',
            user: 'bg-gray-700 text-gray-200',
        };
        return darkColors[roleName] || 'bg-gray-700 text-gray-200';
    } else {
        const lightColors = {
            'super-admin': 'bg-red-100 text-red-800',
            admin: 'bg-purple-100 text-purple-800',
            moderator: 'bg-blue-100 text-blue-800',
            user: 'bg-gray-100 text-gray-800',
        };
        return lightColors[roleName] || 'bg-gray-100 text-gray-800';
    }
};

const createUser = () => {
    const form = useForm({
        name: createForm.value.name,
        email: createForm.value.email,
        password: createForm.value.password,
        role: createForm.value.role,
    });

    form.post(route('admin.users.store'), {
        onSuccess: () => {
            showCreateModal.value = false;
            createForm.value.name = '';
            createForm.value.email = '';
            createForm.value.password = '';
            createForm.value.role = '';
        },
    });
};

const editUser = (user) => {
    router.visit(route('admin.users.edit', user.id));
};

const manageRoles = (user) => {
    router.visit(route('admin.user-roles'), {
        data: { search: user.email },
    });
};

const deleteUser = (user) => {
    if (confirm(`Are you sure you want to delete ${user.name}?`)) {
        router.delete(route('admin.users.destroy', user.id));
    }
};

const createForm = ref({
    name: '',
    email: '',
    password: '',
    role: '',
});
</script>
