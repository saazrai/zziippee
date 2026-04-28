<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { computed, ref } from 'vue'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { Button } from '@/components/shadcn/ui/button'
import { Input } from '@/components/shadcn/ui/input'
import { Badge } from '@/components/shadcn/ui/badge'
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/shadcn/ui/select'
import { useTheme } from '@/composables/useTheme'
import {
    Users,
    DollarSign,
    CheckCircle,
    XCircle,
    Clock,
    AlertTriangle,
    Download,
    Eye,
    MoreHorizontal,
    RefreshCw,
    Ban,
} from 'lucide-vue-next'
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/shadcn/ui/dropdown-menu'

interface Enrollment {
    id: number
    user: {
        id: number
        name: string
        email: string
    }
    course: {
        id: number
        name: string
        code: string
    }
    product: {
        id: number
        name: string
    }
    order: {
        id: number
        order_number: string
    }
    status: string
    purchased_at: string
    expires_at: string | null
    created_at: string
}

interface Stats {
    total: number
    active: number
    completed: number
    revoked: number
    expired: number
    expiring_soon: number
}

interface Props {
    enrollments: {
        data: Enrollment[]
        current_page: number
        last_page: number
        from: number
        to: number
        total: number
        prev_page_url: string | null
        next_page_url: string | null
    }
    stats: Stats
    courses: { id: number; name: string; code: string }[]
    filters: {
        search?: string
        status?: string
        course_id?: string
        user_id?: string
        date_from?: string
        date_to?: string
    }
    statusOptions: Record<string, string>
}

const props = defineProps<Props>()

const { isAdminDark } = useTheme()
const isDark = computed(() => isAdminDark.value)

const statusOptions = {
    active: 'Active',
    completed: 'Completed',
    revoked: 'Revoked',
    expired: 'Expired',
    suspended: 'Suspended',
}

// Filter state
const searchQuery = ref(props.filters.search || '')
const statusFilter = ref(props.filters.status || 'all')
const courseFilter = ref(props.filters.course_id || '')
const dateFrom = ref(props.filters.date_from || '')
const dateTo = ref(props.filters.date_to || '')

// Apply filters
const applyFilters = () => {
    const params: Record<string, string | undefined> = {}

    if (searchQuery.value) params.search = searchQuery.value
    if (statusFilter.value && statusFilter.value !== 'all') params.status = statusFilter.value
    if (courseFilter.value) params.course_id = courseFilter.value
    if (dateFrom.value) params.date_from = dateFrom.value
    if (dateTo.value) params.date_to = dateTo.value

    router.get(route('admin.enrollments.index'), params, {
        preserveState: true,
        preserveScroll: true,
    })
}

// Clear filters
const clearFilters = () => {
    searchQuery.value = ''
    statusFilter.value = 'all'
    courseFilter.value = ''
    dateFrom.value = ''
    dateTo.value = ''
    applyFilters()
}

// Export enrollments
const exportEnrollments = () => {
    const params = new URLSearchParams()
    if (searchQuery.value) params.append('search', searchQuery.value)
    if (statusFilter.value && statusFilter.value !== 'all') params.append('status', statusFilter.value)
    if (courseFilter.value) params.append('course_id', courseFilter.value)
    if (dateFrom.value) params.append('date_from', dateFrom.value)
    if (dateTo.value) params.append('date_to', dateTo.value)

    window.open(route('admin.enrollments.export', params.toString()), '_blank')
}

// View enrollment detail
const viewEnrollment = (enrollment: Enrollment) => {
    router.visit(route('admin.enrollments.show', enrollment.id))
}

// Revoke enrollment
const revokeEnrollment = (enrollment: Enrollment) => {
    if (confirm('Are you sure you want to revoke access for this enrollment?')) {
        router.post(route('admin.enrollments.revoke', enrollment.id), {}, {
            preserveState: true,
            onSuccess: () => {
                enrollment.status = 'revoked'
            },
        })
    }
}

// Reactivate enrollment
const reactivateEnrollment = (enrollment: Enrollment) => {
    if (confirm('Are you sure you want to reactivate this enrollment?')) {
        router.post(route('admin.enrollments.reactivate', enrollment.id), {}, {
            preserveState: true,
            onSuccess: () => {
                enrollment.status = 'active'
            },
        })
    }
}

// Mark as expired
const markAsExpired = (enrollment: Enrollment) => {
    if (confirm('Mark this enrollment as expired?')) {
        router.post(route('admin.enrollments.expire', enrollment.id), {}, {
            preserveState: true,
            onSuccess: () => {
                enrollment.status = 'expired'
            },
        })
    }
}

