<template>
  <Head>
    <title>Rainbow Table Simulation | Saaz Academy</title>
    <meta
      name="description"
      content="Educational simulation showing how attackers use precomputed hash tables (rainbow tables) to reverse MD5 and SHA-1 hashes."
    />
  </Head>

  <div class="space-y-6">
    <!-- Header -->
    <div>
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
        Rainbow Table Simulation
      </h1>
      <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
        See how attackers use precomputed hash tables to reverse weak hashes like MD5 and SHA-1.
        This is an educational simulation with a controlled dataset of 100 common passwords.
      </p>
    </div>

    <!-- ─── EDUCATION ALERT ───────────────────────────────────────── -->
    <Card
      class="rounded-2xl bg-amber-50 dark:bg-amber-900/20 border-amber-200 dark:border-amber-800"
    >
      <CardContent class="p-4">
        <div class="flex items-start gap-3">
          <Icon
            name="info"
            class="w-5 h-5 text-amber-600 dark:text-amber-400 mt-0.5"
          />
          <div class="space-y-1">
            <p class="text-sm text-amber-800 dark:text-amber-300 font-medium">
              What is a Rainbow Table?
            </p>
            <p class="text-xs text-amber-700 dark:text-amber-400 leading-relaxed">
              A rainbow table is a precomputed lookup table that maps hash values back to their
              original plaintext passwords. Instead of brute-forcing (trying every possible
              combination), attackers look up hashes in these tables for instant results.
              This works because many people use common passwords!
            </p>
          </div>
        </div>
      </CardContent>
    </Card>

    <!-- ─── SECTION 1: HASH INPUT ─────────────────────────────────── -->
    <Card
      class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700"
    >
      <CardHeader>
        <div class="flex items-center gap-2">
          <Icon name="search" class="w-5 h-5 text-blue-500" />
          <CardTitle>Hash Input</CardTitle>
        </div>
        <CardDescription>
          Enter a hash to look up in the rainbow table
        </CardDescription>
      </CardHeader>
      <CardContent class="space-y-4">
        <div class="space-y-2">
          <label class="text-base font-medium text-gray-700 dark:text-gray-300"
            >Hash Value</label
          >
          <Textarea
            v-model="inputHash"
            placeholder="Enter an MD5 (32 chars) or SHA-1 (40 chars) hex hash..."
            rows="3"
            class="font-mono text-sm"
            @input="resetResult"
          />
          <p class="text-xs text-gray-500 dark:text-gray-400">
            <Icon name="info" class="w-3 h-3 inline mr-1" />
            MD5 = 32 hex characters | SHA-1 = 40 hex characters
          </p>
        </div>

        <div class="space-y-2">
          <label class="text-base font-medium text-gray-700 dark:text-gray-300"
            >Hash Algorithm</label
          >
          <div class="flex gap-3">
            <Button
              :variant="algorithm === 'md5' ? 'default' : 'outline'"
              @click="algorithm = 'md5'"
              :class="
                algorithm === 'md5'
                  ? 'bg-blue-600 hover:bg-blue-700 text-white'
                  : ''
              "
            >
              MD5 (Vulnerable)
            </Button>
            <Button
              :variant="algorithm === 'sha1' ? 'default' : 'outline'"
              @click="algorithm = 'sha1'"
              :class="
                algorithm === 'sha1'
                  ? 'bg-blue-600 hover:bg-blue-700 text-white'
                  : ''
              "
            >
              SHA-1 (Vulnerable)
            </Button>
          </div>
          <p class="text-xs text-gray-500 dark:text-gray-400">
            <Icon
              name="alert-circle"
              class="w-3 h-3 inline mr-1"
            />
            Both MD5 and SHA-1 are vulnerable to rainbow table attacks
          </p>
        </div>

        <!-- Sample Hashes -->
        <div class="space-y-2">
          <label class="text-base font-medium text-gray-700 dark:text-gray-300"
            >Try These Sample Hashes</label
          >
          <div class="flex flex-wrap gap-2">
            <Button
              v-for="sample in sampleHashes"
              :key="sample.label"
              variant="outline"
              size="sm"
              @click="fillSample(sample)"
              class="text-xs"
            >
              {{ sample.label }}
            </Button>
          </div>
        </div>

        <!-- Salt Toggle -->
        <div class="space-y-2 pt-2">
          <label class="flex items-center gap-3 cursor-pointer">
            <div class="relative">
              <input
                type="checkbox"
                v-model="salted"
                class="sr-only peer"
              />
              <div
                class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"
              ></div>
            </div>
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300"
              >Apply Salt (Simulation)</span
            >
            <Icon
              name="shield"
              class="w-4 h-4 text-green-500"
              title="Salt prevents rainbow table attacks"
            />
          </label>
          <p class="text-xs text-gray-500 dark:text-gray-400 ml-14">
            <Icon
              name="shield"
              class="w-3 h-3 inline mr-1"
            />
            When enabled, the hash will NOT match (demonstrating salt protection)
          </p>
        </div>

        <Button
          :disabled="loading"
          @click="lookupHash"
          class="w-full bg-blue-600 hover:bg-blue-700 text-white"
        >
          <Icon
            v-if="loading"
            name="loader-2"
            class="w-4 h-4 mr-2 animate-spin"
          />
          <Icon v-else name="search" class="w-4 h-4 mr-2" />
          {{ loading ? 'Looking up...' : 'Lookup Hash' }}
        </Button>
      </CardContent>
    </Card>

    <!-- ─── SECTION 2: RESULT PANEL ──────────────────────────────── -->
    <template v-if="result">
      <Card
        :class="[
          'rounded-2xl border-2',
          result.found
            ? 'bg-green-50 dark:bg-green-900/20 border-green-300 dark:border-green-700'
            : 'bg-gray-50 dark:bg-gray-800 border-gray-300 dark:border-gray-700',
        ]"
      >
        <CardHeader>
          <div class="flex items-center gap-2">
            <Icon
              :name="result.found ? 'check-circle' : 'x-circle'"
              :class="[
                'w-5 h-5',
                result.found
                  ? 'text-green-600 dark:text-green-400'
                  : 'text-gray-500 dark:text-gray-400',
              ]"
            />
            <CardTitle>
              {{ result.found ? 'Hash Found!' : 'No Match Found' }}
            </CardTitle>
          </div>
          <CardDescription>
            {{
              result.found
                ? `Rainbow table attack succeeded in ${result.lookupTimeMs}ms`
                : result.salted
                  ? 'Salt prevented the lookup - password is protected'
                  : 'Password not in rainbow table (may be uncommon or complex)'
            }}
          </CardDescription>
        </CardHeader>
        <CardContent class="space-y-4">
          <div class="space-y-3">
            <div class="space-y-1">
              <span class="text-xs font-medium text-gray-500 dark:text-gray-400"
                >Input Hash</span
              >
              <code
                class="block text-sm bg-white dark:bg-gray-900 rounded px-3 py-2 border border-gray-200 dark:border-gray-700 font-mono break-all"
              >
                {{ result.inputHash }}
              </code>
            </div>

            <template v-if="result.found">
              <div class="space-y-1">
                <span class="text-xs font-medium text-green-600 dark:text-green-400"
                  >Plaintext Password</span
                >
                <code
                  class="block text-lg font-bold text-green-700 dark:text-green-300 bg-green-100 dark:bg-green-900/30 rounded px-3 py-2 border border-green-300 dark:border-green-700 font-mono"
                >
                  {{ result.plaintext }}
                </code>
              </div>
              <div class="space-y-1">
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400"
                  >Matched Hash ({{ result.algorithm.toUpperCase() }})</span
                >
                <code
                  class="block text-sm bg-green-50 dark:bg-green-900/20 rounded px-3 py-2 border border-green-200 dark:border-green-800 font-mono"
                >
                  {{ result.matchedHash }}
                </code>
              </div>
            </template>

            <template v-else>
              <div class="space-y-1">
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400"
                  >Status</span
                >
                <p
                  class="text-sm text-gray-700 dark:text-gray-300"
                >
                  <Icon
                    v-if="result.salted"
                    name="shield"
                    class="w-4 h-4 inline mr-1 text-green-500"
                  />
                  {{
                    result.salted
                      ? 'Salt prevents rainbow table lookup'
                      : 'Password not in precomputed dataset'
                  }}
                </p>
              </div>
            </template>
          </div>

          <Button
            variant="outline"
            @click="resetResult"
            class="w-full border-blue-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-colors text-blue-600"
          >
            <Icon name="refresh-cw" class="w-4 h-4 mr-2" />
            Try Another Hash
          </Button>
        </CardContent>
      </Card>
    </template>

    <!-- ─── SECTION 3: VISUALIZATION ─────────────────────────────── -->
    <template v-if="result">
      <Card
        class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700"
      >
        <CardHeader>
          <div class="flex items-center gap-2">
            <Icon name="git-branch" class="w-5 h-5 text-blue-500" />
            <CardTitle>Lookup Visualization</CardTitle>
          </div>
          <CardDescription>
            Follow the rainbow table attack step-by-step
          </CardDescription>
        </CardHeader>
        <CardContent>
          <div class="flex flex-col lg:flex-row gap-6">
            <div class="flex-1 space-y-3">
              <h3
                class="text-sm font-semibold text-blue-600 dark:text-blue-400 uppercase tracking-wider flex items-center gap-2"
              >
                <Icon name="search" class="w-4 h-4" />
                Rainbow Table Attack
              </h3>
              <template v-if="result.steps">
                <div
                  v-for="step in result.steps"
                  :key="step.number"
                  class="relative pl-8"
                >
                  <div
                    class="absolute left-0 top-1 w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 text-xs font-bold flex items-center justify-center border border-blue-300 dark:border-blue-700"
                  >
                    {{ step.number }}
                  </div>
                  <div
                    v-if="step.number < result.steps.length"
                    class="absolute left-[11px] top-7 w-px h-6 bg-blue-200 dark:bg-blue-800"
                  ></div>

                  <div
                    class="rounded-lg border border-blue-100 dark:border-blue-900/50 bg-blue-50/50 dark:bg-blue-900/10 p-3 space-y-2"
                  >
                    <p class="text-sm font-semibold text-gray-800 dark:text-gray-200"
                      >{{ step.title }}</p
                    >
                    <p class="text-xs text-gray-500 dark:text-gray-400"
                      >{{ step.description }}</p
                    >
                    <div class="space-y-1">
                      <span class="text-xs font-medium text-gray-500 dark:text-gray-400"
                        >{{ step.input ? 'Input:' : 'Output:' }}</span
                      >
                      <code
                        class="block text-xs bg-white dark:bg-gray-900 rounded px-2 py-1 border border-gray-200 dark:border-gray-700 font-mono break-all"
                      >
                        {{ step.output }}
                      </code>
                    </div>
                  </div>
                </div>
              </template>
            </div>
          </div>
        </CardContent>
      </Card>
    </template>

    <!-- ─── SECTION 4: EDUCATIONAL INFO ──────────────────────────── -->
    <Card
      class="rounded-2xl bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700"
    >
      <CardHeader>
        <div class="flex items-center gap-2">
          <Icon name="book" class="w-5 h-5 text-blue-500" />
          <CardTitle>Understanding Rainbow Tables</CardTitle>
        </div>
        <CardDescription>
          Key concepts about rainbow table attacks
        </CardDescription>
      </CardHeader>
      <CardContent class="space-y-4">
        <div class="space-y-3">
          <div class="flex items-start gap-3">
            <div
              class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center flex-shrink-0"
            >
              <Icon name="database" class="w-4 h-4 text-blue-600 dark:text-blue-400" />
            </div>
            <div>
              <p class="text-sm font-medium text-gray-800 dark:text-gray-200">
                Precomputed Lookup, Not Brute Force
              </p>
              <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                Rainbow tables store hash-to-password mappings in advance. Attackers don't
                compute hashes during the attack - they just look them up!
              </p>
            </div>
          </div>

          <div class="flex items-start gap-3">
            <div
              class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center flex-shrink-0"
            >
              <Icon name="alert-triangle" class="w-4 h-4 text-amber-600 dark:text-amber-400" />
            </div>
            <div>
              <p class="text-sm font-medium text-gray-800 dark:text-gray-200">
                MD5 & SHA-1 Are Vulnerable
              </p>
              <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                These older algorithms are fast to compute, making them easy to precompute.
                Modern algorithms like SHA-256 are too slow for practical rainbow tables.
              </p>
            </div>
          </div>

          <div class="flex items-start gap-3">
            <div
              class="w-8 h-8 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center flex-shrink-0"
            >
              <Icon name="shield" class="w-4 h-4 text-green-600 dark:text-green-400" />
            </div>
            <div>
              <p class="text-sm font-medium text-gray-800 dark:text-gray-200">
                Salt Breaks Rainbow Tables
              </p>
              <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                Adding random data (salt) to passwords before hashing means each hash is
                unique. Attackers would need a separate table for every possible salt value
                - which is impossible!
              </p>
            </div>
          </div>

          <div class="flex items-start gap-3">
            <div
              class="w-8 h-8 rounded-lg bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center flex-shrink-0"
            >
              <Icon name="users" class="w-4 h-4 text-purple-600 dark:text-purple-400" />
            </div>
            <div>
              <p class="text-sm font-medium text-gray-800 dark:text-gray-200">
                Common Passwords Are at Risk
              </p>
              <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                This simulation uses 100 common passwords. Real rainbow tables contain
                millions of entries and can crack a huge percentage of weak passwords
                instantly.
              </p>
            </div>
          </div>
        </div>
      </CardContent>
    </Card>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { Head } from '@inertiajs/vue3'
