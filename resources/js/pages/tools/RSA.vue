<template>
  <Head>
    <title>RSA Encryption Lab | Saaz Academy</title>
    <meta name="description" content="Generate RSA key pairs, encrypt messages with the public key, decrypt with the private key, and visualize every cryptographic step." />
  </Head>

  <div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-10">
    <div class="max-w-7xl mx-auto px-4 space-y-8">

      <!-- Header -->
      <div>
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white tracking-tight">
          RSA Encryption Lab
        </h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Generate RSA key pairs, encrypt with the public key, decrypt with the private key, and follow every cryptographic step.
        </p>
      </div>

      <!-- ─── SECTION 1: KEY GENERATION ─────────────────────────── -->
      <Card>
        <CardHeader>
          <div class="flex items-center gap-2">
            <Icon name="key" class="w-5 h-5 text-blue-500" />
            <CardTitle>Key Generation</CardTitle>
          </div>
          <CardDescription>Generate an RSA key pair. Share the public key so others can encrypt messages for you; keep the private key secret to decrypt them.</CardDescription>
        </CardHeader>
        <CardContent class="space-y-4">
          <div class="space-y-2">
            <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Key Size (bits)</label>
            <div class="grid grid-cols-3 gap-3 max-w-sm">
              <Button
                v-for="size in [1024, 2048, 4096]"
                :key="size"
                :variant="keySize === size ? 'default' : 'outline'"
                :class="keySize === size ? 'bg-blue-600 hover:bg-blue-700 text-white' : ''"
                @click="keySize = size as 1024 | 2048 | 4096"
              >
                {{ size }}
              </Button>
            </div>
            <p class="text-xs text-gray-500 dark:text-gray-400">
              <Icon name="info" class="w-3 h-3 inline mr-1" />2048 bits recommended. 4096 for maximum security.
            </p>
          </div>

          <Button :disabled="loadingKeys" @click="generateKeys" class="bg-blue-600 hover:bg-blue-700 text-white">
            <Icon v-if="loadingKeys" name="loader-2" class="w-4 h-4 mr-2 animate-spin" />
            <Icon v-else name="key" class="w-4 h-4 mr-2" />
            {{ loadingKeys ? 'Generating…' : 'Generate Key Pair' }}
          </Button>

          <template v-if="generatedPublicKey || generatedPrivateKey">
            <Separator />
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
              <!-- Public Key -->
              <div class="space-y-2">
                <div class="flex items-center justify-between">
                  <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Public Key (X.509 PEM)</label>
                  <div class="flex gap-2">
                    <Button variant="outline" size="sm" @click="copyText(generatedPublicKey, 'Public key copied!')">
                      <Icon name="copy" class="w-3 h-3 mr-1" />Copy
                    </Button>
                    <Button variant="outline" size="sm" @click="downloadText(generatedPublicKey, 'public_key.pem')">
                      <Icon name="download" class="w-3 h-3 mr-1" />Download
                    </Button>
                  </div>
                </div>
                <Textarea v-model="generatedPublicKey" readonly rows="6" class="font-mono text-xs bg-gray-50 dark:bg-gray-900" />
                <Button variant="outline" size="sm" class="w-full text-blue-600 border-blue-300 hover:bg-blue-50 dark:hover:bg-blue-900/20" @click="prefillSenderPublicKey">
                  <Icon name="arrow-down" class="w-3 h-3 mr-1" />Use in Sender Panel
                </Button>
              </div>

              <!-- Private Key -->
              <div class="space-y-2">
                <div class="flex items-center justify-between">
                  <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Private Key (PKCS8 PEM)</label>
                  <div class="flex gap-2">
                    <Button variant="outline" size="sm" @click="copyText(generatedPrivateKey, 'Private key copied!')">
                      <Icon name="copy" class="w-3 h-3 mr-1" />Copy
                    </Button>
                    <Button variant="outline" size="sm" @click="downloadText(generatedPrivateKey, 'private_key.pem')">
                      <Icon name="download" class="w-3 h-3 mr-1" />Download
                    </Button>
                  </div>
                </div>
                <p class="text-xs text-amber-600 dark:text-amber-400">
                  <Icon name="alert-circle" class="w-3 h-3 inline mr-1" /><strong>Never share your private key.</strong>
                </p>
                <Textarea v-model="generatedPrivateKey" readonly rows="6" class="font-mono text-xs bg-gray-50 dark:bg-gray-900" />
                <Button variant="outline" size="sm" class="w-full text-blue-600 border-blue-300 hover:bg-blue-50 dark:hover:bg-blue-900/20" @click="prefillReceiverPrivateKey">
                  <Icon name="arrow-down" class="w-3 h-3 mr-1" />Use in Receiver Panel
                </Button>
              </div>
            </div>
          </template>
        </CardContent>
      </Card>

      <!-- ─── SECTIONS 2 + 3: SENDER / RECEIVER ────────────────── -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- SENDER PANEL (Encrypt) -->
        <Card class="border-l-4 border-l-blue-500">
          <CardHeader>
            <div class="flex items-center gap-2">
              <Icon name="lock" class="w-5 h-5 text-blue-500" />
              <CardTitle>Sender — Encrypt Message</CardTitle>
            </div>
            <CardDescription>Encrypt a plaintext message using the recipient's public key. Only the private key holder can decrypt it.</CardDescription>
          </CardHeader>
          <CardContent class="space-y-4">

            <div class="space-y-2">
              <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Recipient's Public Key</label>
              <Textarea v-model="senderPublicKey" placeholder="Paste PEM public key here…" rows="5" class="font-mono text-xs" />
            </div>

            <div class="space-y-2">
              <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Padding Mode</label>
              <div class="flex gap-2">
                <Button
                  v-for="mode in (['OAEP', 'PKCS1'] as const)"
                  :key="mode"
                  :variant="senderPaddingMode === mode ? 'default' : 'outline'"
                  size="sm"
                  :class="senderPaddingMode === mode ? 'bg-blue-600 hover:bg-blue-700 text-white' : ''"
                  @click="senderPaddingMode = mode"
                >
                  {{ mode === 'OAEP' ? 'OAEP (Recommended)' : 'PKCS#1 v1.5' }}
                </Button>
              </div>
              <p class="text-xs text-gray-500 dark:text-gray-400">
                <Icon name="info" class="w-3 h-3 inline mr-1" />OAEP is more secure. PKCS#1 v1.5 is for compatibility.
              </p>
            </div>

            <div class="space-y-2">
              <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Plaintext</label>
              <Textarea v-model="senderPlaintext" placeholder="Type the message to encrypt…" rows="4" class="resize-none" />
              <p class="text-xs text-gray-400">{{ senderPlaintext.length }} characters</p>
            </div>

            <Button :disabled="loadingEncrypt" @click="encryptMessage" class="w-full bg-blue-600 hover:bg-blue-700 text-white">
              <Icon v-if="loadingEncrypt" name="loader-2" class="w-4 h-4 mr-2 animate-spin" />
              <Icon v-else name="lock" class="w-4 h-4 mr-2" />
              {{ loadingEncrypt ? 'Encrypting…' : 'Encrypt Message' }}
            </Button>

            <template v-if="encryptResult">
              <Separator />
              <div class="space-y-1">
                <div class="flex items-center justify-between">
                  <label class="text-sm font-medium text-gray-700 dark:text-gray-300">
                    <Icon name="lock" class="w-3 h-3 inline mr-1 text-blue-500" />Ciphertext (Base64)
                  </label>
                  <Button variant="outline" size="sm" @click="copyText(encryptResult.ciphertext, 'Ciphertext copied!')">
                    <Icon name="copy" class="w-3 h-3 mr-1" />Copy
                  </Button>
                </div>
                <Textarea :model-value="encryptResult.ciphertext" readonly rows="4" class="font-mono text-xs bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800" />
              </div>

              <Button @click="sendToReceiver" class="w-full bg-green-600 hover:bg-green-700 text-white">
                <Icon name="send" class="w-4 h-4 mr-2" />
                Send to Receiver
              </Button>
            </template>
          </CardContent>
        </Card>

        <!-- RECEIVER PANEL (Decrypt) -->
        <Card class="border-l-4 border-l-cyan-500">
          <CardHeader>
            <div class="flex items-center gap-2">
              <Icon name="unlock" class="w-5 h-5 text-cyan-500" />
              <CardTitle>Receiver — Decrypt Message</CardTitle>
            </div>
            <CardDescription>Decrypt the ciphertext using your private key to recover the original plaintext.</CardDescription>
          </CardHeader>
          <CardContent class="space-y-4">

            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Ciphertext (Base64)</label>
                <Button
                  variant="outline"
                  size="sm"
                  class="text-red-600 border-red-300 hover:bg-red-50 dark:hover:bg-red-900/20"
                  @click="tamperCiphertext"
                  :disabled="!receiverCiphertext"
                >
                  <Icon name="zap" class="w-3 h-3 mr-1" />Tamper Ciphertext
                </Button>
              </div>
              <Textarea
                v-model="receiverCiphertext"
                placeholder="Ciphertext will auto-fill after Send, or paste manually…"
                rows="4"
                class="font-mono text-xs"
                :class="isTampered ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : ''"
              />
              <p v-if="isTampered" class="text-xs text-red-500 font-medium">
                <Icon name="alert-triangle" class="w-3 h-3 inline mr-1" />Ciphertext has been tampered — decryption should FAIL.
              </p>
            </div>

            <div class="space-y-2">
              <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Private Key</label>
              <Textarea v-model="receiverPrivateKey" placeholder="Paste PEM private key here…" rows="5" class="font-mono text-xs" />
            </div>

            <div class="space-y-2">
              <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Padding Mode</label>
              <div class="flex gap-2">
                <Button
                  v-for="mode in (['OAEP', 'PKCS1'] as const)"
                  :key="mode"
                  :variant="receiverPaddingMode === mode ? 'default' : 'outline'"
                  size="sm"
                  :class="receiverPaddingMode === mode ? 'bg-cyan-600 hover:bg-cyan-700 text-white' : ''"
                  @click="receiverPaddingMode = mode"
                >
                  {{ mode === 'OAEP' ? 'OAEP (Recommended)' : 'PKCS#1 v1.5' }}
                </Button>
              </div>
            </div>

            <Button :disabled="loadingDecrypt" @click="decryptMessage" class="w-full bg-cyan-600 hover:bg-cyan-700 text-white">
              <Icon v-if="loadingDecrypt" name="loader-2" class="w-4 h-4 mr-2 animate-spin" />
              <Icon v-else name="unlock" class="w-4 h-4 mr-2" />
              {{ loadingDecrypt ? 'Decrypting…' : 'Decrypt Message' }}
            </Button>

            <template v-if="decryptResult !== null">
              <Separator />

              <div
                :class="[
                  'rounded-lg border-2 p-4 text-center',
                  decryptResult.success
                    ? 'border-green-400 bg-green-50 dark:bg-green-900/20'
                    : 'border-red-400 bg-red-50 dark:bg-red-900/20',
                ]"
              >
                <div :class="['text-2xl font-bold', decryptResult.success ? 'text-green-600' : 'text-red-600']">
                  {{ decryptResult.success ? '✅ DECRYPTED' : '❌ DECRYPTION FAILED' }}
                </div>
                <p :class="['text-sm mt-1', decryptResult.success ? 'text-green-700 dark:text-green-400' : 'text-red-700 dark:text-red-400']">
                  {{ decryptResult.success
                    ? 'Ciphertext successfully decrypted with the private key.'
                    : 'Check that the private key matches and padding mode is correct.' }}
                </p>
              </div>

              <template v-if="decryptResult.success">
                <div class="space-y-1">
                  <div class="flex items-center justify-between">
                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">
                      <Icon name="unlock" class="w-3 h-3 inline mr-1 text-cyan-500" />Decrypted Plaintext
                    </label>
                    <Button variant="outline" size="sm" @click="copyText(decryptResult.plaintext, 'Plaintext copied!')">
                      <Icon name="copy" class="w-3 h-3 mr-1" />Copy
                    </Button>
                  </div>
                  <Textarea :model-value="decryptResult.plaintext" readonly rows="4" class="font-mono text-sm bg-cyan-50 dark:bg-cyan-900/20 border-cyan-200 dark:border-cyan-800" />
                </div>
              </template>
            </template>
          </CardContent>
        </Card>
      </div>

      <!-- ─── SECTION 4: STEP VISUALIZER ──────────────────────── -->
      <template v-if="encryptResult || (decryptResult && decryptResult.success)">
        <Card>
          <CardHeader>
            <div class="flex items-center gap-2">
              <Icon name="git-branch" class="w-5 h-5 text-blue-500" />
              <CardTitle>Step-by-Step Visualization</CardTitle>
            </div>
            <CardDescription>Follow the full cryptographic flow from plaintext to ciphertext and back.</CardDescription>
          </CardHeader>
          <CardContent>
            <div class="flex flex-col lg:flex-row gap-6">

              <!-- Sender Steps (Encrypt) -->
              <div class="flex-1 space-y-3">
                <h3 class="text-sm font-semibold text-blue-600 dark:text-blue-400 uppercase tracking-wider flex items-center gap-2">
                  <Icon name="lock" class="w-4 h-4" />Sender (Encrypting)
                </h3>
                <template v-if="encryptResult">
                  <div
                    v-for="step in encryptResult.steps"
                    :key="step.number"
                    class="relative pl-8"
                  >
                    <div class="absolute left-0 top-1 w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 text-xs font-bold flex items-center justify-center border border-blue-300 dark:border-blue-700">
                      {{ step.number }}
                    </div>
                    <div v-if="step.number < encryptResult.steps.length" class="absolute left-[11px] top-7 w-px h-6 bg-blue-200 dark:bg-blue-800"></div>

                    <div class="rounded-lg border border-blue-100 dark:border-blue-900/50 bg-blue-50/50 dark:bg-blue-900/10 p-3 space-y-2">
                      <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">{{ step.title }}</p>
                      <p class="text-xs text-gray-500 dark:text-gray-400">{{ step.description }}</p>
                      <div v-if="step.input" class="space-y-1">
                        <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Input:</span>
                        <code class="block text-xs bg-white dark:bg-gray-900 rounded px-2 py-1 border border-gray-200 dark:border-gray-700 truncate font-mono">{{ step.input }}</code>
                      </div>
                      <div class="space-y-1">
                        <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Output:</span>
                        <code :class="['block text-xs bg-white dark:bg-gray-900 rounded px-2 py-1 border border-gray-200 dark:border-gray-700 font-mono text-blue-700 dark:text-blue-300', step.number === 3 ? 'break-all whitespace-pre-wrap' : 'truncate']">{{ step.output }}</code>
                      </div>
                    </div>
                  </div>
                </template>
                <div v-else class="text-sm text-gray-400 italic">Encrypt a message to see the steps.</div>
              </div>

              <!-- Transmission arrow -->
              <div class="flex items-center justify-center lg:flex-col gap-2 my-2 lg:my-0">
                <div class="hidden lg:block w-px flex-1 bg-gradient-to-b from-blue-300 to-cyan-300 dark:from-blue-700 dark:to-cyan-700"></div>
                <div class="rounded-full bg-gradient-to-r from-blue-500 to-cyan-500 text-white text-xs font-bold px-3 py-2 text-center whitespace-nowrap shadow-md">
                  📡 Transmit<br class="hidden lg:block">Ciphertext
                </div>
                <div class="hidden lg:block w-px flex-1 bg-gradient-to-b from-blue-300 to-cyan-300 dark:from-blue-700 dark:to-cyan-700"></div>
              </div>

              <!-- Receiver Steps (Decrypt) -->
              <div class="flex-1 space-y-3">
                <h3 class="text-sm font-semibold text-cyan-600 dark:text-cyan-400 uppercase tracking-wider flex items-center gap-2">
                  <Icon name="unlock" class="w-4 h-4" />Receiver (Decrypting)
                </h3>
                <template v-if="decryptResult && decryptResult.success">
                  <div
                    v-for="step in decryptResult.steps"
                    :key="step.number"
                    class="relative pl-8"
                  >
                    <div
                      :class="[
                        'absolute left-0 top-1 w-6 h-6 rounded-full text-xs font-bold flex items-center justify-center border',
                        step.number === 3
                          ? 'bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 border-green-300 dark:border-green-700'
                          : 'bg-cyan-100 dark:bg-cyan-900/40 text-cyan-600 dark:text-cyan-400 border-cyan-300 dark:border-cyan-700',
                      ]"
                    >
                      {{ step.number }}
                    </div>
                    <div v-if="step.number < decryptResult.steps.length" class="absolute left-[11px] top-7 w-px h-6 bg-cyan-200 dark:bg-cyan-800"></div>

                    <div
                      :class="[
                        'rounded-lg border p-3 space-y-2',
                        step.number === 3
                          ? 'border-green-200 dark:border-green-900/50 bg-green-50/50 dark:bg-green-900/10'
                          : 'border-cyan-100 dark:border-cyan-900/50 bg-cyan-50/50 dark:bg-cyan-900/10',
                      ]"
                    >
                      <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">{{ step.title }}</p>
                      <p class="text-xs text-gray-500 dark:text-gray-400">{{ step.description }}</p>
                      <div v-if="step.input" class="space-y-1">
                        <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Input:</span>
                        <code class="block text-xs bg-white dark:bg-gray-900 rounded px-2 py-1 border border-gray-200 dark:border-gray-700 truncate font-mono">{{ step.input }}</code>
                      </div>
                      <div class="space-y-1">
                        <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Output:</span>
                        <code
                          :class="[
                            'block text-xs rounded px-2 py-1 border font-mono',
                            step.number === 3
                              ? 'bg-green-50 dark:bg-green-900/20 border-green-200 dark:border-green-800 text-green-700 dark:text-green-300'
                              : 'bg-white dark:bg-gray-900 border-gray-200 dark:border-gray-700 text-cyan-700 dark:text-cyan-300 truncate',
                          ]"
                        >{{ step.output }}</code>
                      </div>
                    </div>
                  </div>
                </template>
                <div v-else class="text-sm text-gray-400 italic">Decrypt a message to see the steps.</div>
              </div>

            </div>
          </CardContent>
        </Card>
      </template>

      <!-- Global error / success toasts -->
      <Transition name="slide-down">
        <div v-if="error" class="rounded-lg border border-red-200 bg-red-50 dark:bg-red-900/20 dark:border-red-800 p-4">
          <div class="flex items-start gap-3">
            <Icon name="alert-circle" class="w-5 h-5 text-red-600 dark:text-red-400 mt-0.5" />
            <div class="flex-1">
              <p class="text-sm text-red-700 dark:text-red-400">{{ error }}</p>
            </div>
            <Button variant="ghost" size="sm" class="h-8 w-8 p-0 text-red-600" @click="error = null">
              <Icon name="x" class="w-4 h-4" />
            </Button>
          </div>
        </div>
      </Transition>

      <Transition name="slide-down">
        <div v-if="successMsg" class="rounded-lg border border-green-200 bg-green-50 dark:bg-green-900/20 dark:border-green-800 p-4">
          <div class="flex items-start gap-3">
            <Icon name="check-circle" class="w-5 h-5 text-green-600 dark:text-green-400 mt-0.5" />
            <div class="flex-1">
              <p class="text-sm text-green-700 dark:text-green-400">{{ successMsg }}</p>
            </div>
            <Button variant="ghost" size="sm" class="h-8 w-8 p-0 text-green-600" @click="successMsg = null">
              <Icon name="x" class="w-4 h-4" />
            </Button>
          </div>
        </div>
      </Transition>

    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AppLayout from '@/layouts/AppLayout.vue';

