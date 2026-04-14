<script setup lang="ts">
import { ref, computed } from 'vue';
import { route } from 'ziggy-js';
import AppLayout from '@/layouts/AppLayout.vue';
import { useFlash } from '@/composables/useFlash';

defineOptions({ layout: AppLayout });

const { success, error } = useFlash();

// ── Generate state ──────────────────────────────────────────────────
const generateText  = ref('');
const generateCost  = ref(12);
const generatedHash = ref('');
const generateLoading = ref(false);
const generateError   = ref('');

// ── Verify state ────────────────────────────────────────────────────
const verifyHash    = ref('');
const verifyText    = ref('');
const verifyResult  = ref<{ match: boolean; hash?: string; hash_masked?: string } | null>(null);
const verifyLoading = ref(false);
const verifyError   = ref('');

// ── Cost factor ─────────────────────────────────────────────────────
const COST_MIN = 4;
const COST_MAX = 15;

const costDescription = computed(() => {
    const map: Record<number, string> = {
        4:  'Extremely fast — development only',
        6:  'Very fast — not recommended',
        8:  'Fast — minimum security',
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

const csrfToken = () =>
    (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement | null)?.content ?? '';

// ── Generate hash ───────────────────────────────────────────────────
const performGenerate = async () => {
    generateError.value = '';
    generateLoading.value = true;
    generatedHash.value  = '';

    try {
        const res  = await fetch(route('tools.bcrypt.generate'), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken() },
            body: JSON.stringify({ password: generateText.value, cost: generateCost.value }),
        });
        const data = await res.json();

        if (data.success) {
            generatedHash.value = data.data.hash;
            success('Hash generated!');
        } else {
            generateError.value = data.message || data.errors?.password?.[0] || 'Generation failed';
        }
    } catch {
        generateError.value = 'Network error — please try again.';
    } finally {
        generateLoading.value = false;
    }
};

// ── Verify hash ─────────────────────────────────────────────────────
const performVerify = async () => {
    verifyError.value  = '';
    verifyLoading.value = true;
    verifyResult.value  = null;

    try {
        const res  = await fetch(route('tools.bcrypt.verify'), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken() },
            body: JSON.stringify({ password: verifyText.value, hash: verifyHash.value }),
        });
        const data = await res.json();

        if (data.success) {
            verifyResult.value = data.data;
            data.data.match ? success('Password matches the hash!') : error('Password does not match.');
        } else {
            verifyError.value = data.message || data.errors?.hash?.[0] || 'Verification failed';
        }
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
    if (!generatedHash.value) return null;
    const m = generatedHash.value.match(/^(\$2[ayb]\$)(\d{2})(\$)(.{22})(.{31})$/);
    if (!m) return null;
    return {
        algorithm:  m[1],   // e.g. $2y$
        cost:       m[2],   // e.g. 12
        separator:  m[3],   // $
        salt:       m[4],   // 22 chars
        hashPart:   m[5],   // 31 chars
    };
});
</script>

