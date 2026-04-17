<template>
  <Head>
    <title>ECC Learning Tool | Saaz Academy</title>
    <meta name="description" content="Learn Elliptic Curve Cryptography - ECDSA digital signatures, ECDH key exchange, and understand why ECC is more efficient than RSA." />
  </Head>

  <div class="space-y-8">
    <!-- Header -->
    <div>
      <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
        ECC (Elliptic Curve Cryptography) Learning Tool
      </h1>
      <p class="mt-2 text-base text-gray-500 dark:text-gray-400">
        Master modern cryptography with ECDSA digital signatures and ECDH key exchange.
        Learn why ECC provides stronger security with smaller keys than RSA.
      </p>
    </div>

    <!-- Educational Intro -->
    <Card class="rounded-2xl bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-indigo-950/30 dark:to-purple-950/30 border-indigo-200 dark:border-indigo-800">
      <CardContent class="pt-6 space-y-4">
        <div class="flex items-start gap-4">
          <Icon name="info" class="w-6 h-6 text-indigo-600 dark:text-indigo-400 mt-0.5 shrink-0" />
          <div class="space-y-3">
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white">What is ECC?</h3>
            <p class="text-base text-gray-700 dark:text-gray-300">
              <strong>Elliptic Curve Cryptography (ECC)</strong> is a modern approach to public-key cryptography that uses the mathematics of elliptic curves.
              Unlike RSA which relies on factoring large numbers, ECC uses the discrete logarithm problem on elliptic curves.
            </p>
            <p class="text-base text-gray-700 dark:text-gray-300">
              <strong>Key Advantage:</strong> A 256-bit ECC key provides similar security to a 3072-bit RSA key.
              This means faster computations, smaller certificates, and lower power consumption - perfect for mobile devices and blockchain!
            </p>
          </div>
        </div>
      </CardContent>
    </Card>

    <!-- Section 1: Key Generation -->
    <Card class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700">
      <CardHeader>
        <div class="flex items-center gap-2">
          <Icon name="key" class="w-5 h-5 text-indigo-500" />
          <CardTitle>ECC Key Generation</CardTitle>
        </div>
        <CardDescription>Generate ECC key pairs using different curves. Compare key sizes and security levels.</CardDescription>
      </CardHeader>
      <CardContent class="space-y-6">
        <div class="space-y-3">
          <label class="text-base font-medium text-gray-700 dark:text-gray-300">Select Curve</label>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 max-w-2xl">
            <Button
              v-for="curve in curveOptions"
              :key="curve.value"
              :variant="selectedCurve === curve.value ? 'default' : 'outline'"
              :class="selectedCurve === curve.value ? 'bg-indigo-600 hover:bg-indigo-700 text-white h-auto py-3' : 'h-auto py-3'"
              @click="selectedCurve = curve.value"
            >
              <div class="text-left">
                <div class="font-medium">{{ curve.label }}</div>
                <div class="text-sm opacity-80 mt-0.5">{{ curve.desc }}</div>
              </div>
            </Button>
          </div>
          <p class="text-sm text-gray-500 dark:text-gray-400">
            <Icon name="info" class="w-3 h-3 inline mr-1" />
            <strong>Curve Comparison:</strong> 256-bit ECC ≈ 3072-bit RSA in security. secp256k1 is used by Bitcoin & Ethereum.
          </p>
        </div>

        <Button
          :disabled="loadingKeys"
          @click="generateKeys"
          class="bg-indigo-600 hover:bg-indigo-700 text-white"
        >
          <Icon v-if="loadingKeys" name="loader-2" class="w-4 h-4 mr-2 animate-spin" />
          <Icon v-else name="key" class="w-4 h-4 mr-2" />
          {{ loadingKeys ? 'Generating...' : 'Generate ECC Key Pair' }}
        </Button>

        <template v-if="generatedPublicKey || generatedPrivateKey">
          <Separator />
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Public Key -->
            <div class="space-y-3">
              <div class="flex items-center justify-between">
                <label class="text-base font-medium text-gray-700 dark:text-gray-300">Public Key (PEM)</label>
                <div class="flex gap-2">
                  <Button variant="outline" size="sm" @click="copyText(generatedPublicKey, 'copy-pub-key')"
                    :class="flash['copy-pub-key'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : ''">
                    <Icon :name="flash['copy-pub-key'] ? 'check' : 'copy'" class="w-3 h-3 mr-1" />
                    {{ flash['copy-pub-key'] ? 'Copied!' : 'Copy' }}
                  </Button>
                  <Button variant="outline" size="sm" @click="downloadText(generatedPublicKey, 'public_key.pem', 'dl-pub-key')"
                    :class="flash['dl-pub-key'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : ''">
                    <Icon :name="flash['dl-pub-key'] ? 'check' : 'download'" class="w-3 h-3 mr-1" />
                    {{ flash['dl-pub-key'] ? 'Downloaded!' : 'Download' }}
                  </Button>
                </div>
              </div>
              <Textarea v-model="generatedPublicKey" readonly rows="6" class="font-mono text-xs bg-gray-50 dark:bg-gray-900" />
              <Button variant="outline" size="sm" class="w-full border-indigo-300 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-colors"
                :class="flash['use-pub-key'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : 'text-indigo-600'"
                @click="prefillReceiverPublicKey">
                <Icon :name="flash['use-pub-key'] ? 'check' : 'arrow-down'" class="w-3 h-3 mr-1" />
                {{ flash['use-pub-key'] ? 'Sent to Receiver!' : 'Use in Receiver Panel' }}
              </Button>
            </div>

            <!-- Private Key -->
            <div class="space-y-3">
              <div class="flex items-center justify-between">
                <label class="text-base font-medium text-gray-700 dark:text-gray-300">Private Key (PEM)</label>
                <div class="flex gap-2">
                  <Button variant="outline" size="sm" @click="copyText(generatedPrivateKey, 'copy-priv-key')"
                    :class="flash['copy-priv-key'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : ''">
                    <Icon :name="flash['copy-priv-key'] ? 'check' : 'copy'" class="w-3 h-3 mr-1" />
                    {{ flash['copy-priv-key'] ? 'Copied!' : 'Copy' }}
                  </Button>
                  <Button variant="outline" size="sm" @click="downloadText(generatedPrivateKey, 'private_key.pem', 'dl-priv-key')"
                    :class="flash['dl-priv-key'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : ''">
                    <Icon :name="flash['dl-priv-key'] ? 'check' : 'download'" class="w-3 h-3 mr-1" />
                    {{ flash['dl-priv-key'] ? 'Downloaded!' : 'Download' }}
                  </Button>
                </div>
              </div>
              <Textarea v-model="generatedPrivateKey" readonly rows="6" class="font-mono text-xs bg-gray-50 dark:bg-gray-900" />
              <Button variant="outline" size="sm" class="w-full border-indigo-300 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-colors"
                :class="flash['use-priv-key'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : 'text-indigo-600'"
                @click="prefillSenderPrivateKey">
                <Icon :name="flash['use-priv-key'] ? 'check' : 'arrow-down'" class="w-3 h-3 mr-1" />
                {{ flash['use-priv-key'] ? 'Sent to Sender!' : 'Use in Sender Panel' }}
              </Button>
            </div>
          </div>
        </template>
      </CardContent>
    </Card>

    <!-- Section 2: ECDSA Digital Signatures (LEFT/RIGHT layout) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <!-- Sender Panel (Sign) -->
      <Card class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700 border-l-4 border-l-indigo-500">
        <CardHeader>
          <div class="flex items-center gap-2">
            <Icon name="signature" class="w-5 h-5 text-indigo-500" />
            <CardTitle>Sender — Sign Message (ECDSA)</CardTitle>
          </div>
          <CardDescription>Create a digital signature using your private key. This proves the message came from you.</CardDescription>
        </CardHeader>
        <CardContent class="space-y-6">
          <div class="space-y-3">
            <label class="text-base font-medium text-gray-700 dark:text-gray-300">Your Private Key</label>
            <Textarea v-model="senderPrivateKey" placeholder="Paste your EC private key (PEM) here..." rows="5" class="font-mono text-xs" @input="signError = null" />
          </div>

          <div class="space-y-3">
            <label class="text-base font-medium text-gray-700 dark:text-gray-300">Message to Sign</label>
            <Textarea v-model="senderMessage" placeholder="Type the message you want to sign..." rows="4" class="resize-none" />
            <p class="text-xs text-gray-400">{{ senderMessage.length }} characters</p>
          </div>

          <Button
            :disabled="loadingSign"
            @click="signMessage"
            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white"
          >
            <Icon v-if="loadingSign" name="loader-2" class="w-4 h-4 mr-2 animate-spin" />
            <Icon v-else name="signature" class="w-4 h-4 mr-2" />
            {{ loadingSign ? 'Signing...' : 'Sign Message' }}
          </Button>

          <div v-if="signError" class="rounded-lg border border-red-200 bg-red-50 dark:border-red-800 dark:bg-red-900/20 px-4 py-3 flex items-start gap-2">
            <Icon name="alert-circle" class="w-4 h-4 text-red-600 dark:text-red-400 mt-0.5 shrink-0" />
            <p class="text-sm text-red-700 dark:text-red-400">{{ signError }}</p>
          </div>

          <template v-if="signResult">
            <Separator />
            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <label class="text-base font-medium text-gray-700 dark:text-gray-300">
                  <Icon name="signature" class="w-3 h-3 inline mr-1 text-indigo-500" />
                  Signature (Base64)
                </label>
                <Button variant="outline" size="sm" @click="copyText(signResult.signature, 'copy-signature')"
                  :class="flash['copy-signature'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : ''">
                  <Icon :name="flash['copy-signature'] ? 'check' : 'copy'" class="w-3 h-3 mr-1" />
                  {{ flash['copy-signature'] ? 'Copied!' : 'Copy' }}
                </Button>
              </div>
              <Textarea :model-value="signResult.signature" readonly rows="4" class="font-mono text-xs bg-indigo-50 dark:bg-indigo-900/20 border-indigo-200 dark:border-indigo-800" />
            </div>

            <Button @click="sendToReceiver" class="w-full text-white transition-colors"
              :class="flash['send-to-receiver'] ? 'bg-green-400 hover:bg-green-400' : 'bg-green-600 hover:bg-green-700'">
              <Icon :name="flash['send-to-receiver'] ? 'check' : 'send'" class="w-4 h-4 mr-2" />
              {{ flash['send-to-receiver'] ? 'Sent to Receiver!' : 'Send to Receiver' }}
            </Button>
          </template>
        </CardContent>
      </Card>

      <!-- Receiver Panel (Verify) -->
      <Card class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700 border-l-4 border-l-cyan-500">
        <CardHeader>
          <div class="flex items-center gap-2">
            <Icon name="check-circle" class="w-5 h-5 text-cyan-500" />
            <CardTitle>Receiver — Verify Signature</CardTitle>
          </div>
          <CardDescription>Verify that a message signature is authentic using the sender's public key.</CardDescription>
        </CardHeader>
        <CardContent class="space-y-6">
          <div class="space-y-3">
            <label class="text-base font-medium text-gray-700 dark:text-gray-300">Sender's Public Key</label>
            <Textarea v-model="receiverPublicKey" placeholder="Paste the sender's EC public key (PEM) here..." rows="5" class="font-mono text-xs" @input="verifyError = null" />
          </div>

          <div class="space-y-3">
            <label class="text-base font-medium text-gray-700 dark:text-gray-300">Message</label>
            <Textarea v-model="receiverMessage" placeholder="The message that was signed..." rows="3" class="resize-none" />
          </div>

          <div class="space-y-3">
            <label class="text-base font-medium text-gray-700 dark:text-gray-300">Signature (Base64)</label>
            <Textarea v-model="receiverSignature" placeholder="Paste the signature here..." rows="3" class="font-mono text-xs" @input="verifyError = null" />
          </div>

          <Button
            :disabled="loadingVerify"
            @click="verifySignature"
            class="w-full bg-cyan-600 hover:bg-cyan-700 text-white"
          >
            <Icon v-if="loadingVerify" name="loader-2" class="w-4 h-4 mr-2 animate-spin" />
            <Icon v-else name="check-circle" class="w-4 h-4 mr-2" />
            {{ loadingVerify ? 'Verifying...' : 'Verify Signature' }}
          </Button>

          <div v-if="verifyError" class="rounded-lg border border-red-200 bg-red-50 dark:border-red-800 dark:bg-red-900/20 px-4 py-3 flex items-start gap-2">
            <Icon name="alert-circle" class="w-4 h-4 text-red-600 dark:text-red-400 mt-0.5 shrink-0" />
            <p class="text-sm text-red-700 dark:text-red-400">{{ verifyError }}</p>
          </div>

          <template v-if="verifyResult !== null">
            <Separator />
            <div
              role="status"
              aria-live="polite"
              :class="[
                'rounded-lg border-2 p-4 text-center',
                verifyResult.valid
                  ? 'border-green-400 bg-green-50 dark:bg-green-900/20'
                  : 'border-red-400 bg-red-50 dark:bg-red-900/20',
              ]"
            >
              <div :class="['text-2xl font-bold', verifyResult.valid ? 'text-green-600' : 'text-red-600']">
                {{ verifyResult.valid ? '✓ VALID SIGNATURE' : '✗ INVALID SIGNATURE' }}
              </div>
              <p :class="['text-sm mt-1', verifyResult.valid ? 'text-green-700 dark:text-green-400' : 'text-red-700 dark:text-red-400']">
                {{ verifyResult.valid
                  ? 'This signature is authentic. The message came from the private key holder.'
                  : 'Signature verification failed. The message may have been tampered with or the wrong key was used.' }}
              </p>
            </div>
          </template>
        </CardContent>
      </Card>
    </div>

    <!-- Section 2.5: Step-by-Step Visualization -->
    <template v-if="signResult || verifyResult !== null">
      <Card class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700">
        <CardHeader>
          <div class="flex items-center gap-2">
            <Icon name="git-branch" class="w-5 h-5 text-indigo-500" />
            <CardTitle>Step-by-Step Visualization</CardTitle>
          </div>
          <CardDescription>Follow the full ECDSA cryptographic flow from message to signature and verification.</CardDescription>
        </CardHeader>
        <CardContent>
          <div class="flex flex-col lg:flex-row gap-6">

            <!-- Signer Steps -->
            <div class="flex-1 space-y-3">
              <h3 class="text-sm font-semibold text-indigo-600 dark:text-indigo-400 uppercase tracking-wider flex items-center gap-2">
                <Icon name="signature" class="w-4 h-4" />Sender (Signing)
              </h3>
              <template v-if="signResult">
                <div v-for="step in signResult.steps" :key="step.number" class="relative pl-8">
                  <div class="absolute left-0 top-1 w-6 h-6 rounded-full bg-indigo-100 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 text-xs font-bold flex items-center justify-center border border-indigo-300 dark:border-indigo-700">
                    {{ step.number }}
                  </div>
                  <div v-if="step.number < signResult.steps.length" class="absolute left-[11px] top-7 w-px h-6 bg-indigo-200 dark:bg-indigo-800"></div>
                  <div class="rounded-lg border border-indigo-100 dark:border-indigo-900/50 bg-indigo-50/50 dark:bg-indigo-900/10 p-4 space-y-2">
                    <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">{{ step.title }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ step.description }}</p>
                    <div v-if="step.input" class="space-y-1">
                      <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Input:</span>
                      <code class="block text-xs bg-white dark:bg-gray-900 rounded px-2 py-1 border border-gray-200 dark:border-gray-700 truncate font-mono">{{ step.input }}</code>
                    </div>
                    <div class="space-y-1">
                      <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Output:</span>
                      <code class="block text-xs bg-white dark:bg-gray-900 rounded px-2 py-1 border border-gray-200 dark:border-gray-700 font-mono text-indigo-700 dark:text-indigo-300 truncate">{{ step.output }}</code>
                    </div>
                  </div>
                </div>
              </template>
              <div v-else class="text-sm text-gray-400 italic">Sign a message to see the steps.</div>
            </div>

            <!-- Transmission arrow -->
            <div class="flex items-center justify-center lg:flex-col gap-2 my-2 lg:my-0">
              <div class="hidden lg:block w-px flex-1 bg-gradient-to-b from-indigo-300 to-cyan-300 dark:from-indigo-700 dark:to-cyan-700"></div>
              <div class="rounded-full bg-gradient-to-r from-indigo-500 to-cyan-500 text-white text-xs font-bold px-3 py-2 text-center whitespace-nowrap shadow-md">
                📡 Transmit<br class="hidden lg:block">Signature
              </div>
              <div class="hidden lg:block w-px flex-1 bg-gradient-to-b from-indigo-300 to-cyan-300 dark:from-indigo-700 dark:to-cyan-700"></div>
            </div>

            <!-- Verifier Steps -->
            <div class="flex-1 space-y-3">
              <h3 class="text-sm font-semibold text-cyan-600 dark:text-cyan-400 uppercase tracking-wider flex items-center gap-2">
                <Icon name="check-circle" class="w-4 h-4" />Receiver (Verifying)
              </h3>
              <template v-if="verifyResult !== null">
                <div v-for="step in verifyResult.steps" :key="step.number" class="relative pl-8">
                  <div
                    :class="[
                      'absolute left-0 top-1 w-6 h-6 rounded-full text-xs font-bold flex items-center justify-center border',
                      verifyResult.valid && step.number === verifyResult.steps.length
                        ? 'bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 border-green-300 dark:border-green-700'
                        : 'bg-cyan-100 dark:bg-cyan-900/40 text-cyan-600 dark:text-cyan-400 border-cyan-300 dark:border-cyan-700',
                    ]"
                  >
                    {{ step.number }}
                  </div>
                  <div v-if="step.number < verifyResult.steps.length" class="absolute left-[11px] top-7 w-px h-6 bg-cyan-200 dark:bg-cyan-800"></div>
                  <div
                    :class="[
                      'rounded-lg border p-4 space-y-2',
                      verifyResult.valid && step.number === verifyResult.steps.length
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
                          verifyResult.valid && step.number === verifyResult.steps.length
                            ? 'bg-green-50 dark:bg-green-900/20 border-green-200 dark:border-green-800 text-green-700 dark:text-green-300'
                            : 'bg-white dark:bg-gray-900 border-gray-200 dark:border-gray-700 text-cyan-700 dark:text-cyan-300 truncate',
                        ]"
                      >{{ step.output }}</code>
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

    <!-- Section 3: ECDH Key Exchange Simulation -->
    <Card class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700">
      <CardHeader>
        <div class="flex items-center gap-2">
          <Icon name="lock" class="w-5 h-5 text-purple-500" />
          <CardTitle>ECDH Key Exchange Simulation</CardTitle>
        </div>
        <CardDescription>
          Simulate the Diffie-Hellman key exchange using elliptic curves. Watch Alice and Bob derive the same shared secret!
        </CardDescription>
      </CardHeader>
      <CardContent class="space-y-6">
        <!-- Alice Panel -->
        <div class="rounded-xl border-2 border-purple-200 dark:border-purple-800 bg-purple-50/50 dark:bg-purple-900/10 p-6">
          <div class="flex items-center justify-between mb-5">
            <h3 class="text-lg font-semibold text-purple-700 dark:text-purple-300 flex items-center gap-2">
              <Icon name="user" class="w-5 h-5" />
              Alice's Side
            </h3>
            <Button variant="outline" size="sm" @click="generateAliceKeyPair" class="border-purple-300 text-purple-600 hover:bg-purple-50 dark:hover:bg-purple-900/20">
              <Icon name="refresh-cw" class="w-3 h-3 mr-1" />
              Generate Alice's Keys
            </Button>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-3">
              <label class="text-base font-medium text-gray-700 dark:text-gray-300">Alice's Private Key</label>
              <Textarea v-model="alicePrivateKey" placeholder="Alice's private key (PEM)" rows="4" class="font-mono text-xs" />
            </div>
            <div class="space-y-3">
              <label class="text-base font-medium text-gray-700 dark:text-gray-300">Alice's Public Key</label>
              <Textarea v-model="alicePublicKey" readonly rows="4" class="font-mono text-xs bg-gray-100 dark:bg-gray-800" />
              <div class="flex gap-2">
                <Button variant="outline" size="sm" @click="copyText(alicePublicKey, 'copy-alice-pub')"
                  :class="flash['copy-alice-pub'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : ''">
                  <Icon :name="flash['copy-alice-pub'] ? 'check' : 'copy'" class="w-3 h-3 mr-1" />
                  {{ flash['copy-alice-pub'] ? 'Copied!' : 'Copy' }}
                </Button>
                <Button variant="outline" size="sm" @click="sendAlicePubKeyToBob"
                  :class="flash['send-alice-to-bob'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : 'border-purple-300 text-purple-600 hover:bg-purple-50 dark:hover:bg-purple-900/20'">
                  <Icon :name="flash['send-alice-to-bob'] ? 'check' : 'send'" class="w-3 h-3 mr-1" />
                  {{ flash['send-alice-to-bob'] ? 'Sent!' : 'Send to Bob' }}
                </Button>
              </div>
            </div>
          </div>
          <div class="mt-6 space-y-3">
            <label class="text-base font-medium text-gray-700 dark:text-gray-300">Bob's Public Key (received over public channel)</label>
            <Textarea v-model="bobPublicKey" placeholder="Paste Bob's public key here..." rows="3" class="font-mono text-xs" />
          </div>
          <Button
            :disabled="loadingSecret"
            @click="computeAliceSecret"
            class="mt-3 w-full bg-purple-600 hover:bg-purple-700 text-white"
          >
            <Icon v-if="loadingSecret" name="loader-2" class="w-4 h-4 mr-2 animate-spin" />
            <Icon v-else name="lock" class="w-4 h-4 mr-2" />
            {{ loadingSecret ? 'Computing...' : 'Compute Shared Secret' }}
          </Button>
          <div v-if="aliceSharedSecret" class="mt-4 space-y-2">
            <label class="text-sm font-medium text-purple-700 dark:text-purple-300">Alice's Shared Secret</label>
            <Textarea :model-value="aliceSharedSecret" readonly rows="3" class="font-mono text-xs bg-purple-100 dark:bg-purple-900/30 border-purple-300 dark:border-purple-700" />
          </div>
        </div>

        <!-- Visual Arrow -->
        <div class="flex items-center justify-center gap-2">
          <div class="h-px flex-1 bg-gradient-to-r from-purple-300 to-blue-300 dark:from-purple-700 dark:to-blue-700"></div>
          <div class="rounded-full bg-gradient-to-r from-purple-500 to-blue-500 text-white text-xs font-bold px-3 py-2 text-center whitespace-nowrap shadow-md">
            🔄 Exchange Public Keys
          </div>
          <div class="h-px flex-1 bg-gradient-to-r from-purple-300 to-blue-300 dark:from-purple-700 dark:to-blue-700"></div>
        </div>

        <!-- Bob Panel -->
        <div class="rounded-xl border-2 border-blue-200 dark:border-blue-800 bg-blue-50/50 dark:bg-blue-900/10 p-6">
          <div class="flex items-center justify-between mb-5">
            <h3 class="text-lg font-semibold text-blue-700 dark:text-blue-300 flex items-center gap-2">
              <Icon name="user" class="w-5 h-5" />
              Bob's Side
            </h3>
            <Button variant="outline" size="sm" @click="generateBobKeyPair" class="border-blue-300 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/20">
              <Icon name="refresh-cw" class="w-3 h-3 mr-1" />
              Generate Bob's Keys
            </Button>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-3">
              <label class="text-base font-medium text-gray-700 dark:text-gray-300">Bob's Private Key</label>
              <Textarea v-model="bobPrivateKey" placeholder="Bob's private key (PEM)" rows="4" class="font-mono text-xs" />
            </div>
            <div class="space-y-3">
              <label class="text-base font-medium text-gray-700 dark:text-gray-300">Bob's Public Key</label>
              <Textarea v-model="bobPublicKeyDisplay" readonly rows="4" class="font-mono text-xs bg-gray-100 dark:bg-gray-800" />
              <div class="flex gap-2">
                <Button variant="outline" size="sm" @click="copyText(bobPublicKeyDisplay, 'copy-bob-pub')"
                  :class="flash['copy-bob-pub'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : ''">
                  <Icon :name="flash['copy-bob-pub'] ? 'check' : 'copy'" class="w-3 h-3 mr-1" />
                  {{ flash['copy-bob-pub'] ? 'Copied!' : 'Copy' }}
                </Button>
                <Button variant="outline" size="sm" @click="sendBobPubKeyToAlice"
                  :class="flash['send-bob-to-alice'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : 'border-blue-300 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/20'">
                  <Icon :name="flash['send-bob-to-alice'] ? 'check' : 'send'" class="w-3 h-3 mr-1" />
                  {{ flash['send-bob-to-alice'] ? 'Sent!' : 'Send to Alice' }}
                </Button>
              </div>
            </div>
          </div>
          <div class="mt-6 space-y-3">
            <label class="text-base font-medium text-gray-700 dark:text-gray-300">Alice's Public Key (received over public channel)</label>
            <Textarea v-model="alicePublicKeyInput" placeholder="Paste Alice's public key here..." rows="3" class="font-mono text-xs" />
          </div>
          <Button
            :disabled="loadingSecret"
            @click="computeBobSecret"
            class="mt-3 w-full bg-blue-600 hover:bg-blue-700 text-white"
          >
            <Icon v-if="loadingSecret" name="loader-2" class="w-4 h-4 mr-2 animate-spin" />
            <Icon v-else name="lock" class="w-4 h-4 mr-2" />
            {{ loadingSecret ? 'Computing...' : 'Compute Shared Secret' }}
          </Button>
          <div v-if="bobSharedSecret" class="mt-4 space-y-2">
            <label class="text-sm font-medium text-blue-700 dark:text-blue-300">Bob's Shared Secret</label>
            <Textarea :model-value="bobSharedSecret" readonly rows="3" class="font-mono text-xs bg-blue-100 dark:bg-blue-900/30 border-blue-300 dark:border-blue-700" />
          </div>
        </div>

        <!-- Comparison -->
        <div v-if="aliceSharedSecret && bobSharedSecret" class="rounded-xl border-2 p-6 bg-gradient-to-r from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 border-green-300 dark:border-green-700">
          <div class="flex items-center gap-3">
            <Icon name="check-circle" class="w-8 h-8 text-green-600 dark:text-green-400" />
            <div class="flex-1">
              <h4 class="text-lg font-bold text-green-700 dark:text-green-300">✓ Shared Secrets Match!</h4>
              <p class="text-sm text-green-600 dark:text-green-400 mt-1">
                Alice and Bob have successfully derived the same shared secret without ever transmitting it!
                This secret can now be used as a symmetric key for AES encryption.
              </p>
            </div>
          </div>
          <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="text-xs font-mono bg-white dark:bg-gray-900 p-3 rounded border border-green-200 dark:border-green-800">
              <strong>Alice's Secret:</strong><br />
              {{ truncateString(aliceSharedSecret, 60) }}
            </div>
            <div class="text-xs font-mono bg-white dark:bg-gray-900 p-3 rounded border border-green-200 dark:border-green-800">
              <strong>Bob's Secret:</strong><br />
              {{ truncateString(bobSharedSecret, 60) }}
            </div>
          </div>
        </div>
      </CardContent>
    </Card>

    <!-- Section 4: Visualization & Educational Panel -->
    <Card class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700">
      <CardHeader>
        <div class="flex items-center gap-2">
          <Icon name="git-branch" class="w-5 h-5 text-indigo-500" />
          <CardTitle>How ECC Works - Step by Step</CardTitle>
        </div>
        <CardDescription>Understand the mathematics and flow behind elliptic curve cryptography.</CardDescription>
      </CardHeader>
      <CardContent class="space-y-6">
        <!-- ECC Key Generation Flow -->
        <div class="border-l-4 border-indigo-300 dark:border-indigo-700 pl-4 space-y-3">
          <h3 class="text-lg font-semibold text-indigo-700 dark:text-indigo-300">Key Generation (ECDSA & ECDH)</h3>
          <div class="space-y-3">
            <div class="flex items-start gap-3">
              <div class="w-6 h-6 rounded-full bg-indigo-100 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 text-xs font-bold flex items-center justify-center flex-shrink-0">1</div>
              <div>
                <p class="text-sm font-medium text-gray-800 dark:text-gray-200">Choose Elliptic Curve</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">Select a standard curve (prime256v1, secp256k1, or secp384r1) with well-defined parameters.</p>
              </div>
            </div>
            <div class="flex items-start gap-3">
              <div class="w-6 h-6 rounded-full bg-indigo-100 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 text-xs font-bold flex items-center justify-center flex-shrink-0">2</div>
              <div>
                <p class="text-sm font-medium text-gray-800 dark:text-gray-200">Generate Random Private Key</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">Pick a large random number d within the curve's valid range [1, n-1].</p>
              </div>
            </div>
            <div class="flex items-start gap-3">
              <div class="w-6 h-6 rounded-full bg-indigo-100 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 text-xs font-bold flex items-center justify-center flex-shrink-0">3</div>
              <div>
                <p class="text-sm font-medium text-gray-800 dark:text-gray-200">Compute Public Key</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">Calculate public key Q = d × G, where G is the curve's generator point.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- ECDSA Signature Flow -->
        <div class="border-l-4 border-purple-300 dark:border-purple-700 pl-4 space-y-3">
          <h3 class="text-lg font-semibold text-purple-700 dark:text-purple-300">ECDSA Digital Signature</h3>
          <div class="space-y-3">
            <div class="flex items-start gap-3">
              <div class="w-6 h-6 rounded-full bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 text-xs font-bold flex items-center justify-center flex-shrink-0">1</div>
              <div>
                <p class="text-sm font-medium text-gray-800 dark:text-gray-200">Hash the Message</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">Use SHA-256 to create a fixed-size digest of the message.</p>
              </div>
            </div>
            <div class="flex items-start gap-3">
              <div class="w-6 h-6 rounded-full bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 text-xs font-bold flex items-center justify-center flex-shrink-0">2</div>
              <div>
                <p class="text-sm font-medium text-gray-800 dark:text-gray-200">Sign with Private Key</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">Use ECDSA algorithm to create signature (r, s) using private key and random nonce.</p>
              </div>
            </div>
            <div class="flex items-start gap-3">
              <div class="w-6 h-6 rounded-full bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 text-xs font-bold flex items-center justify-center flex-shrink-0">3</div>
              <div>
                <p class="text-sm font-medium text-gray-800 dark:text-gray-200">Verify with Public Key</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">Anyone can verify the signature using the public key without learning the private key.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- ECDH Key Exchange Flow -->
        <div class="border-l-4 border-blue-300 dark:border-blue-700 pl-4 space-y-3">
          <h3 class="text-lg font-semibold text-blue-700 dark:text-blue-300">ECDH Key Exchange</h3>
          <div class="space-y-3">
            <div class="flex items-start gap-3">
              <div class="w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 text-xs font-bold flex items-center justify-center flex-shrink-0">1</div>
              <div>
                <p class="text-sm font-medium text-gray-800 dark:text-gray-200">Exchange Public Keys</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">Alice and Bob exchange public keys over public channel (safe - can't derive private key).</p>
              </div>
            </div>
            <div class="flex items-start gap-3">
              <div class="w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 text-xs font-bold flex items-center justify-center flex-shrink-0">2</div>
              <div>
                <p class="text-sm font-medium text-gray-800 dark:text-gray-200">Compute Shared Secret</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">Alice: S = d_A × Q_B | Bob: S = d_B × Q_A (both get same result!)</p>
              </div>
            </div>
            <div class="flex items-start gap-3">
              <div class="w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 text-xs font-bold flex items-center justify-center flex-shrink-0">3</div>
              <div>
                <p class="text-sm font-medium text-gray-800 dark:text-gray-200">Use as Symmetric Key</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">The shared secret becomes a symmetric key for fast encryption (e.g., AES).</p>
              </div>
            </div>
          </div>
        </div>
      </CardContent>
    </Card>

    <!-- Educational Comparison Panel -->
    <Card class="rounded-2xl bg-gradient-to-br from-amber-50 to-orange-50 dark:from-amber-950/30 dark:to-orange-950/30 border-amber-200 dark:border-amber-800">
      <CardHeader>
        <div class="flex items-center gap-2">
          <Icon name="trending-up" class="w-5 h-5 text-amber-600 dark:text-amber-400" />
          <CardTitle>ECC vs RSA: Why ECC is Better</CardTitle>
        </div>
      </CardHeader>
      <CardContent>
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead>
              <tr class="border-b border-amber-300 dark:border-amber-700">
                <th class="text-left py-4 px-5 font-semibold text-amber-800 dark:text-amber-300">Property</th>
                <th class="text-left py-4 px-5 font-semibold text-indigo-600 dark:text-indigo-400">ECC</th>
                <th class="text-left py-4 px-5 font-semibold text-gray-600 dark:text-gray-400">RSA</th>
              </tr>
            </thead>
            <tbody>
              <tr class="border-b border-amber-200 dark:border-amber-800">
                <td class="py-4 px-5 font-medium">256-bit security level</td>
                <td class="py-4 px-5 text-indigo-600 dark:text-indigo-400">256-bit key</td>
                <td class="py-4 px-5">3072-bit key</td>
              </tr>
              <tr class="border-b border-amber-200 dark:border-amber-800">
                <td class="py-4 px-5 font-medium">Key size comparison</td>
                <td class="py-4 px-5 text-indigo-600 dark:text-indigo-400">~10x smaller</td>
                <td class="py-4 px-5">Much larger</td>
              </tr>
              <tr class="border-b border-amber-200 dark:border-amber-800">
                <td class="py-4 px-5 font-medium">Computation speed</td>
                <td class="py-4 px-5 text-indigo-600 dark:text-indigo-400">Faster</td>
                <td class="py-4 px-5">Slower</td>
              </tr>
              <tr class="border-b border-amber-200 dark:border-amber-800">
                <td class="py-4 px-5 font-medium">Power consumption</td>
                <td class="py-4 px-5 text-indigo-600 dark:text-indigo-400">Lower (mobile-friendly)</td>
                <td class="py-4 px-5">Higher</td>
              </tr>
              <tr>
                <td class="py-4 px-5 font-medium">Use cases</td>
                <td class="py-4 px-5 text-indigo-600 dark:text-indigo-400">TLS 1.3, Bitcoin, Ethereum, mobile apps</td>
                <td class="py-4 px-5">Legacy systems, certificates</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="mt-4 space-y-2 text-sm text-amber-800 dark:text-amber-300">
          <p><strong>🔒 Real-world examples:</strong></p>
          <ul class="list-disc list-inside space-y-1 ml-4">
            <li><strong>Bitcoin & Ethereum</strong> use secp256k1 curve for wallet addresses and transactions</li>
            <li><strong>TLS 1.3</strong> prefers ECC for faster handshakes and lower latency</li>
            <li><strong>Apple iMessage</strong> uses ECC for end-to-end encryption</li>
            <li><strong>WhatsApp</strong> uses Curve25519 (similar to ECC) for Signal Protocol</li>
          </ul>
        </div>
      </CardContent>
    </Card>

    <!-- Global error / success toasts -->
    <Transition name="slide-down">
      <div v-if="error" class="rounded-lg border border-red-200 bg-red-50 dark:bg-red-900/20 dark:border-red-800 p-4">
        <div class="flex items-start gap-3">
          <Icon name="alert-circle" class="w-5 h-5 text-red-600 dark:text-red-400 mt-0.5" />
          <div class="flex-1">
            <p class="text-sm text-red-700 dark:text-red-400">{{ error }}</p>
          </div>
          <Button variant="ghost" size="sm" class="h-8 w-8 p-0 text-red-600" aria-label="Dismiss error" @click="error = null">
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
          <Button variant="ghost" size="sm" class="h-8 w-8 p-0 text-green-600" aria-label="Dismiss message" @click="successMsg = null">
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

