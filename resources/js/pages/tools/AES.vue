<template>
    <Head>
        <title>AES Encryption Lab | Saaz Academy</title>
        <meta
            name="description"
            content="Encrypt and decrypt with AES-CBC, ECB, CTR, and GCM — 128, 192, and 256-bit keys. Follow every cryptographic step."
        />
    </Head>

    <div class="aes-shell">
        <!-- Header -->
        <header class="aes-header">
            <div class="aes-badge">
                <Icon name="lock" class="h-3 w-3" />
                <span>Symmetric Encryption Lab</span>
            </div>
            <h1 class="aes-title">AES Encryption Lab</h1>
            <p class="aes-subtitle">
                Generate a key and IV, encrypt on the left, decrypt on the right — CBC, ECB, CTR, and GCM with 128 / 192 / 256-bit keys.
            </p>
        </header>

        <!-- ECB Warning Banner -->
        <Transition name="aes-warn">
            <div v-if="encryptMode === 'ECB' || decryptMode === 'ECB'" class="aes-warning">
                <div class="aes-warning-icon">
                    <Icon name="shield-alert" class="h-4 w-4" />
                </div>
                <div>
                    <p class="aes-warning-title">ECB mode is insecure</p>
                    <p class="aes-warning-body">ECB repeats patterns in ciphertext. Use only for learning — prefer CBC or GCM in production.</p>
                </div>
            </div>
        </Transition>

        <!-- Two-column Encrypt / Decrypt layout -->
        <div class="aes-columns">
            <!-- ═══════════ ENCRYPT PANEL ═══════════ -->
            <div class="aes-panel aes-panel--e">
                <div class="aes-panel-head">
                    <div class="aes-panel-icon aes-panel-icon--e">
                        <Icon name="lock" class="h-4 w-4" />
                    </div>
                    <div>
                        <h2 class="aes-panel-title">Encrypt</h2>
                        <p class="aes-panel-desc">Enter plaintext, configure key / IV, then encrypt.</p>
                    </div>
                </div>

                <!-- Plaintext -->
                <div class="aes-field">
                    <div class="aes-field-header">
                        <label class="aes-label">Plaintext</label>
                        <span class="aes-meta">{{ encryptPlaintext.length }} chars</span>
                    </div>
                    <textarea
                        v-model="encryptPlaintext"
                        class="aes-textarea"
                        placeholder="Message to encrypt…"
                        rows="4"
                        autocomplete="off"
                        spellcheck="false"
                    />
                </div>

                <!-- Cipher Mode -->
                <div class="aes-field">
                    <label class="aes-label">Cipher Mode</label>
                    <div class="aes-segments">
                        <button
                            v-for="m in ['CBC', 'GCM', 'CTR', 'ECB'] as const"
                            :key="m"
                            :class="['aes-segment', encryptMode === m && 'aes-segment--on aes-segment--e']"
                            @click="setEncryptMode(m)"
                        >
                            {{ m }}
                        </button>
                    </div>
                </div>

                <!-- Padding -->
                <div class="aes-field">
                    <label class="aes-label">Padding</label>
                    <div class="aes-segments">
                        <button
                            v-for="p in ['PKCS7', 'NONE'] as const"
                            :key="p"
                            :class="[
                                'aes-segment',
                                encryptPadding === p && 'aes-segment--on aes-segment--e',
                                (encryptMode === 'CTR' || encryptMode === 'GCM') && 'aes-segment--dim',
                            ]"
                            :disabled="encryptMode === 'CTR' || encryptMode === 'GCM'"
                            @click="encryptPadding = p"
                        >
                            {{ p }}
                        </button>
                    </div>
                    <p v-if="encryptMode === 'CTR' || encryptMode === 'GCM'" class="aes-hint">CTR and GCM modes require NONE padding.</p>
                </div>

                <!-- Key Size -->
                <div class="aes-field">
                    <label class="aes-label">Key Size</label>
                    <div class="aes-segments">
                        <button
                            v-for="size in [128, 192, 256] as const"
                            :key="size"
                            :class="['aes-segment', encryptKeySize === size && 'aes-segment--on aes-segment--e']"
                            @click="encryptKeySize = size"
                        >
                            {{ size }}-bit
                        </button>
                    </div>
                </div>

                <!-- Secret Key -->
                <div class="aes-field">
                    <div class="aes-field-header">
                        <label class="aes-label">Secret Key</label>
                        <div class="aes-field-tools">
                            <button class="aes-ghost-btn" @click="fillEncryptKey">Generate</button>
                            <select v-model="encryptKeyFormat" class="aes-select">
                                <option value="hex">hex</option>
                                <option value="base64">base64</option>
                                <option value="plaintext">text</option>
                            </select>
                        </div>
                    </div>
                    <input
                        v-model="encryptKey"
                        type="text"
                        class="aes-input"
                        placeholder="Paste or generate key…"
                        spellcheck="false"
                        autocomplete="off"
                    />
                </div>

                <!-- IV (hidden for ECB) -->
                <div v-if="encryptMode !== 'ECB'" class="aes-field">
                    <div class="aes-field-header">
                        <label class="aes-label">Initialization Vector</label>
                        <div class="aes-field-tools">
                            <button class="aes-ghost-btn" @click="fillEncryptIv">Generate</button>
                            <select v-model="encryptIvFormat" class="aes-select">
                                <option value="hex">hex</option>
                                <option value="base64">base64</option>
                                <option value="plaintext">text</option>
                            </select>
                        </div>
                    </div>
                    <input
                        v-model="encryptIv"
                        type="text"
                        class="aes-input"
                        placeholder="Paste or generate IV…"
                        spellcheck="false"
                        autocomplete="off"
                    />
                </div>

                <!-- Output Format -->
                <div class="aes-field">
                    <label class="aes-label">Output Format</label>
                    <div class="aes-segments">
                        <button
                            v-for="fmt in ['base64', 'hex'] as const"
                            :key="fmt"
                            :class="['aes-segment', encryptOutputFormat === fmt && 'aes-segment--on aes-segment--e']"
                            @click="encryptOutputFormat = fmt"
                        >
                            {{ fmt }}
                        </button>
                    </div>
                </div>

                <!-- CTA -->
                <div class="aes-cta">
                    <button class="aes-action-btn aes-action-btn--e" :disabled="loadingEncrypt" @click="performEncryption">
                        <Icon v-if="loadingEncrypt" name="loader-2" class="h-4 w-4 animate-spin" />
                        <Icon v-else name="lock" class="h-4 w-4" />
                        {{ loadingEncrypt ? 'Encrypting…' : 'Encrypt' }}
                    </button>
                </div>

                <!-- Encrypt Result -->
                <Transition name="aes-reveal">
                    <div v-if="encryptResult" class="aes-result aes-result--e">
                        <div class="aes-result-row">
                            <div class="aes-result-label">
                                <Icon name="lock" class="h-3.5 w-3.5" />
                                Ciphertext <span class="aes-result-fmt">({{ encryptOutputFormat }})</span>
                            </div>
                            <button class="aes-ghost-btn" @click="copyText(encryptCiphertextDisplay, 'ct-copy')">
                                <Icon :name="flash['ct-copy'] ? 'check' : 'copy'" class="h-3.5 w-3.5" />
                                {{ flash['ct-copy'] ? 'Copied!' : 'Copy' }}
                            </button>
                        </div>
                        <textarea :value="encryptCiphertextDisplay" readonly class="aes-textarea aes-textarea--out aes-textarea--e" rows="3" />
                        <div class="aes-cta" style="margin-top: 0.5rem">
                            <button class="aes-action-btn aes-action-btn--send" @click="sendToDecrypt">
                                <Icon name="send" class="h-4 w-4" />
                                Send to Decrypt
                            </button>
                        </div>
                    </div>
                </Transition>
            </div>

            <!-- ═══════════ DECRYPT PANEL ═══════════ -->
            <div class="aes-panel aes-panel--d">
                <div class="aes-panel-head">
                    <div class="aes-panel-icon aes-panel-icon--d">
                        <Icon name="unlock" class="h-4 w-4" />
                    </div>
                    <div>
                        <h2 class="aes-panel-title">Decrypt</h2>
                        <p class="aes-panel-desc">Use the same key, IV, mode, and padding to recover plaintext.</p>
                    </div>
                </div>

                <!-- Ciphertext -->
                <div class="aes-field">
                    <div class="aes-field-header">
                        <label class="aes-label">Ciphertext</label>
                        <button
                            class="aes-tamper-btn"
                            :disabled="!decryptCiphertext"
                            title="Flip one byte to simulate a tampering attack. GCM will reject it; CBC will produce garbled output."
                            @click="tamperCiphertext"
                        >
                            <Icon name="zap" class="h-3.5 w-3.5" />Tamper
                        </button>
                    </div>
                    <textarea
                        v-model="decryptCiphertext"
                        class="aes-textarea"
                        :class="isTampered && 'aes-textarea--tampered'"
                        placeholder="Ciphertext auto-fills after Send, or paste manually…"
                        rows="4"
                        spellcheck="false"
                    />
                    <Transition name="aes-reveal">
                        <div v-if="isTampered" class="aes-tamper-notice">
                            <Icon name="alert-triangle" class="h-4 w-4 shrink-0" />
                            <div>
                                <p class="aes-tamper-title">Ciphertext tampered</p>
                                <p class="aes-tamper-body">
                                    One byte was flipped. GCM will fail authentication; CBC will produce garbled output. Press Decrypt to observe.
                                </p>
                            </div>
                        </div>
                    </Transition>
                </div>

                <!-- Ciphertext Format -->
                <div class="aes-field">
                    <label class="aes-label">Ciphertext Format</label>
                    <div class="aes-segments">
                        <button
                            v-for="fmt in ['base64', 'hex'] as const"
                            :key="fmt"
                            :class="['aes-segment', decryptCiphertextFormat === fmt && 'aes-segment--on aes-segment--d']"
                            @click="decryptCiphertextFormat = fmt"
                        >
                            {{ fmt }}
                        </button>
                    </div>
                </div>

                <!-- Cipher Mode -->
                <div class="aes-field">
                    <label class="aes-label">Cipher Mode</label>
                    <div class="aes-segments">
                        <button
                            v-for="m in ['CBC', 'GCM', 'CTR', 'ECB'] as const"
                            :key="m"
                            :class="['aes-segment', decryptMode === m && 'aes-segment--on aes-segment--d']"
                            @click="setDecryptMode(m)"
                        >
                            {{ m }}
                        </button>
                    </div>
                </div>

                <!-- Padding -->
                <div class="aes-field">
                    <label class="aes-label">Padding</label>
                    <div class="aes-segments">
                        <button
                            v-for="p in ['PKCS7', 'NONE'] as const"
                            :key="p"
                            :class="[
                                'aes-segment',
                                decryptPadding === p && 'aes-segment--on aes-segment--d',
                                (decryptMode === 'CTR' || decryptMode === 'GCM') && 'aes-segment--dim',
                            ]"
                            :disabled="decryptMode === 'CTR' || decryptMode === 'GCM'"
                            @click="decryptPadding = p"
                        >
                            {{ p }}
                        </button>
                    </div>
                </div>

                <!-- Key Size -->
                <div class="aes-field">
                    <label class="aes-label">Key Size</label>
                    <div class="aes-segments">
                        <button
                            v-for="size in [128, 192, 256] as const"
                            :key="size"
                            :class="['aes-segment', decryptKeySize === size && 'aes-segment--on aes-segment--d']"
                            @click="decryptKeySize = size"
                        >
                            {{ size }}-bit
                        </button>
                    </div>
                </div>

                <!-- Secret Key -->
                <div class="aes-field">
                    <div class="aes-field-header">
                        <label class="aes-label">Secret Key</label>
                        <select v-model="decryptKeyFormat" class="aes-select">
                            <option value="hex">hex</option>
                            <option value="base64">base64</option>
                            <option value="plaintext">text</option>
                        </select>
                    </div>
                    <input
                        v-model="decryptKey"
                        type="text"
                        class="aes-input"
                        placeholder="Same key as encryption…"
                        spellcheck="false"
                        autocomplete="off"
                    />
                </div>

                <!-- IV (hidden for ECB) -->
                <div v-if="decryptMode !== 'ECB'" class="aes-field">
                    <div class="aes-field-header">
                        <label class="aes-label">Initialization Vector</label>
                        <select v-model="decryptIvFormat" class="aes-select">
                            <option value="hex">hex</option>
                            <option value="base64">base64</option>
                            <option value="plaintext">text</option>
                        </select>
                    </div>
                    <input
                        v-model="decryptIv"
                        type="text"
                        class="aes-input"
                        placeholder="Same IV as encryption…"
                        spellcheck="false"
                        autocomplete="off"
                    />
                </div>

                <!-- Output Format -->
                <div class="aes-field">
                    <label class="aes-label">Output Format</label>
                    <div class="aes-segments">
                        <button
                            v-for="fmt in ['plaintext', 'base64'] as const"
                            :key="fmt"
                            :class="['aes-segment', decryptOutputFormat === fmt && 'aes-segment--on aes-segment--d']"
                            @click="decryptOutputFormat = fmt"
                        >
                            {{ fmt }}
                        </button>
                    </div>
                </div>

                <!-- CTA -->
                <div class="aes-cta">
                    <button class="aes-action-btn aes-action-btn--d" :disabled="loadingDecrypt" @click="performDecryption">
                        <Icon v-if="loadingDecrypt" name="loader-2" class="h-4 w-4 animate-spin" />
                        <Icon v-else name="unlock" class="h-4 w-4" />
                        {{ loadingDecrypt ? 'Decrypting…' : 'Decrypt' }}
                    </button>
                </div>

                <!-- Decrypt Result -->
                <Transition name="aes-reveal">
                    <div v-if="decryptResult !== null" :class="['aes-result', decryptResult.success ? 'aes-result--success' : 'aes-result--fail']">
                        <div class="aes-outcome">
                            <div :class="['aes-outcome-icon', decryptResult.success ? 'aes-outcome-icon--ok' : 'aes-outcome-icon--fail']">
                                <Icon :name="decryptResult.success ? 'check' : 'x'" class="h-4 w-4" />
                            </div>
                            <div>
                                <p class="aes-outcome-title">{{ decryptResult.success ? 'Decrypted Successfully' : 'Decryption Failed' }}</p>
                                <p class="aes-outcome-msg">
                                    {{
                                        decryptResult.success
                                            ? 'Ciphertext decrypted successfully.'
                                            : decryptResult.message || 'Check that the key, IV, mode, and padding all match encryption.'
                                    }}
                                </p>
                            </div>
                        </div>
                        <template v-if="decryptResult.success">
                            <div class="aes-result-row" style="margin-top: 0.875rem">
                                <div class="aes-result-label">
                                    <Icon name="unlock" class="h-3.5 w-3.5" />
                                    Decrypted Plaintext
                                </div>
                                <button class="aes-ghost-btn" @click="copyText(decryptPlaintextDisplay, 'pt-copy')">
                                    <Icon :name="flash['pt-copy'] ? 'check' : 'copy'" class="h-3.5 w-3.5" />
                                    {{ flash['pt-copy'] ? 'Copied!' : 'Copy' }}
                                </button>
                            </div>
                            <textarea :value="decryptPlaintextDisplay" readonly class="aes-textarea aes-textarea--out aes-textarea--d" rows="3" />
                        </template>
                    </div>
                </Transition>
            </div>
        </div>

        <!-- ═══════════ STEP VISUALIZER ═══════════ -->
        <Transition name="aes-reveal">
            <div v-if="encryptResult || (decryptResult && decryptResult.success)" class="aes-steps-section">
                <div class="aes-steps-header">
                    <div class="aes-steps-icon">
                        <Icon name="git-branch" class="h-4 w-4" />
                    </div>
                    <div>
                        <h2 class="aes-steps-title">Step-by-Step Visualization</h2>
                        <p class="aes-steps-desc">Follow the AES cryptographic flow from plaintext to ciphertext and back.</p>
                    </div>
                </div>

                <div class="aes-steps-layout">
                    <!-- Encrypt Steps -->
                    <div class="aes-steps-col">
                        <div class="aes-steps-col-head aes-steps-col-head--e"><Icon name="lock" class="h-3.5 w-3.5" />Encrypting</div>
                        <template v-if="encryptResult && encryptResult.steps">
                            <div v-for="(step, i) in encryptResult.steps" :key="step.number" class="aes-step">
                                <div class="aes-step-track">
                                    <div class="aes-step-num aes-step-num--e">{{ step.number }}</div>
                                    <div v-if="i < encryptResult.steps.length - 1" class="aes-step-line aes-step-line--e" />
                                </div>
                                <div class="aes-step-card aes-step-card--e">
                                    <p class="aes-step-title">{{ step.title }}</p>
                                    <p class="aes-step-desc">{{ step.description }}</p>
                                    <div v-if="step.input" class="aes-step-io">
                                        <span class="aes-io-tag">In</span>
                                        <code class="aes-io-code aes-io-code--trunc">{{ step.input }}</code>
                                    </div>
                                    <div class="aes-step-io">
                                        <span class="aes-io-tag">Out</span>
                                        <code
                                            :class="[
                                                'aes-io-code aes-io-code--e',
                                                i === encryptResult.steps.length - 1 ? 'aes-io-code--wrap' : 'aes-io-code--trunc',
                                            ]"
                                            >{{ step.output }}</code
                                        >
                                    </div>
                                </div>
                            </div>
                        </template>
                        <p v-else class="aes-steps-empty">Encrypt a message to see the steps.</p>
                    </div>

                    <!-- Transmission -->
                    <div class="aes-steps-mid">
                        <div class="aes-steps-mid-line" />
                        <div class="aes-transmit-badge">
                            <Icon name="send" class="h-3.5 w-3.5" />
                            Transmit Ciphertext
                        </div>
                        <div class="aes-steps-mid-line" />
                    </div>

                    <!-- Decrypt Steps -->
                    <div class="aes-steps-col">
                        <div class="aes-steps-col-head aes-steps-col-head--d"><Icon name="unlock" class="h-3.5 w-3.5" />Decrypting</div>
                        <template v-if="decryptResult && decryptResult.success && decryptResult.steps">
                            <div v-for="(step, i) in decryptResult.steps" :key="step.number" class="aes-step">
                                <div class="aes-step-track">
                                    <div :class="['aes-step-num', i === decryptResult.steps.length - 1 ? 'aes-step-num--ok' : 'aes-step-num--d']">
                                        {{ step.number }}
                                    </div>
                                    <div v-if="i < decryptResult.steps.length - 1" class="aes-step-line aes-step-line--d" />
                                </div>
                                <div :class="['aes-step-card', i === decryptResult.steps.length - 1 ? 'aes-step-card--ok' : 'aes-step-card--d']">
                                    <p class="aes-step-title">{{ step.title }}</p>
                                    <p class="aes-step-desc">{{ step.description }}</p>
                                    <div v-if="step.input" class="aes-step-io">
                                        <span class="aes-io-tag">In</span>
                                        <code class="aes-io-code aes-io-code--trunc">{{ step.input }}</code>
                                    </div>
                                    <div class="aes-step-io">
                                        <span class="aes-io-tag">Out</span>
                                        <code
                                            :class="[
                                                'aes-io-code',
                                                i === decryptResult.steps.length - 1
                                                    ? 'aes-io-code--ok aes-io-code--wrap'
                                                    : 'aes-io-code--d aes-io-code--trunc',
                                            ]"
                                            >{{ step.output }}</code
                                        >
                                    </div>
                                </div>
                            </div>
                        </template>
                        <p v-else class="aes-steps-empty">Decrypt a message to see the steps.</p>
                    </div>
                </div>
            </div>
        </Transition>

        <!-- Toast: Error -->
        <Transition name="aes-toast">
            <div v-if="errorMsg" class="aes-toast aes-toast--error">
                <Icon name="alert-circle" class="h-4 w-4 shrink-0" />
                <span class="flex-1">{{ errorMsg }}</span>
                <button class="aes-toast-close" @click="errorMsg = null"><Icon name="x" class="h-3.5 w-3.5" /></button>
            </div>
        </Transition>

        <!-- Toast: Success -->
        <Transition name="aes-toast">
            <div v-if="successMsg" class="aes-toast aes-toast--success">
                <Icon name="check-circle" class="h-4 w-4 shrink-0" />
                <span class="flex-1">{{ successMsg }}</span>
                <button class="aes-toast-close" @click="successMsg = null"><Icon name="x" class="h-3.5 w-3.5" /></button>
            </div>
        </Transition>
    </div>
