<template>
    <Head>
        <title>JWT Decoder & Encoder | Saaz Academy</title>
        <meta
            name="description"
            content="Decode, validate, and verify JSON Web Tokens. Encode and sign JWTs with HS256, RS256, and other algorithms."
        />
    </Head>

    <div class="jwt-shell">
        <!-- ── Pill Tabs ─────────────────────────────────────────── -->
        <div class="mb-8 flex justify-center">
            <div class="inline-flex gap-1 rounded-full bg-gray-100 p-1 dark:bg-gray-800">
                <button
                    type="button"
                    @click="activeTab = 'encode'"
                    :class="[
                        'rounded-full px-6 py-2 text-sm font-semibold transition-all duration-150',
                        activeTab === 'encode'
                            ? 'bg-white text-gray-900 shadow-sm dark:bg-gray-700 dark:text-white'
                            : 'text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200',
                    ]"
                >
                    JWT Encoder
                </button>
                <button
                    type="button"
                    @click="activeTab = 'decode'"
                    :class="[
                        'rounded-full px-6 py-2 text-sm font-semibold transition-all duration-150',
                        activeTab === 'decode'
                            ? 'bg-white text-gray-900 shadow-sm dark:bg-gray-700 dark:text-white'
                            : 'text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200',
                    ]"
                >
                    JWT Decoder
                </button>
            </div>
        </div>

        <!-- ══════════════════════════════════════════════════════════
           DECODER TAB
      ══════════════════════════════════════════════════════════ -->
        <div v-if="activeTab === 'decode'">
            <!-- Controls bar -->
            <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <p class="text-sm text-gray-500 dark:text-gray-400">Paste a JWT below that you'd like to decode, validate, and verify.</p>
                <button
                    type="button"
                    @click="loadExampleDecoder"
                    class="shrink-0 text-sm font-semibold whitespace-nowrap text-gray-900 transition-colors hover:text-blue-600 dark:text-white dark:hover:text-blue-400"
                >
                    Example
                </button>
            </div>

            <!-- Two-column split -->
            <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-[45fr_55fr]">
                <!-- ── LEFT: Algorithm + Encoded Token ───────────────── -->
                <div>
                    <!-- Algorithm -->
                    <div class="mb-4 overflow-hidden rounded-xl border border-gray-200 shadow-sm dark:border-gray-700">
                        <div class="border-b border-gray-200 bg-gray-50 px-4 py-2.5 dark:border-gray-700 dark:bg-gray-800/60">
                            <span class="text-xs font-semibold tracking-wide text-gray-500 uppercase dark:text-gray-400">Algorithm</span>
                        </div>
                        <div class="space-y-3 bg-white p-4 dark:bg-gray-900">
                            <div class="flex flex-wrap gap-1.5">
                                <button
                                    type="button"
                                    v-for="alg in algorithmOptions"
                                    :key="alg.value"
                                    @click="verifyAlg = alg.value"
                                    :class="[
                                        'rounded-full border px-3 py-1 text-xs font-medium transition-colors',
                                        verifyAlg === alg.value
                                            ? 'border-blue-600 bg-blue-600 text-white'
                                            : 'border-gray-200 bg-white text-gray-600 hover:border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-400 dark:hover:border-gray-600',
                                    ]"
                                >
                                    {{ alg.label }}
                                </button>
                            </div>
                            <p class="text-xs text-gray-400 dark:text-gray-500">{{ algorithmDescriptions[verifyAlg] }}</p>
                        </div>
                    </div>

                    <h2 class="mb-2 text-sm font-semibold text-gray-900 dark:text-white">Encoded Token</h2>

                    <div class="overflow-hidden rounded-xl border border-gray-200 shadow-sm dark:border-gray-700">
                        <!-- Panel header -->
                        <div
                            class="flex items-center justify-between border-b border-gray-200 bg-gray-50 px-4 py-2.5 dark:border-gray-700 dark:bg-gray-800/60"
                        >
                            <span class="font-mono text-xs text-gray-400 select-none dark:text-gray-500">›_ JSON Web Token (JWT)</span>
                            <div class="flex items-center gap-0.5">
                                <button
                                    type="button"
                                    @click="copyText(decodeTokenInput, 'copy-decode-input')"
                                    :class="[
                                        'rounded-md p-1.5 transition-colors',
                                        flash['copy-decode-input']
                                            ? 'text-green-500'
                                            : 'text-gray-400 hover:bg-gray-200 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-200',
                                    ]"
                                    title="Copy token"
                                >
                                    <Icon :name="flash['copy-decode-input'] ? 'check' : 'copy'" class="h-3.5 w-3.5" />
                                </button>
                                <button
                                    type="button"
                                    @click="clearDecoder"
                                    class="rounded-md p-1.5 text-gray-400 transition-colors hover:bg-gray-200 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-200"
                                    title="Clear"
                                >
                                    <Icon name="delete" class="h-3.5 w-3.5" />
                                </button>
                            </div>
                        </div>

                        <!-- Colored token overlay input -->
                        <div class="relative" :style="{ backgroundColor: encoderTextareaBg }">
                            <!-- Actual textarea (behind, transparent text so color layer shows through) -->
                            <textarea
                                ref="decodeTextareaEl"
                                v-model="decodeTokenInput"
                                @input="handleDecodeInput"
                                placeholder="Paste a JWT token here..."
                                class="decode-overlay-textarea relative w-full resize-none p-4 font-mono text-sm leading-relaxed break-all placeholder:text-gray-300 focus:outline-none dark:placeholder:text-gray-600"
                                :style="{
                                    WebkitTextFillColor: decodeTokenInput.trim() ? 'transparent' : 'inherit',
                                    caretColor: '#6b7280',
                                    minHeight: '220px',
                                    background: 'transparent',
                                }"
                                rows="8"
                            />
                            <!-- Colored display layer on top (pointer-events-none so textarea captures clicks) -->
                            <div
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-0 p-4 font-mono text-sm leading-relaxed break-all whitespace-pre-wrap select-none"
                            >
                                <template v-if="decodeTokenInput.trim()">
                                    <span class="text-rose-500 dark:text-rose-400">{{ decodeJwtParts[0] }}</span
                                    ><span v-if="decodeJwtParts[1] !== undefined" class="text-gray-300 dark:text-gray-600">.</span
                                    ><span class="text-violet-500 dark:text-violet-400">{{ decodeJwtParts[1] }}</span
                                    ><span v-if="decodeJwtParts[2] !== undefined" class="text-gray-300 dark:text-gray-600">.</span
                                    ><span class="text-sky-400 dark:text-sky-300">{{ decodeJwtParts[2] }}</span>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Color legend -->
                    <div class="mt-2 flex items-center gap-4 px-1">
                        <span class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                            <span class="h-2 w-2 rounded-full bg-rose-500"></span>Header
                        </span>
                        <span class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                            <span class="h-2 w-2 rounded-full bg-violet-500"></span>Payload
                        </span>
                        <span class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                            <span class="h-2 w-2 rounded-full bg-sky-400"></span>Signature
                        </span>
                    </div>

                    <!-- Verification status badge -->
                    <div v-if="verificationResult" class="mt-3">
                        <div
                            :class="[
                                'flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium',
                                verificationResult.valid
                                    ? 'border border-green-200 bg-green-50 text-green-700 dark:border-green-800 dark:bg-green-900/20 dark:text-green-400'
                                    : 'border border-red-200 bg-red-50 text-red-700 dark:border-red-800 dark:bg-red-900/20 dark:text-red-400',
                            ]"
                        >
                            <Icon :name="verificationResult.valid ? 'shield-check' : 'shield-x'" class="h-4 w-4 shrink-0" />
                            {{ verificationResult.valid ? 'Signature verified — token is authentic.' : 'Invalid signature — token may be tampered.' }}
                        </div>
                    </div>
                </div>

                <!-- ── RIGHT: Decoded Sections ─────────────────────── -->
                <div class="space-y-4">
                    <!-- Decoded Header -->
                    <div>
                        <h2 class="mb-2 text-sm font-semibold text-gray-900 dark:text-white">Decoded Header</h2>
                        <div class="overflow-hidden rounded-xl border border-gray-200 shadow-sm dark:border-gray-700">
                            <div
                                class="flex items-center justify-between border-b border-gray-200 bg-gray-50 px-3 py-2 dark:border-gray-700 dark:bg-gray-800/60"
                            >
                                <div class="flex gap-1">
                                    <button
                                        type="button"
                                        @click="headerView = 'json'"
                                        :class="[
                                            'rounded-md px-3 py-1 text-xs font-medium transition-colors',
                                            headerView === 'json'
                                                ? 'bg-white text-gray-900 shadow-sm dark:bg-gray-700 dark:text-white'
                                                : 'text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200',
                                        ]"
                                    >
                                        JSON
                                    </button>
                                    <button
                                        type="button"
                                        @click="headerView = 'claims'"
                                        :class="[
                                            'rounded-md px-3 py-1 text-xs font-medium transition-colors',
                                            headerView === 'claims'
                                                ? 'bg-white text-gray-900 shadow-sm dark:bg-gray-700 dark:text-white'
                                                : 'text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200',
                                        ]"
                                    >
                                        Claims Breakdown
                                    </button>
                                </div>
                                <button
                                    type="button"
                                    @click="copyText(JSON.stringify(decodedData?.header ?? {}, null, 2), 'copy-dec-header')"
                                    :class="[
                                        'rounded-md p-1.5 transition-colors',
                                        flash['copy-dec-header']
                                            ? 'text-green-500'
                                            : 'text-gray-400 hover:bg-gray-200 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-200',
                                    ]"
                                    title="Copy"
                                >
                                    <Icon :name="flash['copy-dec-header'] ? 'check' : 'copy'" class="h-3.5 w-3.5" />
                                </button>
                            </div>
                            <div class="min-h-[80px] bg-white dark:bg-gray-900">
                                <template v-if="decodedData?.header">
                                    <pre
                                        v-if="headerView === 'json'"
                                        class="p-4 font-mono text-sm leading-relaxed"
                                        v-html="highlightJson(decodedData.header)"
                                    />
                                    <table v-else class="w-full border-collapse text-sm">
                                        <tbody>
                                            <tr
                                                v-for="(value, key) in decodedData.header"
                                                :key="String(key)"
                                                class="border-b border-gray-100 last:border-0 dark:border-gray-800"
                                            >
                                                <td class="w-24 px-4 py-3 align-top font-mono text-gray-700 dark:text-gray-300">{{ key }}</td>
                                                <td class="w-32 px-3 py-3 align-top text-gray-900 dark:text-gray-100">
                                                    {{ typeof value === 'object' ? JSON.stringify(value) : String(value) }}
                                                </td>
                                                <td
                                                    class="px-3 py-3 align-top text-xs leading-relaxed text-gray-500 dark:text-gray-400"
                                                    v-if="claimsMeta[String(key)]"
                                                >
                                                    {{ claimsMeta[String(key)].description }}
                                                    <a
                                                        :href="claimsMeta[String(key)].rfcUrl"
                                                        target="_blank"
                                                        rel="noopener"
                                                        class="whitespace-nowrap text-gray-700 underline hover:text-blue-600 dark:text-gray-300 dark:hover:text-blue-400"
                                                        >Learn more</a
                                                    >
                                                </td>
                                                <td v-else class="px-3 py-3 align-top" />
                                            </tr>
                                        </tbody>
                                    </table>
                                </template>
                                <p v-else class="p-4 text-sm text-gray-300 italic dark:text-gray-600">Awaiting token…</p>
                            </div>
                        </div>
                    </div>

                    <!-- Decoded Payload -->
                    <div>
                        <h2 class="mb-2 text-sm font-semibold text-gray-900 dark:text-white">Decoded Payload</h2>
                        <div class="overflow-hidden rounded-xl border border-gray-200 shadow-sm dark:border-gray-700">
                            <div
                                class="flex items-center justify-between border-b border-gray-200 bg-gray-50 px-3 py-2 dark:border-gray-700 dark:bg-gray-800/60"
                            >
                                <div class="flex gap-1">
                                    <button
                                        type="button"
                                        @click="payloadView = 'json'"
                                        :class="[
                                            'rounded-md px-3 py-1 text-xs font-medium transition-colors',
                                            payloadView === 'json'
                                                ? 'bg-white text-gray-900 shadow-sm dark:bg-gray-700 dark:text-white'
                                                : 'text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200',
                                        ]"
                                    >
                                        JSON
                                    </button>
                                    <button
                                        type="button"
                                        @click="payloadView = 'claims'"
                                        :class="[
                                            'rounded-md px-3 py-1 text-xs font-medium transition-colors',
                                            payloadView === 'claims'
                                                ? 'bg-white text-gray-900 shadow-sm dark:bg-gray-700 dark:text-white'
                                                : 'text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200',
                                        ]"
                                    >
                                        Claims Breakdown
                                    </button>
                                </div>
                                <button
                                    type="button"
                                    @click="copyText(JSON.stringify(decodedData?.payload ?? {}, null, 2), 'copy-dec-payload')"
                                    :class="[
                                        'rounded-md p-1.5 transition-colors',
                                        flash['copy-dec-payload']
                                            ? 'text-green-500'
                                            : 'text-gray-400 hover:bg-gray-200 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-200',
                                    ]"
                                    title="Copy"
                                >
                                    <Icon :name="flash['copy-dec-payload'] ? 'check' : 'copy'" class="h-3.5 w-3.5" />
                                </button>
                            </div>
                            <div class="min-h-[80px] bg-white dark:bg-gray-900">
                                <template v-if="decodedData?.payload">
                                    <pre
                                        v-if="payloadView === 'json'"
                                        class="p-4 font-mono text-sm leading-relaxed"
                                        v-html="highlightJson(decodedData.payload)"
                                    />
                                    <div v-else>
                                        <table class="w-full border-collapse text-sm">
                                            <tbody>
                                                <tr
                                                    v-for="(value, key) in decodedData.payload"
                                                    :key="String(key)"
                                                    class="border-b border-gray-100 last:border-0 dark:border-gray-800"
                                                >
                                                    <td class="w-20 px-4 py-3 align-top font-mono text-gray-700 dark:text-gray-300">{{ key }}</td>
                                                    <td class="w-52 px-3 py-3 align-top text-gray-900 dark:text-gray-100">
                                                        <!-- Date claims: show raw + human-readable -->
                                                        <template v-if="claimsMeta[String(key)]?.isDate">
                                                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ Number(value) }}</span>
                                                            <span class="mt-0.5 block text-xs"
                                                                >({{ new Date(Number(value) * 1000).toString() }})</span
                                                            >
                                                            <template v-if="String(key) === 'exp'">
                                                                <span
                                                                    v-if="Number(value) < Date.now() / 1000"
                                                                    class="mt-1 inline-block rounded bg-red-50 px-1.5 py-0.5 text-xs font-medium text-red-500 dark:bg-red-900/20"
                                                                    >Expired</span
                                                                >
                                                                <span
                                                                    v-else
                                                                    class="mt-1 inline-block rounded bg-green-50 px-1.5 py-0.5 text-xs font-medium text-green-600 dark:bg-green-900/20 dark:text-green-400"
                                                                    >Valid</span
                                                                >
                                                            </template>
                                                        </template>
                                                        <template v-else>
                                                            {{ typeof value === 'object' ? JSON.stringify(value) : String(value) }}
                                                        </template>
                                                    </td>
                                                    <td
                                                        class="px-3 py-3 align-top text-xs leading-relaxed text-gray-500 dark:text-gray-400"
                                                        v-if="claimsMeta[String(key)]"
                                                    >
                                                        {{ claimsMeta[String(key)].description }}
                                                        <a
                                                            :href="claimsMeta[String(key)].rfcUrl"
                                                            target="_blank"
                                                            rel="noopener"
                                                            class="whitespace-nowrap text-gray-700 underline hover:text-blue-600 dark:text-gray-300 dark:hover:text-blue-400"
                                                            >Learn more</a
                                                        >
                                                    </td>
                                                    <td v-else class="px-3 py-3 align-top" />
                                                </tr>
                                            </tbody>
                                        </table>
                                        <!-- NumericDate footer note -->
                                        <div
                                            v-if="hasDateClaims(decodedData.payload)"
                                            class="border-t border-gray-100 px-4 py-2.5 text-xs text-gray-500 dark:border-gray-800 dark:text-gray-400"
                                        >
                                            This value must be a
                                            <a
                                                href="https://datatracker.ietf.org/doc/html/rfc7519#section-2"
                                                target="_blank"
                                                rel="noopener"
                                                class="rounded bg-gray-100 px-1 py-0.5 font-mono text-[11px] text-gray-700 underline hover:text-blue-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:text-blue-400"
                                                >NumericDate</a
                                            >
                                            type, representing seconds.
                                        </div>
                                    </div>
                                </template>
                                <p v-else class="p-4 text-sm text-gray-300 italic dark:text-gray-600">Awaiting token…</p>
                            </div>
                        </div>
                    </div>

                    <!-- JWT Signature Verification -->
                    <div>
                        <div class="mb-2 flex items-start justify-between">
                            <div>
                                <h2 class="text-sm font-semibold text-gray-900 dark:text-white">
                                    JWT Signature Verification
                                    <span class="font-normal text-gray-400 dark:text-gray-500">(Optional)</span>
                                </h2>
                                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Enter the secret or public key used to sign the JWT:</p>
                            </div>
                        </div>

                        <div class="overflow-hidden rounded-xl border border-gray-200 shadow-sm dark:border-gray-700">
                            <!-- Panel header -->
                            <div
                                class="flex items-center justify-between border-b border-gray-200 bg-gray-50 px-4 py-2.5 dark:border-gray-700 dark:bg-gray-800/60"
                            >
                                <span class="font-mono text-xs text-gray-400 select-none dark:text-gray-500">
                                    {{ !verifyAlg.startsWith('HS') ? '›_ Public Key (X.509 PEM)' : '›_ Secret' }}
                                </span>
                                <div class="flex items-center gap-2">
                                    <button
                                        type="button"
                                        @click="copyText(verifyAlg === 'RS256' ? verifyPublicKey : verifySecret, 'copy-verify-secret')"
                                        :class="[
                                            'rounded-md p-1.5 transition-colors',
                                            flash['copy-verify-secret']
                                                ? 'text-green-500'
                                                : 'text-gray-400 hover:bg-gray-200 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-200',
                                        ]"
                                        title="Copy"
                                    >
                                        <Icon :name="flash['copy-verify-secret'] ? 'check' : 'copy'" class="h-3.5 w-3.5" />
                                    </button>
                                    <button
                                        type="button"
                                        :disabled="verifyingToken"
                                        @click="runVerify"
                                        class="text-xs font-semibold text-blue-600 transition-colors hover:text-blue-800 disabled:opacity-40 dark:text-blue-400 dark:hover:text-blue-300"
                                    >
                                        {{ verifyingToken ? 'Verifying…' : 'Verify' }}
                                    </button>
                                </div>
                            </div>
                            <!-- Secret / Public Key input -->
                            <div class="bg-white p-4 dark:bg-gray-900">
                                <input
                                    v-if="verifyAlg.startsWith('HS')"
                                    type="text"
                                    v-model="verifySecret"
                                    placeholder="zziippee-super-secret-jwt-key-32"
                                    class="w-full font-mono text-sm text-gray-900 placeholder:text-gray-300 focus:outline-none dark:text-gray-100 dark:placeholder:text-gray-600"
                                    style="background: transparent !important"
                                />
                                <textarea
                                    v-else-if="!verifyAlg.startsWith('HS')"
                                    v-model="verifyPublicKey"
                                    placeholder="-----BEGIN PUBLIC KEY-----&#10;..."
                                    rows="5"
                                    class="w-full resize-none font-mono text-xs text-gray-900 placeholder:text-gray-300 focus:outline-none dark:text-gray-100 dark:placeholder:text-gray-600"
                                    style="background: transparent !important"
                                />
                                <div v-if="generatedPublicKey && verifyAlg === 'RS256'" class="mt-2">
                                    <button
                                        type="button"
                                        @click="
                                            verifyPublicKey = generatedPublicKey;
                                            flashButton('used-gen-pubkey');
                                        "
                                        :class="[
                                            'text-xs font-medium transition-colors',
                                            flash['used-gen-pubkey'] ? 'text-green-500' : 'text-blue-600 hover:underline dark:text-blue-400',
                                        ]"
                                    >
                                        {{ flash['used-gen-pubkey'] ? '✓ Applied generated public key' : '↓ Use generated public key' }}
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Verification steps (collapsible) -->
                        <template v-if="verificationResult && verificationSteps.length > 0">
                            <div class="mt-3">
                                <button
                                    type="button"
                                    @click="showVerifySteps = !showVerifySteps"
                                    class="flex items-center gap-1 text-xs font-medium text-gray-500 transition-colors hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
                                >
                                    <Icon :name="showVerifySteps ? 'chevron-up' : 'chevron-right'" class="h-3.5 w-3.5" />
                                    {{ showVerifySteps ? 'Hide' : 'Show' }} verification steps
                                </button>
                                <Transition name="slide-down">
                                    <div v-if="showVerifySteps" class="mt-2 space-y-2">
                                        <div v-for="step in verificationSteps" :key="step.number" class="relative pl-7">
                                            <div
                                                class="absolute top-0.5 left-0 flex h-5 w-5 items-center justify-center rounded-full border border-green-300 bg-green-100 text-[10px] font-bold text-green-600 dark:border-green-700 dark:bg-green-900/40 dark:text-green-400"
                                            >
                                                {{ step.number }}
                                            </div>
                                            <div
                                                class="space-y-1.5 rounded-lg border border-gray-100 bg-gray-50 p-2.5 dark:border-gray-800 dark:bg-gray-900/50"
                                            >
                                                <p class="text-xs font-semibold text-gray-800 dark:text-gray-200">{{ step.title }}</p>
                                                <code
                                                    :class="[
                                                        'block rounded border px-2 py-1 font-mono text-xs break-all',
                                                        step.output.includes('valid') || step.output.includes('match')
                                                            ? 'border-green-200 bg-green-50 text-green-700 dark:border-green-800 dark:bg-green-900/20 dark:text-green-300'
                                                            : 'border-gray-200 bg-white text-red-700 dark:border-gray-700 dark:bg-gray-900 dark:text-red-300',
                                                    ]"
                                                    >{{ step.output }}</code
                                                >
                                            </div>
                                        </div>
                                    </div>
                                </Transition>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- ══════════════════════════════════════════════════════════
           ENCODER TAB
      ══════════════════════════════════════════════════════════ -->
        <div v-if="activeTab === 'encode'">
            <!-- Controls bar -->
            <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <p class="text-sm text-gray-500 dark:text-gray-400">Build and sign a JWT token with a header, payload, and secret key.</p>
                <button
                    type="button"
                    @click="
                        loadExamplePayload();
                        loadExampleHeader();
                    "
                    class="shrink-0 text-sm font-semibold whitespace-nowrap text-gray-900 transition-colors hover:text-blue-600 dark:text-white dark:hover:text-blue-400"
                >
                    Load example
                </button>
            </div>

            <!-- Two-column split -->
            <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-2">
                <!-- ── LEFT: Token Builder ─────────────────────────── -->
                <div class="space-y-4">
                    <!-- Algorithm -->
                    <div class="overflow-hidden rounded-xl border border-gray-200 shadow-sm dark:border-gray-700">
                        <div class="border-b border-gray-200 bg-gray-50 px-4 py-2.5 dark:border-gray-700 dark:bg-gray-800/60">
                            <span class="text-xs font-semibold tracking-wide text-gray-500 uppercase dark:text-gray-400">Algorithm</span>
                        </div>
                        <div class="space-y-3 bg-white p-4 dark:bg-gray-900">
                            <div class="flex flex-wrap gap-1.5">
                                <button
                                    type="button"
                                    v-for="alg in algorithmOptions"
                                    :key="alg.value"
                                    @click="headerAlg = alg.value"
                                    :class="[
                                        'rounded-full border px-3 py-1 text-xs font-medium transition-colors',
                                        headerAlg === alg.value
                                            ? 'border-blue-600 bg-blue-600 text-white'
                                            : 'border-gray-200 bg-white text-gray-600 hover:border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-400 dark:hover:border-gray-600',
                                    ]"
                                >
                                    {{ alg.label }}
                                </button>
                            </div>
                            <p class="text-xs text-gray-400 dark:text-gray-500">{{ algorithmDescriptions[headerAlg] }}</p>
                        </div>
                    </div>

                    <!-- Header -->
                    <div class="overflow-hidden rounded-xl border border-gray-200 shadow-sm dark:border-gray-700">
                        <div
                            class="flex items-center justify-between border-b border-gray-200 bg-gray-50 px-4 py-2.5 dark:border-gray-700 dark:bg-gray-800/60"
                        >
                            <span class="font-mono text-xs text-gray-400 select-none dark:text-gray-500">›_ Header</span>
                            <button
                                type="button"
                                @click="loadExampleHeader"
                                class="text-xs font-medium text-blue-600 hover:underline dark:text-blue-400"
                            >
                                Reset
                            </button>
                        </div>
                        <div class="relative overflow-hidden" :style="{ backgroundColor: encoderTextareaBg }">
                            <textarea
                                ref="headerTextareaEl"
                                v-model="headerJson"
                                placeholder='{"alg": "HS256", "typ": "JWT"}'
                                rows="4"
                                class="encoder-textarea relative w-full resize-none p-4 font-mono text-sm leading-relaxed placeholder:text-gray-300 focus:outline-none dark:placeholder:text-gray-600"
                                :style="{
                                    WebkitTextFillColor: headerJson.trim() ? 'transparent' : 'inherit',
                                    caretColor: '#6b7280',
                                    minHeight: '120px',
                                    background: 'transparent',
                                }"
                            />
                            <pre
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-0 m-0 overflow-hidden p-4 font-mono text-sm leading-relaxed whitespace-pre-wrap select-none"
                                v-html="highlightJsonString(headerJson)"
                            />
                        </div>
                    </div>

                    <!-- Payload -->
                    <div class="overflow-hidden rounded-xl border border-gray-200 shadow-sm dark:border-gray-700">
                        <div
                            class="flex items-center justify-between border-b border-gray-200 bg-gray-50 px-4 py-2.5 dark:border-gray-700 dark:bg-gray-800/60"
                        >
                            <span class="font-mono text-xs text-gray-400 select-none dark:text-gray-500">›_ Payload</span>
                            <button
                                type="button"
                                @click="loadExamplePayload"
                                class="text-xs font-medium text-blue-600 hover:underline dark:text-blue-400"
                            >
                                Reset
                            </button>
                        </div>
                        <div class="relative overflow-hidden" :style="{ backgroundColor: encoderTextareaBg }">
                            <textarea
                                ref="payloadTextareaEl"
                                v-model="payloadJson"
                                placeholder='{"sub": "123456", "name": "John Doe", "iat": 1516239022}'
                                rows="8"
                                class="encoder-textarea relative w-full resize-none p-4 font-mono text-sm leading-relaxed placeholder:text-gray-300 focus:outline-none dark:placeholder:text-gray-600"
                                :style="{
                                    WebkitTextFillColor: payloadJson.trim() ? 'transparent' : 'inherit',
                                    caretColor: '#6b7280',
                                    minHeight: '210px',
                                    background: 'transparent',
                                }"
                            />
                            <pre
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-0 m-0 overflow-hidden p-4 font-mono text-sm leading-relaxed whitespace-pre-wrap select-none"
                                v-html="highlightJsonString(payloadJson)"
                            />
                        </div>
                    </div>

                    <!-- Secret / Key -->
                    <div class="overflow-hidden rounded-xl border border-gray-200 shadow-sm dark:border-gray-700">
                        <div
                            class="flex items-center justify-between border-b border-gray-200 bg-gray-50 px-4 py-2.5 dark:border-gray-700 dark:bg-gray-800/60"
                        >
                            <span class="font-mono text-xs text-gray-400 select-none dark:text-gray-500">
                                {{ headerAlg.startsWith('HS') ? '›_ Secret' : '›_ Private Key (PKCS8 PEM)' }}
                            </span>
                            <button
                                type="button"
                                v-if="headerAlg.startsWith('HS')"
                                @click="generateRandomSecret"
                                class="text-xs font-medium text-blue-600 hover:underline dark:text-blue-400"
                            >
                                Random
                            </button>
                            <button
                                type="button"
                                v-else
                                @click="generateRS256Keys"
                                :disabled="generatingToken"
                                class="text-xs font-medium text-blue-600 hover:underline disabled:opacity-40 dark:text-blue-400"
                            >
                                Generate Key Pair
                            </button>
                        </div>
                        <div class="bg-white p-4 dark:bg-gray-900">
                            <input
                                v-if="headerAlg.startsWith('HS')"
                                type="text"
                                v-model="secret"
                                placeholder="zziippee-super-secret-jwt-key-32"
                                class="w-full font-mono text-sm text-gray-900 placeholder:text-gray-300 focus:outline-none dark:text-gray-100 dark:placeholder:text-gray-600"
                                style="background: transparent !important"
                            />
                            <textarea
                                v-else
                                v-model="privateKey"
                                placeholder="-----BEGIN PRIVATE KEY-----&#10;..."
                                rows="6"
                                class="encoder-textarea w-full resize-none font-mono text-xs text-gray-900 placeholder:text-gray-300 focus:outline-none dark:text-gray-100 dark:placeholder:text-gray-600"
                                style="background: transparent !important"
                            />
                        </div>
                    </div>
                    <p class="px-1 text-xs text-amber-600 dark:text-amber-400">
                        <Icon name="alert-circle" class="mr-1 inline h-3 w-3" />
                        {{
                            headerAlg.startsWith('HS')
                                ? 'Keep your secret secure — never expose it in client-side code.'
                                : 'Keep your private key secure. Share only the public key for verification.'
                        }}
                    </p>

                    <!-- Sign Button -->
                    <button
                        type="button"
                        :disabled="generatingToken"
                        @click="generateToken"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-blue-700 disabled:opacity-50"
                    >
                        <Icon v-if="generatingToken" name="loader-2" class="h-4 w-4 animate-spin" />
                        <Icon v-else name="hash" class="h-4 w-4" />
                        {{ generatingToken ? 'Signing…' : 'Sign & Encode JWT' }}
                    </button>
                </div>

                <!-- ── RIGHT: Generated Token ──────────────────────── -->
                <div class="space-y-4">
                    <!-- Encoded token output -->
                    <div>
                        <h2 class="mb-2 text-sm font-semibold text-gray-900 dark:text-white">Encoded Token</h2>
                        <div class="overflow-hidden rounded-xl border border-gray-200 shadow-sm dark:border-gray-700">
                            <div
                                class="flex items-center justify-between border-b border-gray-200 bg-gray-50 px-4 py-2.5 dark:border-gray-700 dark:bg-gray-800/60"
                            >
                                <span class="font-mono text-xs text-gray-400 select-none dark:text-gray-500">›_ JSON Web Token (JWT)</span>
                                <div class="flex items-center gap-0.5">
                                    <button
                                        type="button"
                                        @click="copyToken('generated')"
                                        :class="[
                                            'rounded-md p-1.5 transition-colors',
                                            flash['copy-generated']
                                                ? 'text-green-500'
                                                : 'text-gray-400 hover:bg-gray-200 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-200',
                                        ]"
                                        title="Copy token"
                                    >
                                        <Icon :name="flash['copy-generated'] ? 'check' : 'copy'" class="h-3.5 w-3.5" />
                                    </button>
                                    <button
                                        type="button"
                                        v-if="generatedToken"
                                        @click="sendGeneratedToDecoder"
                                        :class="[
                                            'rounded-md p-1.5 transition-colors',
                                            flash['send-to-dec']
                                                ? 'text-green-500'
                                                : 'text-gray-400 hover:bg-gray-200 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-200',
                                        ]"
                                        title="Send to decoder"
                                    >
                                        <Icon :name="flash['send-to-dec'] ? 'check' : 'arrow-left'" class="h-3.5 w-3.5" />
                                    </button>
                                </div>
                            </div>
                            <div class="relative bg-white dark:bg-gray-900" style="min-height: 140px">
                                <!-- Colored display -->
                                <div v-if="generatedToken" class="p-4 font-mono text-sm leading-relaxed break-all whitespace-pre-wrap">
                                    <span class="text-rose-500 dark:text-rose-400">{{ encodeJwtParts[0] }}</span
                                    ><span class="text-gray-300 dark:text-gray-600">.</span
                                    ><span class="text-violet-500 dark:text-violet-400">{{ encodeJwtParts[1] }}</span
                                    ><span class="text-gray-300 dark:text-gray-600">.</span
                                    ><span class="text-sky-400 dark:text-sky-300">{{ encodeJwtParts[2] }}</span>
                                </div>
                                <div v-else class="p-4 font-mono text-sm text-gray-300 italic dark:text-gray-600">
                                    Token will appear here after signing…
                                </div>
                            </div>
                        </div>

                        <!-- Color legend -->
                        <div v-if="generatedToken" class="mt-2 flex items-center gap-4 px-1">
                            <span class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                                <span class="h-2 w-2 rounded-full bg-rose-500"></span>Header
                            </span>
                            <span class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                                <span class="h-2 w-2 rounded-full bg-violet-500"></span>Payload
                            </span>
                            <span class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                                <span class="h-2 w-2 rounded-full bg-sky-400"></span>Signature
                            </span>
                        </div>
                    </div>

                    <!-- Decoded Payload (live preview) -->
                    <div v-if="generatedToken">
                        <h2 class="mb-2 text-sm font-semibold text-gray-900 dark:text-white">Decoded Payload</h2>
                        <div class="overflow-hidden rounded-xl border border-gray-200 shadow-sm dark:border-gray-700">
                            <div class="bg-white p-4 dark:bg-gray-900">
                                <pre class="font-mono text-sm leading-relaxed" v-html="highlightJson(safeParsePayload)"></pre>
                            </div>
                        </div>
                    </div>

                    <!-- Generation Steps -->
                    <template v-if="tokenSteps.length > 0">
                        <div>
                            <button
                                type="button"
                                @click="showEncodeSteps = !showEncodeSteps"
                                class="mb-2 flex items-center gap-1 text-xs font-medium text-gray-500 transition-colors hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
                            >
                                <Icon :name="showEncodeSteps ? 'chevron-up' : 'chevron-right'" class="h-3.5 w-3.5" />
                                {{ showEncodeSteps ? 'Hide' : 'Show' }} generation steps
                            </button>
                            <Transition name="slide-down">
                                <div v-if="showEncodeSteps" class="space-y-2">
                                    <div v-for="step in tokenSteps" :key="step.number" class="relative pl-7">
                                        <div
                                            class="absolute top-0.5 left-0 flex h-5 w-5 items-center justify-center rounded-full border border-blue-300 bg-blue-100 text-[10px] font-bold text-blue-600 dark:border-blue-700 dark:bg-blue-900/40 dark:text-blue-400"
                                        >
                                            {{ step.number }}
                                        </div>
                                        <div
                                            class="space-y-1.5 rounded-lg border border-gray-100 bg-gray-50 p-2.5 dark:border-gray-800 dark:bg-gray-900/50"
                                        >
                                            <p class="text-xs font-semibold text-gray-800 dark:text-gray-200">{{ step.title }}</p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ step.description }}</p>
                                            <code
                                                class="block rounded border border-gray-200 bg-white px-2 py-1 font-mono text-xs break-all text-blue-700 dark:border-gray-700 dark:bg-gray-900 dark:text-blue-300"
                                                >{{ step.output }}</code
                                            >
                                        </div>
                                    </div>
                                </div>
                            </Transition>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- ── Toast Notifications ────────────────────────────────── -->
        <Transition name="slide-down">
            <div
                v-if="error"
                class="mt-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 dark:border-red-800 dark:bg-red-900/20"
            >
                <Icon name="alert-circle" class="mt-0.5 h-5 w-5 shrink-0 text-red-600 dark:text-red-400" />
                <p class="flex-1 text-sm text-red-700 dark:text-red-400">{{ error }}</p>
                <button type="button" class="text-red-400 hover:text-red-600 dark:hover:text-red-300" @click="error = null">
                    <Icon name="x" class="h-4 w-4" />
                </button>
            </div>
        </Transition>

        <Transition name="slide-down">
            <div
                v-if="successMsg"
                class="mt-6 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4 dark:border-green-800 dark:bg-green-900/20"
            >
                <Icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0 text-green-600 dark:text-green-400" />
                <p class="flex-1 text-sm text-green-700 dark:text-green-400">{{ successMsg }}</p>
                <button type="button" class="text-green-400 hover:text-green-600 dark:hover:text-green-300" @click="successMsg = null">
                    <Icon name="x" class="h-4 w-4" />
                </button>
            </div>
        </Transition>
    </div>