defineOptions({ layout: AppLayout });

import Card from '@/components/shadcn/ui/card/Card.vue';
import CardHeader from '@/components/shadcn/ui/card/CardHeader.vue';
import CardContent from '@/components/shadcn/ui/card/CardContent.vue';
import CardTitle from '@/components/shadcn/ui/card/CardTitle.vue';
import CardDescription from '@/components/shadcn/ui/card/CardDescription.vue';
import Button from '@/components/shadcn/ui/button/Button.vue';
import Textarea from '@/components/shadcn/ui/textarea/Textarea.vue';
import Separator from '@/components/shadcn/ui/separator/Separator.vue';
import Icon from '@/components/Icon.vue';

// ─── State ───────────────────────────────────────────────────────────────────

type Step = { number: number; title: string; description: string; input?: string; output: string };

// Key generation
const keySize             = ref<1024 | 2048 | 4096>(2048);
const loadingKeys         = ref(false);
const generatedPublicKey  = ref('');
const generatedPrivateKey = ref('');

// Sender (Encrypt)
const senderPublicKey   = ref('');
const senderPaddingMode = ref<'OAEP' | 'PKCS1'>('OAEP');
const senderPlaintext   = ref('');
const loadingEncrypt    = ref(false);
const encryptResult     = ref<null | {
  ciphertext: string;
  padding_mode: string;
  key_bits: number;
  plaintext_length: number;
  steps: Step[];
}>(null);