import { route } from 'ziggy-js'
import AppLayout from '@/layouts/AppLayout.vue'

defineOptions({ layout: AppLayout })

import Card from '@/components/shadcn/ui/card/Card.vue'
import CardHeader from '@/components/shadcn/ui/card/CardHeader.vue'
import CardContent from '@/components/shadcn/ui/card/CardContent.vue'
import CardTitle from '@/components/shadcn/ui/card/CardTitle.vue'
import CardDescription from '@/components/shadcn/ui/card/CardDescription.vue'
import Button from '@/components/shadcn/ui/button/Button.vue'
import Textarea from '@/components/shadcn/ui/textarea/Textarea.vue'
import Separator from '@/components/shadcn/ui/separator/Separator.vue'
import Icon from '@/components/Icon.vue'

// ─── State ───────────────────────────────────────────────────────────

interface LookupResult {
  found: boolean
  algorithm: 'md5' | 'sha1'
  inputHash: string
  salted: boolean
  plaintext?: string
  matchedHash?: string
  lookupTimeMs: number
  steps: Array<{
    number: number
    title: string
    description: string
    input?: string
    output: string
  }>
}

const inputHash = ref('')
const algorithm = ref<'md5' | 'sha1'>('md5')
const salted = ref(false)
const loading = ref(false)
const result = ref<LookupResult | null>(null)