<template>
    <div class="min-h-screen bg-gray-50 dark:bg-gray-900 px-4 sm:px-6 lg:px-8 py-10">

        <!-- Page header -->
        <div class="max-w-5xl mx-auto mb-8">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white tracking-tight">
                Bcrypt Tool
            </h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Generate and verify bcrypt password hashes
            </p>
        </div>

        <!-- Two-card grid -->
        <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- ── Generate Hash ─────────────────────────────────────────── -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 flex flex-col gap-5">

                <div>
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Generate Hash</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400 leading-relaxed">
                        Generate a bcrypt hash from your text. Higher rounds provide better security but take longer to process.
                    </p>
                </div>

                <!-- Text input -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        Text to Hash
                    </label>
                    <input
                        v-model="generateText"
                        type="text"
                        class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-transparent transition"
                        placeholder="Enter text to hash"
                    />
                </div>

                <!-- Cost slider -->
                <div class="flex flex-col gap-2">
                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        Rounds (Cost Factor): {{ generateCost }}
                    </label>

                    <div class="flex items-center gap-2">
                        <!-- Decrement -->
                        <button
                            @click="decreaseCost"
                            :disabled="generateCost <= COST_MIN"
                            class="w-8 h-8 flex items-center justify-center rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-base font-medium hover:bg-gray-50 dark:hover:bg-gray-600 disabled:opacity-40 disabled:cursor-not-allowed transition"
                        >−</button>

                        <!-- Range track -->
                        <div class="relative flex-1 flex items-center h-8">
                            <input
                                v-model.number="generateCost"
                                type="range"
                                :min="COST_MIN"
                                :max="COST_MAX"
                                step="1"
                                class="bcrypt-range w-full cursor-pointer"
                                :style="`--pct: ${sliderPercent}%`"
                            />
                        </div>

                        <!-- Increment -->
                        <button
                            @click="increaseCost"
                            :disabled="generateCost >= COST_MAX"
                            class="w-8 h-8 flex items-center justify-center rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-base font-medium hover:bg-gray-50 dark:hover:bg-gray-600 disabled:opacity-40 disabled:cursor-not-allowed transition"
                        >+</button>
                    </div>

                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ costDescription }}</p>
                </div>

                <!-- Error -->
                <p v-if="generateError"
                   class="text-sm text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-md px-3 py-2">
                    {{ generateError }}
                </p>

                <!-- Generate button -->
                <button
                    @click="performGenerate"
                    :disabled="generateLoading || !generateText.trim()"
                    class="w-full py-2.5 rounded-md bg-blue-600 hover:bg-blue-700 disabled:bg-gray-300 dark:disabled:bg-gray-600 text-white text-sm font-semibold transition disabled:cursor-not-allowed"
                >
                    {{ generateLoading ? 'Generating…' : 'Generate Hash' }}
                </button>

                <!-- Result -->
                <div v-if="generatedHash"
                     class="rounded-md border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="flex items-center justify-between px-3 py-2 bg-gray-50 dark:bg-gray-750 border-b border-gray-200 dark:border-gray-700">
                        <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Generated Hash</span>
                        <button
                            @click="copyToClipboard(generatedHash)"
                            class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition border border-gray-200 dark:border-gray-600 rounded px-2 py-0.5 hover:border-blue-300"
                        >
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="9" y="9" width="13" height="13" rx="2" ry="2"/>
                                <path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/>
                            </svg>
                            Copy
                        </button>
                    </div>
                    <code class="block px-3 py-3 text-xs font-mono text-gray-800 dark:text-gray-200 bg-white dark:bg-gray-800 break-all leading-relaxed">
                        {{ generatedHash }}
                    </code>
                </div>
            </div>

            <!-- ── Verify Hash ────────────────────────────────────────────── -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 flex flex-col gap-5">

                <div>
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Verify Hash</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400 leading-relaxed">
                        Check if a bcrypt hash matches the original text.
                    </p>
                </div>

                <!-- Hash input -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Bcrypt Hash</label>
                    <input
                        v-model="verifyHash"
                        type="text"
                        class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-transparent transition"
                        placeholder="Paste the bcrypt hash"
                        @input="verifyResult = null"
                    />
                </div>

                <!-- Text input -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Original Text</label>
                    <input
                        v-model="verifyText"
                        type="text"
                        class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-transparent transition"
                        placeholder="Enter the original text"
                        @input="verifyResult = null"
                    />
                </div>

                <!-- Error -->
                <p v-if="verifyError"
                   class="text-sm text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-md px-3 py-2">
                    {{ verifyError }}
                </p>

                <!-- Verify button -->
                <button
                    @click="performVerify"
                    :disabled="verifyLoading || !verifyHash.trim() || !verifyText.trim()"
                    class="w-full py-2.5 rounded-md bg-blue-600 hover:bg-blue-700 disabled:bg-gray-300 dark:disabled:bg-gray-600 text-white text-sm font-semibold transition disabled:cursor-not-allowed"
                >
                    {{ verifyLoading ? 'Verifying…' : 'Verify Hash' }}
                </button>

                <!-- Verify result -->
                <div v-if="verifyResult"
                     :class="verifyResult.match
                         ? 'bg-green-50 dark:bg-green-900/20 border-green-200 dark:border-green-800'
                         : 'bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800'"
                     class="flex items-start gap-3 rounded-md border p-4">

                    <!-- Icon -->
                    <div :class="verifyResult.match
                             ? 'bg-green-500'
                             : 'bg-red-500'"
                         class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg v-if="verifyResult.match" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        <svg v-else width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3">
                            <line x1="18" y1="6" x2="6" y2="18"/>
                            <line x1="6" y1="6" x2="18" y2="18"/>
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p :class="verifyResult.match
                               ? 'text-green-800 dark:text-green-200'
                               : 'text-red-800 dark:text-red-200'"
                           class="text-sm font-semibold">
                            {{ verifyResult.match ? 'Hash matches!' : 'Hash does not match' }}
                        </p>
                        <p v-if="verifyResult.hash_masked"
                           class="mt-1 text-xs font-mono text-gray-500 dark:text-gray-400 break-all">
                            {{ verifyResult.hash_masked }}
                        </p>
                    </div>
                </div>
            </div>

        </div>

        <!-- ── Hash Anatomy ────────────────────────────────────────────── -->
        <div v-if="parsedHash" class="max-w-5xl mx-auto mt-6">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">

                <h2 class="text-base font-semibold text-gray-900 dark:text-white mb-1">
                    What does this hash mean?
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-5">
                    Every bcrypt hash is made of four parts. Hover over each coloured segment to see its label.
                </p>

                <!-- Colour-coded hash display -->
                <div class="font-mono text-sm leading-relaxed break-all mb-6 bg-gray-50 dark:bg-gray-900 rounded-md border border-gray-200 dark:border-gray-700 px-4 py-3 select-all">
                    <span class="segment-algorithm" title="Algorithm">{{ parsedHash.algorithm }}</span><span
                          class="segment-cost"      title="Cost factor">{{ parsedHash.cost }}</span><span
                          class="segment-sep"       title="Separator">{{ parsedHash.separator }}</span><span
                          class="segment-salt"      title="Salt (22 chars)">{{ parsedHash.salt }}</span><span
                          class="segment-hash"      title="Hash value (31 chars)">{{ parsedHash.hashPart }}</span>
                </div>

                <!-- Colour legend + explanations -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <!-- Algorithm -->
                    <div class="flex gap-3 p-4 rounded-md border border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                        <div class="w-3 h-3 rounded-sm mt-1 flex-shrink-0 bg-violet-500"></div>
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <code class="text-xs font-mono font-semibold text-violet-600 dark:text-violet-400">{{ parsedHash.algorithm }}</code>
                                <span class="text-xs font-medium text-gray-700 dark:text-gray-300">Algorithm version</span>
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 leading-relaxed">
                                Identifies the hashing algorithm. <code class="bg-gray-100 dark:bg-gray-800 px-1 rounded">$2y$</code> means bcrypt (PHP-safe variant). You may also see <code class="bg-gray-100 dark:bg-gray-800 px-1 rounded">$2a$</code> or <code class="bg-gray-100 dark:bg-gray-800 px-1 rounded">$2b$</code> — all are bcrypt, just slightly different historical revisions.
                            </p>
                        </div>
                    </div>

                    <!-- Cost factor -->
                    <div class="flex gap-3 p-4 rounded-md border border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                        <div class="w-3 h-3 rounded-sm mt-1 flex-shrink-0 bg-blue-500"></div>
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <code class="text-xs font-mono font-semibold text-blue-600 dark:text-blue-400">{{ parsedHash.cost }}</code>
                                <span class="text-xs font-medium text-gray-700 dark:text-gray-300">Cost factor (work factor)</span>
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 leading-relaxed">
                                Controls how slow the hashing is. The number of iterations is
                                <strong class="text-gray-700 dark:text-gray-300">2<sup>{{ parsedHash.cost }}</sup> = {{ (Math.pow(2, parseInt(parsedHash.cost))).toLocaleString() }} iterations</strong>.
                                Every time you increase this by 1, hashing takes twice as long — making brute-force attacks exponentially harder.
                            </p>
                        </div>
                    </div>

                    <!-- Salt -->
                    <div class="flex gap-3 p-4 rounded-md border border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                        <div class="w-3 h-3 rounded-sm mt-1 flex-shrink-0 bg-amber-500"></div>
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <code class="text-xs font-mono font-semibold text-amber-600 dark:text-amber-400 break-all">{{ parsedHash.salt }}</code>
                            </div>
                            <p class="text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Salt (22 characters)</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 leading-relaxed">
                                A random 16-byte value encoded as 22 base-64 characters, generated fresh every time you hash. Because of the salt, hashing the same password twice always produces a <em>different</em> hash — this defeats rainbow-table and pre-computation attacks. The salt is stored here in plain sight so verification can re-use it.
                            </p>
                        </div>
                    </div>

                    <!-- Hash value -->
                    <div class="flex gap-3 p-4 rounded-md border border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                        <div class="w-3 h-3 rounded-sm mt-1 flex-shrink-0 bg-emerald-500"></div>
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <code class="text-xs font-mono font-semibold text-emerald-600 dark:text-emerald-400 break-all">{{ parsedHash.hashPart }}</code>
                            </div>
                            <p class="text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Hash value (31 characters)</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 leading-relaxed">
                                The actual output of running the Blowfish cipher 2<sup>{{ parsedHash.cost }}</sup> times on your password + salt. This is a one-way transformation — you cannot reverse it to get the original password back. To verify a password, bcrypt re-runs the same process and checks whether the outputs match.
                            </p>
                        </div>
                    </div>

                </div>

                <!-- How verification works -->
                <div class="mt-5 p-4 rounded-md bg-blue-50 dark:bg-blue-900/20 border border-blue-100 dark:border-blue-800">
                    <p class="text-xs font-semibold text-blue-700 dark:text-blue-300 mb-1">How verification works</p>
                    <p class="text-xs text-blue-600 dark:text-blue-400 leading-relaxed">
                        When a user logs in, bcrypt extracts the <span class="font-semibold">algorithm</span>, <span class="font-semibold">cost</span>, and <span class="font-semibold">salt</span> directly from the stored hash, then hashes the submitted password with those same values. If the resulting hash matches the stored one, the password is correct — no need to decrypt anything, because bcrypt is irreversible.
                    </p>
                </div>

            </div>
        </div>

    </div>
