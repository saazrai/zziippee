<template>
    <Head>
        <title>RSA Encryption Lab | Saaz Academy</title>
        <meta
            name="description"
            content="Generate RSA key pairs, encrypt messages with the public key, decrypt with the private key, sign with your private key, verify with the public key, and visualize every cryptographic step."
        />
    </Head>

    <div class="rsa-shell space-y-6">
        <!-- Header -->
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">RSA Encryption Lab</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Generate RSA key pairs, encrypt with the public key, decrypt with the private key, sign with your private key, verify with the public
                key, and follow every cryptographic step.
            </p>
        </div>

        <!-- ─── SECTION 1: KEY GENERATION ─────────────────────────── -->
        <Card class="rounded-2xl border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
            <CardHeader>
                <div class="flex items-center gap-2">
                    <Icon name="key" class="h-5 w-5 text-blue-500" />
                    <CardTitle>Key Generation</CardTitle>
                </div>
                <CardDescription
                    >Generate an RSA key pair. Share the public key so others can encrypt messages for you; keep the private key secret to decrypt
                    them.</CardDescription
                >
            </CardHeader>
            <CardContent class="space-y-4">
                <div class="space-y-2">
                    <label class="text-base font-medium text-gray-700 dark:text-gray-300">Key Size (bits)</label>
                    <div class="grid max-w-sm grid-cols-4 gap-3">
                        <Button
                            v-for="size in [1024, 2048, 3072, 4096]"
                            :key="size"
                            :variant="keySize === size ? 'default' : 'outline'"
                            :class="keySize === size ? 'bg-blue-600 text-white hover:bg-blue-700' : ''"
                            @click="keySize = size as 1024 | 2048 | 3072 | 4096"
                        >
                            {{ size }}
                        </Button>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        <Icon name="info" class="mr-1 inline h-3 w-3" />2048 bits recommended. 4096 for maximum security.
                    </p>
                </div>

                <Button :disabled="loadingKeys" @click="generateKeys" class="bg-blue-600 text-white hover:bg-blue-700">
                    <Icon v-if="loadingKeys" name="loader-2" class="mr-2 h-4 w-4 animate-spin" />
                    <Icon v-else name="key" class="mr-2 h-4 w-4" />
                    {{ loadingKeys ? 'Generating…' : 'Generate Key Pair' }}
                </Button>

                <template v-if="generatedPublicKey || generatedPrivateKey">
                    <Separator />
                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                        <!-- Public Key -->
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <label class="text-base font-medium text-gray-700 dark:text-gray-300">Public Key (X.509 PEM)</label>
                                <div class="flex gap-2">
                                    <Button
                                        variant="outline"
                                        size="sm"
                                        @click="copyText(generatedPublicKey, 'copy-pub-key')"
                                        :class="flash['copy-pub-key'] ? 'border-green-500 bg-green-500 text-white hover:bg-green-500' : ''"
                                    >
                                        <Icon :name="flash['copy-pub-key'] ? 'check' : 'copy'" class="mr-1 h-3 w-3" />{{
                                            flash['copy-pub-key'] ? 'Copied!' : 'Copy'
                                        }}
                                    </Button>
                                    <Button
                                        variant="outline"
                                        size="sm"
                                        @click="downloadText(generatedPublicKey, 'public_key.pem', 'dl-pub-key')"
                                        :class="flash['dl-pub-key'] ? 'border-green-500 bg-green-500 text-white hover:bg-green-500' : ''"
                                    >
                                        <Icon :name="flash['dl-pub-key'] ? 'check' : 'download'" class="mr-1 h-3 w-3" />{{
                                            flash['dl-pub-key'] ? 'Downloaded!' : 'Download'
                                        }}
                                    </Button>
                                </div>
                            </div>
                            <Textarea v-model="generatedPublicKey" readonly rows="6" class="bg-gray-50 font-mono text-xs dark:bg-gray-900" />
                            <Button
                                variant="outline"
                                size="sm"
                                class="w-full border-blue-300 transition-colors hover:bg-blue-50 dark:hover:bg-blue-900/20"
                                :class="flash['use-pub-key'] ? 'border-green-500 bg-green-500 text-white hover:bg-green-500' : 'text-blue-600'"
                                @click="prefillSenderPublicKey"
                            >
                                <Icon :name="flash['use-pub-key'] ? 'check' : 'arrow-down'" class="mr-1 h-3 w-3" />{{
                                    flash['use-pub-key'] ? 'Sent to Sender!' : 'Use in Sender Panel'
                                }}
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                class="w-full border-orange-300 transition-colors hover:bg-orange-50 dark:hover:bg-orange-900/20"
                                :class="
                                    flash['use-verify-pub-key'] ? 'border-green-500 bg-green-500 text-white hover:bg-green-500' : 'text-orange-600'
                                "
                                @click="prefillVerifierPublicKey"
                            >
                                <Icon :name="flash['use-verify-pub-key'] ? 'check' : 'arrow-down'" class="mr-1 h-3 w-3" />{{
                                    flash['use-verify-pub-key'] ? 'Sent to Verifier!' : 'Use in Verifier Panel'
                                }}
                            </Button>
                        </div>

                        <!-- Private Key -->
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <label class="text-base font-medium text-gray-700 dark:text-gray-300">Private Key (PKCS8 PEM)</label>
                                <div class="flex gap-2">
                                    <Button
                                        variant="outline"
                                        size="sm"
                                        @click="copyText(generatedPrivateKey, 'copy-priv-key')"
                                        :class="flash['copy-priv-key'] ? 'border-green-500 bg-green-500 text-white hover:bg-green-500' : ''"
                                    >
                                        <Icon :name="flash['copy-priv-key'] ? 'check' : 'copy'" class="mr-1 h-3 w-3" />{{
                                            flash['copy-priv-key'] ? 'Copied!' : 'Copy'
                                        }}
                                    </Button>
                                    <Button
                                        variant="outline"
                                        size="sm"
                                        @click="downloadText(generatedPrivateKey, 'private_key.pem', 'dl-priv-key')"
                                        :class="flash['dl-priv-key'] ? 'border-green-500 bg-green-500 text-white hover:bg-green-500' : ''"
                                    >
                                        <Icon :name="flash['dl-priv-key'] ? 'check' : 'download'" class="mr-1 h-3 w-3" />{{
                                            flash['dl-priv-key'] ? 'Downloaded!' : 'Download'
                                        }}
                                    </Button>
                                </div>
                            </div>
                            <Textarea v-model="generatedPrivateKey" readonly rows="6" class="bg-gray-50 font-mono text-xs dark:bg-gray-900" />
                            <Button
                                variant="outline"
                                size="sm"
                                class="w-full border-blue-300 transition-colors hover:bg-blue-50 dark:hover:bg-blue-900/20"
                                :class="flash['use-priv-key'] ? 'border-green-500 bg-green-500 text-white hover:bg-green-500' : 'text-blue-600'"
                                @click="prefillReceiverPrivateKey"
                            >
                                <Icon :name="flash['use-priv-key'] ? 'check' : 'arrow-down'" class="mr-1 h-3 w-3" />{{
                                    flash['use-priv-key'] ? 'Sent to Receiver!' : 'Use in Receiver Panel'
                                }}
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                class="w-full border-amber-300 transition-colors hover:bg-amber-50 dark:hover:bg-amber-900/20"
                                :class="flash['use-sign-priv-key'] ? 'border-green-500 bg-green-500 text-white hover:bg-green-500' : 'text-amber-600'"
                                @click="prefillSignerPrivateKey"
                            >
                                <Icon :name="flash['use-sign-priv-key'] ? 'check' : 'arrow-down'" class="mr-1 h-3 w-3" />{{
                                    flash['use-sign-priv-key'] ? 'Sent to Signer!' : 'Use in Signer Panel'
                                }}
                            </Button>
                        </div>
                    </div>
                </template>
            </CardContent>
        </Card>

        <!-- ─── SECTIONS 2 + 3: SENDER / RECEIVER ────────────────── -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- SENDER PANEL (Encrypt) -->
            <Card class="rounded-2xl border-l-4 border-gray-200 border-l-blue-500 bg-white dark:border-gray-700 dark:bg-gray-800">
                <CardHeader>
                    <div class="flex items-center gap-2">
                        <Icon name="lock" class="h-5 w-5 text-blue-500" />
                        <CardTitle>Sender — Encrypt Message</CardTitle>
                    </div>
                    <CardDescription
                        >Encrypt a plaintext message using the recipient's public key. Only the private key holder can decrypt it.</CardDescription
                    >
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="space-y-2">
                        <label class="text-base font-medium text-gray-700 dark:text-gray-300">Recipient's Public Key</label>
                        <Textarea
                            v-model="senderPublicKey"
                            placeholder="Paste PEM public key here…"
                            rows="5"
                            class="font-mono text-xs"
                            @input="encryptError = null"
                        />
                    </div>

                    <div class="space-y-2">
                        <label class="text-base font-medium text-gray-700 dark:text-gray-300">Padding Mode</label>
                        <div class="flex gap-2">
                            <Button
                                v-for="mode in ['OAEP', 'PKCS1'] as const"
                                :key="mode"
                                :variant="senderPaddingMode === mode ? 'default' : 'outline'"
                                size="sm"
                                :class="senderPaddingMode === mode ? 'bg-blue-600 text-white hover:bg-blue-700' : ''"
                                @click="senderPaddingMode = mode"
                            >
                                {{ mode === 'OAEP' ? 'OAEP (Recommended)' : 'PKCS#1 v1.5' }}
                            </Button>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            <Icon name="info" class="mr-1 inline h-3 w-3" />OAEP is more secure. PKCS#1 v1.5 is for compatibility.
                        </p>
                    </div>

                    <div class="space-y-2">
                        <label class="text-base font-medium text-gray-700 dark:text-gray-300">Plaintext</label>
                        <Textarea v-model="senderPlaintext" placeholder="Type the message to encrypt…" rows="4" class="resize-none" />
                        <p class="text-xs text-gray-400">{{ senderPlaintext.length }} characters</p>
                    </div>

                    <Button :disabled="loadingEncrypt" @click="encryptMessage" class="w-full bg-blue-600 text-white hover:bg-blue-700">
                        <Icon v-if="loadingEncrypt" name="loader-2" class="mr-2 h-4 w-4 animate-spin" />
                        <Icon v-else name="lock" class="mr-2 h-4 w-4" />
                        {{ loadingEncrypt ? 'Encrypting…' : 'Encrypt Message' }}
                    </Button>

                    <div
                        v-if="encryptError"
                        class="flex items-start gap-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2 dark:border-red-800 dark:bg-red-900/20"
                    >
                        <Icon name="alert-circle" class="mt-0.5 h-4 w-4 shrink-0 text-red-600 dark:text-red-400" />
                        <p class="text-sm text-red-700 dark:text-red-400">{{ encryptError }}</p>
                    </div>

                    <template v-if="encryptResult">
                        <Separator />
                        <div class="space-y-1">
                            <div class="flex items-center justify-between">
                                <label class="text-base font-medium text-gray-700 dark:text-gray-300">
                                    <Icon name="lock" class="mr-1 inline h-3 w-3 text-blue-500" />Ciphertext (Base64)
                                </label>
                                <Button
                                    variant="outline"
                                    size="sm"
                                    @click="copyText(encryptResult.ciphertext, 'copy-ciphertext')"
                                    :class="flash['copy-ciphertext'] ? 'border-green-500 bg-green-500 text-white hover:bg-green-500' : ''"
                                >
                                    <Icon :name="flash['copy-ciphertext'] ? 'check' : 'copy'" class="mr-1 h-3 w-3" />{{
                                        flash['copy-ciphertext'] ? 'Copied!' : 'Copy'
                                    }}
                                </Button>
                            </div>
                            <Textarea
                                :model-value="encryptResult.ciphertext"
                                readonly
                                rows="4"
                                class="border-blue-200 bg-blue-50 font-mono text-xs dark:border-blue-800 dark:bg-blue-900/20"
                            />
                        </div>

                        <Button
                            @click="sendToReceiver"
                            class="w-full text-white transition-colors"
                            :class="flash['send-to-receiver'] ? 'bg-green-400 hover:bg-green-400' : 'bg-green-600 hover:bg-green-700'"
                        >
                            <Icon :name="flash['send-to-receiver'] ? 'check' : 'send'" class="mr-2 h-4 w-4" />
                            {{ flash['send-to-receiver'] ? 'Sent to Receiver!' : 'Send to Receiver' }}
                        </Button>
                    </template>
                </CardContent>
            </Card>

            <!-- RECEIVER PANEL (Decrypt) -->
            <Card class="rounded-2xl border-l-4 border-gray-200 border-l-cyan-500 bg-white dark:border-gray-700 dark:bg-gray-800">
                <CardHeader>
                    <div class="flex items-center gap-2">
                        <Icon name="unlock" class="h-5 w-5 text-cyan-500" />
                        <CardTitle>Receiver — Decrypt Message</CardTitle>
                    </div>
                    <CardDescription>Decrypt the ciphertext using your private key to recover the original plaintext.</CardDescription>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <label class="text-base font-medium text-gray-700 dark:text-gray-300">Ciphertext (Base64)</label>
                            <Button
                                variant="outline"
                                size="sm"
                                class="border-red-300 transition-colors"
                                :class="
                                    flash['tamper']
                                        ? 'border-red-500 bg-red-500 text-white hover:bg-red-500'
                                        : 'text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20'
                                "
                                @click="tamperCiphertext"
                                :disabled="!receiverCiphertext"
                                title="Flips one base64 character at the midpoint of the ciphertext — RSA padding verification will reject the corrupted block."
                            >
                                <Icon :name="flash['tamper'] ? 'check' : 'zap'" class="mr-1 h-3 w-3" />{{
                                    flash['tamper'] ? 'Tampered!' : 'Tamper Ciphertext'
                                }}
                            </Button>
                        </div>
                        <Textarea
                            v-model="receiverCiphertext"
                            placeholder="Ciphertext will auto-fill after Send, or paste manually…"
                            rows="4"
                            class="font-mono text-xs"
                            :class="isTampered ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : ''"
                        />
                        <p v-if="isTampered" class="text-xs font-medium text-red-500">
                            <Icon name="alert-triangle" class="mr-1 inline h-3 w-3" />One base64 character was flipped — RSA padding verification will
                            reject it. Now press Decrypt to see the failure.
                        </p>
                    </div>

                    <div class="space-y-2">
                        <label class="text-base font-medium text-gray-700 dark:text-gray-300">Private Key</label>
                        <Textarea
                            v-model="receiverPrivateKey"
                            placeholder="Paste PEM private key here…"
                            rows="5"
                            class="font-mono text-xs"
                            @input="decryptError = null"
                        />
                    </div>

                    <div class="space-y-2">
                        <label class="text-base font-medium text-gray-700 dark:text-gray-300">Padding Mode</label>
                        <div class="flex gap-2">
                            <Button
                                v-for="mode in ['OAEP', 'PKCS1'] as const"
                                :key="mode"
                                :variant="receiverPaddingMode === mode ? 'default' : 'outline'"
                                size="sm"
                                :class="receiverPaddingMode === mode ? 'bg-cyan-600 text-white hover:bg-cyan-700' : ''"
                                @click="receiverPaddingMode = mode"
                            >
                                {{ mode === 'OAEP' ? 'OAEP (Recommended)' : 'PKCS#1 v1.5' }}
                            </Button>
                        </div>
                    </div>

                    <Button :disabled="loadingDecrypt" @click="decryptMessage" class="w-full bg-cyan-600 text-white hover:bg-cyan-700">
                        <Icon v-if="loadingDecrypt" name="loader-2" class="mr-2 h-4 w-4 animate-spin" />
                        <Icon v-else name="unlock" class="mr-2 h-4 w-4" />
                        {{ loadingDecrypt ? 'Decrypting…' : 'Decrypt Message' }}
                    </Button>

                    <div
                        v-if="decryptError"
                        class="flex items-start gap-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2 dark:border-red-800 dark:bg-red-900/20"
                    >
                        <Icon name="alert-circle" class="mt-0.5 h-4 w-4 shrink-0 text-red-600 dark:text-red-400" />
                        <p class="text-sm text-red-700 dark:text-red-400">{{ decryptError }}</p>
                    </div>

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
                            <p
                                :class="[
                                    'mt-1 text-sm',
                                    decryptResult.success ? 'text-green-700 dark:text-green-400' : 'text-red-700 dark:text-red-400',
                                ]"
                            >
                                {{
                                    decryptResult.success
                                        ? 'Ciphertext successfully decrypted with the private key.'
                                        : 'Check that the private key matches and padding mode is correct.'
                                }}
                            </p>
                        </div>

                        <template v-if="decryptResult.success">
                            <div class="space-y-1">
                                <div class="flex items-center justify-between">
                                    <label class="text-base font-medium text-gray-700 dark:text-gray-300">
                                        <Icon name="unlock" class="mr-1 inline h-3 w-3 text-cyan-500" />Decrypted Plaintext
                                    </label>
                                    <Button
                                        variant="outline"
                                        size="sm"
                                        @click="copyText(decryptResult.plaintext, 'copy-plaintext')"
                                        :class="flash['copy-plaintext'] ? 'border-green-500 bg-green-500 text-white hover:bg-green-500' : ''"
                                    >
                                        <Icon :name="flash['copy-plaintext'] ? 'check' : 'copy'" class="mr-1 h-3 w-3" />{{
                                            flash['copy-plaintext'] ? 'Copied!' : 'Copy'
                                        }}
                                    </Button>
                                </div>
                                <Textarea
                                    :model-value="decryptResult.plaintext"
                                    readonly
                                    rows="4"
                                    class="border-cyan-200 bg-cyan-50 font-mono text-sm dark:border-cyan-800 dark:bg-cyan-900/20"
                                />
                            </div>
                        </template>
                    </template>
                </CardContent>
            </Card>
        </div>

        <!-- ─── SECTIONS 4 + 5: SIGNER / VERIFIER ────────────────── -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- SIGNER PANEL (Sign with Private Key) -->
            <Card class="rounded-2xl border-l-4 border-gray-200 border-l-amber-500 bg-white dark:border-gray-700 dark:bg-gray-800">
                <CardHeader>
                    <div class="flex items-center gap-2">
                        <Icon name="pencil" class="h-5 w-5 text-amber-500" />
                        <CardTitle>Signer — Sign with Private Key</CardTitle>
                    </div>
                    <CardDescription
                        >Encrypt a plaintext message using your private key to produce a signature anyone can verify with your public
                        key.</CardDescription
                    >
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="space-y-2">
                        <label class="text-base font-medium text-gray-700 dark:text-gray-300">Your Private Key</label>
                        <Textarea
                            v-model="signerPrivateKey"
                            placeholder="Paste PEM private key here…"
                            rows="5"
                            class="font-mono text-xs"
                            @input="signError = null"
                        />
                    </div>

                    <div class="space-y-2">
                        <label class="text-base font-medium text-gray-700 dark:text-gray-300">Padding Mode</label>
                        <div class="flex gap-2">
                            <Button
                                v-for="mode in ['OAEP', 'PKCS1'] as const"
                                :key="mode"
                                :variant="signerPaddingMode === mode ? 'default' : 'outline'"
                                size="sm"
                                :class="signerPaddingMode === mode ? 'bg-amber-600 text-white hover:bg-amber-700' : ''"
                                @click="signerPaddingMode = mode"
                            >
                                {{ mode === 'OAEP' ? 'OAEP (Raw RSA)' : 'PKCS#1 v1.5 (Standard)' }}
                            </Button>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            <Icon name="info" class="mr-1 inline h-3 w-3" />PKCS#1 v1.5 is the standard for raw RSA signing. OAEP demonstrates how
                            different padding changes the output.
                        </p>
                    </div>

                    <div class="space-y-2">
                        <label class="text-base font-medium text-gray-700 dark:text-gray-300">Plaintext to Sign</label>
                        <Textarea v-model="signerPlaintext" placeholder="Type the message to sign…" rows="4" class="resize-none" />
                        <p class="text-xs text-gray-400">{{ signerPlaintext.length }} characters</p>
                    </div>

                    <Button :disabled="loadingSign" @click="signMessage" class="w-full bg-amber-600 text-white hover:bg-amber-700">
                        <Icon v-if="loadingSign" name="loader-2" class="mr-2 h-4 w-4 animate-spin" />
                        <Icon v-else name="pencil" class="mr-2 h-4 w-4" />
                        {{ loadingSign ? 'Signing…' : 'Sign Message' }}
                    </Button>

                    <div
                        v-if="signError"
                        class="flex items-start gap-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2 dark:border-red-800 dark:bg-red-900/20"
                    >
                        <Icon name="alert-circle" class="mt-0.5 h-4 w-4 shrink-0 text-red-600 dark:text-red-400" />
                        <p class="text-sm text-red-700 dark:text-red-400">{{ signError }}</p>
                    </div>

                    <template v-if="signResult">
                        <Separator />
                        <div class="space-y-1">
                            <div class="flex items-center justify-between">
                                <label class="text-base font-medium text-gray-700 dark:text-gray-300">
                                    <Icon name="shield-check" class="mr-1 inline h-3 w-3 text-amber-500" />Signature (Base64)
                                </label>
                                <Button
                                    variant="outline"
                                    size="sm"
                                    @click="copyText(signResult.signature, 'copy-signature')"
                                    :class="flash['copy-signature'] ? 'border-green-500 bg-green-500 text-white hover:bg-green-500' : ''"
                                >
                                    <Icon :name="flash['copy-signature'] ? 'check' : 'copy'" class="mr-1 h-3 w-3" />{{
                                        flash['copy-signature'] ? 'Copied!' : 'Copy'
                                    }}
                                </Button>
                            </div>
                            <Textarea
                                :model-value="signResult.signature"
                                readonly
                                rows="4"
                                class="border-amber-200 bg-amber-50 font-mono text-xs dark:border-amber-800 dark:bg-amber-900/20"
                            />
                        </div>

                        <Button
                            @click="sendToVerifier"
                            class="w-full text-white transition-colors"
                            :class="flash['send-to-verifier'] ? 'bg-green-400 hover:bg-green-400' : 'bg-green-600 hover:bg-green-700'"
                        >
                            <Icon :name="flash['send-to-verifier'] ? 'check' : 'send'" class="mr-2 h-4 w-4" />
                            {{ flash['send-to-verifier'] ? 'Sent to Verifier!' : 'Send to Verifier' }}
                        </Button>
                    </template>
                </CardContent>
            </Card>

            <!-- VERIFIER PANEL (Verify with Public Key) -->
            <Card class="rounded-2xl border-l-4 border-gray-200 border-l-orange-500 bg-white dark:border-gray-700 dark:bg-gray-800">
                <CardHeader>
                    <div class="flex items-center gap-2">
                        <Icon name="shield-check" class="h-5 w-5 text-orange-500" />
                        <CardTitle>Verifier — Verify with Public Key</CardTitle>
                    </div>
                    <CardDescription
                        >Decrypt the signature using the sender's public key. If successful, the message is authentic and unmodified.</CardDescription
                    >
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <label class="text-base font-medium text-gray-700 dark:text-gray-300">Signature (Base64)</label>
                            <Button
                                variant="outline"
                                size="sm"
                                class="border-red-300 transition-colors"
                                :class="
                                    flash['tamper-signature']
                                        ? 'border-red-500 bg-red-500 text-white hover:bg-red-500'
                                        : 'text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20'
                                "
                                @click="tamperSignature"
                                :disabled="!verifierSignature"
                                title="Flips one base64 character at the midpoint of the signature — RSA padding verification will reject the corrupted block."
                            >
                                <Icon :name="flash['tamper-signature'] ? 'check' : 'zap'" class="mr-1 h-3 w-3" />{{
                                    flash['tamper-signature'] ? 'Tampered!' : 'Tamper Signature'
                                }}
                            </Button>
                        </div>
                        <Textarea
                            v-model="verifierSignature"
                            placeholder="Signature will auto-fill after Send, or paste manually…"
                            rows="4"
                            class="font-mono text-xs"
                            :class="isSignatureTampered ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : ''"
                        />
                        <p v-if="isSignatureTampered" class="text-xs font-medium text-red-500">
                            <Icon name="alert-triangle" class="mr-1 inline h-3 w-3" />One base64 character was flipped — RSA padding verification will
                            reject it. Now press Verify to see the failure.
                        </p>
                    </div>

                    <div class="space-y-2">
                        <label class="text-base font-medium text-gray-700 dark:text-gray-300">Sender's Public Key</label>
                        <Textarea
                            v-model="verifierPublicKey"
                            placeholder="Paste PEM public key here…"
                            rows="5"
                            class="font-mono text-xs"
                            @input="verifyError = null"
                        />
                    </div>

                    <div class="space-y-2">
                        <label class="text-base font-medium text-gray-700 dark:text-gray-300">Padding Mode</label>
                        <div class="flex gap-2">
                            <Button
                                v-for="mode in ['OAEP', 'PKCS1'] as const"
                                :key="mode"
                                :variant="verifierPaddingMode === mode ? 'default' : 'outline'"
                                size="sm"
                                :class="verifierPaddingMode === mode ? 'bg-orange-600 text-white hover:bg-orange-700' : ''"
                                @click="verifierPaddingMode = mode"
                            >
                                {{ mode === 'OAEP' ? 'OAEP (Raw RSA)' : 'PKCS#1 v1.5 (Standard)' }}
                            </Button>
                        </div>
                    </div>

                    <Button :disabled="loadingVerify" @click="verifySignature" class="w-full bg-orange-600 text-white hover:bg-orange-700">
                        <Icon v-if="loadingVerify" name="loader-2" class="mr-2 h-4 w-4 animate-spin" />
                        <Icon v-else name="shield-check" class="mr-2 h-4 w-4" />
                        {{ loadingVerify ? 'Verifying…' : 'Verify Signature' }}
                    </Button>

                    <div
                        v-if="verifyError"
                        class="flex items-start gap-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2 dark:border-red-800 dark:bg-red-900/20"
                    >
                        <Icon name="alert-circle" class="mt-0.5 h-4 w-4 shrink-0 text-red-600 dark:text-red-400" />
                        <p class="text-sm text-red-700 dark:text-red-400">{{ verifyError }}</p>
                    </div>

                    <template v-if="verifyResult !== null">
                        <Separator />

                        <div
                            :class="[
                                'rounded-lg border-2 p-4 text-center',
                                verifyResult.success
                                    ? 'border-green-400 bg-green-50 dark:bg-green-900/20'
                                    : 'border-red-400 bg-red-50 dark:bg-red-900/20',
                            ]"
                        >
                            <div :class="['text-2xl font-bold', verifyResult.success ? 'text-green-600' : 'text-red-600']">
                                {{ verifyResult.success ? '✅ VALID SIGNATURE' : '❌ INVALID SIGNATURE' }}
                            </div>
                            <p
                                :class="[
                                    'mt-1 text-sm',
                                    verifyResult.success ? 'text-green-700 dark:text-green-400' : 'text-red-700 dark:text-red-400',
                                ]"
                            >
                                {{
                                    verifyResult.success
                                        ? 'The signature decrypts successfully — the message is authentic and unmodified.'
                                        : 'The signature is invalid, tampered with, or keys do not match.'
                                }}
                            </p>
                        </div>

                        <template v-if="verifyResult.success">
                            <div class="space-y-1">
                                <div class="flex items-center justify-between">
                                    <label class="text-base font-medium text-gray-700 dark:text-gray-300">
                                        <Icon name="check-circle" class="mr-1 inline h-3 w-3 text-orange-500" />Recovered Plaintext
                                    </label>
                                    <Button
                                        variant="outline"
                                        size="sm"
                                        @click="copyText(verifyResult.plaintext, 'copy-recovered')"
                                        :class="flash['copy-recovered'] ? 'border-green-500 bg-green-500 text-white hover:bg-green-500' : ''"
                                    >
                                        <Icon :name="flash['copy-recovered'] ? 'check' : 'copy'" class="mr-1 h-3 w-3" />{{
                                            flash['copy-recovered'] ? 'Copied!' : 'Copy'
                                        }}
                                    </Button>
                                </div>
                                <Textarea
                                    :model-value="verifyResult.plaintext"
                                    readonly
                                    rows="4"
                                    class="border-orange-200 bg-orange-50 font-mono text-sm dark:border-orange-800 dark:bg-orange-900/20"
                                />
                            </div>
                        </template>
                    </template>
                </CardContent>
            </Card>
        </div>

        <!-- ─── SECTION 6: STEP VISUALIZER ──────────────────────── -->
        <template v-if="encryptResult || (decryptResult && decryptResult.success)">
            <Card class="rounded-2xl border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
                <CardHeader>
                    <div class="flex items-center gap-2">
                        <Icon name="git-branch" class="h-5 w-5 text-blue-500" />
                        <CardTitle>Step-by-Step Visualization</CardTitle>
                    </div>
                    <CardDescription>Follow the full cryptographic flow from plaintext to ciphertext and back.</CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="flex flex-col gap-6 lg:flex-row">
                        <!-- Sender Steps (Encrypt) -->
                        <div class="flex-1 space-y-3">
                            <h3 class="flex items-center gap-2 text-sm font-semibold tracking-wider text-blue-600 uppercase dark:text-blue-400">
                                <Icon name="lock" class="h-4 w-4" />Sender (Encrypting)
                            </h3>
                            <template v-if="encryptResult">
                                <div v-for="step in encryptResult.steps" :key="step.number" class="relative pl-8">
                                    <div
                                        class="absolute top-1 left-0 flex h-6 w-6 items-center justify-center rounded-full border border-blue-300 bg-blue-100 text-xs font-bold text-blue-600 dark:border-blue-700 dark:bg-blue-900/40 dark:text-blue-400"
                                    >
                                        {{ step.number }}
                                    </div>
                                    <div
                                        v-if="step.number < encryptResult.steps.length"
                                        class="absolute top-7 left-[11px] h-6 w-px bg-blue-200 dark:bg-blue-800"
                                    ></div>

                                    <div
                                        class="space-y-2 rounded-lg border border-blue-100 bg-blue-50/50 p-3 dark:border-blue-900/50 dark:bg-blue-900/10"
                                    >
                                        <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">{{ step.title }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ step.description }}</p>
                                        <div v-if="step.input" class="space-y-1">
                                            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Input:</span>
                                            <code
                                                class="block truncate rounded border border-gray-200 bg-white px-2 py-1 font-mono text-xs dark:border-gray-700 dark:bg-gray-900"
                                                >{{ step.input }}</code
                                            >
                                        </div>
                                        <div class="space-y-1">
                                            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Output:</span>
                                            <code
                                                :class="[
                                                    'block rounded border border-gray-200 bg-white px-2 py-1 font-mono text-xs text-blue-700 dark:border-gray-700 dark:bg-gray-900 dark:text-blue-300',
                                                    step.number === 3 ? 'break-all whitespace-pre-wrap' : 'truncate',
                                                ]"
                                                >{{ step.output }}</code
                                            >
                                        </div>
                                    </div>
                                </div>
                            </template>
                            <div v-else class="text-sm text-gray-400 italic">Encrypt a message to see the steps.</div>
                        </div>

                        <!-- Transmission arrow -->
                        <div class="my-2 flex items-center justify-center gap-2 lg:my-0 lg:flex-col">
                            <div
                                class="hidden w-px flex-1 bg-gradient-to-b from-blue-300 to-cyan-300 lg:block dark:from-blue-700 dark:to-cyan-700"
                            ></div>
                            <div
                                class="rounded-full bg-gradient-to-r from-blue-500 to-cyan-500 px-3 py-2 text-center text-xs font-bold whitespace-nowrap text-white shadow-md"
                            >
                                📡 Transmit<br class="hidden lg:block" />Ciphertext
                            </div>
                            <div
                                class="hidden w-px flex-1 bg-gradient-to-b from-blue-300 to-cyan-300 lg:block dark:from-blue-700 dark:to-cyan-700"
                            ></div>
                        </div>

                        <!-- Receiver Steps (Decrypt) -->
                        <div class="flex-1 space-y-3">
                            <h3 class="flex items-center gap-2 text-sm font-semibold tracking-wider text-cyan-600 uppercase dark:text-cyan-400">
                                <Icon name="unlock" class="h-4 w-4" />Receiver (Decrypting)
                            </h3>
                            <template v-if="decryptResult && decryptResult.success">
                                <div v-for="step in decryptResult.steps" :key="step.number" class="relative pl-8">
                                    <div
                                        :class="[
                                            'absolute top-1 left-0 flex h-6 w-6 items-center justify-center rounded-full border text-xs font-bold',
                                            step.number === 3
                                                ? 'border-green-300 bg-green-100 text-green-600 dark:border-green-700 dark:bg-green-900/40 dark:text-green-400'
                                                : 'border-cyan-300 bg-cyan-100 text-cyan-600 dark:border-cyan-700 dark:bg-cyan-900/40 dark:text-cyan-400',
                                        ]"
                                    >
                                        {{ step.number }}
                                    </div>
                                    <div
                                        v-if="step.number < decryptResult.steps.length"
                                        class="absolute top-7 left-[11px] h-6 w-px bg-cyan-200 dark:bg-cyan-800"
                                    ></div>

                                    <div
                                        :class="[
                                            'space-y-2 rounded-lg border p-3',
                                            step.number === 3
                                                ? 'border-green-200 bg-green-50/50 dark:border-green-900/50 dark:bg-green-900/10'
                                                : 'border-cyan-100 bg-cyan-50/50 dark:border-cyan-900/50 dark:bg-cyan-900/10',
                                        ]"
                                    >
                                        <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">{{ step.title }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ step.description }}</p>
                                        <div v-if="step.input" class="space-y-1">
                                            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Input:</span>
                                            <code
                                                class="block truncate rounded border border-gray-200 bg-white px-2 py-1 font-mono text-xs dark:border-gray-700 dark:bg-gray-900"
                                                >{{ step.input }}</code
                                            >
                                        </div>
                                        <div class="space-y-1">
                                            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Output:</span>
                                            <code
                                                :class="[
                                                    'block rounded border px-2 py-1 font-mono text-xs',
                                                    step.number === 3
                                                        ? 'border-green-200 bg-green-50 text-green-700 dark:border-green-800 dark:bg-green-900/20 dark:text-green-300'
                                                        : 'truncate border-gray-200 bg-white text-cyan-700 dark:border-gray-700 dark:bg-gray-900 dark:text-cyan-300',
                                                ]"
                                                >{{ step.output }}</code
                                            >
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

        <!-- ─── SECTION 7: SIGN/VERIFY STEP VISUALIZER ──────────────── -->
        <template v-if="signResult || (verifyResult && verifyResult.success)">
            <Card class="rounded-2xl border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
                <CardHeader>
                    <div class="flex items-center gap-2">
                        <Icon name="git-branch" class="h-5 w-5 text-amber-500" />
                        <CardTitle>Sign & Verify Visualization</CardTitle>
                    </div>
                    <CardDescription
                        >Follow the full cryptographic flow from plaintext to signed signature and back to recovered plaintext.</CardDescription
                    >
                </CardHeader>
                <CardContent>
                    <div class="flex flex-col gap-6 lg:flex-row">
                        <!-- Signer Steps -->
                        <div class="flex-1 space-y-3">
                            <h3 class="flex items-center gap-2 text-sm font-semibold tracking-wider text-amber-600 uppercase dark:text-amber-400">
                                <Icon name="pencil" class="h-4 w-4" />Signer (Signing)
                            </h3>
                            <template v-if="signResult">
                                <div v-for="step in signResult.steps" :key="step.number" class="relative pl-8">
                                    <div
                                        class="absolute top-1 left-0 flex h-6 w-6 items-center justify-center rounded-full border border-amber-300 bg-amber-100 text-xs font-bold text-amber-600 dark:border-amber-700 dark:bg-amber-900/40 dark:text-amber-400"
                                    >
                                        {{ step.number }}
                                    </div>
                                    <div
                                        v-if="step.number < signResult.steps.length"
                                        class="absolute top-7 left-[11px] h-6 w-px bg-amber-200 dark:bg-amber-800"
                                    ></div>

                                    <div
                                        class="space-y-2 rounded-lg border border-amber-100 bg-amber-50/50 p-3 dark:border-amber-900/50 dark:bg-amber-900/10"
                                    >
                                        <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">{{ step.title }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ step.description }}</p>
                                        <div v-if="step.input" class="space-y-1">
                                            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Input:</span>
                                            <code
                                                class="block truncate rounded border border-gray-200 bg-white px-2 py-1 font-mono text-xs dark:border-gray-700 dark:bg-gray-900"
                                                >{{ step.input }}</code
                                            >
                                        </div>
                                        <div class="space-y-1">
                                            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Output:</span>
                                            <code
                                                :class="[
                                                    'block rounded border border-gray-200 bg-white px-2 py-1 font-mono text-xs text-amber-700 dark:border-gray-700 dark:bg-gray-900 dark:text-amber-300',
                                                    step.number === 3 ? 'break-all whitespace-pre-wrap' : 'truncate',
                                                ]"
                                                >{{ step.output }}</code
                                            >
                                        </div>
                                    </div>
                                </div>
                            </template>
                            <div v-else class="text-sm text-gray-400 italic">Sign a message to see the steps.</div>
                        </div>

                        <!-- Transmission arrow -->
                        <div class="my-2 flex items-center justify-center gap-2 lg:my-0 lg:flex-col">
                            <div
                                class="hidden w-px flex-1 bg-gradient-to-b from-amber-300 to-orange-300 lg:block dark:from-amber-700 dark:to-orange-700"
                            ></div>
                            <div
                                class="rounded-full bg-gradient-to-r from-amber-500 to-orange-500 px-3 py-2 text-center text-xs font-bold whitespace-nowrap text-white shadow-md"
                            >
                                Sign &nbsp;Verify
                                <br class="hidden lg:block" />
                                Signature
                            </div>
                            <div
                                class="hidden w-px flex-1 bg-gradient-to-b from-amber-300 to-orange-300 lg:block dark:from-amber-700 dark:to-orange-700"
                            ></div>
                        </div>

                        <!-- Verifier Steps -->
                        <div class="flex-1 space-y-3">
                            <h3 class="flex items-center gap-2 text-sm font-semibold tracking-wider text-orange-600 uppercase dark:text-orange-400">
                                <Icon name="shield-check" class="h-4 w-4" />Verifier (Verifying)
                            </h3>
                            <template v-if="verifyResult && verifyResult.success">
                                <div v-for="step in verifyResult.steps" :key="step.number" class="relative pl-8">
                                    <div
                                        :class="[
                                            'absolute top-1 left-0 flex h-6 w-6 items-center justify-center rounded-full border text-xs font-bold',
                                            step.number === 3
                                                ? 'border-green-300 bg-green-100 text-green-600 dark:border-green-700 dark:bg-green-900/40 dark:text-green-400'
                                                : 'border-orange-300 bg-orange-100 text-orange-600 dark:border-orange-700 dark:bg-orange-900/40 dark:text-orange-400',
                                        ]"
                                    >
                                        {{ step.number }}
                                    </div>
                                    <div
                                        v-if="step.number < verifyResult.steps.length"
                                        class="absolute top-7 left-[11px] h-6 w-px bg-orange-200 dark:bg-orange-800"
                                    ></div>

                                    <div
                                        :class="[
                                            'space-y-2 rounded-lg border p-3',
                                            step.number === 3
                                                ? 'border-green-200 bg-green-50/50 dark:border-green-900/50 dark:bg-green-900/10'
                                                : 'border-orange-100 bg-orange-50/50 dark:border-orange-900/50 dark:bg-orange-900/10',
                                        ]"
                                    >
                                        <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">{{ step.title }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ step.description }}</p>
                                        <div v-if="step.input" class="space-y-1">
                                            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Input:</span>
                                            <code
                                                class="block truncate rounded border border-gray-200 bg-white px-2 py-1 font-mono text-xs dark:border-gray-700 dark:bg-gray-900"
                                                >{{ step.input }}</code
                                            >
                                        </div>
                                        <div class="space-y-1">
                                            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Output:</span>
                                            <code
                                                :class="[
                                                    'block rounded border px-2 py-1 font-mono text-xs',
                                                    step.number === 3
                                                        ? 'border-green-200 bg-green-50 text-green-700 dark:border-green-800 dark:bg-green-900/20 dark:text-green-300'
                                                        : 'truncate border-gray-200 bg-white text-orange-700 dark:border-gray-700 dark:bg-gray-900 dark:text-orange-300',
                                                ]"
                                                >{{ step.output }}</code
                                            >
                                        </div>
                                    </div>
                                </div>
                            </template>
                            <div v-else class="text-sm text-gray-400 italic">Verify a signature to see the steps.</div>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </template>

        <!-- Global error / success toasts -->
        <Transition name="slide-down">
            <div v-if="error" class="rounded-lg border border-red-200 bg-red-50 p-4 dark:border-red-800 dark:bg-red-900/20">
                <div class="flex items-start gap-3">
                    <Icon name="alert-circle" class="mt-0.5 h-5 w-5 text-red-600 dark:text-red-400" />
                    <div class="flex-1">
                        <p class="text-sm text-red-700 dark:text-red-400">{{ error }}</p>
                    </div>
                    <Button variant="ghost" size="sm" class="h-8 w-8 p-0 text-red-600" @click="error = null">
                        <Icon name="x" class="h-4 w-4" />
                    </Button>
                </div>
            </div>
        </Transition>

        <Transition name="slide-down">
            <div v-if="successMsg" class="rounded-lg border border-green-200 bg-green-50 p-4 dark:border-green-800 dark:bg-green-900/20">
                <div class="flex items-start gap-3">
                    <Icon name="check-circle" class="mt-0.5 h-5 w-5 text-green-600 dark:text-green-400" />
                    <div class="flex-1">
                        <p class="text-sm text-green-700 dark:text-green-400">{{ successMsg }}</p>
                    </div>
                    <Button variant="ghost" size="sm" class="h-8 w-8 p-0 text-green-600" @click="successMsg = null">
                        <Icon name="x" class="h-4 w-4" />
                    </Button>
                </div>
            </div>
        </Transition>
    </div>