// Sample hashes for common passwords (from our dataset)
const sampleHashes = [
  { label: 'password (MD5)', value: '5f4dcc3b5aa765d61d8327deb882cf99', algo: 'md5' },
  { label: '123456 (MD5)', value: 'e10adc3949ba59abbe56e057f20f883e', algo: 'md5' },
  { label: 'admin (MD5)', value: 'd033e22ae348aeb5660fc2140aec3585', algo: 'md5' },
  { label: 'hello (MD5)', value: '8b1a9953c4611296a827abf8c47804d7', algo: 'md5' },
  { label: 'qwerty (MD5)', value: 'b1b3773a05c0ed017c78b80192c4c23c', algo: 'md5' },
  { label: 'welcome (MD5)', value: 'e38ad214943daad1d64c102faec29de4', algo: 'md5' },
  { label: 'password (SHA-1)', value: '10adc29c447a8b7749d40d26c4e7f1f1c5c95b7c', algo: 'sha1' },
  { label: 'admin (SHA-1)', value: '50eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5c8', algo: 'sha1' },
  { label: 'hello (SHA-1)', value: '31eab7c0f5c8c8c8e8b5c5e8b5c5e8b5c5e8b5d6', algo: 'sha1' },
]

// ─── Helpers ─────────────────────────────────────────────────────────

