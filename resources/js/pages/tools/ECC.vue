<template>
    <Head>
        <title>ECC Learning Tool | Saaz Academy</title>
        <meta
            name="description"
            content="Learn Elliptic Curve Cryptography - ECDSA digital signatures, ECDH key exchange, and understand why ECC is more efficient than RSA."
        />
    </Head>

    <div class="ecc-shell">
        <!-- Header -->
        <header class="ecc-header">
            <div class="ecc-badge">
                <Icon name="cpu" class="h-3 w-3" />
                <span>Elliptic Curve Cryptography</span>
            </div>
            <h1 class="ecc-title">ECC Learning Tool</h1>
            <p class="ecc-subtitle">
                Master modern cryptography with ECDSA digital signatures and ECDH key exchange. A 256-bit ECC key delivers the same security as a
                3072-bit RSA key.
            </p>
        </header>

        <!-- ── Section 1: Key Generation ───────────────────────────────── -->
        <section class="ecc-panel">
            <div class="ecc-panel-header">
                <div class="ecc-panel-icon ecc-panel-icon--accent">
                    <Icon name="key" class="h-4 w-4" />
                </div>
                <div>
                    <p class="ecc-panel-title">ECC Key Generation</p>
                    <p class="ecc-panel-desc">Generate key pairs using different curves. Compare sizes and security levels.</p>
                </div>
            </div>

            <div class="ecc-field">
                <label class="ecc-label">Select Curve</label>
                <div class="ecc-segments">
                    <button
                        v-for="curve in curveOptions"
                        :key="curve.value"
                        :class="['ecc-segment', selectedCurve === curve.value && 'ecc-segment--active']"
                        @click="selectedCurve = curve.value"
                    >
                        <span class="ecc-seg-name">{{ curve.label }}</span>
                        <span class="ecc-seg-meta">{{ curve.desc }}</span>
                    </button>
                </div>
                <p class="ecc-hint">256-bit ECC ≈ 3072-bit RSA in security · secp256k1 powers Bitcoin &amp; Ethereum</p>
            </div>

            <div class="ecc-cta">
                <button class="ecc-btn ecc-btn--accent" :disabled="loadingKeys" @click="generateKeys">
                    <Icon v-if="loadingKeys" name="loader-2" class="h-4 w-4 animate-spin" />
                    <Icon v-else name="key" class="h-4 w-4" />
                    <span>{{ loadingKeys ? 'Generating...' : 'Generate ECC Key Pair' }}</span>
                </button>
            </div>

            <template v-if="generatedPublicKey || generatedPrivateKey">
                <div class="ecc-divider"></div>
                <div class="ecc-key-grid">
                    <!-- Public Key -->
                    <div class="ecc-key-card">
                        <div class="ecc-key-header">
                            <span class="ecc-key-label">Public Key (PEM)</span>
                            <div class="ecc-key-actions">
                                <button
                                    :class="['ecc-action-btn', flash['copy-pub-key'] && 'ecc-action-btn--done']"
                                    @click="doCopy(generatedPublicKey, 'copy-pub-key')"
                                >
                                    <Icon :name="flash['copy-pub-key'] ? 'check' : 'copy'" class="h-3 w-3" />
                                    {{ flash['copy-pub-key'] ? 'Copied!' : 'Copy' }}
                                </button>
                                <button
                                    :class="['ecc-action-btn', flash['dl-pub-key'] && 'ecc-action-btn--done']"
                                    @click="doDownload(generatedPublicKey, 'public_key.pem', 'dl-pub-key')"
                                >
                                    <Icon :name="flash['dl-pub-key'] ? 'check' : 'download'" class="h-3 w-3" />
                                    {{ flash['dl-pub-key'] ? 'Done!' : 'Download' }}
                                </button>
                            </div>
                        </div>
                        <textarea class="ecc-textarea ecc-textarea--mono" :value="generatedPublicKey" readonly rows="5"></textarea>
                        <button :class="['ecc-use-btn', flash['use-pub-key'] && 'ecc-use-btn--done']" @click="prefillReceiverPublicKey">
                            <Icon :name="flash['use-pub-key'] ? 'check' : 'arrow-down'" class="h-3 w-3" />
                            {{ flash['use-pub-key'] ? 'Sent to Receiver!' : 'Use in Receiver Panel' }}
                        </button>
                    </div>

                    <!-- Private Key -->
                    <div class="ecc-key-card">
                        <div class="ecc-key-header">
                            <span class="ecc-key-label">Private Key (PEM)</span>
                            <div class="ecc-key-actions">
                                <button
                                    :class="['ecc-action-btn', flash['copy-priv-key'] && 'ecc-action-btn--done']"
                                    @click="doCopy(generatedPrivateKey, 'copy-priv-key')"
                                >
                                    <Icon :name="flash['copy-priv-key'] ? 'check' : 'copy'" class="h-3 w-3" />
                                    {{ flash['copy-priv-key'] ? 'Copied!' : 'Copy' }}
                                </button>
                                <button
                                    :class="['ecc-action-btn', flash['dl-priv-key'] && 'ecc-action-btn--done']"
                                    @click="doDownload(generatedPrivateKey, 'private_key.pem', 'dl-priv-key')"
                                >
                                    <Icon :name="flash['dl-priv-key'] ? 'check' : 'download'" class="h-3 w-3" />
                                    {{ flash['dl-priv-key'] ? 'Done!' : 'Download' }}
                                </button>
                            </div>
                        </div>
                        <div class="ecc-warn-strip">
                            <Icon name="alert-circle" class="h-3 w-3 shrink-0" />
                            <span>Never share your private key!</span>
                        </div>
                        <textarea class="ecc-textarea ecc-textarea--mono" :value="generatedPrivateKey" readonly rows="5"></textarea>
                        <button :class="['ecc-use-btn', flash['use-priv-key'] && 'ecc-use-btn--done']" @click="prefillSenderPrivateKey">
                            <Icon :name="flash['use-priv-key'] ? 'check' : 'arrow-down'" class="h-3 w-3" />
                            {{ flash['use-priv-key'] ? 'Sent to Sender!' : 'Use in Sender Panel' }}
                        </button>
                    </div>
                </div>
            </template>
        </section>

        <!-- ── Section 2: ECDSA Sign & Verify ──────────────────────────── -->
        <div class="ecc-dual-panel">
            <!-- Sender: Sign -->
            <section class="ecc-panel ecc-panel--enc">
                <div class="ecc-panel-header">
                    <div class="ecc-panel-icon ecc-panel-icon--enc">
                        <Icon name="pen-line" class="h-4 w-4" />
                    </div>
                    <div>
                        <p class="ecc-panel-title">Sender — Sign (ECDSA)</p>
                        <p class="ecc-panel-desc">Create a digital signature using your private key.</p>
                    </div>
                </div>

                <div class="ecc-field">
                    <label class="ecc-label">Your Private Key</label>
                    <textarea
                        class="ecc-textarea ecc-textarea--mono"
                        v-model="senderPrivateKey"
                        placeholder="Paste your EC private key (PEM) here..."
                        rows="5"
                        @input="signError = null"
                    ></textarea>
                </div>

                <div class="ecc-field">
                    <div class="ecc-field-header">
                        <label class="ecc-label">Message to Sign</label>
                        <span class="ecc-char-count">{{ senderMessage.length }} chars</span>
                    </div>
                    <textarea class="ecc-textarea" v-model="senderMessage" placeholder="Type the message you want to sign..." rows="4"></textarea>
                </div>

                <div class="ecc-cta">
                    <button class="ecc-btn ecc-btn--enc" :disabled="loadingSign" @click="signMessage">
                        <Icon v-if="loadingSign" name="loader-2" class="h-4 w-4 animate-spin" />
                        <Icon v-else name="pen-line" class="h-4 w-4" />
                        <span>{{ loadingSign ? 'Signing...' : 'Sign Message' }}</span>
                    </button>
                </div>

                <div v-if="signError" class="ecc-error-banner">
                    <Icon name="alert-circle" class="h-4 w-4 shrink-0" />
                    <p>{{ signError }}</p>
                </div>

                <template v-if="signResult">
                    <div class="ecc-divider"></div>
                    <div class="ecc-field">
                        <div class="ecc-field-header">
                            <label class="ecc-label ecc-label--enc">Signature (Base64)</label>
                            <button
                                :class="['ecc-action-btn', flash['copy-signature'] && 'ecc-action-btn--done']"
                                @click="doCopy(signResult.signature, 'copy-signature')"
                            >
                                <Icon :name="flash['copy-signature'] ? 'check' : 'copy'" class="h-3 w-3" />
                                {{ flash['copy-signature'] ? 'Copied!' : 'Copy' }}
                            </button>
                        </div>
                        <textarea
                            class="ecc-textarea ecc-textarea--mono ecc-textarea--enc"
                            :value="signResult.signature"
                            readonly
                            rows="4"
                        ></textarea>
                    </div>
                    <div class="ecc-cta">
                        <button :class="['ecc-btn', flash['send-to-receiver'] ? 'ecc-btn--done' : 'ecc-btn--success']" @click="sendToReceiver">
                            <Icon :name="flash['send-to-receiver'] ? 'check' : 'send'" class="h-4 w-4" />
                            <span>{{ flash['send-to-receiver'] ? 'Sent to Receiver!' : 'Send to Receiver →' }}</span>
                        </button>
                    </div>
                </template>
            </section>

            <!-- Receiver: Verify -->
            <section class="ecc-panel ecc-panel--dec">
                <div class="ecc-panel-header">
                    <div class="ecc-panel-icon ecc-panel-icon--dec">
                        <Icon name="shield-check" class="h-4 w-4" />
                    </div>
                    <div>
                        <p class="ecc-panel-title">Receiver — Verify (ECDSA)</p>
                        <p class="ecc-panel-desc">Verify a signature using the sender's public key.</p>
                    </div>
                </div>

                <div class="ecc-field">
                    <label class="ecc-label">Sender's Public Key</label>
                    <textarea
                        class="ecc-textarea ecc-textarea--mono"
                        v-model="receiverPublicKey"
                        placeholder="Paste the sender's EC public key (PEM) here..."
                        rows="5"
                        @input="verifyError = null"
                    ></textarea>
                </div>

                <div class="ecc-field">
                    <label class="ecc-label">Message</label>
                    <textarea class="ecc-textarea" v-model="receiverMessage" placeholder="The message that was signed..." rows="3"></textarea>
                </div>

                <div class="ecc-field">
                    <label class="ecc-label">Signature (Base64)</label>
                    <textarea
                        class="ecc-textarea ecc-textarea--mono"
                        v-model="receiverSignature"
                        placeholder="Paste the signature here..."
                        rows="3"
                        @input="verifyError = null"
                    ></textarea>
                </div>

                <div class="ecc-cta">
                    <button class="ecc-btn ecc-btn--dec" :disabled="loadingVerify" @click="verifySignature">
                        <Icon v-if="loadingVerify" name="loader-2" class="h-4 w-4 animate-spin" />
                        <Icon v-else name="shield-check" class="h-4 w-4" />
                        <span>{{ loadingVerify ? 'Verifying...' : 'Verify Signature' }}</span>
                    </button>
                </div>

                <div v-if="verifyError" class="ecc-error-banner">
                    <Icon name="alert-circle" class="h-4 w-4 shrink-0" />
                    <p>{{ verifyError }}</p>
                </div>

                <template v-if="verifyResult !== null">
                    <div class="ecc-divider"></div>
                    <div :class="['ecc-verify-result', verifyResult.valid ? 'ecc-verify-result--valid' : 'ecc-verify-result--invalid']">
                        <div :class="['ecc-verify-icon', verifyResult.valid ? 'ecc-verify-icon--valid' : 'ecc-verify-icon--invalid']">
                            <Icon :name="verifyResult.valid ? 'check' : 'x'" class="h-5 w-5" />
                        </div>
                        <div>
                            <p class="ecc-verify-title">
                                {{ verifyResult.valid ? 'Valid Signature' : 'Invalid Signature' }}
                            </p>
                            <p class="ecc-verify-msg">
                                {{
                                    verifyResult.valid
                                        ? 'Authentic. The message came from the private key holder.'
                                        : 'Verification failed. Message may be tampered or wrong key used.'
                                }}
                            </p>
                        </div>
                    </div>
                </template>
            </section>
        </div>

        <!-- ── Section 3: ECDH Key Exchange ────────────────────────────── -->
        <section class="ecc-panel">
            <div class="ecc-panel-header">
                <div class="ecc-panel-icon ecc-panel-icon--accent">
                    <Icon name="lock" class="h-4 w-4" />
                </div>
                <div>
                    <p class="ecc-panel-title">ECDH Key Exchange</p>
                    <p class="ecc-panel-desc">Watch Alice and Bob derive the same shared secret without ever transmitting it.</p>
                </div>
            </div>

            <div class="ecc-ecdh-grid">
                <!-- Alice -->
                <div class="ecc-person-card ecc-person-card--alice">
                    <p class="ecc-person-label">
                        <Icon name="user" class="h-3.5 w-3.5" />
                        Alice
                    </p>
                    <div class="ecc-field">
                        <label class="ecc-label">Alice's Private Key</label>
                        <textarea
                            class="ecc-textarea ecc-textarea--mono"
                            v-model="alicePrivateKey"
                            placeholder="Alice's private key (PEM)"
                            rows="4"
                        ></textarea>
                    </div>
                    <div class="ecc-field">
                        <div class="ecc-field-header">
                            <label class="ecc-label">Alice's Public Key</label>
                            <button
                                :class="['ecc-action-btn', flash['copy-alice-pub'] && 'ecc-action-btn--done']"
                                @click="doCopy(alicePublicKey, 'copy-alice-pub')"
                            >
                                <Icon :name="flash['copy-alice-pub'] ? 'check' : 'copy'" class="h-3 w-3" />
                                {{ flash['copy-alice-pub'] ? 'Copied!' : 'Copy' }}
                            </button>
                        </div>
                        <textarea class="ecc-textarea ecc-textarea--mono ecc-textarea--readonly" :value="alicePublicKey" readonly rows="4"></textarea>
                    </div>
                    <div class="ecc-field">
                        <label class="ecc-label">Bob's Public Key (received)</label>
                        <textarea
                            class="ecc-textarea ecc-textarea--mono"
                            v-model="bobPublicKey"
                            placeholder="Paste Bob's public key here..."
                            rows="3"
                        ></textarea>
                    </div>
                    <div class="ecc-cta">
                        <button class="ecc-btn ecc-btn--accent" :disabled="loadingSecret" @click="computeAliceSecret">
                            <Icon v-if="loadingSecret" name="loader-2" class="h-4 w-4 animate-spin" />
                            <Icon v-else name="lock" class="h-4 w-4" />
                            <span>{{ loadingSecret ? 'Computing...' : 'Compute Shared Secret' }}</span>
                        </button>
                    </div>
                    <template v-if="aliceSharedSecret">
                        <div class="ecc-field">
                            <label class="ecc-label ecc-label--success">Alice's Shared Secret</label>
                            <textarea
                                class="ecc-textarea ecc-textarea--mono ecc-textarea--ok"
                                :value="aliceSharedSecret"
                                readonly
                                rows="3"
                            ></textarea>
                        </div>
                    </template>
                </div>

                <!-- Bob -->
                <div class="ecc-person-card ecc-person-card--bob">
                    <p class="ecc-person-label">
                        <Icon name="user" class="h-3.5 w-3.5" />
                        Bob
                    </p>
                    <div class="ecc-field">
                        <label class="ecc-label">Bob's Private Key</label>
                        <textarea
                            class="ecc-textarea ecc-textarea--mono"
                            v-model="bobPrivateKey"
                            placeholder="Bob's private key (PEM)"
                            rows="4"
                        ></textarea>
                    </div>
                    <div class="ecc-field">
                        <div class="ecc-field-header">
                            <label class="ecc-label">Bob's Public Key</label>
                            <button
                                :class="['ecc-action-btn', flash['copy-bob-pub'] && 'ecc-action-btn--done']"
                                @click="doCopy(bobPublicKeyDisplay, 'copy-bob-pub')"
                            >
                                <Icon :name="flash['copy-bob-pub'] ? 'check' : 'copy'" class="h-3 w-3" />
                                {{ flash['copy-bob-pub'] ? 'Copied!' : 'Copy' }}
                            </button>
                        </div>
                        <textarea
                            class="ecc-textarea ecc-textarea--mono ecc-textarea--readonly"
                            :value="bobPublicKeyDisplay"
                            readonly
                            rows="4"
                        ></textarea>
                    </div>
                    <div class="ecc-field">
                        <label class="ecc-label">Alice's Public Key (received)</label>
                        <textarea
                            class="ecc-textarea ecc-textarea--mono"
                            v-model="alicePublicKeyInput"
                            placeholder="Paste Alice's public key here..."
                            rows="3"
                        ></textarea>
                    </div>
                    <div class="ecc-cta">
                        <button class="ecc-btn ecc-btn--success" :disabled="loadingSecret" @click="computeBobSecret">
                            <Icon v-if="loadingSecret" name="loader-2" class="h-4 w-4 animate-spin" />
                            <Icon v-else name="lock" class="h-4 w-4" />
                            <span>{{ loadingSecret ? 'Computing...' : 'Compute Shared Secret' }}</span>
                        </button>
                    </div>
                    <template v-if="bobSharedSecret">
                        <div class="ecc-field">
                            <label class="ecc-label ecc-label--success">Bob's Shared Secret</label>
                            <textarea class="ecc-textarea ecc-textarea--mono ecc-textarea--ok" :value="bobSharedSecret" readonly rows="3"></textarea>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Match result -->
            <Transition name="ecc-reveal">
                <div v-if="aliceSharedSecret && bobSharedSecret" class="ecc-match-result">
                    <div class="ecc-match-icon">
                        <Icon name="check-circle" class="h-5 w-5" />
                    </div>
                    <div>
                        <p class="ecc-match-title">Shared Secrets Match!</p>
                        <p class="ecc-match-msg">
                            Alice and Bob derived the same secret without transmitting it. This secret can now be used as an AES symmetric key.
                        </p>
                    </div>
                </div>
            </Transition>
        </section>

        <!-- ── Section 4: How ECC Works ────────────────────────────────── -->
        <section class="ecc-panel">
            <div class="ecc-panel-header">
                <div class="ecc-panel-icon ecc-panel-icon--accent">
                    <Icon name="git-branch" class="h-4 w-4" />
                </div>
                <div>
                    <p class="ecc-panel-title">How ECC Works — Step by Step</p>
                    <p class="ecc-panel-desc">Understand the mathematics and flow behind elliptic curve cryptography.</p>
                </div>
            </div>

            <div class="ecc-edu-sections">
                <div class="ecc-edu-block">
                    <p class="ecc-edu-block-title ecc-edu-block-title--accent">Key Generation (ECDSA &amp; ECDH)</p>
                    <div class="ecc-steps-list">
                        <div class="ecc-step">
                            <div class="ecc-step-num ecc-step-num--accent">1</div>
                            <div class="ecc-step-body">
                                <p class="ecc-step-name">Choose Elliptic Curve</p>
                                <p class="ecc-step-desc">Select a standard curve (prime256v1, secp256k1, secp384r1) with well-defined parameters.</p>
                            </div>
                        </div>
                        <div class="ecc-step">
                            <div class="ecc-step-num ecc-step-num--accent">2</div>
                            <div class="ecc-step-body">
                                <p class="ecc-step-name">Generate Random Private Key</p>
                                <p class="ecc-step-desc">Pick a large random number d in the curve's valid range [1, n-1].</p>
                            </div>
                        </div>
                        <div class="ecc-step">
                            <div class="ecc-step-num ecc-step-num--accent">3</div>
                            <div class="ecc-step-body">
                                <p class="ecc-step-name">Compute Public Key</p>
                                <p class="ecc-step-desc">Calculate Q = d × G, where G is the curve's generator point. One-way operation.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="ecc-edu-block">
                    <p class="ecc-edu-block-title ecc-edu-block-title--enc">ECDSA Digital Signature</p>
                    <div class="ecc-steps-list">
                        <div class="ecc-step">
                            <div class="ecc-step-num ecc-step-num--enc">1</div>
                            <div class="ecc-step-body">
                                <p class="ecc-step-name">Hash the Message</p>
                                <p class="ecc-step-desc">Use SHA-256 to create a fixed-size digest of the message content.</p>
                            </div>
                        </div>
                        <div class="ecc-step">
                            <div class="ecc-step-num ecc-step-num--enc">2</div>
                            <div class="ecc-step-body">
                                <p class="ecc-step-name">Sign with Private Key</p>
                                <p class="ecc-step-desc">ECDSA generates signature (r, s) using the private key and a random nonce.</p>
                            </div>
                        </div>
                        <div class="ecc-step">
                            <div class="ecc-step-num ecc-step-num--enc">3</div>
                            <div class="ecc-step-body">
                                <p class="ecc-step-name">Verify with Public Key</p>
                                <p class="ecc-step-desc">Anyone can verify the signature using the public key — without learning the private key.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="ecc-edu-block">
                    <p class="ecc-edu-block-title ecc-edu-block-title--dec">ECDH Key Exchange</p>
                    <div class="ecc-steps-list">
                        <div class="ecc-step">
                            <div class="ecc-step-num ecc-step-num--dec">1</div>
                            <div class="ecc-step-body">
                                <p class="ecc-step-name">Exchange Public Keys</p>
                                <p class="ecc-step-desc">
                                    Alice and Bob share public keys over a public channel — safe since you can't derive the private key.
                                </p>
                            </div>
                        </div>
                        <div class="ecc-step">
                            <div class="ecc-step-num ecc-step-num--dec">2</div>
                            <div class="ecc-step-body">
                                <p class="ecc-step-name">Compute Shared Secret</p>
                                <p class="ecc-step-desc">Alice: S = d_A × Q_B · Bob: S = d_B × Q_A — both arrive at the same result.</p>
                            </div>
                        </div>
                        <div class="ecc-step">
                            <div class="ecc-step-num ecc-step-num--dec">3</div>
                            <div class="ecc-step-body">
                                <p class="ecc-step-name">Use as Symmetric Key</p>
                                <p class="ecc-step-desc">The shared secret becomes a symmetric key for fast AES encryption.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── Section 5: ECC vs RSA ────────────────────────────────────── -->
        <section class="ecc-panel">
            <div class="ecc-panel-header">
                <div class="ecc-panel-icon ecc-panel-icon--warn">
                    <Icon name="trending-up" class="h-4 w-4" />
                </div>
                <div>
                    <p class="ecc-panel-title">ECC vs RSA — Why ECC Wins</p>
                    <p class="ecc-panel-desc">Same security, fraction of the key size.</p>
                </div>
            </div>

            <div class="ecc-table-wrap">
                <table class="ecc-table">
                    <thead>
                        <tr>
                            <th>Property</th>
                            <th class="ecc-th--accent">ECC</th>
                            <th>RSA</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>256-bit security level</td>
                            <td class="ecc-td--accent">256-bit key</td>
                            <td>3072-bit key</td>
                        </tr>
                        <tr>
                            <td>Key size</td>
                            <td class="ecc-td--accent">~10× smaller</td>
                            <td>Much larger</td>
                        </tr>
                        <tr>
                            <td>Computation speed</td>
                            <td class="ecc-td--accent">Faster</td>
                            <td>Slower</td>
                        </tr>
                        <tr>
                            <td>Power consumption</td>
                            <td class="ecc-td--accent">Lower (mobile-friendly)</td>
                            <td>Higher</td>
                        </tr>
                        <tr>
                            <td>Use cases</td>
                            <td class="ecc-td--accent">TLS 1.3, Bitcoin, Ethereum, mobile</td>
                            <td>Legacy systems, certificates</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="ecc-edu-grid">
                <div class="ecc-edu-card">
                    <div class="ecc-edu-icon ecc-edu-icon--accent">
                        <Icon name="cpu" class="h-4 w-4" />
                    </div>
                    <p class="ecc-edu-card-title">Bitcoin &amp; Ethereum</p>
                    <p class="ecc-edu-card-body">Use secp256k1 for wallet addresses and transaction signing.</p>
                </div>
                <div class="ecc-edu-card">
                    <div class="ecc-edu-icon ecc-edu-icon--success">
                        <Icon name="shield" class="h-4 w-4" />
                    </div>
                    <p class="ecc-edu-card-title">TLS 1.3</p>
                    <p class="ecc-edu-card-body">Prefers ECC for faster handshakes and lower latency in HTTPS connections.</p>
                </div>
                <div class="ecc-edu-card">
                    <div class="ecc-edu-icon ecc-edu-icon--warn">
                        <Icon name="message-circle" class="h-4 w-4" />
                    </div>
                    <p class="ecc-edu-card-title">Apple &amp; WhatsApp</p>
                    <p class="ecc-edu-card-body">iMessage and Signal Protocol use ECC variants for end-to-end encryption.</p>
                </div>
                <div class="ecc-edu-card">
                    <div class="ecc-edu-icon ecc-edu-icon--danger">
                        <Icon name="zap" class="h-4 w-4" />
                    </div>
                    <p class="ecc-edu-card-title">Small Keys, Big Security</p>
                    <p class="ecc-edu-card-body">The discrete log problem on elliptic curves is exponentially harder than factorization.</p>
                </div>
            </div>
        </section>

        <!-- ── Toast Notifications ──────────────────────────────────────── -->
        <Transition name="ecc-toast">
            <div v-if="error" class="ecc-toast ecc-toast--error">
                <Icon name="alert-circle" class="h-4 w-4 shrink-0" />
                <p class="flex-1">{{ error }}</p>
                <button class="ecc-toast-close" @click="error = null">
                    <Icon name="x" class="h-3.5 w-3.5" />
                </button>
            </div>
        </Transition>

        <Transition name="ecc-toast">
            <div v-if="successMsg" class="ecc-toast ecc-toast--success">
                <Icon name="check-circle" class="h-4 w-4 shrink-0" />
                <p class="flex-1">{{ successMsg }}</p>
                <button class="ecc-toast-close" @click="successMsg = null">
                    <Icon name="x" class="h-3.5 w-3.5" />
                </button>
            </div>
        </Transition>
    </div>
