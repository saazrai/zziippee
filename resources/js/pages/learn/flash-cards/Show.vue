<template>
    <div class="flashcard-container">
        <div v-if="currentIndex >= flashcards.length" class="report-container overflow-x-auto rounded-md bg-white shadow">
            <table class="w-full whitespace-nowrap">
                <thead>
                    <tr class="text-left font-bold">
                        <th class="px-6 pt-6 pb-4">Question</th>
                        <th class="px-6 pt-6 pb-4">Answer</th>
                        <th class="px-6 pt-6 pb-4">Feedback</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(feedback, index) in selectedFeedback" :key="index">
                        <td class="border-t px-6 py-4">{{ flashcards[index].question }}</td>
                        <td class="border-t px-6 py-4">{{ flashcards[index].answer }}</td>
                        <td class="border-t px-6 py-4">
                            <span v-if="feedback === 'Yes'" class="feedback-icon yes-icon">&#10004;</span>
                            <span v-if="feedback === 'No'" class="feedback-icon no-icon">&#10008;</span>
                            <span v-if="feedback === 'Kinda'" class="feedback-icon kinda-icon">&#10067;</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div
            v-else
            class="flashcard"
            :class="{ flipped: isFlipped }"
            @click="flip"
            @keydown.enter.prevent="flip"
            @keydown.space.prevent="flip"
            role="button"
            tabindex="0"
        >
            <div class="flashcard-inner">
                <div class="flashcard-front">
                    <div>{{ card.question }}</div>
                </div>
                <div class="flashcard-back">
                    <div>{{ card.answer }}</div>
                    <div class="footer">
                        <span>Did you get it right?</span>
                        <div class="feedback-buttons">
                            <button
                                v-for="option in feedbackOptions"
                                :key="option"
                                :class="[
                                    'feedback-button',
                                    {
                                        selected: selectedFeedback[currentIndex] === option,
                                        'no-button': selectedFeedback[currentIndex] === 'No' && option === 'No',
                                        'kinda-button': selectedFeedback[currentIndex] === 'Kinda' && option === 'Kinda',
                                        'yes-button': selectedFeedback[currentIndex] === 'Yes' && option === 'Yes',
                                    },
                                ]"
                                @click.stop="recordFeedback(option)"
                            >
                                {{ option }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="currentIndex < flashcards.length" class="controls">
            <button @click="prevCard" :disabled="currentIndex === 0">Previous</button>
            <span>{{ currentIndex + 1 }} of {{ flashcards.length }}</span>
            <button @click="nextCard" :disabled="currentIndex === flashcards.length - 1">Next</button>
        </div>
    </div>
</template>

<script>
import { computed, reactive, ref } from 'vue';

export default {
    props: {
        flashcards: {
            type: Array,
        },
    },
    setup(props) {
        const currentIndex = ref(0);
        const isFlipped = ref(false);
        const feedbackOptions = ['No', 'Kinda', 'Yes'];
        const selectedFeedback = reactive([]);

        const card = computed(() => props.flashcards[currentIndex.value]);

        function flip() {
            isFlipped.value = !isFlipped.value;
        }

        function prevCard() {
            if (currentIndex.value > 0) {
                currentIndex.value--;
                isFlipped.value = false;
            }
        }

        function nextCard() {
            if (currentIndex.value < props.flashcards.length - 1) {
                currentIndex.value++;
                isFlipped.value = false;
            }
        }

        function recordFeedback(feedback) {
            selectedFeedback[currentIndex.value] = feedback;
            if (currentIndex.value < props.flashcards.length - 1) {
                setTimeout(() => {
                    nextCard();
                }, 2000);
            } else {
                setTimeout(() => {
                    currentIndex.value++;
                }, 2000);
            }
        }

        return {
            currentIndex,
            isFlipped,
            feedbackOptions,
            selectedFeedback,
            card,
            flip,
            prevCard,
            nextCard,
            recordFeedback,
        };
    },
};
</script>

<style scoped>
.flashcard-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    padding-top: 20px;
    height: 100vh;
}

.flashcard {
    width: 100%;
    max-width: 600px;
    height: 350px;
    perspective: 1000px;
    cursor: pointer;
    margin-bottom: 20px;
}

.flashcard-inner {
    position: relative;
    width: 100%;
    height: 100%;
    text-align: center;
    transition: transform 0.6s;
    transform-style: preserve-3d;
    transform: rotateY(0deg);
}

.flipped .flashcard-inner {
    transform: rotateY(180deg);
}

.flashcard-front,
.flashcard-back {
    position: absolute;
    width: 100%;
    height: 100%;
    backface-visibility: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    padding: 20px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
}

.flashcard-front {
    background: #ffffff;
}

.flashcard-back {
    background: #f1f1f1;
    transform: rotateY(180deg);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.footer {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-top: 20px;
    width: 100%;
}

.feedback-buttons {
    display: flex;
    width: 100%;
    gap: 10px;
}

.feedback-button {
    flex: 1;
    padding: 10px;
    font-size: 16px;
    cursor: pointer;
    border: 2px solid #ccc;
    background-color: #e0e0e0;
    color: black;
    border-radius: 5px;
    transition: background-color 0.3s;
}

.feedback-button.selected {
    color: white;
}

.no-button.selected {
    background-color: #f44336;
    border-color: #f44336;
}

.kinda-button.selected {
    background-color: #ffeb3b;
    border-color: #ffeb3b;
    color: black;
}

.yes-button.selected {
    background-color: #4caf50;
    border-color: #4caf50;
}

.controls {
    display: flex;
    gap: 20px;
    align-items: center;
}

button {
    padding: 10px 20px;
    font-size: 16px;
    cursor: pointer;
    border: none;
    background-color: #007bff;
    color: white;
    border-radius: 5px;
    transition: background-color 0.3s;
}

button:disabled {
    background-color: #cccccc;
    cursor: not-allowed;
}

span {
    font-size: 18px;
    font-weight: bold;
}

.report-container {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    margin-top: 20px;
    width: 90%;
}

.feedback-icon {
    font-size: 24px;
}

.yes-icon {
    color: #4caf50;
}

.no-icon {
    color: #f44336;
}

.kinda-icon {
    color: #ffeb3b;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th,
td {
    padding: 12px;
    border: 1px solid #dddddd;
}

th {
    background-color: #f2f2f2;
}

tr:nth-child(even) {
    background-color: #f9f9f9;
}
</style>
