<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { computed } from 'vue'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Button } from '@/components/shadcn/ui/button'
import { Badge } from '@/components/shadcn/ui/badge'
import { useTheme } from '@/composables/useTheme'
import {
    ChevronLeft,
    User,
    Book,
    ShoppingCart,
    CheckCircle,
    XCircle,
    Clock,
    Ban,
    RefreshCw,
    AlertTriangle,
} from 'lucide-vue-next'

interface User {
    id: number
    name: string
    email: string
    created_at: string
}

interface Course {
    id: number
    name: string
    code: string
}

interface Product {
    id: number
    name: string
}

interface ProductPrice {
    id: number
    plan: string
    duration: number | null
    price: string
}

interface Order {
    id: number
    order_number: string
    status: string
    total_amount: string
}

interface Enrollment {
    id: number
    user: User
    course: Course
    product: Product
    productPrice: ProductPrice | null
    order: Order
    status: string
    purchased_at: string
    completed_at: string | null
    revoked_at: string | null
    expires_at: string | null
    created_at: string
    updated_at: string
}

interface Props {
    enrollment: Enrollment
    history: any[]
}

const props = defineProps<Props>()

const { isDark } = useTheme()

const statusOptions: Record<string, string> = {
    active: 'Active',
    completed: 'Completed',
    revoked: 'Revoked',
    expired: 'Expired',
    suspended: 'Suspended',
}

// Update enrollment status
const updateStatus = (status: string) => {
    if (confirm(`Are you sure you want to change the enrollment status to ${status}?`)) {
        router.post(route('admin.enrollments.update-status', props.enrollment.id), { status }, {
            preserveState: true,
            onSuccess: () => {
                 props.enrollment.status = status
              },
          })
     }
}

// Revoke enrollment
const revokeEnrollment = () => {
    if (confirm('Are you sure you want to revoke access for this enrollment?')) {
        router.post(route('admin.enrollments.revoke', props.enrollment.id), {}, {
            preserveState: true,
            onSuccess: () => {
                 props.enrollment.status = 'revoked'
              },
          })
     }
}

// Reactivate enrollment
const reactivateEnrollment = () => {
    if (confirm('Are you sure you want to reactivate this enrollment?')) {
        router.post(route('admin.enrollments.reactivate', props.enrollment.id), {}, {
            preserveState: true,
            onSuccess: () => {
                 props.enrollment.status = 'active'
              },
          })
     }
}

// Mark as expired
const markAsExpired = () => {
    if (confirm('Mark this enrollment as expired?')) {
        router.post(route('admin.enrollments.expire', props.enrollment.id), {}, {
            preserveState: true,
            onSuccess: () => {
                 props.enrollment.status = 'expired'
              },
          })
     }
}

// Mark as completed
const markAsCompleted = () => {
    if (confirm('Mark this enrollment as completed?')) {
        router.post(route('admin.enrollments.update-status', props.enrollment.id), { status: 'completed' }, {
            preserveState: true,
            onSuccess: () => {
                 props.enrollment.status = 'completed'
              },
          })
     }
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
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
     })
}

// Format duration
const formatDuration = (duration: number | null) => {
    if (!duration) return 'Lifetime'
    const days = Math.floor(duration / 30)
    if (days > 0) return `${days} months`
    return `${duration} days`
}
</script>