</template>

<script setup lang="ts">
import Icon from '@/components/Icon.vue';
import { isPem, post } from '@/composables/useTools';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

defineOptions({ layout: AppLayout });

// ─── Types ────────────────────────────────────────────────────────────────────

type Step = { number: number; title: string; description: string; input?: string; output: string };

interface CurveOption {
    value: string;
    label: string;
    desc: string;
}

// ─── Constants ────────────────────────────────────────────────────────────────

const curveOptions: CurveOption[] = [
    { value: 'prime256v1', label: 'Prime256v1', desc: 'NIST P-256' },
    { value: 'secp256k1', label: 'secp256k1', desc: 'Bitcoin & Ethereum' },
    { value: 'secp384r1', label: 'secp384r1', desc: 'NIST P-384' },
];

// ─── State ────────────────────────────────────────────────────────────────────

const selectedCurve = ref('prime256v1');

// Key generation
const loadingKeys = ref(false);
const generatedPublicKey = ref('');
const generatedPrivateKey = ref('');

// ECDSA — Sender
const senderPrivateKey = ref('');
const senderPublicKey = ref('');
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

// ECDSA — Receiver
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

// ECDH — Alice
const alicePrivateKey = ref('');
const alicePublicKey = ref('');
const alicePublicKeyInput = ref('');
const aliceSharedSecret = ref('');