type Step = { number: number; title: string; description: string; input?: string; output: string };

// Curve options
interface CurveOption {
  value: string;
  label: string;
  desc: string;
}

const curveOptions: CurveOption[] = [
  { value: 'prime256v1', label: 'Prime256v1', desc: 'NIST P-256 (Recommended)' },
  { value: 'secp256k1', label: 'secp256k1', desc: 'Bitcoin & Ethereum' },
  { value: 'secp384r1', label: 'secp384r1', desc: 'NIST P-384 (Higher security)' },
];

const selectedCurve = ref<string>('prime256v1');

// Key generation
const loadingKeys = ref(false);
const generatedPublicKey = ref('');
const generatedPrivateKey = ref('');

// ECDSA - Sender (Sign)
const senderPrivateKey = ref('');
const senderMessage = ref('');
const loadingSign = ref(false);
const signError = ref<string | null>(null);
const signResult = ref<null | {
  signature: string;
  signature_hex: string;
  message_hash: string;
  curve: string;
  steps: Step[];
}>(null);

// ECDSA - Receiver (Verify)
const receiverPublicKey = ref('');
const receiverMessage = ref('');
const receiverSignature = ref('');
const loadingVerify = ref(false);
const verifyError = ref<string | null>(null);
const verifyResult = ref<null | {
  valid: boolean;
  message_hash: string;
  curve: string;
  steps: Step[];
}>(null);

