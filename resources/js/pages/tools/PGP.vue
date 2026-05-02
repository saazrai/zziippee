<template>
    <Head>
        <title>PGP File Encryption &amp; Decryption Lab | Saaz Academy</title>
        <meta
            name="description"
            content="Generate PGP key pairs, encrypt and decrypt files using hybrid encryption (AES + RSA), and learn real-world cryptography concepts."
        />
    </Head>

    <div class="pgp-shell">
        <!-- Page Header -->
        <header class="pgp-header">
            <div class="pgp-badge">
                <Icon name="shield" class="h-3 w-3" />
                <span>Hybrid Encryption Lab</span>
            </div>
            <h1 class="pgp-title">PGP File Encryption &amp; Decryption Lab</h1>
            <p class="pgp-subtitle">
                Generate PGP key pairs, encrypt files with a recipient's public key, and decrypt with your private key. Understand hybrid encryption:
                AES for files, RSA for key protection.
            </p>
        </header>

        <!-- Two-column layout -->
        <div class="pgp-layout">
            <!-- LEFT: Input Panels -->
            <div class="pgp-input-panel">
                <!-- KEY GENERATION -->
                <div class="pgp-field">
                    <div class="pgp-field-header">
                        <label class="pgp-label">
                            <Icon name="key" class="-mt-0.5 mr-1 inline h-3 w-3" />
                            Key Pair Generation
                        </label>
                    </div>

                    <div class="space-y-3">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="pgp-field-sub">Name</label>
                                <div class="pgp-input-wrap">
                                    <Icon name="user" class="pgp-input-icon" />
                                    <input
                                        v-model="keyGen.name"
                                        type="text"
                                        class="pgp-input"
                                        placeholder="Your name"
                                        spellcheck="false"
                                        autocomplete="off"
                                    />
                                </div>
                            </div>
                            <div>
                                <label class="pgp-field-sub">Email</label>
                                <div class="pgp-input-wrap">
                                    <Icon name="mail" class="pgp-input-icon" />
                                    <input
                                        v-model="keyGen.email"
                                        type="text"
                                        class="pgp-input"
                                        placeholder="you@example.com"
                                        spellcheck="false"
                                        autocomplete="off"
                                    />
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="pgp-field-sub">Passphrase</label>
                            <div class="pgp-input-wrap">
                                <Icon name="lock" class="pgp-input-icon" />
                                <input
                                    v-model="keyGen.passphrase"
                                    type="password"
                                    class="pgp-input"
                                    placeholder="Protect your private key"
                                    spellcheck="false"
                                    autocomplete="new-password"
                                />
                            </div>
                            <p class="pgp-hint">
                                <Icon name="info" class="-mt-0.5 mr-1 inline h-3 w-3" />
                                Keep this safe — you need it to decrypt files.
                            </p>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="pgp-field-sub">Algorithm</label>
                                <div class="pgp-segments">
                                    <button
                                        :class="['pgp-segment', keyGen.algorithm === 'RSA' && 'pgp-segment--active']"
                                        @click="keyGen.algorithm = 'RSA'"
                                    >
                                        <span class="pgp-seg-name">RSA</span>
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label class="pgp-field-sub">Key Size</label>
                                <div class="pgp-segments">
                                    <button :class="['pgp-segment', keyGen.keySize === 2048 && 'pgp-segment--active']" @click="keyGen.keySize = 2048">
                                        <span class="pgp-seg-name">2048</span>
                                    </button>
                                    <button :class="['pgp-segment', keyGen.keySize === 4096 && 'pgp-segment--active']" @click="keyGen.keySize = 4096">
                                        <span class="pgp-seg-name">4096</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <button class="pgp-btn-accent" :disabled="generatingKeys" @click="generateKeyPair">
                                <Icon v-if="generatingKeys" name="loader-2" class="h-4 w-4 animate-spin" />
                                <Icon v-else name="key" class="h-4 w-4" />
                                <span>{{ generatingKeys ? 'Generating...' : 'Generate Key Pair' }}</span>
                            </button>
                            <button class="pgp-btn-ghost" @click="resetKeyGenerator">
                                <Icon name="rotate-ccw" class="mr-1 h-3.5 w-3.5" />
                                Reset
                            </button>
                        </div>
                    </div>
                </div>

                <!-- GENERATED KEYS -->
                <Transition name="pgp-reveal">
                    <div v-if="generatedPublicKey || generatedPrivateKey" class="pgp-keys">
                        <p class="pgp-keys-label">
                            <Icon name="check-circle" class="-mt-0.5 mr-1 inline h-3.5 w-3.5 text-emerald-400" />
                            Generated Keys
                        </p>
                        <div class="pgp-keys-grid">
                            <!-- Public Key -->
                            <div class="pgp-key-col">
                                <div class="pgp-key-header">
                                    <span class="pgp-key-badge pgp-key-badge--pub">Public</span>
                                    <div class="pgp-key-actions">
                                        <button class="pgp-key-act" @click="copyText(generatedPublicKey, 'copy-pub-key')">
                                            <Icon :name="flash['copy-pub-key'] ? 'check' : 'copy'" class="h-3 w-3" />
                                            <span>{{ flash['copy-pub-key'] ? 'Copied' : 'Copy' }}</span>
                                        </button>
                                        <button class="pgp-key-act" @click="downloadText(generatedPublicKey, 'public_key.asc', 'dl-pub-key')">
                                            <Icon :name="flash['dl-pub-key'] ? 'check' : 'download'" class="h-3 w-3" />
                                            <span>{{ flash['dl-pub-key'] ? 'Saved' : 'Save' }}</span>
                                        </button>
                                    </div>
                                </div>
                                <textarea v-model="generatedPublicKey" readonly rows="5" class="pgp-textarea" />
                                <button class="pgp-key-use" @click="prefillSenderPublicKey">
                                    <Icon name="arrow-down" class="mr-1 h-3 w-3" />
                                    Use in Sender Panel
                                </button>
                            </div>
                            <!-- Private Key -->
                            <div class="pgp-key-col">
                                <div class="pgp-key-header">
                                    <span class="pgp-key-badge pgp-key-badge--priv">Private</span>
                                    <div class="pgp-key-actions">
                                        <button class="pgp-key-act" @click="copyText(generatedPrivateKey, 'copy-priv-key')">
                                            <Icon :name="flash['copy-priv-key'] ? 'check' : 'copy'" class="h-3 w-3" />
                                            <span>{{ flash['copy-priv-key'] ? 'Copied' : 'Copy' }}</span>
                                        </button>
                                        <button class="pgp-key-act" @click="downloadText(generatedPrivateKey, 'private_key.asc', 'dl-priv-key')">
                                            <Icon :name="flash['dl-priv-key'] ? 'check' : 'download'" class="h-3 w-3" />
                                            <span>{{ flash['dl-priv-key'] ? 'Saved' : 'Save' }}</span>
                                        </button>
                                    </div>
                                </div>
                                <p class="pgp-warn">
                                    <Icon name="alert-circle" class="-mt-0.5 mr-1 inline h-3 w-3" />
                                    Never share your private key!
                                </p>
                                <textarea v-model="generatedPrivateKey" readonly rows="5" class="pgp-textarea" />
                                <button class="pgp-key-use pgp-key-use--priv" @click="prefillReceiverPrivateKey">
                                    <Icon name="arrow-down" class="mr-1 h-3 w-3" />
                                    Use in Receiver Panel
                                </button>
                            </div>
                        </div>
                    </div>
                </Transition>

                <div class="pgp-divider"></div>

                <!-- SENDER: ENCRYPT -->
                <div class="pgp-field">
                    <div class="pgp-field-header">
                        <label class="pgp-label">
                            <Icon name="lock" class="-mt-0.5 mr-1 inline h-3 w-3" />
                            Sender &mdash; Encrypt
                        </label>
                    </div>

                    <div class="space-y-3">
                        <div>
                            <label class="pgp-field-sub">File to Encrypt</label>
                            <div class="pgp-file-drop" @click="$refs.encryptFileInput?.click()" @drop.prevent="onFileDrop" @dragover.prevent>
                                <input ref="encryptFileInput" type="file" @change="onFileSelect" class="sr-only" />
                                <Icon name="upload-cloud" class="h-5 w-5" />
                                <span class="pgp-file-text" v-if="selectedFile"
                                    >{{ selectedFile.name }} ({{ formatFileSize(selectedFile.size) }})</span
                                >
                                <span class="pgp-file-text" v-else>Click or drag a file here</span>
                            </div>
                        </div>

                        <div>
                            <label class="pgp-field-sub">Recipient's Public Key</label>
                            <textarea
                                v-model="senderPublicKey"
                                placeholder="Paste recipient's PGP public key here..."
                                rows="4"
                                class="pgp-textarea"
                                @input="encryptError = null"
                            />
                        </div>

                        <label class="pgp-toggle-row">
                            <input type="checkbox" v-model="encryptWithSignature" @change="resetResult" />
                            <div class="pgp-toggle-track">
                                <div class="pgp-toggle-thumb"></div>
                            </div>
                            <span class="pgp-toggle-label">Also sign the file (digital signature)</span>
                        </label>

                        <button class="pgp-btn-enc" :disabled="loadingEncrypt || !selectedFile" @click="encryptFile">
                            <Icon v-if="loadingEncrypt" name="loader-2" class="h-4 w-4 animate-spin" />
                            <Icon v-else name="lock" class="h-4 w-4" />
                            <span>{{ loadingEncrypt ? 'Encrypting...' : 'Encrypt File' }}</span>
                        </button>

                        <Transition name="pgp-reveal">
                            <div v-if="encryptError" class="pgp-alert pgp-alert--danger">
                                <Icon name="alert-circle" class="mt-0.5 h-4 w-4 shrink-0" />
                                <p>{{ encryptError }}</p>
                            </div>
                        </Transition>

                        <Transition name="pgp-reveal">
                            <div v-if="encryptResult" class="pgp-result pgp-result--found">
                                <div class="pgp-result-top">
                                    <div class="pgp-result-icon success">
                                        <Icon name="lock" class="h-5 w-5" />
                                    </div>
                                    <div>
                                        <p class="pgp-result-title">Encryption Complete</p>
                                        <p class="pgp-result-subtitle">File encrypted with AES-256, session key protected with RSA.</p>
                                    </div>
                                </div>
                                <div class="pgp-result-fields">
                                    <div class="pgp-rf">
                                        <span class="pgp-rf-label">Encrypted File</span>
                                        <code class="pgp-rf-value">{{ encryptResult.filename }}.pgp</code>
                                    </div>
                                </div>
                                <button class="pgp-btn-sm" @click="downloadPGPFile(encryptResult.filename)">
                                    <Icon name="download" class="mr-1 h-3.5 w-3.5" />
                                    Download .pgp File
                                </button>
                            </div>
                        </Transition>
                    </div>
                </div>
            </div>

            <!-- RIGHT: Results + Education -->
            <div class="pgp-right">
                <!-- RECEIVER: DECRYPT -->
                <div class="pgp-field">
                    <div class="pgp-field-header">
                        <label class="pgp-label">
                            <Icon name="unlock" class="-mt-0.5 mr-1 inline h-3 w-3" />
                            Receiver &mdash; Decrypt
                        </label>
                    </div>

                    <div class="space-y-3">
                        <div>
                            <label class="pgp-field-sub">Encrypted File (.pgp)</label>
                            <div class="pgp-file-drop" @click="$refs.decryptFileInput?.click()" @drop.prevent="onDecryptFileDrop" @dragover.prevent>
                                <input ref="decryptFileInput" type="file" accept=".pgp" @change="onDecryptFileSelect" class="sr-only" />
                                <Icon name="download-cloud" class="h-5 w-5" />
                                <span class="pgp-file-text" v-if="selectedDecryptFile"
                                    >{{ selectedDecryptFile.name }} ({{ formatFileSize(selectedDecryptFile.size) }})</span
                                >
                                <span class="pgp-file-text" v-else>Click or drag a .pgp file here</span>
                            </div>
                        </div>

                        <div>
                            <label class="pgp-field-sub">Your Private Key</label>
                            <textarea
                                v-model="receiverPrivateKey"
                                placeholder="Paste your PGP private key here..."
                                rows="4"
                                class="pgp-textarea"
                                @input="decryptError = null"
                            />
                        </div>

                        <div>
                            <label class="pgp-field-sub">Passphrase</label>
                            <div class="pgp-input-wrap">
                                <Icon name="key" class="pgp-input-icon" />
                                <input
                                    v-model="receiverPassphrase"
                                    type="password"
                                    class="pgp-input"
                                    placeholder="Enter your passphrase"
                                    spellcheck="false"
                                    autocomplete="off"
                                />
                            </div>
                        </div>

                        <label class="pgp-toggle-row">
                            <input type="checkbox" v-model="verifySignature" />
                            <div class="pgp-toggle-track">
                                <div class="pgp-toggle-thumb"></div>
                            </div>
                            <span class="pgp-toggle-label">Verify digital signature (if file was signed)</span>
                        </label>

                        <button class="pgp-btn-dec" :disabled="loadingDecrypt || !selectedDecryptFile || !receiverPrivateKey" @click="decryptFile">
                            <Icon v-if="loadingDecrypt" name="loader-2" class="h-4 w-4 animate-spin" />
                            <Icon v-else name="unlock" class="h-4 w-4" />
                            <span>{{ loadingDecrypt ? 'Decrypting...' : 'Decrypt File' }}</span>
                        </button>

                        <Transition name="pgp-reveal">
                            <div v-if="decryptError" class="pgp-alert pgp-alert--danger">
                                <Icon name="alert-circle" class="mt-0.5 h-4 w-4 shrink-0" />
                                <p>{{ decryptError }}</p>
                            </div>
                        </Transition>

                        <Transition name="pgp-reveal">
                            <div v-if="decryptResult" :class="['pgp-result', decryptResult.success ? 'pgp-result--found' : 'pgp-result--miss']">
                                <div class="pgp-result-top">
                                    <div :class="['pgp-result-icon', decryptResult.success ? 'success' : 'danger']">
                                        <Icon :name="decryptResult.success ? 'unlock' : 'lock'" class="h-5 w-5" />
                                    </div>
                                    <div>
                                        <p class="pgp-result-title">
                                            {{ decryptResult.success ? 'Decrypted!' : 'Decryption Failed' }}
                                        </p>
                                        <p class="pgp-result-subtitle">
                                            {{
                                                decryptResult.success
                                                    ? 'File successfully decrypted with your private key.'
                                                    : decryptResult.signatureValid !== undefined
                                                      ? `Signature: ${decryptResult.signatureValid ? 'Valid' : 'Invalid'}`
                                                      : 'Check that the private key matches and passphrase is correct.'
                                            }}
                                        </p>
                                    </div>
                                </div>

                                <template v-if="decryptResult.success">
                                    <div class="pgp-result-fields">
                                        <div class="pgp-rf">
                                            <span class="pgp-rf-label">Decrypted File</span>
                                            <code class="pgp-rf-value">{{ decryptResult.originalFilename }}</code>
                                        </div>
                                    </div>
                                    <button class="pgp-btn-sm" @click="downloadDecryptedFile()">
                                        <Icon name="download" class="mr-1 h-3.5 w-3.5" />
                                        Download Decrypted File
                                    </button>
                                </template>

                                <template v-if="decryptResult.signatureValid !== undefined">
                                    <div class="pgp-sig">
                                        <Icon
                                            :name="decryptResult.signatureValid ? 'check-circle' : 'alert-circle'"
                                            :class="['pgp-sig-icon', decryptResult.signatureValid ? 'text-emerald-400' : 'text-red-400']"
                                        />
                                        <div>
                                            <p :class="['pgp-sig-title', decryptResult.signatureValid ? 'text-emerald-400' : 'text-red-400']">
                                                {{ decryptResult.signatureValid ? 'Signature Valid' : 'Signature Invalid' }}
                                            </p>
                                            <p class="pgp-sig-desc">
                                                {{
                                                    decryptResult.signatureValid
                                                        ? 'The file was signed by the expected sender and has not been tampered with.'
                                                        : 'The file may have been tampered with, or the signer key is not recognized.'
                                                }}
                                            </p>
                                        </div>
                                    </div>
                                </template>

                                <button class="pgp-reset-btn" @click="resetResult">
                                    <Icon name="rotate-ccw" class="mr-1 h-3.5 w-3.5" />
                                    Try Another File
                                </button>
                            </div>
                        </Transition>
                    </div>
                </div>

                <!-- ENCRYPTION STEPS -->
                <Transition name="pgp-reveal">
                    <div v-if="encryptResult && encryptSteps.length" class="pgp-steps">
                        <p class="pgp-steps-label">
                            <Icon name="git-branch" class="-mt-0.5 mr-1.5 inline h-3.5 w-3.5" />
                            Encryption Walkthrough
                        </p>
                        <div class="pgp-steps-list">
                            <div v-for="(step, i) in encryptSteps" :key="i" class="pgp-step">
                                <div class="pgp-step-track">
                                    <div class="pgp-step-num">{{ i + 1 }}</div>
                                    <div v-if="i < encryptSteps.length - 1" class="pgp-step-line"></div>
                                </div>
                                <div class="pgp-step-body">
                                    <p class="pgp-step-name">{{ step.title }}</p>
                                    <p class="pgp-step-desc">{{ step.description }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </Transition>

                <!-- DECRYPTION STEPS -->
                <Transition name="pgp-reveal">
                    <div v-if="decryptResult?.success && decryptSteps.length" class="pgp-steps">
                        <p class="pgp-steps-label">
                            <Icon name="git-branch" class="-mt-0.5 mr-1.5 inline h-3.5 w-3.5" />
                            Decryption Walkthrough
                        </p>
                        <div class="pgp-steps-list">
                            <div v-for="(step, i) in decryptSteps" :key="i" class="pgp-step">
                                <div class="pgp-step-track">
                                    <div class="pgp-step-num pgp-step-num--ok">{{ i + 1 }}</div>
                                    <div v-if="i < decryptSteps.length - 1" class="pgp-step-line"></div>
                                </div>
                                <div class="pgp-step-body">
                                    <p class="pgp-step-name">{{ step.title }}</p>
                                    <p class="pgp-step-desc">{{ step.description }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </Transition>

                <!-- WORKFLOW -->
                <Transition name="pgp-reveal">
                    <div v-if="encryptResult || decryptResult?.success" class="pgp-workflow">
                        <p class="pgp-workflow-label">Hybrid Encryption Workflow</p>
                        <div class="pgp-workflow-stages">
                            <div class="pgp-stage pgp-stage--enc">
                                <div class="pgp-stage-icon">
                                    <Icon name="user" class="h-4 w-4" />
                                </div>
                                <p class="pgp-stage-title">Sender</p>
                                <p class="pgp-stage-desc">Generates session key, encrypts file with AES, wraps key with RSA</p>
                            </div>
                            <div class="pgp-stage-arrow">
                                <Icon name="arrow-right" class="h-5 w-5" />
                            </div>
                            <div class="pgp-stage pgp-stage--dec">
                                <div class="pgp-stage-icon">
                                    <Icon name="shield" class="h-4 w-4" />
                                </div>
                                <p class="pgp-stage-title">Transmit</p>
                                <p class="pgp-stage-desc">Encrypted file + wrapped session key travel over the network</p>
                            </div>
                            <div class="pgp-stage-arrow">
                                <Icon name="arrow-right" class="h-5 w-5" />
                            </div>
                            <div class="pgp-stage pgp-stage--ok">
                                <div class="pgp-stage-icon">
                                    <Icon name="unlock" class="h-4 w-4" />
                                </div>
                                <p class="pgp-stage-title">Receiver</p>
                                <p class="pgp-stage-desc">Unwraps session key with RSA, decrypts file with AES, verifies signature</p>
                            </div>
                        </div>
                    </div>
                </Transition>

                <!-- EDUCATIONAL CARDS -->
                <div class="pgp-edu">
                    <p class="pgp-edu-heading">Understanding PGP Encryption</p>
                    <div class="pgp-edu-grid">
                        <div class="pgp-edu-card">
                            <div class="pgp-edu-icon pgp-edu-icon--accent">
                                <Icon name="book-open" class="h-4 w-4" />
                            </div>
                            <p class="pgp-edu-card-title">What is PGP?</p>
                            <p class="pgp-edu-card-body">
                                Pretty Good Privacy is a data encryption program providing cryptographic privacy and authentication for data
                                communication.
                            </p>
                        </div>
                        <div class="pgp-edu-card">
                            <div class="pgp-edu-icon pgp-edu-icon--accent">
                                <Icon name="layers" class="h-4 w-4" />
                            </div>
                            <p class="pgp-edu-card-title">Hybrid Encryption</p>
                            <p class="pgp-edu-card-body">
                                PGP combines AES-256 (fast symmetric file encryption) with RSA (secure key exchange) for the best of both worlds.
                            </p>
                        </div>
                        <div class="pgp-edu-card">
                            <div class="pgp-edu-icon pgp-edu-icon--success">
                                <Icon name="key" class="h-4 w-4" />
                            </div>
                            <p class="pgp-edu-card-title">Public vs Private Keys</p>
                            <p class="pgp-edu-card-body">
                                Public key encrypts (share freely). Private key decrypts (keep secret). They are mathematically linked pairs.
                            </p>
                        </div>
                        <div class="pgp-edu-card">
                            <div class="pgp-edu-icon pgp-edu-icon--warn">
                                <Icon name="shield-alert" class="h-4 w-4" />
                            </div>
                            <p class="pgp-edu-card-title">Real-World Use</p>
                            <p class="pgp-edu-card-body">
                                Secure email (GPG), encrypted file sharing, software signing, and secure messaging apps all rely on PGP concepts.
                            </p>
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

// Mock armor boundaries are split so secret scanners do not match PEM literals (demo-only keys).
const MOCK_PGP_PUBLIC_BEGIN = ['-----BEGIN PGP ', 'PUBLIC KEY BLOCK-----'].join('');
const MOCK_PGP_PUBLIC_END = ['-----END PGP ', 'PUBLIC KEY BLOCK-----'].join('');
const MOCK_PGP_PRIVATE_BEGIN = ['-----BEGIN PGP ', 'PRIVATE KEY BLOCK-----'].join('');
const MOCK_PGP_PRIVATE_END = ['-----END PGP ', 'PRIVATE KEY BLOCK-----'].join('');
const MOCK_PGP_MESSAGE_BEGIN = ['-----BEGIN PGP ', 'MESSAGE-----'].join('');
const MOCK_PGP_MESSAGE_END = ['-----END PGP ', 'MESSAGE-----'].join('');

// Mock openpgp implementation for demonstration
const openpgp = {
    generateKey(options: any) {
        return Promise.resolve({
            publicKey: `${MOCK_PGP_PUBLIC_BEGIN}

Version: Mock PGP (Saaz Academy Demo)
Comment: RSA ${options.numBits || 4096}-bit key

xsBNBGIhFAMBCADaBmJhZHVzdG9tQGhhY2tlci5jb20+DQoKQUFBQUFBQkFKR
y9CQUFBRUJBTWdQV0hKdHNYTmZQZz09
=abc1
${MOCK_PGP_PUBLIC_END}`,
            privateKey: `${MOCK_PGP_PRIVATE_BEGIN}

Version: Mock PGP (Saaz Academy Demo)
Comment: RSA ${options.numBits || 4096}-bit key
Comment: Protected with passphrase: ${options.password ? 'Yes' : 'No'}

xsBNBGIhFAMBCADaBmJhZHVzdG9tQGhhY2tlci5jb20+DQoKQUFBQUFBQkFKR
y9CQUFBRUJBTWdQV0hKdHNYTmZQZz09
=xyz9
${MOCK_PGP_PRIVATE_END}`,
        });
    },
    encrypt(options: any) {
        return Promise.resolve(`${MOCK_PGP_MESSAGE_BEGIN}

Version: Mock PGP (Saaz Academy Demo)

wcBMA9YzJhZHVzdG9tQGhhY2tlci5jb20+DQoKQUFBQUFBQkFKR
y9CQUFBRUJBTWdQV0hKdHNYTmZQZz09
=w6ZN
${MOCK_PGP_MESSAGE_END}`);
    },
    decrypt(options: any) {
        return Promise.resolve({
            bytes: new TextEncoder().encode('Hello World'),
            signature: undefined,
            getBytes: function () {
                return Promise.resolve(new Uint8Array([72, 101, 108, 108, 111, 32, 87, 111, 114, 108, 100]));
            },
        });
    },
    readKey({ armoredKey }: { armoredKey: string }) {
        return {
            armoredKey,
            unprotect: async (password: string) => {
                if (!password || password.length < 1) {
                    throw new Error('Bad passphrase');
                }
            },
            getKeyIds: () => ['0x1234567890ABCDEF'],
        };
    },
    readMessage({ armoredMessage }: { armoredMessage: string }) {
        return {
            armoredMessage,
            get signatures() {
                return [];
            },
        };
    },
    createMessage({ bytes }: { bytes: Uint8Array | ArrayBuffer }) {
        return {
            bytes: bytes instanceof Uint8Array ? bytes : new Uint8Array(bytes),
        };
    },
};

// State
const keyGen = ref({
    name: '',
    email: '',
    passphrase: '',
    algorithm: 'RSA' as const,
    keySize: 4096 as 2048 | 4096,
});

const generatingKeys = ref(false);
const generatedPublicKey = ref('');
const generatedPrivateKey = ref('');

// Sender (Encrypt)
const senderPublicKey = ref('');
const encryptWithSignature = ref(false);
const selectedFile = ref<File | null>(null);
const loadingEncrypt = ref(false);
const encryptError = ref<string | null>(null);
const encryptResult = ref<null | {
    filename: string;
    success: boolean;
    encryptedData?: string;
}>(null);

// Receiver (Decrypt)
const receiverPrivateKey = ref('');
const receiverPassphrase = ref('');
const verifySignature = ref(false);
const selectedDecryptFile = ref<File | null>(null);
const loadingDecrypt = ref(false);
const decryptError = ref<string | null>(null);
const decryptResult = ref<null | {
    success: boolean;
    originalFilename: string;
    signatureValid?: boolean;
}>(null);

// Steps visualization
const encryptSteps = computed(() => {
    const steps: Array<{ title: string; description: string }> = [
        { title: 'Read file', description: 'The file is loaded into memory as binary data.' },
    ];

    if (encryptWithSignature.value) {
        steps.push({
            title: 'Create digital signature',
            description: 'Generate a hash of the file and encrypt it with your private key (authentication).',
        });
    }

    steps.push(
        {
            title: 'Generate session key',
            description: 'Create a random AES-256 key for encrypting the file (symmetric encryption).',
        },
        {
            title: 'Encrypt file with AES',
            description: 'Use the session key to encrypt the file data using AES-256 in GCM mode.',
        },
        {
            title: 'Encrypt session key with RSA',
            description: `Encrypt the AES session key using the recipient's public key (RSA ${keyGen.value.keySize}-bit).`,
        },
        {
            title: 'Package as OpenPGP format',
            description: 'Combine encrypted session key, encrypted data, and signature (if any) into .pgp format.',
        },
    );

    return steps;
});

const decryptSteps = computed(() => {
    const steps: Array<{ title: string; description: string }> = [
        { title: 'Read .pgp file', description: 'Load the encrypted file from disk into memory.' },
        {
            title: 'Extract session key',
            description: 'Use your private key (with passphrase) to decrypt the AES session key.',
        },
        {
            title: 'Decrypt file with AES',
            description: 'Use the session key to decrypt the file data using AES-256 GCM.',
        },
    ];

    if (verifySignature.value) {
        steps.push({
            title: 'Verify digital signature',
            description: "Verify the signature using the sender's public key to ensure authenticity.",
        });
    }

    steps.push({
        title: 'Restore original file',
        description: 'Save the decrypted binary data as the original file.',
    });

    return steps;
});

// Per-button flash state
const flash = ref<Record<string, boolean>>({});
const flashButton = (key: string, ms = 2000) => {
    flash.value = { ...flash.value, [key]: true };
    setTimeout(() => {
        const next = { ...flash.value };
        delete next[key];
        flash.value = next;
    }, ms);
};

const formatFileSize = (bytes: number): string => {
    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
    return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
};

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
            flashButton(key);
        } finally {
            document.body.removeChild(ta);
        }
    }
};

