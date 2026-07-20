<template>
    <Head>
        <title>Digital Signature Tool | Saaz Academy</title>
        <meta name="description" content="Learn how digital signatures work - sign messages, verify authenticity, and visualize every step." />
    </Head>

    <div class="ds-shell">
        <header class="ds-header">
            <div class="ds-badge">
                <Icon name="pen-line" class="h-3 w-3" />
                <span>Digital Signature</span>
            </div>
            <h1 class="ds-title">Digital Signature Lab</h1>
            <p class="ds-subtitle">Sign messages, verify authenticity, and understand every cryptographic step.</p>
        </header>

        <section class="ds-panel">
            <div class="ds-panel-header">
                <div class="ds-panel-icon ds-panel-icon--accent">
                    <Icon name="key" class="h-4 w-4" />
                </div>
                <div>
                    <p class="ds-panel-title">Key Generation</p>
                    <p class="ds-panel-desc">Generate an RSA key pair. The private key signs; the public key verifies.</p>
                </div>
            </div>

            <div class="ds-field">
                <label class="ds-label">Key Size</label>
                <div class="ds-segments">
                    <button
                        v-for="size in [1024, 2048, 3072, 4096]"
                        :key="size"
                        :class="['ds-segment', keySize === size && 'ds-segment--active']"
                        @click="keySize = size"
                    >
                        {{ size }}
                    </button>
                </div>
                <p class="ds-hint">2048 bits recommended. 4096 for maximum security.</p>
            </div>

            <div class="ds-cta">
                <button class="ds-btn ds-btn--accent" :disabled="loadingKeys" @click="generateKeys">
                    <Icon v-if="loadingKeys" name="loader-2" class="h-4 w-4 animate-spin" />
                    <Icon v-else name="key" class="h-4 w-4" />
                    <span>{{ loadingKeys ? 'Generating...' : 'Generate Key Pair' }}</span>
                </button>
            </div>

            <template v-if="generatedPublicKey || generatedPrivateKey">
                <div class="ds-divider"></div>
                <div class="ds-key-grid">
                    <div class="ds-key-card">
                        <div class="ds-key-header">
                            <span class="ds-key-label">Public Key (X.509 PEM)</span>
                            <div class="ds-key-actions">
                                <button
                                    :class="['ds-action-btn', flash['copy-pub-key'] && 'ds-action-btn--done']"
                                    @click="copyText(generatedPublicKey, 'copy-pub-key')"
                                >
                                    <Icon :name="flash['copy-pub-key'] ? 'check' : 'copy'" class="h-3 w-3" />
                                    {{ flash['copy-pub-key'] ? 'Copied!' : 'Copy' }}
                                </button>
                                <button
                                    :class="['ds-action-btn', flash['dl-pub-key'] && 'ds-action-btn--done']"
                                    @click="downloadText(generatedPublicKey, 'public_key.pem', 'dl-pub-key')"
                                >
                                    <Icon :name="flash['dl-pub-key'] ? 'check' : 'download'" class="h-3 w-3" />
                                    {{ flash['dl-pub-key'] ? 'Done!' : 'Download' }}
                                </button>
                            </div>
                        </div>
                        <textarea
                            class="ds-textarea ds-textarea--mono ds-textarea--readonly"
                            v-model="generatedPublicKey"
                            readonly
                            rows="6"
                        ></textarea>
                        <button :class="['ds-use-btn', flash['use-pub-key'] && 'ds-use-btn--done']" @click="prefillPublicKey">
                            <Icon :name="flash['use-pub-key'] ? 'check' : 'arrow-down'" class="h-3 w-3" />
                            {{ flash['use-pub-key'] ? 'Sent to Receiver!' : 'Use in Receiver Panel' }}
                        </button>
                    </div>

                    <div class="ds-key-card">
                        <div class="ds-key-header">
                            <span class="ds-key-label">Private Key (PKCS8 PEM)</span>
                            <div class="ds-key-actions">
                                <button
                                    :class="['ds-action-btn', flash['copy-priv-key'] && 'ds-action-btn--done']"
                                    @click="copyText(generatedPrivateKey, 'copy-priv-key')"
                                >
                                    <Icon :name="flash['copy-priv-key'] ? 'check' : 'copy'" class="h-3 w-3" />
                                    {{ flash['copy-priv-key'] ? 'Copied!' : 'Copy' }}
                                </button>
                                <button
                                    :class="['ds-action-btn', flash['dl-priv-key'] && 'ds-action-btn--done']"
                                    @click="downloadText(generatedPrivateKey, 'private_key.pem', 'dl-priv-key')"
                                >
                                    <Icon :name="flash['dl-priv-key'] ? 'check' : 'download'" class="h-3 w-3" />
                                    {{ flash['dl-priv-key'] ? 'Done!' : 'Download' }}
                                </button>
                            </div>
                        </div>
                        <div class="ds-warn-strip">
                            <Icon name="alert-circle" class="h-3 w-3 shrink-0" />
                            <span>Never share your private key.</span>
                        </div>
                        <textarea
                            class="ds-textarea ds-textarea--mono ds-textarea--readonly"
                            v-model="generatedPrivateKey"
                            readonly
                            rows="6"
                        ></textarea>
                        <button :class="['ds-use-btn', flash['use-priv-key'] && 'ds-use-btn--done']" @click="prefillPrivateKey">
                            <Icon :name="flash['use-priv-key'] ? 'check' : 'arrow-down'" class="h-3 w-3" />
                            {{ flash['use-priv-key'] ? 'Sent to Sender!' : 'Use in Sender Panel' }}
                        </button>
                    </div>
                </div>
            </template>
        </section>

        <div class="ds-dual-panel">
            <section class="ds-panel ds-panel--enc">
                <div class="ds-panel-header">
                    <div class="ds-panel-icon ds-panel-icon--enc">
                        <Icon name="pen-line" class="h-4 w-4" />
                    </div>
                    <div>
                        <p class="ds-panel-title">Sender - Sign Message</p>
                        <p class="ds-panel-desc">Hash the message and sign it with your private key.</p>
                    </div>
                </div>

                <div class="ds-field">
                    <div class="ds-field-header">
                        <label class="ds-label">Message</label>
                        <span class="ds-char-count">{{ senderMessage.length }} chars</span>
                    </div>
                    <textarea class="ds-textarea" v-model="senderMessage" rows="4" placeholder="Type the message you want to sign..."></textarea>
                </div>

                <div class="ds-field">
                    <label class="ds-label">Private Key</label>
                    <textarea
                        class="ds-textarea ds-textarea--mono"
                        v-model="senderPrivateKey"
                        rows="5"
                        placeholder="Paste PEM private key here..."
                        @input="signError = null"
                    ></textarea>
                </div>

                <div class="ds-field">
                    <label class="ds-label">Hash Algorithm</label>
                    <div class="ds-segments">
                        <button
                            v-for="alg in ['SHA256', 'SHA384', 'SHA512']"
                            :key="alg"
                            :class="['ds-segment', senderAlgorithm === alg && 'ds-segment--active']"
                            @click="senderAlgorithm = alg"
                        >
                            {{ alg }}
                        </button>
                    </div>
                </div>

                <div class="ds-cta">
                    <button class="ds-btn ds-btn--enc" :disabled="loadingSign" @click="signMessage">
                        <Icon v-if="loadingSign" name="loader-2" class="h-4 w-4 animate-spin" />
                        <Icon v-else name="pen-line" class="h-4 w-4" />
                        <span>{{ loadingSign ? 'Signing...' : 'Sign Message' }}</span>
                    </button>
                </div>

                <div v-if="signError" class="ds-error-banner">
                    <Icon name="alert-circle" class="h-4 w-4 shrink-0" />
                    <p>{{ signError }}</p>
                </div>

                <template v-if="signResult">
                    <div class="ds-divider"></div>
                    <div class="ds-field">
                        <div class="ds-field-header">
                            <label class="ds-label ds-label--enc">Message Hash ({{ senderAlgorithm }})</label>
                            <button
                                :class="['ds-action-btn', flash['copy-msg-hash'] && 'ds-action-btn--done']"
                                @click="copyText(signResult.message_hash, 'copy-msg-hash')"
                            >
                                <Icon :name="flash['copy-msg-hash'] ? 'check' : 'copy'" class="h-3 w-3" />
                                {{ flash['copy-msg-hash'] ? 'Copied!' : 'Copy' }}
                            </button>
                        </div>
                        <textarea
                            class="ds-textarea ds-textarea--mono ds-textarea--enc"
                            :value="signResult.message_hash"
                            readonly
                            rows="2"
                        ></textarea>
                    </div>

                    <div class="ds-field">
                        <div class="ds-field-header">
                            <label class="ds-label ds-label--enc">Digital Signature (Base64)</label>
                            <button
                                :class="['ds-action-btn', flash['copy-sig'] && 'ds-action-btn--done']"
                                @click="copyText(signResult.signature, 'copy-sig')"
                            >
                                <Icon :name="flash['copy-sig'] ? 'check' : 'copy'" class="h-3 w-3" />
                                {{ flash['copy-sig'] ? 'Copied!' : 'Copy' }}
                            </button>
                        </div>
                        <textarea class="ds-textarea ds-textarea--mono ds-textarea--enc" :value="signResult.signature" readonly rows="4"></textarea>
                    </div>

                    <div class="ds-cta">
                        <button :class="['ds-btn', flash['send-to-receiver'] ? 'ds-btn--done' : 'ds-btn--success']" @click="sendToReceiver">
                            <Icon :name="flash['send-to-receiver'] ? 'check' : 'send'" class="h-4 w-4" />
                            <span>{{ flash['send-to-receiver'] ? 'Sent to Receiver!' : 'Send to Receiver' }}</span>
                        </button>
                    </div>
                </template>
            </section>

            <section id="receiver-panel" class="ds-panel ds-panel--dec">
                <div class="ds-panel-header">
                    <div class="ds-panel-icon ds-panel-icon--dec">
                        <Icon name="shield-check" class="h-4 w-4" />
                    </div>
                    <div>
                        <p class="ds-panel-title">Receiver - Verify Signature</p>
                        <p class="ds-panel-desc">Re-hash message and compare against the signature hash.</p>
                    </div>
                </div>

                <div class="ds-field">
                    <div class="ds-field-header">
                        <label class="ds-label">Received Message</label>
                        <button
                            class="ds-action-btn"
                            :class="flash['tamper'] && 'ds-action-btn--done'"
                            :disabled="!receiverMessage"
                            @click="tamperMessage"
                        >
                            <Icon :name="flash['tamper'] ? 'check' : 'zap'" class="h-3 w-3" />
                            {{ flash['tamper'] ? 'Tampered!' : 'Tamper' }}
                        </button>
                    </div>
                    <textarea
                        class="ds-textarea"
                        :class="isTampered ? 'ds-textarea--danger' : ''"
                        v-model="receiverMessage"
                        rows="4"
                        placeholder="Message from sender..."
                    ></textarea>
                    <p v-if="isTampered" class="ds-hint ds-hint--danger">Message was slightly edited. Verify now to see signature failure.</p>
                </div>

                <div class="ds-field">
                    <label class="ds-label">Signature (Base64)</label>
                    <textarea class="ds-textarea ds-textarea--mono" v-model="receiverSignature" rows="3" placeholder="Paste signature..."></textarea>
                </div>

                <div class="ds-field">
                    <label class="ds-label">Sender's Public Key</label>
                    <textarea
                        class="ds-textarea ds-textarea--mono"
                        v-model="receiverPublicKey"
                        rows="5"
                        placeholder="Paste PEM public key here..."
                        @input="verifyError = null"
                    ></textarea>
                </div>

                <div class="ds-field">
                    <label class="ds-label">Hash Algorithm</label>
                    <div class="ds-segments">
                        <button
                            v-for="alg in ['SHA256', 'SHA384', 'SHA512']"
                            :key="alg"
                            :class="['ds-segment', receiverAlgorithm === alg && 'ds-segment--active']"
                            @click="receiverAlgorithm = alg"
                        >
                            {{ alg }}
                        </button>
                    </div>
                </div>

                <div class="ds-cta">
                    <button class="ds-btn ds-btn--dec" :disabled="loadingVerify" @click="verifySignature">
                        <Icon v-if="loadingVerify" name="loader-2" class="h-4 w-4 animate-spin" />
                        <Icon v-else name="shield-check" class="h-4 w-4" />
                        <span>{{ loadingVerify ? 'Verifying...' : 'Verify Signature' }}</span>
                    </button>
                </div>

                <div v-if="verifyError" class="ds-error-banner">
                    <Icon name="alert-circle" class="h-4 w-4 shrink-0" />
                    <p>{{ verifyError }}</p>
                </div>

                <template v-if="verifyResult !== null">
                    <div class="ds-divider"></div>
                    <div :class="['ds-verify-result', verifyResult.is_valid ? 'ds-verify-result--valid' : 'ds-verify-result--invalid']">
                        <div :class="['ds-verify-icon', verifyResult.is_valid ? 'ds-verify-icon--valid' : 'ds-verify-icon--invalid']">
                            <Icon :name="verifyResult.is_valid ? 'check' : 'x'" class="h-5 w-5" />
                        </div>
                        <div>
                            <p class="ds-verify-title">{{ verifyResult.is_valid ? 'Valid Signature' : 'Invalid Signature' }}</p>
                            <p class="ds-verify-msg">
                                {{
                                    verifyResult.is_valid
                                        ? 'Message is authentic and unmodified.'
                                        : 'Message changed or signature/public key is incorrect.'
                                }}
                            </p>
                        </div>
                    </div>

                    <div class="ds-field">
                        <div class="ds-field-header">
                            <label class="ds-label">Hash of Received Message</label>
                            <button
                                :class="['ds-action-btn', flash['copy-recv-hash'] && 'ds-action-btn--done']"
                                @click="copyText(verifyResult.received_message_hash, 'copy-recv-hash')"
                            >
                                <Icon :name="flash['copy-recv-hash'] ? 'check' : 'copy'" class="h-3 w-3" />
                                {{ flash['copy-recv-hash'] ? 'Copied!' : 'Copy' }}
                            </button>
                        </div>
                        <textarea
                            class="ds-textarea ds-textarea--mono ds-textarea--readonly"
                            :value="verifyResult.received_message_hash"
                            readonly
                            rows="2"
                        ></textarea>
                    </div>

                    <div class="ds-field">
                        <div class="ds-field-header">
                            <label class="ds-label">Hash Decrypted from Signature</label>
                            <button
                                :class="['ds-action-btn', flash['copy-dec-hash'] && 'ds-action-btn--done']"
                                @click="copyText(verifyResult.decrypted_hash, 'copy-dec-hash')"
                            >
                                <Icon :name="flash['copy-dec-hash'] ? 'check' : 'copy'" class="h-3 w-3" />
                                {{ flash['copy-dec-hash'] ? 'Copied!' : 'Copy' }}
                            </button>
                        </div>
                        <textarea
                            class="ds-textarea ds-textarea--mono ds-textarea--readonly"
                            :value="verifyResult.decrypted_hash"
                            readonly
                            rows="2"
                        ></textarea>
                    </div>
                </template>
            </section>
        </div>

        <section v-if="signResult || verifyResult" class="ds-panel">
            <div class="ds-panel-header">
                <div class="ds-panel-icon ds-panel-icon--accent">
                    <Icon name="git-branch" class="h-4 w-4" />
                </div>
                <div>
                    <p class="ds-panel-title">Step-by-Step Visualization</p>
                    <p class="ds-panel-desc">Follow signing and verification flow in ordered steps.</p>
                </div>
            </div>
            <div class="ds-steps-grid">
                <div class="ds-step-col">
                    <p class="ds-steps-title ds-steps-title--enc">Sender (Signing)</p>
                    <template v-if="signResult">
                        <div v-for="step in signResult.steps" :key="`sign-${step.number}`" class="ds-step-card">
                            <div class="ds-step-num ds-step-num--enc">{{ step.number }}</div>
                            <div class="ds-step-body">
                                <p class="ds-step-name">{{ step.title }}</p>
                                <p class="ds-step-desc">{{ step.description }}</p>
                                <p v-if="step.input" class="ds-step-line"><span>Input:</span> {{ truncate(step.input) }}</p>
                                <p class="ds-step-line"><span>Output:</span> {{ truncate(step.output, 96) }}</p>
                            </div>
                        </div>
                    </template>
                    <p v-else class="ds-empty">Sign a message to see sender steps.</p>
                </div>
                <div class="ds-step-col">
                    <p class="ds-steps-title ds-steps-title--dec">Receiver (Verifying)</p>
                    <template v-if="verifyResult">
                        <div v-for="step in verifyResult.steps" :key="`verify-${step.number}`" class="ds-step-card">
                            <div :class="['ds-step-num', verifyResult.is_valid ? 'ds-step-num--ok' : 'ds-step-num--danger']">{{ step.number }}</div>
                            <div class="ds-step-body">
                                <p class="ds-step-name">{{ step.title }}</p>
                                <p class="ds-step-desc">{{ step.description }}</p>
                                <p class="ds-step-line"><span>Output:</span> {{ truncate(step.output, 96) }}</p>
                            </div>
                        </div>
                    </template>
                    <p v-else class="ds-empty">Verify a signature to see receiver steps.</p>
                </div>
            </div>
        </section>

        <Transition name="ds-toast">
            <div v-if="error" class="ds-toast ds-toast--error">
                <Icon name="alert-circle" class="h-4 w-4 shrink-0" />
                <p class="flex-1">{{ error }}</p>
                <button class="ds-toast-close" @click="error = null">
                    <Icon name="x" class="h-3.5 w-3.5" />
                </button>
            </div>
        </Transition>

        <Transition name="ds-toast">
            <div v-if="successMsg" class="ds-toast ds-toast--success">
                <Icon name="check-circle" class="h-4 w-4 shrink-0" />
                <p class="flex-1">{{ successMsg }}</p>
                <button class="ds-toast-close" @click="successMsg = null">
                    <Icon name="x" class="h-3.5 w-3.5" />
                </button>
            </div>
        </Transition>
    </div>
