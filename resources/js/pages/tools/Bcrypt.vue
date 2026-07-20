<script setup lang="ts">
import { useFlash } from '@/composables/useFlash';
import AppLayout from '@/layouts/AppLayout.vue';
import { generateBcryptHash, verifyBcryptHash } from '@/services/toolService';
import { computed, ref } from 'vue';

defineOptions({ layout: AppLayout });

const { success, error } = useFlash();

// ── Generate state ──────────────────────────────────────────────────
const generateText = ref('');
const generateCost = ref(12);
const generatedHash = ref('');
const generateLoading = ref(false);
const generateError = ref('');

// ── Verify state ────────────────────────────────────────────────────
const verifyHash = ref('');
const verifyText = ref('');
const verifyResult = ref<{ match: boolean; hash?: string; hash_masked?: string } | null>(null);
const verifyLoading = ref(false);
const verifyError = ref('');

// ── Cost factor ─────────────────────────────────────────────────────
const COST_MIN = 4;
const COST_MAX = 15;

const costDescription = computed(() => {
    const map: Record<number, string> = {
        4: 'Extremely fast — development only',
        6: 'Very fast — not recommended',
        8: 'Fast — minimum security',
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
const sliderPercent = computed(() => ((generateCost.value - COST_MIN) / (COST_MAX - COST_MIN)) * 100);

const decreaseCost = () => {
    if (generateCost.value > COST_MIN) generateCost.value--;
};
const increaseCost = () => {
    if (generateCost.value < COST_MAX) generateCost.value++;
};

// ── Copy button state ───────────────────────────────────────────────
const copied = ref(false);

const copyToClipboard = async (text: string) => {
    try {
        await navigator.clipboard.writeText(text);
        copied.value = true;
        success('Copied to clipboard!');
        setTimeout(() => {
            copied.value = false;
        }, 2000);
    } catch {
        error('Failed to copy');
    }
};

// ── Generate hash ───────────────────────────────────────────────────
const performGenerate = async () => {
    generateError.value = '';
    generateLoading.value = true;
    generatedHash.value = '';

    try {
        const data = await generateBcryptHash(generateText.value, generateCost.value);
        generatedHash.value = data.hash;
        success('Hash generated!');
    } catch (err: unknown) {
        const axiosErr = err as { response?: { status: number; data?: { message?: string } } };
        if (axiosErr?.response) {
            const status = axiosErr.response.status;
            const msg = axiosErr.response.data?.message;
            generateError.value = msg ? `Error ${status}: ${msg}` : `Server error (${status}) — please try again.`;
        } else {
            generateError.value = 'Network error — please try again.';
        }
        console.error('[bcrypt:generate]', err);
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
    } catch (err: unknown) {
        const axiosErr = err as { response?: { status: number; data?: { message?: string } } };
        if (axiosErr?.response) {
            const status = axiosErr.response.status;
            const msg = axiosErr.response.data?.message;
            verifyError.value = msg ? `Error ${status}: ${msg}` : `Server error (${status}) — please try again.`;
        } else {
            verifyError.value = 'Network error — please try again.';
        }
        console.error('[bcrypt:verify]', err);
    } finally {
        verifyLoading.value = false;
    }
};

// ── Hash anatomy parser ─────────────────────────────────────────────
// Bcrypt format: $2y$12$<22-char salt><31-char hash>
const parsedHash = computed(() => {
    const hash = generatedHash.value;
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
    <div class="bcrypt-shell space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">BCrypt Tools</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Generate and verify BCrypt password hashes</p>
        </div>

        <!-- Row 1: 2-column panels -->
        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-2">
            <!-- Generate Hash -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Generate Hash</h2>

                <div class="space-y-4">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Password</label>
                        <input
                            v-model="generateText"
                            type="text"
                            autocomplete="off"
                            class="w-full rounded-xl border-gray-300 px-4 py-2 focus:border-transparent focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            placeholder="Enter password to hash"
                        />
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Cost Factor: {{ generateCost }}
                            <span class="ml-2 text-xs text-gray-500 dark:text-gray-400">{{ costDescription }}</span>
                        </label>
                        <div class="flex items-center gap-3">
                            <button
                                type="button"
                                @click="decreaseCost"
                                class="rounded-lg bg-gray-100 px-3 py-2 transition hover:bg-gray-200 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                            >
                                -
                            </button>
                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                                <div class="h-full bg-green-500 transition-all" :style="{ width: `${sliderPercent}%` }"></div>
                            </div>
                            <button
                                type="button"
                                @click="increaseCost"
                                class="rounded-lg bg-gray-100 px-3 py-2 transition hover:bg-gray-200 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                            >
                                +
                            </button>
                        </div>
                    </div>

                    <button
                        type="button"
                        @click="performGenerate"
                        :disabled="generateLoading || !generateText"
                        class="w-full rounded-xl bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-300"
                    >
                        {{ generateLoading ? 'Generating...' : 'Generate Hash' }}
                    </button>

                    <div v-if="generatedHash" class="mt-4">
                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Generated Hash</label>
                        <div class="flex gap-2">
                            <input
                                readonly
                                :value="generatedHash"
                                class="flex-1 rounded-xl border-gray-300 px-4 py-2 font-mono text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            />
                            <button
                                type="button"
                                @click="copyToClipboard(generatedHash)"
                                :class="[
                                    'rounded-xl px-4 py-2 text-sm font-semibold transition-all duration-200',
                                    copied
                                        ? 'bg-green-500 text-white'
                                        : 'bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600',
                                ]"
                            >
                                {{ copied ? '✓ Copied' : 'Copy' }}
                            </button>
                        </div>
                    </div>

                    <div
                        v-if="generateError"
                        class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800 dark:border-red-900/40 dark:bg-red-950/30 dark:text-red-200"
                    >
                        {{ generateError }}
                    </div>
                </div>
            </div>

            <!-- Verify Hash -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Verify Hash</h2>

                <div class="space-y-4">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Hash</label>
                        <input
                            v-model="verifyHash"
                            type="text"
                            autocomplete="off"
                            class="w-full rounded-xl border-gray-300 px-4 py-2 font-mono text-sm focus:border-transparent focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            placeholder="$2y$12$..."
                        />
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Password to Verify</label>
                        <input
                            v-model="verifyText"
                            type="text"
                            autocomplete="off"
                            class="w-full rounded-xl border-gray-300 px-4 py-2 focus:border-transparent focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            placeholder="Enter password to verify"
                        />
                    </div>

                    <button
                        type="button"
                        @click="performVerify"
                        :disabled="verifyLoading || !verifyHash || !verifyText"
                        class="w-full rounded-xl bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-300"
                    >
                        {{ verifyLoading ? 'Verifying...' : 'Verify Hash' }}
                    </button>

                    <div
                        v-if="verifyResult"
                        class="mt-4 rounded-xl border p-4"
                        :class="
                            verifyResult.match
                                ? 'border-green-300 bg-green-50 dark:border-green-700 dark:bg-green-950/30'
                                : 'border-red-300 bg-red-50 dark:border-red-700 dark:bg-red-950/30'
                        "
                    >
                        <span
                            :class="
                                verifyResult.match
                                    ? 'font-semibold text-green-700 dark:text-green-400'
                                    : 'font-semibold text-red-700 dark:text-red-400'
                            "
                        >
                            {{ verifyResult.match ? '✓ Match' : '✗ No Match' }}
                        </span>
                        <span class="ml-3 text-sm text-gray-500 dark:text-gray-400">{{ maskedHash }}</span>
                    </div>

                    <div
                        v-if="verifyError"
                        class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800 dark:border-red-900/40 dark:bg-red-950/30 dark:text-red-200"
                    >
                        {{ verifyError }}
                    </div>
                </div>
            </div>
        </div>
        <!-- end 2-col grid -->

        <!-- Row 2: Hash Anatomy (full width) -->
        <div v-if="parsedHash" class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <h3 class="mb-4 text-base font-semibold text-gray-900 dark:text-white">Hash Anatomy</h3>
            <div class="grid grid-cols-2 gap-4 text-sm md:grid-cols-4">
                <div class="space-y-1 rounded-xl bg-gray-50 p-3 dark:bg-gray-700/50">
                    <div class="text-xs font-medium tracking-wide text-gray-500 uppercase dark:text-gray-400">Version identifier</div>
                    <div class="font-mono text-gray-900 dark:text-white">${{ parsedHash.version }}$</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">
                        $2y$ means the bcrypt algorithm with UTF-8 support (handles all 256 bytes).
                    </div>
                </div>
                <div class="space-y-1 rounded-xl bg-gray-50 p-3 dark:bg-gray-700/50">
                    <div class="text-xs font-medium tracking-wide text-gray-500 uppercase dark:text-gray-400">Cost factor</div>
                    <div class="font-mono text-gray-900 dark:text-white">{{ parsedHash.cost }}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">
                        The number of iterations: 2<sup>{{ parsedHash.cost }}</sup> = {{ (2 ** parsedHash.cost).toLocaleString() }} rounds. Higher =
                        more secure but slower.
                    </div>
                </div>
                <div class="space-y-1 rounded-xl bg-gray-50 p-3 dark:bg-gray-700/50">
                    <div class="text-xs font-medium tracking-wide text-gray-500 uppercase dark:text-gray-400">
                        Salt <span class="font-normal normal-case">(22 chars)</span>
                    </div>
                    <div class="font-mono break-all text-gray-900 dark:text-white">{{ parsedHash.salt }}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">
                        Base64-encoded random salt. Ensures same passwords produce different hashes.
                    </div>
                </div>
                <div class="space-y-1 rounded-xl bg-gray-50 p-3 dark:bg-gray-700/50">
                    <div class="text-xs font-medium tracking-wide text-gray-500 uppercase dark:text-gray-400">
                        Hash <span class="font-normal normal-case">(31 chars)</span>
                    </div>
                    <div class="font-mono break-all text-gray-900 dark:text-white">{{ parsedHash.hashPart }}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">The actual password hash (24 bytes as 31 base64 characters).</div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.bcrypt-shell {
    max-width: 1080px;
    margin: 0 auto;
    padding-bottom: 3rem;
}

.bcrypt-shell :deep(.bg-white),
.bcrypt-shell :deep(.bg-gray-50),
.bcrypt-shell :deep(.bg-gray-100),
.bcrypt-shell :deep(.dark\:bg-gray-800),
.bcrypt-shell :deep(.dark\:bg-gray-700),
.bcrypt-shell :deep(.dark\:bg-gray-700\/50) {
    background: var(--tool-surface) !important;
}

.bcrypt-shell :deep(.border),
.bcrypt-shell :deep(.border-gray-200),
.bcrypt-shell :deep(.border-gray-300),
.bcrypt-shell :deep(.dark\:border-gray-700),
.bcrypt-shell :deep(.dark\:border-gray-600) {
    border-color: var(--tool-border) !important;
}

.bcrypt-shell :deep(.text-gray-900),
.bcrypt-shell :deep(.dark\:text-white),
.bcrypt-shell :deep(.text-gray-700),
.bcrypt-shell :deep(.dark\:text-gray-300) {
    color: var(--tool-text-1) !important;
}

.bcrypt-shell :deep(.text-gray-600),
.bcrypt-shell :deep(.dark\:text-gray-400),
.bcrypt-shell :deep(.text-gray-500) {
    color: var(--tool-text-2) !important;
}

.bcrypt-shell :deep(input),
.bcrypt-shell :deep(textarea) {
    background: var(--tool-input-bg) !important;
    border-color: var(--tool-input-border) !important;
    color: var(--tool-text-1) !important;
}

.bcrypt-shell :deep(input::placeholder),
.bcrypt-shell :deep(textarea::placeholder) {
    color: var(--tool-text-3) !important;
}

.bcrypt-shell :deep(input:focus),
.bcrypt-shell :deep(textarea:focus) {
    border-color: var(--tool-accent-border) !important;
    box-shadow: var(--tool-input-focus-ring) !important;
}

.bcrypt-shell :deep(.bg-blue-600),
.bcrypt-shell :deep(.hover\:bg-blue-700:hover) {
    background: var(--tool-accent) !important;
    color: var(--tool-accent-btn-text) !important;
}

.bcrypt-shell :deep(.border-green-300),
.bcrypt-shell :deep(.dark\:border-green-700),
.bcrypt-shell :deep(.bg-green-50),
.bcrypt-shell :deep(.dark\:bg-green-950\/30) {
    border-color: var(--tool-success-border) !important;
    background: var(--tool-success-dim) !important;
}

.bcrypt-shell :deep(.text-green-700),
.bcrypt-shell :deep(.dark\:text-green-400) {
    color: var(--tool-success-text) !important;
}

.bcrypt-shell :deep(.border-red-200),
.bcrypt-shell :deep(.border-red-300),
.bcrypt-shell :deep(.dark\:border-red-700),
.bcrypt-shell :deep(.dark\:border-red-900\/40),
.bcrypt-shell :deep(.bg-red-50),
.bcrypt-shell :deep(.dark\:bg-red-950\/30) {
    border-color: var(--tool-danger-border) !important;
    background: var(--tool-danger-dim) !important;
}

.bcrypt-shell :deep(.text-red-800),
.bcrypt-shell :deep(.dark\:text-red-200),
.bcrypt-shell :deep(.text-red-700),
.bcrypt-shell :deep(.dark\:text-red-400) {
    color: var(--tool-danger-text) !important;
}
</style>
