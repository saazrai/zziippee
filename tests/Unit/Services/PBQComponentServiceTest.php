<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\PBQ;
use App\Services\PBQComponentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class PBQComponentServiceTest extends TestCase
{
    use RefreshDatabase;

    private PBQComponentService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new PBQComponentService();
    }

    public function test_update_component_position(): void
    {
        $pbq = PBQ::create([
            'pbq_id' => 'pbq_test_001',
            'title' => 'Test PBQ',
            'instructions' => 'Test instructions',
            'background_image' => 'test.png',
            'background_containers' => ['use_percentage' => true],
            'options' => [],
            'constraints' => [],
            'components' => [
                [
                    'id' => 'comp_1',
                    'type' => 'button',
                    'label' => 'Button 1',
                    'position' => ['x' => 0, 'y' => 0],
                ],
            ],
            'status' => 'draft',
        ]);

        $updated = $this->service->updateComponentPosition(
            $pbq,
            'comp_1',
            ['x' => 100, 'y' => 200],
            ['width' => 150, 'height' => 75]
        );

        $this->assertNotNull($updated);
        $this->assertSame(100, $updated['position']['x']);
        $this->assertSame(200, $updated['position']['y']);
        $this->assertSame(150, $updated['size']['width']);
        $this->assertSame(75, $updated['size']['height']);

        // Verify persistence
        $pbq->refresh();
        $this->assertSame(100, $pbq->components[0]['position']['x']);
        $this->assertSame(200, $pbq->components[0]['position']['y']);
        $this->assertSame(150, $pbq->components[0]['size']['width']);
    }

    public function test_update_component_position_without_size(): void
    {
        $pbq = PBQ::create([
            'pbq_id' => 'pbq_test_002',
            'title' => 'Test PBQ',
            'instructions' => 'Test instructions',
            'background_image' => 'test.png',
            'background_containers' => ['use_percentage' => true],
            'options' => [],
            'constraints' => [],
            'components' => [
                [
                    'id' => 'comp_1',
                    'type' => 'button',
                    'label' => 'Button 1',
                    'position' => ['x' => 0, 'y' => 0],
                ],
            ],
            'status' => 'draft',
        ]);

        $updated = $this->service->updateComponentPosition(
            $pbq,
            'comp_1',
            ['x' => 100, 'y' => 200]
        );

        $this->assertNotNull($updated);
        $this->assertSame(100, $updated['position']['x']);
        $this->assertArrayNotHasKey('size', $updated);

        // Verify persistence
        $pbq->refresh();
        $this->assertArrayNotHasKey('size', $pbq->components[0]);
    }

    public function test_update_component_returns_null_when_component_not_found(): void
    {
        $pbq = PBQ::create([
            'pbq_id' => 'pbq_test_003',
            'title' => 'Test PBQ',
            'instructions' => 'Test instructions',
            'background_image' => 'test.png',
            'background_containers' => ['use_percentage' => true],
            'options' => [],
            'constraints' => [],
            'components' => [
                [
                    'id' => 'comp_1',
                    'type' => 'button',
                    'label' => 'Button 1',
                    'position' => ['x' => 0, 'y' => 0],
                ],
            ],
            'status' => 'draft',
        ]);

        $updated = $this->service->updateComponentPosition(
            $pbq,
            'nonexistent_comp',
            ['x' => 100, 'y' => 200]
        );

        $this->assertNull($updated);

        // Verify PBQ unchanged
        $pbq->refresh();
        $this->assertSame(0, $pbq->components[0]['position']['x']);
    }

    public function test_update_component_handles_empty_components_array(): void
    {
        $pbq = PBQ::create([
            'pbq_id' => 'pbq_test_004',
            'title' => 'Test PBQ',
            'instructions' => 'Test instructions',
            'background_image' => 'test.png',
            'background_containers' => ['use_percentage' => true],
            'options' => [],
            'constraints' => [],
            'components' => [],
            'status' => 'draft',
        ]);

        $updated = $this->service->updateComponentPosition(
            $pbq,
            'comp_1',
            ['x' => 100, 'y' => 200]
        );

        $this->assertNull($updated);
    }

    public function test_update_component_handles_null_components(): void
    {
        $pbq = PBQ::create([
            'pbq_id' => 'pbq_test_005',
            'title' => 'Test PBQ',
            'instructions' => 'Test instructions',
            'background_image' => 'test.png',
            'background_containers' => ['use_percentage' => true],
            'options' => [],
            'constraints' => [],
            'components' => null,
            'status' => 'draft',
        ]);

        $updated = $this->service->updateComponentPosition(
            $pbq,
            'comp_1',
            ['x' => 100, 'y' => 200]
        );

        $this->assertNull($updated);
    }
}
