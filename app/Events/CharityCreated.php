<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Queue\SerializesModels;

class CharityCreated implements ShouldBroadcastNow
{
    use SerializesModels;

    public $charity;

    public function __construct($charity)
    {
        $this->charity = $charity;
    }

    public function broadcastOn()
    {
        return new Channel('admin-notifications');
    }

    public function broadcastWith()
    {
        return [
            'message' => "New charity '{$this->charity->name}' created.",
            'url' => url('/charities'. '/' . $this->charity->id),
        ];
    }
}
