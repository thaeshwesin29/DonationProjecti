<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class TestEvent implements ShouldBroadcastNow
{
    public function broadcastOn(): Channel
    {
        return new Channel('test-channel');
    }

    public function broadcastWith(): array
    {
        return ['message' => 'Test event received!'];
    }
}