// ECDH — Bob
const bobPrivateKey = ref('');
const bobPublicKeyDisplay = ref('');
const bobPublicKey = ref('');
const bobSharedSecret = ref('');
const loadingSecret = ref(false);

// Notifications
const error = ref<string | null>(null);
const successMsg = ref<string | null>(null);

// Per-button flash
const flash = ref<Record<string, boolean>>({});
const flashBtn = (key: string, ms = 2000) => {
    flash.value = { ...flash.value, [key]: true };
    setTimeout(() => {
        const next = { ...flash.value };
        delete next[key];
        flash.value = next;
    }, ms);
};

// ─── Helpers ──────────────────────────────────────────────────────────────────

const doCopy = async (text: string, key: string) => {
    try {
        await navigator.clipboard.writeText(text);
        flashBtn(key);
    } catch {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.cssText = 'position:fixed;opacity:0';
        document.body.appendChild(ta);
        ta.select();
        try {
            document.execCommand('copy');
            flashBtn(key);
        } catch {
            /* ignore */
        } finally {
            document.body.removeChild(ta);
        }
    }
};

const doDownload = (content: string, filename: string, key: string) => {
    const blob = new Blob([content], { type: 'text/plain' });
    const url = URL.createObjectURL(blob);
    const a = Object.assign(document.createElement('a'), { href: url, download: filename });
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
    flashBtn(key);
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

        alicePrivateKey.value = data.data.private_key;
        alicePublicKey.value = data.data.public_key;
        bobPrivateKey.value = data.data.private_key;
        bobPublicKeyDisplay.value = data.data.public_key;

        aliceSharedSecret.value = '';
        bobSharedSecret.value = '';

        successMsg.value = `ECC (${data.data.curve_name}) key pair generated!`;
        setTimeout(() => {
            successMsg.value = null;
        }, 3000);
    } catch (e) {
        error.value = e instanceof Error ? e.message : 'Key generation failed.';
    } finally {
        loadingKeys.value = false;
    }
};