</template>

<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { route } from 'ziggy-js';

defineOptions({ layout: AppLayout });

import Icon from '@/components/Icon.vue';

// ─── Tab state ───────────────────────────────────────────────────────────────
const activeTab = ref<'decode' | 'encode'>('encode');

// ─── Overlay textarea refs (used to read computed bg for container matching) ──
const headerTextareaEl = ref<HTMLTextAreaElement>();
const payloadTextareaEl = ref<HTMLTextAreaElement>();
const decodeTextareaEl = ref<HTMLTextAreaElement>();
const encoderTextareaBg = ref('transparent');

// ─── Sub-view state ──────────────────────────────────────────────────────────
const headerView = ref<'json' | 'claims'>('json');
const payloadView = ref<'json' | 'claims'>('json');
const showVerifySteps = ref(false);
const showEncodeSteps = ref(false);

// ─── Types ───────────────────────────────────────────────────────────────────
type Step = { number: number; title: string; description: string; input: string; output: string };
type DecodedData = {
    header: Record<string, unknown>;
    payload: Record<string, unknown>;
    signature?: string;
    headerBase64?: string;
    payloadBase64?: string;
    headerDecoded?: string;
    warning?: string;
};
type VerificationResult = {
    valid: boolean;
    header: Record<string, unknown>;
    payload: Record<string, unknown>;
    algorithm: string;
    verified_at: string;
};