const resetResult = () => {
  result.value = null
}

const fillSample = (sample: { label: string; value: string; algo: string }) => {
  inputHash.value = sample.value
  algorithm.value = sample.algo as 'md5' | 'sha1'
}

const isValidHash = (hash: string, algo: 'md5' | 'sha1'): boolean => {
  const h = hash.toLowerCase().trim()
  if (algo === 'md5') {
    return h.length === 32 && /^[a-f0-9]+$/.test(h)
  } else {
    return h.length === 40 && /^[a-f0-9]+$/.test(h)
  }
}

// ─── Lookup ──────────────────────────────────────────────────────────

const lookupHash = async () => {
  result.value = null

  if (!inputHash.value.trim()) {
    alert('Please enter a hash to look up')
    return
  }

  if (!isValidHash(inputHash.value, algorithm.value)) {
    alert(
      'Invalid hash format. MD5 must be 32 hex chars, SHA-1 must be 40 hex chars.'
    )
    return
  }

  loading.value = true

  try {
    const csrfToken =
      (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)
        ?.content ?? ''

    const res = await fetch(route('tools.rainbow.lookup'), {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
      },
      body: JSON.stringify({
        hash: inputHash.value.trim(),
        algorithm: algorithm.value,
        salted: salted.value,
      }),
    })

    const data = await res.json()

    if (!res.ok || !data.success) {
      alert(data.message || 'Lookup failed')
      return
    }

    result.value = {
      found: data.found,
      algorithm: data.algorithm as 'md5' | 'sha1',
      inputHash: data.input_hash,
      salted: data.salted || false,
      plaintext: data.plaintext,
      matchedHash: data.matched_hash,
      lookupTimeMs: data.lookup_time_ms,
      steps: data.steps,
    }
  } catch (error) {
    alert('Lookup failed. Please try again.')
    console.error(error)
  } finally {
    loading.value = false
  }
}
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
