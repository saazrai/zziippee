<script setup lang="ts">
import Card from '@/Components/shadcn/ui/card/Card.vue';
import CardContent from '@/Components/shadcn/ui/card/CardContent.vue';
import CardHeader from '@/Components/shadcn/ui/card/CardHeader.vue';
import HeadingSmall from '@/Components/HeadingSmall.vue';
import Icon from '@/Components/Icon.vue';
</script>

<template>
	<div class="space-y-4">
			<!-- What is Hashing? -->
			<Card class="bg-gradient-to-br from-pink-950/30 to-purple-950/30 border-pink-500/30 backdrop-blur-sm relative overflow-hidden">
				<div class="absolute inset-0 bg-gradient-to-r from-pink-500/10 via-purple-500/10 to-transparent pointer-events-none"></div>
				<div class="absolute top-0 right-0 w-32 h-32 bg-pink-500/20 rounded-full blur-3xl"></div>
				<CardHeader class="border-b border-pink-500/20 relative">
					<HeadingSmall icon="hash" class="text-pink-300">
					WHAT IS HASHING?
					</HeadingSmall>
				</CardHeader>
				<CardContent class="space-y-3 text-sm relative">
					<p class="text-pink-100/80 leading-relaxed">
					Password hashing is a <span class="text-pink-300 font-semibold">one-way mathematical function</span> that converts a password into a fixed-length string of characters.
					</p>
					<div class="rounded-lg bg-black/40 border border-pink-500/20 p-4">
						<p class="text-xs font-mono text-pink-200/70 mb-2">KEY CHARACTERISTICS:</p>
						<ul class="space-y-1 text-xs">
							<li class="flex items-start gap-2">
								<Icon name="check" class="w-3 h-3 text-pink-400 mt-0.5 flex-shrink-0" />
								<span class="text-pink-100/70">One-way: Cannot be reversed to get the original password</span>
							</li>
							<li class="flex items-start gap-2">
								<Icon name="check" class="w-3 h-3 text-pink-400 mt-0.5 flex-shrink-0" />
								<span class="text-pink-100/70">Unique: Same input always produces the same hash</span>
							</li>
							<li class="flex items-start gap-2">
								<Icon name="check" class="w-3 h-3 text-pink-400 mt-0.5 flex-shrink-0" />
								<span class="text-pink-100/70">Fast verification: Can quickly check if passwords match</span>
							</li>
						</ul>
					</div>
				</CardContent>
			</Card>

			<!-- Hashing vs Encryption -->
			<Card class="bg-gradient-to-br from-cyan-950/30 to-blue-950/30 border-cyan-500/30 backdrop-blur-sm relative overflow-hidden">
				<div class="absolute inset-0 bg-gradient-to-r from-cyan-500/10 via-blue-500/10 to-transparent pointer-events-none"></div>
				<div class="absolute bottom-0 left-0 w-32 h-32 bg-cyan-500/20 rounded-full blur-3xl"></div>
				<CardHeader class="border-b border-cyan-500/20 relative">
					<HeadingSmall icon="shield" class="text-cyan-300">
					HASHING VS ENCRYPTION
					</HeadingSmall>
				</CardHeader>
				<CardContent class="space-y-3 relative">
					<div class="rounded-lg bg-black/40 border border-cyan-500/20 p-4">
						<p class="text-xs font-mono text-cyan-200/70 mb-2">THE CRITICAL DIFFERENCE:</p>
						<div class="space-y-2 text-xs">
							<div class="flex gap-2">
								<div class="w-1 h-full bg-cyan-500 rounded flex-shrink-0"></div>
								<div>
									<p class="font-semibold text-cyan-100">ENCRYPTION (AES, RSA)</p>
									<p class="text-cyan-100/60">Two-way: Can be decrypted with a key. Used for data that needs to be retrieved.</p>
								</div>
							</div>
							<div class="flex gap-2">
								<div class="w-1 h-full bg-purple-500 rounded flex-shrink-0"></div>
								<div>
									<p class="font-semibold text-purple-100">HASHING (BCRYPT, ARGON2)</p>
									<p class="text-purple-100/60">One-way: Cannot be reversed. Used for passwords that must never be revealed.</p>
								</div>
							</div>
						</div>
					</div>
					<p class="text-sm text-cyan-100/80 leading-relaxed">
						<span class="text-purple-300 font-semibold">Why hashing for passwords?</span> If a database is compromised, hashed passwords cannot be directly used by attackers.
					</p>
				</CardContent>
			</Card>

			<!-- What is Salt? -->
			<Card class="bg-gradient-to-br from-amber-950/30 to-orange-950/30 border-amber-500/30 backdrop-blur-sm relative overflow-hidden">
				<div class="absolute inset-0 bg-gradient-to-r from-amber-500/10 via-orange-500/10 to-transparent pointer-events-none"></div>
				<div class="absolute top-0 right-0 w-32 h-32 bg-amber-500/20 rounded-full blur-3xl"></div>
				<CardHeader class="border-b border-amber-500/20 relative">
					<HeadingSmall icon="key" class="text-amber-300">
					WHAT IS SALT?
					</HeadingSmall>
				</CardHeader>
				<CardContent class="space-y-3 text-sm relative">
					<p class="text-amber-100/80 leading-relaxed">
					A <span class="text-amber-300 font-semibold">random value</span> added to a password before hashing. BCrypt automatically generates and stores a unique salt with each hash.
					</p>
					<div class="rounded-lg bg-black/40 border border-amber-500/20 p-4">
						<p class="text-xs font-mono text-amber-200/70 mb-2">WHY SALT MATTERS:</p>
						<ul class="space-y-2 text-xs">
							<li class="flex items-start gap-2">
								<Icon name="shield" class="w-3 h-3 text-amber-400 mt-0.5 flex-shrink-0" />
								<span class="text-amber-100/70">Prevents rainbow table attacks (pre-computed hash databases)</span>
							</li>
							<li class="flex items-start gap-2">
								<Icon name="lock" class="w-3 h-3 text-amber-400 mt-0.5 flex-shrink-0" />
								<span class="text-amber-100/70">Same password = different hashes every time</span>
							</li>
							<li class="flex items-start gap-2">
								<Icon name="users" class="w-3 h-3 text-amber-400 mt-0.5 flex-shrink-0" />
								<span class="text-amber-100/70">Prevents attackers from seeing which users have the same password</span>
							</li>
						</ul>
					</div>
					<div class="bg-amber-950/40 border border-amber-500/30 rounded-lg p-4">
						<p class="text-xs font-mono text-amber-200/70 mb-1">EXAMPLE (SAME PASSWORD, DIFFERENT HASHES):</p>
						<div class="space-y-1 text-[10px] font-mono break-all">
							<div class="text-amber-100/90">
							Password@123 → $2y$12$N9qo8uLOickgx2ZMRZoMye...
							</div>
							<div class="text-amber-100/90">
							Password@123 → $2y$12$xR7L8pQnVxKj2mNpQrStUv...
							</div>
							<div class="text-amber-100/90">
							Password@123 → $2y$12$kL9mNoPqRsTuVwXyZaBcDe...
							</div>
						</div>
					</div>
				</CardContent>
			</Card>

			<!-- What is Cost Factor? -->
			<Card class="bg-gradient-to-br from-emerald-950/30 to-teal-950/30 border-emerald-500/30 backdrop-blur-sm relative overflow-hidden">
				<div class="absolute inset-0 bg-gradient-to-r from-emerald-500/10 via-teal-500/10 to-transparent pointer-events-none"></div>
				<div class="absolute bottom-0 left-0 w-32 h-32 bg-emerald-500/20 rounded-full blur-3xl"></div>
				<CardHeader class="border-b border-emerald-500/20 relative">
					<HeadingSmall icon="clock" class="text-emerald-300">
					WHAT IS COST FACTOR?
					</HeadingSmall>
				</CardHeader>
				<CardContent class="space-y-3 text-sm relative">
					<p class="text-emerald-100/80 leading-relaxed">
					The <span class="text-emerald-300 font-semibold">cost factor</span> (also called work factor or rounds) determines how many iterations BCrypt uses. Higher cost = more secure but slower.
					</p>
					<div class="rounded-lg bg-black/40 border border-emerald-500/20 p-4">
						<p class="text-xs font-mono text-emerald-200/70 mb-2">HOW IT WORKS:</p>
						<p class="text-xs text-emerald-100/70 mb-2 font-mono">
						COST FACTOR 12 MEANS: 2<sup>12</sup> = <span class="text-emerald-300 font-semibold">4,096 ITERATIONS</span>
						</p>
						<div class="space-y-1 text-xs font-mono">
							<div class="flex justify-between text-emerald-100/70">
								<span>COST 8:</span>
								<span class="text-emerald-400">2<sup>8</sup> = 256 ITERATIONS</span>
							</div>
							<div class="flex justify-between text-emerald-100/70">
								<span>COST 10:</span>
								<span class="text-emerald-400">2<sup>10</sup> = 1,024 ITERATIONS</span>
							</div>
							<div class="flex justify-between text-emerald-100/70">
								<span>COST 12:</span>
								<span class="text-emerald-300 font-semibold">2<sup>12</sup> = 4,096 ITERATIONS</span>
							</div>
							<div class="flex justify-between text-emerald-100/70">
								<span>COST 14:</span>
								<span class="text-red-400">2<sup>14</sup> = 16,384 ITERATIONS</span>
							</div>
						</div>
					</div>
					<p class="text-xs text-emerald-200/60 font-mono">
						<strong>TRADE-OFF:</strong> HIGHER COST MAKES BRUTE-FORCE ATTACKS EXPONENTIALLY HARDER, BUT ALSO SLOWS DOWN LEGITIMATE LOGINS. ADJUST BASED ON YOUR SERVER'S PERFORMANCE.
					</p>
				</CardContent>
			</Card>

			<!-- Why BCrypt > MD5/SHA1 -->
			<Card class="bg-gradient-to-br from-violet-950/30 to-fuchsia-950/30 border-violet-500/30 backdrop-blur-sm relative overflow-hidden">
				<div class="absolute inset-0 bg-gradient-to-r from-violet-500/10 via-fuchsia-500/10 to-transparent pointer-events-none"></div>
				<div class="absolute top-0 right-0 w-32 h-32 bg-violet-500/20 rounded-full blur-3xl"></div>
				<CardHeader class="border-b border-violet-500/20 relative">
					<HeadingSmall icon="shield-check" class="text-violet-300">
					WHY BCRYPT IS BETTER THAN MD5/SHA1
					</HeadingSmall>
				</CardHeader>
				<CardContent class="space-y-3 relative">
					<div class="space-y-2 text-sm">
						<div class="rounded-lg bg-black/40 border border-violet-500/20 p-4">
							<div class="flex items-start gap-2 mb-2">
								<Icon name="circle-x" class="w-4 h-4 text-red-400 mt-0.5 flex-shrink-0" />
								<div>
									<p class="font-semibold text-red-100">MD5 / SHA1 / SHA256</p>
									<p class="text-xs text-red-100/70 mt-1">
									Designed for speed. Modern GPUs can compute billions per second. A 12-character password can be cracked in minutes using rainbow tables or brute force.
									</p>
								</div>
							</div>
							<div class="flex items-start gap-2">
								<Icon name="circle-check" class="w-4 h-4 text-emerald-400 mt-0.5 flex-shrink-0" />
								<div>
									<p class="font-semibold text-emerald-100">BCrypt</p>
									<p class="text-xs text-emerald-100/70 mt-1">
									Designed to be slow. Adjustable cost factor means you can increase it as hardware improves. Built-in salt prevents rainbow table attacks.
									</p>
								</div>
							</div>
						</div>
					</div>
					<div class="bg-violet-950/40 border border-violet-500/30 rounded-lg p-4">
						<p class="text-xs font-mono text-violet-200/70 mb-2">REAL-WORLD IMPACT:</p>
						<ul class="space-y-1 text-xs text-violet-100/80">
							<li>• 2007: MD5 hash cracked in seconds</li>
							<li>• 2010: Rainbow tables for common passwords available online</li>
							<li>• Today: BCrypt with cost 12+ remains secure against most attacks</li>
						</ul>
					</div>
				</CardContent>
			</Card>

			<!-- Hash Structure Explained -->
			<Card class="bg-gradient-to-br from-cyan-950/30 to-indigo-950/30 border-cyan-500/30 backdrop-blur-sm relative overflow-hidden">
				<div class="absolute inset-0 bg-gradient-to-r from-cyan-500/10 via-indigo-500/10 to-transparent pointer-events-none"></div>
				<div class="absolute bottom-0 left-0 w-32 h-32 bg-cyan-500/20 rounded-full blur-3xl"></div>
				<CardHeader class="border-b border-cyan-500/20 relative">
					<HeadingSmall icon="file-text" class="text-cyan-300">
					BCRYPT HASH STRUCTURE
					</HeadingSmall>
				</CardHeader>
				<CardContent class="space-y-3 relative">
					<p class="text-cyan-100/80 leading-relaxed">
					BCrypt hashes have a specific format that encodes all necessary information:
					</p>
					<div class="bg-black/60 rounded-lg p-4 font-mono text-xs overflow-x-auto border border-cyan-500/30">
						<div class="space-y-2">
							<div class="flex">
								<span class="text-fuchsia-400 font-bold w-20 flex-shrink-0">$2y$</span>
								<span class="text-cyan-300/60">ALGORITHM IDENTIFIER</span>
							</div>
							<div class="flex">
								<span class="text-emerald-400 font-bold w-20 flex-shrink-0">12$</span>
								<span class="text-cyan-300/60">COST FACTOR (2<sup>12</sup> ITERATIONS)</span>
							</div>
							<div class="flex">
								<span class="text-amber-400 font-bold w-20 flex-shrink-0">N9qo8uLOickgx2ZMRZoM</span>
								<span class="text-cyan-300/60">16-BYTE SALT (BASE64 ENCODED)</span>
							</div>
							<div class="flex">
								<span class="text-purple-400 font-bold w-20 flex-shrink-0">yeIjZAgcfl7i9EIZG6EjB</span>
								<span class="text-cyan-300/60">24-BYTE HASH (BASE64 ENCODED)</span>
							</div>
							<div class="flex">
								<span class="text-rose-400 font-bold w-20 flex-shrink-0">QTEYH.z53D27</span>
								<span class="text-cyan-300/60">CHECKSUM (2 CHARACTERS)</span>
							</div>
						</div>
					</div>
					<p class="text-xs text-cyan-200/60 font-mono">
						<strong>NOTE:</strong> THE ENTIRE HASH (INCLUDING SALT) IS USED DURING VERIFICATION. YOU NEVER EXTRACT OR MODIFY PARTS OF THE HASH.
					</p>
				</CardContent>
			</Card>

			<!-- Laravel Password Storage -->
			<Card class="bg-gradient-to-br from-pink-950/30 to-rose-950/30 border-pink-500/30 backdrop-blur-sm relative overflow-hidden">
				<div class="absolute inset-0 bg-gradient-to-r from-pink-500/10 via-rose-500/10 to-transparent pointer-events-none"></div>
				<div class="absolute top-0 right-0 w-32 h-32 bg-pink-500/20 rounded-full blur-3xl"></div>
				<CardHeader class="border-b border-pink-500/20 relative">
					<HeadingSmall icon="database" class="text-pink-300">
					LARAVEL PASSWORD STORAGE
					</HeadingSmall>
				</CardHeader>
				<CardContent class="space-y-3 text-sm relative">
					<p class="text-pink-100/80 leading-relaxed">
					Laravel uses BCrypt by default for all password hashing. When you use:
					</p>
					<div class="bg-pink-950/40 border border-pink-500/30 rounded-lg p-3">
						<code class="text-xs font-mono text-pink-200">Hash::make($password)</code>
					</div>
					<p class="text-pink-100/80 leading-relaxed">
					Laravel automatically:
					</p>
					<ul class="space-y-1 text-xs text-pink-100/70 font-mono">
						<li>• GENERATES A CRYPTOGRAPHICALLY SECURE RANDOM SALT</li>
						<li>• USES THE CONFIGURED COST FACTOR (DEFAULT: 10 IN OLDER LARAVEL, 12 IN NEWER)</LI>
						<li>• STORES EVERYTHING IN ONE HASH STRING</LI>
						<li>• HANDLES VERIFICATION WITH Hash::check()</LI>
					</ul>
					<div class="rounded-lg bg-pink-950/40 border border-pink-500/30 p-3">
						<p class="text-xs font-mono text-pink-200/70 mb-1">SECURITY BEST PRACTICE:</p>
						<p class="text-xs text-pink-100/80">
							<strong>NEVER STORE PASSWORDS IN PLAINTEXT.</strong> ALWAYS USE A PROPER HASHING ALGORITHM LIKE BCRYPT, ARGON2, OR SCRYPT.
						</p>
					</div>
				</CardContent>
			</Card>

			<!-- Security Warnings -->
			<div class="space-y-3">
				<div class="rounded-xl border border-amber-500/30 bg-amber-950/30 backdrop-blur-sm p-4">
					<div class="flex items-start gap-3">
						<Icon name="triangle-alert" class="w-5 h-5 text-amber-400 mt-0.5 flex-shrink-0" />
						<div>
							<p class="text-sm font-semibold text-amber-200">
							COMMON PASSWORD SECURITY MISTAKES
							</p>
							<ul class="text-xs text-amber-100/70 mt-1 space-y-1 font-mono">
								<li>• USING MD5, SHA1, OR SHA256 FOR PASSWORDS</LI>
								<li>• STORING PASSWORDS IN PLAINTEXT</LI>
								<li>• NOT USING A UNIQUE SALT PER PASSWORD</LI>
								<li>• USING A COST FACTOR THAT'S TOO LOW</LI>
								<li>• IMPLEMENTING YOUR OWN HASHING ALGORITHM</LI>
							</ul>
						</div>
				</div>
				</div>

				<div class="rounded-xl border border-emerald-500/30 bg-emerald-950/30 backdrop-blur-sm p-4">
					<div class="flex items-start gap-3">
						<Icon name="circle-check" class="w-5 h-5 text-emerald-400 mt-0.5 flex-shrink-0" />
						<div>
							<p class="text-sm font-semibold text-emerald-200">
							SECURE PASSWORD STORAGE CHECKLIST
							</p>
							<ul class="text-xs text-emerald-100/70 mt-1 space-y-1 font-mono">
								<li>✓ USE BCRYPT, ARGON2, OR SCRYPT</LI>
								<li>✓ USE A COST FACTOR OF AT LEAST 10 (12 RECOMMENDED)</LI>
								<li>✓ LET THE ALGORITHM HANDLE SALT GENERATION</LI>
								<li>✓ NEVER LOG OR EXPOSE HASHES IN ERRORS</LI>
								<li>✓ USE HTTPS TO PROTECT PASSWORDS IN TRANSIT</LI>
							</ul>
						</div>
					</div>
				</div>
			</div>
	</div>
</template>