// ─── Claims metadata (RFC links + descriptions) ──────────────────────────────
interface ClaimMeta {
    description: string;
    rfcUrl: string;
    isDate?: boolean;
}

const claimsMeta: Record<string, ClaimMeta> = {
    // JOSE header claims (RFC 7515)
    alg: { description: 'The algorithm used to sign the JWT.', rfcUrl: 'https://datatracker.ietf.org/doc/html/rfc7515#section-4.1.1' },
    typ: { description: 'The media type of this complete JWT.', rfcUrl: 'https://datatracker.ietf.org/doc/html/rfc7519#section-5.1' },
    cty: { description: 'The content type of the JWT payload.', rfcUrl: 'https://datatracker.ietf.org/doc/html/rfc7515#section-4.1.10' },
    kid: {
        description: 'A hint indicating which key was used to sign the JWT.',
        rfcUrl: 'https://datatracker.ietf.org/doc/html/rfc7515#section-4.1.4',
    },
    x5t: { description: 'X.509 certificate thumbprint (SHA-1).', rfcUrl: 'https://datatracker.ietf.org/doc/html/rfc7515#section-4.1.7' },
    // Registered payload claims (RFC 7519 §4.1)
    iss: { description: 'The issuer of the JWT.', rfcUrl: 'https://datatracker.ietf.org/doc/html/rfc7519#section-4.1.1' },
    sub: { description: 'The subject of the JWT (the user).', rfcUrl: 'https://datatracker.ietf.org/doc/html/rfc7519#section-4.1.2' },
    aud: { description: 'The audience(s) the JWT is intended for.', rfcUrl: 'https://datatracker.ietf.org/doc/html/rfc7519#section-4.1.3' },
    exp: {
        description: 'The expiration time after which the JWT must not be accepted.',
        rfcUrl: 'https://datatracker.ietf.org/doc/html/rfc7519#section-4.1.4',
        isDate: true,
    },
    nbf: {
        description: 'The time before which the JWT must not be accepted.',
        rfcUrl: 'https://datatracker.ietf.org/doc/html/rfc7519#section-4.1.5',
        isDate: true,
    },
    iat: {
        description: 'The time at which the JWT was issued.',
        rfcUrl: 'https://datatracker.ietf.org/doc/html/rfc7519#section-4.1.6',
        isDate: true,
    },
    jti: {
        description: 'A unique identifier for the JWT (prevents replay attacks).',
        rfcUrl: 'https://datatracker.ietf.org/doc/html/rfc7519#section-4.1.7',
    },
};

