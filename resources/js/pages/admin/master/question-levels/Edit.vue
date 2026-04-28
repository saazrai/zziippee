<template>
    <AdminLayout>
        <div class="max-w-3xl px-4 sm:px-6 lg:px-8 py-8">
            <h1 class="text-3xl font-semibold text-gray-900 dark:text-white">Edit Question Level</h1>
            <form class="mt-8 space-y-4" @submit.prevent="submit">
                <div>
                    <Label for="code">Code</Label>
                    <Input id="code" v-model="form.code" required class="mt-1" />
                </div>
                <div>
                    <Label for="name">Name</Label>
                    <Input id="name" v-model="form.name" required class="mt-1" />
                </div>
                <div>
                    <Label for="level">Level (1-6)</Label>
                    <Input id="level" v-model.number="form.level" type="number" min="1" max="6" required class="mt-1" />
                </div>
                <div>
                    <Label for="sort_order">Sort Order</Label>
                    <Input id="sort_order" v-model.number="form.sort_order" type="number" min="0" class="mt-1" />
                </div>
                <div>
                    <Label for="description">Description</Label>
                    <Textarea id="description" v-model="form.description" class="mt-1" />
                </div>
                <div class="flex items-center gap-3">
                    <input id="is_active" v-model="form.is_active" type="checkbox" />
                    <Label for="is_active">Active</Label>
                </div>
                <div class="flex gap-3">
                    <Button type="submit">Save Changes</Button>
                    <Button type="button" variant="outline" @click="router.visit(route('admin.master.question-levels.index'))">
                        Cancel
                    </Button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Button } from '@/components/shadcn/ui/button';
import { Input } from '@/components/shadcn/ui/input';
import { Label } from '@/components/shadcn/ui/label';
import { Textarea } from '@/components/shadcn/ui/textarea';

const props = defineProps<{
    level: {
        id: number;
        code: string;
        name: string;
        level: number;
        sort_order: number;
        description: string | null;
        is_active: boolean;
    };
}>();

const form = ref({
    code: props.level.code,
    name: props.level.name,
    level: props.level.level,
    sort_order: props.level.sort_order ?? 0,
    description: props.level.description ?? '',
    is_active: props.level.is_active,
});

const submit = () => {
    router.put(route('admin.master.question-levels.update', props.level.id), form.value);
};
</script>
