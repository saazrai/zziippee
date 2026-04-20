<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ImportProgress implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $userId;

    public $importId;

    public $status;

    public $progress;

    public $message;

    public $data;

    /**
     * Create a new event instance.
     */
    public function __construct(
        int $userId,
        string $importId,
        string $status,
        int $progress = 0,
        string $message = '',
        array $data = []
    ) {
        $this->userId = $userId;
        $this->importId = $importId;
        $this->status = $status;
        $this->progress = $progress;
        $this->message = $message;
        $this->data = $data;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("import.{$this->userId}"),
        ];
    }

    /**
     * The event's channel name.
     */
    public function broadcastAs(): string
    {
        return 'ImportProgress';
    }
}