const hasDateClaims = (payload: Record<string, unknown>): boolean => Object.keys(payload).some((k) => claimsMeta[k]?.isDate);

// ─── Algorithm options ───────────────────────────────────────────────────────

// Decoder dropdown (full list including disabled future ones)
const decoderAlgorithmOptions: { value: string; label: string; disabled?: boolean }[] = [
    { value: 'HS256', label: 'HS256' },
    { value: 'HS384', label: 'HS384' },
    { value: 'HS512', label: 'HS512' },
    { value: 'RS256', label: 'RS256' },
    { value: 'RS384', label: 'RS384' },
    { value: 'RS512', label: 'RS512' },
    { value: 'ES256', label: 'ES256' },
    { value: 'ES384', label: 'ES384' },
    { value: 'ES512', label: 'ES512' },
    { value: 'PS256', label: 'PS256' },
    { value: 'PS384', label: 'PS384' },
    { value: 'PS512', label: 'PS512' },
    { value: 'EdDSA-Ed25519', label: 'EdDSA (Ed25519)' },
    { value: 'EdDSA-Ed448', label: 'EdDSA (Ed448)', disabled: true },
];

// Encoder pill buttons (supported signing algorithms)
const algorithmOptions = [
    { value: 'HS256', label: 'HS256' },
    { value: 'HS384', label: 'HS384' },
    { value: 'HS512', label: 'HS512' },
    { value: 'RS256', label: 'RS256' },
    { value: 'RS384', label: 'RS384' },
    { value: 'RS512', label: 'RS512' },
    { value: 'ES256', label: 'ES256' },
    { value: 'ES384', label: 'ES384' },
    { value: 'ES512', label: 'ES512' },
    { value: 'PS256', label: 'PS256' },
    { value: 'PS384', label: 'PS384' },
    { value: 'PS512', label: 'PS512' },
    { value: 'EdDSA-Ed25519', label: 'EdDSA (Ed25519)' },
];

