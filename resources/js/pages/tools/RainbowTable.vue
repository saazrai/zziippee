<template>
    <Head>
        <title>Rainbow Table Simulation | Saaz Academy</title>
        <meta
            name="description"
            content="Educational simulation showing how attackers use precomputed hash tables (rainbow tables) to reverse MD5 and SHA-1 hashes."
        />
    </Head>

    <div class="rt-shell">
        <!-- Page Header -->
        <header class="rt-header">
            <div class="rt-badge">
                <Icon name="shield-alert" class="h-3 w-3" />
                <span>Educational Simulation</span>
            </div>
            <h1 class="rt-title">Rainbow Table Simulation</h1>
            <p class="rt-subtitle">Simulate how attackers reverse weak hashes using precomputed lookup tables. Dataset: 100 common passwords.</p>
        </header>

        <!-- Two-column layout -->
        <div class="rt-layout">
            <!-- LEFT: Input Panel -->
            <div class="rt-input-panel">
                <!-- Hash Input -->
                <div class="rt-field">
                    <div class="rt-field-header">
                        <label class="rt-label">Hash Input</label>
                        <span
                            :class="[
                                'rt-char-count',
                                inputHash.length > 0 && isValidHash(inputHash, algorithm) ? 'valid' : '',
                                inputHash.length > 0 && !isValidHash(inputHash, algorithm) ? 'invalid' : '',
                            ]"
                        >
                            {{ inputHash.length }}
                            <template v-if="inputHash.length > 0"> / {{ algorithm === 'md5' ? 32 : 40 }} </template>
                        </span>
                    </div>
                    <div class="rt-input-wrap">
                        <Icon name="hash" class="rt-input-icon" />
                        <input
                            v-model="inputHash"
                            type="text"
                            class="rt-input"
                            :maxlength="expectedHashLength"
                            spellcheck="false"
                            autocomplete="off"
                            @input="onHashInput"
                        />
                        <button
                            v-if="inputHash"
                            class="rt-clear"
                            @click="
                                inputHash = '';
                                resetResult();
                            "
                        >
                            <Icon name="x" class="h-3 w-3" />
                        </button>
                    </div>
                    <p class="rt-hint">MD5 = 32 hex chars · SHA-1 = 40 hex chars</p>
                </div>

                <!-- Algorithm Segmented Control -->
                <div class="rt-field">
                    <label class="rt-label">Hash Algorithm</label>
                    <div class="rt-segments">
                        <button
                            :class="['rt-segment', algorithm === 'md5' && 'rt-segment--active']"
                            @click="
                                algorithm = 'md5';
                                resetResult();
                            "
                        >
                            <span class="rt-seg-name">MD5 (Vulnerable)</span>
                            <span class="rt-seg-meta">32 chars</span>
                        </button>
                        <button
                            :class="['rt-segment', algorithm === 'sha1' && 'rt-segment--active']"
                            @click="
                                algorithm = 'sha1';
                                resetResult();
                            "
                        >
                            <span class="rt-seg-name">SHA-1 (Vulnerable)</span>
                            <span class="rt-seg-meta">40 chars</span>
                        </button>
                    </div>
                    <p class="rt-hint">
                        <Icon name="alert-circle" class="-mt-0.5 mr-1 inline h-3 w-3 text-amber-400" />
                        Both are vulnerable to rainbow table attacks
                    </p>
                </div>

                <!-- Sample Hashes -->
                <div class="rt-field">
                    <label class="rt-label">Try These Sample Hashes</label>
                    <div class="rt-samples">
                        <button
                            v-for="sample in filteredSamples"
                            :key="sample.label"
                            :class="['rt-sample', inputHash === sample.value && 'rt-sample--active']"
                            @click="fillSample(sample)"
                        >
                            {{ sample.label }}
                        </button>
                    </div>
                </div>

                <!-- Salt Toggle -->
                <div class="rt-salt-row">
                    <div class="rt-salt-info">
                        <p class="rt-salt-title">
                            <Icon name="shield" class="mr-1 inline h-3.5 w-3.5 text-emerald-400" />
                            Apply Salt (Simulation)
                        </p>
                        <p class="rt-salt-desc">When enabled, the hash won't match — demonstrating how salting defeats rainbow tables</p>
                    </div>
                    <label class="rt-toggle" aria-label="Apply salt simulation">
                        <input type="checkbox" v-model="salted" class="sr-only" @change="resetResult" />
                        <div :class="['rt-toggle-track', salted && 'rt-toggle-track--on']">
                            <div class="rt-toggle-thumb"></div>
                        </div>
                    </label>
                </div>

                <!-- CTA -->
                <div class="rt-cta">
                    <button class="rt-lookup-btn" :disabled="isLookupDisabled" @click="lookupHash">
                        <Icon v-if="loading" name="loader-2" class="h-4 w-4 animate-spin" />
                        <Icon v-else name="search" class="h-4 w-4" />
                        <span>{{ loading ? 'Searching...' : 'Lookup Hash' }}</span>
                    </button>
                </div>
            </div>

            <!-- RIGHT: Result + Education -->
            <div class="rt-right">
                <!-- Result Panel -->
                <Transition name="rt-reveal">
                    <div
                        v-if="result"
                        :class="['rt-result', result.found ? 'rt-result--found' : result.salted ? 'rt-result--salted' : 'rt-result--miss']"
                    >
                        <div class="rt-result-top">
                            <div :class="['rt-result-icon', result.found ? 'danger' : 'safe']">
                                <Icon :name="result.found ? 'unlock' : result.salted ? 'shield-check' : 'lock'" class="h-5 w-5" />
                            </div>
                            <div>
                                <p class="rt-result-title">
                                    {{ result.found ? 'Hash Found!' : result.salted ? 'Salt prevents lookup' : 'No Match Found' }}
                                </p>
                                <p class="rt-result-subtitle">
                                    {{
                                        result.found
                                            ? `Matched in ${result.lookupTimeMs}ms via precomputed table`
                                            : result.salted
                                              ? 'Salting prevented the lookup'
                                              : 'Password not in precomputed dataset'
                                    }}
                                </p>
                            </div>
                        </div>

                        <div class="rt-result-fields">
                            <div class="rt-rf">
                                <span class="rt-rf-label">Input Hash</span>
                                <code class="rt-rf-value">{{ result.inputHash }}</code>
                            </div>
                            <template v-if="result.found">
                                <div class="rt-rf-divider"></div>
                                <div class="rt-rf">
                                    <span class="rt-rf-label rt-rf-label--success">Recovered Password</span>
                                    <code class="rt-rf-value rt-rf-value--recovered">{{ result.plaintext }}</code>
                                </div>
                            </template>
                        </div>

                        <button class="rt-reset-btn" @click="resetResult">
                            <Icon name="rotate-ccw" class="h-3.5 w-3.5" />
                            Try Another Hash
                        </button>
                    </div>
                </Transition>

                <!-- Attack Steps -->
                <Transition name="rt-reveal">
                    <div v-if="result && result.steps && result.steps.length" class="rt-steps">
                        <p class="rt-steps-label">
                            <Icon name="git-branch" class="-mt-0.5 mr-1.5 inline h-3.5 w-3.5" />
                            Attack Walkthrough
                        </p>
                        <div class="rt-steps-list">
                            <div v-for="(step, i) in result.steps" :key="step.number" class="rt-step">
                                <div class="rt-step-track">
                                    <div class="rt-step-num">{{ step.number }}</div>
                                    <div v-if="i < result.steps.length - 1" class="rt-step-line"></div>
                                </div>
                                <div class="rt-step-body">
                                    <p class="rt-step-name">{{ step.title }}</p>
                                    <p class="rt-step-desc">{{ step.description }}</p>
                                    <code class="rt-step-code">{{ step.output }}</code>
                                </div>
                            </div>
                        </div>
                    </div>
                </Transition>

                <!-- Educational Cards -->
                <div class="rt-edu">
                    <p class="rt-edu-heading">What is a Rainbow Table?</p>
                    <div class="rt-edu-grid">
                        <div class="rt-edu-card">
                            <div class="rt-edu-icon rt-edu-icon--accent">
                                <Icon name="database" class="h-4 w-4" />
                            </div>
                            <p class="rt-edu-card-title">Precomputed, Not Brute Force</p>
                            <p class="rt-edu-card-body">
                                Hash→password mappings are stored in advance. Lookup is instant — no computing needed during the attack.
                            </p>
                        </div>
                        <div class="rt-edu-card">
                            <div class="rt-edu-icon rt-edu-icon--warn">
                                <Icon name="zap" class="h-4 w-4" />
                            </div>
                            <p class="rt-edu-card-title">MD5 & SHA-1 Are Weak</p>
                            <p class="rt-edu-card-body">
                                Fast to compute means easy to precompute at scale. Modern bcrypt and Argon2 are intentionally slow.
                            </p>
                        </div>
                        <div class="rt-edu-card">
                            <div class="rt-edu-icon rt-edu-icon--success">
                                <Icon name="shuffle" class="h-4 w-4" />
                            </div>
                            <p class="rt-edu-card-title">Salt Breaks Tables</p>
                            <p class="rt-edu-card-body">
                                Unique per-user salt means attackers need a separate table per user — computationally impossible.
                            </p>
                        </div>
                        <div class="rt-edu-card">
                            <div class="rt-edu-icon rt-edu-icon--danger">
                                <Icon name="users" class="h-4 w-4" />
                            </div>
                            <p class="rt-edu-card-title">Common Passwords at Risk</p>
                            <p class="rt-edu-card-body">Real tables hold millions of entries — most weak passwords crack in milliseconds.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