</template>

<script setup lang="ts">
import { copyText as copyWithFlash, downloadText as downloadWithFlash, isPem } from '@/composables/useTools';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import { route } from 'ziggy-js';

defineOptions({ layout: AppLayout });

import Icon from '@/components/Icon.vue';
import Button from '@/components/shadcn/ui/button/Button.vue';
import Card from '@/components/shadcn/ui/card/Card.vue';
import CardContent from '@/components/shadcn/ui/card/CardContent.vue';
import CardDescription from '@/components/shadcn/ui/card/CardDescription.vue';
import CardHeader from '@/components/shadcn/ui/card/CardHeader.vue';
import CardTitle from '@/components/shadcn/ui/card/CardTitle.vue';
import Separator from '@/components/shadcn/ui/separator/Separator.vue';
import Textarea from '@/components/shadcn/ui/textarea/Textarea.vue';

// ─── State ───────────────────────────────────────────────────────────────────

type Step = { number: number; title: string; description: string; input?: string; output: string };

// Key generation
const keySize = ref<1024 | 2048 | 3072 | 4096>(2048);
const loadingKeys = ref(false);
const generatedPublicKey = ref('');
const generatedPrivateKey = ref('');

// Sender (Encrypt)
const senderPublicKey = ref('');
const senderPaddingMode = ref<'OAEP' | 'PKCS1'>('OAEP');
const senderPlaintext = ref('');
const loadingEncrypt = ref(false);
const encryptResult = ref<null | {
    ciphertext: string;
    padding_mode: string;
    key_bits: number;
    plaintext_length: number;
    steps: Step[];
}>(null);

