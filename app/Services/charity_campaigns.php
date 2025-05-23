<?php

namespace App\Services;

use App\Repositories\campaignRepository;

class charity_campaigns extends common
{
    protected $campaignRepository;

    public function __construct(campaignRepository $campaignRepository)
    {
        parent::__construct($campaignRepository);
        $this->campaignRepository = $campaignRepository;
    }

    public function filterCampaigns(array $filters)
    {
        return $this->campaignRepository->filter($filters);
    }
}