<template>
    <Head title="Enrollment Details" />

    <AdminLayout>
         <!-- Back Navigation -->
         <div class="mb-6">
             <Link
                 :href="route('admin.enrollments.index')"
                 class="inline-flex items-center text-blue-600 hover:text-blue-800 text-sm font-medium transition-colors"
              >
                <ChevronLeft class="w-4 h-4 mr-1" />
                Back to Enrollments
             </Link>
         </div>

         <!-- Enrollment Header -->
         <div :class="isDark ? 'bg-gray-800' : 'bg-white'" class="rounded-lg shadow-sm p-6 mb-6">
             <div class="flex items-center justify-between">
                 <div>
                     <h1 class="text-2xl font-bold text-gray-900">Enrollment #{{ enrollment.id }}</h1>
                     <p class="text-sm text-gray-600 mt-1">
                        Created on {{ formatDate(enrollment.created_at) }}
                      </p>
                 </div>
                 <div class="flex items-center gap-4">
                     <Badge :variant="getStatusVariant(enrollment.status)" class="text-sm">
                        {{ statusOptions[enrollment.status] || enrollment.status }}
                      </Badge>
                     <div class="flex gap-2">
                          <template v-if="enrollment.status === 'active'">
                              <Button variant="outline" size="sm" @click="revokeEnrollment">
                                  <Ban class="h-4 w-4 mr-2" />
                                Revoke Access
                              </Button>
                              <Button variant="outline" size="sm" @click="markAsCompleted">
                                  <CheckCircle class="h-4 w-4 mr-2" />
                                Mark Completed
                              </Button>
                              <Button variant="outline" size="sm" @click="markAsExpired">
                                  <Clock class="h-4 w-4 mr-2" />
                                Mark Expired
                              </Button>
                          </template>
                          <template v-else-if="enrollment.status === 'revoked'">
                              <Button variant="outline" size="sm" @click="reactivateEnrollment">
                                  <RefreshCw class="h-4 w-4 mr-2" />
                                Reactivate
                              </Button>
                          </template>
                      </div>
                  </div>
              </div>
          </div>

         <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
             <!-- Main Content -->
             <div class="lg:col-span-2 space-y-6">
                  <!-- User Information -->
                  <div :class="isDark ? 'bg-gray-800' : 'bg-white'" class="rounded-lg shadow-sm">
                      <div :class="isDark ? 'border-b border-gray-700' : 'border-b border-gray-200'" class="px-6 py-4">
                          <h3 :class="isDark ? 'text-white' : 'text-gray-900'" class="text-lg font-medium flex items-center gap-2">
                              <User class="w-5 h-5" />
                              User Information
                          </h3>
                      </div>
                      <div class="p-6">
                          <div class="flex items-center gap-3 mb-4">
                              <div :class="isDark ? 'bg-gray-700' : 'bg-gray-200'" class="h-12 w-12 rounded-full flex items-center justify-center">
                                  <span :class="isDark ? 'text-white' : 'text-gray-900'" class="font-semibold text-lg">
                                      {{ enrollment.user.name.charAt(0).toUpperCase() }}
                                  </span>
                              </div>
                              <div>
                                  <div :class="isDark ? 'text-white' : 'text-gray-900'" class="font-medium">
                                      {{ enrollment.user.name }}
                                  </div>
                                  <div :class="isDark ? 'text-gray-400' : 'text-gray-500'" class="text-sm">
                                      {{ enrollment.user.email }}
                                  </div>
                              </div>
                          </div>
                          <div class="space-y-2 text-sm">
                              <div class="flex justify-between">
                                  <span :class="isDark ? 'text-gray-400' : 'text-gray-500'">User since:</span>
                                  <span :class="isDark ? 'text-white' : 'text-gray-900'">
                                      {{ formatDate(enrollment.user.created_at) }}
                                  </span>
                              </div>
                          </div>
                      </div>
                  </div>

                  <!-- Course Information -->
                  <div :class="isDark ? 'bg-gray-800' : 'bg-white'" class="rounded-lg shadow-sm">
                      <div :class="isDark ? 'border-b border-gray-700' : 'border-b border-gray-200'" class="px-6 py-4">
                          <h3 :class="isDark ? 'text-white' : 'text-gray-900'" class="text-lg font-medium flex items-center gap-2">
                              <Book class="w-5 h-5" />
                              Course Information
                          </h3>
                      </div>
                      <div class="p-6">
                          <div class="space-y-3">
                              <div class="flex justify-between">
                                  <span :class="isDark ? 'text-gray-400' : 'text-gray-500'">Course:</span>
                                  <span :class="isDark ? 'text-white' : 'text-gray-900'">{{ enrollment.course.name }}</span>
                              </div>
                              <div class="flex justify-between">
                                  <span :class="isDark ? 'text-gray-400' : 'text-gray-500'">Course Code:</span>
                                  <span :class="isDark ? 'text-white' : 'text-gray-900'">{{ enrollment.course.code }}</span>
                              </div>
                          </div>
                      </div>
                  </div>

                  <!-- Product Information -->
                  <div :class="isDark ? 'bg-gray-800' : 'bg-white'" class="rounded-lg shadow-sm">
                      <div :class="isDark ? 'border-b border-gray-700' : 'border-b border-gray-200'" class="px-6 py-4">
                          <h3 :class="isDark ? 'text-white' : 'text-gray-900'" class="text-lg font-medium flex items-center gap-2">
                              <ShoppingCart class="w-5 h-5" />
                              Product Information
                          </h3>
                      </div>
                      <div class="p-6">
                          <div class="space-y-3">
                              <div class="flex justify-between">
                                  <span :class="isDark ? 'text-gray-400' : 'text-gray-500'">Product:</span>
                                  <span :class="isDark ? 'text-white' : 'text-gray-900'">{{ enrollment.product.name }}</span>
                              </div>
                              <div v-if="enrollment.productPrice" class="flex justify-between">
                                  <span :class="isDark ? 'text-gray-400' : 'text-gray-500'">Plan:</span>
                                  <span :class="isDark ? 'text-white' : 'text-gray-900'">
                                      {{ enrollment.productPrice.plan }}
                                  </span>
                              </div>
                              <div v-if="enrollment.productPrice" class="flex justify-between">
                                  <span :class="isDark ? 'text-gray-400' : 'text-gray-500'">Duration:</span>
                                  <span :class="isDark ? 'text-white' : 'text-gray-900'">
                                      {{ formatDuration(enrollment.productPrice.duration) }}
                                  </span>
                              </div>
                              <div v-if="enrollment.productPrice" class="flex justify-between">
                                  <span :class="isDark ? 'text-gray-400' : 'text-gray-500'">Price:</span>
                                  <span :class="isDark ? 'text-white' : 'text-gray-900'">
                                      {{ enrollment.productPrice.price }}
                                  </span>
                              </div>
                          </div>
                      </div>
                  </div>

                  <!-- Order Information -->
                  <div :class="isDark ? 'bg-gray-800' : 'bg-white'" class="rounded-lg shadow-sm">
                      <div :class="isDark ? 'border-b border-gray-700' : 'border-b border-gray-200'" class="px-6 py-4">
                          <h3 :class="isDark ? 'text-white' : 'text-gray-900'" class="text-lg font-medium flex items-center gap-2">
                              <ShoppingCart class="w-5 h-5" />
                              Order Information
                          </h3>
                      </div>
                      <div class="p-6">
                          <div class="space-y-3">
                              <div class="flex justify-between">
                                  <span :class="isDark ? 'text-gray-400' : 'text-gray-500'">Order Number:</span>
                                  <span :class="isDark ? 'text-white' : 'text-gray-900'">{{ enrollment.order.order_number }}</span>
                              </div>
                              <div class="flex justify-between">
                                  <span :class="isDark ? 'text-gray-400' : 'text-gray-500'">Order Status:</span>
                                  <Badge :variant="getStatusVariant(enrollment.order.status)">
                                      {{ enrollment.order.status }}
                                  </Badge>
                              </div>
                              <div class="flex justify-between">
                                  <span :class="isDark ? 'text-gray-400' : 'text-gray-500'">Total Amount:</span>
                                  <span :class="isDark ? 'text-white' : 'text-gray-900'" class="font-semibold">
                                      {{ enrollment.order.total_amount }}
                                  </span>
                              </div>
                          </div>
                      </div>
                  </div>

                  <!-- Enrollment Timeline -->
                  <div :class="isDark ? 'bg-gray-800' : 'bg-white'" class="rounded-lg shadow-sm">
                      <div :class="isDark ? 'border-b border-gray-700' : 'border-b border-gray-200'" class="px-6 py-4">
                          <h3 :class="isDark ? 'text-white' : 'text-gray-900'" class="text-lg font-medium">
                              Enrollment Timeline
                          </h3>
                      </div>
                      <div class="p-6">
                          <div class="space-y-4">
                              <div class="flex items-start gap-3">
                                  <div class="w-2 h-2 bg-blue-500 rounded-full mt-2"></div>
                                  <div>
                                      <div :class="isDark ? 'text-white' : 'text-gray-900'" class="text-sm font-medium">
                                          Enrollment Created
                                      </div>
                                      <div :class="isDark ? 'text-gray-400' : 'text-gray-500'" class="text-xs">
                                          {{ formatDate(enrollment.created_at) }}
                                      </div>
                                  </div>
                              </div>
                              <div v-if="enrollment.purchased_at" class="flex items-start gap-3">
                                  <div class="w-2 h-2 bg-green-500 rounded-full mt-2"></div>
                                  <div>
                                      <div :class="isDark ? 'text-white' : 'text-gray-900'" class="text-sm font-medium">
                                          Purchase Completed
                                      </div>
                                      <div :class="isDark ? 'text-gray-400' : 'text-gray-500'" class="text-xs">
                                          {{ formatDate(enrollment.purchased_at) }}
                                      </div>
                                  </div>
                              </div>
                              <div v-if="enrollment.completed_at" class="flex items-start gap-3">
                                  <div class="w-2 h-2 bg-purple-500 rounded-full mt-2"></div>
                                  <div>
                                      <div :class="isDark ? 'text-white' : 'text-gray-900'" class="text-sm font-medium">
                                          Marked as Completed
                                      </div>
                                      <div :class="isDark ? 'text-gray-400' : 'text-gray-500'" class="text-xs">
                                          {{ formatDate(enrollment.completed_at) }}
                                      </div>
                                  </div>
                              </div>
                              <div v-if="enrollment.revoked_at" class="flex items-start gap-3">
                                  <div class="w-2 h-2 bg-red-500 rounded-full mt-2"></div>
                                  <div>
                                      <div :class="isDark ? 'text-white' : 'text-gray-900'" class="text-sm font-medium">
                                          Access Revoked
                                      </div>
                                      <div :class="isDark ? 'text-gray-400' : 'text-gray-500'" class="text-xs">
                                          {{ formatDate(enrollment.revoked_at) }}
                                      </div>
                                  </div>
                              </div>
                              <div v-if="enrollment.expires_at" class="flex items-start gap-3">
                                  <div class="w-2 h-2 bg-orange-500 rounded-full mt-2"></div>
                                  <div>
                                      <div :class="isDark ? 'text-white' : 'text-gray-900'" class="text-sm font-medium">
                                          Access Expires
                                      </div>
                                      <div :class="isDark ? 'text-gray-400' : 'text-gray-500'" class="text-xs">
                                          {{ formatDate(enrollment.expires_at) }}
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>

              <!-- Sidebar -->
              <div class="space-y-6">
                  <!-- Access Status -->
                  <div :class="isDark ? 'bg-gray-800' : 'bg-white'" class="rounded-lg shadow-sm">
                      <div :class="isDark ? 'border-b border-gray-700' : 'border-b border-gray-200'" class="px-6 py-4">
                          <h3 :class="isDark ? 'text-white' : 'text-gray-900'" class="text-lg font-medium">
                              Access Status
                          </h3>
                      </div>
                      <div class="p-6">
                          <div class="space-y-4">
                              <div class="flex items-center justify-between">
                                  <span :class="isDark ? 'text-gray-400' : 'text-gray-500'">Current Status:</span>
                                  <Badge :variant="getStatusVariant(enrollment.status)">
                                      {{ statusOptions[enrollment.status] || enrollment.status }}
                                  </Badge>
                              </div>
                              <div v-if="enrollment.expires_at" class="flex items-center justify-between">
                                  <span :class="isDark ? 'text-gray-400' : 'text-gray-500'">Expires:</span>
                                  <span :class="isDark ? 'text-white' : 'text-gray-900'" class="text-sm">
                                      {{ formatDate(enrollment.expires_at) }}
                                  </span>
                              </div>
                              <div v-else class="flex items-center justify-between">
                                  <span :class="isDark ? 'text-gray-400' : 'text-gray-500'">Expires:</span>
                                  <span :class="isDark ? 'text-white' : 'text-gray-900'" class="text-sm">Never</span>
                              </div>
                          </div>
                      </div>
                  </div>

                  <!-- Quick Actions -->
                  <div :class="isDark ? 'bg-gray-800' : 'bg-white'" class="rounded-lg shadow-sm">
                      <div :class="isDark ? 'border-b border-gray-700' : 'border-b border-gray-200'" class="px-6 py-4">
                          <h3 :class="isDark ? 'text-white' : 'text-gray-900'" class="text-lg font-medium">
                              Quick Actions
                          </h3>
                      </div>
                      <div class="p-6 space-y-2">
                          <Button
                              v-if="enrollment.status === 'active'"
                              variant="outline"
                              class="w-full justify-start"
                              @click="revokeEnrollment"
                          >
                              <Ban class="h-4 w-4 mr-2" />
                              Revoke Access
                          </Button>
                          <Button
                              v-if="enrollment.status === 'revoked'"
                              variant="outline"
                              class="w-full justify-start"
                              @click="reactivateEnrollment"
                          >
                              <RefreshCw class="h-4 w-4 mr-2" />
                              Reactivate
                          </Button>
                          <Button
                              v-if="enrollment.status === 'active'"
                              variant="outline"
                              class="w-full justify-start"
                              @click="markAsCompleted"
                          >
                              <CheckCircle class="h-4 w-4 mr-2" />
                              Mark Completed
                          </Button>
                          <Button
                              v-if="enrollment.status === 'active'"
                              variant="outline"
                              class="w-full justify-start"
                              @click="markAsExpired"
                          >
                              <Clock class="h-4 w-4 mr-2" />
                              Mark Expired
                          </Button>
                      </div>
                  </div>
              </div>
          </div>
      </AdminLayout>
</template>
