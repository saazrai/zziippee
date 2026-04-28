<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3'
import { ref, computed } from 'vue'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useTheme } from '@/composables/useTheme'

interface ProductPrice {
    id: number
    plan: string
    currency_code: string
    price: string
    discount_percent: number
    final_price: number
    is_active: boolean
}

interface Product {
    id: number
    name: string
    slug: string
    short_description: string | null
    is_active: boolean
    status: string
    starts_at: string | null
    ends_at: string | null
    sales_count: number
    revenue: string
    enrollments_count: number
    course: { id: number; name: string; code: string; vendor: { name: string } }
    active_prices: ProductPrice[]
}

interface Stats {
    total: number
    active: number
    inactive: number
    revenue: string
}

const props = defineProps<{
    products: {
        data: Product[]
        current_page: number
        last_page: number
        from: number
        to: number
        total: number
        prev_page_url: string | null
        next_page_url: string | null
    }
    stats: Stats
    filters: { search?: string; status?: string }
}>()

const { isAdminDark } = useTheme()
const isDark = computed(() => isAdminDark.value)

const search = ref(props.filters.search ?? '')
const statusFilter = ref(props.filters.status ?? '')

const applyFilters = () => {
    router.get(route('admin.products.index'), {
        search: search.value || undefined,
        status: statusFilter.value || undefined,
    }, { preserveState: true, replace: true })
}

const clearFilters = () => {
    search.value = ''
    statusFilter.value = ''
    applyFilters()
}

const toggleStatus = (product: Product) => {
    router.post(route('admin.products.toggle-status', product.slug), {}, {
        preserveScroll: true,
    })
}

const deleteProduct = (product: Product) => {
    if (!confirm(`Delete "${product.name}"? This cannot be undone.`)) return
    router.delete(route('admin.products.destroy', product.slug), { preserveScroll: true })
}

const lowestPrice = (prices: ProductPrice[]) => {
    if (!prices?.length) return null
    return prices.reduce((a, b) => a.final_price < b.final_price ? a : b)
}

const statusBadge = (product: Product) => {
    if (!product.is_active) return { label: 'Inactive', cls: isDark.value ? 'bg-gray-700 text-gray-400' : 'bg-gray-100 text-gray-600' }
    if (product.status === 'coming_soon') return { label: 'Coming Soon', cls: 'bg-yellow-900/40 text-yellow-400' }
    if (product.status === 'closed') return { label: 'Closed', cls: 'bg-red-900/40 text-red-400' }
    return { label: 'Active', cls: isDark.value ? 'bg-green-900/40 text-green-400' : 'bg-green-100 text-green-700' }
}
</script>

