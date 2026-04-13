<template>
    <SidebarMenu>
        <SidebarMenuItem
            v-for="domain in course.domains"
            :key="domain.id"
            class="mb-2"
        >
            <details class="group" :open="domain.id === selectedDomainId">
                <summary class="px-4 py-2 uppercase text-xs font-semibold text-gray-700 cursor-pointer flex items-center justify-between hover:bg-gray-50 rounded">
                    <span>{{ domain.name }}</span>
                    <svg class="w-4 h-4 ml-2 transition-transform group-open:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </summary>
                <div v-if="domain.lessons?.length" class="pl-2">
                    <SidebarMenuSub>
                        <SidebarMenuItem
                            v-for="lesson in domain.lessons"
                            :key="lesson.id"
                            class="mb-1"
                        >
                            <details class="group" :open="lesson.id === selectedLessonId">
                                <summary class="pl-2 py-1 text-gray-600 font-medium cursor-pointer flex items-center justify-between hover:bg-gray-100 rounded">
                                    <span>{{ lesson.code }}</span>
                                    <svg class="w-4 h-4 ml-2 transition-transform group-open:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </summary>
                                <div v-if="lesson.topics?.length" class="pl-4">
                                    <SidebarMenuSub>
                                        <SidebarMenuItem
                                            v-for="topic in lesson.topics"
                                            :key="topic.id"
                                        >
                                            <Link
                                                :href="route('learn.study-notes.slug', { product: product.slug, topicSlug: topic.slug })"
                                                class="block pr-4 py-1 rounded hover:bg-blue-50 text-blue-700"
                                                preserve-scroll
                                                preserve-state
                                            >
                                                {{ topic.code }}
                                            </Link>
                                        </SidebarMenuItem>
                                    </SidebarMenuSub>
                                </div>
                            </details>
                        </SidebarMenuItem>
                    </SidebarMenuSub>
                </div>
            </details>
        </SidebarMenuItem>
    </SidebarMenu>
</template>

<script setup>
import { Link } from "@inertiajs/vue3";
import SidebarMenu from "@/Components/shadcn/ui/sidebar/SidebarMenu.vue";
import SidebarMenuItem from "@/Components/shadcn/ui/sidebar/SidebarMenuItem.vue";
import SidebarMenuSub from "@/Components/shadcn/ui/sidebar/SidebarMenuSub.vue";

const props = defineProps({
    course: Object,
    product: Object,
    selectedDomainId: Number,
    selectedLessonId: Number,
});
</script>