const prefillReceiverPublicKey = () => {
    receiverPublicKey.value = generatedPublicKey.value;
    flashBtn('use-pub-key');
};

const prefillSenderPrivateKey = () => {
    senderPrivateKey.value = generatedPrivateKey.value;
    flashBtn('use-priv-key');
};

// ─── ECDSA Signing ────────────────────────────────────────────────────────────

const signMessage = async () => {
    signError.value = null;
    if (!senderMessage.value.trim()) {
        signError.value = 'Please enter a message to sign.';
        return;
    }
    if (!senderPrivateKey.value.trim()) {
        signError.value = 'Please paste your private key.';
        return;
    }
    if (!isPem(senderPrivateKey.value)) {
        signError.value = 'Invalid PEM-encoded EC private key.';
        return;
    }

    loadingSign.value = true;
    signResult.value = null;
    try {
        const res = await post('tools.ecc.sign', {
            message: senderMessage.value,
            private_key: senderPrivateKey.value,
            curve: selectedCurve.value,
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

const sendToReceiver = () => {
    if (!signResult.value) return;
    receiverMessage.value = senderMessage.value;
    receiverSignature.value = signResult.value.signature;
    flashBtn('send-to-receiver');
};

// ─── ECDSA Verification ───────────────────────────────────────────────────────

const verifySignature = async () => {
    verifyError.value = null;
    if (!receiverMessage.value.trim()) {
        verifyError.value = 'Please enter the message.';
        return;
    }
    if (!receiverSignature.value.trim()) {
        verifyError.value = 'Please paste the signature.';
        return;
    }
    if (!receiverPublicKey.value.trim()) {
        verifyError.value = "Please paste the sender's public key.";
        return;
    }
    if (!isPem(receiverPublicKey.value)) {
        verifyError.value = 'Invalid PEM-encoded EC public key.';
        return;
    }

    loadingVerify.value = true;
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

// ─── ECDH ─────────────────────────────────────────────────────────────────────

const computeAliceSecret = async () => {
    if (!alicePrivateKey.value || !bobPublicKey.value) {
        error.value = "Generate keys and provide Bob's public key first.";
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
        if (res.ok && data.success) aliceSharedSecret.value = data.data.shared_secret;
    } catch {
        error.value = 'Failed to compute shared secret.';
    } finally {
        loadingSecret.value = false;
    }
};

const computeBobSecret = async () => {
    if (!bobPrivateKey.value || !alicePublicKey.value) {
        error.value = "Provide Alice's public key first.";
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
        if (res.ok && data.success) bobSharedSecret.value = data.data.shared_secret;
    } catch {
        error.value = 'Failed to compute shared secret.';
    } finally {
        loadingSecret.value = false;
    }
};
</script>

<style scoped>
/* ─── Shell ──────────────────────────────────────────────────────────── */

.ecc-shell {
    max-width: 1080px;
    margin: 0 auto;
    padding-bottom: 3rem;
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

/* ─── Header ─────────────────────────────────────────────────────────── */

.ecc-header {
    margin-bottom: 0.5rem;
}

.ecc-badge {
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

.ecc-title {
    font-size: 1.75rem;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--tool-text-1);
    margin: 0 0 0.5rem;
    line-height: 1.2;
}

.ecc-subtitle {
    font-size: 0.875rem;
    color: var(--tool-text-2);
    line-height: 1.6;
    max-width: 560px;
    margin: 0;
}

/* ─── Panel ──────────────────────────────────────────────────────────── */

.ecc-panel {
    background: var(--tool-surface);
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-lg);
    padding: 1.5rem;
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

.ecc-panel--enc {
    border-left: 3px solid var(--tool-enc-border);
}

.ecc-panel--dec {
    border-left: 3px solid var(--tool-dec-border);
}

.ecc-panel-header {
    display: flex;
    align-items: flex-start;
    gap: 0.875rem;
}

.ecc-panel-icon {
    width: 2.25rem;
    height: 2.25rem;
    border-radius: var(--tool-r-md);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.ecc-panel-icon--accent {
    background: var(--tool-accent-dim);
    color: var(--tool-accent);
    border: 1px solid var(--tool-accent-border);
}
.ecc-panel-icon--enc {
    background: var(--tool-enc-dim);
    color: var(--tool-enc);
    border: 1px solid var(--tool-enc-border);
}
.ecc-panel-icon--dec {
    background: var(--tool-dec-dim);
    color: var(--tool-dec);
    border: 1px solid var(--tool-dec-border);
}
.ecc-panel-icon--warn {
    background: var(--tool-warn-dim);
    color: var(--tool-warn);
    border: 1px solid var(--tool-warn-border);
}

.ecc-panel-title {
    font-size: 0.9375rem;
    font-weight: 700;
    color: var(--tool-text-1);
    margin: 0 0 0.2rem;
}

.ecc-panel-desc {
    font-size: 0.775rem;
    color: var(--tool-text-2);
    margin: 0;
    line-height: 1.5;
}

/* ─── Dual-panel layout ──────────────────────────────────────────────── */

.ecc-dual-panel {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.5rem;
}

@media (min-width: 860px) {
    .ecc-dual-panel {
        grid-template-columns: 1fr 1fr;
        align-items: start;
    }
}

/* ─── Field ──────────────────────────────────────────────────────────── */

.ecc-field {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.ecc-field-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.ecc-label {
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: var(--tool-text-2);
}
.ecc-label--enc {
    color: var(--tool-enc-text);
}
.ecc-label--dec {
    color: var(--tool-dec-text);
}
.ecc-label--success {
    color: var(--tool-success-text);
}

.ecc-char-count {
    font-size: 0.7rem;
    font-family: var(--tool-font-mono);
    color: var(--tool-text-3);
}

.ecc-hint {
    font-size: 0.7rem;
    color: var(--tool-text-3);
    margin: 0;
    line-height: 1.5;
}

/* ─── Segmented Control ──────────────────────────────────────────────── */

.ecc-segments {
    display: flex;
    background: var(--tool-seg-bg);
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-md);
    padding: 3px;
    gap: 3px;
}

.ecc-segment {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 2px;
    padding: 0.5rem 0.875rem;
    border-radius: 7px;
    border: none;
    background: transparent;
    cursor: pointer;
    transition:
        background 0.15s,
        box-shadow 0.15s;
}

.ecc-segment--active {
    background: var(--tool-seg-active-bg);
    box-shadow: var(--tool-seg-shadow);
}

.ecc-seg-name {
    font-size: 0.8125rem;
    font-weight: 600;
    color: var(--tool-text-2);
    transition: color 0.15s;
}
.ecc-segment--active .ecc-seg-name {
    color: var(--tool-text-1);
}

.ecc-seg-meta {
    font-size: 0.65rem;
    font-family: var(--tool-font-mono);
    color: var(--tool-text-3);
    transition: color 0.15s;
}
.ecc-segment--active .ecc-seg-meta {
    color: var(--tool-accent);
}

/* ─── Textarea ───────────────────────────────────────────────────────── */

.ecc-textarea {
    width: 100%;
    background: var(--tool-input-bg);
    border: 1px solid var(--tool-input-border);
    border-radius: var(--tool-r-md);
    padding: 0.625rem 0.75rem;
    font-size: 0.8125rem;
    color: var(--tool-text-1);
    resize: vertical;
    outline: none;
    transition:
        border-color 0.15s,
        box-shadow 0.15s;
    line-height: 1.6;
}
.ecc-textarea::placeholder {
    color: var(--tool-text-3);
    font-size: 0.75rem;
}
.ecc-textarea:focus {
    border-color: var(--tool-accent-border);
    box-shadow: var(--tool-input-focus-ring);
}

.ecc-textarea--mono {
    font-family: var(--tool-font-mono);
    font-size: 0.75rem;
}

.ecc-textarea--readonly {
    background: var(--tool-code-bg);
    border-color: var(--tool-code-border);
    cursor: default;
}

.ecc-textarea--enc {
    background: var(--tool-enc-dim);
    border-color: var(--tool-enc-border);
}

.ecc-textarea--ok {
    background: var(--tool-ok-dim);
    border-color: var(--tool-ok-border);
}

/* ─── Buttons ────────────────────────────────────────────────────────── */

.ecc-cta {
    display: flex;
    justify-content: flex-start;
}

.ecc-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.625rem 1.25rem;
    border: none;
    border-radius: var(--tool-r-md);
    font-size: 0.875rem;
    font-weight: 600;
    cursor: pointer;
    transition:
        background 0.15s,
        transform 0.1s,
        box-shadow 0.15s;
}
.ecc-btn:disabled {
    opacity: 0.55;
    cursor: not-allowed;
}

.ecc-btn--accent {
    background: var(--tool-accent);
    color: #fff;
    box-shadow: var(--tool-btn-accent-shadow);
}
.ecc-btn--accent:hover:not(:disabled) {
    background: var(--tool-accent-hover);
    box-shadow: var(--tool-btn-accent-hover-shadow);
    transform: translateY(-1px);
}
.ecc-btn--accent:active:not(:disabled) {
    transform: translateY(0);
}

.ecc-btn--enc {
    background: var(--tool-enc);
    color: var(--tool-enc-btn-text);
    box-shadow: var(--tool-btn-enc-shadow);
}
.ecc-btn--enc:hover:not(:disabled) {
    background: var(--tool-enc-hover);
    box-shadow: var(--tool-btn-enc-hover-shadow);
    transform: translateY(-1px);
}
.ecc-btn--enc:active:not(:disabled) {
    transform: translateY(0);
}

.ecc-btn--dec {
    background: var(--tool-dec);
    color: var(--tool-dec-btn-text);
    box-shadow: var(--tool-btn-dec-shadow);
}
.ecc-btn--dec:hover:not(:disabled) {
    background: var(--tool-dec-hover);
    box-shadow: var(--tool-btn-dec-hover-shadow);
    transform: translateY(-1px);
}
.ecc-btn--dec:active:not(:disabled) {
    transform: translateY(0);
}

.ecc-btn--success {
    background: var(--tool-success);
    color: #fff;
    box-shadow: 0 1px 3px var(--tool-success-border);
}
.ecc-btn--success:hover:not(:disabled) {
    filter: brightness(1.08);
    transform: translateY(-1px);
}

.ecc-btn--done {
    background: var(--tool-ok);
    color: #fff;
}

/* ─── Divider ────────────────────────────────────────────────────────── */

.ecc-divider {
    height: 1px;
    background: var(--tool-border);
    margin: 0.25rem 0;
}

/* ─── Key Grid ───────────────────────────────────────────────────────── */

.ecc-key-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1rem;
}

@media (min-width: 720px) {
    .ecc-key-grid {
        grid-template-columns: 1fr 1fr;
    }
}

.ecc-key-card {
    background: var(--tool-card-bg);
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-md);
    padding: 1rem;
    display: flex;
    flex-direction: column;
    gap: 0.625rem;
}

.ecc-key-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.ecc-key-label {
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: var(--tool-text-2);
}

.ecc-key-actions {
    display: flex;
    gap: 0.375rem;
}

/* ─── Action Button (small inline) ──────────────────────────────────── */

.ecc-action-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.3rem 0.625rem;
    font-size: 0.72rem;
    font-weight: 500;
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-sm);
    background: transparent;
    color: var(--tool-text-2);
    cursor: pointer;
    transition:
        color 0.15s,
        border-color 0.15s,
        background 0.15s;
}
.ecc-action-btn:hover {
    color: var(--tool-text-1);
    border-color: var(--tool-border-strong);
    background: var(--tool-surface-hover);
}
.ecc-action-btn--done {
    color: var(--tool-ok-text);
    border-color: var(--tool-ok-border);
    background: var(--tool-ok-dim);
}

/* ─── Use Button ─────────────────────────────────────────────────────── */

.ecc-use-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.4rem 0.875rem;
    font-size: 0.775rem;
    font-weight: 500;
    border: 1px solid var(--tool-accent-border);
    border-radius: var(--tool-r-sm);
    background: var(--tool-accent-dim);
    color: var(--tool-accent);
    cursor: pointer;
    width: 100%;
    justify-content: center;
    transition: filter 0.15s;
}
.ecc-use-btn:hover {
    filter: brightness(1.06);
}
.ecc-use-btn--done {
    border-color: var(--tool-ok-border);
    background: var(--tool-ok-dim);
    color: var(--tool-ok-text);
}

/* ─── Warning Strip ──────────────────────────────────────────────────── */

.ecc-warn-strip {
    display: flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.375rem 0.625rem;
    background: var(--tool-warn-dim);
    border: 1px solid var(--tool-warn-border);
    border-radius: var(--tool-r-sm);
    font-size: 0.72rem;
    font-weight: 600;
    color: var(--tool-warn-text);
}

/* ─── Error Banner ───────────────────────────────────────────────────── */

.ecc-error-banner {
    display: flex;
    align-items: flex-start;
    gap: 0.625rem;
    padding: 0.75rem;
    background: var(--tool-danger-dim);
    border: 1px solid var(--tool-danger-border);
    border-radius: var(--tool-r-md);
    color: var(--tool-danger-text);
    font-size: 0.8125rem;
}

/* ─── Verify Result ──────────────────────────────────────────────────── */

.ecc-verify-result {
    display: flex;
    align-items: flex-start;
    gap: 0.875rem;
    padding: 1rem;
    border-radius: var(--tool-r-md);
    border: 1px solid var(--tool-border);
}
.ecc-verify-result--valid {
    background: var(--tool-ok-dim);
    border-color: var(--tool-ok-border);
}
.ecc-verify-result--invalid {
    background: var(--tool-danger-dim);
    border-color: var(--tool-danger-border);
}

.ecc-verify-icon {
    width: 2.25rem;
    height: 2.25rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.ecc-verify-icon--valid {
    background: var(--tool-ok-dim);
    color: var(--tool-ok);
    border: 1px solid var(--tool-ok-border);
}
.ecc-verify-icon--invalid {
    background: var(--tool-danger-dim);
    color: var(--tool-danger);
    border: 1px solid var(--tool-danger-border);
}

.ecc-verify-title {
    font-size: 0.9375rem;
    font-weight: 700;
    color: var(--tool-text-1);
    margin: 0 0 0.2rem;
}

.ecc-verify-msg {
    font-size: 0.775rem;
    color: var(--tool-text-2);
    margin: 0;
    line-height: 1.5;
}

/* ─── ECDH Grid ──────────────────────────────────────────────────────── */

.ecc-ecdh-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1rem;
}

@media (min-width: 720px) {
    .ecc-ecdh-grid {
        grid-template-columns: 1fr 1fr;
    }
}

.ecc-person-card {
    background: var(--tool-card-bg);
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-md);
    padding: 1.125rem;
    display: flex;
    flex-direction: column;
    gap: 0.875rem;
}
.ecc-person-card--alice {
    border-top: 3px solid var(--tool-accent-border);
}
.ecc-person-card--bob {
    border-top: 3px solid var(--tool-success-border);
}

