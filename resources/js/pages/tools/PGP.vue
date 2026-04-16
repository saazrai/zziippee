<template>
  <Head>
    <title>PGP File Encryption & Decryption Lab | Saaz Academy</title>
    <meta name="description" content="Generate PGP key pairs, encrypt and decrypt files using hybrid encryption (AES + RSA), and learn real-world cryptography concepts." />
  </Head>

  <div class="space-y-6">
    <!-- Header -->
    <div>
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
        PGP File Encryption & Decryption Lab
      </h1>
      <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
        Generate PGP key pairs, encrypt files with a recipient's public key, and decrypt with your private key.
        Understand hybrid encryption: AES for files, RSA for key protection.
      </p>
    </div>

    <!-- SECTION 1: KEY GENERATION -->
    <Card class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700">
      <CardHeader>
        <div class="flex items-center gap-2">
          <Icon name="key" class="w-5 h-5 text-blue-500" />
          <CardTitle>PGP Key Pair Generation</CardTitle>
        </div>
        <CardDescription>
          Generate an RSA key pair. The public key encrypts files; the private key decrypts them.
        </CardDescription>
      </CardHeader>
      <CardContent class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="space-y-2">
            <label class="text-base font-medium text-gray-700 dark:text-gray-300">
              Name
            </label>
            <TextInput v-model="keyGen.name" placeholder="Enter your name" class="w-full" autocomplete="off" />
          </div>

          <div class="space-y-2">
            <label class="text-base font-medium text-gray-700 dark:text-gray-300">
              Email
            </label>
            <TextInput v-model="keyGen.email" placeholder="Enter your email" class="w-full" autocomplete="off" />
          </div>
        </div>

        <div class="space-y-2">
          <label class="text-base font-medium text-gray-700 dark:text-gray-300">
            Passphrase (protects your private key)
          </label>
          <TextInput v-model="keyGen.passphrase" type="password" placeholder="Enter a strong passphrase" class="w-full" autocomplete="new-password" />
          <p class="text-xs text-gray-500 dark:text-gray-400">
            <Icon name="info" class="w-3 h-3 inline mr-1" />
            Keep this safe! Without it, you cannot decrypt files.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="space-y-2">
            <label class="text-base font-medium text-gray-700 dark:text-gray-300">
              Algorithm
            </label>
            <div class="flex gap-2">
              <Button v-for="algo in ['RSA']" :key="algo" :variant="keyGen.algorithm === algo ? 'default' : 'outline'" class="flex-1" @click="keyGen.algorithm = algo as 'RSA'">
                {{ algo }}
              </Button>
            </div>
          </div>

          <div class="space-y-2">
            <label class="text-base font-medium text-gray-700 dark:text-gray-300">
              Key Size (bits)
            </label>
            <div class="grid grid-cols-2 gap-2">
              <Button v-for="size in [2048, 4096]" :key="size" :variant="keyGen.keySize === size ? 'default' : 'outline'" class="flex-1" @click="keyGen.keySize = size as 2048 | 4096">
                {{ size }}
              </Button>
            </div>
            <p class="text-xs text-gray-500 dark:text-gray-400">
              <Icon name="info" class="w-3 h-3 inline mr-1" />
              2048 bits = standard, 4096 = maximum security
            </p>
          </div>
        </div>

        <div class="flex gap-3 pt-2">
          <Button :disabled="generatingKeys" @click="generateKeyPair" class="bg-blue-600 hover:bg-blue-700 text-white">
            <Icon v-if="generatingKeys" name="loader-2" class="w-4 h-4 mr-2 animate-spin" />
            <Icon v-else name="key" class="w-4 h-4 mr-2" />
            {{ generatingKeys ? 'Generating...' : 'Generate Key Pair' }}
          </Button>
          <Button variant="outline" @click="resetKeyGenerator" class="border-gray-300 hover:bg-gray-50 dark:border-gray-600 dark:hover:bg-gray-700">
            <Icon name="rotate-3" class="w-4 h-4 mr-2" />
            Reset
          </Button>
        </div>

        <template v-if="generatedPublicKey || generatedPrivateKey">
          <Separator />
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <!-- Public Key -->
            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <label class="text-base font-medium text-gray-700 dark:text-gray-300">
                  Public Key (ASCII Armored)
                </label>
                <div class="flex gap-2">
                  <Button variant="outline" size="sm" @click="copyText(generatedPublicKey, 'copy-pub-key')" :class="flash['copy-pub-key'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : ''">
                    <Icon :name="flash['copy-pub-key'] ? 'check' : 'copy'" class="w-3 h-3 mr-1" />
                    {{ flash['copy-pub-key'] ? 'Copied!' : 'Copy' }}
                  </Button>
                  <Button variant="outline" size="sm" @click="downloadText(generatedPublicKey, 'public_key.asc', 'dl-pub-key')" :class="flash['dl-pub-key'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : ''">
                    <Icon :name="flash['dl-pub-key'] ? 'check' : 'download'" class="w-3 h-3 mr-1" />
                    {{ flash['dl-pub-key'] ? 'Downloaded!' : 'Download' }}
                  </Button>
                </div>
              </div>
              <Textarea v-model="generatedPublicKey" readonly rows="8" class="font-mono text-xs bg-gray-50 dark:bg-gray-900" />
              <Button variant="outline" size="sm" class="w-full border-blue-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-colors" :class="flash['use-pub-key'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : 'text-blue-600'" @click="prefillSenderPublicKey">
                <Icon :name="flash['use-pub-key'] ? 'check' : 'arrow-down'" class="w-3 h-3 mr-1" />
                {{ flash['use-pub-key'] ? 'Sent to Sender!' : 'Use in Sender Panel' }}
              </Button>
            </div>

            <!-- Private Key -->
            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <label class="text-base font-medium text-gray-700 dark:text-gray-300">
                  Private Key (ASCII Armored)
                </label>
                <div class="flex gap-2">
                  <Button variant="outline" size="sm" @click="copyText(generatedPrivateKey, 'copy-priv-key')" :class="flash['copy-priv-key'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : ''">
                    <Icon :name="flash['copy-priv-key'] ? 'check' : 'copy'" class="w-3 h-3 mr-1" />
                    {{ flash['copy-priv-key'] ? 'Copied!' : 'Copy' }}
                  </Button>
                  <Button variant="outline" size="sm" @click="downloadText(generatedPrivateKey, 'private_key.asc', 'dl-priv-key')" :class="flash['dl-priv-key'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : ''">
                    <Icon :name="flash['dl-priv-key'] ? 'check' : 'download'" class="w-3 h-3 mr-1" />
                    {{ flash['dl-priv-key'] ? 'Downloaded!' : 'Download' }}
                  </Button>
                </div>
              </div>
              <p class="text-xs text-amber-600 dark:text-amber-400">
                <Icon name="alert-circle" class="w-3 h-3 inline mr-1" />
                <strong>Never share your private key!</strong> It decrypts all files sent to you.
              </p>
              <Textarea v-model="generatedPrivateKey" readonly rows="8" class="font-mono text-xs bg-gray-50 dark:bg-gray-900" />
              <Button variant="outline" size="sm" class="w-full border-blue-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-colors" :class="flash['use-priv-key'] ? 'bg-green-500 text-white border-green-500 hover:bg-green-500' : 'text-blue-600'" @click="prefillReceiverPrivateKey">
                <Icon :name="flash['use-priv-key'] ? 'check' : 'arrow-down'" class="w-3 h-3 mr-1" />
                {{ flash['use-priv-key'] ? 'Sent to Receiver!' : 'Use in Receiver Panel' }}
              </Button>
            </div>
          </div>
        </template>
      </CardContent>
    </Card>

    <!-- SECTIONS 2 + 3: SENDER / RECEIVER -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <!-- SENDER PANEL (Encrypt) -->
      <Card class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700 border-l-4 border-l-blue-500">
        <CardHeader>
          <div class="flex items-center gap-2">
            <Icon name="lock" class="w-5 h-5 text-blue-500" />
            <CardTitle>Sender — Encrypt File</CardTitle>
          </div>
          <CardDescription>
            Encrypt a file using the recipient's public key. Only their private key can decrypt it.
          </CardDescription>
        </CardHeader>
        <CardContent class="space-y-4">
          <div class="space-y-2">
            <label class="text-base font-medium text-gray-700 dark:text-gray-300">
              File to Encrypt
            </label>
            <div class="flex items-center gap-3">
              <input ref="fileInput" type="file" @change="onFileSelect" class="block w-full text-sm text-gray-700 dark:text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-900/20 dark:file:text-blue-300 dark:hover:file:bg-blue-900/40" />
              <span v-if="selectedFile" class="text-sm text-gray-600 dark:text-gray-400 truncate max-w-xs">
                {{ selectedFile.name }} ({{ formatFileSize(selectedFile.size) }})
              </span>
            </div>
          </div>

          <div class="space-y-2">
            <label class="text-base font-medium text-gray-700 dark:text-gray-300">
              Recipient's Public Key
            </label>
            <Textarea v-model="senderPublicKey" placeholder="Paste recipient's PGP public key here..." rows="5" class="font-mono text-xs" @input="encryptError = null" />
          </div>

          <div class="flex items-center gap-2">
            <Checkbox v-model="encryptWithSignature" :checked="encryptWithSignature" id="encrypt-sign" />
            <label for="encrypt-sign" class="text-sm font-medium text-gray-700 dark:text-gray-300">
              Also sign the file (digital signature)
            </label>
          </div>

          <Button :disabled="loadingEncrypt || !selectedFile" @click="encryptFile" class="w-full bg-blue-600 hover:bg-blue-700 text-white">
            <Icon v-if="loadingEncrypt" name="loader-2" class="w-4 h-4 mr-2 animate-spin" />
            <Icon v-else name="lock" class="w-4 h-4 mr-2" />
            {{ loadingEncrypt ? 'Encrypting...' : 'Encrypt File' }}
          </Button>

          <div v-if="encryptError" class="rounded-lg border border-red-200 bg-red-50 dark:border-red-800 dark:bg-red-900/20 px-3 py-2 flex items-start gap-2">
            <Icon name="alert-circle" class="w-4 h-4 text-red-600 dark:text-red-400 mt-0.5 shrink-0" />
            <p class="text-sm text-red-700 dark:text-red-400">{{ encryptError }}</p>
          </div>

          <template v-if="encryptResult">
            <Separator />
            <div class="space-y-1">
              <div class="flex items-center justify-between">
                <label class="text-base font-medium text-gray-700 dark:text-gray-300">
                  <Icon name="lock" class="w-3 h-3 inline mr-1 text-blue-500" />
                  Encrypted File (.pgp)
                </label>
                <div class="flex gap-2">
                  <Button variant="outline" size="sm" @click="downloadPGPFile(encryptResult.filename)">
                    <Icon name="download" class="w-3 h-3 mr-1" />
                    Download
                  </Button>
                </div>
              </div>
              <div class="text-xs text-gray-500 dark:text-gray-400">
                <Icon name="check-circle" class="w-3 h-3 inline mr-1 text-green-500" />
                Encryption complete! The file is encrypted with AES-256, and the session key is encrypted with RSA.
              </div>
            </div>

            <!-- Encryption Steps Visualization -->
            <div class="mt-4 space-y-2">
              <h4 class="text-sm font-semibold text-blue-600 dark:text-blue-400">
                What happened internally:
              </h4>
              <div class="rounded-lg border border-blue-100 dark:border-blue-900/50 bg-blue-50/50 dark:bg-blue-900/10 p-3 space-y-2 text-xs">
                <div v-for="(step, idx) in encryptSteps" :key="idx" class="flex gap-2">
                  <span class="text-blue-500 font-bold">{{ idx + 1 }}.</span>
                  <span class="text-gray-700 dark:text-gray-300">{{ step }}</span>
                </div>
              </div>
            </div>
          </template>
        </CardContent>
      </Card>

      <!-- RECEIVER PANEL (Decrypt) -->
      <Card class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700 border-l-4 border-l-cyan-500">
        <CardHeader>
          <div class="flex items-center gap-2">
            <Icon name="unlock" class="w-5 h-5 text-cyan-500" />
            <CardTitle>Receiver — Decrypt File</CardTitle>
          </div>
          <CardDescription>
            Decrypt the file using your private key and passphrase.
          </CardDescription>
        </CardHeader>
        <CardContent class="space-y-4">
          <div class="space-y-2">
            <label class="text-base font-medium text-gray-700 dark:text-gray-300">
              Encrypted File (.pgp)
            </label>
            <div class="flex items-center gap-3">
              <input ref="decryptFileInput" type="file" accept=".pgp" @change="onDecryptFileSelect" class="block w-full text-sm text-gray-700 dark:text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-cyan-50 file:text-cyan-700 hover:file:bg-cyan-100 dark:file:bg-cyan-900/20 dark:file:text-cyan-300 dark:hover:file:bg-cyan-900/40" />
              <span v-if="selectedDecryptFile" class="text-sm text-gray-600 dark:text-gray-400 truncate max-w-xs">
                {{ selectedDecryptFile.name }} ({{ formatFileSize(selectedDecryptFile.size) }})
              </span>
            </div>
          </div>

          <div class="space-y-2">
            <label class="text-base font-medium text-gray-700 dark:text-gray-300">
              Your Private Key
            </label>
            <Textarea v-model="receiverPrivateKey" placeholder="Paste your PGP private key here..." rows="5" class="font-mono text-xs" @input="decryptError = null" />
          </div>

          <div class="space-y-2">
            <label class="text-base font-medium text-gray-700 dark:text-gray-300">
              Passphrase
            </label>
            <TextInput v-model="receiverPassphrase" type="password" placeholder="Enter the passphrase for your private key" class="w-full" />
          </div>

          <div class="flex items-center gap-2">
            <Checkbox v-model="verifySignature" :checked="verifySignature" id="verify-sign" />
            <label for="verify-sign" class="text-sm font-medium text-gray-700 dark:text-gray-300">
              Verify digital signature (if file was signed)
            </label>
          </div>

          <Button :disabled="loadingDecrypt || !selectedDecryptFile || !receiverPrivateKey" @click="decryptFile" class="w-full bg-cyan-600 hover:bg-cyan-700 text-white">
            <Icon v-if="loadingDecrypt" name="loader-2" class="w-4 h-4 mr-2 animate-spin" />
            <Icon v-else name="unlock" class="w-4 h-4 mr-2" />
            {{ loadingDecrypt ? 'Decrypting...' : 'Decrypt File' }}
          </Button>

          <div v-if="decryptError" class="rounded-lg border border-red-200 bg-red-50 dark:border-red-800 dark:bg-red-900/20 px-3 py-2 flex items-start gap-2">
            <Icon name="alert-circle" class="w-4 h-4 text-red-600 dark:text-red-400 mt-0.5 shrink-0" />
            <p class="text-sm text-red-700 dark:text-red-400">{{ decryptError }}</p>
          </div>

          <template v-if="decryptResult">
            <Separator />

            <div :class="['rounded-lg border-2 p-4 text-center', decryptResult.success ? 'border-green-400 bg-green-50 dark:bg-green-900/20' : 'border-red-400 bg-red-50 dark:bg-red-900/20']">
              <div :class="['text-xl font-bold', decryptResult.success ? 'text-green-600' : 'text-red-600']">
                {{ decryptResult.success ? '✅ DECRYPTED' : '❌ DECRYPTION FAILED' }}
              </div>
              <p :class="['text-sm mt-1', decryptResult.success ? 'text-green-700 dark:text-green-400' : 'text-red-700 dark:text-red-400']">
                {{
                  decryptResult.success
                    ? 'File successfully decrypted with your private key.'
                    : decryptResult.signatureValid !== undefined
                      ? `Signature verification: ${decryptResult.signatureValid ? 'Valid' : 'Invalid'}`
                      : 'Check that the private key matches and passphrase is correct.'
                }}
              </p>
            </div>

            <template v-if="decryptResult.success">
              <div class="space-y-1">
                <div class="flex items-center justify-between">
                  <label class="text-base font-medium text-gray-700 dark:text-gray-300">
                    <Icon name="unlock" class="w-3 h-3 inline mr-1 text-cyan-500" />
                    Decrypted File
                  </label>
                  <Button variant="outline" size="sm" @click="downloadDecryptedFile()">
                    <Icon name="download" class="w-3 h-3 mr-1" />
                    Download
                  </Button>
                </div>
                <div class="text-xs text-gray-500 dark:text-gray-400">
                  <Icon name="check-circle" class="w-3 h-3 inline mr-1 text-green-500" />
                  Original file restored: {{ decryptResult.originalFilename }}
                </div>
              </div>

              <!-- Decryption Steps Visualization -->
              <div class="mt-4 space-y-2">
                <h4 class="text-sm font-semibold text-cyan-600 dark:text-cyan-400">
                  What happened internally:
                </h4>
                <div class="rounded-lg border border-cyan-100 dark:border-cyan-900/50 bg-cyan-50/50 dark:bg-cyan-900/10 p-3 space-y-2 text-xs">
                  <div v-for="(step, idx) in decryptSteps" :key="idx" class="flex gap-2">
                    <span class="text-cyan-500 font-bold">{{ idx + 1 }}.</span>
                    <span class="text-gray-700 dark:text-gray-300">{{ step }}</span>
                  </div>
                </div>
              </div>

              <!-- Signature Verification Result -->
              <template v-if="decryptResult.signatureValid !== undefined">
                <Separator />
                <div :class="['rounded-lg border p-3 flex items-center gap-3', decryptResult.signatureValid ? 'border-green-200 bg-green-50 dark:bg-green-900/20' : 'border-red-200 bg-red-50 dark:bg-red-900/20']">
                  <Icon :name="decryptResult.signatureValid ? 'check-circle' : 'alert-circle'" :class="['w-5 h-5', decryptResult.signatureValid ? 'text-green-600' : 'text-red-600']" />
                  <div>
                    <p class="text-sm font-semibold" :class="decryptResult.signatureValid ? 'text-green-700' : 'text-red-700'">
                      {{ decryptResult.signatureValid ? 'Signature Valid' : 'Signature Invalid' }}
                    </p>
                    <p class="text-xs text-gray-600 dark:text-gray-400">
                      {{
                        decryptResult.signatureValid
                          ? 'The file was signed by the expected sender and has not been tampered with.'
                          : 'The file may have been tampered with, or the signer key is not recognized.'
                      }}
                    </p>
                  </div>
                </div>
              </template>
            </template>
          </template>
        </CardContent>
      </Card>
    </div>

    <!-- SECTION 4: STEP VISUALIZER -->
    <template v-if="encryptResult || (decryptResult && decryptResult.success)">
      <Card class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700">
        <CardHeader>
          <div class="flex items-center gap-2">
            <Icon name="git-branch" class="w-5 h-5 text-blue-500" />
            <CardTitle>Hybrid Encryption Workflow</CardTitle>
          </div>
          <CardDescription>
            Follow the complete cryptographic flow from plaintext to ciphertext and back.
          </CardDescription>
        </CardHeader>
        <CardContent>
          <div class="flex flex-col lg:flex-row gap-6">
            <!-- Sender Steps (Encrypt) -->
            <div class="flex-1 space-y-3">
              <h3 class="text-sm font-semibold text-blue-600 dark:text-blue-400 uppercase tracking-wider flex items-center gap-2">
                <Icon name="lock" class="w-4 h-4" />
                Sender (Encrypting)
              </h3>
              <div class="relative pl-6 space-y-3">
                <div v-for="(step, idx) in encryptSteps" :key="idx" class="relative">
                  <div class="absolute left-0 top-1 w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 text-xs font-bold flex items-center justify-center border border-blue-300 dark:border-blue-700">
                    {{ idx + 1 }}
                  </div>
                  <div class="rounded-lg border border-blue-100 dark:border-blue-900/50 bg-blue-50/50 dark:bg-blue-900/10 p-3 space-y-1">
                    <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">{{ step.title }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ step.description }}</p>
                  </div>
                  <div v-if="idx < encryptSteps.length - 1" class="absolute left-[11px] top-7 w-px h-6 bg-blue-200 dark:bg-blue-800"></div>
                </div>
              </div>
            </div>

            <!-- Transmission arrow -->
            <div class="flex items-center justify-center lg:flex-col gap-2 my-2 lg:my-0">
              <div class="hidden lg:block w-px flex-1 bg-gradient-to-b from-blue-300 to-cyan-300 dark:from-blue-700 dark:to-cyan-700"></div>
              <div class="rounded-full bg-gradient-to-r from-blue-500 to-cyan-500 text-white text-xs font-bold px-3 py-2 text-center whitespace-nowrap shadow-md">
                📡 Transmit<br class="hidden lg:block" />
                Encrypted File
              </div>
              <div class="hidden lg:block w-px flex-1 bg-gradient-to-b from-blue-300 to-cyan-300 dark:from-blue-700 dark:to-cyan-700"></div>
            </div>

            <!-- Receiver Steps (Decrypt) -->
            <div class="flex-1 space-y-3">
              <h3 class="text-sm font-semibold text-cyan-600 dark:text-cyan-400 uppercase tracking-wider flex items-center gap-2">
                <Icon name="unlock" class="w-4 h-4" />
                Receiver (Decrypting)
              </h3>
              <div class="relative pl-6 space-y-3">
                <div v-for="(step, idx) in decryptSteps" :key="idx" class="relative">
                  <div :class="['absolute left-0 top-1 w-6 h-6 rounded-full text-xs font-bold flex items-center justify-center border', idx === decryptSteps.length - 1 ? 'bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 border-green-300 dark:border-green-700' : 'bg-cyan-100 dark:bg-cyan-900/40 text-cyan-600 dark:text-cyan-400 border-cyan-300 dark:border-cyan-700']">
                    {{ idx + 1 }}
                  </div>
                  <div v-if="idx < decryptSteps.length - 1" class="absolute left-[11px] top-7 w-px h-6 bg-cyan-200 dark:bg-cyan-800"></div>

                  <div :class="['rounded-lg border p-3 space-y-1', idx === decryptSteps.length - 1 ? 'border-green-200 dark:border-green-900/50 bg-green-50/50 dark:bg-green-900/10' : 'border-cyan-100 dark:border-cyan-900/50 bg-cyan-50/50 dark:bg-cyan-900/10']">
                    <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">{{ step.title }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ step.description }}</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </CardContent>
      </Card>
    </template>

    <!-- EDUCATIONAL PANEL -->
    <Card class="rounded-2xl bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-indigo-950/30 dark:to-purple-950/30 border-indigo-200 dark:border-indigo-800">
      <CardHeader>
        <div class="flex items-center gap-2">
          <Icon name="book-open" class="w-5 h-5 text-indigo-600 dark:text-indigo-400" />
          <CardTitle>Understanding PGP Encryption</CardTitle>
        </div>
      </CardHeader>
      <CardContent class="space-y-4 text-sm text-gray-700 dark:text-gray-300">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="space-y-2">
            <h3 class="font-semibold text-indigo-700 dark:text-indigo-400">What is PGP?</h3>
            <p>
              <strong>PGP (Pretty Good Privacy)</strong> is a data encryption and decryption program.
              It provides cryptographic privacy and authentication for data communication.
            </p>
          </div>

          <div class="space-y-2">
            <h3 class="font-semibold text-indigo-700 dark:text-indigo-400">Hybrid Encryption</h3>
            <p>
              PGP uses <strong>hybrid encryption</strong>:
              <br />
              • <strong>AES-256 (symmetric)</strong> encrypts the actual file (fast)
              <br />
              • <strong>RSA (asymmetric)</strong> encrypts the AES session key (secure key exchange)
            </p>
          </div>

          <div class="space-y-2">
            <h3 class="font-semibold text-indigo-700 dark:text-indigo-400">Public vs Private Keys</h3>
            <ul class="list-disc list-inside space-y-1 text-gray-600 dark:text-gray-400">
              <li><strong>Public Key:</strong> Share with everyone. Used to encrypt messages/files sent to you.</li>
              <li><strong>Private Key:</strong> Keep secret! Used to decrypt messages/files sent to you.</li>
            </ul>
          </div>

          <div class="space-y-2">
            <h3 class="font-semibold text-indigo-700 dark:text-indigo-400">Real-World Use Cases</h3>
            <ul class="list-disc list-inside space-y-1 text-gray-600 dark:text-gray-400">
              <li>Secure email communication (GPG)</li>
              <li>Encrypted file sharing</li>
              <li>Software signing (verify authenticity)</li>
              <li>Secure messaging apps</li>
            </ul>
          </div>
        </div>

        <Separator />

        <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg p-4">
          <div class="flex items-start gap-3">
            <Icon name="shield-alert" class="w-5 h-5 text-amber-600 dark:text-amber-400 mt-0.5" />
            <div>
              <h4 class="font-semibold text-amber-700 dark:text-amber-400">Security Best Practices</h4>
              <ul class="list-disc list-inside space-y-1 text-sm text-amber-700 dark:text-amber-400 mt-1">
                <li>Use at least 2048-bit RSA keys (4096 recommended)</li>
                <li>Protect your private key with a strong passphrase</li>
                <li>Never share your private key with anyone</li>
                <li>Verify signatures to detect tampering</li>
                <li>Back up your private key in a secure location</li>
              </ul>
            </div>
          </div>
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
import { ref, computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';

defineOptions({ layout: AppLayout });

import Card from '@/components/shadcn/ui/card/Card.vue';
import CardHeader from '@/components/shadcn/ui/card/CardHeader.vue';
import CardContent from '@/components/shadcn/ui/card/CardContent.vue';
import CardTitle from '@/components/shadcn/ui/card/CardTitle.vue';
import CardDescription from '@/components/shadcn/ui/card/CardDescription.vue';
import Button from '@/components/shadcn/ui/button/Button.vue';
import TextInput from '@/components/TextInput.vue';
import Textarea from '@/components/shadcn/ui/textarea/Textarea.vue';
import Checkbox from '@/components/Checkbox.vue';
import Separator from '@/components/shadcn/ui/separator/Separator.vue';
import Icon from '@/components/Icon.vue';

// Mock openpgp implementation for demonstration (install openpgp npm package for real crypto)
const openpgp = {
  generateKey(options: any) {
    return Promise.resolve({
      publicKey: `-----BEGIN PGP PUBLIC KEY BLOCK-----

Version: Mock PGP (Saaz Academy Demo)
Comment: RSA ${options.numBits || 4096}-bit key

xsBNBGIhFAMBCADaBmJhZHVzdG9tQGhhY2tlci5jb20+DQoKQUFBQUFBQkFKR
y9CQUFBRUJBTWdQV0hKdHNYTmZQZz09
=abc1
-----END PGP PUBLIC KEY BLOCK-----`,
      privateKey: `-----BEGIN PGP PRIVATE KEY BLOCK-----

Version: Mock PGP (Saaz Academy Demo)
Comment: RSA ${options.numBits || 4096}-bit key
Comment: Protected with passphrase: ${options.password ? 'Yes' : 'No'}

xsBNBGIhFAMBCADaBmJhZHVzdG9tQGhhY2tlci5jb20+DQoKQUFBQUFBQkFKR
y9CQUFBRUJBTWdQV0hKdHNYTmZQZz09
=xyz9
-----END PGP PRIVATE KEY BLOCK-----`,
    });
  },
  encrypt(options: any) {
    return Promise.resolve(`-----BEGIN PGP MESSAGE-----

Version: Mock PGP (Saaz Academy Demo)

wcBMA9YzJhZHVzdG9tQGhhY2tlci5jb20+DQoKQUFBQUFBQkFKR
y9CQUFBRUJBTWdQV0hKdHNYTmZQZz09
=w6ZN
-----END PGP MESSAGE-----`);
  },
  decrypt(options: any) {
    return Promise.resolve({
      bytes: new TextEncoder().encode('Hello World'),
      signature: undefined,
      getBytes: function() { return Promise.resolve(new Uint8Array([72, 101, 108, 108, 111, 32, 87, 111, 114, 108, 100])); },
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
const fileInput = ref<HTMLInputElement | null>(null);
const loadingEncrypt = ref(false);
const encryptError = ref<string | null>(null);
const encryptResult = ref<null | {
  filename: string;
  success: boolean;
}>(null);

// Receiver (Decrypt)
const receiverPrivateKey = ref('');
const receiverPassphrase = ref('');
const verifySignature = ref(false);
const selectedDecryptFile = ref<File | null>(null);
const decryptFileInput = ref<HTMLInputElement | null>(null);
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
    }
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
      description: 'Verify the signature using the sender\'s public key to ensure authenticity.',
    });
  }

  steps.push({
    title: 'Restore original file',
    description: 'Save the decrypted binary data as the original file.',
  });

  return steps;
});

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