</template>

<script setup lang="ts">
import Icon from '@/components/Icon.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { route } from 'ziggy-js';

defineOptions({ layout: AppLayout });

// ─── Flash state ─────────────────────────────────────────────────────────────

const flash = ref<Record<string, boolean>>({});
const flashButton = (key: string, ms = 2000) => {
    flash.value = { ...flash.value, [key]: true };
    setTimeout(() => {
        const next = { ...flash.value };
        delete next[key];
        flash.value = next;
    }, ms);
};

// ─── Types ────────────────────────────────────────────────────────────────────

type AesMode = 'CBC' | 'ECB' | 'CTR' | 'GCM';
type PadKind = 'PKCS7' | 'NONE';
type MatFmt = 'hex' | 'base64' | 'plaintext';
type OutFmt = 'base64' | 'hex';
type DecOutFmt = 'plaintext' | 'base64';
type Step = { number: number; title: string; description: string; input?: string; output: string };

// ─── Encrypt state ────────────────────────────────────────────────────────────

const encryptPlaintext = ref('');
const encryptKey = ref('');
const encryptIv = ref('');
const encryptKeySize = ref<128 | 192 | 256>(128);
const encryptMode = ref<AesMode>('CBC');
const encryptPadding = ref<PadKind>('PKCS7');
const encryptKeyFormat = ref<MatFmt>('hex');
const encryptIvFormat = ref<MatFmt>('hex');
const encryptOutputFormat = ref<OutFmt>('base64');
const loadingEncrypt = ref(false);
const encryptResult = ref<null | {
    ciphertext: string;
    ciphertext_base64: string;
    ciphertext_hex: string;
    steps: Step[];
}>(null);