</template>

<script setup lang="ts">
import Icon from '@/components/Icon.vue';
import { copyText } from '@/composables/useTools';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import { route } from 'ziggy-js';

defineOptions({ layout: AppLayout });

// ─── State ───────────────────────────────────────────────────────────────────

// Key generation
const keySize = ref<1024 | 2048 | 3072 | 4096>(2048);
const loadingKeys = ref(false);
const generatedPublicKey = ref('');
const generatedPrivateKey = ref('');

// Sender
const senderMessage = ref('');
const senderPrivateKey = ref('');
const senderAlgorithm = ref<'SHA256' | 'SHA384' | 'SHA512'>('SHA256');
const loadingSign = ref(false);
const signResult = ref<null | {
    message_hash: string;
    signature: string;
    algorithm: string;
    message_preview: string;
    steps: Array<{ number: number; title: string; description: string; input?: string; output: string }>;
}>(null);

// Receiver
const receiverMessage = ref('');
const receiverSignature = ref('');
const receiverPublicKey = ref('');
const receiverAlgorithm = ref<'SHA256' | 'SHA384' | 'SHA512'>('SHA256');
const loadingVerify = ref(false);
const isTampered = ref(false);
const verifyResult = ref<null | {
    is_valid: boolean;
    received_message_hash: string;
    decrypted_hash: string;
    algorithm: string;
    steps: Array<{ number: number; title: string; description: string; output: string; match?: boolean }>;
}>(null);

