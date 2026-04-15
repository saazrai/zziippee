<template>
  <Head>
    <title>Digital Signature Tool | Saaz Academy</title>
    <meta name="description" content="Learn how digital signatures work — sign messages, verify authenticity, and visualize every step." />
  </Head>

  <div class="space-y-6">

        <!-- Header -->
        <div>
          <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
            Digital Signature Lab
          </h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Sign messages, verify authenticity, and understand every cryptographic step.
          </p>
        </div>

        <!-- ─── SECTION 1: KEY GENERATION ─────────────────────────── -->
        <Card class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700">
          <CardHeader>
            <div class="flex items-center gap-2">
              <Icon name="key" class="w-5 h-5 text-violet-500" />
              <CardTitle>Key Generation</CardTitle>
            </div>
            <CardDescription>Generate an RSA key pair. The private key is used to sign; the public key to verify.</CardDescription>
          </CardHeader>
          <CardContent class="space-y-4">
            <!-- Key size selector -->
            <div class="space-y-2">
              <label class="text-base font-medium text-gray-700 dark:text-gray-300">Key Size (bits)</label>
              <div class="grid grid-cols-4 gap-3 max-w-sm">
                <Button
                  v-for="size in [1024, 2048, 3072, 4096]"
                  :key="size"
                  :variant="keySize === size ? 'default' : 'outline'"
                  :class="keySize === size ? 'bg-violet-600 hover:bg-violet-700 text-white' : ''"
                  @click="keySize = size"
                >
                  {{ size }}
                </Button>
              </div>
              <p class="text-xs text-gray-500 dark:text-gray-400">
                <Icon name="info" class="w-3 h-3 inline mr-1" />2048 bits recommended. 4096 for maximum security.
              </p>
            </div>

            <Button :disabled="loadingKeys" @click="generateKeys" class="bg-violet-600 hover:bg-violet-700 text-white">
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
                    <label class="text-base font-medium text-gray-700 dark:text-gray-300">Public Key (X.509 PEM)</label>
                    <div class="flex gap-2">
                      <Button variant="outline" size="sm" @click="copyText(generatedPublicKey, 'copy-pub-key')" :class="flash['copy-pub-key'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : ''">
                        <Icon :name="flash['copy-pub-key'] ? 'check' : 'copy'" class="w-3 h-3 mr-1" />{{ flash['copy-pub-key'] ? 'Copied!' : 'Copy' }}
                      </Button>
                      <Button variant="outline" size="sm" @click="downloadText(generatedPublicKey, 'public_key.pem', 'dl-pub-key')" :class="flash['dl-pub-key'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : ''">
                        <Icon :name="flash['dl-pub-key'] ? 'check' : 'download'" class="w-3 h-3 mr-1" />{{ flash['dl-pub-key'] ? 'Downloaded!' : 'Download' }}
                      </Button>
                    </div>
                  </div>
                  <Textarea v-model="generatedPublicKey" readonly rows="6" class="font-mono text-xs bg-gray-50 dark:bg-gray-900" />
                  <Button variant="outline" size="sm" class="w-full border-violet-300 hover:bg-violet-50 dark:hover:bg-violet-900/20 transition-colors" :class="flash['use-pub-key'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : 'text-violet-600'" @click="prefillPublicKey">
                    <Icon :name="flash['use-pub-key'] ? 'check' : 'arrow-down'" class="w-3 h-3 mr-1" />{{ flash['use-pub-key'] ? 'Sent to Receiver!' : 'Use in Receiver Panel' }}
                  </Button>
                </div>

                <!-- Private Key -->
                <div class="space-y-2">
                  <div class="flex items-center justify-between">
                    <label class="text-base font-medium text-gray-700 dark:text-gray-300">Private Key (PKCS8 PEM)</label>
                    <div class="flex gap-2">
                      <Button variant="outline" size="sm" @click="copyText(generatedPrivateKey, 'copy-priv-key')" :class="flash['copy-priv-key'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : ''">
                        <Icon :name="flash['copy-priv-key'] ? 'check' : 'copy'" class="w-3 h-3 mr-1" />{{ flash['copy-priv-key'] ? 'Copied!' : 'Copy' }}
                      </Button>
                      <Button variant="outline" size="sm" @click="downloadText(generatedPrivateKey, 'private_key.pem', 'dl-priv-key')" :class="flash['dl-priv-key'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : ''">
                        <Icon :name="flash['dl-priv-key'] ? 'check' : 'download'" class="w-3 h-3 mr-1" />{{ flash['dl-priv-key'] ? 'Downloaded!' : 'Download' }}
                      </Button>
                    </div>
                  </div>
                  <p class="text-xs text-amber-600 dark:text-amber-400">
                    <Icon name="alert-circle" class="w-3 h-3 inline mr-1" /><strong>Never share your private key.</strong>
                  </p>
                  <Textarea v-model="generatedPrivateKey" readonly rows="6" class="font-mono text-xs bg-gray-50 dark:bg-gray-900" />
                  <Button variant="outline" size="sm" class="w-full border-violet-300 hover:bg-violet-50 dark:hover:bg-violet-900/20 transition-colors" :class="flash['use-priv-key'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : 'text-violet-600'" @click="prefillPrivateKey">
                    <Icon :name="flash['use-priv-key'] ? 'check' : 'arrow-down'" class="w-3 h-3 mr-1" />{{ flash['use-priv-key'] ? 'Sent to Sender!' : 'Use in Sender Panel' }}
                  </Button>
                </div>
              </div>
            </template>
          </CardContent>
        </Card>

        <!-- ─── SECTIONS 2 + 3: SENDER / RECEIVER ────────────────── -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

          <!-- SENDER PANEL -->
          <Card class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700 border-l-4 border-l-blue-500">
            <CardHeader>
              <div class="flex items-center gap-2">
                <Icon name="send" class="w-5 h-5 text-blue-500" />
                <CardTitle>Sender — Sign Message</CardTitle>
              </div>
              <CardDescription>Hash the message and encrypt that hash with your private key to produce a signature.</CardDescription>
            </CardHeader>
            <CardContent class="space-y-4">

              <div class="space-y-2">
                <label class="text-base font-medium text-gray-700 dark:text-gray-300">Message</label>
                <Textarea
                  v-model="senderMessage"
                  placeholder="Type the message you want to sign…"
                  rows="4"
                  class="resize-none"
                />
                <p class="text-xs text-gray-400">{{ senderMessage.length }} / 10 000 characters</p>
              </div>

              <div class="space-y-2">
                <label class="text-base font-medium text-gray-700 dark:text-gray-300">Private Key</label>
                <Textarea v-model="senderPrivateKey" placeholder="Paste PEM private key here…" rows="5" class="font-mono text-xs" @input="signError = null" />
              </div>

              <div class="space-y-2">
                <label class="text-base font-medium text-gray-700 dark:text-gray-300">Hash Algorithm</label>
                <div class="flex gap-2">
                  <Button
                    v-for="alg in ['SHA256', 'SHA384', 'SHA512']"
                    :key="alg"
                    :variant="senderAlgorithm === alg ? 'default' : 'outline'"
                    size="sm"
                    :class="senderAlgorithm === alg ? 'bg-blue-600 hover:bg-blue-700 text-white' : ''"
                    @click="senderAlgorithm = alg"
                  >
                    {{ alg }}
                  </Button>
                </div>
              </div>

              <Button :disabled="loadingSign" @click="signMessage" class="w-full bg-blue-600 hover:bg-blue-700 text-white">
                <Icon v-if="loadingSign" name="loader-2" class="w-4 h-4 mr-2 animate-spin" />
                <Icon v-else name="pencil" class="w-4 h-4 mr-2" />
                {{ loadingSign ? 'Signing…' : 'Sign Message' }}
              </Button>

              <div v-if="signError" class="rounded-lg border border-red-200 bg-red-50 dark:border-red-800 dark:bg-red-900/20 px-3 py-2 flex items-start gap-2">
                <Icon name="alert-circle" class="w-4 h-4 text-red-600 dark:text-red-400 mt-0.5 shrink-0" />
                <p class="text-sm text-red-700 dark:text-red-400">{{ signError }}</p>
              </div>

              <template v-if="signResult">
                <Separator />

                <!-- Message Hash output -->
                <div class="space-y-1">
                  <div class="flex items-center justify-between">
                    <label class="text-base font-medium text-gray-700 dark:text-gray-300">
                      <Icon name="hash" class="w-3 h-3 inline mr-1 text-blue-500" />Message Hash ({{ senderAlgorithm }})
                    </label>
                    <Button variant="outline" size="sm" @click="copyText(signResult.message_hash, 'copy-msg-hash')" :class="flash['copy-msg-hash'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : ''">
                      <Icon :name="flash['copy-msg-hash'] ? 'check' : 'copy'" class="w-3 h-3 mr-1" />{{ flash['copy-msg-hash'] ? 'Copied!' : 'Copy' }}
                    </Button>
                  </div>
                  <Textarea :model-value="signResult.message_hash" readonly rows="2" class="font-mono text-xs bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800" />
                </div>

                <!-- Signature output -->
                <div class="space-y-1">
                  <div class="flex items-center justify-between">
                    <label class="text-base font-medium text-gray-700 dark:text-gray-300">
                      <Icon name="shield-check" class="w-3 h-3 inline mr-1 text-blue-500" />Digital Signature (Base64)
                    </label>
                    <Button variant="outline" size="sm" @click="copyText(signResult.signature, 'copy-sig')" :class="flash['copy-sig'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : ''">
                      <Icon :name="flash['copy-sig'] ? 'check' : 'copy'" class="w-3 h-3 mr-1" />{{ flash['copy-sig'] ? 'Copied!' : 'Copy' }}
                    </Button>
                  </div>
                  <Textarea :model-value="signResult.signature" readonly rows="4" class="font-mono text-xs bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800" />
                </div>

                <!-- Send button -->
                <Button @click="sendToReceiver" class="w-full text-white transition-colors" :class="flash['send-to-receiver'] ? 'bg-green-400 hover:bg-green-400' : 'bg-green-600 hover:bg-green-700'">
                  <Icon :name="flash['send-to-receiver'] ? 'check' : 'send'" class="w-4 h-4 mr-2" />
                  {{ flash['send-to-receiver'] ? 'Sent to Receiver!' : 'Send to Receiver' }}
                </Button>
              </template>
            </CardContent>
          </Card>

          <!-- RECEIVER PANEL -->
          <Card class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700 border-l-4 border-l-emerald-500">
            <CardHeader>
              <div class="flex items-center gap-2">
                <Icon name="shield-check" class="w-5 h-5 text-emerald-500" />
                <CardTitle>Receiver — Verify Signature</CardTitle>
              </div>
              <CardDescription>Hash the received message and compare it against the decrypted signature.</CardDescription>
            </CardHeader>
            <CardContent class="space-y-4">

              <div class="space-y-2">
                <div class="flex items-center justify-between">
                  <label class="text-base font-medium text-gray-700 dark:text-gray-300">Received Message</label>
                  <!-- Tamper button -->
                  <Button
                    variant="outline"
                    size="sm"
                    class="border-red-300 transition-colors"
                    :class="flash['tamper'] ? 'bg-red-500 text-white border-red-500 hover:bg-red-500' : 'text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20'"
                    @click="tamperMessage"
                    :disabled="!receiverMessage"
                    title="Flips the case of the first letter — a tiny, visible change that produces a completely different hash, causing verification to fail."
                  >
                    <Icon :name="flash['tamper'] ? 'check' : 'zap'" class="w-3 h-3 mr-1" />{{ flash['tamper'] ? 'Tampered!' : 'Tamper Message' }}
                  </Button>
                </div>
                <Textarea
                  v-model="receiverMessage"
                  placeholder="Message will be auto-filled after Send, or paste manually…"
                  rows="4"
                  :class="isTampered ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : ''"
                />
                <p v-if="isTampered" class="text-xs text-red-500 font-medium">
                  <Icon name="alert-triangle" class="w-3 h-3 inline mr-1" />First letter's case was flipped — a tiny change that produces a completely different hash. Now press Verify to see the failure.
                </p>
              </div>

              <div class="space-y-2">
                <label class="text-base font-medium text-gray-700 dark:text-gray-300">Signature (Base64)</label>
                <Textarea v-model="receiverSignature" placeholder="Paste or auto-fill signature…" rows="3" class="font-mono text-xs" />
              </div>

              <div class="space-y-2">
                <label class="text-base font-medium text-gray-700 dark:text-gray-300">Sender's Public Key</label>
                <Textarea v-model="receiverPublicKey" placeholder="Paste PEM public key here…" rows="5" class="font-mono text-xs" @input="verifyError = null" />
              </div>

              <div class="space-y-2">
                <label class="text-base font-medium text-gray-700 dark:text-gray-300">Hash Algorithm</label>
                <div class="flex gap-2">
                  <Button
                    v-for="alg in ['SHA256', 'SHA384', 'SHA512']"
                    :key="alg"
                    :variant="receiverAlgorithm === alg ? 'default' : 'outline'"
                    size="sm"
                    :class="receiverAlgorithm === alg ? 'bg-emerald-600 hover:bg-emerald-700 text-white' : ''"
                    @click="receiverAlgorithm = alg"
                  >
                    {{ alg }}
                  </Button>
                </div>
              </div>

              <Button :disabled="loadingVerify" @click="verifySignature" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white">
                <Icon v-if="loadingVerify" name="loader-2" class="w-4 h-4 mr-2 animate-spin" />
                <Icon v-else name="search" class="w-4 h-4 mr-2" />
                {{ loadingVerify ? 'Verifying…' : 'Verify Signature' }}
              </Button>

              <div v-if="verifyError" class="rounded-lg border border-red-200 bg-red-50 dark:border-red-800 dark:bg-red-900/20 px-3 py-2 flex items-start gap-2">
                <Icon name="alert-circle" class="w-4 h-4 text-red-600 dark:text-red-400 mt-0.5 shrink-0" />
                <p class="text-sm text-red-700 dark:text-red-400">{{ verifyError }}</p>
              </div>

              <!-- Verification result -->
              <template v-if="verifyResult !== null">
                <Separator />

                <div
                  :class="[
                    'rounded-lg border-2 p-4 text-center',
                    verifyResult.is_valid
                      ? 'border-green-400 bg-green-50 dark:bg-green-900/20'
                      : 'border-red-400 bg-red-50 dark:bg-red-900/20',
                  ]"
                >
                  <div :class="['text-2xl font-bold', verifyResult.is_valid ? 'text-green-600' : 'text-red-600']">
                    {{ verifyResult.is_valid ? '✅ VALID SIGNATURE' : '❌ INVALID SIGNATURE' }}
                  </div>
                  <p :class="['text-sm mt-1', verifyResult.is_valid ? 'text-green-700 dark:text-green-400' : 'text-red-700 dark:text-red-400']">
                    {{ verifyResult.is_valid
                      ? 'The message is authentic and has not been tampered with.'
                      : 'The message was modified or the signature is wrong.' }}
                  </p>
                </div>

                <!-- Hash comparison -->
                <div class="space-y-3">
                  <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Hash Comparison</p>

                  <!-- Received message hash -->
                  <div class="space-y-1">
                    <div class="flex items-center justify-between">
                      <label class="text-xs font-medium text-gray-600 dark:text-gray-400 flex items-center gap-1">
                        <span class="inline-block w-2 h-2 rounded-full bg-blue-500"></span>
                        Hash of received message
                      </label>
                      <Button variant="outline" size="sm" @click="copyText(verifyResult.received_message_hash, 'copy-recv-hash')" :class="flash['copy-recv-hash'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : ''">
                        <Icon :name="flash['copy-recv-hash'] ? 'check' : 'copy'" class="w-3 h-3 mr-1" />{{ flash['copy-recv-hash'] ? 'Copied!' : 'Copy' }}
                      </Button>
                    </div>
                    <Textarea :model-value="verifyResult.received_message_hash" readonly rows="2" class="font-mono text-xs bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800" />
                  </div>

                  <!-- Decrypted hash from signature -->
                  <div class="space-y-1">
                    <div class="flex items-center justify-between">
                      <label class="text-xs font-medium text-gray-600 dark:text-gray-400 flex items-center gap-1">
                        <span class="inline-block w-2 h-2 rounded-full bg-violet-500"></span>
                        Hash decrypted from signature
                      </label>
                      <Button variant="outline" size="sm" @click="copyText(verifyResult.decrypted_hash, 'copy-dec-hash')" :class="flash['copy-dec-hash'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : ''">
                        <Icon :name="flash['copy-dec-hash'] ? 'check' : 'copy'" class="w-3 h-3 mr-1" />{{ flash['copy-dec-hash'] ? 'Copied!' : 'Copy' }}
                      </Button>
                    </div>
                    <Textarea :model-value="verifyResult.decrypted_hash" readonly rows="2" class="font-mono text-xs bg-violet-50 dark:bg-violet-900/20 border-violet-200 dark:border-violet-800" />
                  </div>

                  <!-- Match indicator -->
                  <div :class="['rounded-lg px-4 py-2 text-sm font-semibold flex items-center gap-2', verifyResult.is_valid ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300' : 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300']">
                    <Icon :name="verifyResult.is_valid ? 'check-circle' : 'x-circle'" class="w-4 h-4" />
                    {{ verifyResult.is_valid ? 'Both hashes match — message is authentic' : 'Hashes differ — message has been tampered' }}
                  </div>
                </div>
              </template>
            </CardContent>
          </Card>
        </div>

        <!-- ─── SECTION 4: STEP VISUALIZER ──────────────────────── -->
        <template v-if="signResult || verifyResult">
          <Card class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700">
            <CardHeader>
              <div class="flex items-center gap-2">
                <Icon name="git-branch" class="w-5 h-5 text-purple-500" />
                <CardTitle>Step-by-Step Visualization</CardTitle>
              </div>
              <CardDescription>Follow the full cryptographic flow from message to verification.</CardDescription>
            </CardHeader>
            <CardContent>
              <div class="flex flex-col lg:flex-row gap-6">

                <!-- Sender Steps -->
                <div class="flex-1 space-y-3">
                  <h3 class="text-sm font-semibold text-blue-600 dark:text-blue-400 uppercase tracking-wider flex items-center gap-2">
                    <Icon name="send" class="w-4 h-4" />Sender (Signing)
                  </h3>
                  <template v-if="signResult">
                    <div
                      v-for="step in signResult.steps"
                      :key="step.number"
                      class="relative pl-8"
                    >
                      <!-- Step number bubble -->
                      <div class="absolute left-0 top-1 w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 text-xs font-bold flex items-center justify-center border border-blue-300 dark:border-blue-700">
                        {{ step.number }}
                      </div>
                      <!-- Connector line -->
                      <div v-if="step.number < signResult.steps.length" class="absolute left-[11px] top-7 w-px h-6 bg-blue-200 dark:bg-blue-800"></div>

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
                  <div v-else class="text-sm text-gray-400 italic">Sign a message to see the steps.</div>
                </div>

                <!-- Transmission arrow -->
                <div class="flex items-center justify-center lg:flex-col gap-2 my-2 lg:my-0">
                  <div class="hidden lg:block w-px flex-1 bg-gradient-to-b from-blue-300 to-emerald-300 dark:from-blue-700 dark:to-emerald-700"></div>
                  <div class="rounded-full bg-gradient-to-r from-blue-500 to-emerald-500 text-white text-xs font-bold px-3 py-2 text-center whitespace-nowrap shadow-md">
                    📡 Transmit<br class="hidden lg:block">Message +<br class="hidden lg:block">Signature
                  </div>
                  <div class="hidden lg:block w-px flex-1 bg-gradient-to-b from-blue-300 to-emerald-300 dark:from-blue-700 dark:to-emerald-700"></div>
                </div>

                <!-- Receiver Steps -->
                <div class="flex-1 space-y-3">
                  <h3 class="text-sm font-semibold text-emerald-600 dark:text-emerald-400 uppercase tracking-wider flex items-center gap-2">
                    <Icon name="shield-check" class="w-4 h-4" />Receiver (Verifying)
                  </h3>
                  <template v-if="verifyResult">
                    <div
                      v-for="step in verifyResult.steps"
                      :key="step.number"
                      class="relative pl-8"
                    >
                      <div
                        :class="[
                          'absolute left-0 top-1 w-6 h-6 rounded-full text-xs font-bold flex items-center justify-center border',
                          step.number === 3
                            ? (verifyResult.is_valid
                                ? 'bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 border-green-300 dark:border-green-700'
                                : 'bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400 border-red-300 dark:border-red-700')
                            : 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400 border-emerald-300 dark:border-emerald-700',
                        ]"
                      >
                        {{ step.number }}
                      </div>
                      <div v-if="step.number < verifyResult.steps.length" class="absolute left-[11px] top-7 w-px h-6 bg-emerald-200 dark:bg-emerald-800"></div>

                      <div
                        :class="[
                          'rounded-lg border p-3 space-y-2',
                          step.number === 3
                            ? (verifyResult.is_valid
                                ? 'border-green-200 dark:border-green-900/50 bg-green-50/50 dark:bg-green-900/10'
                                : 'border-red-200 dark:border-red-900/50 bg-red-50/50 dark:bg-red-900/10')
                            : 'border-emerald-100 dark:border-emerald-900/50 bg-emerald-50/50 dark:bg-emerald-900/10',
                        ]"
                      >
                        <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">{{ step.title }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ step.description }}</p>
                        <div class="space-y-1">
                          <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Output:</span>
                          <code
                            :class="[
                              'block text-xs rounded px-2 py-1 border font-mono truncate',
                              step.number === 3
                                ? (verifyResult.is_valid
                                    ? 'bg-green-50 dark:bg-green-900/20 border-green-200 dark:border-green-800 text-green-700 dark:text-green-300'
                                    : 'bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800 text-red-700 dark:text-red-300')
                                : 'bg-white dark:bg-gray-900 border-gray-200 dark:border-gray-700 text-emerald-700 dark:text-emerald-300',
                            ]"
                          >{{ step.output }}</code>
                        </div>

                        <!-- Hash comparison block (step 3) -->
                        <template v-if="step.number === 3">
                          <div class="rounded border p-2 space-y-1 text-xs"
                               :class="verifyResult.is_valid ? 'border-green-300 bg-green-50 dark:bg-green-900/20' : 'border-red-300 bg-red-50 dark:bg-red-900/20'">
                            <p class="font-medium" :class="verifyResult.is_valid ? 'text-green-700' : 'text-red-700'">Hash Comparison</p>
                            <p class="text-gray-500 dark:text-gray-400">Received msg hash: <span class="font-mono text-blue-600 dark:text-blue-400">{{ truncate(verifyResult.received_message_hash) }}</span></p>
                            <p class="text-gray-500 dark:text-gray-400">Decrypted sig hash: <span class="font-mono" :class="verifyResult.is_valid ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400'">{{ truncate(verifyResult.decrypted_hash) }}</span></p>
                            <p class="font-bold mt-1" :class="verifyResult.is_valid ? 'text-green-700' : 'text-red-700'">
                              {{ verifyResult.is_valid ? '✓ Match — Authentic!' : '✗ No Match — Tampered!' }}
                            </p>
                          </div>
                        </template>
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