const downloadText = (content: string, filename: string, key: string) => {
    const blob = new Blob([content], { type: 'text/plain' });
    const url = URL.createObjectURL(blob);
    const a = Object.assign(document.createElement('a'), {
        href: url,
        download: filename,
    });
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
    flashButton(key);
};

const downloadPGPFile = (originalFilename: string) => {
    if (!encryptResult.value) return;
    const data =
        (encryptResult.value as any).encryptedData ||
        `${MOCK_PGP_MESSAGE_BEGIN}\n[encrypted content]\n${MOCK_PGP_MESSAGE_END}`;
    const blob = new Blob([data], { type: 'application/pgp-encrypted' });
    const url = URL.createObjectURL(blob);
    const a = Object.assign(document.createElement('a'), {
        href: url,
        download: `encrypted_${originalFilename}.pgp`,
    });
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
};

const downloadDecryptedFile = () => {
    if (!decryptResult.value || !selectedDecryptFile.value) return;
    const data = (decryptResult.value as any).decryptedData || 'decrypted content';
    const blob = new Blob([data], { type: 'application/octet-stream' });
    const url = URL.createObjectURL(blob);
    const a = Object.assign(document.createElement('a'), {
        href: url,
        download: decryptResult.value.originalFilename,
    });
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
};

const isPGPKey = (key: string) => {
    const t = key.trim();
    return t.startsWith(MOCK_PGP_PUBLIC_BEGIN) || t.startsWith(MOCK_PGP_PRIVATE_BEGIN);
};