// ECDH - Alice
const alicePrivateKey = ref('');
const alicePublicKey = ref('');
const alicePublicKeyInput = ref('');
const aliceSharedSecret = ref('');

// ECDH - Bob
const bobPrivateKey = ref('');
const bobPublicKeyDisplay = ref('');
const bobPublicKey = ref('');
const bobSharedSecret = ref('');

const loadingSecret = ref(false);

// Notifications
const error = ref<string | null>(null);
const successMsg = ref<string | null>(null);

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

// ─── Helpers ─────────────────────────────────────────────────────────────────

const showError = (msg: string) => {
  error.value = msg;
  setTimeout(() => { error.value = null; }, 10000);
};

const showSuccess = (msg: string) => {
  successMsg.value = msg;
  setTimeout(() => { successMsg.value = null; }, 5000);
};

const isPem = (key: string) => /^-----BEGIN[\w\s]+----- *\r?\n/.test(key.trim());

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
    try { document.execCommand('copy'); flashButton(key); }
    catch { showError('Clipboard copy failed.'); }
    finally { document.body.removeChild(ta); }
  }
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

const truncateString = (str: string, length: number) => {
  return str.length > length ? str.substring(0, length) + '...' : str;
};

// ─── Key Generation ───────────────────────────────────────────────────────────