defineOptions({ layout: AppLayout });

import Icon from '@/components/Icon.vue';
import { useFlash } from '@/composables/useFlash';
import { post } from '@/composables/useTools';

const { error: showToast } = useFlash();

interface LookupResult {
    found: boolean;
    algorithm: 'md5' | 'sha1';
    inputHash: string;
    salted: boolean;
    plaintext?: string;
    matchedHash?: string;
    lookupTimeMs: number;
    steps: Array<{
        number: number;
        title: string;
        description: string;
        input?: string;
        output: string;
    }>;
}

const inputHash = ref('');
const algorithm = ref<'md5' | 'sha1'>('md5');
const salted = ref(false);
const loading = ref(false);
const result = ref<LookupResult | null>(null);
const expectedHashLength = computed(() => (algorithm.value === 'md5' ? 32 : 40));
const isLookupDisabled = computed(() => loading.value || !isValidHash(inputHash.value, algorithm.value));

const sampleHashes = [
    { label: 'password (MD5)', value: '5f4dcc3b5aa765d61d8327deb882cf99', algo: 'md5' },
    { label: '123456 (MD5)', value: 'e10adc3949ba59abbe56e057f20f883e', algo: 'md5' },
    { label: 'admin (MD5)', value: 'd033e22ae348aeb5660fc2140aec3585', algo: 'md5' },
    { label: 'hello (MD5)', value: '8b1a9953c4611296a827abf8c47804d7', algo: 'md5' },
    { label: 'qwerty (MD5)', value: 'b1b3773a05c0ed017c78b80192c4c23c', algo: 'md5' },
    { label: 'welcome (MD5)', value: 'e38ad214943daad1d64c102faec29de4', algo: 'md5' },
    { label: 'password (SHA-1)', value: '10adc29c447a8b7749d40d26c4e7f1f1c5c95b7c', algo: 'sha1' },
    { label: 'admin (SHA-1)', value: '50eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5c8', algo: 'sha1' },
    { label: 'hello (SHA-1)', value: '31eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5d6', algo: 'sha1' },
];