const encryptCiphertextDisplay = computed(() =>
    encryptOutputFormat.value === 'hex' ? (encryptResult.value?.ciphertext_hex ?? '') : (encryptResult.value?.ciphertext_base64 ?? ''),
);

// ─── Decrypt state ────────────────────────────────────────────────────────────

const decryptCiphertext = ref('');
const decryptCiphertextFormat = ref<OutFmt>('base64');
const decryptKey = ref('');
const decryptIv = ref('');
const decryptKeySize = ref<128 | 192 | 256>(128);
const decryptMode = ref<AesMode>('CBC');
const decryptPadding = ref<PadKind>('PKCS7');
const decryptKeyFormat = ref<MatFmt>('hex');
const decryptIvFormat = ref<MatFmt>('hex');
const decryptOutputFormat = ref<DecOutFmt>('plaintext');
const loadingDecrypt = ref(false);
const isTampered = ref(false);
const decryptResult = ref<null | {
    success: boolean;
    message?: string;
    plaintext: string;
    plaintext_base64: string;
    steps: Step[];
}>(null);

const decryptPlaintextDisplay = computed(() =>
    decryptOutputFormat.value === 'base64' ? (decryptResult.value?.plaintext_base64 ?? '') : (decryptResult.value?.plaintext ?? ''),
);