// Receiver (Decrypt)
const receiverCiphertext = ref('');
const receiverPrivateKey = ref('');
const receiverPaddingMode = ref<'OAEP' | 'PKCS1'>('OAEP');
const loadingDecrypt = ref(false);
const isTampered = ref(false);
const decryptResult = ref<null | {
    success: boolean;
    plaintext: string;
    padding_mode: string;
    key_bits: number;
    steps: Step[];
}>(null);

// Signer (Sign with Private Key)
const signerPrivateKey = ref('');
const signerPaddingMode = ref<'OAEP' | 'PKCS1'>('PKCS1');
const signerPlaintext = ref('');
const loadingSign = ref(false);
const signResult = ref<null | {
    signature: string;
    padding_mode: string;
    key_bits: number;
    plaintext_length: number;
    steps: Step[];
}>(null);

// Verifier (Verify with Public Key)
const verifierSignature = ref('');
const verifierPublicKey = ref('');
const verifierPaddingMode = ref<'OAEP' | 'PKCS1'>('PKCS1');
const loadingVerify = ref(false);
const isSignatureTampered = ref(false);
const verifyResult = ref<null | {
    success: boolean;
    is_valid: boolean;
    plaintext: string;
    padding_mode: string;
    key_bits: number;
    steps: Step[];
}>(null);