// Key generation
const keySize           = ref<1024 | 2048 | 3072 | 4096>(2048);
const loadingKeys       = ref(false);
const generatedPublicKey  = ref('');
const generatedPrivateKey = ref('');

// Sender
const senderMessage    = ref('');
const senderPrivateKey = ref('');
const senderAlgorithm  = ref<'SHA256' | 'SHA384' | 'SHA512'>('SHA256');
const loadingSign      = ref(false);
const signResult       = ref<null | {
  message_hash: string;
  signature: string;
  algorithm: string;
  message_preview: string;
  steps: Array<{ number: number; title: string; description: string; input?: string; output: string }>;
}>(null);

// Receiver
const receiverMessage   = ref('');
const receiverSignature = ref('');
const receiverPublicKey = ref('');
const receiverAlgorithm = ref<'SHA256' | 'SHA384' | 'SHA512'>('SHA256');
const loadingVerify     = ref(false);
const isTampered        = ref(false);
const verifyResult      = ref<null | {
  is_valid: boolean;
  received_message_hash: string;
  decrypted_hash: string;
  algorithm: string;
  steps: Array<{ number: number; title: string; description: string; output: string; match?: boolean }>;
}>(null);

// Notifications
const error      = ref<string | null>(null);
const successMsg = ref<string | null>(null);

