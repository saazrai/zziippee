<template>
  <Head>
    <title>AES Encryption Lab | Saaz Academy</title>
    <meta name="description" content="Encrypt and decrypt with AES-CBC, ECB, CTR, and GCM — 128, 192, and 256-bit keys. Follow every cryptographic step." />
  </Head>

  <div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-10">
    <div class="max-w-7xl mx-auto px-4 space-y-8">

      <!-- Header -->
      <div>
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white tracking-tight">
          AES Encryption Lab
        </h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Generate a key and IV, encrypt on the left, decrypt on the right — CBC, ECB, CTR, and GCM with 128 / 192 / 256-bit keys.
        </p>
      </div>

      <!-- ECB warning -->
      <div v-if="encryptMode === 'ECB' || decryptMode === 'ECB'" class="rounded-lg border border-red-300 bg-red-50 dark:bg-red-900/20 dark:border-red-800 p-4 flex items-start gap-3">
        <Icon name="shield-alert" class="w-5 h-5 text-red-600 dark:text-red-400 mt-0.5 shrink-0" />
        <div>
          <p class="text-sm font-semibold text-red-700 dark:text-red-400">ECB mode is insecure</p>
          <p class="text-xs text-red-600 dark:text-red-500 mt-1">ECB repeats patterns in ciphertext. Use only for learning — prefer CBC or GCM in production.</p>
        </div>
      </div>

      <!-- ─── SECTION 1: KEY & IV GENERATION ─────────────────────────── -->
      <Card>
        <CardHeader>
          <div class="flex items-center gap-2">
            <Icon name="key" class="w-5 h-5 text-orange-500" />
            <CardTitle>Key & IV Generation</CardTitle>
          </div>
          <CardDescription>Generate a random symmetric key and IV. The same key is used for both encryption and decryption — keep it secret.</CardDescription>
        </CardHeader>
        <CardContent class="space-y-4">

          <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <!-- Key size -->
            <div class="space-y-2">
              <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Key Size (bits)</label>
              <div class="flex gap-2">
                <Button
                  v-for="size in ([128, 192, 256] as const)"
                  :key="size"
                  :variant="sharedKeySize === size ? 'default' : 'outline'"
                  size="sm"
                  :class="sharedKeySize === size ? 'bg-orange-600 hover:bg-orange-700 text-white' : ''"
                  @click="sharedKeySize = size"
                >
                  {{ size }}
                </Button>
              </div>
            </div>

            <!-- Mode selector -->
            <div class="space-y-2">
              <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Cipher Mode</label>
              <div class="flex gap-2 flex-wrap">
                <Button
                  v-for="m in (['CBC', 'GCM', 'CTR', 'ECB'] as const)"
                  :key="m"
                  :variant="sharedMode === m ? 'default' : 'outline'"
                  size="sm"
                  :class="sharedMode === m ? 'bg-orange-600 hover:bg-orange-700 text-white' : ''"
                  @click="setSharedMode(m)"
                >
                  {{ m }}
                </Button>
              </div>
            </div>

            <!-- Generate button -->
            <div class="space-y-2">
              <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Actions</label>
              <div class="flex gap-2">
                <Button @click="generateKeyAndIv" class="bg-orange-600 hover:bg-orange-700 text-white">
                  <Icon name="zap" class="w-4 h-4 mr-2" />
                  Generate Key + IV
                </Button>
              </div>
            </div>
          </div>

          <template v-if="generatedKey || generatedIv">
            <Separator />
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
              <!-- Key -->
              <div class="space-y-2">
                <div class="flex items-center justify-between">
                  <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Secret Key (hex)</label>
                  <Button variant="outline" size="sm" @click="copyText(generatedKey, 'Key copied!')">
                    <Icon name="copy" class="w-3 h-3 mr-1" />Copy
                  </Button>
                </div>
                <code class="block text-xs bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-800 rounded px-3 py-2 font-mono break-all text-orange-800 dark:text-orange-200">{{ generatedKey }}</code>
                <Button variant="outline" size="sm" class="w-full text-orange-600 border-orange-300 hover:bg-orange-50 dark:hover:bg-orange-900/20" @click="prefillKey">
                  <Icon name="arrow-down" class="w-3 h-3 mr-1" />Use in Both Panels
                </Button>
              </div>

              <!-- IV -->
              <div class="space-y-2">
                <div class="flex items-center justify-between">
                  <label class="text-sm font-medium text-gray-700 dark:text-gray-300">
                    IV (hex)
                    <span v-if="sharedMode === 'ECB'" class="text-xs text-gray-400 ml-1">(not used in ECB)</span>
                  </label>
                  <Button variant="outline" size="sm" @click="copyText(generatedIv, 'IV copied!')" :disabled="sharedMode === 'ECB'">
                    <Icon name="copy" class="w-3 h-3 mr-1" />Copy
                  </Button>
                </div>
                <code :class="['block text-xs border rounded px-3 py-2 font-mono break-all', sharedMode === 'ECB' ? 'bg-gray-50 dark:bg-gray-900/20 border-gray-200 dark:border-gray-700 text-gray-400' : 'bg-orange-50 dark:bg-orange-900/20 border-orange-200 dark:border-orange-800 text-orange-800 dark:text-orange-200']">
                  {{ sharedMode === 'ECB' ? 'N/A — ECB mode does not use an IV' : generatedIv }}
                </code>
                <Button variant="outline" size="sm" class="w-full text-orange-600 border-orange-300 hover:bg-orange-50 dark:hover:bg-orange-900/20" @click="prefillIv" :disabled="sharedMode === 'ECB'">
                  <Icon name="arrow-down" class="w-3 h-3 mr-1" />Use in Both Panels
                </Button>
              </div>
            </div>

            <div class="rounded-lg bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 px-4 py-3">
              <p class="text-xs text-amber-700 dark:text-amber-400">
                <Icon name="alert-circle" class="w-3 h-3 inline mr-1" />
                <strong>Key is pre-filled in both panels.</strong> Unlike RSA, AES uses the same key to encrypt and decrypt. Never share your key over an insecure channel.
              </p>
            </div>
          </template>
        </CardContent>
      </Card>

      <!-- ─── SECTIONS 2 + 3: ENCRYPT / DECRYPT ─────────────────────── -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- ENCRYPT PANEL -->
        <Card class="border-l-4 border-l-orange-500">
          <CardHeader>
            <div class="flex items-center gap-2">
              <Icon name="lock" class="w-5 h-5 text-orange-500" />
              <CardTitle>Encrypt</CardTitle>
            </div>
            <CardDescription>Enter plaintext, configure the key/IV, then encrypt.</CardDescription>
          </CardHeader>
          <CardContent class="space-y-4">

            <div class="space-y-2">
              <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Plaintext</label>
              <Textarea v-model="encryptPlaintext" placeholder="Message to encrypt…" rows="4" class="resize-none" />
              <p class="text-xs text-gray-400">{{ encryptPlaintext.length }} characters</p>
            </div>

            <!-- Mode -->
            <div class="space-y-2">
              <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Cipher Mode</label>
              <div class="flex gap-2 flex-wrap">
                <Button
                  v-for="m in (['CBC', 'GCM', 'CTR', 'ECB'] as const)"
                  :key="m"
                  :variant="encryptMode === m ? 'default' : 'outline'"
                  size="sm"
                  :class="encryptMode === m ? 'bg-orange-600 hover:bg-orange-700 text-white' : ''"
                  @click="setEncryptMode(m)"
                >
                  {{ m }}
                </Button>
              </div>
            </div>

            <!-- Padding -->
            <div class="space-y-2">
              <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Padding</label>
              <div class="flex gap-2">
                <Button
                  v-for="p in (['PKCS7', 'NONE'] as const)"
                  :key="p"
                  :variant="encryptPadding === p ? 'default' : 'outline'"
                  size="sm"
                  :disabled="encryptMode === 'CTR' || encryptMode === 'GCM'"
                  :class="encryptPadding === p ? 'bg-orange-600 hover:bg-orange-700 text-white' : ''"
                  @click="encryptPadding = p"
                >
                  {{ p }}
                </Button>
              </div>
              <p class="text-xs text-gray-500">CTR and GCM modes require NONE padding.</p>
            </div>

            <!-- Key size -->
            <div class="space-y-2">
              <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Key Size</label>
              <div class="flex gap-2">
                <Button
                  v-for="size in ([128, 192, 256] as const)"
                  :key="size"
                  :variant="encryptKeySize === size ? 'default' : 'outline'"
                  size="sm"
                  :class="encryptKeySize === size ? 'bg-orange-600 hover:bg-orange-700 text-white' : ''"
                  @click="encryptKeySize = size"
                >
                  {{ size }}-bit
                </Button>
              </div>
            </div>

            <!-- Key -->
            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Secret Key</label>
                <div class="flex gap-1">
                  <Button variant="ghost" size="sm" class="h-7 text-xs" @click="fillEncryptKey">Generate</Button>
                  <select v-model="encryptKeyFormat" class="text-xs rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-2 py-1">
                    <option value="hex">hex</option>
                    <option value="base64">base64</option>
                    <option value="plaintext">text</option>
                  </select>
                </div>
              </div>
              <input v-model="encryptKey" placeholder="Paste or generate key…" class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm font-mono" />
            </div>

            <!-- IV -->
            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">IV <span class="text-xs text-gray-400">(not used in ECB)</span></label>
                <div class="flex gap-1">
                  <Button variant="ghost" size="sm" class="h-7 text-xs" :disabled="encryptMode === 'ECB'" @click="fillEncryptIv">Generate</Button>
                  <select v-model="encryptIvFormat" class="text-xs rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-2 py-1">
                    <option value="hex">hex</option>
                    <option value="base64">base64</option>
                    <option value="plaintext">text</option>
                  </select>
                </div>
              </div>
              <input v-model="encryptIv" :disabled="encryptMode === 'ECB'" placeholder="Paste or generate IV…" class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm font-mono disabled:opacity-50" />
            </div>

            <!-- Output format -->
            <div class="space-y-2">
              <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Output Format</label>
              <div class="flex gap-2">
                <Button
                  v-for="fmt in (['base64', 'hex'] as const)"
                  :key="fmt"
                  :variant="encryptOutputFormat === fmt ? 'default' : 'outline'"
                  size="sm"
                  :class="encryptOutputFormat === fmt ? 'bg-orange-600 hover:bg-orange-700 text-white' : ''"
                  @click="encryptOutputFormat = fmt"
                >
                  {{ fmt }}
                </Button>
              </div>
            </div>

            <Button :disabled="loadingEncrypt" @click="performEncryption" class="w-full bg-orange-600 hover:bg-orange-700 text-white">
              <Icon v-if="loadingEncrypt" name="loader-2" class="w-4 h-4 mr-2 animate-spin" />
              <Icon v-else name="lock" class="w-4 h-4 mr-2" />
              {{ loadingEncrypt ? 'Encrypting…' : 'Encrypt' }}
            </Button>

            <template v-if="encryptResult">
              <Separator />
              <div class="space-y-2">
                <div class="flex items-center justify-between">
                  <label class="text-sm font-medium text-gray-700 dark:text-gray-300">
                    <Icon name="lock" class="w-3 h-3 inline mr-1 text-orange-500" />Ciphertext ({{ encryptOutputFormat }})
                  </label>
                  <Button variant="outline" size="sm" @click="copyText(encryptCiphertextDisplay, 'Ciphertext copied!')">
                    <Icon name="copy" class="w-3 h-3 mr-1" />Copy
                  </Button>
                </div>
                <Textarea :model-value="encryptCiphertextDisplay" readonly rows="4" class="font-mono text-xs bg-orange-50 dark:bg-orange-900/20 border-orange-200 dark:border-orange-800" />
              </div>

              <Button @click="sendToDecrypt" class="w-full bg-green-600 hover:bg-green-700 text-white">
                <Icon name="send" class="w-4 h-4 mr-2" />
                Send to Decryptor
              </Button>
            </template>
          </CardContent>
        </Card>

        <!-- DECRYPT PANEL -->
        <Card class="border-l-4 border-l-amber-500">
          <CardHeader>
            <div class="flex items-center gap-2">
              <Icon name="unlock" class="w-5 h-5 text-amber-500" />
              <CardTitle>Decrypt</CardTitle>
            </div>
            <CardDescription>Use the same key, IV, mode, and padding as encryption to recover the plaintext.</CardDescription>
          </CardHeader>
          <CardContent class="space-y-4">

            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Ciphertext</label>
                <Button
                  variant="outline"
                  size="sm"
                  class="text-red-600 border-red-300 hover:bg-red-50 dark:hover:bg-red-900/20"
                  :disabled="!decryptCiphertext"
                  @click="tamperCiphertext"
                >
                  <Icon name="zap" class="w-3 h-3 mr-1" />Tamper
                </Button>
              </div>
              <Textarea
                v-model="decryptCiphertext"
                placeholder="Ciphertext auto-fills after Send, or paste manually…"
                rows="4"
                class="font-mono text-xs"
                :class="isTampered ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : ''"
              />
              <p v-if="isTampered" class="text-xs text-red-500 font-medium">
                <Icon name="alert-triangle" class="w-3 h-3 inline mr-1" />Ciphertext tampered — decryption should fail.
              </p>
            </div>

            <!-- Ciphertext format -->
            <div class="space-y-2">
              <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Ciphertext Format</label>
              <div class="flex gap-2">
                <Button
                  v-for="fmt in (['base64', 'hex'] as const)"
                  :key="fmt"
                  :variant="decryptCiphertextFormat === fmt ? 'default' : 'outline'"
                  size="sm"
                  :class="decryptCiphertextFormat === fmt ? 'bg-amber-600 hover:bg-amber-700 text-white' : ''"
                  @click="decryptCiphertextFormat = fmt"
                >
                  {{ fmt }}
                </Button>
              </div>
            </div>

            <!-- Mode -->
            <div class="space-y-2">
              <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Cipher Mode</label>
              <div class="flex gap-2 flex-wrap">
                <Button
                  v-for="m in (['CBC', 'GCM', 'CTR', 'ECB'] as const)"
                  :key="m"
                  :variant="decryptMode === m ? 'default' : 'outline'"
                  size="sm"
                  :class="decryptMode === m ? 'bg-amber-600 hover:bg-amber-700 text-white' : ''"
                  @click="setDecryptMode(m)"
                >
                  {{ m }}
                </Button>
              </div>
            </div>

            <!-- Padding -->
            <div class="space-y-2">
              <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Padding</label>
              <div class="flex gap-2">
                <Button
                  v-for="p in (['PKCS7', 'NONE'] as const)"
                  :key="p"
                  :variant="decryptPadding === p ? 'default' : 'outline'"
                  size="sm"
                  :disabled="decryptMode === 'CTR' || decryptMode === 'GCM'"
                  :class="decryptPadding === p ? 'bg-amber-600 hover:bg-amber-700 text-white' : ''"
                  @click="decryptPadding = p"
                >
                  {{ p }}
                </Button>
              </div>
            </div>

            <!-- Key size -->
            <div class="space-y-2">
              <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Key Size</label>
              <div class="flex gap-2">
                <Button
                  v-for="size in ([128, 192, 256] as const)"
                  :key="size"
                  :variant="decryptKeySize === size ? 'default' : 'outline'"
                  size="sm"
                  :class="decryptKeySize === size ? 'bg-amber-600 hover:bg-amber-700 text-white' : ''"
                  @click="decryptKeySize = size"
                >
                  {{ size }}-bit
                </Button>
              </div>
            </div>

            <!-- Key -->
            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Secret Key</label>
                <select v-model="decryptKeyFormat" class="text-xs rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-2 py-1">
                  <option value="hex">hex</option>
                  <option value="base64">base64</option>
                  <option value="plaintext">text</option>
                </select>
              </div>
              <input v-model="decryptKey" placeholder="Same key as encryption…" class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm font-mono" />
            </div>

            <!-- IV -->
            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">IV <span class="text-xs text-gray-400">(not used in ECB)</span></label>
                <select v-model="decryptIvFormat" class="text-xs rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-2 py-1">
                  <option value="hex">hex</option>
                  <option value="base64">base64</option>
                  <option value="plaintext">text</option>
                </select>
              </div>
              <input v-model="decryptIv" :disabled="decryptMode === 'ECB'" placeholder="Same IV as encryption…" class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm font-mono disabled:opacity-50" />
            </div>

            <!-- Output format -->
            <div class="space-y-2">
              <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Output Format</label>
              <div class="flex gap-2">
                <Button
                  v-for="fmt in (['plaintext', 'base64'] as const)"
                  :key="fmt"
                  :variant="decryptOutputFormat === fmt ? 'default' : 'outline'"
                  size="sm"
                  :class="decryptOutputFormat === fmt ? 'bg-amber-600 hover:bg-amber-700 text-white' : ''"
                  @click="decryptOutputFormat = fmt"
                >
                  {{ fmt }}
                </Button>
              </div>
            </div>

            <Button :disabled="loadingDecrypt" @click="performDecryption" class="w-full bg-amber-600 hover:bg-amber-700 text-white">
              <Icon v-if="loadingDecrypt" name="loader-2" class="w-4 h-4 mr-2 animate-spin" />
              <Icon v-else name="unlock" class="w-4 h-4 mr-2" />
              {{ loadingDecrypt ? 'Decrypting…' : 'Decrypt' }}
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
                    ? 'Ciphertext decrypted successfully.'
                    : (decryptResult.message || 'Check that the key, IV, mode, and padding all match encryption.') }}
                </p>
              </div>

              <template v-if="decryptResult.success">
                <div class="space-y-1">
                  <div class="flex items-center justify-between">
                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">
                      <Icon name="unlock" class="w-3 h-3 inline mr-1 text-amber-500" />Decrypted Plaintext
                    </label>
                    <Button variant="outline" size="sm" @click="copyText(decryptPlaintextDisplay, 'Plaintext copied!')">
                      <Icon name="copy" class="w-3 h-3 mr-1" />Copy
                    </Button>
                  </div>
                  <Textarea :model-value="decryptPlaintextDisplay" readonly rows="4" class="font-mono text-sm bg-amber-50 dark:bg-amber-900/20 border-amber-200 dark:border-amber-800" />
                </div>
              </template>
            </template>
          </CardContent>
        </Card>
      </div>

      <!-- ─── SECTION 4: STEP VISUALIZER ─────────────────────────────── -->
      <template v-if="encryptResult || (decryptResult && decryptResult.success)">
        <Card>
          <CardHeader>
            <div class="flex items-center gap-2">
              <Icon name="git-branch" class="w-5 h-5 text-orange-500" />
              <CardTitle>Step-by-Step Visualization</CardTitle>
            </div>
            <CardDescription>Follow the AES cryptographic flow from plaintext to ciphertext and back.</CardDescription>
          </CardHeader>
          <CardContent>
            <div class="flex flex-col lg:flex-row gap-6">

              <!-- Encrypt Steps -->
              <div class="flex-1 space-y-3">
                <h3 class="text-sm font-semibold text-orange-600 dark:text-orange-400 uppercase tracking-wider flex items-center gap-2">
                  <Icon name="lock" class="w-4 h-4" />Encrypting
                </h3>
                <template v-if="encryptResult && encryptResult.steps">
                  <div
                    v-for="step in encryptResult.steps"
                    :key="step.number"
                    class="relative pl-8"
                  >
                    <div class="absolute left-0 top-1 w-6 h-6 rounded-full bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 text-xs font-bold flex items-center justify-center border border-orange-300 dark:border-orange-700">
                      {{ step.number }}
                    </div>
                    <div v-if="step.number < encryptResult.steps.length" class="absolute left-[11px] top-7 w-px h-6 bg-orange-200 dark:bg-orange-800"></div>

                    <div class="rounded-lg border border-orange-100 dark:border-orange-900/50 bg-orange-50/50 dark:bg-orange-900/10 p-3 space-y-2">
                      <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">{{ step.title }}</p>
                      <p class="text-xs text-gray-500 dark:text-gray-400">{{ step.description }}</p>
                      <div v-if="step.input" class="space-y-1">
                        <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Input:</span>
                        <code class="block text-xs bg-white dark:bg-gray-900 rounded px-2 py-1 border border-gray-200 dark:border-gray-700 truncate font-mono">{{ step.input }}</code>
                      </div>
                      <div class="space-y-1">
                        <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Output:</span>
                        <code :class="['block text-xs bg-white dark:bg-gray-900 rounded px-2 py-1 border border-gray-200 dark:border-gray-700 font-mono text-orange-700 dark:text-orange-300', step.number === 3 ? 'break-all whitespace-pre-wrap' : 'truncate']">{{ step.output }}</code>
                      </div>
                    </div>
                  </div>
                </template>
                <div v-else class="text-sm text-gray-400 italic">Encrypt a message to see the steps.</div>
              </div>

              <!-- Transmission arrow -->
              <div class="flex items-center justify-center lg:flex-col gap-2 my-2 lg:my-0">
                <div class="hidden lg:block w-px flex-1 bg-gradient-to-b from-orange-300 to-amber-300 dark:from-orange-700 dark:to-amber-700"></div>
                <div class="rounded-full bg-gradient-to-r from-orange-500 to-amber-500 text-white text-xs font-bold px-3 py-2 text-center whitespace-nowrap shadow-md">
                  🔐 Transmit<br class="hidden lg:block">Ciphertext
                </div>
                <div class="hidden lg:block w-px flex-1 bg-gradient-to-b from-orange-300 to-amber-300 dark:from-orange-700 dark:to-amber-700"></div>
              </div>

              <!-- Decrypt Steps -->
              <div class="flex-1 space-y-3">
                <h3 class="text-sm font-semibold text-amber-600 dark:text-amber-400 uppercase tracking-wider flex items-center gap-2">
                  <Icon name="unlock" class="w-4 h-4" />Decrypting
                </h3>
                <template v-if="decryptResult && decryptResult.success && decryptResult.steps">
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
                          : 'bg-amber-100 dark:bg-amber-900/40 text-amber-600 dark:text-amber-400 border-amber-300 dark:border-amber-700',
                      ]"
                    >
                      {{ step.number }}
                    </div>
                    <div v-if="step.number < decryptResult.steps.length" class="absolute left-[11px] top-7 w-px h-6 bg-amber-200 dark:bg-amber-800"></div>

                    <div
                      :class="[
                        'rounded-lg border p-3 space-y-2',
                        step.number === 3
                          ? 'border-green-200 dark:border-green-900/50 bg-green-50/50 dark:bg-green-900/10'
                          : 'border-amber-100 dark:border-amber-900/50 bg-amber-50/50 dark:bg-amber-900/10',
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
                              : 'bg-white dark:bg-gray-900 border-gray-200 dark:border-gray-700 text-amber-700 dark:text-amber-300 truncate',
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

      <!-- Notifications -->
      <Transition name="slide-down">
        <div v-if="errorMsg" class="rounded-lg border border-red-200 bg-red-50 dark:bg-red-900/20 dark:border-red-800 p-4">
          <div class="flex items-start gap-3">
            <Icon name="alert-circle" class="w-5 h-5 text-red-600 dark:text-red-400 mt-0.5" />
            <div class="flex-1">
              <p class="text-sm text-red-700 dark:text-red-400">{{ errorMsg }}</p>
            </div>
            <Button variant="ghost" size="sm" class="h-8 w-8 p-0 text-red-600" @click="errorMsg = null">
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
import { ref, computed, watch } from 'vue';
import { Head } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AppLayout from '@/layouts/AppLayout.vue';
import Card from '@/components/shadcn/ui/card/Card.vue';
import CardHeader from '@/components/shadcn/ui/card/CardHeader.vue';
import CardContent from '@/components/shadcn/ui/card/CardContent.vue';
import CardTitle from '@/components/shadcn/ui/card/CardTitle.vue';
import CardDescription from '@/components/shadcn/ui/card/CardDescription.vue';
import Button from '@/components/shadcn/ui/button/Button.vue';
import Textarea from '@/components/shadcn/ui/textarea/Textarea.vue';
import Separator from '@/components/shadcn/ui/separator/Separator.vue';
import Icon from '@/components/Icon.vue';

