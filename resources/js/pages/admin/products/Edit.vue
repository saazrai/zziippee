<script setup lang="ts">
import { Head, Link, useForm, router } from '@inertiajs/vue3'
import { route } from 'ziggy-js'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useTheme } from '@/composables/useTheme'

interface PriceRow {
    id: number | null
    currency_code: string
    plan: string
    duration: number | null
    price: string
    discount_percent: number
    is_active: boolean
}

interface Product {
    id: number
    name: string
    slug: string
    short_description: string | null
    description: string | null
    course_id: number
    starts_at: string | null
    ends_at: string | null
    duration_days: number | null
    access_type: string | null
    is_active: boolean
    prices: PriceRow[]
    product_types: { id: number; name: string }[]
}

interface Course {
    id: number
    name: string
    code: string
}

interface ProductType {
    id: number
    name: string
    slug: string
}

const props = defineProps<{ product: Product; courses: Course[]; productTypes: ProductType[] }>()

const form = useForm({
    course_id: props.product.course_id,
    name: props.product.name,
    short_description: props.product.short_description ?? '',
    description: props.product.description ?? '',
    starts_at: props.product.starts_at ?? '',
    ends_at: props.product.ends_at ?? '',
    duration_days: props.product.duration_days,
    access_type: props.product.access_type ?? '',
    is_active: props.product.is_active,
    prices: props.product.prices.map(p => ({
        id: p.id,
        currency_code: p.currency_code,
        plan: p.plan,
        duration: p.duration,
        price: String(p.price),
        discount_percent: p.discount_percent,
        is_active: p.is_active,
     })) as PriceRow[],
    product_type_ids: props.product.product_types.map(pt => pt.id),
})

const { isDark } = useTheme()

const addPrice = () => {
    form.prices.push({ id: null, currency_code: 'USD', plan: 'monthly', duration: 3, price: '', discount_percent: 0, is_active: true })
}

const removePrice = (index: number) => {
    form.prices.splice(index, 1)
}

const submit = () => {
    form.put(route('admin.products.update', props.product.slug))
}

const inputClass = (error?: string) => [
    'w-full px-3 py-2 rounded-lg border text-sm transition-colors',
    isDark.value
        ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400 focus:border-blue-500'
        : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400 focus:border-blue-500',
    error ? 'border-red-500' : '',
]

const labelClass = ['block text-sm font-medium mb-1', isDark ? 'text-gray-300' : 'text-gray-700']

const toggleProductType = (productTypeId: number) => {
    if (form.product_type_ids.includes(productTypeId)) {
        form.product_type_ids = form.product_type_ids.filter(id => id !== productTypeId)
    } else {
        form.product_type_ids.push(productTypeId)
    }
}
</script>