// Inline panel errors
const signError   = ref<string | null>(null);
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

const showError = (msg: string) => {
  error.value = msg;
  setTimeout(() => { error.value = null; }, 10000);
};

const showSuccess = (msg: string) => {
  successMsg.value = msg;
  setTimeout(() => { successMsg.value = null; }, 5000);
};

const truncate = (str: string, len = 32) =>
  str.length > len ? str.slice(0, len) + '…' : str;

const csrfToken = () =>
  (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content ?? '';

const post = async (routeName: string, body: Record<string, unknown>) => {
  const response = await fetch(route(routeName), {
    method:  'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': csrfToken(),
    },
    body: JSON.stringify(body),
  });
  return response;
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
    try { document.execCommand('copy'); flashButton(key); }
    catch { showError('Clipboard copy failed.'); }
    finally { document.body.removeChild(ta); }
  }
};

const downloadText = (content: string, filename: string, key: string) => {
  const blob = new Blob([content], { type: 'text/plain' });
  const url  = URL.createObjectURL(blob);
  const a    = Object.assign(document.createElement('a'), { href: url, download: filename });
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  URL.revokeObjectURL(url);
  flashButton(key);
};

// ─── Key Generation ───────────────────────────────────────────────────────────

const generateKeys = async () => {
  loadingKeys.value = true;
  error.value       = null;
  try {
    const res  = await post('tools.ds.generate-keys', { key_size: keySize.value });
    const data = await res.json();
    if (!res.ok || !data.success) throw new Error(data.message || 'Key generation failed.');
    generatedPublicKey.value  = data.data.public_key;
    generatedPrivateKey.value = data.data.private_key;
    senderPrivateKey.value    = data.data.private_key;
    receiverPublicKey.value   = data.data.public_key;
    showSuccess(`RSA ${keySize.value}-bit key pair generated and pre-filled.`);
  } catch (e) {
    showError(e instanceof Error ? e.message : 'Key generation failed.');
  } finally {
    loadingKeys.value = false;
  }
};

