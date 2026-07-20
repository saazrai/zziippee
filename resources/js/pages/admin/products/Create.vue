<script setup lang="ts">
import { useTheme } from '@/composables/useTheme';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

interface Course {
    id: number;
    name: string;
    code: string;
}

defineProps<{ courses: Course[] }>();

const { isDark } = useTheme();

const form = useForm({
    course_id: '',
    name: '',
    short_description: '',
    description: '',
    starts_at: '',
    ends_at: '',
    is_active: true,
    prices: [
        { currency_code: 'USD', plan: 'monthly', duration: 3, price: '', discount_percent: 0 },
        { currency_code: 'USD', plan: 'lifetime', duration: null, price: '', discount_percent: 0 },
    ] as Array<{ currency_code: string; plan: string; duration: number | null; price: string; discount_percent: number }>,
});

const addPrice = () => {
    form.prices.push({ currency_code: 'USD', plan: 'monthly', duration: 3, price: '', discount_percent: 0 });
};

const removePrice = (index: number) => {
    form.prices.splice(index, 1);
};

const submit = () => {
    form.post(route('admin.products.store'));
};

const inputClass = (error?: string) => [
    'w-full px-3 py-2 rounded-lg border text-sm transition-colors',
    isDark.value
        ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400 focus:border-blue-500'
        : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400 focus:border-blue-500',
    error ? 'border-red-500' : '',
];

const labelClass = ['block text-sm font-medium mb-1', isDark ? 'text-gray-300' : 'text-gray-700'];
</script>