// ─── Notifications ────────────────────────────────────────────────────────────

const errorMsg = ref<string | null>(null);
const successMsg = ref<string | null>(null);

// ─── Mode watchers ────────────────────────────────────────────────────────────

const setEncryptMode = (m: AesMode) => {
    encryptMode.value = m;
    if (m === 'CTR' || m === 'GCM') encryptPadding.value = 'NONE';
};
const setDecryptMode = (m: AesMode) => {
    decryptMode.value = m;
    if (m === 'CTR' || m === 'GCM') decryptPadding.value = 'NONE';
};

// ─── Helpers ──────────────────────────────────────────────────────────────────

const bytesToHex = (arr: Uint8Array): string =>
    Array.from(arr)
        .map((b) => b.toString(16).padStart(2, '0'))
        .join('');

const randomBytes = (n: number): Uint8Array => {
    const arr = new Uint8Array(n);
    crypto.getRandomValues(arr);
    return arr;
};

const csrfToken = () => (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content ?? '';

const post = (routeName: string, body: Record<string, unknown>) =>
    fetch(route(routeName), {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken() },
        body: JSON.stringify(body),
    });

const copyText = async (text: string, key: string) => {
    try {
        await navigator.clipboard.writeText(text);
        flashButton(key);
    } catch {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.cssText = 'position:fixed;opacity:0';
        document.body.appendChild(ta);
        ta.select();
        try {
            document.execCommand('copy');
            flashButton(key);
        } catch {
            errorMsg.value = 'Clipboard copy failed.';
        } finally {
            document.body.removeChild(ta);
        }
    }
};

