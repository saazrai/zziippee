<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/shadcn/ui/button';
import { Input } from '@/components/shadcn/ui/input';
import { Label } from '@/components/shadcn/ui/label';
import { PinInput, PinInputGroup, PinInputInput } from '@/components/shadcn/ui/pin-input';
import MainLayout from '@/layouts/MainLayout.vue';
import SettingsLayout from '@/layouts/Settings/Layout.vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import axios from 'axios';
import { computed, ref } from 'vue';

interface Props {
    enabled: boolean;
    hasPassword: boolean;
}

const props = defineProps<Props>();

const qrSvg = ref<string | null>(null);
const secret = ref<string | null>(null);
const enabled = ref(props.enabled);
const enrollError = ref<string | null>(null);
const enrollPassword = ref('');
const enrollPasswordError = ref<string | null>(null);
const enrolling = ref(false);

const page = usePage();
const recoveryCodes = computed<string[] | null>(() => (page.props.flash as any)?.recovery_codes ?? null);

const confirmForm = useForm({ code: '' });
const disableForm = useForm({ current_password: '' });

const confirmCodeDigits = computed({
    get: () => confirmForm.code.split(''),
    set: (digits: string[]) => {
        confirmForm.code = digits.join('');
    },
});

async function startEnrollment() {
    enrollError.value = null;
    enrollPasswordError.value = null;
    enrolling.value = true;

    try {
        const response = await axios.post(route('settings.two-factor.enable'), {
            current_password: enrollPassword.value,
        });
        qrSvg.value = response.data.svg;
        secret.value = response.data.secret;
        enrollPassword.value = '';
    } catch (error: any) {
        if (error.response?.status === 422) {
            enrollPasswordError.value = error.response.data?.errors?.current_password?.[0] ?? 'The provided password was incorrect.';
        } else {
            enrollError.value = 'Unable to start two-factor enrollment. Please try again.';
        }
    } finally {
        enrolling.value = false;
    }
}

function confirmEnrollment() {
    confirmForm.post(route('settings.two-factor.confirm'), {
        preserveScroll: true,
        onSuccess: () => {
            enabled.value = true;
            qrSvg.value = null;
            secret.value = null;
            confirmForm.reset();
        },
    });
}

function disableTwoFactor() {
    disableForm.delete(route('settings.two-factor'), {
        preserveScroll: true,
        onSuccess: () => {
            enabled.value = false;
            disableForm.reset();
        },
    });
}
</script>

<template>
    <MainLayout>
        <Head title="Two-factor authentication" />
        <SettingsLayout>
            <div class="overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="space-y-6 p-6 sm:p-8">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Two-Factor Authentication</h2>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Add an extra layer of security to your account using an authenticator app (Google Authenticator, 1Password, Authy).
                    </p>

                    <div v-if="enabled" class="space-y-4">
                        <p class="text-sm font-medium text-green-600 dark:text-green-400">Two-factor authentication is enabled.</p>
                        <form @submit.prevent="disableTwoFactor" class="space-y-3">
                            <template v-if="props.hasPassword">
                                <Label for="current_password" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Current password to disable
                                </Label>
                                <Input
                                    id="current_password"
                                    v-model="disableForm.current_password"
                                    type="password"
                                    autocomplete="current-password"
                                    class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-gray-900 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
                                />
                                <InputError class="text-sm" :message="disableForm.errors.current_password" />
                            </template>
                            <Button type="submit" variant="destructive" :disabled="disableForm.processing">
                                Disable two-factor authentication
                            </Button>
                        </form>
                    </div>

                    <div v-else class="space-y-4">
                        <form v-if="!qrSvg" @submit.prevent="startEnrollment" class="space-y-3">
                            <template v-if="props.hasPassword">
                                <Label for="enroll_current_password" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Enter your current password to begin
                                </Label>
                                <Input
                                    id="enroll_current_password"
                                    v-model="enrollPassword"
                                    type="password"
                                    autocomplete="current-password"
                                    class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-gray-900 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
                                />
                                <InputError class="text-sm" :message="enrollPasswordError ?? undefined" />
                            </template>
                            <Button type="submit" :disabled="enrolling">Enable two-factor authentication</Button>
                        </form>
                        <InputError class="text-sm" :message="enrollError ?? undefined" />

                        <div v-if="qrSvg" class="space-y-4">
                            <!-- eslint-disable-next-line vue/no-v-html -->
                            <div v-html="qrSvg" class="w-fit rounded-xl border border-gray-200 p-4 dark:border-gray-700"></div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                Scan this QR code with your authenticator app, or enter this code manually:
                                <code class="font-mono">{{ secret }}</code>
                            </p>
                            <form @submit.prevent="confirmEnrollment" class="space-y-3">
                                <Label for="code" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Enter the 6-digit code from your app
                                </Label>
                                <PinInput id="code" v-model="confirmCodeDigits" otp type="number" placeholder="○">
                                    <PinInputGroup class="gap-2">
                                        <PinInputInput
                                            v-for="index in 6"
                                            :key="index"
                                            :index="index - 1"
                                            class="h-12 w-12 rounded-xl border border-gray-300 bg-white text-center text-lg text-gray-900 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
                                        />
                                    </PinInputGroup>
                                </PinInput>
                                <InputError class="text-sm" :message="confirmForm.errors.code" />
                                <Button type="submit" :disabled="confirmForm.processing">Confirm</Button>
                            </form>
                        </div>
                    </div>

                    <div v-if="recoveryCodes" class="rounded-xl border border-amber-300 bg-amber-50 p-4 dark:border-amber-700 dark:bg-amber-900/30">
                        <p class="mb-2 text-sm font-medium text-amber-900 dark:text-amber-200">
                            Save these recovery codes somewhere safe — each can be used once if you lose access to your authenticator app.
                        </p>
                        <ul class="grid grid-cols-2 gap-1 font-mono text-sm text-amber-900 dark:text-amber-200">
                            <li v-for="code in recoveryCodes" :key="code">{{ code }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </SettingsLayout>
    </MainLayout>
</template>