// Notifications
const error = ref<string | null>(null);
const successMsg = ref<string | null>(null);

// Inline panel errors
const encryptError = ref<string | null>(null);
const decryptError = ref<string | null>(null);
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

const copyText = async (text: string, key: string) => {
    await copyWithFlash(flash, text, key, (msg) => {
        error.value = msg;
    });
};

const downloadText = (content: string, filename: string, key: string) => {
    downloadWithFlash(flash, content, filename, key);
};

// ─── Key Generation ───────────────────────────────────────────────────────────

const generateKeys = async () => {
    loadingKeys.value = true;
    error.value = null;
    try {
        const res = await post('tools.rsa.generate', { key_size: keySize.value });
        const data = await res.json();
        if (!res.ok || !data.success) throw new Error(data.message || 'Key generation failed.');
        generatedPublicKey.value = data.data.public_key;
        generatedPrivateKey.value = data.data.private_key;
        senderPublicKey.value = data.data.public_key;
        receiverPrivateKey.value = data.data.private_key;
        verifierPublicKey.value = data.data.public_key;
        signerPrivateKey.value = data.data.private_key;
        successMsg.value = `RSA ${keySize.value}-bit key pair generated and pre-filled.`;
    } catch (e) {
        error.value = e instanceof Error ? e.message : 'Key generation failed.';
    } finally {
        loadingKeys.value = false;
    }
};

