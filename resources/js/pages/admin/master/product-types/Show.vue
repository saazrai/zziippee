<script setup lang="ts">
import { computed, ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { ChevronRight, Pencil, Trash2, ArrowLeft, Package } from 'lucide-vue-next';

const props = defineProps<{
    productType: {
        id: number
        name: string
        slug: string
        description?: string
        is_active: boolean
        products_count?: number
        created_at: string
        updated_at: string
      } & Record<string, unknown>
}>();

const showDeleteConfirm = ref(false);

const statusLabel = computed(() => props.productType.is_active ? 'Active' : 'Inactive');

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
     });
};

const destroy = () => {
    if (!confirm(`Delete "${props.productType.name}"?`)) return;

    router.delete(route('admin.master.product-types.destroy', props.productType.id), {
        preserveScroll: true,
     });
};
</script>

<template>
      <AdminLayout>
          <div class="px-4 sm:px-6 lg:px-8 py-8">
              <!-- Breadcrumb -->
              <nav class="flex mb-6" aria-label="Breadcrumb">
                   <ol class="flex items-center space-x-2">
                       <li>
                            <Link
                                :href="route('admin.master.product-types.index')"
                               class="flex items-center text-sm font-medium text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition-colors duration-200"
                             >
                                <ArrowLeft class="h-4 w-4 mr-1 rotate-180" />
                               Product Types
                             </Link>
                       </li>
                       <li>
                            <ChevronRight class="h-4 w-4 text-gray-400" />
                       </li>
                       <li>
                            <span class="text-sm font-medium text-gray-900 dark:text-white">{{ productType.name }}</span>
                       </li>
                   </ol>
               </nav>

               <!-- Header -->
               <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-8">
                   <div class="flex-1">
                       <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                         {{ productType.name }}
                       </h1>
                       <div class="flex items-center gap-3 mt-1">
                           <span class="font-mono text-xs bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded text-gray-600 dark:text-gray-300">
                               {{ productType.slug }}
                           </span>
                           <span
                               :class="[
                                   productType.is_active
                                       ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400'
                                     : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400',
                                   'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium'
                               ]"
                           >
                               <span :class="[productType.is_active ? 'bg-emerald-500' : 'bg-gray-400', 'w-1.5 h-1.5 rounded-full mr-1.5']"></span>
                               {{ statusLabel }}
                           </span>
                       </div>
                   </div>

                   <div class="flex items-center gap-2">
                       <Link
                            :href="route('admin.master.product-types.edit', productType.id)"
                           class="inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-gray-800 text-gray-900 dark:text-white border border-gray-200 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-all duration-200 font-medium text-sm shadow-sm"
                         >
                            <Pencil class="h-4 w-4" />
                           Edit
                       </Link>
                       <button
                            @click="destroy"
                            :disabled="(productType.products_count ?? 0) > 0"
                           class="inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-gray-800 text-red-600 dark:text-red-400 border border-red-200 dark:border-red-900/30 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-all duration-200 font-medium text-sm disabled:opacity-50 disabled:cursor-not-allowed"
                         >
                            <Trash2 class="h-4 w-4" />
                           Delete
                       </button>
                   </div>
               </div>

               <!-- Content -->
               <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
                   <div class="p-6 space-y-6">
                       <!-- Description -->
                       <div v-if="productType.description">
                           <h2 class="text-sm font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                               <span class="w-1.5 h-1.5 bg-indigo-500 rounded-full"></span>
                             Description
                           </h2>
                           <p class="text-gray-700 dark:text-gray-300 text-sm leading-relaxed bg-gray-50/50 dark:bg-gray-900/20 rounded-lg p-4 border border-gray-100 dark:border-gray-700/30">
                               {{ productType.description }}
                           </p>
                       </div>

                       <!-- Products Count -->
                       <div class="flex items-center gap-3 text-sm text-gray-600 dark:text-gray-400">
                           <Package class="h-4 w-4" />
                           <span>{{ productType.products_count ?? 0 }} linked {{ (productType.products_count ?? 0) === 1 ? 'product' : 'products' }}</span>
                       </div>

                       <!-- Metadata -->
                       <div class="pt-4 border-t border-gray-100 dark:border-gray-700/30">
                           <div class="flex items-center gap-6 text-xs text-gray-500 dark:text-gray-400">
                               <span>Created: {{ formatDate(String(productType.created_at)) }}</span>
                               <span>Updated: {{ formatDate(String(productType.updated_at)) }}</span>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
    </AdminLayout>
</template>