// Notifications
const error = ref<string | null>(null);
const successMsg = ref<string | null>(null);

// Inline panel errors
const signError = ref<string | null>(null);
const verifyError = ref<string | null>(null);

// Per-button flash state (key → true while flashing)
const flash = ref<Record<string, boolean>>({});
const flashButton = (key: string, ms = 2000) => {
    flash.value = { ...flash.value, [key]: true };
    setTimeout(() => {
        const next = { ...flash.value };
        delete next[key];
        flash.value = next;
    }, ms);
};

// ─── Helpers ─────────────────────────────────────────────────────────────────

const truncate = (str: string, len = 32) => (str.length > len ? str.slice(0, len) + '…' : str);

const csrfToken = () => (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content ?? '';

const post = async (routeName: string, body: Record<string, unknown>) => {
    const response = await fetch(route(routeName), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken(),
        },
        body: JSON.stringify(body),
    });
    return response;
};

const downloadText = (content: string, filename: string, key: string) => {
    const blob = new Blob([content], { type: 'text/plain' });
    const url = URL.createObjectURL(blob);
    const a = Object.assign(document.createElement('a'), { href: url, download: filename });
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
    flashButton(key);
};

// ─── Key Generation ───────────────────────────────────────────────────────────

const generateKeys = async () => {
    loadingKeys.value = true;
    error.value = null;
    try {
        const res = await post('tools.ds.generate-keys', { key_size: keySize.value });
        const data = await res.json();
        if (!res.ok || !data.success) throw new Error(data.message || 'Key generation failed.');
        generatedPublicKey.value = data.data.public_key;
        generatedPrivateKey.value = data.data.private_key;
        senderPrivateKey.value = data.data.private_key;
        receiverPublicKey.value = data.data.public_key;
        successMsg.value = `${keySize.value}-bit key pair generated and pre-filled.`;
    } catch (e) {
        error.value = e instanceof Error ? e.message : 'Key generation failed.';
    } finally {
        loadingKeys.value = false;
    }
};