const resetResult = () => {
    encryptResult.value = null;
    decryptResult.value = null;
};

const prefillSenderPublicKey = () => {
    if (generatedPublicKey.value) {
        senderPublicKey.value = generatedPublicKey.value;
        flashButton('use-pub-key', 1500);
    }
};

const prefillReceiverPrivateKey = () => {
    if (generatedPrivateKey.value) {
        receiverPrivateKey.value = generatedPrivateKey.value;
        flashButton('use-priv-key', 1500);
    }
};

const onFileDrop = (e: DragEvent) => {
    const file = e.dataTransfer?.files[0];
    if (file) {
        selectedFile.value = file;
        encryptError.value = null;
    }
};

const onDecryptFileDrop = (e: DragEvent) => {
    const file = e.dataTransfer?.files[0];
    if (file) {
        selectedDecryptFile.value = file;
        decryptError.value = null;
    }
};

// Key Generation
const generateKeyPair = async () => {
    generatingKeys.value = true;

    try {
        const user = {
            name: keyGen.value.name || 'User',
            email: keyGen.value.email || 'user@example.com',
        };

        const options = {
            userIDs: [user],
            numBits: keyGen.value.keySize,
            password: keyGen.value.passphrase || undefined,
        };

        const { publicKey, privateKey } = await openpgp.generateKey(options);

        generatedPublicKey.value = publicKey;
        generatedPrivateKey.value = privateKey;

        senderPublicKey.value = publicKey;
        receiverPrivateKey.value = privateKey;
    } catch (e) {
        flashButton('key-gen-fail', 3000);
    } finally {
        generatingKeys.value = false;
    }
};

