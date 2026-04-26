<script setup lang="ts">
import { ref, computed } from 'vue'
import { Head } from '@inertiajs/vue3'
import PrimaryButton from '@/components/PrimaryButton.vue'
import AppLayout from '@/layouts/AppLayout.vue'
import {
    hashText as apiHashText,
    hashFiles as apiHashFiles,
    type HashTextResponse,
    type HashFilesResponse,
    type HashFileResult,
} from '@/services/toolService'

defineOptions({ layout: AppLayout })

// Algorithm definitions
interface Algorithm {
    key: string
    name: string
    length: number
    hexLength: number
    description: string
}

const ALGORITHMS: Algorithm[] = [
    {
        key: 'md5',
        name: 'MD5',
        length: 128,
        hexLength: 32,
        description: '128-bit hash. Fast but vulnerable to collisions. Use for integrity checks only.',
    },
    {
        key: 'sha1',
        name: 'SHA1',
        length: 160,
        hexLength: 40,
        description: '160-bit hash. Deprecated for security use. Still used for integrity checks.',
    },
    {
        key: 'sha256',
        name: 'SHA256',
        length: 256,
        hexLength: 64,
        description: '256-bit hash. Part of SHA-2 family. Industry standard for security.',
    },
    {
        key: 'sha384',
        name: 'SHA384',
        length: 384,
        hexLength: 96,
        description: '384-bit hash. Part of SHA-2 family. Stronger than SHA256.',
    },
    {
        key: 'sha512',
        name: 'SHA512',
        length: 512,
        hexLength: 128,
        description: '512-bit hash. Part of SHA-2 family. Maximum security for file integrity.',
    },
    {
        key: 'sha224',
        name: 'SHA224',
        length: 224,
        hexLength: 56,
        description: '224-bit hash. Truncated SHA-512. No known collisions.',
    },
    {
        key: 'sha3-256',
        name: 'SHA3-256',
        length: 256,
        hexLength: 64,
        description: '256-bit hash. Keccak-based SHA-3. Resistant to length extension attacks.',
    },
    {
        key: 'sha3-512',
        name: 'SHA3-512',
        length: 512,
        hexLength: 128,
        description: '512-bit hash. Keccak-based SHA-3. Maximum security with next-gen design.',
    },
]

// Tab & input state
const activeTab = ref<'file' | 'text'>('file')
const selectedFiles = ref<File[]>([])
const inputText = ref('')
const selectedAlgorithms = ref<string[]>([])

// Results state
const fileResults = ref<HashFileResult[]>([])
const textResults = ref<HashTextResponse['results']>({})
const isProcessing = ref(false)
const processingTime = ref(0)
const errorMessage = ref('')

// Drag and drop state
const isDragging = ref(false)

// File preview state
const filePreviews = computed(() =>
    selectedFiles.value.map((file) => ({
        name: file.name,
        size: formatBytes(file.size),
        type: file.type || 'unknown',
    }))
)

// Toggle algorithm selection
const toggleAlgorithm = (key: string) => {
    if (selectedAlgorithms.value.includes(key)) {
        selectedAlgorithms.value = selectedAlgorithms.value.filter((k) => k !== key)
    } else {
        selectedAlgorithms.value.push(key)
    }
}

// Toggle all algorithms
const toggleAllAlgorithms = () => {
    if (selectedAlgorithms.value.length === ALGORITHMS.length) {
        selectedAlgorithms.value = []
    } else {
        selectedAlgorithms.value = ALGORITHMS.map((a) => a.key)
    }
}

// Format bytes to human readable
const formatBytes = (bytes: number): string => {
    if (bytes === 0) return '0 B'
    const k = 1024
    const units = ['B', 'KB', 'MB', 'GB', 'TB']
    const i = Math.floor(Math.log(bytes) / Math.log(k))
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + units[i]
}

// Handle file selection
const handleFileSelect = (event: Event) => {
    const input = event.target as HTMLInputElement
    if (input.files) {
        selectedFiles.value = Array.from(input.files).slice(0, 5)
    }
}