// ─── Key / IV generation ──────────────────────────────────────────────────────

const fillEncryptKey = () => {
    const raw = randomBytes(encryptKeySize.value / 8);
    encryptKey.value = encryptKeyFormat.value === 'hex' ? bytesToHex(raw) : btoa(String.fromCharCode(...raw));
};

const fillEncryptIv = () => {
    const raw = randomBytes(16);
    encryptIv.value = encryptIvFormat.value === 'hex' ? bytesToHex(raw) : btoa(String.fromCharCode(...raw));
};

// ─── Encryption ───────────────────────────────────────────────────────────────

const performEncryption = async () => {
    if (!encryptPlaintext.value.trim()) {
        errorMsg.value = 'Please enter a message.';
        return;
    }
    if (!encryptKey.value.trim()) {
        errorMsg.value = 'Please enter or generate a key.';
        return;
    }

    loadingEncrypt.value = true;
    errorMsg.value = null;
    encryptResult.value = null;

    try {
        const res = await post('tools.aes.encrypt', {
            plaintext: encryptPlaintext.value,
            key: encryptKey.value,
            key_format: encryptKeyFormat.value,
            iv: encryptMode.value === 'ECB' ? '' : encryptIv.value,
            iv_format: encryptIvFormat.value,
            key_size: encryptKeySize.value,
            mode: encryptMode.value,
            padding: encryptPadding.value,
            output_format: encryptOutputFormat.value,
        });
        const data = await res.json();
        if (!res.ok || !data.success) throw new Error(data.message || data.errors?.key?.[0] || data.errors?.iv?.[0] || 'Encryption failed.');
        encryptResult.value = data.data;
        successMsg.value = 'Message encrypted successfully.';
    } catch (e) {
        errorMsg.value = e instanceof Error ? e.message : 'Encryption failed.';
    } finally {
        loadingEncrypt.value = false;
    }
};

// ─── Send to decrypt ──────────────────────────────────────────────────────────

const sendToDecrypt = () => {
    if (!encryptResult.value) return;
    decryptCiphertext.value = encryptCiphertextDisplay.value;
    decryptCiphertextFormat.value = encryptOutputFormat.value;
    decryptMode.value = encryptMode.value;
    decryptPadding.value = encryptPadding.value;
    decryptKeySize.value = encryptKeySize.value;
    decryptKey.value = encryptKey.value;
    decryptKeyFormat.value = encryptKeyFormat.value;
    decryptIv.value = encryptIv.value;
    decryptIvFormat.value = encryptIvFormat.value;
    isTampered.value = false;
    decryptResult.value = null;
    successMsg.value = 'Ciphertext and parameters sent to Decryptor panel.';
};

// ─── Tamper ───────────────────────────────────────────────────────────────────

const tamperCiphertext = () => {
    if (!decryptCiphertext.value) return;
    const chars = decryptCiphertext.value.split('');
    const idx = Math.floor(chars.length / 2);
    chars[idx] = chars[idx] === 'A' ? 'B' : 'A';
    decryptCiphertext.value = chars.join('');
    isTampered.value = true;
    decryptResult.value = null;
    errorMsg.value = 'Ciphertext tampered! Decryption will fail — AES integrity check demonstrates the importance of authenticated modes (GCM).';
};

// ─── Decryption ───────────────────────────────────────────────────────────────

const performDecryption = async () => {
    if (!decryptCiphertext.value.trim()) {
        errorMsg.value = 'Please enter ciphertext.';
        return;
    }
    if (!decryptKey.value.trim()) {
        errorMsg.value = 'Please enter the decryption key.';
        return;
    }

    loadingDecrypt.value = true;
    errorMsg.value = null;
    decryptResult.value = null;

    try {
        const res = await post('tools.aes.decrypt', {
            ciphertext: decryptCiphertext.value,
            ciphertext_format: decryptCiphertextFormat.value,
            key: decryptKey.value,
            key_format: decryptKeyFormat.value,
            iv: decryptMode.value === 'ECB' ? '' : decryptIv.value,
            iv_format: decryptIvFormat.value,
            key_size: decryptKeySize.value,
            mode: decryptMode.value,
            padding: decryptPadding.value,
            output_format: decryptOutputFormat.value,
        });
        const data = await res.json();
        if (!res.ok || !data.success) {
            decryptResult.value = { success: false, message: data.message || 'Decryption failed.', plaintext: '', plaintext_base64: '', steps: [] };
            return;
        }
        decryptResult.value = { success: true, ...data.data };
        successMsg.value = 'Message decrypted successfully.';
    } catch (e) {
        decryptResult.value = {
            success: false,
            message: e instanceof Error ? e.message : 'Decryption failed.',
            plaintext: '',
            plaintext_base64: '',
            steps: [],
        };
    } finally {
        loadingDecrypt.value = false;
    }
};
</script>

<style scoped>
/* ─── Shell ──────────────────────────────────────────────────────── */

.aes-shell {
    max-width: 1080px;
    margin: 0 auto;
    padding-bottom: 3rem;
}

/* ─── Header ─────────────────────────────────────────────────────── */

.aes-header {
    margin-bottom: 2rem;
}

.aes-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--tool-accent);
    background: var(--tool-accent-dim);
    border: 1px solid var(--tool-accent-border);
    border-radius: var(--tool-r-pill);
    padding: 0.25rem 0.625rem;
    margin-bottom: 0.875rem;
}