const prefillSenderPublicKey = () => {
    senderPublicKey.value = generatedPublicKey.value;
    flashButton('use-pub-key');
};
const prefillReceiverPrivateKey = () => {
    receiverPrivateKey.value = generatedPrivateKey.value;
    flashButton('use-priv-key');
};
const prefillVerifierPublicKey = () => {
    verifierPublicKey.value = generatedPublicKey.value;
    flashButton('use-verify-pub-key');
};
const prefillSignerPrivateKey = () => {
    signerPrivateKey.value = generatedPrivateKey.value;
    flashButton('use-sign-priv-key');
};

// ─── Encryption ───────────────────────────────────────────────────────────────

const encryptMessage = async () => {
    encryptError.value = null;
    if (!senderPlaintext.value.trim()) {
        encryptError.value = 'Please enter a message to encrypt.';
        return;
    }
    if (!senderPublicKey.value.trim()) {
        encryptError.value = "Please paste the recipient's public key.";
        return;
    }
    if (!isPem(senderPublicKey.value)) {
        encryptError.value = 'Invalid public key format. Ensure it is a valid PEM-encoded RSA public key (starts with -----BEGIN ...----- ).';
        return;
    }

    loadingEncrypt.value = true;
    error.value = null;
    encryptResult.value = null;
    try {
        const res = await post('tools.rsa.encrypt', {
            plaintext: senderPlaintext.value,
            public_key: senderPublicKey.value,
            padding_mode: senderPaddingMode.value,
        });
        const data = await res.json();
        if (!res.ok || !data.success) {
            encryptError.value = data.message || 'Encryption failed.';
            return;
        }
        encryptResult.value = data.data;
    } catch (e) {
        encryptError.value = e instanceof Error ? e.message : 'Encryption failed.';
    } finally {
        loadingEncrypt.value = false;
    }
};