const generateKeys = async () => {
  loadingKeys.value = true;
  error.value = null;
  try {
    const res = await post('tools.ecc.generate-keys', { curve: selectedCurve.value });
    const data = await res.json();
    if (!res.ok || !data.success) throw new Error(data.message || 'Key generation failed.');

    generatedPublicKey.value = data.data.public_key;
    generatedPrivateKey.value = data.data.private_key;

    // Pre-fill ECDSA sender with fresh private key
    senderPrivateKey.value = data.data.private_key;
    receiverPublicKey.value = data.data.public_key;

    showSuccess(`ECC (${data.data.curve_name}) key pair generated successfully!`);
  } catch (e) {
    showError(e instanceof Error ? e.message : 'Key generation failed.');
  } finally {
    loadingKeys.value = false;
  }
};

const prefillReceiverPublicKey = () => {
  receiverPublicKey.value = generatedPublicKey.value;
  flashButton('use-pub-key');
};

const prefillSenderPrivateKey = () => {
  senderPrivateKey.value = generatedPrivateKey.value;
  flashButton('use-priv-key');
};

// ─── ECDSA Signing ────────────────────────────────────────────────────────────

const signMessage = async () => {
  signError.value = null;
  if (!senderMessage.value.trim()) { signError.value = 'Please enter a message to sign.'; return; }
  if (!senderPrivateKey.value.trim()) { signError.value = "Please paste the sender's private key."; return; }
  if (!isPem(senderPrivateKey.value)) { signError.value = 'Invalid private key format. Ensure it is a valid PEM-encoded EC private key.'; return; }

  loadingSign.value = true;
  error.value = null;
  signResult.value = null;
  try {
    const res = await post('tools.ecc.sign', {
      message: senderMessage.value,
      private_key: senderPrivateKey.value,
      curve: selectedCurve.value,
    });
    const data = await res.json();
    if (!res.ok || !data.success) { signError.value = data.message || 'Signing failed.'; return; }
    signResult.value = data.data;
  } catch (e) {
    signError.value = e instanceof Error ? e.message : 'Signing failed.';
  } finally {
    loadingSign.value = false;
  }
};

