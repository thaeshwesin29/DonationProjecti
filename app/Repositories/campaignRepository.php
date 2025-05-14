<?php

namespace App\Repositories;

use App\Models\Role;
use App\Contracts\roleInterface;
use Illuminate\Support\Collection;
use App\Contracts\campaignInterface;


class campaignRepository extends baseRepository implements campaignInterface
{
    public function __construct()
    {
        parent::__construct(class_basename("Campaign"));
    }
    public function getcampaignbyId($campaignId)
    {
        return $this->currentModel->find($campaignId);
    }
}