.ecc-person-label {
    display: flex;
    align-items: center;
    gap: 0.375rem;
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--tool-text-2);
    margin: 0;
}
.ecc-person-card--alice .ecc-person-label {
    color: var(--tool-accent);
}
.ecc-person-card--bob .ecc-person-label {
    color: var(--tool-success);
}

/* ─── Match Result ───────────────────────────────────────────────────── */

.ecc-match-result {
    display: flex;
    align-items: flex-start;
    gap: 0.875rem;
    padding: 1rem;
    background: var(--tool-ok-dim);
    border: 1px solid var(--tool-ok-border);
    border-radius: var(--tool-r-md);
}

.ecc-match-icon {
    width: 2.25rem;
    height: 2.25rem;
    border-radius: var(--tool-r-md);
    background: var(--tool-ok-dim);
    border: 1px solid var(--tool-ok-border);
    color: var(--tool-ok);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.ecc-match-title {
    font-size: 0.9375rem;
    font-weight: 700;
    color: var(--tool-ok-text);
    margin: 0 0 0.2rem;
}

.ecc-match-msg {
    font-size: 0.775rem;
    color: var(--tool-text-2);
    margin: 0;
    line-height: 1.5;
}

/* ─── Educational Sections ───────────────────────────────────────────── */

.ecc-edu-sections {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1rem;
}

@media (min-width: 720px) {
    .ecc-edu-sections {
        grid-template-columns: 1fr 1fr 1fr;
    }
}

.ecc-edu-block {
    background: var(--tool-card-bg);
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-md);
    padding: 1rem;
    display: flex;
    flex-direction: column;
    gap: 0.875rem;
}