const sendToReceiver = () => {
  if (!signResult.value) return;
  receiverMessage.value = senderMessage.value;
  receiverSignature.value = signResult.value.signature;
  flashButton('send-to-receiver');
};

// ─── ECDSA Verification ───────────────────────────────────────────────────────

const verifySignature = async () => {
  verifyError.value = null;
  if (!receiverMessage.value.trim()) { verifyError.value = 'Please enter the message to verify.'; return; }
  if (!receiverSignature.value.trim()) { verifyError.value = 'Please paste the signature to verify.'; return; }
  if (!receiverPublicKey.value.trim()) { verifyError.value = "Please paste the sender's public key."; return; }
  if (!isPem(receiverPublicKey.value)) { verifyError.value = 'Invalid public key format. Ensure it is a valid PEM-encoded EC public key.'; return; }

  loadingVerify.value = true;
  error.value = null;
  verifyResult.value = null;
  try {
    const res = await post('tools.ecc.verify', {
      message: receiverMessage.value,
      signature: receiverSignature.value,
      public_key: receiverPublicKey.value,
      curve: selectedCurve.value,
    });
    const data = await res.json();
    if (!res.ok || !data.success) {
      verifyResult.value = { valid: false, message_hash: '', curve: selectedCurve.value, steps: [] };
      verifyError.value = data.message || 'Verification failed.';
      return;
    }
    verifyResult.value = data.data;
  } catch (e) {
    verifyResult.value = { valid: false, message_hash: '', curve: selectedCurve.value, steps: [] };
    verifyError.value = e instanceof Error ? e.message : 'Verification failed.';
  } finally {
    loadingVerify.value = false;
  }
};

