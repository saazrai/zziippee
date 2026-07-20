<template>
    <div class="rounded-xl bg-white p-8 shadow-lg">
        <div class="mb-6">
            <h5 class="text-2xl font-semibold">Flash Cards</h5>
        </div>
        <div v-if="showDomains" class="flex flex-wrap lg:flex-nowrap">
            <div class="w-full">
                <div v-for="domain in course.domains" :key="domain.id" class="domain-section mb-4">
                    <div
                        @click="openFlashCards(domain)"
                        @keydown.enter.prevent="openFlashCards(domain)"
                        @keydown.space.prevent="openFlashCards(domain)"
                        role="button"
                        tabindex="0"
                        class="cursor-pointer rounded-t bg-gray-200 p-4 text-xl"
                    >
                        {{ domain.name }}
                    </div>
                </div>
            </div>
        </div>
        <div v-else>
            <FlashCards :flashcards="flashcards"></FlashCards>
            <button @click="showDomainsList" class="btn mt-4">Back</button>
        </div>
    </div>
</template>

<script>
import Layout from '@/layouts/LearnLayout.vue';
import FlashCards from './Show.vue';

export default {
    components: {
        FlashCards,
    },
    layout: Layout,
    props: {
        product: {
            type: Object,
            required: true,
        },
        course: {
            type: Object,
        },
        component: {
            type: Object,
        },
    },
    data() {
        return {
            flashcards: [],
            showDomains: true,
        };
    },
    methods: {
        openFlashCards(domain) {
            this.flashcards = domain.lessons.flatMap((lesson) => lesson.flashcards);
            this.showDomains = false;
        },
        showDomainsList() {
            this.showDomains = true;
        },
    },
};
</script>

<style scoped>
.domain-section {
    border-radius: 0.375rem;
    padding: 1rem;
}

.btn {
    background-color: #3182ce;
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 0.375rem;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    text-align: center;
}

.btn:hover {
    background-color: #2563eb;
}

.btn:disabled {
    background-color: #cbd5e0;
    cursor: not-allowed;
}
</style>
