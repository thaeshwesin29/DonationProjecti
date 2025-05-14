<?php

namespace App\Contracts;

use App\Contracts\baseInterface;
use Illuminate\Support\Collection;

interface campaignInterface extends baseInterface
{
    function getcampaignbyId($campignId);
}