// ─── Send to Receiver ────────────────────────────────────────────────────────

const sendToReceiver = () => {
    if (!encryptResult.value) return;
    receiverCiphertext.value = encryptResult.value.ciphertext;
    receiverPaddingMode.value = encryptResult.value.padding_mode as 'OAEP' | 'PKCS1';
    isTampered.value = false;
    decryptResult.value = null;
    flashButton('send-to-receiver');
};

// ─── Tamper ───────────────────────────────────────────────────────────────────

const tamperCiphertext = () => {
    if (!receiverCiphertext.value) return;
    const chars = receiverCiphertext.value.split('');
    const idx = Math.floor(chars.length / 2);
    chars[idx] = chars[idx] === 'A' ? 'B' : 'A';
    receiverCiphertext.value = chars.join('');
    isTampered.value = true;
    decryptResult.value = null;
    flashButton('tamper');
};

// ─── Decryption ───────────────────────────────────────────────────────────────

const decryptMessage = async () => {
    decryptError.value = null;
    if (!receiverCiphertext.value.trim()) {
        decryptError.value = 'Please paste the ciphertext to decrypt.';
        return;
    }
    if (!receiverPrivateKey.value.trim()) {
        decryptError.value = 'Please paste your PEM private key.';
        return;
    }
    if (!isPem(receiverPrivateKey.value)) {
        decryptError.value = 'Invalid private key format. Ensure it is a valid PEM-encoded RSA private key (starts with -----BEGIN ...----- ).';
        return;
    }

    loadingDecrypt.value = true;
    error.value = null;
    decryptResult.value = null;
    try {
        const res = await post('tools.rsa.decrypt', {
            ciphertext: receiverCiphertext.value,
            private_key: receiverPrivateKey.value,
            padding_mode: receiverPaddingMode.value,
        });
        const data = await res.json();
        if (!res.ok || !data.success) {
            decryptResult.value = { success: false, plaintext: '', padding_mode: receiverPaddingMode.value, key_bits: 0, steps: [] };
            decryptError.value = data.message || 'Decryption failed.';
            return;
        }
        decryptResult.value = { success: true, ...data.data };
    } catch (e) {
        decryptResult.value = { success: false, plaintext: '', padding_mode: receiverPaddingMode.value, key_bits: 0, steps: [] };
        decryptError.value = e instanceof Error ? e.message : 'Decryption failed.';
    } finally {
        loadingDecrypt.value = false;
    }
};