// Receiver (Decrypt)
const receiverCiphertext  = ref('');
const receiverPrivateKey  = ref('');
const receiverPaddingMode = ref<'OAEP' | 'PKCS1'>('OAEP');
const loadingDecrypt      = ref(false);
const isTampered          = ref(false);
const decryptResult       = ref<null | {
  success: boolean;
  plaintext: string;
  padding_mode: string;
  key_bits: number;
  steps: Step[];
}>(null);

// Notifications
const error      = ref<string | null>(null);
const successMsg = ref<string | null>(null);

// ─── Helpers ─────────────────────────────────────────────────────────────────

const showError = (msg: string) => {
  error.value = msg;
  setTimeout(() => { error.value = null; }, 10000);
};

const showSuccess = (msg: string) => {
  successMsg.value = msg;
  setTimeout(() => { successMsg.value = null; }, 5000);
};

const csrfToken = () =>
  (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content ?? '';

const post = (routeName: string, body: Record<string, unknown>) =>
  fetch(route(routeName), {
    method:  'POST',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken() },
    body:    JSON.stringify(body),
  });

const copyText = async (text: string, msg: string) => {
  try {
    await navigator.clipboard.writeText(text);
    showSuccess(msg);
  } catch {
    const ta = document.createElement('textarea');
    ta.value = text;
    ta.style.cssText = 'position:fixed;opacity:0';
    document.body.appendChild(ta);
    ta.select();
    try { document.execCommand('copy'); showSuccess(msg); }
    catch { showError('Clipboard copy failed.'); }
    finally { document.body.removeChild(ta); }
  }
};