// Handle drag and drop
const handleDragOver = (event: DragEvent) => {
    event.preventDefault()
    isDragging.value = true
}

const handleDragLeave = (event: DragEvent) => {
    event.preventDefault()
    isDragging.value = false
}

const handleDrop = (event: DragEvent) => {
    event.preventDefault()
    isDragging.value = false
    if (event.dataTransfer?.files) {
        selectedFiles.value = Array.from(event.dataTransfer.files).slice(0, 5)
    }
}

// Hash text
const hashText = async () => {
    isProcessing.value = true
    errorMessage.value = ''
    try {
        const response = await apiHashText({ text: inputText.value, algorithms: selectedAlgorithms.value })
        textResults.value = response.results
        processingTime.value = response.processing_time_ms
    } catch (err: any) {
        errorMessage.value = err?.response?.data?.message ?? 'An error occurred while hashing.'
    } finally {
        isProcessing.value = false
    }
}

// Hash files
const hashFiles = async () => {
    // Validate file sizes (5MB max)
    const maxSize = 5 * 1024 * 1024
    const oversized = selectedFiles.value.filter((f) => f.size > maxSize)
    if (oversized.length > 0) {
        errorMessage.value = `Files exceed the 5MB limit: ${oversized.map((f) => f.name).join(', ')}`
        return
    }

    isProcessing.value = true
    errorMessage.value = ''
    try {
        const response = await apiHashFiles(selectedFiles.value, selectedAlgorithms.value)
        fileResults.value = response.results
        processingTime.value = response.processing_time_ms
    } catch (err: any) {
        errorMessage.value = err?.response?.data?.message ?? 'An error occurred while hashing.'
    } finally {
        isProcessing.value = false
    }
}

// Copy to clipboard
const copyToClipboard = async (text: string) => {
    try {
        await navigator.clipboard.writeText(text)
    } catch (err) {
        console.error('Failed to copy:', err)
    }
}

// Copy all hashes
const copyAllHashes = () => {
    let content = ''
    if (activeTab.value === 'file') {
        fileResults.value.forEach((result) => {
            content += `${result.filename}:\n`
            Object.values(result.hashes).forEach((data) => {
                content += `  ${data.algorithm_name}: ${data.hash}\n`
            })
            content += '\n'
        })
    } else {
        Object.values(textResults.value).forEach((data) => {
            content += `${data.algorithm_name}: ${data.hash}\n`
        })
    }
    copyToClipboard(content)
}

// Avoid arrow functions inside `{{ }}`; `>` in `=>` is parsed as HTML.
const maxOutputBitLength = computed(() =>
    selectedAlgorithms.value.reduce(
        (max, key) => Math.max(max, ALGORITHMS.find((a) => a.key === key)?.length ?? 0),
        0,
    ),
)

const triggerFileInput = () => {
    document.getElementById('file-input')?.click()
}

// Clear results
const clearResults = () => {
    fileResults.value = []
    textResults.value = {}
    processingTime.value = 0
    errorMessage.value = ''
}
</script>