const algorithmDescriptions: Record<string, string> = {
    HS256: 'HMAC SHA-256 — symmetric shared secret',
    HS384: 'HMAC SHA-384 — symmetric shared secret',
    HS512: 'HMAC SHA-512 — symmetric shared secret',
    RS256: 'RSASSA-PKCS1-v1_5 SHA-256 — RSA key pair',
    RS384: 'RSASSA-PKCS1-v1_5 SHA-384 — RSA key pair',
    RS512: 'RSASSA-PKCS1-v1_5 SHA-512 — RSA key pair',
    ES256: 'ECDSA P-256 SHA-256 — elliptic curve key pair',
    ES384: 'ECDSA P-384 SHA-384 — elliptic curve key pair',
    ES512: 'ECDSA P-521 SHA-512 — elliptic curve key pair',
    PS256: 'RSASSA-PSS SHA-256 — RSA-PSS key pair',
    PS384: 'RSASSA-PSS SHA-384 — RSA-PSS key pair',
    PS512: 'RSASSA-PSS SHA-512 — RSA-PSS key pair',
    'EdDSA-Ed25519': 'EdDSA Ed25519 — high-performance elliptic curve',
};

// ─── Encoder state ───────────────────────────────────────────────────────────
const headerAlg = ref<
    'HS256' | 'HS384' | 'HS512' | 'RS256' | 'RS384' | 'RS512' | 'ES256' | 'ES384' | 'ES512' | 'PS256' | 'PS384' | 'PS512' | 'EdDSA-Ed25519'
