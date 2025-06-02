<?php

namespace App\Services;

use App\Repositories\campaignUpdateRepository;

class campaign_update extends common
{
    protected $campaign_updateRequestRepository;

    public function __construct(campaignUpdateRepository $campaign_updateRequestRepository)
    {
        parent::__construct($campaign_updateRequestRepository);
        $this->campaign_updateRequestRepository = $campaign_updateRequestRepository;
    }

    //getUpdatesByCampaignId
    public function getUpdatesByCampaignId(int $campaignId)
    {
        return $this->campaign_updateRequestRepository->getUpdatesByCampaignId($campaignId);
    }


    // Add campaign update request-specific logic here

}