<template>
    <Head title="Hash Generator - Saaz Academy" />

    <div class="space-y-6 hash-shell">
        <!-- Page header -->
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Hash Generator</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Multi-algorithm hash calculator — hash files or text with MD5, SHA1, SHA224, SHA256, SHA384, SHA3.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Main Panel -->
            <div class="lg:col-span-8 space-y-6">
                <!-- Tab Navigation -->
                <div class="flex gap-1 border-b border-gray-200 dark:border-gray-700">
                    <button
                        type="button"
                        @click="activeTab = 'file'"
                        :class="[
                            'px-5 py-2.5 text-sm font-medium transition-all -mb-px border-b-2',
                            activeTab === 'file'
                                ? 'text-blue-600 dark:text-blue-400 border-blue-600 dark:border-blue-400'
                                : 'text-gray-500 dark:text-gray-400 border-transparent hover:text-gray-700 dark:hover:text-gray-300',
                        ]"
                    >
                        Multi-File Hash
                    </button>
                    <button
                        type="button"
                        @click="activeTab = 'text'"
                        :class="[
                            'px-5 py-2.5 text-sm font-medium transition-all -mb-px border-b-2',
                            activeTab === 'text'
                                ? 'text-blue-600 dark:text-blue-400 border-blue-600 dark:border-blue-400'
                                : 'text-gray-500 dark:text-gray-400 border-transparent hover:text-gray-700 dark:hover:text-gray-300',
                        ]"
                    >
                        Text Hash
                    </button>
                </div>

                <!-- Algorithm Selection Card -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-sm font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                            </svg>
                            Select Hash Algorithm(s)
                        </h2>
                        <button
                            type="button"
                            @click="toggleAllAlgorithms"
                            class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 transition-colors"
                        >
                            {{ selectedAlgorithms.length === ALGORITHMS.length ? 'Deselect All' : 'Select All' }}
                        </button>
                    </div>

                    <!-- Algorithm Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div
                            v-for="algo in ALGORITHMS"
                            :key="algo.key"
                            @click="toggleAlgorithm(algo.key)"
                              @keydown.enter="toggleAlgorithm(algo.key)"
                              @keydown.space.prevent="toggleAlgorithm(algo.key)"
                             role="button"
                             tabindex="0"
                            :class="[
                                'group cursor-pointer p-3 rounded-md border transition-all duration-150',
                                selectedAlgorithms.includes(algo.key)
                                    ? 'border-blue-300 dark:border-blue-600 bg-blue-50 dark:bg-blue-900/20'
                                    : 'border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 hover:border-gray-300 dark:hover:border-gray-600',
                            ]"
                        >
                            <div class="flex items-start gap-3">
                                <div
                                    :class="[
                                        'w-4 h-4 rounded flex items-center justify-center border mt-0.5 transition-colors flex-shrink-0',
                                        selectedAlgorithms.includes(algo.key)
                                            ? 'border-blue-500 bg-blue-500 text-white'
                                            : 'border-gray-300 dark:border-gray-600',
                                    ]"
                                >
                                    <svg v-if="selectedAlgorithms.includes(algo.key)" class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono font-semibold text-sm text-gray-900 dark:text-white">{{ algo.name }}</span>
                                        <span class="text-[10px] font-medium text-gray-500 dark:text-gray-400 bg-gray-100 dark:bg-gray-700 px-1.5 py-0.5 rounded">
                                            {{ algo.length }}-bit
                                        </span>
                                    </div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 leading-relaxed">{{ algo.description }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Selected Count -->
                    <div class="mt-4 flex items-center gap-3 text-xs text-gray-500 dark:text-gray-400">
                        <span>{{ selectedAlgorithms.length }} algorithm{{ selectedAlgorithms.length !== 1 ? 's' : '' }} selected</span>
                        <span class="w-px h-3 bg-gray-300 dark:bg-gray-600"></span>
                        <span>Output length: {{ maxOutputBitLength }} bits</span>
                    </div>
                </div>

                <!-- File Input Card (File Tab) -->
                <div v-if="activeTab === 'file'" class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 space-y-4">
                    <!-- Drag & Drop Zone -->
                    <div
                        @dragover="handleDragOver"
                        @dragleave="handleDragLeave"
                        @drop="handleDrop"
                        @click="triggerFileInput"
                          @keydown.enter="triggerFileInput"
                          @keydown.space.prevent="triggerFileInput"
                         role="button"
                         tabindex="0"
                        :class="[
                            'relative border-2 border-dashed rounded-lg p-8 text-center transition-all duration-200 cursor-pointer',
                            isDragging
                                ? 'border-blue-400 dark:border-blue-500 bg-blue-50 dark:bg-blue-900/20 scale-[1.01]'
                                : 'border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-900/50 hover:border-gray-400 dark:hover:border-gray-500 hover:bg-gray-100 dark:hover:bg-gray-750',
                        ]"
                    >
                        <input
                            id="file-input"
                            type="file"
                            multiple
                            accept=".txt,.pdf,.bin"
                            class="hidden"
                            @change="handleFileSelect"
                        />

                        <div class="space-y-3">
                            <div class="mx-auto w-14 h-14 rounded-full border-2 border-gray-200 dark:border-gray-600 flex items-center justify-center bg-gray-50 dark:bg-gray-700">
                                <svg class="w-7 h-7 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Drag & drop files here</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">or click to browse — max 5 files, 5 MB each</p>
                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Supported: .txt, .pdf, .bin</p>
                            </div>

                            <!-- File Preview -->
                            <div v-if="filePreviews.length > 0" class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-2">Selected files:</p>
                                <div class="space-y-1.5">
                                    <div
                                        v-for="(preview, index) in filePreviews"
                                        :key="index"
                                        class="flex items-center justify-between px-3 py-2 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded text-sm"
                                    >
                                        <div class="flex items-center gap-2">
                                            <span class="text-gray-400 text-xs">{{ index + 1 }}</span>
                                            <span class="text-gray-700 dark:text-gray-300 max-w-[200px] truncate">{{ preview.name }}</span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span class="text-gray-400 dark:text-gray-500 text-xs">{{ preview.type }}</span>
                                            <span class="text-blue-600 dark:text-blue-400 font-medium text-xs">{{ preview.size }}</span>
                                        </div>
                                    </div>
                                </div>
                                <p v-if="selectedFiles.length === 5" class="text-xs text-red-500 mt-2">
                                    Maximum 5 files allowed
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- File Actions -->
                    <div class="flex items-center justify-between gap-4">
                        <div class="text-xs text-gray-500 dark:text-gray-400">
                            {{ selectedFiles.length }} file{{ selectedFiles.length !== 1 ? 's' : '' }} ready
                        </div>
                        <button
                            type="button"
                            @click="hashFiles"
                            :disabled="isProcessing || selectedFiles.length === 0 || selectedAlgorithms.length === 0"
                            class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 disabled:bg-gray-300 dark:disabled:bg-gray-600 text-white text-sm font-semibold rounded-md transition disabled:cursor-not-allowed"
                        >
                            {{ isProcessing ? 'Calculating…' : 'Calculate Hash' }}
                        </button>
                    </div>
                </div>

                <!-- Text Input Panel (Text Tab) -->
                <div v-else class="space-y-4">
                    <div class="bg-[#0f0f0f] border border-green-900/30 rounded-lg p-6">
                        <div class="flex items-center justify-between mb-3">
                            <label class="font-mono text-green-500 font-semibold">INPUT TEXT</label>
                            <span class="text-xs font-mono text-green-700/60">{{ inputText.length }} characters</span>
                        </div>
                        <textarea
                            v-model="inputText"
                            rows="8"
                            class="w-full bg-[#0a0a0a] border border-green-900/20 rounded p-4 font-mono text-sm text-gray-300 focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500 transition-colors placeholder-gray-700"
                            placeholder="Paste or type your text here..."
                        ></textarea>
                    </div>

                    <!-- Text Actions -->
                    <div class="flex items-center justify-between gap-4">
                        <div class="text-xs font-mono text-gray-600">
                            {{ inputText.length }} character{{ inputText.length !== 1 ? 's' : '' }} to hash
                        </div>
                        <PrimaryButton
                            @click="hashText"
                             :disabled="isProcessing || selectedAlgorithms.length === 0"
                            class="px-8 py-4 bg-green-600 hover:bg-green-500 text-black font-mono font-bold text-lg tracking-wider disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            [ CALCULATE HASH ]
                        </PrimaryButton>
                    </div>
                </div>

                <!-- Error Message -->
                <div v-if="errorMessage" class="border border-red-900/50 bg-red-900/10 rounded-lg p-4">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-red-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                            />
                        </svg>
                        <div class="font-mono text-red-400 text-sm whitespace-pre-wrap">{{ errorMessage }}</div>
                    </div>
                </div>

                <!-- File Results Panel -->
                <div v-if="activeTab === 'file' && fileResults.length > 0" class="bg-[#0f0f0f] border border-green-900/30 rounded-lg overflow-hidden">
                    <div class="bg-[#141414] border-b border-green-900/30 px-6 py-4 flex items-center justify-between">
                        <h3 class="font-mono font-bold text-green-400">HASH RESULTS</h3>
                        <div class="flex items-center gap-4">
                            <div class="text-xs font-mono text-green-700/60">
                                Processing time: {{ processingTime }}ms
                            </div>
                            <button
                                type="button"
                                @click="copyAllHashes"
                                class="text-xs font-mono text-green-500 hover:text-green-400 flex items-center gap-1 transition-colors"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"
                                    />
                                </svg>
                                Copy All
                            </button>
                        </div>
                    </div>
                    <div class="p-6 space-y-6">
                        <div
                            v-for="(result, index) in fileResults"
                            :key="index"
                            class="border-l-2 border-green-900/50 pl-4"
                        >
                            <div class="flex items-center justify-between mb-3 pb-2 border-b border-green-900/20">
                                <div class="flex items-center gap-3">
                                    <span class="font-mono text-xs text-green-700/50 w-6">{{ index + 1 }}</span>
                                    <h4 class="font-mono font-semibold text-gray-300">{{ result.filename }}</h4>
                                </div>
                                <div class="flex items-center gap-3 text-xs font-mono text-green-700/60">
                                    <span>{{ result.size }}</span>
                                    <span class="w-px h-3 bg-green-900/30"></span>
                                    <span>{{ result.extension }}</span>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <div
                                    v-for="(hashData, algoKey) in result.hashes"
                                    :key="algoKey"
                                    class="flex items-start gap-3 group"
                                >
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="font-mono text-green-500/70 text-xs uppercase">{{ hashData.algorithm_name }}</span>
                                            <span class="text-[10px] font-mono text-green-800 bg-green-900/30 px-1 rounded">
                                                {{ hashData.hexLength }} chars
                                            </span>
                                        </div>
                                        <div class="font-mono text-gray-400 text-sm break-all bg-[#0a0a0a] p-2 rounded border border-green-900/10">
                                            {{ hashData.hash }}
                                        </div>
                                    </div>
                                    <button
                                        type="button"
                                        @click="copyToClipboard(hashData.hash)"
                                        class="p-2 text-green-700 hover:text-green-400 hover:bg-green-900/20 rounded transition-colors"
                                        title="Copy hash"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"
                                            />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Text Results Panel -->
                <div v-else-if="activeTab === 'text' && Object.keys(textResults).length > 0" class="bg-[#0f0f0f] border border-green-900/30 rounded-lg overflow-hidden">
                    <div class="bg-[#141414] border-b border-green-900/30 px-6 py-4 flex items-center justify-between">
                        <h3 class="font-mono font-bold text-green-400">HASH RESULTS</h3>
                        <div class="flex items-center gap-4">
                            <div class="text-xs font-mono text-green-700/60">
                                Processing time: {{ processingTime }}ms
                            </div>
                            <button
                                type="button"
                                @click="copyAllHashes"
                                class="text-xs font-mono text-green-500 hover:text-green-400 flex items-center gap-1 transition-colors"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"
                                    />
                                </svg>
                                Copy All
                            </button>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="mb-4 pb-4 border-b border-green-900/20">
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-xs text-green-700/50">INPUT:</span>
                                <span class="font-mono text-gray-400 text-sm truncate max-w-[400px]">
                                    {{ inputText.length > 100 ? inputText.substring(0, 100) + '...' : inputText }}
                                </span>
                            </div>
                            <div class="text-xs font-mono text-green-700/60 mt-2">
                                {{ inputText.length }} characters | {{ selectedAlgorithms.length }} algorithm{{ selectedAlgorithms.length !== 1 ? 's' : '' }}
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div
                                v-for="[algoKey, hashData] in Object.entries(textResults)"
                                :key="algoKey"
                                class="flex items-start gap-3 group"
                            >
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="font-mono text-green-500/70 text-xs uppercase">{{ hashData.algorithm_name }}</span>
                                        <span class="text-[10px] font-mono text-green-800 bg-green-900/30 px-1 rounded">
                                            {{ hashData.hex_length }} chars
                                        </span>
                                    </div>
                                    <div class="font-mono text-gray-400 text-sm break-all bg-[#0a0a0a] p-2 rounded border border-green-900/10">
                                        {{ hashData.hash }}
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    @click="copyToClipboard(hashData.hash)"
                                    class="p-2 text-green-700 hover:text-green-400 hover:bg-green-900/20 rounded transition-colors"
                                    title="Copy hash"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"
                                        />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Clear Button -->
                <div
                    v-if="(activeTab === 'file' && fileResults.length > 0) || (activeTab === 'text' && Object.keys(textResults).length > 0)"
                    class="flex justify-center"
                >
                    <button
                        type="button"
                        @click="clearResults"
                        class="text-xs font-mono text-green-700 hover:text-green-400 flex items-center gap-2 transition-colors px-4 py-2"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                            />
                        </svg>
                        CLEAR RESULTS
                    </button>
                </div>
            </div>

            <!-- Educational Sidebar -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Intro Panel -->
                <div class="bg-[#111] border border-green-900/30 rounded-lg p-6 shadow-lg shadow-black/50">
                    <h2 class="font-mono font-bold text-green-500 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                            />
                        </svg>
                        WHAT IS HASHING?
                    </h2>
                    <div class="space-y-4 text-sm text-gray-400 leading-relaxed">
                        <p class="font-mono text-green-700/70 bg-[#0a0a0a] p-3 rounded border border-green-900/20">
                            <span class="text-green-500 font-bold">Hashing</span> is a cryptographic process that
                            converts input data of any length into a fixed-size string of characters.
                        </p>
                        <p>
                            The output, called a <span class="text-green-400">hash</span>, is unique to the input
                            data. Even a tiny change in the input produces a completely different hash.
                        </p>
                        <p class="text-xs text-green-600/50 mt-3 font-mono border-l-2 border-green-900/50 pl-3">
                            USE CASES: File integrity verification, password storage, digital signatures, blockchain
                        </p>
                    </div>
                </div>

                <!-- Algorithm Comparison -->
                <div class="bg-[#111] border border-green-900/30 rounded-lg p-6 shadow-lg shadow-black/50">
                    <h2 class="font-mono font-bold text-green-500 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z"
                            />
                        </svg>
                        ALGORITHM COMPARISON
                    </h2>
                    <div class="space-y-3">
                        <div class="p-3 bg-[#0a0a0a] rounded border border-green-900/20">
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-mono text-xs text-green-600">MD5</span>
                                <span class="text-[10px] text-gray-500">128-bit</span>
                            </div>
                            <p class="text-xs text-gray-500 leading-relaxed">Fast but cryptographically broken. Use only for file integrity checks.</p>
                        </div>
                        <div class="p-3 bg-[#0a0a0a] rounded border border-green-900/20">
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-mono text-xs text-green-600">SHA1</span>
                                <span class="text-[10px] text-gray-500">160-bit</span>
                            </div>
                            <p class="text-xs text-gray-500 leading-relaxed">Deprecated for security. Still used in some version control systems.</p>
                        </div>
                        <div class="p-3 bg-[#0a0a0a] rounded border border-green-900/20">
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-mono text-xs text-green-600">SHA256</span>
                                <span class="text-[10px] text-gray-500">256-bit</span>
                            </div>
                            <p class="text-xs text-gray-500 leading-relaxed">Industry standard. Secure and efficient for most use cases.</p>
                        </div>
                        <div class="p-3 bg-[#0a0a0a] rounded border border-green-900/20">
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-mono text-xs text-green-600">SHA512</span>
                                <span class="text-[10px] text-gray-500">512-bit</span>
                            </div>
                            <p class="text-xs text-gray-500 leading-relaxed">Maximum security. Best for high-value file integrity verification.</p>
                        </div>
                        <div class="p-3 bg-[#0a0a0a] rounded border border-green-900/20">
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-mono text-xs text-green-600">SHA224</span>
                                <span class="text-[10px] text-gray-500">224-bit</span>
                            </div>
                            <p class="text-xs text-gray-500 leading-relaxed">Truncated SHA-512. Shorter digest with same security margin as SHA-256.</p>
                        </div>
                        <div class="p-3 bg-[#0a0a0a] rounded border border-green-900/20">
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-mono text-xs text-green-600">SHA3-256</span>
                                <span class="text-[10px] text-gray-500">256-bit</span>
                            </div>
                            <p class="text-xs text-gray-500 leading-relaxed">Keccak-based SHA-3. Resistant to length extension attacks SHA-2 is vulnerable to.</p>
                        </div>
                        <div class="p-3 bg-[#0a0a0a] rounded border border-green-900/20">
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-mono text-xs text-green-600">SHA3-512</span>
                                <span class="text-[10px] text-gray-500">512-bit</span>
                            </div>
                            <p class="text-xs text-gray-500 leading-relaxed">Next-gen SHA-3 with maximum security. Different design from SHA-2 provides algorithm diversity.</p>
                        </div>

                    </div>
                <!-- Consistency Guarantee -->
                <div class="bg-[#111] border border-green-900/30 rounded-lg p-6 shadow-lg shadow-black/50">
                    <h2 class="font-mono font-bold text-green-500 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"
                            />
                        </svg>
                        CONSISTENCY GUARANTEE
                    </h2>
                    <div class="space-y-4">
                        <div class="flex gap-3">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 rounded bg-green-900/20 flex items-center justify-center">
                                    <span class="font-mono text-green-500 font-bold text-xs">1</span>
                                </div>
                            </div>
                            <p class="text-xs text-gray-400 leading-relaxed">
                                Same file → <span class="text-green-400">Always</span> produces the same hash
                            </p>
                        </div>
                        <div class="flex gap-3">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 rounded bg-red-900/20 flex items-center justify-center">
                                    <span class="font-mono text-red-500 font-bold text-xs">2</span>
                                </div>
                            </div>
                            <p class="text-xs text-gray-400 leading-relaxed">
                                Tiny change (1 bit) → <span class="text-red-400">Completely different</span> hash
                            </p>
                        </div>
                        <p class="text-xs text-green-600/50 mt-3 font-mono border-l-2 border-green-900/50 pl-3">
                            This property enables file integrity verification and collision detection.
                        </p>
                    </div>
                </div>

                <!-- Security Notes -->
                <div class="bg-[#111] border border-green-900/30 rounded-lg p-6 shadow-lg shadow-black/50">
                    <h2 class="font-mono font-bold text-green-500 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 11-8 0v4h8z"
                            />
                        </svg>
                        SECURITY NOTES
                    </h2>
                    <ul class="space-y-3">
                        <li class="flex gap-3 text-xs text-gray-400">
                            <svg class="w-4 h-4 text-green-600/70 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>5MB max file size per upload</span>
                        </li>
                        <li class="flex gap-3 text-xs text-gray-400">
                            <svg class="w-4 h-4 text-green-600/70 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Files are deleted immediately after hashing</span>
                        </li>
                        <li class="flex gap-3 text-xs text-gray-400">
                            <svg class="w-4 h-4 text-green-600/70 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Allowed extensions: .txt, .pdf, .bin</span>
                        </li>
                        <li class="flex gap-3 text-xs text-gray-400">
                            <svg class="w-4 h-4 text-green-600/70 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Files are processed sequentially for security</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
     </div>