.ecc-edu-block-title {
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    margin: 0;
    padding-bottom: 0.625rem;
    border-bottom: 1px solid var(--tool-border);
}
.ecc-edu-block-title--accent {
    color: var(--tool-accent);
}
.ecc-edu-block-title--enc {
    color: var(--tool-enc-text);
}
.ecc-edu-block-title--dec {
    color: var(--tool-dec-text);
}

/* ─── Steps List ─────────────────────────────────────────────────────── */

.ecc-steps-list {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.ecc-step {
    display: flex;
    gap: 0.625rem;
    align-items: flex-start;
}

.ecc-step-num {
    width: 1.375rem;
    height: 1.375rem;
    border-radius: 50%;
    font-size: 0.65rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-top: 0.1rem;
}
.ecc-step-num--accent {
    background: var(--tool-accent-dim);
    color: var(--tool-accent);
    border: 1px solid var(--tool-accent-border);
}
.ecc-step-num--enc {
    background: var(--tool-enc-dim);
    color: var(--tool-enc-text);
    border: 1px solid var(--tool-enc-border);
}
.ecc-step-num--dec {
    background: var(--tool-dec-dim);
    color: var(--tool-dec-text);
    border: 1px solid var(--tool-dec-border);
}

.ecc-step-body {
    flex: 1;
}

.ecc-step-name {
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--tool-text-1);
    margin: 0 0 0.2rem;
}

