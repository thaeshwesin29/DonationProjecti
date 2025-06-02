<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Queue\SerializesModels;

class CampaignCreated implements ShouldBroadcastNow
{
    use SerializesModels;

    public $campaign;

    public function __construct($campaign)
    {
        $this->campaign = $campaign;
    }

    public function broadcastOn()
    {
        return new Channel('admin-notifications');
    }

    public function broadcastWith()
    {
        return [
            'message' => "New campaign '{$this->campaign->title}' created.",
            'url' => url('/campaigns/'. $this->campaign->id),
        ];
    }
}