<template>
    <AdminLayout>
        <Head title="Create Product" />

        <div class="mx-auto max-w-3xl space-y-6 p-6">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <Link
                    :href="route('admin.products.index')"
                    :class="['rounded-lg p-2', isDark ? 'text-gray-400 hover:bg-gray-700' : 'text-gray-500 hover:bg-gray-100']"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </Link>
                <div>
                    <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">Create Product</h1>
                    <p :class="['text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">Add a new certification prep product</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Details card -->
                <div
                    :class="['space-y-5 rounded-xl p-6', isDark ? 'border border-gray-700 bg-gray-800' : 'border border-gray-200 bg-white shadow-sm']"
                >
                    <h2 :class="['font-semibold', isDark ? 'text-white' : 'text-gray-900']">Product Details</h2>

                    <!-- Course -->
                    <div>
                        <label :class="labelClass">Course <span class="text-red-500">*</span></label>
                        <select v-model="form.course_id" :class="inputClass(form.errors.course_id)">
                            <option value="">Select a course…</option>
                            <option v-for="c in courses" :key="c.id" :value="c.id">{{ c.name }} ({{ c.code }})</option>
                        </select>
                        <p v-if="form.errors.course_id" class="mt-1 text-xs text-red-500">{{ form.errors.course_id }}</p>
                    </div>

                    <!-- Name -->
                    <div>
                        <label :class="labelClass">Product Name <span class="text-red-500">*</span></label>
                        <input v-model="form.name" type="text" placeholder="e.g., CISSP Prep Course" :class="inputClass(form.errors.name)" />
                        <p v-if="form.errors.name" class="mt-1 text-xs text-red-500">{{ form.errors.name }}</p>
                    </div>

                    <!-- Short description -->
                    <div>
                        <label :class="labelClass">Short Description</label>
                        <textarea
                            v-model="form.short_description"
                            rows="2"
                            placeholder="One-line summary shown on listings…"
                            :class="inputClass(form.errors.short_description)"
                        />
                        <p v-if="form.errors.short_description" class="mt-1 text-xs text-red-500">{{ form.errors.short_description }}</p>
                    </div>

                    <!-- Description -->
                    <div>
                        <label :class="labelClass">Full Description</label>
                        <textarea
                            v-model="form.description"
                            rows="4"
                            placeholder="Detailed description…"
                            :class="inputClass(form.errors.description)"
                        />
                    </div>

                    <!-- Dates + status -->
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div>
                            <label :class="labelClass">Enrolment Opens</label>
                            <input v-model="form.starts_at" type="date" :class="inputClass()" />
                        </div>
                        <div>
                            <label :class="labelClass">Enrolment Closes</label>
                            <input v-model="form.ends_at" type="date" :class="inputClass()" />
                        </div>
                        <div>
                            <label :class="labelClass">Status</label>
                            <select v-model="form.is_active" :class="inputClass()">
                                <option :value="true">Active</option>
                                <option :value="false">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Pricing card -->
                <div
                    :class="['space-y-4 rounded-xl p-6', isDark ? 'border border-gray-700 bg-gray-800' : 'border border-gray-200 bg-white shadow-sm']"
                >
                    <div class="flex items-center justify-between">
                        <h2 :class="['font-semibold', isDark ? 'text-white' : 'text-gray-900']">Pricing Plans</h2>
                        <button
                            type="button"
                            @click="addPrice"
                            :class="[
                                'rounded-lg px-3 py-1.5 text-xs font-medium transition-colors',
                                isDark ? 'bg-blue-900/40 text-blue-400 hover:bg-blue-900/60' : 'bg-blue-50 text-blue-600 hover:bg-blue-100',
                            ]"
                        >
                            + Add Plan
                        </button>
                    </div>

                    <div v-if="!form.prices.length" :class="['py-6 text-center text-sm', isDark ? 'text-gray-500' : 'text-gray-400']">
                        No pricing plans added. Product will be free.
                    </div>

                    <div
                        v-for="(price, i) in form.prices"
                        :key="i"
                        :class="['space-y-3 rounded-lg p-4', isDark ? 'border border-gray-600 bg-gray-700/50' : 'border border-gray-200 bg-gray-50']"
                    >
                        <div class="flex items-center justify-between">
                            <span :class="['text-xs font-medium tracking-wider uppercase', isDark ? 'text-gray-400' : 'text-gray-500']"
                                >Plan {{ i + 1 }}</span
                            >
                            <button type="button" @click="removePrice(i)" class="text-xs text-red-400 hover:text-red-500">Remove</button>
                        </div>
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                            <div>
                                <label :class="['mb-1 block text-xs font-medium', isDark ? 'text-gray-400' : 'text-gray-600']">Plan Type</label>
                                <select v-model="price.plan" :class="inputClass()">
                                    <option value="monthly">Monthly</option>
                                    <option value="annual">Annual</option>
                                    <option value="lifetime">Lifetime</option>
                                </select>
                            </div>
                            <div>
                                <label :class="['mb-1 block text-xs font-medium', isDark ? 'text-gray-400' : 'text-gray-600']"
                                    >Duration (months)</label
                                >
                                <input
                                    v-model.number="price.duration"
                                    type="number"
                                    min="1"
                                    :disabled="price.plan === 'lifetime'"
                                    placeholder="null = ∞"
                                    :class="[...inputClass(), price.plan === 'lifetime' ? 'cursor-not-allowed opacity-40' : '']"
                                />
                            </div>
                            <div>
                                <label :class="['mb-1 block text-xs font-medium', isDark ? 'text-gray-400' : 'text-gray-600']">Price (USD)</label>
                                <input v-model="price.price" type="number" step="0.01" min="0" placeholder="0.00" :class="inputClass()" />
                            </div>
                            <div>
                                <label :class="['mb-1 block text-xs font-medium', isDark ? 'text-gray-400' : 'text-gray-600']">Discount %</label>
                                <input
                                    v-model.number="price.discount_percent"
                                    type="number"
                                    min="0"
                                    max="100"
                                    placeholder="0"
                                    :class="inputClass()"
                                />
                            </div>
                        </div>
                        <p v-if="price.price && price.discount_percent > 0" :class="['text-xs', isDark ? 'text-green-400' : 'text-green-600']">
                            Final price: ${{ (parseFloat(price.price) * (1 - price.discount_percent / 100)).toFixed(2) }}
                        </p>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-3">
                    <Link
                        :href="route('admin.products.index')"
                        :class="[
                            'rounded-lg px-5 py-2.5 text-sm font-medium transition-colors',
                            isDark ? 'bg-gray-700 text-gray-300 hover:bg-gray-600' : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
                        ]"
                    >
                        Cancel
                    </Link>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700 disabled:opacity-50"
                    >
                        {{ form.processing ? 'Creating…' : 'Create Product' }}
                    </button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