// ─── Signing ──────────────────────────────────────────────────────────────────

const signMessage = async () => {
    signError.value = null;
    if (!signerPlaintext.value.trim()) {
        signError.value = 'Please enter a message to sign.';
        return;
    }
    if (!signerPrivateKey.value.trim()) {
        signError.value = 'Please paste your PEM private key.';
        return;
    }
    if (!isPem(signerPrivateKey.value)) {
        signError.value = 'Invalid private key format. Ensure it is a valid PEM-encoded RSA private key (starts with -----BEGIN ...----- ).';
        return;
    }

    loadingSign.value = true;
    error.value = null;
    signResult.value = null;
    try {
        const res = await post('tools.rsa.sign', {
            plaintext: signerPlaintext.value,
            private_key: signerPrivateKey.value,
            padding_mode: signerPaddingMode.value,
        });
        const data = await res.json();
        if (!res.ok || !data.success) {
            signError.value = data.message || 'Signing failed.';
            return;
        }
        signResult.value = data.data;
    } catch (e) {
        signError.value = e instanceof Error ? e.message : 'Signing failed.';
    } finally {
        loadingSign.value = false;
    }
};

// ─── Send to Verifier ────────────────────────────────────────────────────────

const sendToVerifier = () => {
    if (!signResult.value) return;
    verifierSignature.value = signResult.value.signature;
    verifierPaddingMode.value = signResult.value.padding_mode as 'OAEP' | 'PKCS1';
    isSignatureTampered.value = false;
    verifyResult.value = null;
    flashButton('send-to-verifier');
};