const prefillPublicKey  = () => { receiverPublicKey.value = generatedPublicKey.value; flashButton('use-pub-key'); };
const prefillPrivateKey = () => { senderPrivateKey.value = generatedPrivateKey.value; flashButton('use-priv-key'); };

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
  error.value       = null;
  signResult.value  = null;
  try {
    const res  = await post('tools.ds.sign', {
      message:     senderMessage.value,
      private_key: senderPrivateKey.value,
      algorithm:   senderAlgorithm.value,
    });
    const data = await res.json();
    if (!res.ok || !data.success) {
      signError.value = data.message || 'Signing failed.';
      return;
    }
    signResult.value        = data.data;
    receiverSignature.value = data.data.signature;
    showSuccess('Message signed successfully.');
  } catch (e) {
    signError.value = e instanceof Error ? e.message : 'Signing failed.';
  } finally {
    loadingSign.value = false;
  }
};

// ─── Send to Receiver ────────────────────────────────────────────────────────

const sendToReceiver = () => {
  if (!signResult.value) return;
  receiverMessage.value   = senderMessage.value;
  receiverSignature.value = signResult.value.signature;
  receiverPublicKey.value = generatedPublicKey.value || receiverPublicKey.value;
  receiverAlgorithm.value = senderAlgorithm.value;
  isTampered.value        = false;
  verifyResult.value      = null;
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
  isTampered.value   = true;
  verifyResult.value = null;
  flashButton('tamper');
};

// ─── Verification ─────────────────────────────────────────────────────────────

const verifySignature = async () => {
  verifyError.value = null;
  if (!receiverMessage.value.trim())   { verifyError.value = 'Please enter the received message.'; return; }
  if (!receiverSignature.value.trim()) { verifyError.value = 'Please enter the signature.'; return; }
  if (!receiverPublicKey.value.trim()) { verifyError.value = "Please enter the sender's public key."; return; }
  if (!isPem(receiverPublicKey.value)) {
    verifyError.value = 'Invalid public key format. Ensure it is a valid PEM-encoded RSA public key (starts with -----BEGIN ...----- ).';
    return;
  }

  loadingVerify.value = true;
  error.value         = null;
  verifyResult.value  = null;
  try {
    const res  = await post('tools.ds.verify', {
      message:    receiverMessage.value,
      signature:  receiverSignature.value,
      public_key: receiverPublicKey.value,
      algorithm:  receiverAlgorithm.value,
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