<template>
    <AdminLayout>
        <Head :title="`Edit — ${product.name}`" />

        <div class="p-6 max-w-3xl mx-auto space-y-6">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <Link :href="route('admin.products.show', product.slug)" :class="['p-2 rounded-lg', isDark ? 'hover:bg-gray-700 text-gray-400' : 'hover:bg-gray-100 text-gray-500']">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </Link>
                <div>
                    <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">Edit Product</h1>
                    <p :class="['text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">{{ product.name }}</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Details card -->
                <div :class="['rounded-xl p-6 space-y-5', isDark ? 'bg-gray-800 border border-gray-700' : 'bg-white shadow-sm border border-gray-200']">
                    <h2 :class="['font-semibold', isDark ? 'text-white' : 'text-gray-900']">Product Details</h2>

                    <div>
                        <label :class="labelClass">Course <span class="text-red-500">*</span></label>
                        <select v-model="form.course_id" :class="inputClass(form.errors.course_id)">
                            <option value="">Select a course…</option>
                            <option v-for="c in courses" :key="c.id" :value="c.id">{{ c.name }} ({{ c.code }})</option>
                        </select>
                        <p v-if="form.errors.course_id" class="mt-1 text-xs text-red-500">{{ form.errors.course_id }}</p>
                    </div>

                    <div>
                        <label :class="labelClass">Product Name <span class="text-red-500">*</span></label>
                        <input v-model="form.name" type="text" :class="inputClass(form.errors.name)" />
                        <p v-if="form.errors.name" class="mt-1 text-xs text-red-500">{{ form.errors.name }}</p>
                    </div>

                    <div>
                        <label :class="labelClass">Short Description</label>
                        <textarea v-model="form.short_description" rows="2" :class="inputClass()" />
                    </div>

                    <div>
                        <label :class="labelClass">Full Description</label>
                        <textarea v-model="form.description" rows="4" :class="inputClass()" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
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

                    <!-- Access settings -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label :class="labelClass">Access Type</label>
                            <select v-model="form.access_type" :class="inputClass(form.errors.access_type)">
                                <option value="">Not specified</option>
                                <option value="lifetime">Lifetime</option>
                                <option value="subscription">Subscription</option>
                                <option value="limited">Limited</option>
                            </select>
                            <p v-if="form.errors.access_type" class="mt-1 text-xs text-red-500">{{ form.errors.access_type }}</p>
                        </div>
                        <div>
                            <label :class="labelClass">Duration (days)</label>
                            <input
                                v-model.number="form.duration_days"
                                type="number"
                                min="1"
                                placeholder="Leave blank for unlimited"
                                :disabled="form.access_type === 'lifetime'"
                                :class="[...inputClass(form.errors.duration_days), form.access_type === 'lifetime' ? 'opacity-40 cursor-not-allowed' : '']"
                            />
                            <p v-if="form.errors.duration_days" class="mt-1 text-xs text-red-500">{{ form.errors.duration_days }}</p>
                        </div>
                    </div>
                </div>


                  <!-- Product Types card -->
                  <div :class="['rounded-xl p-6 space-y-4', isDark ? 'bg-gray-800 border border-gray-700' : 'bg-white shadow-sm border border-gray-200']">
                      <div class="flex items-center justify-between">
                          <h2 :class="['font-semibold', isDark ? 'text-white' : 'text-gray-900']">Product Types</h2>
                          <p :class="['text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">Select one or more product types</p>
                      </div>

                      <div v-if="!productTypes.length" :class="['text-sm text-center py-4', isDark ? 'text-gray-500' : 'text-gray-400']">
                          No product types available.
                      </div>

                      <div v-else class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                          <button
                              v-for="pt in productTypes"
                              :key="pt.id"
                              type="button"
                              @click="toggleProductType(pt.id)"
                              :class="[
                                  'px-4 py-3 rounded-lg border text-left transition-all',
                                  form.product_type_ids.includes(pt.id)
                                      ? 'bg-blue-600 border-blue-600 text-white'
                                      : (isDark ? 'bg-gray-700 border-gray-600 text-gray-300 hover:bg-gray-600' : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50')
                              ]"
                          >
                              <div :class="['font-medium text-sm', form.product_type_ids.includes(pt.id) ? 'text-white' : '']">{{ pt.name }}</div>
                              <div :class="['text-xs', form.product_type_ids.includes(pt.id) ? 'text-blue-100' : (isDark ? 'text-gray-400' : 'text-gray-500')]">#{{ pt.id }}</div>
                          </button>
                      </div>
                  </div>

                <!-- Pricing card -->
                <div :class="['rounded-xl p-6 space-y-4', isDark ? 'bg-gray-800 border border-gray-700' : 'bg-white shadow-sm border border-gray-200']">
                    <div class="flex items-center justify-between">
                        <h2 :class="['font-semibold', isDark ? 'text-white' : 'text-gray-900']">Pricing Plans</h2>
                        <button type="button" @click="addPrice" :class="['text-xs px-3 py-1.5 rounded-lg font-medium transition-colors', isDark ? 'bg-blue-900/40 text-blue-400 hover:bg-blue-900/60' : 'bg-blue-50 text-blue-600 hover:bg-blue-100']">
                            + Add Plan
                        </button>
                    </div>

                    <p :class="['text-xs', isDark ? 'text-gray-500' : 'text-gray-400']">
                        Removed plans will be deleted. Existing plans are updated by ID.
                    </p>

                    <div v-if="!form.prices.length" :class="['text-sm text-center py-6', isDark ? 'text-gray-500' : 'text-gray-400']">
                        No pricing plans. Product will be free.
                    </div>

                    <div v-for="(price, i) in form.prices" :key="i" :class="['rounded-lg p-4 space-y-3', isDark ? 'bg-gray-700/50 border border-gray-600' : 'bg-gray-50 border border-gray-200']">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span :class="['text-xs font-medium uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-gray-500']">Plan {{ i + 1 }}</span>
                                <span v-if="price.id" :class="['text-xs px-1.5 py-0.5 rounded', isDark ? 'bg-gray-600 text-gray-300' : 'bg-gray-200 text-gray-500']">#{{ price.id }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <label class="flex items-center gap-1.5 text-xs cursor-pointer">
                                    <input v-model="price.is_active" type="checkbox" class="rounded" />
                                    <span :class="isDark ? 'text-gray-300' : 'text-gray-600'">Active</span>
                                </label>
                                <button type="button" @click="removePrice(i)" class="text-red-400 hover:text-red-500 text-xs">Remove</button>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            <div>
                                <label :class="['block text-xs font-medium mb-1', isDark ? 'text-gray-400' : 'text-gray-600']">Plan Type</label>
                                <select v-model="price.plan" :class="inputClass()">
                                    <option value="monthly">Monthly</option>
                                    <option value="annual">Annual</option>
                                    <option value="lifetime">Lifetime</option>
                                </select>
                            </div>
                            <div>
                                <label :class="['block text-xs font-medium mb-1', isDark ? 'text-gray-400' : 'text-gray-600']">Duration (months)</label>
                                <input
                                    v-model.number="price.duration"
                                    type="number"
                                    min="1"
                                    :disabled="price.plan === 'lifetime'"
                                    placeholder="null = ∞"
                                    :class="[...inputClass(), price.plan === 'lifetime' ? 'opacity-40 cursor-not-allowed' : '']"
                                />
                            </div>
                            <div>
                                <label :class="['block text-xs font-medium mb-1', isDark ? 'text-gray-400' : 'text-gray-600']">Price (USD)</label>
                                <input v-model="price.price" type="number" step="0.01" min="0" :class="inputClass()" />
                            </div>
                            <div>
                                <label :class="['block text-xs font-medium mb-1', isDark ? 'text-gray-400' : 'text-gray-600']">Discount %</label>
                                <input v-model.number="price.discount_percent" type="number" min="0" max="100" :class="inputClass()" />
                            </div>
                        </div>
                        <p v-if="price.price && price.discount_percent > 0" :class="['text-xs', isDark ? 'text-green-400' : 'text-green-600']">
                            Final: ${{ (parseFloat(price.price) * (1 - price.discount_percent / 100)).toFixed(2) }}
                        </p>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-between">
                    <button
                        type="button"
                        :class="['px-4 py-2.5 rounded-lg text-sm font-medium transition-colors', isDark ? 'text-red-400 hover:bg-red-900/30' : 'text-red-600 hover:bg-red-50']"
                        @click="() => { if(confirm('Delete this product? This cannot be undone.')) router.delete(route('admin.products.destroy', product.slug)) }"
                    >
                        Delete Product
                    </button>
                    <div class="flex items-center gap-3">
                        <Link :href="route('admin.products.show', product.slug)" :class="['px-5 py-2.5 rounded-lg text-sm font-medium transition-colors', isDark ? 'bg-gray-700 text-gray-300 hover:bg-gray-600' : 'bg-gray-100 text-gray-700 hover:bg-gray-200']">
                            Cancel
                        </Link>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition-colors disabled:opacity-50"
                        >
                            {{ form.processing ? 'Saving…' : 'Save Changes' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