>('HS256');
const payloadJson = ref('');
const headerJson = ref('');
const secret = ref('');
const privateKey = ref('');
const generatedPublicKey = ref('');
const generatingToken = ref(false);
const generatedToken = ref('');
const tokenSteps = ref<Step[]>([]);

// ─── Decoder state ───────────────────────────────────────────────────────────
const decodeTokenInput = ref('');
const decodingToken = ref(false);
const decodedData = ref<DecodedData | null>(null);

// ─── Verifier state ──────────────────────────────────────────────────────────
const verifyAlg = ref<string>('HS256');
const verifySecret = ref('');
const verifyPublicKey = ref('');
const verifyingToken = ref(false);
const verificationResult = ref<VerificationResult | null>(null);
const verificationSteps = ref<Step[]>([]);

// ─── Notifications ───────────────────────────────────────────────────────────
const error = ref<string | null>(null);
const successMsg = ref<string | null>(null);
const flash = ref<Record<string, boolean>>({});

const flashButton = (key: string, ms = 2000) => {
    flash.value = { ...flash.value, [key]: true };
    setTimeout(() => {
        const next = { ...flash.value };
        delete next[key];
        flash.value = next;
    }, ms);
};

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

// ─── Computed: JWT color parts ───────────────────────────────────────────────
const decodeJwtParts = computed(() => {
    const raw = decodeTokenInput.value.trim();
    const dots = raw.split('.');
    return [dots[0] ?? '', dots[1] ?? '', dots[2] ?? ''];
});