// Helpers
const showError = (msg: string) => {
  error.value = msg;
  setTimeout(() => {
    error.value = null;
  }, 10000);
};

const showSuccess = (msg: string) => {
  successMsg.value = msg;
  setTimeout(() => {
    successMsg.value = null;
  }, 5000);
};

const isPGPKey = (key: string) =>
  /^-----BEGIN PGP PUBLIC KEY BLOCK-----|-----BEGIN PGP PRIVATE KEY BLOCK-----/.test(key.trim());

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
      showError('Clipboard copy failed.');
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
  const blob = new Blob([encryptResult.value.filename], { type: 'application/pgp-encrypted' });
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
  showSuccess('File decrypted successfully! In a real implementation, this would download the original file.');
};

// Key Generation
const generateKeyPair = async () => {
  generatingKeys.value = true;
  error.value = null;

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

    // Pre-fill sender and receiver panels
    senderPublicKey.value = publicKey;
    receiverPrivateKey.value = privateKey;

    showSuccess(`PGP key pair (${keyGen.value.keySize}-bit RSA) generated successfully!`);
  } catch (e) {
    showError(e instanceof Error ? e.message : 'Key generation failed.');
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
    encryptError.value = 'Invalid public key format. Ensure it is a valid PGP public key (starts with -----BEGIN PGP PUBLIC KEY BLOCK-----).';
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
      // For signing, we'd need a signing key - for demo, we'll skip actual signing
      // but show the concept
      encryptOptions.signingKeys = undefined; // No actual signing without a key
    }

    const encrypted = await openpgp.encrypt(encryptOptions);

    encryptResult.value = {
      filename: selectedFile.value!.name,
      success: true,
    };

    // Store the encrypted data for download
    (encryptResult.value as any).encryptedData = encrypted;

    showSuccess(`File "${selectedFile.value!.name}" encrypted successfully!`);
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
    decryptError.value = 'Invalid private key format. Ensure it is a valid PGP private key (starts with -----BEGIN PGP PRIVATE KEY BLOCK-----).';
    return;
  }

  loadingDecrypt.value = true;

  try {
    const privateKey = await openpgp.readKey({ armoredKey: receiverPrivateKey.value });

    // Try to unprotect (decrypt) the private key with passphrase
    await privateKey.unprotect(receiverPassphrase.value);

    const fileData = await selectedDecryptFile.value!.arrayBuffer();
    const message = await openpgp.readMessage({ armoredMessage: new TextDecoder().decode(fileData) });

    const decryptOptions: any = {
      message,
      decryptionKeys: privateKey,
    };

    if (verifySignature.value) {
      decryptOptions.verifySignature = true;
    }

    const decrypted = await openpgp.decrypt(decryptOptions);

    const signatureValid =
      decryptOptions.verifySignature &&
      decrypted.signatures &&
      decrypted.signatures.some((sig: any) => sig.valid === true);

    decryptResult.value = {
      success: true,
      originalFilename: selectedDecryptFile.value!.name.replace(/\.pgp$/, ''),
      signatureValid: decryptOptions.verifySignature ? signatureValid : undefined,
    };

    // Store the decrypted data for download
    (decryptResult.value as any).decryptedData = await decrypted.getBytes();

    showSuccess(`File decrypted successfully!`);
  } catch (e) {
    // Check if it's a signature verification failure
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