// ─── Tamper Signature ────────────────────────────────────────────────────────

const tamperSignature = () => {
    if (!verifierSignature.value) return;
    const chars = verifierSignature.value.split('');
    const idx = Math.floor(chars.length / 2);
    chars[idx] = chars[idx] === 'A' ? 'B' : 'A';
    verifierSignature.value = chars.join('');
    isSignatureTampered.value = true;
    verifyResult.value = null;
    flashButton('tamper-signature');
};

// ─── Verification ─────────────────────────────────────────────────────────────

const verifySignature = async () => {
    verifyError.value = null;
    if (!verifierSignature.value.trim()) {
        verifyError.value = 'Please enter the signature to verify.';
        return;
    }
    if (!verifierPublicKey.value.trim()) {
        verifyError.value = "Please paste the sender's public key.";
        return;
    }
    if (!isPem(verifierPublicKey.value)) {
        verifyError.value = 'Invalid public key format. Ensure it is a valid PEM-encoded RSA public key (starts with -----BEGIN ...----- ).';
        return;
    }

    loadingVerify.value = true;
    error.value = null;
    verifyResult.value = null;
    try {
        const res = await post('tools.rsa.verify', {
            signature: verifierSignature.value,
            public_key: verifierPublicKey.value,
            padding_mode: verifierPaddingMode.value,
        });
        const data = await res.json();
        if (!res.ok || !data.success) {
            verifyResult.value = { success: false, is_valid: false, plaintext: '', padding_mode: verifierPaddingMode.value, key_bits: 0, steps: [] };
            verifyError.value = data.message || 'Verification failed.';
            return;
        }
        verifyResult.value = { success: true, is_valid: true, ...data.data };
    } catch (e) {
        verifyResult.value = { success: false, is_valid: false, plaintext: '', padding_mode: verifierPaddingMode.value, key_bits: 0, steps: [] };
        verifyError.value = e instanceof Error ? e.message : 'Verification failed.';
    } finally {
        loadingVerify.value = false;
    }
};
</script>

<style scoped>
.rsa-shell {
    max-width: 1080px;
    margin: 0 auto;
    padding-bottom: 3rem;
}

.rsa-shell :deep(.rounded-2xl),
.rsa-shell :deep(.rounded-xl),
.rsa-shell :deep(.rounded-lg),
.rsa-shell :deep(.rounded-md) {
    border-radius: var(--tool-r-lg) !important;
}

.rsa-shell :deep(.border),
.rsa-shell :deep(.border-gray-100),
.rsa-shell :deep(.border-gray-200),
.rsa-shell :deep(.border-gray-300),
.rsa-shell :deep(.border-gray-700),
.rsa-shell :deep(.dark\:border-gray-700),
.rsa-shell :deep(.dark\:border-gray-800) {
    border-color: var(--tool-border) !important;
}

.rsa-shell :deep(.bg-white),
.rsa-shell :deep(.bg-gray-50),
.rsa-shell :deep(.dark\:bg-gray-800),
.rsa-shell :deep(.dark\:bg-gray-900),
.rsa-shell :deep(.dark\:bg-gray-800\/60) {
    background: var(--tool-surface) !important;
}

.rsa-shell :deep(.text-gray-900),
.rsa-shell :deep(.dark\:text-white),
.rsa-shell :deep(.text-gray-800),
.rsa-shell :deep(.dark\:text-gray-200),
.rsa-shell :deep(.text-gray-700),
.rsa-shell :deep(.dark\:text-gray-300) {
    color: var(--tool-text-1) !important;
}

.rsa-shell :deep(.text-gray-600),
.rsa-shell :deep(.text-gray-500),
.rsa-shell :deep(.text-gray-400),
.rsa-shell :deep(.dark\:text-gray-400),
.rsa-shell :deep(.dark\:text-gray-500) {
    color: var(--tool-text-2) !important;
}

.rsa-shell :deep(textarea),
.rsa-shell :deep(input) {
    background: var(--tool-input-bg) !important;
    border: 1px solid var(--tool-input-border) !important;
    color: var(--tool-text-1) !important;
}

.rsa-shell :deep(textarea::placeholder),
.rsa-shell :deep(input::placeholder) {
    color: var(--tool-text-3) !important;
}

.rsa-shell :deep(textarea:focus),
.rsa-shell :deep(input:focus) {
    border-color: var(--tool-accent-border) !important;
    box-shadow: var(--tool-input-focus-ring) !important;
}

.rsa-shell :deep(button) {
    border-radius: var(--tool-r-md) !important;
}

.rsa-shell :deep(.bg-blue-600),
.rsa-shell :deep(.hover\:bg-blue-700:hover),
.rsa-shell :deep(.bg-cyan-600),
.rsa-shell :deep(.hover\:bg-cyan-700:hover) {
    background: var(--tool-enc) !important;
    color: var(--tool-enc-btn-text) !important;
    border-color: var(--tool-enc-border) !important;
}

.rsa-shell :deep(.bg-amber-600),
.rsa-shell :deep(.hover\:bg-amber-700:hover),
.rsa-shell :deep(.bg-orange-600),
.rsa-shell :deep(.hover\:bg-orange-700:hover) {
    background: var(--tool-dec) !important;
    color: var(--tool-dec-btn-text) !important;
    border-color: var(--tool-dec-border) !important;
}

.rsa-shell :deep(.text-blue-600),
.rsa-shell :deep(.dark\:text-blue-400),
.rsa-shell :deep(.text-cyan-600),
.rsa-shell :deep(.dark\:text-cyan-400) {
    color: var(--tool-enc-text) !important;
}

.rsa-shell :deep(.text-amber-600),
.rsa-shell :deep(.dark\:text-amber-400),
.rsa-shell :deep(.text-orange-600),
.rsa-shell :deep(.dark\:text-orange-400) {
    color: var(--tool-dec-text) !important;
}

.rsa-shell :deep(.bg-green-500),
.rsa-shell :deep(.bg-green-600),
.rsa-shell :deep(.hover\:bg-green-700:hover),
.rsa-shell :deep(.text-green-600),
.rsa-shell :deep(.dark\:text-green-400) {
    background: var(--tool-success) !important;
    color: var(--tool-success-btn-text) !important;
    border-color: var(--tool-success-border) !important;
}

.rsa-shell :deep(.bg-green-50),
.rsa-shell :deep(.dark\:bg-green-900\/20),
.rsa-shell :deep(.border-green-200),
.rsa-shell :deep(.dark\:border-green-800) {
    background: var(--tool-success-dim) !important;
    border-color: var(--tool-success-border) !important;
}

.rsa-shell :deep(.bg-red-50),
.rsa-shell :deep(.dark\:bg-red-900\/20),
.rsa-shell :deep(.border-red-200),
.rsa-shell :deep(.dark\:border-red-800) {
    background: var(--tool-danger-dim) !important;
    border-color: var(--tool-danger-border) !important;
}

.rsa-shell :deep(.text-red-700),
.rsa-shell :deep(.text-red-600),
.rsa-shell :deep(.text-red-500),
.rsa-shell :deep(.dark\:text-red-400),
.rsa-shell :deep(.dark\:text-red-300) {
    color: var(--tool-danger-text) !important;
}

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