.aes-title {
    font-size: 1.75rem;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--tool-text-1);
    margin: 0 0 0.5rem;
    line-height: 1.2;
}

.aes-subtitle {
    font-size: 0.875rem;
    color: var(--tool-text-2);
    line-height: 1.6;
    max-width: 600px;
    margin: 0;
}

/* ─── ECB Warning ────────────────────────────────────────────────── */

.aes-warning {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    border-radius: var(--tool-r-md);
    border: 1px solid var(--tool-warn-border);
    background: var(--tool-warn-dim);
    padding: 0.875rem 1rem;
    margin-bottom: 1.25rem;
}

.aes-warning-icon {
    color: var(--tool-enc);
    flex-shrink: 0;
    margin-top: 1px;
}

.aes-warning-title {
    font-size: 0.8125rem;
    font-weight: 600;
    color: var(--tool-enc-text);
    margin: 0 0 0.2rem;
}

.aes-warning-body {
    font-size: 0.75rem;
    color: var(--tool-warn-text);
    opacity: 0.75;
    margin: 0;
}

/* ─── Column layout ──────────────────────────────────────────────── */

.aes-columns {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.25rem;
    align-items: start;
}

@media (min-width: 960px) {
    .aes-columns {
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }
}

/* ─── Panel ──────────────────────────────────────────────────────── */

.aes-panel {
    background: var(--tool-surface);
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-lg);
    padding: 1.5rem;
    display: flex;
    flex-direction: column;
    gap: 1.125rem;
    border-left-width: 3px;
}

.aes-panel--e {
    border-left-color: var(--tool-enc-border);
}
.aes-panel--d {
    border-left-color: var(--tool-dec-border);
}

.aes-panel-head {
    display: flex;
    align-items: flex-start;
    gap: 0.875rem;
}

.aes-panel-icon {
    width: 2.25rem;
    height: 2.25rem;
    border-radius: var(--tool-r-md);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.aes-panel-icon--e {
    background: var(--tool-enc-dim);
    color: var(--tool-enc);
    border: 1px solid var(--tool-enc-border);
}

.aes-panel-icon--d {
    background: var(--tool-dec-dim);
    color: var(--tool-dec);
    border: 1px solid var(--tool-dec-border);
}

.aes-panel-title {
    font-size: 1rem;
    font-weight: 700;
    color: var(--tool-text-1);
    margin: 0 0 0.2rem;
}

.aes-panel-desc {
    font-size: 0.75rem;
    color: var(--tool-text-2);
    margin: 0;
    line-height: 1.5;
}

/* ─── Fields ─────────────────────────────────────────────────────── */

.aes-field {
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
}

.aes-field-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.aes-field-tools {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.aes-label {
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: var(--tool-text-2);
}

.aes-meta {
    font-size: 0.7rem;
    color: var(--tool-text-3);
    font-family: var(--tool-font-mono);
}

.aes-hint {
    font-size: 0.7rem;
    color: var(--tool-text-3);
    margin: 0;
}

/* ─── Inputs ─────────────────────────────────────────────────────── */

.aes-input,
.aes-textarea {
    width: 100%;
    background: var(--tool-input-bg);
    border: 1px solid var(--tool-input-border);
    border-radius: var(--tool-r-md);
    padding: 0.625rem 0.75rem;
    font-family: var(--tool-font-mono);
    font-size: 0.78rem;
    color: var(--tool-text-1);
    outline: none;
    transition:
        border-color 0.15s,
        box-shadow 0.15s;
    caret-color: var(--tool-accent);
    box-sizing: border-box;
}

.aes-input::placeholder,
.aes-textarea::placeholder {
    color: var(--tool-text-3);
    font-size: 0.72rem;
}

.aes-input:focus,
.aes-textarea:focus {
    border-color: var(--tool-border-strong);
    box-shadow: var(--tool-input-focus-ring);
}

.aes-textarea {
    resize: vertical;
    line-height: 1.5;
}

.aes-textarea--out {
    resize: none;
    cursor: default;
    background: var(--tool-code-bg);
    border-color: var(--tool-code-border);
    margin-top: 0.375rem;
}

.aes-textarea--e {
    color: var(--tool-enc-text);
}
.aes-textarea--d {
    color: var(--tool-ok-text);
}
.aes-textarea--tampered {
    border-color: var(--tool-danger-border);
    background: var(--tool-danger-dim);
}

/* ─── Segmented controls ─────────────────────────────────────────── */

.aes-segments {
    display: flex;
    background: var(--tool-seg-bg);
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-md);
    padding: 3px;
    gap: 2px;
}

.aes-segment {
    flex: 1;
    padding: 0.375rem 0.5rem;
    border-radius: 7px;
    border: none;
    background: transparent;
    font-size: 0.75rem;
    font-weight: 500;
    color: var(--tool-text-2);
    cursor: pointer;
    transition: all 0.15s;
    white-space: nowrap;
}

.aes-segment:hover:not(:disabled):not(.aes-segment--on) {
    color: var(--tool-text-1);
    background: var(--tool-surface-hover);
}

.aes-segment--on {
    box-shadow: var(--tool-seg-shadow);
    color: var(--tool-text-1);
}

.aes-segment--on.aes-segment--e {
    background: var(--tool-enc-dim);
    color: var(--tool-enc-text);
}

.aes-segment--on.aes-segment--d {
    background: var(--tool-dec-dim);
    color: var(--tool-dec-text);
}

.aes-segment--dim {
    opacity: 0.4;
    cursor: not-allowed;
}

/* ─── Select ─────────────────────────────────────────────────────── */

.aes-select {
    font-size: 0.7rem;
    background: var(--tool-input-bg);
    border: 1px solid var(--tool-input-border);
    border-radius: var(--tool-r-sm);
    padding: 0.25rem 0.5rem;
    color: var(--tool-text-2);
    outline: none;
    cursor: pointer;
    transition: border-color 0.15s;
}

.aes-select:hover {
    border-color: var(--tool-border-strong);
}

/* ─── Ghost button ───────────────────────────────────────────────── */

.aes-ghost-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    font-size: 0.7rem;
    font-weight: 500;
    color: var(--tool-accent);
    background: transparent;
    border: none;
    cursor: pointer;
    padding: 0.2rem 0.4rem;
    border-radius: 5px;
    transition:
        background 0.15s,
        color 0.15s;
}

