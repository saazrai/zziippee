<template>
   <Head>
      <title>JWT Generator, Decoder & Verifier | Saaz Academy</title>
      <meta name="description" content="Generate JWT tokens, decode them to see header and payload, verify signatures, and learn how JWT works with HS256 and RS256 algorithms." />
   </Head>

   <div class="space-y-6">

      <!-- Header -->
      <div>
         <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
            JWT Generator, Decoder & Verifier
         </h1>
         <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Learn how JSON Web Tokens work: generate tokens, decode them to see their structure, verify signatures, and understand what happens when tokens are tampered.
         </p>
      </div>

      <!-- Educational Info Banner -->
      <Card class="rounded-2xl bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800">
         <CardContent class="p-4">
            <div class="flex items-start gap-3">
               <Icon name="info" class="w-5 h-5 text-blue-600 dark:text-blue-400 mt-0.5" />
               <div class="space-y-2 text-sm text-gray-700 dark:text-gray-300">
                  <p><strong>What is JWT?</strong> A JSON Web Token is a compact, URL-safe way to transmit claims (data) between parties. It consists of three parts: <code class="bg-white dark:bg-gray-800 px-1 py-0.5 rounded border">header.payload.signature</code>.</p>
                  <p><strong>Why verification matters:</strong> Decoding a token only reveals its contents—it does NOT verify that the token is authentic. Always verify the signature before trusting any data in a JWT!</p>
                  <p><strong>HS256 vs RS256:</strong> HS256 uses a shared secret (symmetric), while RS256 uses a public/private key pair (asymmetric). RS256 is better for distributed systems.</p>
               </div>
            </div>
         </CardContent>
      </Card>

      <!-- ─── SECTION 1: GENERATOR ─────────────────────────── -->
      <Card class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700 border-l-4 border-l-blue-500">
         <CardHeader>
            <div class="flex items-center gap-2">
               <Icon name="key" class="w-5 h-5 text-blue-500" />
               <CardTitle>JWT Generator</CardTitle>
            </div>
            <CardDescription>Create JWT tokens with HS256 (shared secret) or RS256 (RSA key pair).</CardDescription>
         </CardHeader>
         <CardContent class="space-y-4">

            <!-- Algorithm Selection -->
            <div class="space-y-2">
               <label class="text-base font-medium text-gray-700 dark:text-gray-300">Algorithm</label>
               <div class="flex gap-2">
                  <Button
                     v-for="alg in ['HS256', 'RS256']"
                     :key="alg"
                     :variant="headerAlg === alg ? 'default' : 'outline'"
                     :class="headerAlg === alg ? 'bg-blue-600 hover:bg-blue-700 text-white' : ''"
                     @click="headerAlg = alg"
                  >
                     {{ alg === 'HS256' ? 'HS256 (Shared Secret)' : 'RS256 (RSA Public/Private)' }}
                  </Button>
               </div>
            </div>

            <!-- Payload Editor -->
            <div class="space-y-2">
               <div class="flex items-center justify-between">
                  <label class="text-base font-medium text-gray-700 dark:text-gray-300">Payload (Claims)</label>
                  <Button variant="ghost" size="sm" @click="loadExamplePayload">
                     <Icon name="refresh-cw" class="w-3 h-3 mr-1" />Load Example
                  </Button>
               </div>
               <Textarea
                  v-model="payloadJson"
                  placeholder='{"sub": "123456", "name": "Saaz User", "role": "student", "iat": 1234567890}'
                  rows="8"
                  class="font-mono text-xs resize-y"
               />
               <p class="text-xs text-gray-500 dark:text-gray-400">
                  Common claims: <code class="bg-gray-100 dark:bg-gray-700 px-1 rounded">sub</code> (subject), <code class="bg-gray-100 dark:bg-gray-700 px-1 rounded">name</code>, <code class="bg-gray-100 dark:bg-gray-700 px-1 rounded">iat</code> (issued at), <code class="bg-gray-100 dark:bg-gray-700 px-1 rounded">exp</code> (expiration)
               </p>
            </div>

            <!-- Secret / Key Input -->
            <template v-if="headerAlg === 'HS256'">
               <div class="space-y-2">
                  <label class="text-base font-medium text-gray-700 dark:text-gray-300">Shared Secret</label>
                  <div class="flex gap-2">
                     <input
                        type="password"
                        v-model="secret"
                        placeholder="Enter a secret key (min 8 characters)"
                        class="flex-1 rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                     />
                     <Button variant="outline" size="sm" @click="generateRandomSecret">
                        <Icon name="refresh-cw" class="w-3 h-3" /> Random
                     </Button>
                  </div>
                  <p class="text-xs text-amber-600 dark:text-amber-400">
                     <Icon name="alert-circle" class="w-3 h-3 inline mr-1" /> Keep your secret secure! Never share it in production.
                  </p>
               </div>
            </template>

            <template v-else>
               <div class="space-y-2">
                  <label class="text-base font-medium text-gray-700 dark:text-gray-300">RSA Private Key (PKCS8 PEM)</label>
                  <Textarea
                     v-model="privateKey"
                     placeholder="Paste your RSA private key here..."
                     rows="6"
                     class="font-mono text-xs"
                  />
                  <div class="flex gap-2">
                     <Button variant="outline" size="sm" @click="generateRS256Keys">
                        <Icon name="key" class="w-3 h-3 mr-1" /> Generate RSA Key Pair
                     </Button>
                     <Button
                        v-if="generatedPublicKey"
                        variant="outline"
                        size="sm"
                        @click="loadGeneratedPublicKey"
                     >
                        <Icon name="check" class="w-3 h-3 mr-1" /> Use Generated Key
                     </Button>
                  </div>
                  <p class="text-xs text-amber-600 dark:text-amber-400">
                     <Icon name="alert-triangle" class="w-3 h-3 inline mr-1" /> Keep your private key secure. You'll need the matching public key for verification.
                  </p>
               </div>
            </template>

            <Button
               :disabled="generatingToken"
               @click="generateToken"
               class="w-full bg-blue-600 hover:bg-blue-700 text-white"
            >
               <Icon v-if="generatingToken" name="loader-2" class="w-4 h-4 mr-2 animate-spin" />
               <Icon v-else name="hash" class="w-4 h-4 mr-2" />
               {{ generatingToken ? 'Generating…' : 'Generate JWT Token' }}
            </Button>

            <!-- Token Output -->
            <template v-if="generatedToken">
               <Separator />
               <div class="space-y-2">
                  <div class="flex items-center justify-between">
                     <label class="text-base font-medium text-gray-700 dark:text-gray-300">Generated JWT Token</label>
                     <div class="flex gap-2">
                        <Button variant="outline" size="sm" @click="copyToken('generated')">
                           <Icon :name="flash['copy-generated'] ? 'check' : 'copy'" class="w-3 h-3 mr-1" />
                           {{ flash['copy-generated'] ? 'Copied!' : 'Copy' }}
                        </Button>
                        <Button
                           variant="outline"
                           size="sm"
                           @click="tamperToken"
                           class="border-red-300 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20"
                        >
                           <Icon name="zap" class="w-3 h-3 mr-1" /> Tamper Token
                        </Button>
                     </div>
                  </div>
                  <Textarea
                     :model-value="generatedToken"
                     readonly
                     rows="3"
                     class="font-mono text-xs bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800"
                  />
                  <p class="text-xs text-green-600 dark:text-green-400">
                     <Icon name="check-circle" class="w-3 h-3 inline mr-1" /> Token generated successfully!
                  </p>
               </div>
            </template>

            <!-- Token Generation Steps -->
            <template v-if="tokenSteps.length > 0">
               <Separator />
               <div class="space-y-2">
                  <h3 class="text-sm font-semibold text-blue-600 dark:text-blue-400 uppercase tracking-wider">
                     Generation Steps
                  </h3>
                  <div v-for="step in tokenSteps" :key="step.number" class="relative pl-8">
                     <div class="absolute left-0 top-1 w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 text-xs font-bold flex items-center justify-center border border-blue-300 dark:border-blue-700">
                        {{ step.number }}
                     </div>
                     <div v-if="step.number < tokenSteps.length" class="absolute left-[11px] top-7 w-px h-6 bg-blue-200 dark:bg-blue-800"></div>
                     <div class="rounded-lg border border-blue-100 dark:border-blue-900/50 bg-blue-50/50 dark:bg-blue-900/10 p-3 space-y-2">
                        <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">{{ step.title }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ step.description }}</p>
                        <div class="space-y-1">
                           <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Input:</span>
                           <code class="block text-xs bg-white dark:bg-gray-900 rounded px-2 py-1 border border-gray-200 dark:border-gray-700 font-mono break-all">{{ step.input }}</code>
                        </div>
                        <div class="space-y-1">
                           <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Output:</span>
                           <code class="block text-xs bg-white dark:bg-gray-900 rounded px-2 py-1 border border-gray-200 dark:border-gray-700 font-mono text-blue-700 dark:text-blue-300 break-all">{{ step.output }}</code>
                        </div>
                     </div>
                  </div>
               </div>
            </template>
         </CardContent>
      </Card>

      <!-- ─── SECTION 2 + 3: DECODER + VERIFIER ────────────────── -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

         <!-- DECODER PANEL -->
         <Card class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700 border-l-4 border-l-cyan-500">
            <CardHeader>
               <div class="flex items-center gap-2">
                  <Icon name="decode-2" class="w-5 h-5 text-cyan-500" />
                  <CardTitle>JWT Decoder</CardTitle>
               </div>
               <CardDescription>Decode a JWT to see its header and payload (no signature verification).</CardDescription>
            </CardHeader>
            <CardContent class="space-y-4">

               <div class="space-y-2">
                  <label class="text-base font-medium text-gray-700 dark:text-gray-300">JWT Token</label>
                  <Textarea
                     v-model="decodeTokenInput"
                     placeholder="Paste a JWT token here..."
                     rows="3"
                     class="font-mono text-xs"
                  />
                  <Button
                     :disabled="decodingToken"
                     @click="decodeToken"
                     class="w-full bg-cyan-600 hover:bg-cyan-700 text-white"
                  >
                     <Icon v-if="decodingToken" name="loader-2" class="w-4 h-4 mr-2 animate-spin" />
                     <Icon v-else name="decode-2" class="w-4 h-4 mr-2" />
                     {{ decodingToken ? 'Decoding…' : 'Decode Token' }}
                  </Button>
               </div>

               <!-- Warning -->
               <div v-if="decodedData" class="rounded-lg border border-amber-200 dark:border-amber-800 bg-amber-50 dark:bg-amber-900/20 px-3 py-2">
                  <p class="text-xs text-amber-700 dark:text-amber-400 flex items-start gap-2">
                     <Icon name="alert-circle" class="w-4 h-4 mt-0.5 shrink-0" />
                     <span>{{ decodedData.warning || '⚠️ This does NOT verify signature. The token may be tampered!' }}</span>
                  </p>
               </div>

               <!-- Decoded Header -->
               <template v-if="decodedData?.header">
                  <Separator />
                  <div class="space-y-1">
                     <div class="flex items-center justify-between">
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Decoded Header</label>
                        <Button variant="outline" size="sm" @click="copyText(JSON.stringify(decodedData.header, null, 2), 'copy-header')">
                           <Icon :name="flash['copy-header'] ? 'check' : 'copy'" class="w-3 h-3 mr-1" />
                           {{ flash['copy-header'] ? 'Copied!' : 'Copy' }}
                        </Button>
                     </div>
                     <pre class="text-xs bg-gray-50 dark:bg-gray-900 rounded px-3 py-2 border border-gray-200 dark:border-gray-700 overflow-auto max-h-32 font-mono text-gray-700 dark:text-gray-300">{{ JSON.stringify(decodedData.header, null, 2) }}</pre>
                  </div>
               </template>

               <!-- Decoded Payload -->
               <template v-if="decodedData?.payload">
                  <Separator />
                  <div class="space-y-1">
                     <div class="flex items-center justify-between">
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Decoded Payload</label>
                        <Button variant="outline" size="sm" @click="copyText(JSON.stringify(decodedData.payload, null, 2), 'copy-payload')">
                           <Icon :name="flash['copy-payload'] ? 'check' : 'copy'" class="w-3 h-3 mr-1" />
                           {{ flash['copy-payload'] ? 'Copied!' : 'Copy' }}
                        </Button>
                     </div>
                     <pre class="text-xs bg-gray-50 dark:bg-gray-900 rounded px-3 py-2 border border-gray-200 dark:border-gray-700 overflow-auto max-h-48 font-mono text-gray-700 dark:text-gray-300">{{ JSON.stringify(decodedData.payload, null, 2) }}</pre>
                  </div>
               </template>

               <!-- Signature Preview -->
               <template v-if="decodedData?.signature">
                  <Separator />
                  <div class="space-y-1">
                     <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Signature (Raw)</label>
                     <code class="block text-xs bg-gray-50 dark:bg-gray-900 rounded px-3 py-2 border border-gray-200 dark:border-gray-700 font-mono truncate">{{ decodedData.signature }}</code>
                  </div>
               </template>
            </CardContent>
         </Card>

         <!-- VERIFIER PANEL -->
         <Card class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700 border-l-4 border-l-green-500">
            <CardHeader>
               <div class="flex items-center gap-2">
                  <Icon name="shield-check" class="w-5 h-5 text-green-500" />
                  <CardTitle>JWT Verifier</CardTitle>
               </div>
               <CardDescription>Verify the signature of a JWT token to ensure it hasn't been tampered with.</CardDescription>
            </CardHeader>
            <CardContent class="space-y-4">

               <div class="space-y-2">
                  <label class="text-base font-medium text-gray-700 dark:text-gray-300">JWT Token</label>
                  <Textarea
                     v-model="verifyTokenInput"
                     placeholder="Paste a JWT token to verify..."
                     rows="3"
                     class="font-mono text-xs"
                  />
                  <Button
                     variant="ghost"
                     size="sm"
                     class="p-0 h-auto text-cyan-600 hover:text-cyan-700 hover:underline"
                     @click="verifyTokenInput = generatedToken || ''"
                  >
                     Use Generated Token
                  </Button>
               </div>

               <div class="space-y-2">
                  <label class="text-base font-medium text-gray-700 dark:text-gray-300">Algorithm</label>
                  <div class="flex gap-2">
                     <Button
                        v-for="alg in ['HS256', 'RS256']"
                        :key="alg"
                        :variant="verifyAlg === alg ? 'default' : 'outline'"
                        size="sm"
                        :class="verifyAlg === alg ? 'bg-green-600 hover:bg-green-700 text-white' : ''"
                        @click="verifyAlg = alg"
                     >
                        {{ alg }}
                     </Button>
                  </div>
               </div>

               <!-- Secret / Public Key Input -->
               <template v-if="verifyAlg === 'HS256'">
                  <div class="space-y-2">
                     <label class="text-base font-medium text-gray-700 dark:text-gray-300">Shared Secret</label>
                     <input
                        type="password"
                        v-model="verifySecret"
                        placeholder="Enter the shared secret used to sign the token"
                        class="flex-1 rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                     />
                  </div>
               </template>

               <template v-else>
                  <div class="space-y-2">
                     <label class="text-base font-medium text-gray-700 dark:text-gray-300">RSA Public Key (X.509 PEM)</label>
                     <Textarea
                        v-model="verifyPublicKey"
                        placeholder="Paste the public key that matches the private key used to sign..."
                        rows="5"
                        class="font-mono text-xs"
                     />
                     <Button
                        v-if="generatedPublicKey"
                        variant="outline"
                        size="sm"
                        @click="verifyPublicKey = generatedPublicKey"
                     >
                        <Icon name="key" class="w-3 h-3 mr-1" /> Use Generated Public Key
                     </Button>
                  </div>
               </template>

               <Button
                  :disabled="verifyingToken"
                  @click="verifyToken"
                  class="w-full bg-green-600 hover:bg-green-700 text-white"
               >
                  <Icon v-if="verifyingToken" name="loader-2" class="w-4 h-4 mr-2 animate-spin" />
                  <Icon v-else name="shield-check" class="w-4 h-4 mr-2" />
                  {{ verifyingToken ? 'Verifying…' : 'Verify Signature' }}
               </Button>

               <!-- Verification Result -->
               <template v-if="verificationResult">
                  <Separator />
                  <div
                     :class="[
                        'rounded-lg border-2 p-4 text-center',
                        verificationResult.valid
                           ? 'border-green-400 bg-green-50 dark:bg-green-900/20'
                           : 'border-red-400 bg-red-50 dark:bg-red-900/20',
                     ]"
                  >
                     <div :class="['text-xl font-bold', verificationResult.valid ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400']">
                        {{ verificationResult.valid ? '✅ VALID TOKEN' : '❌ INVALID TOKEN' }}
                     </div>
                     <p :class="['text-sm mt-2', verificationResult.valid ? 'text-green-700 dark:text-green-400' : 'text-red-700 dark:text-red-400']">
                        {{ verificationResult.valid
                           ? 'Signature verified successfully. Token is authentic and untampered.'
                           : 'Signature verification failed. The token may have been tampered or the key is incorrect.' }}
                     </p>
                     <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                        Verified at: {{ verificationResult.verified_at }}
                     </p>
                  </div>

                  <!-- Verification Steps -->
                  <div class="space-y-2 mt-4">
                     <h3 class="text-sm font-semibold text-green-600 dark:text-green-400 uppercase tracking-wider">
                        Verification Steps
                     </h3>
                     <div v-for="step in verificationSteps" :key="step.number" class="relative pl-8">
                        <div class="absolute left-0 top-1 w-6 h-6 rounded-full bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 text-xs font-bold flex items-center justify-center border border-green-300 dark:border-green-700">
                           {{ step.number }}
                        </div>
                        <div v-if="step.number < verificationSteps.length" class="absolute left-[11px] top-7 w-px h-6 bg-green-200 dark:bg-green-800"></div>
                        <div class="rounded-lg border border-green-100 dark:border-green-900/50 bg-green-50/50 dark:bg-green-900/10 p-3 space-y-2">
                           <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">{{ step.title }}</p>
                           <p class="text-xs text-gray-500 dark:text-gray-400">{{ step.description }}</p>
                           <div class="space-y-1">
                              <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Input:</span>
                              <code class="block text-xs bg-white dark:bg-gray-900 rounded px-2 py-1 border border-gray-200 dark:border-gray-700 font-mono break-all">{{ step.input }}</code>
                           </div>
                           <div class="space-y-1">
                              <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Output:</span>
                              <code :class="['block text-xs rounded px-2 py-1 border font-mono', step.output.includes('valid') || step.output.includes('match') ? 'bg-green-50 dark:bg-green-900/20 border-green-200 dark:border-green-800 text-green-700 dark:text-green-300' : 'bg-white dark:bg-gray-900 border-gray-200 dark:border-gray-700 text-red-700 dark:text-red-300']">{{ step.output }}</code>
                           </div>
                        </div>
                     </div>
                  </div>
               </template>
            </CardContent>
         </Card>
      </div>

      <!-- ─── SECTION 4: TAMPER SIMULATION ──────────────────────── -->
      <Card v-if="generatedToken || decodeTokenInput" class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700 border-l-4 border-l-red-500">
         <CardHeader>
            <div class="flex items-center gap-2">
               <Icon name="zap" class="w-5 h-5 text-red-500" />
               <CardTitle>Tamper Simulation</CardTitle>
            </div>
            <CardDescription>See what happens when a JWT token is tampered with—signature verification will fail!</CardDescription>
         </CardHeader>
         <CardContent class="space-y-4">
            <div class="space-y-2">
               <label class="text-base font-medium text-gray-700 dark:text-gray-300">Token to Tamper</label>
               <select
                  v-model="tamperSource"
                  class="rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm"
               >
                  <option value="generated">Generated Token</option>
                  <option value="decoded">Decoded Token</option>
               </select>
               <Textarea
                  :model-value="tamperSource === 'generated' ? generatedToken : decodeTokenInput"
                  readonly
                  rows="2"
                  class="font-mono text-xs bg-gray-50 dark:bg-gray-900"
               />
            </div>

            <div class="space-y-2">
               <label class="text-base font-medium text-gray-700 dark:text-gray-300">Tamper Field</label>
               <div class="flex gap-2">
                  <input
                     type="text"
                     v-model="tamperField"
                     placeholder="Field name (e.g., role)"
                     class="flex-1 rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm"
                  />
                  <input
                     type="text"
                     v-model="tamperValue"
                     placeholder="New value (e.g., admin)"
                     class="flex-1 rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm"
                  />
                  <Button
                     :disabled="tamperingToken"
                     @click="tamperToken"
                     class="bg-red-600 hover:bg-red-700 text-white"
                  >
                     <Icon v-if="tamperingToken" name="loader-2" class="w-4 h-4 mr-2 animate-spin" />
                     <Icon v-else name="zap" class="w-4 h-4 mr-2" />
                     {{ tamperingToken ? 'Tampering…' : 'Tamper!' }}
                  </Button>
               </div>
            </div>

            <!-- Tampered Result -->
            <template v-if="tamperedResult">
               <Separator />
               <div class="rounded-lg border border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-900/20 p-4">
                  <div class="flex items-start gap-3">
                     <Icon name="alert-triangle" class="w-5 h-5 text-red-600 dark:text-red-400 mt-0.5" />
                     <div class="flex-1 space-y-2">
                        <p class="text-sm font-semibold text-red-700 dark:text-red-400">
                           ⚠️ Tampered Token Created
                        </p>
                        <p class="text-xs text-red-600 dark:text-red-400">
                           Original <code class="bg-red-100 dark:bg-red-800 px-1 rounded">{{ tamperedResult.original_value }}</code> → Tampered to <code class="bg-red-100 dark:bg-red-800 px-1 rounded">{{ tamperedResult.new_value }}</code>
                        </p>
                        <div class="space-y-1">
                           <label class="text-xs font-medium text-red-500 dark:text-red-400">Tampered Token:</label>
                           <Textarea
                              :model-value="tamperedResult.tampered_token"
                              readonly
                              rows="2"
                              class="font-mono text-xs bg-red-100 dark:bg-red-900/30 border-red-200 dark:border-red-800"
                           />
                        </div>
                        <p class="text-xs text-red-600 dark:text-red-400">
                           <strong>Try verifying this token!</strong> The signature will be invalid because the payload was changed after signing.
                        </p>
                     </div>
                  </div>
               </div>
            </template>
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