<template>
    <AdminLayout>
        <Head title="Products" />

        <div class="p-6 space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">Products</h1>
                    <p :class="['text-sm mt-1', isDark ? 'text-gray-400' : 'text-gray-500']">Manage certification prep products and pricing</p>
                </div>
                <Link
                    :href="route('admin.products.create')"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition-colors"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    New Product
                </Link>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div :class="['rounded-xl p-5 flex items-center gap-4', isDark ? 'bg-gray-800 border border-gray-700' : 'bg-white shadow-sm border border-gray-200']">
                    <div :class="['w-10 h-10 rounded-lg flex items-center justify-center shrink-0', isDark ? 'bg-blue-900/50' : 'bg-blue-100']">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <div>
                        <p :class="['text-xs font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Total</p>
                        <p :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">{{ stats.total }}</p>
                    </div>
                </div>
                <div :class="['rounded-xl p-5 flex items-center gap-4', isDark ? 'bg-gray-800 border border-gray-700' : 'bg-white shadow-sm border border-gray-200']">
                    <div :class="['w-10 h-10 rounded-lg flex items-center justify-center shrink-0', isDark ? 'bg-green-900/50' : 'bg-green-100']">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p :class="['text-xs font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Active</p>
                        <p :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">{{ stats.active }}</p>
                    </div>
                </div>
                <div :class="['rounded-xl p-5 flex items-center gap-4', isDark ? 'bg-gray-800 border border-gray-700' : 'bg-white shadow-sm border border-gray-200']">
                    <div :class="['w-10 h-10 rounded-lg flex items-center justify-center shrink-0', isDark ? 'bg-gray-700' : 'bg-gray-100']">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p :class="['text-xs font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Inactive</p>
                        <p :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">{{ stats.inactive }}</p>
                    </div>
                </div>
                <div :class="['rounded-xl p-5 flex items-center gap-4', isDark ? 'bg-gray-800 border border-gray-700' : 'bg-white shadow-sm border border-gray-200']">
                    <div :class="['w-10 h-10 rounded-lg flex items-center justify-center shrink-0', isDark ? 'bg-purple-900/50' : 'bg-purple-100']">
                        <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p :class="['text-xs font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Revenue</p>
                        <p :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">${{ stats.revenue }}</p>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div :class="['rounded-xl p-4', isDark ? 'bg-gray-800 border border-gray-700' : 'bg-white shadow-sm border border-gray-200']">
                <div class="flex flex-col sm:flex-row gap-3">
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search by product or course name…"
                        :class="['flex-1 px-3 py-2 rounded-lg border text-sm', isDark ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400' : 'bg-white border-gray-300 text-gray-900 placeholder-gray-400']"
                        @keydown.enter="applyFilters"
                    />
                    <select
                        v-model="statusFilter"
                        :class="['px-3 py-2 rounded-lg border text-sm', isDark ? 'bg-gray-700 border-gray-600 text-white' : 'bg-white border-gray-300 text-gray-900']"
                    >
                        <option value="">All Statuses</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                    <button @click="applyFilters" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition-colors">
                        Filter
                    </button>
                    <button v-if="filters.search || filters.status" @click="clearFilters" :class="['px-4 py-2 rounded-lg text-sm font-medium transition-colors', isDark ? 'bg-gray-700 text-gray-300 hover:bg-gray-600' : 'bg-gray-100 text-gray-600 hover:bg-gray-200']">
                        Clear
                    </button>
                </div>
            </div>

            <!-- Table -->
            <div :class="['rounded-xl overflow-hidden', isDark ? 'bg-gray-800 border border-gray-700' : 'bg-white shadow-sm border border-gray-200']">
                <!-- Empty state -->
                <div v-if="!products.data.length" class="flex flex-col items-center justify-center py-16 text-center">
                    <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    <p :class="['font-medium', isDark ? 'text-gray-300' : 'text-gray-700']">No products found</p>
                    <p :class="['text-sm mt-1', isDark ? 'text-gray-500' : 'text-gray-400']">Create your first product or adjust your filters</p>
                </div>

                <table v-else class="w-full text-sm">
                    <thead>
                        <tr :class="['border-b text-xs uppercase tracking-wider', isDark ? 'border-gray-700 text-gray-400' : 'border-gray-200 text-gray-500']">
                            <th class="px-6 py-3 text-left font-medium">Product</th>
                            <th class="px-6 py-3 text-left font-medium">Course</th>
                            <th class="px-6 py-3 text-left font-medium">Pricing</th>
                            <th class="px-6 py-3 text-left font-medium">Status</th>
                            <th class="px-6 py-3 text-left font-medium">Enrollments</th>
                            <th class="px-6 py-3 text-right font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="product in products.data"
                            :key="product.id"
                            :class="['border-b transition-colors', isDark ? 'border-gray-700 hover:bg-gray-750' : 'border-gray-100 hover:bg-gray-50']"
                        >
                            <!-- Product -->
                            <td class="px-6 py-4">
                                <div :class="['font-medium', isDark ? 'text-white' : 'text-gray-900']">{{ product.name }}</div>
                                <div v-if="product.short_description" :class="['text-xs mt-0.5 line-clamp-1', isDark ? 'text-gray-400' : 'text-gray-500']">
                                    {{ product.short_description }}
                                </div>
                            </td>

                            <!-- Course -->
                            <td class="px-6 py-4">
                                <div :class="['font-medium', isDark ? 'text-gray-200' : 'text-gray-700']">{{ product.course?.code }}</div>
                                <div :class="['text-xs', isDark ? 'text-gray-500' : 'text-gray-400']">{{ product.course?.vendor?.name }}</div>
                            </td>

                            <!-- Pricing -->
                            <td class="px-6 py-4">
                                <template v-if="lowestPrice(product.active_prices)">
                                    <div :class="['font-semibold', isDark ? 'text-white' : 'text-gray-900']">
                                        from ${{ lowestPrice(product.active_prices)!.final_price }}
                                    </div>
                                    <div :class="['text-xs', isDark ? 'text-gray-500' : 'text-gray-400']">
                                        {{ product.active_prices.length }} plan{{ product.active_prices.length !== 1 ? 's' : '' }}
                                    </div>
                                </template>
                                <span v-else :class="['text-xs', isDark ? 'text-gray-500' : 'text-gray-400']">No prices</span>
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4">
                                <span :class="['px-2.5 py-1 rounded-full text-xs font-medium', statusBadge(product).cls]">
                                    {{ statusBadge(product).label }}
                                </span>
                            </td>

                            <!-- Enrollments -->
                            <td class="px-6 py-4">
                                <span :class="['font-medium', isDark ? 'text-gray-200' : 'text-gray-700']">{{ product.enrollments_count }}</span>
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <Link
                                        :href="route('admin.products.show', product.slug)"
                                        :class="['px-3 py-1.5 rounded-lg text-xs font-medium transition-colors', isDark ? 'text-gray-300 hover:text-white hover:bg-gray-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100']"
                                    >
                                        View
                                    </Link>
                                    <Link
                                        :href="route('admin.products.edit', product.slug)"
                                        :class="['px-3 py-1.5 rounded-lg text-xs font-medium transition-colors', isDark ? 'bg-blue-900/40 text-blue-400 hover:bg-blue-900/60' : 'bg-blue-50 text-blue-600 hover:bg-blue-100']"
                                    >
                                        Edit
                                    </Link>
                                    <button
                                        @click="toggleStatus(product)"
                                        :class="['px-3 py-1.5 rounded-lg text-xs font-medium transition-colors', product.is_active
                                            ? (isDark ? 'bg-yellow-900/40 text-yellow-400 hover:bg-yellow-900/60' : 'bg-yellow-50 text-yellow-600 hover:bg-yellow-100')
                                            : (isDark ? 'bg-green-900/40 text-green-400 hover:bg-green-900/60' : 'bg-green-50 text-green-600 hover:bg-green-100')]"
                                    >
                                        {{ product.is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                    <button
                                        @click="deleteProduct(product)"
                                        :class="['px-3 py-1.5 rounded-lg text-xs font-medium transition-colors', isDark ? 'bg-red-900/40 text-red-400 hover:bg-red-900/60' : 'bg-red-50 text-red-600 hover:bg-red-100']"
                                    >
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Pagination -->
                <div v-if="products.last_page > 1" :class="['px-6 py-4 flex items-center justify-between border-t', isDark ? 'border-gray-700' : 'border-gray-200']">
                    <p :class="['text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">
                        Showing {{ products.from }}–{{ products.to }} of {{ products.total }}
                    </p>
                    <div class="flex gap-2">
                        <Link
                            v-if="products.prev_page_url"
                            :href="products.prev_page_url"
                            :class="['px-3 py-1.5 rounded-lg text-xs font-medium', isDark ? 'bg-gray-700 text-gray-300 hover:bg-gray-600' : 'bg-gray-100 text-gray-600 hover:bg-gray-200']"
                        >Previous</Link>
                        <Link
                            v-if="products.next_page_url"
                            :href="products.next_page_url"
                            :class="['px-3 py-1.5 rounded-lg text-xs font-medium', isDark ? 'bg-gray-700 text-gray-300 hover:bg-gray-600' : 'bg-gray-100 text-gray-600 hover:bg-gray-200']"
                        >Next</Link>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped>
.line-clamp-1 {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