const prefillPublicKey = () => {
    receiverPublicKey.value = generatedPublicKey.value;
    flashButton('use-pub-key');
};
const prefillPrivateKey = () => {
    senderPrivateKey.value = generatedPrivateKey.value;
    flashButton('use-priv-key');
};

// ─── Signing ─────────────────────────────────────────────────────────────────

const isPem = (key: string) => /^-----BEGIN[\w\s]+----- *\r?\n/.test(key.trim());

const signMessage = async () => {
    signError.value = null;
    if (!senderMessage.value.trim()) {
        signError.value = 'Please enter a message to sign.';
        return;
    }
    if (!senderPrivateKey.value.trim()) {
        signError.value = 'Please paste your PEM private key.';
        return;
    }
    if (!isPem(senderPrivateKey.value)) {
        signError.value = 'Invalid private key format. Ensure it is a valid PEM-encoded RSA private key (starts with -----BEGIN ...----- ).';
        return;
    }

    loadingSign.value = true;
    error.value = null;
    signResult.value = null;
    try {
        const res = await post('tools.ds.sign', {
            message: senderMessage.value,
            private_key: senderPrivateKey.value,
            algorithm: senderAlgorithm.value,
        });
        const data = await res.json();
        if (!res.ok || !data.success) {
            signError.value = data.message || 'Signing failed.';
            return;
        }
        signResult.value = data.data;
        receiverSignature.value = data.data.signature;
        successMsg.value = 'Message signed successfully.';
    } catch (e) {
        signError.value = e instanceof Error ? e.message : 'Signing failed.';
    } finally {
        loadingSign.value = false;
    }
};