type Step = { number: number; title: string; description: string; input: string; output: string };
type DecodedData = {
   header: Record<string, unknown>;
   payload: Record<string, unknown>;
   signature?: string;
   warning?: string;
};
type VerificationResult = {
   valid: boolean;
   header: Record<string, unknown>;
   payload: Record<string, unknown>;
   algorithm: string;
   verified_at: string;
};

// Generator state
const headerAlg = ref<'HS256' | 'RS256'>('HS256');
const payloadJson = ref('');
const secret = ref('');
const privateKey = ref('');
const generatedPublicKey = ref('');
const generatingToken = ref(false);
const generatedToken = ref('');
const tokenSteps = ref<Step[]>([]);

// Decoder state
const decodeTokenInput = ref('');
const decodingToken = ref(false);
const decodedData = ref<DecodedData | null>(null);

// Verifier state
const verifyTokenInput = ref('');
const verifyAlg = ref<'HS256' | 'RS256'>('HS256');
const verifySecret = ref('');
const verifyPublicKey = ref('');
const verifyingToken = ref(false);
const verificationResult = ref<VerificationResult | null>(null);
const verificationSteps = ref<Step[]>([]);

// Tamper state
const tamperSource = ref<'generated' | 'decoded'>('generated');
const tamperField = ref('role');
const tamperValue = ref('admin');
const tamperingToken = ref(false);
const tamperedResult = ref<null | {
   tampered_token: string;
   original_payload: Record<string, unknown>;
   tampered_payload: Record<string, unknown>;
   tampered_field: string;
   original_value: unknown;
   new_value: string;
}>(null);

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