const safeParsePayload = computed(() => {
    try {
        return JSON.parse(payloadJson.value || '{}');
    } catch {
        return null;
    }
});

const encodeJwtParts = computed(() => {
    const raw = generatedToken.value.trim();
    const dots = raw.split('.');
    return [dots[0] ?? '', dots[1] ?? '', dots[2] ?? ''];
});

// ─── JSON syntax highlighter (raw string — works on partial/invalid JSON) ────
const highlightJsonString = (str: string): string => {
    if (!str) return '';
    const escaped = str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    return escaped.replace(/("(?:\\u[a-fA-F0-9]{4}|\\[^u]|[^\\"])*"(\s*:)?|\b(true|false|null)\b|-?\d+(?:\.\d*)?(?:[eE][+\-]?\d+)?)/g, (match) => {
        if (/^"/.test(match)) {
            if (/:\s*$/.test(match)) return `<span class="text-gray-600 dark:text-gray-300">${match}</span>`;
            return `<span class="text-teal-600 dark:text-teal-400">${match}</span>`;
        }
        if (match === 'true' || match === 'false') return `<span class="text-orange-500 dark:text-orange-400">${match}</span>`;
        if (match === 'null') return `<span class="text-gray-400">${match}</span>`;
        return `<span class="text-rose-500 dark:text-rose-400">${match}</span>`;
    });
};

// ─── JSON syntax highlighter (parsed object) ─────────────────────────────────
const highlightJson = (obj: unknown): string => {
    if (!obj) return '';
    let json: string;
    try {
        json = JSON.stringify(obj, null, 2);
    } catch {
        return String(obj);
    }
    const escaped = json.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');

    return escaped.replace(/("(?:\\u[a-fA-F0-9]{4}|\\[^u]|[^\\"])*"(\s*:)?|\b(true|false|null)\b|-?\d+(?:\.\d*)?(?:[eE][+\-]?\d+)?)/g, (match) => {
        if (/^"/.test(match)) {
            if (/:\s*$/.test(match)) {
                // JSON key
                return `<span class="text-gray-600 dark:text-gray-300">${match}</span>`;
            }
            // String value
            return `<span class="text-teal-600 dark:text-teal-400">${match}</span>`;
        }
        if (match === 'true' || match === 'false') {
            return `<span class="text-orange-500 dark:text-orange-400">${match}</span>`;
        }
        if (match === 'null') {
            return `<span class="text-gray-400">${match}</span>`;
        }
        // Number
        return `<span class="text-rose-500 dark:text-rose-400">${match}</span>`;
    });
};

// ─── Helpers ─────────────────────────────────────────────────────────────────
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
            showError('Clipboard copy failed.');
        } finally {
            document.body.removeChild(ta);
        }
    }
};

const copyToken = (type: 'generated') => {
    copyText(generatedToken.value, `copy-${type}`);
};

// ─── Payload / Header examples ───────────────────────────────────────────────
const loadExamplePayload = () => {
    const now = Math.floor(Date.now() / 1000);
    payloadJson.value = JSON.stringify(
        {
            sub: '1234567890',
            name: 'John Doe',
            admin: true,
            iat: now,
            exp: now + 3600,
        },
        null,
        2,
    );
};

const loadExampleHeader = () => {
    headerJson.value = JSON.stringify({ alg: 'HS256', typ: 'JWT' }, null, 2);
};

const loadExampleDecoder = () => {
    // Example token signed with the same 32-char (256-bit) key used by the encoder
    const exampleToken =
        'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiYWRtaW4iOnRydWUsImlhdCI6MTUxNjIzOTAyMn0.AUs48Qb7-aP6TDAD_e4FPa9cmVCgJFSCZ5bBUsYT038';
    decodeTokenInput.value = exampleToken;
    verifySecret.value = 'zziippee-super-secret-jwt-key-32';
    verifyAlg.value = 'HS256';
    decodeToken();
};