.aes-ghost-btn:hover {
    background: var(--tool-accent-dim);
}

/* ─── CTA ────────────────────────────────────────────────────────── */

.aes-cta {
    display: flex;
    justify-content: flex-end;
    padding-top: 0.125rem;
}

.aes-action-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.625rem 1.25rem;
    border: none;
    border-radius: var(--tool-r-md);
    font-size: 0.875rem;
    font-weight: 600;
    cursor: pointer;
    transition:
        background 0.15s,
        transform 0.12s,
        box-shadow 0.15s;
}

.aes-action-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    transform: none !important;
    box-shadow: none !important;
}

.aes-action-btn--e {
    background: var(--tool-enc);
    color: var(--tool-enc-btn-text);
    box-shadow: var(--tool-btn-enc-shadow);
}
.aes-action-btn--e:hover:not(:disabled) {
    background: var(--tool-enc-hover);
    transform: translateY(-1px);
    box-shadow: var(--tool-btn-enc-hover-shadow);
}

.aes-action-btn--d {
    background: var(--tool-dec);
    color: var(--tool-dec-btn-text);
    box-shadow: var(--tool-btn-dec-shadow);
}
.aes-action-btn--d:hover:not(:disabled) {
    background: var(--tool-dec-hover);
    transform: translateY(-1px);
    box-shadow: var(--tool-btn-dec-hover-shadow);
}

.aes-action-btn--send {
    background: var(--tool-ok-dim);
    color: var(--tool-ok-text);
    border: 1px solid var(--tool-ok-border);
}
.aes-action-btn--send:hover:not(:disabled) {
    background: var(--tool-success-dim);
    transform: translateY(-1px);
}

/* ─── Result cards ───────────────────────────────────────────────── */

.aes-result {
    border-radius: var(--tool-r-md);
    border: 1px solid;
    padding: 1rem;
}

.aes-result--e {
    border-color: var(--tool-enc-border);
    background: var(--tool-enc-dim);
}
.aes-result--success {
    border-color: var(--tool-ok-border);
    background: var(--tool-ok-dim);
}
.aes-result--fail {
    border-color: var(--tool-danger-border);
    background: var(--tool-danger-dim);
}

.aes-result-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 0.375rem;
}

.aes-result-label {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--tool-text-2);
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.aes-result-fmt {
    color: var(--tool-text-3);
    font-weight: 400;
    text-transform: none;
}

/* ─── Outcome (decrypt result) ───────────────────────────────────── */

.aes-outcome {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
}

.aes-outcome-icon {
    width: 2rem;
    height: 2rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.aes-outcome-icon--ok {
    background: var(--tool-ok-dim);
    color: var(--tool-ok);
    border: 1px solid var(--tool-ok-border);
}
.aes-outcome-icon--fail {
    background: var(--tool-danger-dim);
    color: var(--tool-danger);
    border: 1px solid var(--tool-danger-border);
}

.aes-outcome-title {
    font-size: 0.9375rem;
    font-weight: 700;
    color: var(--tool-text-1);
    margin: 0 0 0.2rem;
}

.aes-result--success .aes-outcome-title {
    color: var(--tool-ok-text);
}
.aes-result--fail .aes-outcome-title {
    color: var(--tool-danger-text);
}

.aes-outcome-msg {
    font-size: 0.75rem;
    color: var(--tool-text-2);
    margin: 0;
    line-height: 1.5;
}

/* ─── Tamper ─────────────────────────────────────────────────────── */

.aes-tamper-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    font-size: 0.7rem;
    font-weight: 500;
    color: var(--tool-danger);
    background: var(--tool-danger-dim);
    border: 1px solid var(--tool-danger-border);
    border-radius: var(--tool-r-sm);
    padding: 0.25rem 0.5rem;
    cursor: pointer;
    transition: background 0.15s;
}

.aes-tamper-btn:hover:not(:disabled) {
    background: var(--tool-danger-dim);
    filter: brightness(1.3);
}
.aes-tamper-btn:disabled {
    opacity: 0.4;
    cursor: not-allowed;
}

.aes-tamper-notice {
    display: flex;
    gap: 0.625rem;
    align-items: flex-start;
    border-radius: var(--tool-r-sm);
    border: 1px solid var(--tool-danger-border);
    background: var(--tool-danger-dim);
    padding: 0.625rem;
    color: var(--tool-danger-text);
    margin-top: 0.375rem;
}

.aes-tamper-title {
    font-size: 0.75rem;
    font-weight: 600;
    margin: 0 0 0.15rem;
}

.aes-tamper-body {
    font-size: 0.7rem;
    margin: 0;
    opacity: 0.8;
    line-height: 1.4;
}

/* ─── Step Visualizer ────────────────────────────────────────────── */

.aes-steps-section {
    margin-top: 1.5rem;
    background: var(--tool-surface);
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-lg);
    padding: 1.5rem;
}

.aes-steps-header {
    display: flex;
    align-items: flex-start;
    gap: 0.875rem;
    margin-bottom: 1.5rem;
}

.aes-steps-icon {
    width: 2.25rem;
    height: 2.25rem;
    border-radius: var(--tool-r-md);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    background: var(--tool-accent-dim);
    color: var(--tool-accent);
    border: 1px solid var(--tool-accent-border);
}

.aes-steps-title {
    font-size: 1rem;
    font-weight: 700;
    color: var(--tool-text-1);
    margin: 0 0 0.2rem;
}

.aes-steps-desc {
    font-size: 0.75rem;
    color: var(--tool-text-2);
    margin: 0;
}

.aes-steps-layout {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.25rem;
}

@media (min-width: 960px) {
    .aes-steps-layout {
        grid-template-columns: 1fr auto 1fr;
        align-items: start;
    }
}

.aes-steps-col {
    display: flex;
    flex-direction: column;
}

.aes-steps-col-head {
    display: flex;
    align-items: center;
    gap: 0.375rem;
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    margin-bottom: 0.875rem;
}