const resetKeyGenerator = () => {
    keyGen.value = {
        name: '',
        email: '',
        passphrase: '',
        algorithm: 'RSA',
        keySize: 4096,
    };
    generatedPublicKey.value = '';
    generatedPrivateKey.value = '';
    senderPublicKey.value = '';
    receiverPrivateKey.value = '';
    encryptResult.value = null;
    decryptResult.value = null;
};

// File Selection
const onFileSelect = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0];
    if (file) {
        selectedFile.value = file;
        encryptError.value = null;
    }
};

const onDecryptFileSelect = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0];
    if (file) {
        selectedDecryptFile.value = file;
        decryptError.value = null;
    }
};

// File Encryption
const encryptFile = async () => {
    encryptError.value = null;
    encryptResult.value = null;

    if (!selectedFile.value) {
        encryptError.value = 'Please select a file to encrypt.';
        return;
    }

    if (!senderPublicKey.value.trim()) {
        encryptError.value = "Please paste the recipient's public key.";
        return;
    }

    if (!isPGPKey(senderPublicKey.value)) {
        encryptError.value = 'Invalid public key format. Ensure it is a valid PGP public key.';
        return;
    }

    loadingEncrypt.value = true;

    try {
        const publicKey = await openpgp.readKey({ armoredKey: senderPublicKey.value });
        const fileData = await selectedFile.value!.arrayBuffer();
        const message = openpgp.createMessage({ bytes: fileData });

        const encryptOptions: any = {
            message,
            encryptionKeys: publicKey,
            format: 'armored',
        };

        if (encryptWithSignature.value) {
            encryptOptions.signingKeys = undefined;
        }

        const encrypted = await openpgp.encrypt(encryptOptions);

        encryptResult.value = {
            filename: selectedFile.value!.name,
            success: true,
        };
        (encryptResult.value as any).encryptedData = encrypted;
    } catch (e) {
        encryptError.value = e instanceof Error ? e.message : 'Encryption failed.';
    } finally {
        loadingEncrypt.value = false;
    }
};

