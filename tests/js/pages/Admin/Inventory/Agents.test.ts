import { describe, it, expect, vi, beforeEach } from 'vitest';
import { mount } from '@vue/test-utils';
import Agents from '@/pages/Admin/Inventory/Agents.vue';
import { router } from '@inertiajs/vue3';

vi.mock('@inertiajs/vue3', () => ({
    Head: { template: '<div />' },
    router: {
        post: vi.fn(),
    },
    usePage: vi.fn(() => ({
        props: { flash: {} },
    })),
}));

vi.mock('@/layouts/AdminLayout.vue', () => ({
    default: { template: '<div><slot /></div>' },
}));

vi.mock('ziggy-js', () => ({
    route: vi.fn((name: string, params?: any) => `/mock-route/${name}${params ? '/' + params : ''}`),
}));

vi.mock('@/Components/Modal.vue', () => ({
    default: {
        props: ['show'],
        template: '<div v-if="show"><slot /></div>',
    },
}));

describe('Agents.vue', () => {
    beforeEach(() => {
        vi.clearAllMocks();
        HTMLDialogElement.prototype.showModal = vi.fn();
        HTMLDialogElement.prototype.close = vi.fn();
    });

    it('renders agents and submits add agent form correctly using route helper', async () => {
        const wrapper = mount(Agents, {
            props: {
                agents: [
                    {
                        id: 1,
                        name: 'macbook-pro-01',
                        status: 'online',
                        capabilities: ['generate'],
                        metadata: { platform: 'macOS', agent_version: '1.0.0' },
                        last_seen_at: '2026-07-12 12:00:00',
                    },
                ],
                pending_tasks: [],
            },
        });

        expect(wrapper.text()).toContain('macbook-pro-01');

        const input = wrapper.find('input[placeholder="New agent name..."]');
        await input.setValue('worker-new');
        await wrapper.find('form').trigger('submit.prevent');

        expect(router.post).toHaveBeenCalledWith(
            '/mock-route/admin.inventory.agents.store',
            { name: 'worker-new' },
            expect.any(Object)
        );
    });

    it('renders structured agent capabilities safely without join TypeError', async () => {
        const wrapper = mount(Agents, {
            props: {
                agents: [
                    {
                        id: 2,
                        name: 'macbook-python-daemon',
                        status: 'online',
                        capabilities: {
                            hardware: { chip: 'M1 Max' },
                            tasks: ['validate', 'map'],
                        },
                        metadata: { platform: 'macOS', agent_version: '1.3.0' },
                        last_seen_at: '2026-07-12 12:00:00',
                    },
                ],
                pending_tasks: [],
            },
        });

        expect(wrapper.text()).toContain('macbook-python-daemon');
        expect(wrapper.text()).toContain('validate, map');
    });

    it('opens AgentDetailsModal when View Details button is clicked', async () => {
        const wrapper = mount(Agents, {
            props: {
                agents: [
                    {
                        id: 3,
                        name: 'macbook-m1-max',
                        status: 'online',
                        capabilities: {
                            hardware: { chip: 'M1 Max', ram_gb: 64 },
                            runtime: { workers: 2 },
                            tasks: ['validate', 'map'],
                        },
                        metadata: { platform: 'macos-arm64', agent_version: '1.3.0', protocol_version: 1 },
                        last_seen_at: '2026-07-12 12:00:00',
                    },
                ],
                pending_tasks: [],
            },
        });

        const viewDetailsBtn = wrapper.findAll('button').filter(b => b.text().includes('View Details'))[0];
        await viewDetailsBtn.trigger('click');

        expect(wrapper.text()).toContain('Hardware Chip');
        expect(wrapper.text()).toContain('M1 Max');
        expect(wrapper.text()).toContain('64 GB');
    });
});