// ─── ECDH Shared Secret Computation ───────────────────────────────────────────

// Generate Alice's key pair
const generateAliceKeyPair = async () => {
  try {
    const res = await post('tools.ecc.generate-keys', { curve: selectedCurve.value });
    const data = await res.json();
    if (res.ok && data.success) {
      alicePrivateKey.value = data.data.private_key;
      alicePublicKey.value = data.data.public_key;
      aliceSharedSecret.value = '';
    }
  } catch (e) {
    showError('Failed to generate Alice\'s keys.');
  }
};

// Generate Bob's key pair
const generateBobKeyPair = async () => {
  try {
    const res = await post('tools.ecc.generate-keys', { curve: selectedCurve.value });
    const data = await res.json();
    if (res.ok && data.success) {
      bobPrivateKey.value = data.data.private_key;
      bobPublicKeyDisplay.value = data.data.public_key;
      bobSharedSecret.value = '';
    }
  } catch (e) {
    showError('Failed to generate Bob\'s keys.');
  }
};

const sendAlicePubKeyToBob = () => {
  alicePublicKeyInput.value = alicePublicKey.value;
  flashButton('send-alice-to-bob');
};

const sendBobPubKeyToAlice = () => {
  bobPublicKey.value = bobPublicKeyDisplay.value;
  flashButton('send-bob-to-alice');
};