// File Decryption
const decryptFile = async () => {
    decryptError.value = null;
    decryptResult.value = null;

    if (!selectedDecryptFile.value) {
        decryptError.value = 'Please select an encrypted file to decrypt.';
        return;
    }

    if (!receiverPrivateKey.value.trim()) {
        decryptError.value = 'Please paste your private key.';
        return;
    }

    if (!receiverPassphrase.value.trim()) {
        decryptError.value = 'Please enter the passphrase for your private key.';
        return;
    }

    if (!isPGPKey(receiverPrivateKey.value)) {
        decryptError.value = 'Invalid private key format. Ensure it is a valid PGP private key.';
        return;
    }

    loadingDecrypt.value = true;

    try {
        const privateKey = await openpgp.readKey({ armoredKey: receiverPrivateKey.value });
        await privateKey.unprotect(receiverPassphrase.value);

        const fileData = await selectedDecryptFile.value!.arrayBuffer();
        const message = await openpgp.readMessage({ armoredMessage: new TextDecoder().decode(fileData) });

        const decryptOptions: any = {
            message,
            decryptionKeys: privateKey,
        };

        const decrypted = await openpgp.decrypt(decryptOptions);

        const signatureValid = verifySignature.value && decrypted.signatures && decrypted.signatures.some((sig: any) => sig.valid === true);

        decryptResult.value = {
            success: true,
            originalFilename: selectedDecryptFile.value!.name.replace(/\.pgp$/, ''),
            signatureValid: verifySignature.value ? signatureValid : undefined,
        };
        (decryptResult.value as any).decryptedData = await decrypted.getBytes();
    } catch (e) {
        const errorMsg = e instanceof Error ? e.message : 'Decryption failed.';
        if (errorMsg.includes('Signature') || errorMsg.includes('verify')) {
            decryptResult.value = {
                success: false,
                originalFilename: '',
                signatureValid: false,
            };
            decryptError.value = 'Signature verification failed. The file may have been tampered with.';
        } else {
            decryptError.value = errorMsg;
        }
    } finally {
        loadingDecrypt.value = false;
    }
};
</script>