defineOptions({ layout: AppLayout });

// ─── Types ────────────────────────────────────────────────────────────────────

type AesMode    = 'CBC' | 'ECB' | 'CTR' | 'GCM';
type PadKind    = 'PKCS7' | 'NONE';
type MatFmt     = 'hex' | 'base64' | 'plaintext';
type OutFmt     = 'base64' | 'hex';
type DecOutFmt  = 'plaintext' | 'base64';
type Step       = { number: number; title: string; description: string; input?: string; output: string };

// ─── Shared Key Generator state ───────────────────────────────────────────────

const sharedKeySize = ref<128 | 192 | 256>(128);
const sharedMode    = ref<AesMode>('CBC');
const generatedKey  = ref('');
const generatedIv   = ref('');

// ─── Encrypt state ────────────────────────────────────────────────────────────

const encryptPlaintext    = ref('Hello Saaz Academy');
const encryptKey          = ref('');
const encryptIv           = ref('');
const encryptKeySize      = ref<128 | 192 | 256>(128);
const encryptMode         = ref<AesMode>('CBC');
const encryptPadding      = ref<PadKind>('PKCS7');
const encryptKeyFormat    = ref<MatFmt>('hex');
const encryptIvFormat     = ref<MatFmt>('hex');
const encryptOutputFormat = ref<OutFmt>('base64');
const loadingEncrypt      = ref(false);
const encryptResult       = ref<null | {
  ciphertext: string;
  ciphertext_base64: string;
  ciphertext_hex: string;
  steps: Step[];
}>(null);