// ─── Send to Receiver ────────────────────────────────────────────────────────

const sendToReceiver = () => {
    if (!signResult.value) return;
    receiverMessage.value = senderMessage.value;
    receiverSignature.value = signResult.value.signature;
    receiverPublicKey.value = generatedPublicKey.value || receiverPublicKey.value;
    receiverAlgorithm.value = senderAlgorithm.value;
    isTampered.value = false;
    verifyResult.value = null;
    flashButton('send-to-receiver');
    document.getElementById('receiver-panel')?.scrollIntoView({ behavior: 'smooth' });
};

// ─── Tamper ───────────────────────────────────────────────────────────────────

const tamperMessage = () => {
    if (!receiverMessage.value) return;
    // Flip the case of the first letter — visibly changes the message and alters the hash
    const msg = receiverMessage.value;
    const idx = msg.search(/[a-zA-Z]/);
    if (idx !== -1) {
        const ch = msg[idx];
        const flipped = ch === ch.toUpperCase() ? ch.toLowerCase() : ch.toUpperCase();
        receiverMessage.value = msg.slice(0, idx) + flipped + msg.slice(idx + 1);
    } else {
        receiverMessage.value = msg + '.';
    }
    isTampered.value = true;
    verifyResult.value = null;
    flashButton('tamper');
};