// Pagination
const goToPage = (page: number) => {
    const params = { ...props.filters, page }
    router.get(route('admin.enrollments.index'), params, {
        preserveState: true,
        preserveScroll: true,
    })
}

// Get status badge variant
const getStatusVariant = (status: string) => {
    const variants: Record<string, 'default' | 'secondary' | 'destructive' | 'outline' | 'accent'> = {
        active: 'default',
        completed: 'secondary',
        revoked: 'destructive',
        expired: 'outline',
        suspended: 'accent',
    }
    return variants[status] || 'secondary'
}

// Get status icon
const getStatusIcon = (status: string) => {
    switch (status) {
        case 'active':
            return CheckCircle
        case 'completed':
            return CheckCircle
        case 'revoked':
            return Ban
        case 'expired':
            return Clock
        case 'suspended':
            return AlertTriangle
        default:
            return CheckCircle
    }
}

// Format date
const formatDate = (dateString: string | null) => {
    if (!dateString) return 'N/A'
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    })
}
</script>

<template>
    <Head title="Enrollments" />

    <AdminLayout>
        <div class="container mx-auto px-4 py-8" :class="{ 'dark': isDark }">
            <!-- Header -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
                <div>
                    <h1 class="text-3xl font-bold" :class="isDark ? 'text-white' : 'text-gray-900'">
                        Enrollments
                    </h1>
                    <p :class="isDark ? 'text-gray-300' : 'text-gray-600'">
                        Manage user enrollments and access
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row gap-4 mt-4 md:mt-0">
                    <Button variant="outline" @click="exportEnrollments">
                        <Download class="h-4 w-4 mr-2" />
                        Export
                    </Button>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
                <div :class="isDark ? 'bg-gray-800 text-white' : 'bg-white'" class="rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="p-2 bg-blue-100 rounded-lg">
                            <Users class="h-6 w-6 text-blue-600" />
                        </div>
                        <div class="ml-4">
                            <p :class="isDark ? 'text-gray-300' : 'text-gray-600'" class="text-sm font-medium">Total</p>
                            <p :class="isDark ? 'text-white' : 'text-gray-900'" class="text-2xl font-bold">{{ stats.total }}</p>
                        </div>
                    </div>
                </div>

                <div :class="isDark ? 'bg-gray-800 text-white' : 'bg-white'" class="rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="p-2 bg-green-100 rounded-lg">
                            <CheckCircle class="h-6 w-6 text-green-600" />
                        </div>
                        <div class="ml-4">
                            <p :class="isDark ? 'text-gray-300' : 'text-gray-600'" class="text-sm font-medium">Active</p>
                            <p :class="isDark ? 'text-white' : 'text-gray-900'" class="text-2xl font-bold">{{ stats.active }}</p>
                        </div>
                    </div>
                </div>

                <div :class="isDark ? 'bg-gray-800 text-white' : 'bg-white'" class="rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="p-2 bg-purple-100 rounded-lg">
                            <CheckCircle class="h-6 w-6 text-purple-600" />
                        </div>
                        <div class="ml-4">
                            <p :class="isDark ? 'text-gray-300' : 'text-gray-600'" class="text-sm font-medium">Completed</p>
                            <p :class="isDark ? 'text-white' : 'text-gray-900'" class="text-2xl font-bold">{{ stats.completed }}</p>
                        </div>
                    </div>
                </div>

                <div :class="isDark ? 'bg-gray-800 text-white' : 'bg-white'" class="rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="p-2 bg-red-100 rounded-lg">
                            <XCircle class="h-6 w-6 text-red-600" />
                        </div>
                        <div class="ml-4">
                            <p :class="isDark ? 'text-gray-300' : 'text-gray-600'" class="text-sm font-medium">Revoked</p>
                            <p :class="isDark ? 'text-white' : 'text-gray-900'" class="text-2xl font-bold">{{ stats.revoked }}</p>
                        </div>
                    </div>
                </div>

                <div :class="isDark ? 'bg-gray-800 text-white' : 'bg-white'" class="rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="p-2 bg-gray-100 rounded-lg">
                            <Clock class="h-6 w-6 text-gray-600" />
                        </div>
                        <div class="ml-4">
                            <p :class="isDark ? 'text-gray-300' : 'text-gray-600'" class="text-sm font-medium">Expired</p>
                            <p :class="isDark ? 'text-white' : 'text-gray-900'" class="text-2xl font-bold">{{ stats.expired }}</p>
                        </div>
                    </div>
                </div>

                <div :class="isDark ? 'bg-gray-800 text-orange-400' : 'bg-orange-50'" class="rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="p-2 bg-orange-100 rounded-lg">
                            <AlertTriangle class="h-6 w-6 text-orange-600" />
                        </div>
                        <div class="ml-4">
                            <p :class="isDark ? 'text-gray-300' : 'text-gray-600'" class="text-sm font-medium">Expiring Soon</p>
                            <p :class="isDark ? 'text-white' : 'text-gray-900'" class="text-2xl font-bold">{{ stats.expiring_soon }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div :class="isDark ? 'bg-gray-800' : 'bg-white'" class="rounded-lg shadow-sm p-6 mb-6">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div class="flex-1 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                        <!-- Search -->
                        <div>
                            <Input
                                v-model="searchQuery"
                                placeholder="Search user, course..."
                                class="w-full"
                                :class="isDark ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400' : ''"
                                @input="applyFilters"
                            />
                        </div>

                        <!-- Status Filter -->
                        <div>
                            <Select v-model="statusFilter" @update:model-value="applyFilters">
                                <SelectTrigger :class="isDark ? 'bg-gray-700 border-gray-600 text-white' : ''">
                                    <SelectValue placeholder="All Statuses" />
                                </SelectTrigger>
                                <SelectContent :class="isDark ? 'bg-gray-700 border-gray-600' : ''">
                                    <SelectItem value="all" :class="isDark ? 'text-white hover:bg-gray-600' : ''">
                                        All Statuses
                                    </SelectItem>
                                    <SelectItem
                                        v-for="(label, value) in statusOptions"
                                        :key="value"
                                        :value="value"
                                        :class="isDark ? 'text-white hover:bg-gray-600' : ''"
                                    >
                                        {{ label }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>

                        <!-- Course Filter -->
                        <div>
                            <Select v-model="courseFilter" @update:model-value="applyFilters">
                                <SelectTrigger :class="isDark ? 'bg-gray-700 border-gray-600 text-white' : ''">
                                    <SelectValue placeholder="All Courses" />
                                </SelectTrigger>
                                <SelectContent :class="isDark ? 'bg-gray-700 border-gray-600' : ''">
                                    <SelectItem value="all" :class="isDark ? 'text-white hover:bg-gray-600' : ''">
                                        All Courses
                                    </SelectItem>
                                    <SelectItem
                                        v-for="course in courses"
                                        :key="course.id"
                                        :value="course.id.toString()"
                                        :class="isDark ? 'text-white hover:bg-gray-600' : ''"
                                    >
                                        {{ course.code }} - {{ course.name }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>

                        <!-- Date From -->
                        <div>
                            <Input
                                v-model="dateFrom"
                                type="date"
                                placeholder="From date"
                                :class="isDark ? 'bg-gray-700 border-gray-600 text-white' : ''"
                                @change="applyFilters"
                            />
                        </div>

                        <!-- Date To -->
                        <div>
                            <Input
                                v-model="dateTo"
                                type="date"
                                placeholder="To date"
                                :class="isDark ? 'bg-gray-700 border-gray-600 text-white' : ''"
                                @change="applyFilters"
                            />
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-2">
                        <Button variant="outline" @click="clearFilters">
                            <XCircle class="h-4 w-4 mr-2" />
                            Clear
                        </Button>
                        <Button variant="outline" @click="exportEnrollments">
                            <Download class="h-4 w-4 mr-2" />
                            Export
                        </Button>
                    </div>
                </div>
            </div>

            <!-- Enrollments Table -->
            <div :class="isDark ? 'bg-gray-800' : 'bg-white'" class="rounded-lg shadow-sm">
                <div :class="isDark ? 'border-b border-gray-700' : 'border-b border-gray-200'" class="px-6 py-4">
                    <h3 :class="isDark ? 'text-white' : 'text-gray-900'" class="text-lg font-medium">
                        Recent Enrollments
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table :class="isDark ? 'divide-y divide-gray-700' : 'divide-y divide-gray-200'" class="min-w-full">
                        <thead :class="isDark ? 'bg-gray-700' : 'bg-gray-50'">
                            <tr>
                                <th
                                    :class="isDark ? 'text-gray-300' : 'text-gray-500'"
                                    class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider"
                                >
                                    User
                                </th>
                                <th
                                    :class="isDark ? 'text-gray-300' : 'text-gray-500'"
                                    class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider"
                                >
                                    Course
                                </th>
                                <th
                                    :class="isDark ? 'text-gray-300' : 'text-gray-500'"
                                    class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider"
                                >
                                    Product
                                </th>
                                <th
                                    :class="isDark ? 'text-gray-300' : 'text-gray-500'"
                                    class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider"
                                >
                                    Status
                                </th>
                                <th
                                    :class="isDark ? 'text-gray-300' : 'text-gray-500'"
                                    class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider"
                                >
                                    Purchased
                                </th>
                                <th
                                    :class="isDark ? 'text-gray-300' : 'text-gray-500'"
                                    class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider"
                                >
                                    Expires
                                </th>
                                <th
                                    :class="isDark ? 'text-gray-300' : 'text-gray-500'"
                                    class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider"
                                >
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody :class="isDark ? 'bg-gray-800 divide-y divide-gray-700' : 'bg-white divide-y divide-gray-200'">
                            <tr
                                v-for="enrollment in enrollments.data"
                                :key="enrollment.id"
                                :class="isDark ? 'hover:bg-gray-700' : 'hover:bg-gray-50'"
                                class="transition-colors"
                            >
                                <td class="px-6 py-4">
                                    <div :class="isDark ? 'text-white' : 'text-gray-900'" class="text-sm font-medium">
                                        {{ enrollment.user.name }}
                                    </div>
                                    <div :class="isDark ? 'text-gray-400' : 'text-gray-500'" class="text-sm">
                                        {{ enrollment.user.email }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div :class="isDark ? 'text-white' : 'text-gray-900'" class="text-sm">
                                        {{ enrollment.course.code }}
                                    </div>
                                    <div :class="isDark ? 'text-gray-400' : 'text-gray-500'" class="text-sm">
                                        {{ enrollment.course.name }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div :class="isDark ? 'text-white' : 'text-gray-900'" class="text-sm">
                                        {{ enrollment.product.name }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <Badge :variant="getStatusVariant(enrollment.status)" class="text-xs">
                                        {{ statusOptions[enrollment.status] || enrollment.status }}
                                    </Badge>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm" :class="isDark ? 'text-gray-400' : 'text-gray-500'">
                                    {{ formatDate(enrollment.purchased_at) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm" :class="isDark ? 'text-gray-400' : 'text-gray-500'">
                                    {{ formatDate(enrollment.expires_at) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <DropdownMenu>
                                        <DropdownMenuTrigger asChild>
                                            <Button variant="ghost" size="sm">
                                                <MoreHorizontal class="h-4 w-4" />
                                            </Button>
                                        </DropdownMenuTrigger>
                                        <DropdownMenuContent :class="isDark ? 'bg-gray-700 border-gray-600' : ''" align="end">
                                            <DropdownMenuItem
                                                @click="viewEnrollment(enrollment)"
                                                :class="isDark ? 'text-white hover:bg-gray-600' : ''"
                                            >
                                                <Eye class="h-4 w-4 mr-2" />
                                                View Details
                                            </DropdownMenuItem>
                                            <DropdownMenuItem
                                                @click="revokeEnrollment(enrollment)"
                                                v-if="enrollment.status === 'active'"
                                                :class="isDark ? 'text-white hover:bg-gray-600' : ''"
                                            >
                                                <Ban class="h-4 w-4 mr-2" />
                                                Revoke Access
                                            </DropdownMenuItem>
                                            <DropdownMenuItem
                                                @click="reactivateEnrollment(enrollment)"
                                                v-if="enrollment.status === 'revoked'"
                                                :class="isDark ? 'text-white hover:bg-gray-600' : ''"
                                            >
                                                <RefreshCw class="h-4 w-4 mr-2" />
                                                Reactivate
                                            </DropdownMenuItem>
                                            <DropdownMenuItem
                                                @click="markAsExpired(enrollment)"
                                                v-if="enrollment.status === 'active'"
                                                :class="isDark ? 'text-white hover:bg-gray-600' : ''"
                                            >
                                                <Clock class="h-4 w-4 mr-2" />
                                                Mark Expired
                                            </DropdownMenuItem>
                                        </DropdownMenuContent>
                                    </DropdownMenu>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div :class="isDark ? 'border-t border-gray-700' : 'border-t border-gray-200'" class="px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="text-sm" :class="isDark ? 'text-gray-300' : 'text-gray-700'">
                            Showing {{ enrollments.from }} to {{ enrollments.to }} of {{ enrollments.total }} results
                        </div>
                        <div class="flex gap-2">
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="!enrollments.prev_page_url"
                                @click="goToPage(enrollments.current_page - 1)"
                            >
                                Previous
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="!enrollments.next_page_url"
                                @click="goToPage(enrollments.current_page + 1)"
                            >
                                Next
                            </Button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