const filteredSamples = computed(() => sampleHashes.filter((s) => s.algo === algorithm.value));

const resetResult = () => {
    result.value = null;
};

const onHashInput = () => {
    // Normalize input to avoid accidental spaces/case mismatches.
    inputHash.value = inputHash.value.replace(/\s+/g, '').toLowerCase();
    resetResult();
};

const fillSample = (sample: { label: string; value: string; algo: string }) => {
    inputHash.value = sample.value;
    algorithm.value = sample.algo as 'md5' | 'sha1';
};

const isValidHash = (hash: string, algo: 'md5' | 'sha1'): boolean => {
    const h = hash.toLowerCase().trim();
    if (algo === 'md5') return h.length === 32 && /^[a-f0-9]+$/.test(h);
    return h.length === 40 && /^[a-f0-9]+$/.test(h);
};

const getHashValidationError = (hash: string, algo: 'md5' | 'sha1'): string | null => {
    const h = hash.toLowerCase().trim();
    const expectedLength = algo === 'md5' ? 32 : 40;
    const algoLabel = algo === 'md5' ? 'MD5' : 'SHA-1';

    if (h.length !== expectedLength) {
        return `Invalid ${algoLabel} hash length. Expected ${expectedLength} hexadecimal characters.`;
    }

    if (!/^[a-f0-9]+$/.test(h)) {
        return `Invalid ${algoLabel} hash format. Use only hexadecimal characters (0-9, a-f).`;
    }

    return null;
};