// ─── Verification ─────────────────────────────────────────────────────────────

const verifySignature = async () => {
    verifyError.value = null;
    if (!receiverMessage.value.trim()) {
        verifyError.value = 'Please enter the received message.';
        return;
    }
    if (!receiverSignature.value.trim()) {
        verifyError.value = 'Please enter the signature.';
        return;
    }
    if (!receiverPublicKey.value.trim()) {
        verifyError.value = "Please enter the sender's public key.";
        return;
    }
    if (!isPem(receiverPublicKey.value)) {
        verifyError.value = 'Invalid public key format. Ensure it is a valid PEM-encoded RSA public key (starts with -----BEGIN ...----- ).';
        return;
    }

    loadingVerify.value = true;
    error.value = null;
    verifyResult.value = null;
    try {
        const res = await post('tools.ds.verify', {
            message: receiverMessage.value,
            signature: receiverSignature.value,
            public_key: receiverPublicKey.value,
            algorithm: receiverAlgorithm.value,
        });
        const data = await res.json();
        if (!res.ok || !data.success) {
            verifyError.value = data.message || 'Verification failed.';
            return;
        }
        verifyResult.value = data.data;
    } catch (e) {
        verifyError.value = e instanceof Error ? e.message : 'Verification failed.';
    } finally {
        loadingVerify.value = false;
    }
};
</script>

<style scoped>
.ds-shell {
    max-width: 1080px;
    margin: 0 auto;
    padding-bottom: 3rem;
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.ds-header {
    margin-bottom: 0.5rem;
}
.ds-badge {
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
.ds-title {
    font-size: 1.75rem;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--tool-text-1);
    margin: 0 0 0.5rem;
    line-height: 1.2;
}
.ds-subtitle {
    font-size: 0.875rem;
    color: var(--tool-text-2);
    line-height: 1.6;
    max-width: 560px;
    margin: 0;
}

.ds-panel {
    background: var(--tool-surface);
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-lg);
    padding: 1.5rem;
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}
.ds-panel--enc {
    border-left: 3px solid var(--tool-enc-border);
}
.ds-panel--dec {
    border-left: 3px solid var(--tool-dec-border);
}
.ds-panel-header {
    display: flex;
    align-items: flex-start;
    gap: 0.875rem;
}
.ds-panel-icon {
    width: 2.25rem;
    height: 2.25rem;
    border-radius: var(--tool-r-md);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.ds-panel-icon--accent {
    background: var(--tool-accent-dim);
    color: var(--tool-accent);
    border: 1px solid var(--tool-accent-border);
}
.ds-panel-icon--enc {
    background: var(--tool-enc-dim);
    color: var(--tool-enc);
    border: 1px solid var(--tool-enc-border);
}
.ds-panel-icon--dec {
    background: var(--tool-dec-dim);
    color: var(--tool-dec);
    border: 1px solid var(--tool-dec-border);
}
.ds-panel-title {
    font-size: 0.9375rem;
    font-weight: 700;
    color: var(--tool-text-1);
    margin: 0 0 0.2rem;
}
.ds-panel-desc {
    font-size: 0.775rem;
    color: var(--tool-text-2);
    margin: 0;
    line-height: 1.5;
}

.ds-dual-panel {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.5rem;
}
@media (min-width: 860px) {
    .ds-dual-panel {
        grid-template-columns: 1fr 1fr;
        align-items: start;
    }
}

.ds-field {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}
.ds-field-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
}
.ds-label {
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: var(--tool-text-2);
}
.ds-label--enc {
    color: var(--tool-enc-text);
}
.ds-char-count {
    font-size: 0.7rem;
    font-family: var(--tool-font-mono);
    color: var(--tool-text-3);
}
.ds-hint {
    font-size: 0.72rem;
    color: var(--tool-text-3);
    margin: 0;
}
.ds-hint--danger {
    color: var(--tool-danger-text);
}