.aes-steps-col-head--e {
    color: var(--tool-enc);
}
.aes-steps-col-head--d {
    color: var(--tool-dec);
}

.aes-step {
    display: flex;
    gap: 0.75rem;
    margin-bottom: 0.625rem;
}

.aes-step-track {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex-shrink: 0;
    width: 1.5rem;
}

.aes-step-num {
    width: 1.5rem;
    height: 1.5rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.65rem;
    font-weight: 700;
    flex-shrink: 0;
}

.aes-step-num--e {
    background: var(--tool-enc-dim);
    color: var(--tool-enc);
    border: 1px solid var(--tool-enc-border);
}
.aes-step-num--d {
    background: var(--tool-dec-dim);
    color: var(--tool-dec);
    border: 1px solid var(--tool-dec-border);
}
.aes-step-num--ok {
    background: var(--tool-ok-dim);
    color: var(--tool-ok);
    border: 1px solid var(--tool-ok-border);
}

.aes-step-line {
    width: 1px;
    flex: 1;
    min-height: 0.75rem;
    margin: 3px 0;
}

.aes-step-line--e {
    background: var(--tool-enc-border);
}
.aes-step-line--d {
    background: var(--tool-dec-border);
}

.aes-step-card {
    flex: 1;
    border-radius: var(--tool-r-sm);
    border: 1px solid;
    padding: 0.625rem 0.75rem;
    display: flex;
    flex-direction: column;
    gap: 0.3rem;
}

.aes-step-card--e {
    border-color: var(--tool-enc-border);
    background: var(--tool-enc-dim);
}
.aes-step-card--d {
    border-color: var(--tool-dec-border);
    background: var(--tool-dec-dim);
}
.aes-step-card--ok {
    border-color: var(--tool-ok-border);
    background: var(--tool-ok-dim);
}

.aes-step-title {
    font-size: 0.78rem;
    font-weight: 600;
    color: var(--tool-text-1);
    margin: 0;
}

.aes-step-desc {
    font-size: 0.7rem;
    color: var(--tool-text-2);
    margin: 0;
    line-height: 1.4;
}

.aes-step-io {
    display: flex;
    align-items: flex-start;
    gap: 0.375rem;
    margin-top: 0.25rem;
}

.aes-io-tag {
    font-size: 0.58rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--tool-text-3);
    padding-top: 0.15rem;
    flex-shrink: 0;
    width: 1.25rem;
}

.aes-io-code {
    flex: 1;
    font-family: var(--tool-font-mono);
    font-size: 0.65rem;
    background: var(--tool-code-bg);
    border: 1px solid var(--tool-code-border);
    border-radius: 4px;
    padding: 0.2rem 0.4rem;
    color: var(--tool-text-2);
}

.aes-io-code--e {
    color: var(--tool-enc-text);
}
.aes-io-code--d {
    color: var(--tool-dec-text);
}
.aes-io-code--ok {
    color: var(--tool-ok-text);
    background: var(--tool-ok-dim);
    border-color: var(--tool-ok-border);
}
.aes-io-code--trunc {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    display: block;
}
.aes-io-code--wrap {
    white-space: pre-wrap;
    word-break: break-all;
    display: block;
}

.aes-steps-empty {
    font-size: 0.75rem;
    color: var(--tool-text-3);
    font-style: italic;
}

/* ─── Transmission badge ─────────────────────────────────────────── */

.aes-steps-mid {
    display: none;
}

@media (min-width: 960px) {
    .aes-steps-mid {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
        padding: 0 0.25rem;
    }
}

.aes-steps-mid-line {
    width: 1px;
    flex: 1;
    min-height: 2rem;
    background: linear-gradient(to bottom, var(--tool-enc-border), var(--tool-dec-border));
}

.aes-transmit-badge {
    display: flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.5rem 0.75rem;
    border-radius: var(--tool-r-sm);
    background: var(--tool-accent-dim);
    border: 1px solid var(--tool-accent-border);
    color: var(--tool-accent);
    font-size: 0.68rem;
    font-weight: 600;
    white-space: nowrap;
}

/* ─── Toast notifications ────────────────────────────────────────── */

.aes-toast {
    position: fixed;
    bottom: 1.5rem;
    right: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    border-radius: var(--tool-r-md);
    border: 1px solid;
    backdrop-filter: blur(12px);
    box-shadow: var(--tool-shadow-toast);
    z-index: 50;
    max-width: 26rem;
    font-size: 0.8125rem;
}

.aes-toast--error {
    background: var(--tool-danger-dim);
    border-color: var(--tool-danger-border);
    color: var(--tool-danger-text);
}
.aes-toast--success {
    background: var(--tool-ok-dim);
    border-color: var(--tool-ok-border);
    color: var(--tool-ok-text);
}

.aes-toast-close {
    background: transparent;
    border: none;
    cursor: pointer;
    color: inherit;
    opacity: 0.6;
    display: flex;
    align-items: center;
    padding: 0;
    flex-shrink: 0;
    transition: opacity 0.15s;
}
.aes-toast-close:hover {
    opacity: 1;
}

/* ─── Transitions ────────────────────────────────────────────────── */

.aes-reveal-enter-active {
    transition: all 0.25s ease;
}
.aes-reveal-leave-active {
    transition: all 0.18s ease;
}
.aes-reveal-enter-from,
.aes-reveal-leave-to {
    opacity: 0;
    transform: translateY(-6px);
}

.aes-warn-enter-active {
    transition: all 0.25s ease;
}
.aes-warn-leave-active {
    transition: all 0.2s ease;
}
.aes-warn-enter-from,
.aes-warn-leave-to {
    opacity: 0;
    max-height: 0;
    overflow: hidden;
    margin-bottom: 0;
    padding: 0;
}
.aes-warn-enter-to,
.aes-warn-leave-from {
    opacity: 1;
    max-height: 120px;
}

.aes-toast-enter-active {
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.aes-toast-leave-active {
    transition: all 0.2s ease;
}
.aes-toast-enter-from {
    opacity: 0;
    transform: translateY(14px) scale(0.95);
}
.aes-toast-leave-to {
    opacity: 0;
    transform: translateY(4px);
}
</style>
