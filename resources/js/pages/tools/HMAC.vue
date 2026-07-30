<template>
	<Head>
		<title>HMAC Generator & Verifier | Saaz Academy</title>
		<meta
			name="description"
			content="Learn how HMAC (Hash-based Message Authentication Code) works — generate message authentication codes, simulate sender/receiver flow, and verify integrity."
		/>
	</Head>

	<div class="space-y-6 hmac-shell">
		<!-- Header -->
		<div>
			<h1 class="text-2xl font-bold text-gray-900 dark:text-white">
				HMAC Generator & Verifier Lab
			</h1>
			<p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
				Explore message authentication using shared secrets. Generate HMACs, simulate secure transmission, and verify integrity.
			</p>
		</div>

		<!-- ─── SECTION 1: SECRET KEY GENERATOR ─────────────────────────── -->
		<Card class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700">
			<CardHeader>
				<div class="flex items-center gap-2">
					<Icon name="key" class="w-5 h-5 text-indigo-500" />
					<CardTitle>Secret Key Generator</CardTitle>
				</div>
				<CardDescription>
					Generate a cryptographically secure random key for HMAC operations. The same key will be used by both sender and receiver.
				</CardDescription>
			</CardHeader>
			<CardContent class="space-y-4">
				<!-- Key length selector -->
				<div class="space-y-2">
					<label class="text-base font-medium text-gray-700 dark:text-gray-300"
						>Key Length (bytes)</label
					>
					<div class="grid grid-cols-3 gap-3 max-w-sm">
						<Button
							v-for="length in [16, 32, 64]"
							:key="length"
							:variant="keyLength === length ? 'default' : 'outline'"
							:class="
								keyLength === length
									? 'bg-indigo-600 hover:bg-indigo-700 text-white'
									: ''
							"
							@click="keyLength = length"
						>
							{{ length }}
						</Button>
					</div>
					<p class="text-xs text-gray-500 dark:text-gray-400">
						<Icon name="info" class="w-3 h-3 inline mr-1" />32 bytes (256 bits) recommended for modern security. 16 bytes (128 bits) for legacy systems. 64 bytes (512 bits) for maximum security.
					</p>
				</div>

				<!-- Generate button -->
				<Button
					:disabled="loadingKey"
					@click="generateKey"
					class="bg-indigo-600 hover:bg-indigo-700 text-white"
				>
					<Icon
						v-if="loadingKey"
						name="loader-2"
						class="w-4 h-4 mr-2 animate-spin"
					/>
					<Icon v-else name="refresh-cw" class="w-4 h-4 mr-2" />
					{{ loadingKey ? 'Generating...' : 'Generate New Secret Key' }}
				</Button>

				<!-- Key output -->
				<template v-if="generatedKey">
					<Separator />
					<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
						<!-- Hex format -->
						<div class="space-y-2">
							<div class="flex items-center justify-between">
								<label class="text-base font-medium text-gray-700 dark:text-gray-300"
									>Hex Format</label
								>
								<div class="flex gap-2">
									<Button
										variant="outline"
										size="sm"
										@click="copyText(generatedKey.hex, 'copy-hex')"
										:class="
											flash['copy-hex']
												? 'bg-green-500 text-white border-green-500 hover:bg-green-500'
												: ''
										"
									>
										<Icon
											:name="flash['copy-hex'] ? 'check' : 'copy'"
											class="w-3 h-3 mr-1"
										/>
										{{ flash['copy-hex'] ? 'Copied!' : 'Copy' }}
									</Button>
									<Button
										variant="outline"
										size="sm"
										@click="
											downloadText(generatedKey.hex, 'secret_key.hex', 'dl-hex')
										"
										:class="
											flash['dl-hex']
												? 'bg-green-500 text-white border-green-500 hover:bg-green-500'
												: ''
										"
									>
										<Icon
											:name="flash['dl-hex'] ? 'check' : 'download'"
											class="w-3 h-3 mr-1"
										/>
										{{ flash['dl-hex'] ? 'Downloaded!' : 'Download' }}
									</Button>
								</div>
							</div>
							<Textarea
								v-model="generatedKey.hex"
								readonly
								rows="4"
								class="font-mono text-xs bg-gray-50 dark:bg-gray-900"
							/>
						</div>

						<!-- Base64 format -->
						<div class="space-y-2">
							<div class="flex items-center justify-between">
								<label class="text-base font-medium text-gray-700 dark:text-gray-300"
									>Base64 Format</label
								>
								<div class="flex gap-2">
									<Button
										variant="outline"
										size="sm"
										@click="copyText(generatedKey.base64, 'copy-base64')"
										:class="
											flash['copy-base64']
												? 'bg-green-500 text-white border-green-500 hover:bg-green-500'
												: ''
										"
									>
										<Icon
											:name="flash['copy-base64'] ? 'check' : 'copy'"
											class="w-3 h-3 mr-1"
										/>
										{{ flash['copy-base64'] ? 'Copied!' : 'Copy' }}
									</Button>
									<Button
										variant="outline"
										size="sm"
										@click="
											downloadText(generatedKey.base64, 'secret_key.b64', 'dl-base64')
										"
										:class="
											flash['dl-base64']
												? 'bg-green-500 text-white border-green-500 hover:bg-green-500'
												: ''
										"
									>
										<Icon
											:name="flash['dl-base64'] ? 'check' : 'download'"
											class="w-3 h-3 mr-1"
										/>
										{{ flash['dl-base64'] ? 'Downloaded!' : 'Download' }}
									</Button>
								</div>
							</div>
							<Textarea
								v-model="generatedKey.base64"
								readonly
								rows="4"
								class="font-mono text-xs bg-gray-50 dark:bg-gray-900"
							/>
						</div>
					</div>

					<!-- Use in panels buttons -->
					<div class="flex gap-3 mt-4">
						<Button
							variant="outline"
							class="flex-1 border-indigo-300 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-colors"
							:class="
								flash['use-sender']
									? 'bg-green-500 text-white border-green-500 hover:bg-green-500'
									: 'text-indigo-600'
							"
							@click="prefillSender"
						>
							<Icon
								:name="flash['use-sender'] ? 'check' : 'arrow-down'"
								class="w-4 h-4 mr-2"
							/>
							{{ flash['use-sender'] ? 'Sent to Sender!' : 'Use in Sender Panel' }}
						</Button>
						<Button
							variant="outline"
							class="flex-1 border-emerald-300 hover:bg-emerald-50 dark:hover:bg-emerald-900/20 transition-colors"
							:class="
								flash['use-receiver']
									? 'bg-green-500 text-white border-green-500 hover:bg-green-500'
									: 'text-emerald-600'
							"
							@click="prefillReceiver"
						>
							<Icon
								:name="flash['use-receiver'] ? 'check' : 'arrow-down'"
								class="w-4 h-4 mr-2"
							/>
							{{ flash['use-receiver'] ? 'Sent to Receiver!' : 'Use in Receiver Panel' }}
						</Button>
					</div>
				</template>
			</CardContent>
		</Card>

		<!-- ─── SECTIONS 2 + 3: SENDER / RECEIVER ────────────────── -->
		<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
			<!-- SENDER PANEL -->
			<Card
				class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700 border-l-4 border-l-indigo-500"
			>
				<CardHeader>
					<div class="flex items-center gap-2">
						<Icon name="send" class="w-5 h-5 text-indigo-500" />
						<CardTitle>Sender — Generate HMAC</CardTitle>
					</div>
					<CardDescription
						>Compute an HMAC for your message using the shared secret key.</CardDescription
					>
				</CardHeader>
				<CardContent class="space-y-4">
					<div class="space-y-2">
						<label class="text-base font-medium text-gray-700 dark:text-gray-300"
							>Message</label
						>
						<Textarea
							v-model="senderMessage"
							placeholder="Type the message you want to authenticate..."
							rows="4"
							class="resize-none"
						/>
						<p class="text-xs text-gray-400">{{ senderMessage.length }} / 10,000 characters</p>
					</div>

					<div class="space-y-2">
						<label class="text-base font-medium text-gray-700 dark:text-gray-300"
							>Secret Key (Hex)</label
						>
						<Textarea
							v-model="senderKey"
							placeholder="Paste or generate a secret key..."
							rows="3"
							class="font-mono text-xs"
							@input="senderError = null"
						/>
						<p class="text-xs text-amber-600 dark:text-amber-400">
							<Icon name="lock" class="w-3 h-3 inline mr-1" />
							<strong>Keep this key secret!</strong> It must be known by both sender and receiver.
						</p>
					</div>

					<div class="space-y-2">
						<label class="text-base font-medium text-gray-700 dark:text-gray-300"
							>HMAC Algorithm</label
						>
						<div class="flex gap-2">
							<Button
								v-for="alg in ['SHA256', 'SHA1', 'SHA512']"
								:key="alg"
								:variant="senderAlgorithm === alg ? 'default' : 'outline'"
								size="sm"
								:class="
									senderAlgorithm === alg
										? 'bg-indigo-600 hover:bg-indigo-700 text-white'
										: ''
								"
								@click="senderAlgorithm = alg"
							>
								{{ alg }}
							</Button>
						</div>
						<p class="text-xs text-gray-500 dark:text-gray-400">
							<Icon name="info" class="w-3 h-3 inline mr-1" />
							SHA256 is recommended. SHA1 is deprecated for security but useful for learning. SHA512 offers maximum security.
						</p>
					</div>

					<Button
						:disabled="loadingGenerate"
						@click="generateHmac"
						class="w-full bg-indigo-600 hover:bg-indigo-700 text-white"
					>
						<Icon v-if="loadingGenerate" name="loader-2" class="w-4 h-4 mr-2 animate-spin" />
						<Icon v-else name="hash" class="w-4 h-4 mr-2" />
						{{ loadingGenerate ? 'Computing HMAC...' : 'Generate HMAC' }}
					</Button>

					<div v-if="senderError" class="rounded-lg border border-red-200 bg-red-50 dark:border-red-800 dark:bg-red-900/20 px-3 py-2 flex items-start gap-2">
						<Icon name="alert-circle" class="w-4 h-4 text-red-600 dark:text-red-400 mt-0.5 shrink-0" />
						<p class="text-sm text-red-700 dark:text-red-400">{{ senderError }}</p>
					</div>

					<template v-if="senderResult">
						<Separator />

						<!-- HMAC output -->
						<div class="space-y-1">
							<div class="flex items-center justify-between">
								<label class="text-base font-medium text-gray-700 dark:text-gray-300">
									<Icon name="shield" class="w-3 h-3 inline mr-1 text-indigo-500" />
									HMAC (Hex)
								</label>
								<div class="flex gap-2">
									<Button
										variant="outline"
										size="sm"
										@click="copyText(senderResult.hmac_hex, 'copy-hmac')"
										:class="
											flash['copy-hmac']
												? 'bg-green-500 text-white border-green-500 hover:bg-green-500'
												: ''
										"
									>
										<Icon
											:name="flash['copy-hmac'] ? 'check' : 'copy'"
											class="w-3 h-3 mr-1"
										/>
										{{ flash['copy-hmac'] ? 'Copied!' : 'Copy' }}
									</Button>
									<Button
										variant="outline"
										size="sm"
										@click="
											downloadText(senderResult.hmac_hex, 'hmac.hex', 'dl-hmac')
										"
										:class="
											flash['dl-hmac']
												? 'bg-green-500 text-white border-green-500 hover:bg-green-500'
												: ''
										"
									>
										<Icon
											:name="flash['dl-hmac'] ? 'check' : 'download'"
											class="w-3 h-3 mr-1"
										/>
										{{ flash['dl-hmac'] ? 'Downloaded!' : 'Download' }}
									</Button>
								</div>
							</div>
							<Textarea
								:model-value="senderResult.hmac_hex"
								readonly
								rows="2"
								class="font-mono text-xs bg-indigo-50 dark:bg-indigo-900/20 border-indigo-200 dark:border-indigo-800"
							/>
						</div>

						<!-- Base64 HMAC output -->
						<div class="space-y-1">
							<label class="text-base font-medium text-gray-700 dark:text-gray-300">
								<Icon name="file-text" class="w-3 h-3 inline mr-1 text-indigo-500" />
								HMAC (Base64)
							</label>
							<Textarea
								:model-value="senderResult.hmac_base64"
								readonly
								rows="2"
								class="font-mono text-xs bg-indigo-50 dark:bg-indigo-900/20 border-indigo-200 dark:border-indigo-800"
							/>
						</div>

						<!-- Send to receiver button -->
						<Button
							@click="sendToReceiver"
							class="w-full text-white transition-colors"
							:class="
								flash['send-to-receiver']
									? 'bg-green-400 hover:bg-green-400'
									: 'bg-green-600 hover:bg-green-700'
							"
						>
							<Icon
								:name="flash['send-to-receiver'] ? 'check' : 'send'"
								class="w-4 h-4 mr-2"
							/>
							{{ flash['send-to-receiver'] ? 'Sent to Receiver!' : 'Send to Receiver' }}
						</Button>
					</template>
				</CardContent>
			</Card>

			<!-- RECEIVER PANEL -->
			<Card
				class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700 border-l-4 border-l-emerald-500"
			>
				<CardHeader>
					<div class="flex items-center gap-2">
						<Icon name="shield-check" class="w-5 h-5 text-emerald-500" />
						<CardTitle>Receiver — Verify HMAC</CardTitle>
					</div>
					<CardDescription
						>Verify the message integrity and authenticity using the shared secret.</CardDescription
					>
				</CardHeader>
				<CardContent class="space-y-4">
					<div class="space-y-2">
						<div class="flex items-center justify-between">
							<label class="text-base font-medium text-gray-700 dark:text-gray-300"
								>Received Message</label
							>
							<!-- Tamper button -->
							<Button
								variant="outline"
								size="sm"
								class="border-red-300 transition-colors"
								:class="
									tampered
										? 'bg-red-500 text-white border-red-500 hover:bg-red-500'
										: 'text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20'
								"
								@click="tamperMessage"
								:disabled="!receiverMessage"
								title="Flips the case of the first letter — a tiny, visible change that produces a completely different HMAC, causing verification to fail."
							>
								<Icon
									:name="flash['tamper'] ? 'check' : 'zap'"
									class="w-3 h-3 mr-1"
								/>
								{{ flash['tamper'] ? 'Tampered!' : 'Tamper Message' }}
							</Button>
						</div>
						<Textarea
							v-model="receiverMessage"
							placeholder="Message will be auto-filled after Send, or paste manually..."
							rows="4"
							:class="
								tampered
									? 'border-red-400 bg-red-50 dark:bg-red-900/10'
									: ''
							"
						/>
						<p
							v-if="tampered"
							class="text-xs text-red-500 font-medium"
						>
							<Icon name="alert-triangle" class="w-3 h-3 inline mr-1" />
							First letter's case was flipped — a tiny change that produces a completely different HMAC. Now press Verify to see the failure.
						</p>
					</div>

					<div class="space-y-2">
						<label class="text-base font-medium text-gray-700 dark:text-gray-300"
							>Received HMAC (Hex)</label
						>
						<Textarea
							v-model="receiverHmac"
							placeholder="Paste or auto-fill the HMAC..."
							rows="2"
							class="font-mono text-xs"
						/>
					</div>

					<div class="space-y-2">
						<label class="text-base font-medium text-gray-700 dark:text-gray-300"
							>Secret Key (Hex)</label
						>
						<Textarea
							v-model="receiverKey"
							placeholder="Paste the same secret key used by the sender..."
							rows="3"
							class="font-mono text-xs"
							@input="verifyError = null"
						/>
						<p class="text-xs text-amber-600 dark:text-amber-400">
							<Icon name="lock" class="w-3 h-3 inline mr-1" />
							<strong>Must match the sender's key exactly.</strong>
						</p>
					</div>

					<div class="space-y-2">
						<label class="text-base font-medium text-gray-700 dark:text-gray-300"
							>HMAC Algorithm</label
						>
						<div class="flex gap-2">
							<Button
								v-for="alg in ['SHA256', 'SHA1', 'SHA512']"
								:key="alg"
								:variant="receiverAlgorithm === alg ? 'default' : 'outline'"
								size="sm"
								:class="
									receiverAlgorithm === alg
										? 'bg-emerald-600 hover:bg-emerald-700 text-white'
										: ''
								"
								@click="receiverAlgorithm = alg"
							>
								{{ alg }}
							</Button>
						</div>
					</div>

					<Button
						:disabled="loadingVerify"
						@click="verifyHmac"
						class="w-full bg-emerald-600 hover:bg-emerald-700 text-white"
					>
						<Icon v-if="loadingVerify" name="loader-2" class="w-4 h-4 mr-2 animate-spin" />
						<Icon v-else name="search" class="w-4 h-4 mr-2" />
						{{ loadingVerify ? 'Verifying...' : 'Verify HMAC' }}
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
							<div
								:class="[
									'text-2xl font-bold',
									verifyResult.is_valid ? 'text-green-600' : 'text-red-600',
								]"
							>
								{{ verifyResult.is_valid ? '✅ VALID HMAC' : '❌ INVALID HMAC' }}
							</div>
							<p
								:class="[
									'text-sm mt-1',
									verifyResult.is_valid
										? 'text-green-700 dark:text-green-400'
										: 'text-red-700 dark:text-red-400',
								]"
							>
								{{
									verifyResult.is_valid
										? 'Message integrity and authenticity confirmed.'
										: 'Message was modified or secret key is incorrect.'
								}}
							</p>
						</div>

						<!-- HMAC comparison -->
						<div class="space-y-3">
							<p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"
								>HMAC Comparison</p
							>

							<!-- Received HMAC -->
							<div class="space-y-1">
								<div class="flex items-center justify-between">
									<label class="text-xs font-medium text-gray-600 dark:text-gray-400 flex items-center gap-1">
										<span class="inline-block w-2 h-2 rounded-full bg-indigo-500"></span>
										Received HMAC
									</label>
									<Button
										variant="outline"
										size="sm"
										@click="copyText(verifyResult.received_hmac, 'copy-received')"
										:class="
											flash['copy-received']
												? 'bg-green-500 text-white border-green-500 hover:bg-green-500'
												: ''
										"
									>
										<Icon
											:name="flash['copy-received'] ? 'check' : 'copy'"
											class="w-3 h-3 mr-1"
										/>
										{{ flash['copy-received'] ? 'Copied!' : 'Copy' }}
									</Button>
								</div>
								<Textarea
									:model-value="verifyResult.received_hmac"
									readonly
									rows="2"
									class="font-mono text-xs bg-indigo-50 dark:bg-indigo-900/20 border-indigo-200 dark:border-indigo-800"
								/>
							</div>

							<!-- Computed HMAC -->
							<div class="space-y-1">
								<div class="flex items-center justify-between">
									<label class="text-xs font-medium text-gray-600 dark:text-gray-400 flex items-center gap-1">
										<span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
										Computed HMAC
									</label>
									<Button
										variant="outline"
										size="sm"
										@click="copyText(verifyResult.computed_hmac, 'copy-computed')"
										:class="
											flash['copy-computed']
												? 'bg-green-500 text-white border-green-500 hover:bg-green-500'
												: ''
										"
									>
										<Icon
											:name="flash['copy-computed'] ? 'check' : 'copy'"
											class="w-3 h-3 mr-1"
										/>
										{{ flash['copy-computed'] ? 'Copied!' : 'Copy' }}
									</Button>
								</div>
								<Textarea
									:model-value="verifyResult.computed_hmac"
									readonly
									rows="2"
									class="font-mono text-xs bg-emerald-50 dark:bg-emerald-900/20 border-emerald-200 dark:border-emerald-800"
								/>
							</div>

							<!-- Match indicator -->
							<div
								:class="[
									'rounded-lg px-4 py-2 text-sm font-semibold flex items-center gap-2',
									verifyResult.is_valid
										? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300'
										: 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300',
								]"
							>
								<Icon
									:name="verifyResult.is_valid ? 'check-circle' : 'x-circle'"
									class="w-4 h-4"
								/>
								{{
									verifyResult.is_valid
										? 'HMACs match — message is authentic'
										: 'HMACs differ — message tampered or wrong key'
								}}
							</div>
						</div>
					</template>
				</CardContent>
			</Card>
		</div>

		<!-- ─── SECTION 4: STEP VISUALIZATION ──────────────────────── -->
		<template v-if="senderResult || verifyResult">
			<Card class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700">
				<CardHeader>
					<div class="flex items-center gap-2">
						<Icon name="git-branch" class="w-5 h-5 text-purple-500" />
						<CardTitle>Step-by-Step Visualization</CardTitle>
					</div>
					<CardDescription
						>Follow the complete HMAC flow from generation to verification.</CardDescription
					>
				</CardHeader>
				<CardContent>
					<div class="flex flex-col lg:flex-row gap-6">
						<!-- Sender Steps -->
						<div class="flex-1 space-y-3">
							<h3 class="text-sm font-semibold text-indigo-600 dark:text-indigo-400 uppercase tracking-wider flex items-center gap-2">
								<Icon name="send" class="w-4 h-4" />Sender (HMAC Generation)
							</h3>
							<template v-if="senderResult">
								<div
									v-for="step in senderResult.steps"
									:key="step.number"
									class="relative pl-8"
								>
									<!-- Step number bubble -->
									<div
										class="absolute left-0 top-1 w-6 h-6 rounded-full bg-indigo-100 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 text-xs font-bold flex items-center justify-center border border-indigo-300 dark:border-indigo-700"
									>
										{{ step.number }}
									</div>
									<!-- Connector line -->
									<div
										v-if="step.number < senderResult.steps.length"
										class="absolute left-[11px] top-7 w-px h-6 bg-indigo-200 dark:bg-indigo-800"
									></div>

									<div
										class="rounded-lg border border-indigo-100 dark:border-indigo-900/50 bg-indigo-50/50 dark:bg-indigo-900/10 p-3 space-y-2"
									>
										<p class="text-sm font-semibold text-gray-800 dark:text-gray-200"
											>{{ step.title }}</p
										>
										<p class="text-xs text-gray-500 dark:text-gray-400">{{ step.description }}</p>
										<div class="space-y-1">
											<span class="text-xs font-medium text-gray-500 dark:text-gray-400"
												>Input:</span
											>
											<code
												class="block text-xs bg-white dark:bg-gray-900 rounded px-2 py-1 border border-gray-200 dark:border-gray-700 truncate font-mono"
												>{{ step.input }}</code
											>
										</div>
										<div class="space-y-1">
											<span class="text-xs font-medium text-gray-500 dark:text-gray-400"
												>Output:</span
											>
											<code
												class="block text-xs bg-white dark:bg-gray-900 rounded px-2 py-1 border border-gray-200 dark:border-gray-700 font-mono text-indigo-700 dark:text-indigo-300 break-all whitespace-pre-wrap"
												>{{ step.output }}</code
											>
										</div>
									</div>
								</div>
							</template>
							<div v-else class="text-sm text-gray-400 italic"
								>Generate an HMAC in the Sender panel to see the steps.</div
							>
						</div>

						<!-- Transmission arrow -->
						<div class="flex items-center justify-center lg:flex-col gap-2 my-2 lg:my-0">
							<div
								class="hidden lg:block w-px flex-1 bg-gradient-to-b from-indigo-300 to-emerald-300 dark:from-indigo-700 dark:to-emerald-700"
							></div>
							<div
								class="rounded-full bg-gradient-to-r from-indigo-500 to-emerald-500 text-white text-xs font-bold px-3 py-2 text-center whitespace-nowrap shadow-md"
							>
								📡 Transmit<br class="hidden lg:block" />
								Message +<br class="hidden lg:block" />HMAC
							</div>
							<div
								class="hidden lg:block w-px flex-1 bg-gradient-to-b from-indigo-300 to-emerald-300 dark:from-indigo-700 dark:to-emerald-700"
							></div>
						</div>

						<!-- Receiver Steps -->
						<div class="flex-1 space-y-3">
							<h3 class="text-sm font-semibold text-emerald-600 dark:text-emerald-400 uppercase tracking-wider flex items-center gap-2">
								<Icon name="shield-check" class="w-4 h-4" />Receiver (Verification)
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
												? verifyResult.is_valid
													? 'bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 border-green-300 dark:border-green-700'
													: 'bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400 border-red-300 dark:border-red-700'
												: 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400 border-emerald-300 dark:border-emerald-700',
										]"
									>
										{{ step.number }}
									</div>
									<div
										v-if="step.number < verifyResult.steps.length"
										class="absolute left-[11px] top-7 w-px h-6 bg-emerald-200 dark:bg-emerald-800"
									></div>

									<div
										:class="[
											'rounded-lg border p-3 space-y-2',
											step.number === 3
												? verifyResult.is_valid
													? 'border-green-200 dark:border-green-900/50 bg-green-50/50 dark:bg-green-900/10'
													: 'border-red-200 dark:border-red-900/50 bg-red-50/50 dark:bg-red-900/10'
												: 'border-emerald-100 dark:border-emerald-900/50 bg-emerald-50/50 dark:bg-emerald-900/10',
										]"
									>
										<p class="text-sm font-semibold text-gray-800 dark:text-gray-200"
											>{{ step.title }}</p
										>
										<p class="text-xs text-gray-500 dark:text-gray-400">{{ step.description }}</p>
										<div class="space-y-1">
											<span class="text-xs font-medium text-gray-500 dark:text-gray-400"
												>Output:</span
											>
											<code
												:class="[
													'block text-xs rounded px-2 py-1 border font-mono truncate',
													step.number === 3
														? verifyResult.is_valid
															? 'bg-green-50 dark:bg-green-900/20 border-green-200 dark:border-green-800 text-green-700 dark:text-green-300'
															: 'bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800 text-red-700 dark:text-red-300'
														: 'bg-white dark:bg-gray-900 border-gray-200 dark:border-gray-700 text-emerald-700 dark:text-emerald-300',
												]"
												>{{ step.output }}</code
											>
										</div>

										<!-- HMAC comparison block (step 3) -->
										<template v-if="step.number === 3">
											<div
												class="rounded border p-2 space-y-1 text-xs"
												:class="
													verifyResult.is_valid
														? 'border-green-300 bg-green-50 dark:bg-green-900/20'
														: 'border-red-300 bg-red-50 dark:bg-red-900/20'
												"
											>
												<p class="font-medium" :class="verifyResult.is_valid ? 'text-green-700' : 'text-red-700'"
													>HMAC Comparison</p
												>
												<p class="text-gray-500 dark:text-gray-400">
													Received:
													<span
														class="font-mono text-indigo-600 dark:text-indigo-400"
														>{{ truncate(verifyResult.received_hmac) }}</span
													>
												</p>
												<p class="text-gray-500 dark:text-gray-400">
													Computed:
													<span
														class="font-mono"
														:class="
															verifyResult.is_valid
																? 'text-emerald-600 dark:text-emerald-400'
																: 'text-red-600 dark:text-red-400'
														"
														>{{ truncate(verifyResult.computed_hmac) }}</span
													>
												</p>
												<p
													class="font-bold mt-1"
													:class="verifyResult.is_valid ? 'text-green-700' : 'text-red-700'"
												>
													{{
														verifyResult.is_valid
															? '✓ Match — Authentic!'
															: '✗ No Match — Tampered!'
													}}
												</p>
											</div>
										</template>
									</div>
								</div>
							</template>
							<div v-else class="text-sm text-gray-400 italic"
								>Verify an HMAC in the Receiver panel to see the steps.</div
							>
						</div>
					</div>
				</CardContent>
			</Card>
		</template>

		<!-- ─── EDUCATIONAL PANEL ─────────────────────────────── -->
		<Card class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700">
			<CardHeader>
				<div class="flex items-center gap-2">
					<Icon name="book-open" class="w-5 h-5 text-blue-500" />
					<CardTitle>Understanding HMAC</CardTitle>
				</div>
				<CardDescription>
					Learn the concepts behind Hash-based Message Authentication Codes
				</CardDescription>
			</CardHeader>
			<CardContent class="space-y-6">
				<!-- What is HMAC? -->
				<div class="space-y-2">
					<h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
						What is HMAC?
					</h3>
					<p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">
						<strong>HMAC (Hash-based Message Authentication Code)</strong> is a cryptographic mechanism that uses a
						<span class="text-indigo-600 dark:text-indigo-400">shared secret key</span> combined with a
						cryptographic hash function (like SHA-256) to produce a message authentication code. Unlike a regular hash,
						HMAC provides both
						<strong>integrity</strong> (the message hasn't been modified) and
						<strong>authentication</strong> (the sender possesses the secret key).
					</p>
				</div>

				<!-- Why a secret key? -->
				<div class="space-y-2">
					<h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
						Why is a Secret Key Needed?
					</h3>
					<div class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">
						A regular hash (like SHA-256) only provides integrity — anyone can compute it. HMAC requires a secret key,
						which means:
						<ul class="list-disc list-inside mt-2 space-y-1 ml-2">
							<li>Only parties with the key can generate valid HMACs</li>
							<li>Receivers can verify the sender's identity</li>
							<li>Man-in-the-middle attacks are prevented</li>
						</ul>
					</div>
				</div>

				<!-- Integrity vs Authentication -->
				<div class="space-y-2">
					<h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
						Integrity vs Authentication
					</h3>
					<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
						<div
							class="rounded-lg border border-blue-200 dark:border-blue-800 bg-blue-50 dark:bg-blue-900/20 p-4"
						>
							<h4 class="font-semibold text-blue-700 dark:text-blue-400 mb-2">Integrity</h4>
							<p class="text-sm text-gray-600 dark:text-gray-400">
								Ensures data hasn't been modified. A regular hash can detect accidental changes but not malicious tampering.
							</p>
						</div>
						<div
							class="rounded-lg border border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-900/20 p-4"
						>
							<h4 class="font-semibold text-emerald-700 dark:text-emerald-400 mb-2">Authentication</h4>
							<p class="text-sm text-gray-600 dark:text-gray-400">
								Verifies the sender's identity. Only someone with the secret key could have created a valid HMAC.
							</p>
						</div>
					</div>
				</div>

				<!-- HMAC vs Hash vs Digital Signature -->
				<div class="space-y-2">
					<h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
						HMAC vs Hash vs Digital Signature
					</h3>
					<div class="mt-3 overflow-x-auto">
						<table class="w-full text-sm">
							<thead>
								<tr class="border-b border-gray-300 dark:border-gray-600">
									<th class="text-left py-2 px-3 font-semibold text-gray-700 dark:text-gray-300">
										Feature
									</th>
									<th class="text-left py-2 px-3 font-semibold text-gray-700 dark:text-gray-300">
										Hash (SHA-256)
									</th>
									<th class="text-left py-2 px-3 font-semibold text-gray-700 dark:text-gray-300">
										HMAC
									</th>
									<th class="text-left py-2 px-3 font-semibold text-gray-700 dark:text-gray-300">
										Digital Signature
									</th>
								</tr>
							</thead>
							<tbody>
								<tr class="border-b border-gray-200 dark:border-gray-700">
									<td class="py-2 px-3 text-gray-600 dark:text-gray-400">Key Required</td>
									<td class="py-2 px-3 text-gray-600 dark:text-gray-400">❌ No</td>
									<td class="py-2 px-3 text-gray-600 dark:text-gray-400">
										✅ Yes (Shared Secret)
									</td>
									<td class="py-2 px-3 text-gray-600 dark:text-gray-400">
										✅ Yes (Asymmetric)
									</td>
								</tr>
								<tr class="border-b border-gray-200 dark:border-gray-700">
									<td class="py-2 px-3 text-gray-600 dark:text-gray-400">
										Non-repudiation
									</td>
									<td class="py-2 px-3 text-gray-600 dark:text-gray-400">❌ No</td>
									<td class="py-2 px-3 text-gray-600 dark:text-gray-400">❌ No</td>
									<td class="py-2 px-3 text-gray-600 dark:text-gray-400">
										✅ Yes
									</td>
								</tr>
								<tr class="border-b border-gray-200 dark:border-gray-700">
									<td class="py-2 px-3 text-gray-600 dark:text-gray-400">Speed</td>
									<td class="py-2 px-3 text-gray-600 dark:text-gray-400">Fastest</td>
									<td class="py-2 px-3 text-gray-600 dark:text-gray-400">Fast</td>
									<td class="py-2 px-3 text-gray-600 dark:text-gray-400">Slower</td>
								</tr>
								<tr>
									<td class="py-2 px-3 text-gray-600 dark:text-gray-400">Use Case</td>
									<td class="py-2 px-3 text-gray-600 dark:text-gray-400">
										File integrity check
									</td>
									<td class="py-2 px-3 text-gray-600 dark:text-gray-400">
										API auth, webhooks
									</td>
									<td class="py-2 px-3 text-gray-600 dark:text-gray-400">
										SSL/TLS, code signing
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>

				<!-- Real-World Examples -->
				<div class="space-y-2">
					<h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
						Real-World Examples
					</h3>
					<ul class="list-disc list-inside mt-2 space-y-1 ml-2 text-sm text-gray-600 dark:text-gray-400">
						<li>
							<strong>API Authentication:</strong> AWS Signature Version 4, Stripe webhook signatures
						</li>
						<li>
							<strong>WebSocket Authentication:</strong> Sec-WebSocket-Key validation
						</li>
						<li>
							<strong>JWT (HS256):</strong> JSON Web Tokens using HMAC-SHA256
						</li>
						<li>
							<strong>OAuth 1.0:</strong> Request signature generation
						</li>
						<li>
							<strong>IPsec/IKE:</strong> Authentication of network packets
						</li>
					</ul>
				</div>

				<!-- Security Notes -->
				<div class="space-y-2">
					<h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
						Security Best Practices
					</h3>
					<div class="mt-2 space-y-2">
						<div class="rounded-lg border border-amber-200 dark:border-amber-800 bg-amber-50 dark:bg-amber-900/20 p-3">
							<p class="text-sm text-amber-800 dark:text-amber-400">
								<Icon name="lock" class="w-4 h-4 inline mr-1" />
								<strong>Use timing-safe comparison:</strong> We use
								<code class="bg-amber-100 dark:bg-amber-800 px-1 py-0.5 rounded">hash_equals()</code>
								to prevent timing attacks that could leak the HMAC value.
							</p>
						</div>
						<div class="rounded-lg border border-blue-200 dark:border-blue-800 bg-blue-50 dark:bg-blue-900/20 p-3">
							<p class="text-sm text-blue-800 dark:text-blue-400">
								<Icon name="key" class="w-4 h-4 inline mr-1" />
								<strong>Key length matters:</strong> Use at least 256 bits (32 bytes) for modern security.
							</p>
						</div>
						<div class="rounded-lg border border-purple-200 dark:border-purple-800 bg-purple-50 dark:bg-purple-900/20 p-3">
							<p class="text-sm text-purple-800 dark:text-purple-400">
								<Icon name="shield" class="w-4 h-4 inline mr-1" />
								<strong>HMAC vs plain hash:</strong> HMAC prevents length extension attacks that affect plain SHA-256.
							</p>
						</div>
					</div>
				</div>
			</CardContent>
		</Card>

		<!-- Global error / success toasts -->
		<Transition name="slide-down">
			<div
				v-if="error"
				class="rounded-lg border border-red-200 bg-red-50 dark:bg-red-900/20 dark:border-red-800 p-4"
			>
				<div class="flex items-start gap-3">
					<Icon name="alert-circle" class="w-5 h-5 text-red-600 dark:text-red-400 mt-0.5" />
					<div class="flex-1">
						<p class="text-sm text-red-700 dark:text-red-400">{{ error }}</p>
					</div>
					<Button
						variant="ghost"
						size="sm"
						class="h-8 w-8 p-0 text-red-600"
						@click="error = null"
					>
						<Icon name="x" class="w-4 h-4" />
					</Button>
				</div>
			</div>
		</Transition>

		<Transition name="slide-down">
			<div
				v-if="successMsg"
				class="rounded-lg border border-green-200 bg-green-50 dark:bg-green-900/20 dark:border-green-800 p-4"
			>
				<div class="flex items-start gap-3">
					<Icon name="check-circle" class="w-5 h-5 text-green-600 dark:text-green-400 mt-0.5" />
					<div class="flex-1">
						<p class="text-sm text-green-700 dark:text-green-400">{{ successMsg }}</p>
					</div>
					<Button
						variant="ghost"
						size="sm"
						class="h-8 w-8 p-0 text-green-600"
						@click="successMsg = null"
					>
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
import { copyText, downloadText, truncate, useFlashState } from '@/composables/useTools';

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

// Loading states
const loadingKey = ref(false);
const loadingGenerate = ref(false);
const loadingVerify = ref(false);

// Error states
const senderError = ref<string | null>(null);
const verifyError = ref<string | null>(null);
const error = ref<string | null>(null);
const successMsg = ref<string | null>(null);

// Flash messages for UI feedback
const flash = useFlashState();

const flashButton = (key: string, ms = 2000) => {
	flash.value = { ...flash.value, [key]: true };
	setTimeout(() => {
		const next = { ...flash.value };
		delete next[key];
		flash.value = next;
	}, ms);
};

// Key generator state
const keyLength = ref(32);
const generatedKey = ref(null);

// Sender state
const senderMessage = ref('Hello Saaz Academy');
const senderKey = ref('');
const senderAlgorithm = ref<'SHA256' | 'SHA1' | 'SHA512'>('SHA256');
const senderResult = ref<null | {
	hmac_hex: string;
	hmac_base64: string;
	algorithm: string;
	message_preview: string;
	message_length: number;
	hmac_length_hex: number;
	steps: Array<{
		number: number;
		title: string;
		description: string;
		input: string;
		output: string;
	}>;
}>(null);

// Receiver state
const receiverMessage = ref('');
const receiverHmac = ref('');
const receiverKey = ref('');
const receiverAlgorithm = ref<'SHA256' | 'SHA1' | 'SHA512'>('SHA256');
const verifyResult = ref<null | {
	is_valid: boolean;
	received_hmac: string;
	computed_hmac: string;
	algorithm: string;
	steps: Array<{
		number: number;
		title: string;
		description: string;
		output: string;
	}>;
}>(null);
const tampered = ref(false);

// Helper: CSRF token
const csrfToken = () =>
	(document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content ?? '';

// Helper: POST request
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

// Generate secret key
const generateKey = async () => {
	loadingKey.value = true;
	error.value = null;

	try {
		const response = await post('tools.hmac.key', {
			length: keyLength.value,
		});

		const data = await response.json();
		if (!response.ok || !data.success) {
			error.value = data.message || 'Failed to generate key';
			return;
		}
		generatedKey.value = data.data;
	} catch (err) {
		error.value = 'Network error. Please try again.';
	} finally {
		loadingKey.value = false;
	}
};

// Generate HMAC (Sender)
const generateHmac = async () => {
	senderError.value = null;

	// Validation
	if (!senderMessage.value.trim()) {
		senderError.value = 'Please enter a message.';
		return;
	}
	if (!senderKey.value.trim()) {
		senderError.value = 'Please enter a secret key (hex format).';
		return;
	}

	// Validate hex key
	const hexPattern = /^[0-9a-fA-F]+$/;
	if (!hexPattern.test(senderKey.value)) {
		senderError.value = 'Secret key must be in hex format (0-9, a-f only).';
		return;
	}

	loadingGenerate.value = true;

	try {
		const response = await post('tools.hmac.generate', {
			message: senderMessage.value,
			secret_key: senderKey.value.toLowerCase(),
			algorithm: senderAlgorithm.value.toLowerCase(),
		});

		const data = await response.json();
		if (!response.ok || !data.success) {
			senderError.value = data.message || 'Failed to generate HMAC';
			return;
		}
		senderResult.value = data.data;
	} catch (err) {
		senderError.value = 'Network error. Please try again.';
	} finally {
		loadingGenerate.value = false;
	}
};

// Send to receiver
const sendToReceiver = () => {
	if (!senderResult.value) return;

	receiverMessage.value = senderMessage.value;
	receiverHmac.value = senderResult.value.hmac_hex;
	receiverKey.value = senderKey.value;
	receiverAlgorithm.value = senderAlgorithm.value;
	verifyResult.value = null;
	tampered.value = false;

	flashButton('send-to-receiver');
};

// Tamper message
const tamperMessage = () => {
	if (!receiverMessage.value) return;

	// Flip the case of the first letter
	const firstChar = receiverMessage.value.charAt(0);
	const rest = receiverMessage.value.slice(1);

	receiverMessage.value =
		firstChar === firstChar.toUpperCase()
			? firstChar.toLowerCase() + rest
			: firstChar.toUpperCase() + rest;

	tampered.value = true;
	verifyResult.value = null;

	flashButton('tamper');
};

// Verify HMAC (Receiver)
const verifyHmac = async () => {
	verifyError.value = null;

	// Validation
	if (!receiverMessage.value.trim()) {
		verifyError.value = 'Please enter a message.';
		return;
	}
	if (!receiverHmac.value.trim()) {
		verifyError.value = 'Please enter a received HMAC.';
		return;
	}
	if (!receiverKey.value.trim()) {
		verifyError.value = 'Please enter the secret key.';
		return;
	}

	// Validate hex inputs
	const hexPattern = /^[0-9a-fA-F]+$/;
	if (!hexPattern.test(receiverHmac.value)) {
		verifyError.value = 'HMAC must be in hex format.';
		return;
	}
	if (!hexPattern.test(receiverKey.value)) {
		verifyError.value = 'Secret key must be in hex format.';
		return;
	}

	loadingVerify.value = true;

	try {
		const response = await post('tools.hmac.verify', {
			message: receiverMessage.value,
			hmac: receiverHmac.value.toLowerCase(),
			secret_key: receiverKey.value.toLowerCase(),
			algorithm: receiverAlgorithm.value.toLowerCase(),
		});

		const data = await response.json();
		if (!response.ok || !data.success) {
			verifyError.value = data.message || 'Failed to verify HMAC';
			return;
		}
		verifyResult.value = data.data;
	} catch (err) {
		verifyError.value = 'Network error. Please try again.';
	} finally {
		loadingVerify.value = false;
	}
};

// Prefill sender panel
const prefillSender = () => {
	if (!generatedKey.value) return;
	senderKey.value = generatedKey.value.hex;
	successMsg.value = 'Secret key sent to Sender panel!';
	flashButton('use-sender');
};

// Prefill receiver panel
const prefillReceiver = () => {
	if (!generatedKey.value) return;
	receiverKey.value = generatedKey.value.hex;
	successMsg.value = 'Secret key sent to Receiver panel!';
	flashButton('use-receiver');
};
</script>

<style scoped>
.hmac-shell {
	max-width: 1080px;
	margin: 0 auto;
	padding-bottom: 3rem;
}

.hmac-shell > div:first-child h1 {
	font-size: 1.75rem !important;
	font-weight: 700 !important;
	letter-spacing: -0.02em !important;
	color: var(--tool-text-1) !important;
	margin: 0 0 0.5rem !important;
	line-height: 1.2 !important;
}

.hmac-shell > div:first-child p {
	font-size: 0.875rem !important;
	color: var(--tool-text-2) !important;
	line-height: 1.6 !important;
	max-width: 680px !important;
	margin: 0 !important;
}

.hmac-shell :deep(.rounded-2xl) {
	background: var(--tool-surface) !important;
	border: 1px solid var(--tool-border) !important;
	border-radius: var(--tool-r-lg) !important;
}

.hmac-shell :deep(h2),
.hmac-shell :deep(h3),
.hmac-shell :deep(h4),
.hmac-shell :deep(.text-gray-800),
.hmac-shell :deep(.dark\:text-gray-200),
.hmac-shell :deep(.text-gray-900),
.hmac-shell :deep(.dark\:text-white) {
	color: var(--tool-text-1) !important;
}

.hmac-shell :deep(.text-gray-700),
.hmac-shell :deep(.dark\:text-gray-300),
.hmac-shell :deep(.text-gray-600),
.hmac-shell :deep(.dark\:text-gray-400),
.hmac-shell :deep(.text-gray-500),
.hmac-shell :deep(.text-gray-400) {
	color: var(--tool-text-2) !important;
}

.hmac-shell :deep(textarea) {
	background: var(--tool-input-bg) !important;
	border: 1px solid var(--tool-input-border) !important;
	border-radius: var(--tool-r-md) !important;
	color: var(--tool-text-1) !important;
}

.hmac-shell :deep(textarea::placeholder) {
	color: var(--tool-text-3) !important;
}

.hmac-shell :deep(textarea:focus) {
	border-color: var(--tool-accent-border) !important;
	box-shadow: var(--tool-input-focus-ring) !important;
}

.hmac-shell :deep(button) {
	border-radius: var(--tool-r-md) !important;
}

.hmac-shell :deep(.bg-indigo-600),
.hmac-shell :deep(.hover\:bg-indigo-700:hover),
.hmac-shell :deep(.text-indigo-600) {
	background: var(--tool-enc) !important;
	color: var(--tool-enc-btn-text) !important;
	border-color: var(--tool-enc-border) !important;
}

.hmac-shell :deep(.bg-emerald-600),
.hmac-shell :deep(.hover\:bg-emerald-700:hover),
.hmac-shell :deep(.text-emerald-600) {
	background: var(--tool-dec) !important;
	color: var(--tool-dec-btn-text) !important;
	border-color: var(--tool-dec-border) !important;
}

.hmac-shell :deep(.bg-green-500),
.hmac-shell :deep(.bg-green-600),
.hmac-shell :deep(.hover\:bg-green-700:hover),
.hmac-shell :deep(.text-green-600) {
	background: var(--tool-success) !important;
	color: var(--tool-success-btn-text) !important;
	border-color: var(--tool-success-border) !important;
}

.hmac-shell :deep(.border-red-200),
.hmac-shell :deep(.dark\:border-red-800),
.hmac-shell :deep(.bg-red-50),
.hmac-shell :deep(.dark\:bg-red-900\/20) {
	border-color: var(--tool-danger-border) !important;
	background: var(--tool-danger-dim) !important;
	color: var(--tool-danger-text) !important;
}

.hmac-shell :deep(.text-red-700),
.hmac-shell :deep(.text-red-600),
.hmac-shell :deep(.dark\:text-red-400),
.hmac-shell :deep(.text-red-500) {
	color: var(--tool-danger-text) !important;
}

.hmac-shell :deep(.text-amber-600),
.hmac-shell :deep(.dark\:text-amber-400),
.hmac-shell :deep(.text-amber-800),
.hmac-shell :deep(.dark\:text-amber-400) {
	color: var(--tool-warn-text) !important;
}

.hmac-shell :deep(.bg-indigo-50),
.hmac-shell :deep(.dark\:bg-indigo-900\/20),
.hmac-shell :deep(.border-indigo-200),
.hmac-shell :deep(.dark\:border-indigo-800) {
	background: var(--tool-enc-dim) !important;
	border-color: var(--tool-enc-border) !important;
}

.hmac-shell :deep(.bg-emerald-50),
.hmac-shell :deep(.dark\:bg-emerald-900\/20),
.hmac-shell :deep(.border-emerald-200),
.hmac-shell :deep(.dark\:border-emerald-800) {
	background: var(--tool-dec-dim) !important;
	border-color: var(--tool-dec-border) !important;
}

.hmac-shell :deep(.border-gray-200),
.hmac-shell :deep(.dark\:border-gray-700),
.hmac-shell :deep(.border-gray-300),
.hmac-shell :deep(.dark\:border-gray-600) {
	border-color: var(--tool-border) !important;
}

.hmac-shell :deep(.bg-white),
.hmac-shell :deep(.dark\:bg-gray-800),
.hmac-shell :deep(.bg-gray-50),
.hmac-shell :deep(.dark\:bg-gray-900) {
	background: var(--tool-surface) !important;
}

.slide-down-enter-active,
.slide-down-leave-active {
	transition:
		opacity 0.3s ease,
		transform 0.3s ease;
}

.slide-down-enter-from,
.slide-down-leave-to {
	opacity: 0;
	transform: translateY(-10px);
}
</style>
