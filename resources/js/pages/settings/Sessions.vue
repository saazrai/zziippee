<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import SettingsLayout from '@/layouts/Settings/Layout.vue';
import InputError from '@/components/InputError.vue';
import { Label } from '@/components/shadcn/ui/label';
import { Button } from '@/components/shadcn/ui/button';
import { Input } from '@/components/shadcn/ui/input';
import { ref } from 'vue';
import { Laptop, Smartphone, Activity, X } from 'lucide-vue-next';

interface Session {
    id: string;
    ip_address: string;
    is_current_device: boolean;
    user_agent: string;
    last_active: string;
}

const props = defineProps<{
    sessions: Session[];
}>();

const confirmingLogout = ref(false);
const selectedSessionId = ref<string | null>(null);

const form = useForm({
    password: '',
});

const confirmLogout = (sessionId: string) => {
    confirmingLogout.value = true;
    selectedSessionId.value = sessionId;
};

const revokeSession = () => {
    if (!selectedSessionId.value) return;

    form.delete(route('settings.sessions.destroy', selectedSessionId.value), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
        onError: () => form.reset('password'),
        onFinish: () => form.reset('password'),
    });
};

const closeModal = () => {
    confirmingLogout.value = false;
    selectedSessionId.value = null;
    form.clearErrors();
    form.reset();
};
</script>

<template>
    <SettingsLayout>
        <Head title="Active Sessions" />

        <div class="space-y-6">
            <div>
                <h3 class="text-lg font-medium leading-6 text-foreground">Active Sessions</h3>
                <p class="mt-1 text-sm text-muted-foreground">
                    Manage and log out your active sessions on other browsers and devices.
                </p>
            </div>

            <div class="space-y-4">
                <div v-for="session in sessions" :key="session.id" class="flex items-center space-x-4 border rounded-md p-4 bg-background">
                    <div>
                        <Laptop v-if="session.user_agent.includes('Mac') || session.user_agent.includes('Windows') || session.user_agent.includes('Linux')" class="w-8 h-8 text-muted-foreground" />
                        <Smartphone v-else class="w-8 h-8 text-muted-foreground" />
                    </div>
                    <div class="flex-1">
                        <div class="text-sm font-medium text-foreground">
                            {{ session.ip_address }} - <span v-if="session.is_current_device" class="text-green-500 font-semibold">This device</span>
                        </div>
                        <div class="text-xs text-muted-foreground break-words truncate">
                            {{ session.user_agent }}
                        </div>
                        <div class="text-xs text-muted-foreground mt-1 flex items-center">
                            <Activity class="w-3 h-3 mr-1" />
                            Last active: {{ session.last_active }}
                        </div>
                    </div>
                    <div>
                        <Button v-if="!session.is_current_device" variant="destructive" size="sm" @click="confirmLogout(session.id)">
                            Revoke
                        </Button>
                    </div>
                </div>
            </div>
            
            <!-- Custom simple modal implementation for password confirmation -->
            <div v-if="confirmingLogout" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
                <div class="bg-background rounded-lg shadow-xl w-full max-w-md p-6 border">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-foreground">Confirm Password</h3>
                        <button @click="closeModal" class="text-muted-foreground hover:text-foreground">
                            <X class="w-5 h-5" />
                        </button>
                    </div>
                    
                    <p class="text-sm text-muted-foreground mb-4">
                        For your security, please confirm your password to log out of this session.
                    </p>

                    <form @submit.prevent="revokeSession">
                        <div class="mb-4">
                            <Label for="password">Password</Label>
                            <Input
                                id="password"
                                v-model="form.password"
                                type="password"
                                class="mt-1 block w-full"
                                placeholder="Password"
                            />
                            <InputError :message="form.errors.password" class="mt-2" />
                        </div>
                        <div class="flex justify-end gap-2 mt-6">
                            <Button type="button" variant="outline" @click="closeModal">Cancel</Button>
                            <Button type="submit" variant="destructive" :disabled="form.processing">
                                Revoke Session
                            </Button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </SettingsLayout>
</template>