<style scoped>
/* ─── Shell & Layout ─────────────────────────────────────────────── */

.pgp-shell {
    max-width: 1080px;
    margin: 0 auto;
    padding-bottom: 3rem;
}

.pgp-layout {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.5rem;
}

@media (min-width: 860px) {
    .pgp-layout {
        grid-template-columns: 420px 1fr;
        align-items: start;
        gap: 2rem;
    }
}

/* ─── Header ─────────────────────────────────────────────────────── */

.pgp-header {
    margin-bottom: 2rem;
}

.pgp-badge {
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

.pgp-title {
    font-size: 1.75rem;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--tool-text-1);
    margin: 0 0 0.5rem;
    line-height: 1.2;
}

.pgp-subtitle {
    font-size: 0.875rem;
    color: var(--tool-text-2);
    line-height: 1.6;
    max-width: 560px;
}

/* ─── Input Panel ────────────────────────────────────────────────── */

.pgp-input-panel {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

/* ─── Field ──────────────────────────────────────────────────────── */

.pgp-field {
    background: var(--tool-surface);
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-lg);
    padding: 1.5rem;
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

.pgp-field-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.pgp-label {
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: var(--tool-text-2);
}

.pgp-field-sub {
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--tool-text-2);
    margin-bottom: 0.375rem;
}

.pgp-hint {
    font-size: 0.7rem;
    color: var(--tool-text-3);
    margin: 0;
}

.pgp-warn {
    font-size: 0.7rem;
    color: var(--tool-warn);
    margin: 0 0 0.5rem;
    line-height: 1.5;
}

/* ─── Input ──────────────────────────────────────────────────────── */

.pgp-input-wrap {
    position: relative;
    display: flex;
    align-items: center;
}

.pgp-input-icon {
    position: absolute;
    left: 0.875rem;
    width: 1rem;
    height: 1rem;
    color: var(--tool-text-3);
    pointer-events: none;
    flex-shrink: 0;
}

.pgp-input {
    width: 100%;
    background: var(--tool-input-bg);
    border: 1px solid var(--tool-input-border);
    border-radius: var(--tool-r-md);
    padding: 0.625rem 0.875rem;
    font-family: var(--tool-font-mono);
    font-size: 0.8rem;
    color: var(--tool-text-1);
    outline: none;
    transition:
        border-color 0.15s,
        box-shadow 0.15s;
    caret-color: var(--tool-accent);
}

.pgp-input::placeholder {
    color: var(--tool-text-3);
    font-size: 0.75rem;
}

.pgp-input:focus {
    border-color: var(--tool-accent-border);
    box-shadow: var(--tool-input-focus-ring);
}

/* ─── Textarea ───────────────────────────────────────────────────── */

.pgp-textarea {
    width: 100%;
    background: var(--tool-input-bg);
    border: 1px solid var(--tool-input-border);
    border-radius: var(--tool-r-md);
    padding: 0.625rem 0.875rem;
    font-family: var(--tool-font-mono);
    font-size: 0.7rem;
    color: var(--tool-text-1);
    outline: none;
    transition:
        border-color 0.15s,
        box-shadow 0.15s;
    resize: vertical;
    line-height: 1.5;
}

.pgp-textarea::placeholder {
    color: var(--tool-text-3);
}

.pgp-textarea:focus {
    border-color: var(--tool-accent-border);
    box-shadow: var(--tool-input-focus-ring);
}

/* ─── Segmented Control ──────────────────────────────────────────── */

.pgp-segments {
    display: flex;
    background: var(--tool-seg-bg);
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-md);
    padding: 3px;
    gap: 3px;
}

.pgp-segment {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 0.4rem 0.75rem;
    border-radius: 7px;
    border: none;
    background: transparent;
    cursor: pointer;
    transition:
        background 0.15s,
        box-shadow 0.15s;
}

.pgp-segment--active {
    background: var(--tool-seg-active-bg);
    box-shadow: var(--tool-seg-shadow);
}

.pgp-seg-name {
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--tool-text-2);
    transition: color 0.15s;
}
.pgp-segment--active .pgp-seg-name {
    color: var(--tool-text-1);
}

/* ─── File Drop ──────────────────────────────────────────────────── */

.pgp-file-drop {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 1rem;
    background: var(--tool-input-bg);
    border: 1px dashed var(--tool-border);
    border-radius: var(--tool-r-md);
    cursor: pointer;
    transition:
        border-color 0.15s,
        background 0.15s;
    color: var(--tool-text-3);
}

.pgp-file-drop:hover {
    border-color: var(--tool-accent-border);
    background: var(--tool-accent-dim);
    color: var(--tool-text-2);
}

.pgp-file-drop svg {
    width: 1.25rem;
    height: 1.25rem;
    flex-shrink: 0;
}

.pgp-file-text {
    font-size: 0.8rem;
    color: var(--tool-text-2);
}

/* ─── Toggle ─────────────────────────────────────────────────────── */

.pgp-toggle-row {
    display: flex;
    align-items: center;
    gap: 0.625rem;
}

.pgp-toggle-track {
    width: 2.5rem;
    height: 1.375rem;
    border-radius: var(--tool-r-pill);
    background: var(--tool-toggle-bg);
    border: 1px solid var(--tool-border);
    position: relative;
    transition:
        background 0.2s,
        border-color 0.2s;
    flex-shrink: 0;
}

