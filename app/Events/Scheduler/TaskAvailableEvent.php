<?php

namespace App\Events\Scheduler;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TaskAvailableEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly int $agentId,
        public readonly int $taskId,
    ) {}

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('agents.'.$this->agentId);
    }

    public function broadcastAs(): string
    {
        return 'task.available';
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'task_id' => $this->taskId,
            'agent_id' => $this->agentId,
        ];
    }
}