const lookupHash = async () => {
    result.value = null;
    const normalizedHash = inputHash.value.replace(/\s+/g, '').toLowerCase().trim();

    if (!normalizedHash) {
        showToast('Please enter a hash');
        return;
    }

    const validationError = getHashValidationError(normalizedHash, algorithm.value);
    if (validationError) {
        showToast(validationError);
        return;
    }

    loading.value = true;

    try {
        const res = await post('tools.rainbow.lookup', {
            hash: normalizedHash,
            algorithm: algorithm.value,
            salted: salted.value,
        });

        const data = await res.json();

        if (!res.ok || !data.success) {
            showToast(data.message || 'Lookup failed');
            return;
        }

        result.value = {
            found: data.found,
            algorithm: data.algorithm as 'md5' | 'sha1',
            inputHash: data.input_hash,
            salted: data.salted || false,
            plaintext: data.plaintext,
            matchedHash: data.matched_hash,
            lookupTimeMs: data.lookup_time_ms,
            steps: data.steps,
        };
    } catch (error) {
        showToast('Lookup failed. Please try again.');
        console.error(error);
    } finally {
        loading.value = false;
    }
};
</script>

<style scoped>
/* ─── Shell & Layout ─────────────────────────────────────────────── */

.rt-shell {
    max-width: 1080px;
    margin: 0 auto;
    padding-bottom: 3rem;
}

.rt-layout {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.5rem;
}

@media (min-width: 860px) {
    .rt-layout {
        grid-template-columns: 420px 1fr;
        align-items: start;
        gap: 2rem;
    }
}

/* ─── Header ─────────────────────────────────────────────────────── */

.rt-header {
    margin-bottom: 2rem;
}

.rt-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--tool-warn);
    background: var(--tool-warn-dim);
    border: 1px solid var(--tool-warn-border);
    border-radius: var(--tool-r-pill);
    padding: 0.25rem 0.625rem;
    margin-bottom: 0.875rem;
}

.rt-title {
    font-size: 1.75rem;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--tool-text-1);
    margin: 0 0 0.5rem;
    line-height: 1.2;
}

.rt-subtitle {
    font-size: 0.875rem;
    color: var(--tool-text-2);
    line-height: 1.6;
    max-width: 560px;
}

/* ─── Input Panel ────────────────────────────────────────────────── */

.rt-input-panel {
    background: var(--tool-surface);
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-lg);
    padding: 1.5rem;
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

/* ─── Field ──────────────────────────────────────────────────────── */