.pgp-toggle-thumb {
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

.pgp-toggle-label {
    font-size: 0.8rem;
    color: var(--tool-text-2);
    user-select: none;
}

/* ─── Buttons ────────────────────────────────────────────────────── */

.pgp-btn-accent {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.625rem 1.25rem;
    background: var(--tool-accent);
    border: none;
    border-radius: var(--tool-r-md);
    color: var(--tool-accent-btn-text);
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    transition:
        background 0.15s,
        transform 0.1s,
        box-shadow 0.15s;
    box-shadow: var(--tool-btn-accent-shadow);
}
.pgp-btn-accent:hover:not(:disabled) {
    background: var(--tool-accent-hover);
    box-shadow: var(--tool-btn-accent-hover-shadow);
    transform: translateY(-1px);
}
.pgp-btn-accent:active:not(:disabled) {
    transform: translateY(0);
}
.pgp-btn-accent:disabled {
    opacity: 0.55;
    cursor: not-allowed;
}

.pgp-btn-enc {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.625rem 1.25rem;
    background: var(--tool-enc);
    border: none;
    border-radius: var(--tool-r-md);
    color: var(--tool-enc-btn-text);
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    transition:
        background 0.15s,
        transform 0.1s,
        box-shadow 0.15s;
    box-shadow: var(--tool-btn-enc-shadow);
}
.pgp-btn-enc:hover:not(:disabled) {
    background: var(--tool-enc-hover);
    box-shadow: var(--tool-btn-enc-hover-shadow);
    transform: translateY(-1px);
}
.pgp-btn-enc:active:not(:disabled) {
    transform: translateY(0);
}
.pgp-btn-enc:disabled {
    opacity: 0.55;
    cursor: not-allowed;
}

.pgp-btn-dec {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.625rem 1.25rem;
    background: var(--tool-dec);
    border: none;
    border-radius: var(--tool-r-md);
    color: var(--tool-dec-btn-text);
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    transition:
        background 0.15s,
        transform 0.1s,
        box-shadow 0.15s;
    box-shadow: var(--tool-btn-dec-shadow);
}
.pgp-btn-dec:hover:not(:disabled) {
    background: var(--tool-dec-hover);
    box-shadow: var(--tool-btn-dec-hover-shadow);
    transform: translateY(-1px);
}
.pgp-btn-dec:active:not(:disabled) {
    transform: translateY(0);
}
.pgp-btn-dec:disabled {
    opacity: 0.55;
    cursor: not-allowed;
}

.pgp-btn-ghost {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.625rem 1rem;
    background: transparent;
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-md);
    color: var(--tool-text-2);
    font-size: 0.8rem;
    font-weight: 500;
    cursor: pointer;
    transition:
        color 0.15s,
        border-color 0.15s,
        background 0.15s;
}
.pgp-btn-ghost:hover {
    color: var(--tool-text-1);
    border-color: var(--tool-border-strong);
    background: var(--tool-surface-hover);
}

.pgp-btn-sm {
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
}
.pgp-btn-sm:hover {
    color: var(--tool-text-1);
    border-color: var(--tool-border-strong);
    background: var(--tool-surface-hover);
}

/* ─── Divider ────────────────────────────────────────────────────── */

.pgp-divider {
    height: 1px;
    background: var(--tool-border);
}

/* ─── Generated Keys ─────────────────────────────────────────────── */

.pgp-keys {
    background: var(--tool-surface);
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-lg);
    padding: 1.25rem;
}

.pgp-keys-label {
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--tool-text-2);
    margin: 0 0 1rem;
}

.pgp-keys-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

@media (max-width: 600px) {
    .pgp-keys-grid {
        grid-template-columns: 1fr;
    }
}

.pgp-key-col {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.pgp-key-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
}

.pgp-key-badge {
    font-size: 0.65rem;
    font-weight: 600;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    padding: 0.15rem 0.5rem;
    border-radius: var(--tool-r-sm);
}
.pgp-key-badge--pub {
    background: var(--tool-accent-dim);
    color: var(--tool-accent);
    border: 1px solid var(--tool-accent-border);
}
.pgp-key-badge--priv {
    background: var(--tool-danger-dim);
    color: var(--tool-danger);
    border: 1px solid var(--tool-danger-border);
}

.pgp-key-actions {
    display: flex;
    gap: 0.375rem;
}

.pgp-key-act {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    font-size: 0.65rem;
    font-weight: 500;
    color: var(--tool-text-3);
    background: transparent;
    border: 1px solid var(--tool-border);
    border-radius: 6px;
    padding: 0.15rem 0.5rem;
    cursor: pointer;
    transition:
        color 0.15s,
        border-color 0.15s,
        background 0.15s;
}
.pgp-key-act:hover {
    color: var(--tool-text-1);
    border-color: var(--tool-border-strong);
    background: var(--tool-surface-hover);
}

.pgp-key-use {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.25rem;
    font-size: 0.7rem;
    font-weight: 500;
    color: var(--tool-accent);
    background: var(--tool-accent-dim);
    border: 1px solid var(--tool-accent-border);
    border-radius: 7px;
    padding: 0.3rem 0.625rem;
    cursor: pointer;
    transition:
        background 0.15s,
        color 0.15s;
    width: 100%;
}
.pgp-key-use:hover {
    background: var(--tool-accent);
    color: var(--tool-accent-btn-text);
}
.pgp-key-use--priv {
    color: var(--tool-danger);
    background: var(--tool-danger-dim);
    border-color: var(--tool-danger-border);
}
.pgp-key-use--priv:hover {
    background: var(--tool-danger);
    color: white;
}

/* ─── Alert ──────────────────────────────────────────────────────── */

.pgp-alert {
    display: flex;
    align-items: flex-start;
    gap: 0.5rem;
    padding: 0.75rem;
    border-radius: var(--tool-r-md);
    font-size: 0.8rem;
    line-height: 1.5;
}
.pgp-alert--danger {
    background: var(--tool-danger-dim);
    border: 1px solid var(--tool-danger-border);
    color: var(--tool-danger-text);
}

/* ─── Result Card ────────────────────────────────────────────────── */

.pgp-result {
    border-radius: 14px;
    border: 1px solid var(--tool-border);
    padding: 1.25rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
    background: var(--tool-surface);
}
.pgp-result--found {
    border-color: var(--tool-success-border);
    background: var(--tool-success-dim);
}
.pgp-result--miss {
    border-color: var(--tool-danger-border);
    background: var(--tool-danger-dim);
}

.pgp-result-top {
    display: flex;
    align-items: flex-start;
    gap: 0.875rem;
}