.ds-segments {
    display: flex;
    background: var(--tool-seg-bg);
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-md);
    padding: 3px;
    gap: 3px;
}
.ds-segment {
    flex: 1;
    border: none;
    background: transparent;
    color: var(--tool-text-2);
    cursor: pointer;
    border-radius: 7px;
    padding: 0.5rem 0.875rem;
    font-size: 0.8rem;
    font-weight: 600;
}
.ds-segment--active {
    background: var(--tool-seg-active-bg);
    box-shadow: var(--tool-seg-shadow);
    color: var(--tool-text-1);
}

.ds-textarea {
    width: 100%;
    background: var(--tool-input-bg);
    border: 1px solid var(--tool-input-border);
    border-radius: var(--tool-r-md);
    padding: 0.625rem 0.75rem;
    font-size: 0.8125rem;
    color: var(--tool-text-1);
    resize: vertical;
    outline: none;
    transition:
        border-color 0.15s,
        box-shadow 0.15s;
    line-height: 1.6;
}
.ds-textarea::placeholder {
    color: var(--tool-text-3);
    font-size: 0.75rem;
}
.ds-textarea:focus {
    border-color: var(--tool-accent-border);
    box-shadow: var(--tool-input-focus-ring);
}
.ds-textarea--mono {
    font-family: var(--tool-font-mono);
    font-size: 0.75rem;
}
.ds-textarea--readonly {
    background: var(--tool-code-bg);
    border-color: var(--tool-code-border);
    cursor: default;
}
.ds-textarea--enc {
    background: var(--tool-enc-dim);
    border-color: var(--tool-enc-border);
}
.ds-textarea--danger {
    background: var(--tool-danger-dim);
    border-color: var(--tool-danger-border);
}

.ds-cta {
    display: flex;
    justify-content: flex-start;
}
.ds-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.625rem 1.25rem;
    border: none;
    border-radius: var(--tool-r-md);
    font-size: 0.875rem;
    font-weight: 600;
    cursor: pointer;
}
.ds-btn:disabled {
    opacity: 0.55;
    cursor: not-allowed;
}
.ds-btn--accent {
    background: var(--tool-accent);
    color: var(--tool-accent-btn-text);
    box-shadow: var(--tool-btn-accent-shadow);
}
.ds-btn--enc {
    background: var(--tool-enc);
    color: var(--tool-enc-btn-text);
    box-shadow: var(--tool-btn-enc-shadow);
}
.ds-btn--dec {
    background: var(--tool-dec);
    color: var(--tool-dec-btn-text);
    box-shadow: var(--tool-btn-dec-shadow);
}
.ds-btn--success {
    background: var(--tool-success);
    color: var(--tool-success-btn-text);
}
.ds-btn--done {
    background: var(--tool-ok);
    color: var(--tool-ok-btn-text);
}

.ds-divider {
    height: 1px;
    background: var(--tool-border);
    margin: 0.25rem 0;
}
.ds-key-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1rem;
}
@media (min-width: 720px) {
    .ds-key-grid {
        grid-template-columns: 1fr 1fr;
    }
}
.ds-key-card {
    background: var(--tool-card-bg);
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-md);
    padding: 1rem;
    display: flex;
    flex-direction: column;
    gap: 0.625rem;
}
.ds-key-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
}
.ds-key-label {
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: var(--tool-text-2);
}
.ds-key-actions {
    display: flex;
    gap: 0.375rem;
}

.ds-action-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.3rem 0.625rem;
    font-size: 0.72rem;
    font-weight: 500;
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-sm);
    background: transparent;
    color: var(--tool-text-2);
    cursor: pointer;
}
.ds-action-btn:hover {
    color: var(--tool-text-1);
    border-color: var(--tool-border-strong);
    background: var(--tool-surface-hover);
}
.ds-action-btn--done {
    color: var(--tool-ok-text);
    border-color: var(--tool-ok-border);
    background: var(--tool-ok-dim);
}

.ds-use-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.375rem;
    width: 100%;
    padding: 0.4rem 0.875rem;
    font-size: 0.775rem;
    font-weight: 500;
    border: 1px solid var(--tool-accent-border);
    border-radius: var(--tool-r-sm);
    background: var(--tool-accent-dim);
    color: var(--tool-accent);
    cursor: pointer;
}
.ds-use-btn--done {
    border-color: var(--tool-ok-border);
    background: var(--tool-ok-dim);
    color: var(--tool-ok-text);
}

.ds-warn-strip {
    display: flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.375rem 0.625rem;
    background: var(--tool-warn-dim);
    border: 1px solid var(--tool-warn-border);
    border-radius: var(--tool-r-sm);
    font-size: 0.72rem;
    font-weight: 600;
    color: var(--tool-warn-text);
}