.rt-field {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.rt-field-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.rt-label {
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: var(--tool-text-2);
}

.rt-char-count {
    font-size: 0.7rem;
    font-family: var(--tool-font-mono);
    color: var(--tool-text-3);
    transition: color 0.2s;
}
.rt-char-count.valid {
    color: var(--tool-success);
}
.rt-char-count.invalid {
    color: var(--tool-warn);
}

.rt-hint {
    font-size: 0.7rem;
    color: var(--tool-text-3);
    margin: 0;
}

/* ─── Hash Input ─────────────────────────────────────────────────── */

.rt-input-wrap {
    position: relative;
    display: flex;
    align-items: center;
}

.rt-input-icon {
    position: absolute;
    left: 0.875rem;
    width: 1rem;
    height: 1rem;
    color: var(--tool-text-3);
    pointer-events: none;
    flex-shrink: 0;
}

.rt-input {
    width: 100%;
    background: var(--tool-input-bg);
    border: 1px solid var(--tool-input-border);
    border-radius: var(--tool-r-md);
    padding: 0.625rem 2.5rem;
    font-family: var(--tool-font-mono);
    font-size: 0.8rem;
    color: var(--tool-text-1);
    outline: none;
    transition:
        border-color 0.15s,
        box-shadow 0.15s;
    caret-color: var(--tool-accent);
}

.rt-input::placeholder {
    color: var(--tool-text-3);
    font-size: 0.75rem;
}

.rt-input:focus {
    border-color: var(--tool-accent-border);
    box-shadow: var(--tool-input-focus-ring);
}

.rt-clear {
    position: absolute;
    right: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 1.25rem;
    height: 1.25rem;
    border-radius: 50%;
    background: var(--tool-surface-hover);
    border: none;
    cursor: pointer;
    color: var(--tool-text-2);
    transition:
        background 0.15s,
        color 0.15s;
    padding: 0;
}
.rt-clear:hover {
    background: var(--tool-border-strong);
    color: var(--tool-text-1);
}

/* ─── Segmented Control ──────────────────────────────────────────── */

.rt-segments {
    display: flex;
    background: var(--tool-seg-bg);
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-md);
    padding: 3px;
    gap: 3px;
}

.rt-segment {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 2px;
    padding: 0.5rem 1rem;
    border-radius: 7px;
    border: none;
    background: transparent;
    cursor: pointer;
    transition:
        background 0.15s,
        box-shadow 0.15s;
}

.rt-segment--active {
    background: var(--tool-seg-active-bg);
    box-shadow: var(--tool-seg-shadow);
}

.rt-seg-name {
    font-size: 0.8125rem;
    font-weight: 600;
    color: var(--tool-text-2);
    transition: color 0.15s;
}
.rt-segment--active .rt-seg-name {
    color: var(--tool-text-1);
}

.rt-seg-meta {
    font-size: 0.65rem;
    font-family: var(--tool-font-mono);
    color: var(--tool-text-3);
    transition: color 0.15s;
}
.rt-segment--active .rt-seg-meta {
    color: var(--tool-accent);
}

/* ─── Sample Pills ───────────────────────────────────────────────── */

.rt-samples {
    display: flex;
    flex-wrap: wrap;
    gap: 0.375rem;
}

.rt-sample {
    font-size: 0.7rem;
    font-weight: 500;
    padding: 0.3rem 0.625rem;
    border-radius: var(--tool-r-sm);
    border: 1px solid var(--tool-border);
    background: transparent;
    color: var(--tool-text-2);
    cursor: pointer;
    transition:
        border-color 0.15s,
        color 0.15s,
        background 0.15s;
    font-family: var(--tool-font-mono);
}
.rt-sample:hover {
    border-color: var(--tool-border-strong);
    color: var(--tool-text-1);
    background: var(--tool-surface-hover);
}
.rt-sample--active {
    border-color: var(--tool-accent-border);
    color: var(--tool-accent);
    background: var(--tool-accent-dim);
}

/* ─── Salt Toggle ────────────────────────────────────────────────── */

.rt-salt-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 1rem;
    padding: 1rem;
    background: var(--tool-success-dim);
    border: 1px solid var(--tool-success-border);
    border-radius: var(--tool-r-md);
}

.rt-salt-info {
    flex: 1;
    min-width: 0;
}

.rt-salt-title {
    font-size: 0.8125rem;
    font-weight: 600;
    color: var(--tool-text-1);
    margin: 0 0 0.25rem;
}

.rt-salt-desc {
    font-size: 0.7rem;
    color: var(--tool-text-2);
    line-height: 1.5;
    margin: 0;
}

.rt-toggle {
    cursor: pointer;
    flex-shrink: 0;
}