const downloadText = (content: string, filename: string) => {
  const blob = new Blob([content], { type: 'text/plain' });
  const url  = URL.createObjectURL(blob);
  const a    = Object.assign(document.createElement('a'), { href: url, download: filename });
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  URL.revokeObjectURL(url);
  showSuccess(`${filename} downloaded.`);
};

// ─── Key Generation ───────────────────────────────────────────────────────────

const generateKeys = async () => {
  loadingKeys.value = true;
  error.value       = null;
  try {
    const res  = await post('tools.rsa.generate', { key_size: keySize.value });
    const data = await res.json();
    if (!res.ok || !data.success) throw new Error(data.message || 'Key generation failed.');
    generatedPublicKey.value  = data.data.public_key;
    generatedPrivateKey.value = data.data.private_key;
    senderPublicKey.value     = data.data.public_key;
    receiverPrivateKey.value  = data.data.private_key;
    showSuccess(`RSA ${keySize.value}-bit key pair generated and pre-filled.`);
  } catch (e) {
    showError(e instanceof Error ? e.message : 'Key generation failed.');
  } finally {
    loadingKeys.value = false;
  }
};

const prefillSenderPublicKey    = () => { senderPublicKey.value = generatedPublicKey.value; showSuccess('Public key copied to Sender panel.'); };
const prefillReceiverPrivateKey = () => { receiverPrivateKey.value = generatedPrivateKey.value; showSuccess('Private key copied to Receiver panel.'); };