const csrfToken = () =>
   (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content ?? '';

const post = (routeName: string, body: Record<string, unknown>) =>
   fetch(route(routeName), {
      method:   'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken() },
      body:    JSON.stringify(body),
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

const copyToken = (type: 'generated') => {
   const token = type === 'generated' ? generatedToken.value : '';
   copyText(token, `copy-${type}`);
};

// ─── Payload Helpers ─────────────────────────────────────────────────────────

const loadExamplePayload = () => {
   const now = Math.floor(Date.now() / 1000);
   payloadJson.value = JSON.stringify({
      sub: '1234567890',
      name: 'Saaz User',
      role: 'student',
      iat: now,
      exp: now + 3600, // 1 hour
   }, 2);
};

const generateRandomSecret = () => {
   const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789_-';
   let secret = '';
   for (let i = 0; i < 32; i++) {
      secret += chars.charAt(Math.floor(Math.random() * chars.length));
   }
   secret.value = secret;
};

// ─── Token Generation ─────────────────────────────────────────────────────────

const generateToken = async () => {
   if (!payloadJson.value.trim()) {
      showError('Please enter a payload (JSON).');
      return;
   }

   // Validate JSON
   try {
      JSON.parse(payloadJson.value);
   } catch {
      showError('Invalid JSON payload. Please check your syntax.');
      return;
   }

   if (headerAlg.value === 'HS256' && !secret.value.trim()) {
      showError('Please enter a shared secret for HS256.');
      return;
   }

   if (headerAlg.value === 'RS256' && !privateKey.value.trim()) {
      showError('Please enter a private key for RS256.');
      return;
   }

   generatingToken.value = true;
   error.value = null;
   generatedToken.value = '';
   tokenSteps.value = [];

   try {
      const res = await post('tools.jwt.generate', {
         header_alg: headerAlg.value,
         payload: payloadJson.value,
         secret: headerAlg.value === 'HS256' ? secret.value : undefined,
         private_key: headerAlg.value === 'RS256' ? privateKey.value : undefined,
      });
      const data = await res.json();

      if (!res.ok || !data.success) {
         showError(data.message || 'Token generation failed.');
         return;
      }

      generatedToken.value = data.data.token;
      tokenSteps.value = data.data.steps;
      showSuccess('JWT token generated successfully!');
   } catch (e) {
      showError(e instanceof Error ? e.message : 'Token generation failed.');
   } finally {
      generatingToken.value = false;
   }
};

// ─── RSA Key Generation ─────────────────────────────────────────────────────

const generateRS256Keys = async () => {
   generatingToken.value = true;
   error.value = null;

   try {
      const res = await post('tools.jwt.generate-keys', { key_size: 2048 });
      const data = await res.json();

      if (!res.ok || !data.success) {
         showError(data.message || 'Key generation failed.');
         return;
      }

      generatedPublicKey.value = data.data.public_key;
      privateKey.value = data.data.private_key;
      showSuccess('RSA key pair generated successfully!');
   } catch (e) {
      showError(e instanceof Error ? e.message : 'Key generation failed.');
   } finally {
      generatingToken.value = false;
   }
};

const loadGeneratedPublicKey = () => {
   verifyPublicKey.value = generatedPublicKey.value;
   flashButton('use-pub-key');
};

// ─── Token Decoding ─────────────────────────────────────────────────────────

const decodeToken = async () => {
   if (!decodeTokenInput.value.trim()) {
      showError('Please enter a JWT token to decode.');
      return;
   }

   decodingToken.value = true;
   error.value = null;
   decodedData.value = null;

   try {
      const res = await post('tools.jwt.decode', {
         token: decodeTokenInput.value,
      });
      const data = await res.json();

      if (!res.ok || !data.success) {
         showError(data.message || 'Token decoding failed.');
         return;
      }

      decodedData.value = data.data;
   } catch (e) {
      showError(e instanceof Error ? e.message : 'Token decoding failed.');
   } finally {
      decodingToken.value = false;
   }
};

// ─── Token Verification ─────────────────────────────────────────────────────

const verifyToken = async () => {
   if (!verifyTokenInput.value.trim()) {
      showError('Please enter a JWT token to verify.');
      return;
   }

   if (verifyAlg.value === 'HS256' && !verifySecret.value.trim()) {
      showError('Please enter the shared secret for verification.');
      return;
   }

   if (verifyAlg.value === 'RS256' && !verifyPublicKey.value.trim()) {
      showError('Please enter the public key for verification.');
      return;
   }

   verifyingToken.value = true;
   error.value = null;
   verificationResult.value = null;
   verificationSteps.value = [];

   try {
      const res = await post('tools.jwt.verify', {
         token: verifyTokenInput.value,
         algorithm: verifyAlg.value,
         secret: verifyAlg.value === 'HS256' ? verifySecret.value : undefined,
         public_key: verifyAlg.value === 'RS256' ? verifyPublicKey.value : undefined,
      });
      const data = await res.json();

      if (!res.ok || !data.success) {
         showError(data.message || 'Token verification failed.');
         return;
      }

      verificationResult.value = data.data;
      verificationSteps.value = data.data.steps;
   } catch (e) {
      showError(e instanceof Error ? e.message : 'Token verification failed.');
   } finally {
      verifyingToken.value = false;
   }
};

// ─── Tamper Simulation ──────────────────────────────────────────────────────

const tamperToken = async () => {
   if (!tamperSource.value) {
      showError('No token to tamper with.');
      return;
   }

   const tokenToTamper = tamperSource.value === 'generated' ? generatedToken.value : decodeTokenInput.value;
   if (!tokenToTamper) {
      showError('No token to tamper with.');
      return;
   }

   if (!tamperField.value || !tamperValue.value) {
      showError('Please enter both a field name and new value.');
      return;
   }

   tamperingToken.value = true;
   tamperedResult.value = null;

   try {
      const res = await post('tools.jwt.tamper', {
         token: tokenToTamper,
         tamper_field: tamperField.value,
         tamper_value: tamperValue.value,
      });
      const data = await res.json();

      if (!res.ok || !data.success) {
         showError(data.message || 'Tampering failed.');
         return;
      }

      tamperedResult.value = data.data;
      showSuccess('Token tampered! Try verifying it to see the signature fail.');
   } catch (e) {
      showError(e instanceof Error ? e.message : 'Tampering failed.');
   } finally {
      tamperingToken.value = false;
   }
};

// ─── Initialize ─────────────────────────────────────────────────────────────

// Load example payload on mount
loadExamplePayload();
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