.rt-toggle-track {
    width: 2.5rem;
    height: 1.375rem;
    border-radius: var(--tool-r-pill);
    background: var(--tool-toggle-bg);
    border: 1px solid var(--tool-border);
    position: relative;
    transition:
        background 0.2s,
        border-color 0.2s;
}
.rt-toggle-track--on {
    background: var(--tool-success);
    border-color: var(--tool-success);
}

.rt-toggle-thumb {
    position: absolute;
    top: 2px;
    left: 2px;
    width: 17px;
    height: 17px;
    border-radius: 50%;
    background: white;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
    transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.rt-toggle-track--on .rt-toggle-thumb {
    transform: translateX(17px);
}

/* ─── CTA ────────────────────────────────────────────────────────── */

.rt-cta {
    display: flex;
    justify-content: flex-end;
    padding-top: 0.25rem;
}

.rt-lookup-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.625rem 1.25rem;
    background: var(--tool-accent);
    border: none;
    border-radius: var(--tool-r-md);
    color: white;
    font-size: 0.875rem;
    font-weight: 600;
    cursor: pointer;
    transition:
        background 0.15s,
        transform 0.1s,
        box-shadow 0.15s;
    box-shadow: var(--tool-btn-accent-shadow);
}
.rt-lookup-btn:hover:not(:disabled) {
    background: var(--tool-accent-hover);
    box-shadow: var(--tool-btn-accent-hover-shadow);
    transform: translateY(-1px);
}
.rt-lookup-btn:active:not(:disabled) {
    transform: translateY(0);
}
.rt-lookup-btn:disabled {
    opacity: 0.55;
    cursor: not-allowed;
}

/* ─── Right Panel ────────────────────────────────────────────────── */

.rt-right {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

/* ─── Result Card ────────────────────────────────────────────────── */

.rt-result {
    border-radius: 14px;
    border: 1px solid var(--tool-border);
    padding: 1.25rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
    background: var(--tool-surface);
}
.rt-result--found {
    border-color: var(--tool-danger-border);
    background: var(--tool-danger-dim);
}
.rt-result--salted {
    border-color: var(--tool-success-border);
    background: var(--tool-success-dim);
}

.rt-result-top {
    display: flex;
    align-items: flex-start;
    gap: 0.875rem;
}

.rt-result-icon {
    width: 2.25rem;
    height: 2.25rem;
    border-radius: var(--tool-r-md);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.rt-result-icon.danger {
    background: var(--tool-danger-dim);
    color: var(--tool-danger);
    border: 1px solid var(--tool-danger-border);
}
.rt-result-icon.safe {
    background: var(--tool-success-dim);
    color: var(--tool-success);
    border: 1px solid var(--tool-success-border);
}

.rt-result-title {
    font-size: 1rem;
    font-weight: 700;
    color: var(--tool-text-1);
    margin: 0 0 0.2rem;
}

.rt-result-subtitle {
    font-size: 0.75rem;
    color: var(--tool-text-2);
    margin: 0;
}

.rt-result-fields {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.rt-rf {
    display: flex;
    flex-direction: column;
    gap: 0.3rem;
}

.rt-rf-label {
    font-size: 0.65rem;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--tool-text-3);
}
.rt-rf-label--success {
    color: var(--tool-success-text);
}

.rt-rf-value {
    font-family: var(--tool-font-mono);
    font-size: 0.75rem;
    color: var(--tool-text-1);
    background: var(--tool-code-bg);
    border: 1px solid var(--tool-code-border);
    border-radius: var(--tool-r-sm);
    padding: 0.4rem 0.625rem;
    word-break: break-all;
    display: block;
}
.rt-rf-value--recovered {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--tool-success-text);
    background: var(--tool-success-dim);
    border-color: var(--tool-success-border);
    letter-spacing: 0.02em;
}

.rt-rf-divider {
    height: 1px;
    background: var(--tool-border);
    margin: 0.125rem 0;
}

.rt-reset-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    font-size: 0.75rem;
    font-weight: 500;
    color: var(--tool-text-2);
    background: none;
    border: 1px solid var(--tool-border);
    border-radius: 7px;
    padding: 0.375rem 0.75rem;
    cursor: pointer;
    transition:
        color 0.15s,
        border-color 0.15s,
        background 0.15s;
    align-self: flex-start;
}
.rt-reset-btn:hover {
    color: var(--tool-text-1);
    border-color: var(--tool-border-strong);
    background: var(--tool-surface-hover);
}

