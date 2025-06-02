<?php

namespace App\Services;

use App\Repositories\donationRepository;

class donations extends common
{
    protected $donationRepository;

    public function __construct(donationRepository $donationRepository)
    {
        parent::__construct($donationRepository);
        $this->donationRepository = $donationRepository;
    }

    public function getDonationsByCampaignId($campaignId)
    {
        return $this->donationRepository->getDonationsByCampaignId($campaignId);
    }

}