const encryptCiphertextDisplay = computed(() =>
  encryptOutputFormat.value === 'hex'
    ? (encryptResult.value?.ciphertext_hex ?? '')
    : (encryptResult.value?.ciphertext_base64 ?? ''),
);

// ─── Decrypt state ────────────────────────────────────────────────────────────

const decryptCiphertext       = ref('');
const decryptCiphertextFormat = ref<OutFmt>('base64');
const decryptKey              = ref('');
const decryptIv               = ref('');
const decryptKeySize          = ref<128 | 192 | 256>(128);
const decryptMode             = ref<AesMode>('CBC');
const decryptPadding          = ref<PadKind>('PKCS7');
const decryptKeyFormat        = ref<MatFmt>('hex');
const decryptIvFormat         = ref<MatFmt>('hex');
const decryptOutputFormat     = ref<DecOutFmt>('plaintext');
const loadingDecrypt          = ref(false);
const isTampered              = ref(false);
const decryptResult           = ref<null | {
  success: boolean;
  message?: string;
  plaintext: string;
  plaintext_base64: string;
  steps: Step[];
}>(null);

const decryptPlaintextDisplay = computed(() =>
  decryptOutputFormat.value === 'base64'
    ? (decryptResult.value?.plaintext_base64 ?? '')
    : (decryptResult.value?.plaintext ?? ''),
);