const computeAliceSecret = async () => {
  if (!alicePrivateKey.value || !bobPublicKey.value) {
    showError('Please generate keys and provide Bob\'s public key.');
    return;
  }
  loadingSecret.value = true;
  try {
    const res = await post('tools.ecc.shared-secret', {
      private_key: alicePrivateKey.value,
      other_public_key: bobPublicKey.value,
      curve: selectedCurve.value,
    });
    const data = await res.json();
    if (res.ok && data.success) {
      aliceSharedSecret.value = data.data.shared_secret;
    }
  } catch (e) {
    showError('Failed to compute shared secret.');
  } finally {
    loadingSecret.value = false;
  }
};

const computeBobSecret = async () => {
  if (!bobPrivateKey.value && !bobPublicKey.value) {
    showError('Please generate Bob\'s key pair first.');
    return;
  }
  if (!bobPrivateKey.value || !alicePublicKey.value) {
    showError('Please provide Alice\'s public key.');
    return;
  }
  loadingSecret.value = true;
  try {
    const res = await post('tools.ecc.shared-secret', {
      private_key: bobPrivateKey.value,
      other_public_key: alicePublicKey.value,
      curve: selectedCurve.value,
    });
    const data = await res.json();
    if (res.ok && data.success) {
      bobSharedSecret.value = data.data.shared_secret;
    }
  } catch (e) {
    showError('Failed to compute shared secret.');
  } finally {
    loadingSecret.value = false;
  }
};

// Auto-generate initial key pairs
generateAliceKeyPair();
generateBobKeyPair();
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