</template>

<style scoped>
/* Green-filled range slider matching the screenshot */
.bcrypt-range {
    -webkit-appearance: none;
    appearance: none;
    height: 6px;
    border-radius: 999px;
    outline: none;
    background: linear-gradient(
        to right,
        #22c55e 0%,
        #22c55e var(--pct, 68%),
        #e5e7eb var(--pct, 68%),
        #e5e7eb 100%
    );
}

.dark .bcrypt-range {
    background: linear-gradient(
        to right,
        #22c55e 0%,
        #22c55e var(--pct, 68%),
        #374151 var(--pct, 68%),
        #374151 100%
    );
}

.bcrypt-range::-webkit-slider-thumb {
    -webkit-appearance: none;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #fff;
    border: 2px solid #22c55e;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.15);
    cursor: pointer;
    transition: box-shadow 0.15s;
}

.bcrypt-range:focus::-webkit-slider-thumb,
.bcrypt-range:hover::-webkit-slider-thumb {
    box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.25);
}

.bcrypt-range::-moz-range-thumb {
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #fff;
    border: 2px solid #22c55e;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.15);
    cursor: pointer;
}

/* Hash anatomy colour segments */
.segment-algorithm { color: #7c3aed; font-weight: 700; }
.segment-cost      { color: #2563eb; font-weight: 700; }
.segment-sep       { color: #9ca3af; }
.segment-salt      { color: #d97706; font-weight: 600; }
.segment-hash      { color: #059669; font-weight: 600; }

.dark .segment-algorithm { color: #a78bfa; }
.dark .segment-cost      { color: #60a5fa; }
.dark .segment-sep       { color: #6b7280; }
.dark .segment-salt      { color: #fbbf24; }
.dark .segment-hash      { color: #34d399; }
</style>