// ─── Encryption ───────────────────────────────────────────────────────────────

const encryptMessage = async () => {
  if (!senderPlaintext.value.trim())  { showError('Please enter a message.'); return; }
  if (!senderPublicKey.value.trim())  { showError("Please enter the recipient's public key."); return; }

  loadingEncrypt.value = true;
  error.value          = null;
  encryptResult.value  = null;
  try {
    const res  = await post('tools.rsa.encrypt', {
      plaintext:    senderPlaintext.value,
      public_key:   senderPublicKey.value,
      padding_mode: senderPaddingMode.value,
    });
    const data = await res.json();
    if (!res.ok || !data.success) throw new Error(data.message || 'Encryption failed.');
    encryptResult.value = data.data;
    showSuccess('Message encrypted successfully.');
  } catch (e) {
    showError(e instanceof Error ? e.message : 'Encryption failed.');
  } finally {
    loadingEncrypt.value = false;
  }
};

// ─── Send to Receiver ────────────────────────────────────────────────────────

const sendToReceiver = () => {
  if (!encryptResult.value) return;
  receiverCiphertext.value  = encryptResult.value.ciphertext;
  receiverPaddingMode.value = encryptResult.value.padding_mode as 'OAEP' | 'PKCS1';
  isTampered.value          = false;
  decryptResult.value       = null;
  showSuccess('Ciphertext sent to Receiver panel. Click "Decrypt Message".');
};