// ─── Notifications ────────────────────────────────────────────────────────────

const errorMsg   = ref<string | null>(null);
const successMsg = ref<string | null>(null);

const showError = (msg: string) => {
  errorMsg.value = msg;
  setTimeout(() => { errorMsg.value = null; }, 10000);
};
const showSuccess = (msg: string) => {
  successMsg.value = msg;
  setTimeout(() => { successMsg.value = null; }, 5000);
};

// ─── Mode watchers ────────────────────────────────────────────────────────────

const setEncryptMode = (m: AesMode) => {
  encryptMode.value = m;
  if (m === 'CTR' || m === 'GCM') encryptPadding.value = 'NONE';
};
const setDecryptMode = (m: AesMode) => {
  decryptMode.value = m;
  if (m === 'CTR' || m === 'GCM') decryptPadding.value = 'NONE';
};
const setSharedMode = (m: AesMode) => {
  sharedMode.value = m;
};

// ─── Helpers ──────────────────────────────────────────────────────────────────

const bytesToHex = (arr: Uint8Array): string =>
  Array.from(arr).map((b) => b.toString(16).padStart(2, '0')).join('');

const randomBytes = (n: number): Uint8Array => {
  const arr = new Uint8Array(n);
  crypto.getRandomValues(arr);
  return arr;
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

// ─── Key/IV Generation ────────────────────────────────────────────────────────

const fillEncryptKey = () => {
  const raw = randomBytes(encryptKeySize.value / 8);
  encryptKey.value = encryptKeyFormat.value === 'hex' ? bytesToHex(raw) : btoa(String.fromCharCode(...raw));
};

const fillEncryptIv = () => {
  const raw = randomBytes(16);
  encryptIv.value = encryptIvFormat.value === 'hex' ? bytesToHex(raw) : btoa(String.fromCharCode(...raw));
};

const generateKeyAndIv = () => {
  const keyRaw = randomBytes(sharedKeySize.value / 8);
  const ivRaw  = randomBytes(16);
  generatedKey.value = bytesToHex(keyRaw);
  generatedIv.value  = bytesToHex(ivRaw);
  // Auto-prefill both panels
  encryptKeySize.value = sharedKeySize.value;
  decryptKeySize.value = sharedKeySize.value;
  setEncryptMode(sharedMode.value);
  setDecryptMode(sharedMode.value);
  encryptKey.value        = generatedKey.value;
  encryptKeyFormat.value  = 'hex';
  decryptKey.value        = generatedKey.value;
  decryptKeyFormat.value  = 'hex';
  if (sharedMode.value !== 'ECB') {
    encryptIv.value       = generatedIv.value;
    encryptIvFormat.value = 'hex';
    decryptIv.value       = generatedIv.value;
    decryptIvFormat.value = 'hex';
  }
  showSuccess(`AES-${sharedKeySize.value} key and IV generated and pre-filled in both panels.`);
};

const prefillKey = () => {
  encryptKey.value       = generatedKey.value;
  encryptKeyFormat.value = 'hex';
  decryptKey.value       = generatedKey.value;
  decryptKeyFormat.value = 'hex';
  showSuccess('Key pre-filled in both panels.');
};

const prefillIv = () => {
  encryptIv.value       = generatedIv.value;
  encryptIvFormat.value = 'hex';
  decryptIv.value       = generatedIv.value;
  decryptIvFormat.value = 'hex';
  showSuccess('IV pre-filled in both panels.');
};

// ─── Encryption ───────────────────────────────────────────────────────────────

const performEncryption = async () => {
  if (!encryptPlaintext.value.trim()) { showError('Please enter a message.'); return; }
  if (!encryptKey.value.trim())       { showError('Please enter or generate a key.'); return; }

  loadingEncrypt.value = true;
  errorMsg.value       = null;
  encryptResult.value  = null;

  try {
    const res  = await post('tools.aes.encrypt', {
      plaintext:     encryptPlaintext.value,
      key:           encryptKey.value,
      key_format:    encryptKeyFormat.value,
      iv:            encryptMode.value === 'ECB' ? '' : encryptIv.value,
      iv_format:     encryptIvFormat.value,
      key_size:      encryptKeySize.value,
      mode:          encryptMode.value,
      padding:       encryptPadding.value,
      output_format: encryptOutputFormat.value,
    });
    const data = await res.json();
    if (!res.ok || !data.success) throw new Error(data.message || data.errors?.key?.[0] || data.errors?.iv?.[0] || 'Encryption failed.');
    encryptResult.value = data.data;
    showSuccess('Message encrypted successfully.');
  } catch (e) {
    showError(e instanceof Error ? e.message : 'Encryption failed.');
  } finally {
    loadingEncrypt.value = false;
  }
};

// ─── Send to Decrypt ─────────────────────────────────────────────────────────

const sendToDecrypt = () => {
  if (!encryptResult.value) return;
  decryptCiphertext.value       = encryptCiphertextDisplay.value;
  decryptCiphertextFormat.value = encryptOutputFormat.value;
  decryptMode.value             = encryptMode.value;
  decryptPadding.value          = encryptPadding.value;
  decryptKeySize.value          = encryptKeySize.value;
  decryptKey.value              = encryptKey.value;
  decryptKeyFormat.value        = encryptKeyFormat.value;
  decryptIv.value               = encryptIv.value;
  decryptIvFormat.value         = encryptIvFormat.value;
  isTampered.value              = false;
  decryptResult.value           = null;
  showSuccess('Ciphertext and parameters sent to Decryptor panel.');
};

// ─── Tamper ───────────────────────────────────────────────────────────────────

const tamperCiphertext = () => {
  if (!decryptCiphertext.value) return;
  const chars = decryptCiphertext.value.split('');
  const idx   = Math.floor(chars.length / 2);
  chars[idx]  = chars[idx] === 'A' ? 'B' : 'A';
  decryptCiphertext.value = chars.join('');
  isTampered.value        = true;
  decryptResult.value     = null;
  showError('Ciphertext tampered! Decryption will fail — AES integrity check demonstrates the importance of authenticated modes (GCM).');
};

// ─── Decryption ───────────────────────────────────────────────────────────────

const performDecryption = async () => {
  if (!decryptCiphertext.value.trim()) { showError('Please enter ciphertext.'); return; }
  if (!decryptKey.value.trim())        { showError('Please enter the decryption key.'); return; }

  loadingDecrypt.value = true;
  errorMsg.value       = null;
  decryptResult.value  = null;

  try {
    const res  = await post('tools.aes.decrypt', {
      ciphertext:        decryptCiphertext.value,
      ciphertext_format: decryptCiphertextFormat.value,
      key:               decryptKey.value,
      key_format:        decryptKeyFormat.value,
      iv:                decryptMode.value === 'ECB' ? '' : decryptIv.value,
      iv_format:         decryptIvFormat.value,
      key_size:          decryptKeySize.value,
      mode:              decryptMode.value,
      padding:           decryptPadding.value,
      output_format:     decryptOutputFormat.value,
    });
    const data = await res.json();
    if (!res.ok || !data.success) {
      decryptResult.value = { success: false, message: data.message || 'Decryption failed.', plaintext: '', plaintext_base64: '', steps: [] };
      return;
    }
    decryptResult.value = { success: true, ...data.data };
    showSuccess('Message decrypted successfully.');
  } catch (e) {
    decryptResult.value = { success: false, message: e instanceof Error ? e.message : 'Decryption failed.', plaintext: '', plaintext_base64: '', steps: [] };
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