.ecc-step-desc {
    font-size: 0.7rem;
    color: var(--tool-text-2);
    margin: 0;
    line-height: 1.55;
}

/* ─── Table ──────────────────────────────────────────────────────────── */

.ecc-table-wrap {
    overflow-x: auto;
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-md);
}

.ecc-table {
    width: 100%;
    font-size: 0.8125rem;
    border-collapse: collapse;
}

.ecc-table thead tr {
    background: var(--tool-surface-hover);
    border-bottom: 1px solid var(--tool-border-strong);
}

.ecc-table th {
    text-align: left;
    padding: 0.75rem 1rem;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: var(--tool-text-2);
}

.ecc-table td {
    padding: 0.75rem 1rem;
    color: var(--tool-text-1);
    border-bottom: 1px solid var(--tool-border);
}

.ecc-table tbody tr:last-child td {
    border-bottom: none;
}
.ecc-table tbody tr:hover {
    background: var(--tool-surface-hover);
}

.ecc-th--accent {
    color: var(--tool-accent) !important;
}
.ecc-td--accent {
    color: var(--tool-accent);
    font-weight: 500;
}

/* ─── Education Cards ────────────────────────────────────────────────── */

.ecc-edu-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.75rem;
}

@media (max-width: 520px) {
    .ecc-edu-grid {
        grid-template-columns: 1fr;
    }
}

