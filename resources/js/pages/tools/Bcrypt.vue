<script setup lang="ts">
import { ref, computed } from 'vue';
import { route } from 'ziggy-js';
import AppLayout from '@/layouts/AppLayout.vue';
import { useFlash } from '@/composables/useFlash';
import { generateBcryptHash, verifyBcryptHash } from '@/services/toolService';

defineOptions({ layout: AppLayout });

const { success, error } = useFlash();

// ── Generate state ──────────────────────────────────────────────────
const generateText   = ref('');
const generateCost   = ref(12);
const generatedHash = ref('');
const generateLoading = ref(false);
const generateError  = ref('');

// ── Verify state ────────────────────────────────────────────────────
const verifyHash     = ref('');
const verifyText     = ref('');
const verifyResult   = ref<{ match: boolean; hash?: string; hash_masked?: string } | null>(null);
const verifyLoading = ref(false);
const verifyError    = ref('');

// ── Cost factor ─────────────────────────────────────────────────────
const COST_MIN = 4;
const COST_MAX = 15;

const costDescription = computed(() => {
    const map: Record<number, string> = {
         4:   'Extremely fast — development only',
         6:   'Very fast — not recommended',
         8:   'Fast — minimum security',
         10: 'Moderate security',
         11: 'Good security',
         12: 'High security — suitable for production',
         13: 'Very high security',
         14: 'Maximum security — very slow',
         15: 'Extreme security — extremely slow',
    };
    return map[generateCost.value] ?? `2^${generateCost.value} iterations`;
});

// Percentage for the green slider fill
const sliderPercent = computed(() =>
     ((generateCost.value - COST_MIN) / (COST_MAX - COST_MIN)) * 100
);

const decreaseCost = () => { if (generateCost.value > COST_MIN) generateCost.value--; };
const increaseCost = () => { if (generateCost.value < COST_MAX) generateCost.value++; };

// ── Generate hash ───────────────────────────────────────────────────
const performGenerate = async () => {
    generateError.value = '';
    generateLoading.value = true;
    generatedHash.value = '';

    try {
        const data = await generateBcryptHash(generateText.value, generateCost.value);
        generatedHash.value = data.hash;
        success('Hash generated!');
    } catch {
        generateError.value = 'Network error — please try again.';
    } finally {
        generateLoading.value = false;
    }
};

// ── Verify hash ─────────────────────────────────────────────────────
const performVerify = async () => {
    verifyError.value = '';
    verifyLoading.value = true;
    verifyResult.value = null;

    try {
        const data = await verifyBcryptHash(verifyText.value, verifyHash.value);
        verifyResult.value = data;
        data.match ? success('Password matches the hash!') : error('Password does not match.');
    } catch {
        verifyError.value = 'Network error — please try again.';
    } finally {
        verifyLoading.value = false;
    }
};

const copyToClipboard = async (text: string) => {
    try {
        await navigator.clipboard.writeText(text);
        success('Copied to clipboard!');
    } catch {
        error('Failed to copy');
    }
};

// ── Hash anatomy parser ─────────────────────────────────────────────
// Bcrypt format: $2y$12$<22-char salt><31-char hash>
const parsedHash = computed(() => {
    const hash = verifyHash.value;
    if (!hash || !hash.startsWith('$2')) return null;

    const parts = hash.split('$');
    if (parts.length !== 4) return null;

    const version = parts[1];
    const cost = parseInt(parts[2], 10);
    const salt = parts[3].slice(0, 22);
    const hashPart = parts[3].slice(22);

    return { version, cost, salt, hashPart };
});

// Mask hash for display (show first 4 chars of salt + ellipsis + last 4 chars of hash)
const maskedHash = computed(() => {
    const hash = verifyHash.value;
    if (!hash || !hash.startsWith('$2')) return '';
    return `${hash.slice(0, 10)}…${hash.slice(-4)}`;
});

// ── Template ─────────────────────────────────────────────────────────
</script>

