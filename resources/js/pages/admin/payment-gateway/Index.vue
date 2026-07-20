<script setup lang="ts">
import { Input } from '@/components/shadcn/ui/input';
import { Label } from '@/components/shadcn/ui/label';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

interface GatewayCredentials {
    key_id?: string;
    key_secret?: string;
    key?: string;
    secret?: string;
    webhook_secret?: string;
    client_id?: string;
}

interface GatewayData {
    gateway: string;
    is_enabled: boolean;
    is_default: boolean;
    mode: 'sandbox' | 'live';
    credentials: GatewayCredentials;
}

interface Props {
    gateways: Record<string, GatewayData>;
}

const props = defineProps<Props>();

const saving = ref(false);
const testing = ref<Record<string, boolean>>({});
const flash = ref<{ type: 'success' | 'error'; message: string } | null>(null);

const form = ref<Record<string, GatewayData>>(JSON.parse(JSON.stringify(props.gateways)));

const meta: Record<string, { label: string; description: string; features: string[] }> = {
    razorpay: {
        label: 'Razorpay',
        description: 'UPI, cards, net banking, wallets — ideal for India.',
        features: ['UPI', 'Cards', 'Net Banking', 'Wallets', 'EMI'],
    },
    stripe: {
        label: 'Stripe',
        description: 'Global cards, subscriptions, and fraud detection.',
        features: ['Global', 'Cards', 'Subscriptions', 'Fraud Detection'],
    },
    paypal: {
        label: 'PayPal',
        description: 'Trusted worldwide — PayPal balance, cards, and bank transfers.',
        features: ['PayPal Balance', 'Cards', 'Bank Transfer'],
    },
};

const credentialFields: Record<string, Array<{ key: keyof GatewayCredentials; label: string; type: string; placeholder: string }>> = {
    razorpay: [
        { key: 'key_id', label: 'Key ID', type: 'text', placeholder: 'rzp_live_...' },
        { key: 'key_secret', label: 'Key Secret', type: 'password', placeholder: '••••••••••••' },
        { key: 'webhook_secret', label: 'Webhook Secret', type: 'password', placeholder: '••••••••••••' },
    ],
    stripe: [
        { key: 'key', label: 'Publishable Key', type: 'text', placeholder: 'pk_live_...' },
        { key: 'secret', label: 'Secret Key', type: 'password', placeholder: 'sk_live_...' },
        { key: 'webhook_secret', label: 'Webhook Secret', type: 'password', placeholder: 'whsec_...' },
    ],
    paypal: [
        { key: 'client_id', label: 'Client ID', type: 'text', placeholder: 'AaB...' },
        { key: 'secret', label: 'Secret', type: 'password', placeholder: '••••••••••••' },
    ],
};

const setDefault = (name: string) => {
    for (const key of Object.keys(form.value)) {
        form.value[key].is_default = key === name;
    }
};

const hasCredentials = (name: string) => Object.values(form.value[name]?.credentials ?? {}).some((v) => v && v !== '');

const setFlash = (type: 'success' | 'error', message: string) => {
    flash.value = { type, message };
    setTimeout(() => {
        flash.value = null;
    }, 4000);
};

const save = () => {
    saving.value = true;
    router.post(
        route('admin.payment-gateways.update-settings'),
        { gateways: form.value },
        {
            preserveScroll: true,
            onSuccess: () => setFlash('success', 'Payment gateway settings saved successfully.'),
            onError: () => setFlash('error', 'Failed to save settings. Please try again.'),
            onFinish: () => {
                saving.value = false;
            },
        },
    );
};

const testConnection = async (name: string) => {
    testing.value[name] = true;
    try {
        const res = await fetch(route('admin.payment-gateways.test-connection', name), {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content,
            },
        });
        const data = await res.json();
        setFlash(data.success ? 'success' : 'error', data.message);
    } catch (e: any) {
        setFlash('error', e.message ?? 'Connection test failed.');
    } finally {
        testing.value[name] = false;
    }
};

const webhookUrl = (name: string): string => {
    const map: Record<string, string> = {
        razorpay: '/webhooks/razorpay',
        stripe: '/webhooks/stripe',
        paypal: '/webhooks/paypal',
    };
    return window.location.origin + (map[name] ?? '');
};

const copyToClipboard = (text: string) => navigator.clipboard.writeText(text);
</script>