</template>

<style scoped>
/* Font families */
.font-mono {
    font-family: var(--tool-font-mono);
}

.hash-shell {
    max-width: 1080px;
    margin: 0 auto;
    padding-bottom: 3rem;
}

.hash-shell :deep(.bg-white),
.hash-shell :deep(.bg-gray-50),
.hash-shell :deep(.dark\:bg-gray-800),
.hash-shell :deep(.dark\:bg-gray-900),
.hash-shell :deep(.dark\:bg-gray-900\/50),
.hash-shell :deep(.dark\:bg-gray-700),
.hash-shell :deep(.bg-\[\#0f0f0f\]),
.hash-shell :deep(.bg-\[\#141414\]),
.hash-shell :deep(.bg-\[\#111\]),
.hash-shell :deep(.bg-\[\#0a0a0a\]) {
    background: var(--tool-surface) !important;
}

.hash-shell :deep(.border),
.hash-shell :deep(.border-gray-100),
.hash-shell :deep(.border-gray-200),
.hash-shell :deep(.border-gray-300),
.hash-shell :deep(.border-gray-700),
.hash-shell :deep(.dark\:border-gray-700),
.hash-shell :deep(.dark\:border-gray-600),
.hash-shell :deep(.border-green-900\/10),
.hash-shell :deep(.border-green-900\/20),
.hash-shell :deep(.border-green-900\/30),
.hash-shell :deep(.border-green-900\/50),
.hash-shell :deep(.border-red-900\/50) {
    border-color: var(--tool-border) !important;
}

.hash-shell :deep(.text-gray-900),
.hash-shell :deep(.dark\:text-white),
.hash-shell :deep(.text-gray-700),
.hash-shell :deep(.dark\:text-gray-300) {
    color: var(--tool-text-1) !important;
}

.hash-shell :deep(.text-gray-600),
.hash-shell :deep(.dark\:text-gray-400),
.hash-shell :deep(.text-gray-500),
.hash-shell :deep(.text-gray-400),
.hash-shell :deep(.dark\:text-gray-500),
.hash-shell :deep(.text-gray-300) {
    color: var(--tool-text-2) !important;
}

.hash-shell :deep(.text-blue-600),
.hash-shell :deep(.dark\:text-blue-400),
.hash-shell :deep(.text-blue-500) {
    color: var(--tool-accent) !important;
}

.hash-shell :deep(.bg-blue-50),
.hash-shell :deep(.dark\:bg-blue-900\/20),
.hash-shell :deep(.border-blue-300),
.hash-shell :deep(.dark\:border-blue-600),
.hash-shell :deep(.border-blue-400),
.hash-shell :deep(.dark\:border-blue-500),
.hash-shell :deep(.bg-blue-500),
.hash-shell :deep(.border-blue-500) {
    background: var(--tool-accent-dim) !important;
    border-color: var(--tool-accent-border) !important;
    color: var(--tool-accent-btn-text) !important;
}

.hash-shell :deep(.bg-blue-600),
.hash-shell :deep(.hover\:bg-blue-700:hover) {
    background: var(--tool-accent) !important;
    color: var(--tool-accent-btn-text) !important;
}

.hash-shell :deep(.bg-green-600),
.hash-shell :deep(.hover\:bg-green-500:hover),
.hash-shell :deep(.text-green-500),
.hash-shell :deep(.text-green-400),
.hash-shell :deep(.text-green-600),
.hash-shell :deep(.text-green-700),
.hash-shell :deep(.text-green-700\/50),
.hash-shell :deep(.text-green-700\/60),
.hash-shell :deep(.text-green-500\/70),
.hash-shell :deep(.text-green-600\/50) {
    color: var(--tool-success) !important;
}

.hash-shell :deep(.bg-red-900\/10),
.hash-shell :deep(.text-red-500),
.hash-shell :deep(.text-red-400) {
    color: var(--tool-danger-text) !important;
    background: var(--tool-danger-dim) !important;
}

.hash-shell :deep(textarea),
.hash-shell :deep(input) {
    background: var(--tool-input-bg) !important;
    border-color: var(--tool-input-border) !important;
    color: var(--tool-text-1) !important;
}

.hash-shell :deep(textarea:focus),
.hash-shell :deep(input:focus) {
    border-color: var(--tool-accent-border) !important;
    box-shadow: var(--tool-input-focus-ring) !important;
}
</style>