<template>
    <AppLayout>
        <div class="space-y-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">BCrypt Tools</h1>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    Generate and verify BCrypt password hashes
                </p>
            </div>

            <!-- Generate Hash Section -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Generate Hash</h2>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Password</label>
                        <input
                            v-model="generateText"
                            type="password"
                            class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Enter password to hash"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Cost Factor: {{ generateCost }}
                            <span class="text-xs text-gray-500 dark:text-gray-400 ml-2">{{ costDescription }}</span>
                        </label>
                        <div class="flex items-center gap-3">
                            <button
                                @click="decreaseCost"
                                class="px-3 py-2 rounded-lg bg-gray-100 dark:bg-gray-700 dark:text-white hover:bg-gray-200 dark:hover:bg-gray-600 transition"
                            >
                                -
                            </button>
                            <div class="flex-1 h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                                <div
                                    class="h-full bg-green-500 transition-all"
                                    :style="{ width: `${sliderPercent}%` }"
                                ></div>
                            </div>
                            <button
                                @click="increaseCost"
                                class="px-3 py-2 rounded-lg bg-gray-100 dark:bg-gray-700 dark:text-white hover:bg-gray-200 dark:hover:bg-gray-600 transition"
                            >
                                +
                            </button>
                        </div>
                    </div>

                    <button
                        @click="performGenerate"
                        :disabled="generateLoading || !generateText"
                        class="w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 disabled:bg-gray-300 disabled:cursor-not-allowed text-white font-semibold rounded-xl transition"
                    >
                        {{ generateLoading ? 'Generating...' : 'Generate Hash' }}
                    </button>

                    <div v-if="generatedHash" class="mt-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Generated Hash</label>
                        <div class="flex gap-2">
                            <input
                                readonly
                                :value="generatedHash"
                                class="flex-1 rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2 text-sm font-mono"
                            />
                            <button
                                @click="copyToClipboard(generatedHash)"
                                class="px-4 py-2 bg-gray-100 dark:bg-gray-700 dark:text-white rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition"
                            >
                                Copy
                            </button>
                        </div>
                    </div>

                    <div v-if="generateError" class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800 dark:border-red-900/40 dark:bg-red-950/30 dark:text-red-200">
                        {{ generateError }}
                    </div>
                </div>
            </div>

            <!-- Verify Hash Section -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Verify Hash</h2>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Hash</label>
                        <input
                            v-model="verifyHash"
                            type="text"
                            class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent font-mono text-sm"
                            placeholder="$2y$12$..."
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Password to Verify</label>
                        <input
                            v-model="verifyText"
                            type="password"
                            class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Enter password to verify"
                        />
                    </div>

                    <button
                        @click="performVerify"
                        :disabled="verifyLoading || !verifyHash || !verifyText"
                        class="w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 disabled:bg-gray-300 disabled:cursor-not-allowed text-white font-semibold rounded-xl transition"
                    >
                        {{ verifyLoading ? 'Verifying...' : 'Verify Hash' }}
                    </button>

                    <div v-if="verifyResult" class="mt-4 rounded-xl border p-4">
                        <div class="flex items-center gap-3">
                            <span
                                :class="verifyResult.match
                                    ? 'text-green-600 dark:text-green-400 font-semibold'
                                    : 'text-red-600 dark:text-red-400 font-semibold'"
                            >
                                {{ verifyResult.match ? '✓ Match' : '✗ No Match' }}
                            </span>
                            <span class="text-sm text-gray-500 dark:text-gray-400">
                                Hash: {{ maskedHash }}
                            </span>
                        </div>
                    </div>

                    <div v-if="verifyError" class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800 dark:border-red-900/40 dark:bg-red-950/30 dark:text-red-200">
                        {{ verifyError }}
                    </div>

                    <div v-if="parsedHash" class="mt-4 text-sm text-gray-600 dark:text-gray-400">
                        <h3 class="font-medium text-gray-900 dark:text-white mb-2">Hash Anatomy:</h3>
                        <div class="grid grid-cols-2 gap-2">
                            <div>Version: <span class="font-mono">{{ parsedHash.version }}</span></div>
                            <div>Cost: <span class="font-mono">{{ parsedHash.cost }}</span></div>
                            <div>Salt: <span class="font-mono">{{ parsedHash.salt }}</span></div>
                            <div>Hash: <span class="font-mono">{{ parsedHash.hashPart }}</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