<template>
    <Head title="Payment Gateways" />

    <AdminLayout>
        <div class="px-4 py-8 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8 sm:flex sm:items-center sm:justify-between">
                <div class="sm:flex-auto">
                    <h1 class="text-3xl font-semibold text-gray-900 dark:text-white">Payment Gateways</h1>
                    <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                        Configure payment providers. Credentials are encrypted at rest using your application key.
                    </p>
                </div>
                <div class="mt-4 sm:mt-0">
                    <button
                        @click="save"
                        :disabled="saving"
                        class="inline-flex items-center gap-2 rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <svg v-if="saving" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z" />
                        </svg>
                        {{ saving ? 'Saving...' : 'Save Changes' }}
                    </button>
                </div>
            </div>

            <!-- Flash -->
            <div
                v-if="flash"
                :class="[
                    'mb-6 rounded-lg p-4 text-sm font-medium',
                    flash.type === 'success'
                        ? 'border border-green-200 bg-green-50 text-green-700 dark:border-green-800 dark:bg-green-900/20 dark:text-green-400'
                        : 'border border-red-200 bg-red-50 text-red-700 dark:border-red-800 dark:bg-red-900/20 dark:text-red-400',
                ]"
            >
                {{ flash.message }}
            </div>

            <!-- Gateway panels -->
            <div class="space-y-4">
                <div
                    v-for="name in ['razorpay', 'stripe', 'paypal']"
                    :key="name"
                    class="overflow-hidden rounded-lg bg-white shadow-sm dark:bg-gray-800"
                >
                    <!-- Panel header -->
                    <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <div class="flex items-center gap-4">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-semibold text-gray-900 dark:text-white">
                                        {{ meta[name].label }}
                                    </span>
                                    <span
                                        v-if="form[name].is_default && form[name].is_enabled"
                                        class="inline-flex items-center rounded-full bg-indigo-100 px-2.5 py-0.5 text-xs font-medium text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-300"
                                    >
                                        Default
                                    </span>
                                    <span
                                        v-if="form[name].is_enabled"
                                        class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800 dark:bg-green-900/30 dark:text-green-400"
                                    >
                                        Enabled
                                    </span>
                                    <span
                                        v-else
                                        class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-600 dark:bg-gray-700 dark:text-gray-400"
                                    >
                                        Disabled
                                    </span>
                                </div>
                                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">{{ meta[name].description }}</p>
                            </div>
                        </div>

                        <!-- Toggle -->
                        <button
                            @click="form[name].is_enabled = !form[name].is_enabled"
                            :class="[
                                'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none',
                                form[name].is_enabled ? 'bg-indigo-600' : 'bg-gray-200 dark:bg-gray-600',
                            ]"
                        >
                            <span
                                :class="[
                                    'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out',
                                    form[name].is_enabled ? 'translate-x-5' : 'translate-x-0',
                                ]"
                            />
                        </button>
                    </div>

                    <!-- Expanded config -->
                    <div v-if="form[name].is_enabled" class="space-y-6 px-6 py-5">
                        <!-- Mode + Default -->
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <Label class="text-gray-700 dark:text-gray-300">Mode</Label>
                                <select
                                    v-model="form[name].mode"
                                    class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                >
                                    <option value="sandbox">Sandbox (Test)</option>
                                    <option value="live">Live (Production)</option>
                                </select>
                            </div>

                            <div class="flex items-end">
                                <button
                                    @click="setDefault(name)"
                                    :class="[
                                        'inline-flex items-center gap-1.5 rounded-md border px-3 py-2 text-sm font-medium transition-colors',
                                        form[name].is_default
                                            ? 'border-indigo-300 bg-indigo-50 text-indigo-700 dark:border-indigo-700 dark:bg-indigo-900/20 dark:text-indigo-300'
                                            : 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600',
                                    ]"
                                >
                                    <svg
                                        class="h-4 w-4"
                                        :class="form[name].is_default ? 'fill-indigo-500 text-indigo-500' : 'text-gray-400'"
                                        viewBox="0 0 20 20"
                                    >
                                        <path
                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                                        />
                                    </svg>
                                    {{ form[name].is_default ? 'Default gateway' : 'Set as default' }}
                                </button>
                            </div>
                        </div>

                        <!-- Credential fields -->
                        <div>
                            <h3 class="mb-3 text-sm font-medium text-gray-900 dark:text-white">API Credentials</h3>
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div v-for="field in credentialFields[name]" :key="field.key">
                                    <Label :for="`${name}-${field.key}`" class="text-gray-700 dark:text-gray-300">
                                        {{ field.label }}
                                    </Label>
                                    <Input
                                        :id="`${name}-${field.key}`"
                                        v-model="form[name].credentials[field.key as keyof GatewayCredentials]"
                                        :type="field.type"
                                        :placeholder="field.placeholder"
                                        autocomplete="off"
                                        class="mt-1 h-10 font-mono text-sm"
                                    />
                                </div>
                            </div>
                        </div>

                        <!-- Webhook URL -->
                        <div>
                            <Label class="text-gray-700 dark:text-gray-300">Webhook URL</Label>
                            <div class="mt-1 flex rounded-md shadow-sm">
                                <input
                                    type="text"
                                    readonly
                                    :value="webhookUrl(name)"
                                    class="block w-full rounded-l-md border border-r-0 border-gray-300 bg-gray-50 px-3 py-2 font-mono text-sm text-gray-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-400"
                                />
                                <button
                                    @click="copyToClipboard(webhookUrl(name))"
                                    type="button"
                                    class="inline-flex items-center gap-1.5 rounded-r-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                                >
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"
                                        />
                                    </svg>
                                    Copy
                                </button>
                            </div>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                Add this URL to your {{ meta[name].label }} dashboard to receive webhook events.
                            </p>
                        </div>

                        <!-- Footer row: features + test button -->
                        <div class="flex items-center justify-between border-t border-gray-200 pt-2 dark:border-gray-700">
                            <div class="flex flex-wrap gap-1.5">
                                <span
                                    v-for="f in meta[name].features"
                                    :key="f"
                                    class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700 dark:bg-gray-700 dark:text-gray-300"
                                >
                                    {{ f }}
                                </span>
                            </div>
                            <button
                                @click="testConnection(name)"
                                :disabled="testing[name] || !hasCredentials(name)"
                                class="inline-flex items-center gap-1.5 rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-40 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                            >
                                <svg v-if="testing[name]" class="h-3.5 w-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z" />
                                </svg>
                                {{ testing[name] ? 'Testing...' : 'Test Connection' }}
                            </button>
                        </div>
                    </div>

                    <!-- Disabled hint -->
                    <div v-else class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                        Enable this gateway to configure credentials and accept payments.
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
