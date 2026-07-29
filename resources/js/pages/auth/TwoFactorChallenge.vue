<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/shadcn/ui/button';
import { Input } from '@/components/shadcn/ui/input';
import { Label } from '@/components/shadcn/ui/label';
import { PinInput, PinInputGroup, PinInputInput } from '@/components/shadcn/ui/pin-input';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { LoaderCircle } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import { route } from 'ziggy-js';

const usingRecoveryCode = ref(false);
const form = useForm({
    code: '',
    recovery_code: '',
});

const codeDigits = computed({
    get: () => form.code.split(''),
    set: (digits: string[]) => {
        form.code = digits.join('');
    },
});

const submit = () => {
    form.post(route('two-factor.challenge.store'), {
        preserveScroll: true,
        onFinish: () => {
            form.reset();
        },
    });
};

const toggleRecoveryCode = () => {
    usingRecoveryCode.value = !usingRecoveryCode.value;
    form.reset();
    form.clearErrors();
};
</script>

<template>
    <AuthLayout
        title="Two-factor authentication"
        :description="
            usingRecoveryCode
                ? 'Enter one of your recovery codes to continue.'
                : 'Enter the 6-digit code from your authenticator app to continue.'
        "
    >
        <Head title="Two-factor authentication" />

        <form v-if="!usingRecoveryCode" @submit.prevent="submit">
            <div class="space-y-6">
                <div class="grid gap-2">
                    <Label for="code">Authentication code</Label>
                    <PinInput id="code" v-model="codeDigits" otp type="number" placeholder="○" autofocus @complete="submit">
                        <PinInputGroup class="gap-2">
                            <PinInputInput
                                v-for="index in 6"
                                :key="index"
                                :index="index - 1"
                                class="h-12 w-12 rounded-xl border border-gray-300 bg-white text-center text-lg text-gray-900 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
                            />
                        </PinInputGroup>
                    </PinInput>
                    <InputError :message="form.errors.code" />
                </div>

                <div class="flex items-center">
                    <Button class="w-full" :disabled="form.processing">
                        <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                        Verify
                    </Button>
                </div>
            </div>
        </form>

        <form v-else @submit.prevent="submit">
            <div class="space-y-6">
                <div class="grid gap-2">
                    <Label for="recovery_code">Recovery code</Label>
                    <Input id="recovery_code" v-model="form.recovery_code" type="text" autocomplete="off" autofocus />
                    <InputError :message="form.errors.code" />
                </div>

                <div class="flex items-center">
                    <Button class="w-full" :disabled="form.processing">
                        <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                        Verify
                    </Button>
                </div>
            </div>
        </form>

        <div class="text-muted-foreground mt-6 text-center text-sm">
            <button
                type="button"
                class="text-foreground underline decoration-neutral-300 underline-offset-4 dark:decoration-neutral-500"
                @click="toggleRecoveryCode"
            >
                {{ usingRecoveryCode ? 'Use an authenticator code instead' : 'Use a recovery code instead' }}
            </button>
        </div>
    </AuthLayout>
</template>