.ds-error-banner {
    display: flex;
    align-items: flex-start;
    gap: 0.625rem;
    padding: 0.75rem;
    background: var(--tool-danger-dim);
    border: 1px solid var(--tool-danger-border);
    border-radius: var(--tool-r-md);
    color: var(--tool-danger-text);
    font-size: 0.8125rem;
}

.ds-verify-result {
    display: flex;
    align-items: flex-start;
    gap: 0.875rem;
    padding: 1rem;
    border-radius: var(--tool-r-md);
    border: 1px solid var(--tool-border);
}
.ds-verify-result--valid {
    background: var(--tool-ok-dim);
    border-color: var(--tool-ok-border);
}
.ds-verify-result--invalid {
    background: var(--tool-danger-dim);
    border-color: var(--tool-danger-border);
}
.ds-verify-icon {
    width: 2.25rem;
    height: 2.25rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.ds-verify-icon--valid {
    background: var(--tool-ok-dim);
    color: var(--tool-ok);
    border: 1px solid var(--tool-ok-border);
}
.ds-verify-icon--invalid {
    background: var(--tool-danger-dim);
    color: var(--tool-danger);
    border: 1px solid var(--tool-danger-border);
}
.ds-verify-title {
    font-size: 0.9375rem;
    font-weight: 700;
    color: var(--tool-text-1);
    margin: 0 0 0.2rem;
}
.ds-verify-msg {
    font-size: 0.775rem;
    color: var(--tool-text-2);
    margin: 0;
    line-height: 1.5;
}

.ds-steps-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1rem;
}
@media (min-width: 860px) {
    .ds-steps-grid {
        grid-template-columns: 1fr 1fr;
    }
}
.ds-step-col {
    display: flex;
    flex-direction: column;
    gap: 0.625rem;
}
.ds-steps-title {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    margin: 0;
}
.ds-steps-title--enc {
    color: var(--tool-enc-text);
}
.ds-steps-title--dec {
    color: var(--tool-dec-text);
}
.ds-step-card {
    display: flex;
    gap: 0.625rem;
    padding: 0.75rem;
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-md);
    background: var(--tool-card-bg);
}
.ds-step-num {
    width: 1.375rem;
    height: 1.375rem;
    border-radius: 50%;
    font-size: 0.65rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-top: 0.1rem;
}
.ds-step-num--enc {
    background: var(--tool-enc-dim);
    color: var(--tool-enc-text);
    border: 1px solid var(--tool-enc-border);
}
.ds-step-num--ok {
    background: var(--tool-ok-dim);
    color: var(--tool-ok-text);
    border: 1px solid var(--tool-ok-border);
}
.ds-step-num--danger {
    background: var(--tool-danger-dim);
    color: var(--tool-danger-text);
    border: 1px solid var(--tool-danger-border);
}
.ds-step-body {
    flex: 1;
    min-width: 0;
}
.ds-step-name {
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--tool-text-1);
    margin: 0 0 0.2rem;
}
.ds-step-desc {
    font-size: 0.7rem;
    color: var(--tool-text-2);
    margin: 0 0 0.3rem;
    line-height: 1.5;
}
.ds-step-line {
    font-size: 0.7rem;
    color: var(--tool-text-2);
    margin: 0.15rem 0 0;
    line-height: 1.45;
    word-break: break-word;
    font-family: var(--tool-font-mono);
}
.ds-step-line span {
    font-family: inherit;
    color: var(--tool-text-1);
    font-weight: 600;
}
.ds-empty {
    font-size: 0.78rem;
    color: var(--tool-text-3);
    margin: 0;
}

.ds-toast {
    position: fixed;
    bottom: 1.5rem;
    right: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.875rem 1rem;
    border-radius: var(--tool-r-md);
    border: 1px solid var(--tool-border);
    box-shadow: var(--tool-shadow-toast);
    font-size: 0.875rem;
    z-index: 50;
    max-width: 380px;
}
.ds-toast--error {
    background: var(--tool-danger-dim);
    border-color: var(--tool-danger-border);
    color: var(--tool-danger-text);
}
.ds-toast--success {
    background: var(--tool-ok-dim);
    border-color: var(--tool-ok-border);
    color: var(--tool-ok-text);
}
.ds-toast-close {
    background: none;
    border: none;
    color: inherit;
    opacity: 0.7;
    cursor: pointer;
    padding: 0.125rem;
    display: flex;
    align-items: center;
}
.ds-toast-close:hover {
    opacity: 1;
}

.ds-toast-enter-active {
    transition:
        opacity 0.3s ease,
        transform 0.3s ease;
}
.ds-toast-leave-active {
    transition:
        opacity 0.25s ease,
        transform 0.25s ease;
}
.ds-toast-enter-from {
    opacity: 0;
    transform: translateY(12px);
}
.ds-toast-leave-to {
    opacity: 0;
    transform: translateY(12px);
}
</style>