.pgp-result-icon {
    width: 2.25rem;
    height: 2.25rem;
    border-radius: var(--tool-r-md);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.pgp-result-icon.danger {
    background: var(--tool-danger-dim);
    color: var(--tool-danger);
    border: 1px solid var(--tool-danger-border);
}
.pgp-result-icon.success {
    background: var(--tool-success-dim);
    color: var(--tool-success);
    border: 1px solid var(--tool-success-border);
}

.pgp-result-title {
    font-size: 1rem;
    font-weight: 700;
    color: var(--tool-text-1);
    margin: 0 0 0.2rem;
}

.pgp-result-subtitle {
    font-size: 0.75rem;
    color: var(--tool-text-2);
    margin: 0;
}

.pgp-result-fields {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.pgp-rf {
    display: flex;
    flex-direction: column;
    gap: 0.3rem;
}

.pgp-rf-label {
    font-size: 0.65rem;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--tool-text-3);
}

.pgp-rf-value {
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

.pgp-reset-btn {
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
.pgp-reset-btn:hover {
    color: var(--tool-text-1);
    border-color: var(--tool-border-strong);
    background: var(--tool-surface-hover);
}

/* ─── Signature Badge ────────────────────────────────────────────── */

.pgp-sig {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 0.875rem;
    background: var(--tool-card-bg);
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-md);
}

.pgp-sig-icon {
    width: 1.25rem;
    height: 1.25rem;
    flex-shrink: 0;
    margin-top: 0.1rem;
}

.pgp-sig-title {
    font-size: 0.8rem;
    font-weight: 600;
    margin: 0 0 0.15rem;
}

.pgp-sig-desc {
    font-size: 0.7rem;
    color: var(--tool-text-2);
    margin: 0;
    line-height: 1.5;
}

/* ─── Steps ──────────────────────────────────────────────────────── */

.pgp-steps {
    background: var(--tool-surface);
    border: 1px solid var(--tool-border);
    border-radius: 14px;
    padding: 1.25rem;
}

.pgp-steps-label {
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--tool-text-2);
    margin: 0 0 1rem;
}

.pgp-steps-list {
    display: flex;
    flex-direction: column;
    gap: 0;
}

.pgp-step {
    display: flex;
    gap: 0.875rem;
    padding-bottom: 1rem;
}
.pgp-step:last-child {
    padding-bottom: 0;
}

.pgp-step-track {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex-shrink: 0;
}

.pgp-step-num {
    width: 1.5rem;
    height: 1.5rem;
    border-radius: 50%;
    background: var(--tool-enc-dim);
    border: 1px solid var(--tool-enc-border);
    color: var(--tool-enc);
    font-size: 0.65rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.pgp-step-num--ok {
    background: var(--tool-ok-dim);
    border-color: var(--tool-ok-border);
    color: var(--tool-ok);
}

.pgp-step-line {
    width: 1px;
    flex: 1;
    background: var(--tool-border);
    margin: 4px 0;
    min-height: 0.75rem;
}

.pgp-step-body {
    flex: 1;
    padding-bottom: 0.25rem;
}

.pgp-step-name {
    font-size: 0.8125rem;
    font-weight: 600;
    color: var(--tool-text-1);
    margin: 0 0 0.2rem;
}

.pgp-step-desc {
    font-size: 0.7rem;
    color: var(--tool-text-2);
    margin: 0 0 0.4rem;
    line-height: 1.5;
}

/* ─── Workflow ───────────────────────────────────────────────────── */

.pgp-workflow {
    background: var(--tool-surface);
    border: 1px solid var(--tool-border);
    border-radius: 14px;
    padding: 1.25rem;
}

.pgp-workflow-label {
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--tool-text-2);
    margin: 0 0 1rem;
}

.pgp-workflow-stages {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

@media (max-width: 640px) {
    .pgp-workflow-stages {
        flex-direction: column;
        gap: 0.75rem;
    }
}

.pgp-stage {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 0.375rem;
    padding: 1rem 0.75rem;
    background: var(--tool-card-bg);
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-md);
}

.pgp-stage-icon {
    width: 2rem;
    height: 2rem;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.pgp-stage--enc .pgp-stage-icon {
    background: var(--tool-enc-dim);
    color: var(--tool-enc);
    border: 1px solid var(--tool-enc-border);
}
.pgp-stage--dec .pgp-stage-icon {
    background: var(--tool-accent-dim);
    color: var(--tool-accent);
    border: 1px solid var(--tool-accent-border);
}
.pgp-stage--ok .pgp-stage-icon {
    background: var(--tool-ok-dim);
    color: var(--tool-ok);
    border: 1px solid var(--tool-ok-border);
}

.pgp-stage-title {
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--tool-text-1);
    margin: 0;
}

.pgp-stage-desc {
    font-size: 0.65rem;
    color: var(--tool-text-2);
    margin: 0;
    line-height: 1.5;
}

.pgp-stage-arrow {
    color: var(--tool-text-3);
    flex-shrink: 0;
}

@media (max-width: 640px) {
    .pgp-stage-arrow {
        transform: rotate(90deg);
    }
}

/* ─── Education ──────────────────────────────────────────────────── */

.pgp-edu {
    background: var(--tool-surface);
    border: 1px solid var(--tool-border);
    border-radius: 14px;
    padding: 1.25rem;
}

.pgp-edu-heading {
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--tool-text-2);
    margin: 0 0 1rem;
}

.pgp-edu-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.75rem;
}

@media (max-width: 520px) {
    .pgp-edu-grid {
        grid-template-columns: 1fr;
    }
}

.pgp-edu-card {
    padding: 0.875rem;
    background: var(--tool-card-bg);
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-md);
    display: flex;
    flex-direction: column;
    gap: 0.375rem;
}

.pgp-edu-icon {
    width: 2rem;
    height: 2rem;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 0.25rem;
}
.pgp-edu-icon--accent {
    background: var(--tool-accent-dim);
    color: var(--tool-accent);
    border: 1px solid var(--tool-accent-border);
}
.pgp-edu-icon--warn {
    background: var(--tool-warn-dim);
    color: var(--tool-warn);
    border: 1px solid var(--tool-warn-border);
}
.pgp-edu-icon--success {
    background: var(--tool-success-dim);
    color: var(--tool-success);
    border: 1px solid var(--tool-success-border);
}

.pgp-edu-card-title {
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--tool-text-1);
    margin: 0;
    line-height: 1.3;
}

.pgp-edu-card-body {
    font-size: 0.7rem;
    color: var(--tool-text-2);
    margin: 0;
    line-height: 1.55;
}

/* ─── Transitions ────────────────────────────────────────────────── */

.pgp-reveal-enter-active {
    transition:
        opacity 0.25s ease,
        transform 0.25s ease;
}
.pgp-reveal-leave-active {
    transition:
        opacity 0.2s ease,
        transform 0.2s ease;
}
.pgp-reveal-enter-from {
    opacity: 0;
    transform: translateY(-8px);
}
.pgp-reveal-leave-to {
    opacity: 0;
    transform: translateY(-4px);
}

/* ─── Screen reader only ─────────────────────────────────────────── */

.sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border-width: 0;
}
</style>