const generateRandomSecret = () => {
    const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789_-';
    let generated = '';
    for (let i = 0; i < 32; i++) {
        generated += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    secret.value = generated;
};

// ─── Auto-decode on input ────────────────────────────────────────────────────
let decodeDebounce: ReturnType<typeof setTimeout> | null = null;

const handleDecodeInput = () => {
    if (decodeDebounce) clearTimeout(decodeDebounce);
    verificationResult.value = null;
    decodedData.value = null;
    const val = decodeTokenInput.value.trim();
    if (val.split('.').length === 3) {
        decodeDebounce = setTimeout(() => {
            decodeToken();
        }, 400);
    }
};

const clearDecoder = () => {
    decodeTokenInput.value = '';
    decodedData.value = null;
    verificationResult.value = null;
    verificationSteps.value = [];
};

// ─── Cross-tab helpers ───────────────────────────────────────────────────────
const sendGeneratedToDecoder = () => {
    decodeTokenInput.value = generatedToken.value;
    verifySecret.value = secret.value;
    flashButton('send-to-dec');
    setTimeout(() => {
        activeTab.value = 'decode';
        decodeToken();
    }, 500);
};

// ─── Token Generation ─────────────────────────────────────────────────────────
const generateToken = async () => {
    if (!payloadJson.value.trim()) {
        showError('Please enter a payload (JSON).');
        return;
    }
    try {
        JSON.parse(payloadJson.value);
    } catch {
        showError('Invalid JSON payload.');
        return;
    }

    let headerPayload = {};
    if (headerJson.value.trim()) {
        try {
            headerPayload = JSON.parse(headerJson.value);
        } catch {
            showError('Invalid JSON header.');
            return;
        }
    }

    if (headerAlg.value.startsWith('HS') && !secret.value.trim()) {
        showError('Please enter a shared secret.');
        return;
    }
    if (!headerAlg.value.startsWith('HS') && !privateKey.value.trim()) {
        showError('Please enter a private key.');
        return;
    }

    generatingToken.value = true;
    error.value = null;
    generatedToken.value = '';
    tokenSteps.value = [];

    try {
        const res = await post('tools.jwt.generate', {
            header_alg: headerAlg.value,
            header: headerPayload,
            payload: payloadJson.value,
            secret: headerAlg.value.startsWith('HS') ? secret.value : undefined,
            private_key: !headerAlg.value.startsWith('HS') ? privateKey.value : undefined,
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

// ─── RSA Key Generation ──────────────────────────────────────────────────────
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
        showSuccess('RSA key pair generated!');
    } catch (e) {
        showError(e instanceof Error ? e.message : 'Key generation failed.');
    } finally {
        generatingToken.value = false;
    }
};

// ─── Token Decoding ──────────────────────────────────────────────────────────
const decodeToken = async () => {
    if (!decodeTokenInput.value.trim()) {
        showError('Please enter a JWT token to decode.');
        return;
    }
    decodingToken.value = true;
    error.value = null;
    decodedData.value = null;
    try {
        const res = await post('tools.jwt.decode', { token: decodeTokenInput.value });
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

// ─── Token Verification ──────────────────────────────────────────────────────
const runVerify = async () => {
    const token = decodeTokenInput.value;
    if (!token.trim()) {
        showError('Please paste a JWT token first.');
        return;
    }

    const alg = verifyAlg.value || 'HS256';
    if (alg.startsWith('HS') && !verifySecret.value.trim()) {
        showError('Please enter the shared secret.');
        return;
    }
    if (!alg.startsWith('HS') && !verifyPublicKey.value.trim()) {
        showError('Please enter the public key.');
        return;
    }

    verifyingToken.value = true;
    error.value = null;
    verificationResult.value = null;
    verificationSteps.value = [];

    try {
        const res = await post('tools.jwt.verify', {
            token,
            algorithm: alg,
            secret: alg.startsWith('HS') ? verifySecret.value : undefined,
            public_key: !alg.startsWith('HS') ? verifyPublicKey.value : undefined,
        });
        const data = await res.json();
        if (!res.ok || !data.success) {
            showError(data.message || 'Verification failed.');
            return;
        }
        verificationResult.value = data.data;
        verificationSteps.value = data.data.steps ?? [];
    } catch (e) {
        showError(e instanceof Error ? e.message : 'Verification failed.');
    } finally {
        verifyingToken.value = false;
    }
};

// ─── Initialize ──────────────────────────────────────────────────────────────
loadExamplePayload();
loadExampleHeader();
secret.value = 'zziippee-super-secret-jwt-key-32';
loadExampleDecoder();
const updateTextareaBg = (delay = 0) => {
    const run = () => {
        const isDark = document.documentElement.classList.contains('dark');
        if (!isDark) {
            encoderTextareaBg.value = 'transparent';
            return;
        }
        const el = headerTextareaEl.value ?? payloadTextareaEl.value ?? decodeTextareaEl.value;
        if (el) {
            const bg = window.getComputedStyle(el).backgroundColor;
            if (bg && bg !== 'rgba(0, 0, 0, 0)') encoderTextareaBg.value = bg;
        }
    };
    delay ? setTimeout(run, delay) : run();
};

let themeObserver: MutationObserver | null = null;
onMounted(() => {
    generateToken();
    updateTextareaBg();
    // Wait for browser to repaint with new theme styles before reading computed bg
    themeObserver = new MutationObserver(() => updateTextareaBg(50));
    themeObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
});
onUnmounted(() => {
    themeObserver?.disconnect();
});
</script>

<style scoped>
.jwt-shell {
    max-width: 1080px;
    margin: 0 auto;
    padding-bottom: 3rem;
}

.jwt-shell :deep(.rounded-xl),
.jwt-shell :deep(.rounded-lg),
.jwt-shell :deep(.rounded-md),
.jwt-shell :deep(.rounded-full) {
    border-radius: var(--tool-r-md) !important;
}

.jwt-shell :deep(.border),
.jwt-shell :deep(.border-gray-100),
.jwt-shell :deep(.border-gray-200),
.jwt-shell :deep(.border-gray-700),
.jwt-shell :deep(.dark\:border-gray-700),
.jwt-shell :deep(.dark\:border-gray-800) {
    border-color: var(--tool-border) !important;
}

.jwt-shell :deep(.bg-white),
.jwt-shell :deep(.dark\:bg-gray-900),
.jwt-shell :deep(.bg-gray-50),
.jwt-shell :deep(.dark\:bg-gray-800\/60),
.jwt-shell :deep(.dark\:bg-gray-800),
.jwt-shell :deep(.dark\:bg-gray-700) {
    background: var(--tool-surface) !important;
}

.jwt-shell :deep(.text-gray-900),
.jwt-shell :deep(.dark\:text-white),
.jwt-shell :deep(.text-gray-800),
.jwt-shell :deep(.dark\:text-gray-200),
.jwt-shell :deep(.dark\:text-gray-100),
.jwt-shell :deep(.text-gray-700),
.jwt-shell :deep(.dark\:text-gray-300) {
    color: var(--tool-text-1) !important;
}

.jwt-shell :deep(.text-gray-500),
.jwt-shell :deep(.dark\:text-gray-400),
.jwt-shell :deep(.text-gray-400),
.jwt-shell :deep(.dark\:text-gray-500),
.jwt-shell :deep(.text-gray-300),
.jwt-shell :deep(.dark\:text-gray-600) {
    color: var(--tool-text-2) !important;
}

.jwt-shell :deep(textarea),
.jwt-shell :deep(input) {
    background: var(--tool-input-bg) !important;
    border-color: var(--tool-input-border) !important;
    color: var(--tool-text-1) !important;
}

.jwt-shell :deep(textarea::placeholder),
.jwt-shell :deep(input::placeholder) {
    color: var(--tool-text-3) !important;
}

.jwt-shell :deep(textarea:focus),
.jwt-shell :deep(input:focus) {
    border-color: var(--tool-accent-border) !important;
    box-shadow: var(--tool-input-focus-ring) !important;
}

.jwt-shell :deep(.bg-blue-600),
.jwt-shell :deep(.border-blue-600),
.jwt-shell :deep(.hover\:bg-blue-700:hover) {
    background: var(--tool-accent) !important;
    border-color: var(--tool-accent-border) !important;
    color: var(--tool-accent-btn-text) !important;
}

.jwt-shell :deep(.text-blue-600),
.jwt-shell :deep(.dark\:text-blue-400) {
    color: var(--tool-accent) !important;
}

.jwt-shell :deep(.text-green-500),
.jwt-shell :deep(.text-green-600),
.jwt-shell :deep(.dark\:text-green-400) {
    color: var(--tool-success) !important;
}

.jwt-shell :deep(.bg-green-50),
.jwt-shell :deep(.dark\:bg-green-900\/20),
.jwt-shell :deep(.border-green-200),
.jwt-shell :deep(.dark\:border-green-800) {
    background: var(--tool-success-dim) !important;
    border-color: var(--tool-success-border) !important;
}

.jwt-shell :deep(.text-red-500),
.jwt-shell :deep(.text-red-600),
.jwt-shell :deep(.text-red-700),
.jwt-shell :deep(.dark\:text-red-400),
.jwt-shell :deep(.dark\:text-red-300) {
    color: var(--tool-danger-text) !important;
}

.jwt-shell :deep(.bg-red-50),
.jwt-shell :deep(.dark\:bg-red-900\/20),
.jwt-shell :deep(.border-red-200),
.jwt-shell :deep(.dark\:border-red-800) {
    background: var(--tool-danger-dim) !important;
    border-color: var(--tool-danger-border) !important;
}

.jwt-shell :deep(.text-amber-600),
.jwt-shell :deep(.dark\:text-amber-400) {
    color: var(--tool-warn-text) !important;
}

.jwt-shell :deep(button) {
    border-radius: var(--tool-r-md) !important;
}

/* Overlay textareas: hide text (so the colored pre/div on top is visible)
   while keeping the caret. WebkitTextFillColor is used instead of color
   because WebKit ignores color:transparent for caret rendering. */
.decode-overlay-textarea,
.encoder-textarea {
    appearance: none;
    -webkit-appearance: none;
}

.slide-down-enter-active,
.slide-down-leave-active {
    transition: all 0.2s ease;
    overflow: hidden;
}
.slide-down-enter-from,
.slide-down-leave-to {
    opacity: 0;
    transform: translateY(-6px);
    max-height: 0;
}
.slide-down-enter-to,
.slide-down-leave-from {
    opacity: 1;
    transform: translateY(0);
    max-height: 1200px;
}
</style>