.ecc-edu-card {
    padding: 0.875rem;
    background: var(--tool-card-bg);
    border: 1px solid var(--tool-border);
    border-radius: var(--tool-r-md);
    display: flex;
    flex-direction: column;
    gap: 0.375rem;
}

.ecc-edu-icon {
    width: 2rem;
    height: 2rem;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 0.25rem;
}
.ecc-edu-icon--accent {
    background: var(--tool-accent-dim);
    color: var(--tool-accent);
    border: 1px solid var(--tool-accent-border);
}
.ecc-edu-icon--success {
    background: var(--tool-success-dim);
    color: var(--tool-success);
    border: 1px solid var(--tool-success-border);
}
.ecc-edu-icon--warn {
    background: var(--tool-warn-dim);
    color: var(--tool-warn);
    border: 1px solid var(--tool-warn-border);
}
.ecc-edu-icon--danger {
    background: var(--tool-danger-dim);
    color: var(--tool-danger);
    border: 1px solid var(--tool-danger-border);
}

.ecc-edu-card-title {
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--tool-text-1);
    margin: 0;
    line-height: 1.3;
}

.ecc-edu-card-body {
    font-size: 0.7rem;
    color: var(--tool-text-2);
    margin: 0;
    line-height: 1.55;
}

/* ─── Toast ──────────────────────────────────────────────────────────── */

.ecc-toast {
    position: fixed;
    bottom: 1.5rem;
    right: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.875rem 1rem;
    border-radius: var(--tool-r-md);
    border: 1px solid var(--tool-border);
    background: var(--tool-surface);
    box-shadow: var(--tool-shadow-toast);
    font-size: 0.875rem;
    z-index: 50;
    max-width: 380px;
}

.ecc-toast--error {
    background: var(--tool-danger-dim);
    border-color: var(--tool-danger-border);
    color: var(--tool-danger-text);
}
.ecc-toast--success {
    background: var(--tool-ok-dim);
    border-color: var(--tool-ok-border);
    color: var(--tool-ok-text);
}

.ecc-toast-close {
    background: none;
    border: none;
    cursor: pointer;
    color: inherit;
    opacity: 0.7;
    padding: 0.125rem;
    display: flex;
    align-items: center;
    transition: opacity 0.15s;
}
.ecc-toast-close:hover {
    opacity: 1;
}

/* ─── Transitions ────────────────────────────────────────────────────── */

.ecc-reveal-enter-active {
    transition:
        opacity 0.25s ease,
        transform 0.25s ease;
}
.ecc-reveal-leave-active {
    transition:
        opacity 0.2s ease,
        transform 0.2s ease;
}
.ecc-reveal-enter-from {
    opacity: 0;
    transform: translateY(-8px);
}
.ecc-reveal-leave-to {
    opacity: 0;
    transform: translateY(-4px);
}

.ecc-toast-enter-active {
    transition:
        opacity 0.3s ease,
        transform 0.3s ease;
}
.ecc-toast-leave-active {
    transition:
        opacity 0.25s ease,
        transform 0.25s ease;
}
.ecc-toast-enter-from {
    opacity: 0;
    transform: translateY(12px);
}
.ecc-toast-leave-to {
    opacity: 0;
    transform: translateY(12px);
}
</style>