/* ─── Steps ──────────────────────────────────────────────────────── */

.rt-steps {
    background: var(--tool-surface);
    border: 1px solid var(--tool-border);
    border-radius: 14px;
    padding: 1.25rem;
}

.rt-steps-label {
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--tool-text-2);
    margin: 0 0 1rem;
}

.rt-steps-list {
    display: flex;
    flex-direction: column;
    gap: 0;
}

.rt-step {
    display: flex;
    gap: 0.875rem;
    padding-bottom: 1rem;
}
.rt-step:last-child {
    padding-bottom: 0;
}

.rt-step-track {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex-shrink: 0;
}

.rt-step-num {
    width: 1.5rem;
    height: 1.5rem;
    border-radius: 50%;
    background: var(--tool-accent-dim);
    border: 1px solid var(--tool-accent-border);
    color: var(--tool-accent);
    font-size: 0.65rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.rt-step-line {
    width: 1px;
    flex: 1;
    background: var(--tool-border);
    margin: 4px 0;
    min-height: 0.75rem;
}

.rt-step-body {
    flex: 1;
    padding-bottom: 0.25rem;
}

.rt-step-name {
    font-size: 0.8125rem;
    font-weight: 600;
    color: var(--tool-text-1);
    margin: 0 0 0.2rem;
}

.rt-step-desc {
    font-size: 0.7rem;
    color: var(--tool-text-2);
    margin: 0 0 0.4rem;
    line-height: 1.5;
}

.rt-step-code {
    font-family: var(--tool-font-mono);
    font-size: 0.7rem;
    color: var(--tool-text-2);
    background: var(--tool-code-bg);
    border: 1px solid var(--tool-code-border);
    border-radius: 5px;
    padding: 0.25rem 0.5rem;
    display: block;
    word-break: break-all;
}

/* ─── Education ──────────────────────────────────────────────────── */

.rt-edu {
    background: var(--tool-surface);
    border: 1px solid var(--tool-border);
    border-radius: 14px;
    padding: 1.25rem;
}

.rt-edu-heading {
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--tool-text-2);
    margin: 0 0 1rem;
}

.rt-edu-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.75rem;
}

@media (max-width: 520px) {
    .rt-edu-grid {
        grid-template-columns: 1fr;
    }
}

.rt-edu-card {
    padding: 0.875rem;
    background: var(--tool-card-bg);
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-md);
    display: flex;
    flex-direction: column;
    gap: 0.375rem;
}

.rt-edu-icon {
    width: 2rem;
    height: 2rem;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 0.25rem;
}
.rt-edu-icon--accent {
    background: var(--tool-accent-dim);
    color: var(--tool-accent);
    border: 1px solid var(--tool-accent-border);
}
.rt-edu-icon--warn {
    background: var(--tool-warn-dim);
    color: var(--tool-warn);
    border: 1px solid var(--tool-warn-border);
}
.rt-edu-icon--success {
    background: var(--tool-success-dim);
    color: var(--tool-success);
    border: 1px solid var(--tool-success-border);
}
.rt-edu-icon--danger {
    background: var(--tool-danger-dim);
    color: var(--tool-danger);
    border: 1px solid var(--tool-danger-border);
}

.rt-edu-card-title {
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--tool-text-1);
    margin: 0;
    line-height: 1.3;
}

.rt-edu-card-body {
    font-size: 0.7rem;
    color: var(--tool-text-2);
    margin: 0;
    line-height: 1.55;
}

/* ─── Transitions ────────────────────────────────────────────────── */

.rt-reveal-enter-active {
    transition:
        opacity 0.25s ease,
        transform 0.25s ease;
}
.rt-reveal-leave-active {
    transition:
        opacity 0.2s ease,
        transform 0.2s ease;
}
.rt-reveal-enter-from {
    opacity: 0;
    transform: translateY(-8px);
}
.rt-reveal-leave-to {
    opacity: 0;
    transform: translateY(-4px);
}
</style>