// ─── Tamper ───────────────────────────────────────────────────────────────────

const tamperCiphertext = () => {
  if (!receiverCiphertext.value) return;
  const chars = receiverCiphertext.value.split('');
  const idx   = Math.floor(chars.length / 2);
  chars[idx]  = chars[idx] === 'A' ? 'B' : 'A';
  receiverCiphertext.value = chars.join('');
  isTampered.value         = true;
  decryptResult.value      = null;
  showError('Ciphertext has been tampered! Decryption will now fail.');
};

// ─── Decryption ───────────────────────────────────────────────────────────────

const decryptMessage = async () => {
  if (!receiverCiphertext.value.trim()) { showError('Please enter ciphertext.'); return; }
  if (!receiverPrivateKey.value.trim()) { showError('Please enter your private key.'); return; }

  loadingDecrypt.value = true;
  error.value          = null;
  decryptResult.value  = null;
  try {
    const res  = await post('tools.rsa.decrypt', {
      ciphertext:   receiverCiphertext.value,
      private_key:  receiverPrivateKey.value,
      padding_mode: receiverPaddingMode.value,
    });
    const data = await res.json();
    if (!res.ok || !data.success) {
      decryptResult.value = { success: false, plaintext: '', padding_mode: receiverPaddingMode.value, key_bits: 0, steps: [] };
      showError(data.message || 'Decryption failed.');
      return;
    }
    decryptResult.value = { success: true, ...data.data };
    showSuccess('Message decrypted successfully.');
  } catch (e) {
    decryptResult.value = { success: false, plaintext: '', padding_mode: receiverPaddingMode.value, key_bits: 0, steps: [] };
    showError(e instanceof Error ? e.message : 'Decryption failed.');
  } finally {
    loadingDecrypt.value = false;
  }
};
</script>

<style scoped>
.slide-down-enter-active,
.slide-down-leave-active {
  transition: all 0.25s ease;
  overflow: hidden;
}
.slide-down-enter-from,
.slide-down-leave-to {
  opacity: 0;
  transform: translateY(-8px);
  max-height: 0;
}
.slide-down-enter-to,
.slide-down-leave-from {
  opacity: 1;
  transform: translateY(0);
  max-height: 500px;
}
</style>
