<template>
    <div class="bg-white shadow-lg rounded-xl p-8">
        <div class="mb-6">
            <h5 class="text-2xl font-semibold">Video Lessons</h5>
        </div>
        <div v-if="!isVideoPlaying" class="flex flex-wrap lg:flex-nowrap">
            <div class="w-full">
                <div v-for="domain in course.domains" :key="domain.id" class="domain-section mb-4">
                    <div class="bg-gray-200 p-4 rounded-t text-xl">
                        {{ domain.name }}
                    </div>
                    <div v-for="lesson in domain.lessons" :key="lesson.id" class="mt-4">
                        <div v-for="video in lesson.videos" :key="video.id" class="note-item border-b border-gray-300 py-2 pl-8">
                            <button @click="playVideo(video.path)" class="text-blue-500">
                                {{video.name}}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div v-else>
            <div class="mb-4">
                <button @click="stopVideo" class="btn">Back to Video List</button>
            </div>
            <video :src="currentVideo" controls autoplay class="w-full h-auto"></video>
            <div class="mt-4 flex justify-between">
                <button @click="playPreviousVideo" :disabled="!previousVideo" class="btn">
                    Previous
                </button>
                <button @click="playNextVideo" :disabled="!nextVideo" class="btn">
                    Next
                </button>
            </div>
        </div>
    </div>
</template>

<script>
import { Link } from '@inertiajs/vue3';
import Layout from '@/layouts/LearnLayout.vue';

export default {
    components: {
        Link,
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
            isVideoPlaying: false,
            currentVideo: null,
            nextVideo: null,
            previousVideo: null,
        };
    },
    methods: {
        playVideo(videoPath) {
            this.isVideoPlaying = true;
            this.currentVideo = videoPath;
            this.nextVideo = this.findNextVideo(videoPath);
            this.previousVideo = this.findPreviousVideo(videoPath);
        },
        stopVideo() {
            this.isVideoPlaying = false;
            this.currentVideo = null;
        },
        playNextVideo() {
            if (this.nextVideo) {
                this.playVideo(this.nextVideo);
            }
        },
        playPreviousVideo() {
            if (this.previousVideo) {
                this.playVideo(this.previousVideo);
            }
        },
        findNextVideo(currentVideoPath) {
            let found = false;
            for (const domain of this.course.domains) {
                for (const lesson of domain.lessons) {
                    for (const video of lesson.videos) {
                        if (found) {
                            return video.path;
                        }
                        if (video.path === currentVideoPath) {
                            found = true;
                        }
                    }
                }
            }
            return null;
        },
        findPreviousVideo(currentVideoPath) {
            let previous = null;
            for (const domain of this.course.domains) {
                for (const lesson of domain.lessons) {
                    for (const video of lesson.videos) {
                        if (video.path === currentVideoPath) {
                            return previous;
                        }
                        previous = video.path;
                    }
                }
            }
            return null;
        }
    }
};
</script>

<style scoped>
.domain-section {
    background-color: #f3f4f6;
    border-radius: 0.375rem;
}

.note-item {
    border-bottom: 1px solid #d1d5db;
}

.btn {
    background-color: #3182ce;
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 0.375rem;
    cursor: pointer;
}

.btn:disabled {
    background-color: #cbd5e0;
    cursor: not-allowed;
}
</style>