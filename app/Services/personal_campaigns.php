<?php

namespace App\Services;

use Illuminate\Support\Collection;
use App\Repositories\campaignRepository;


class personal_campaigns extends common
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


    public function getFeaturedCampaignsByType(string $type, int $limit = 10): Collection
    {
        $featured = $this->campaignRepository->getFeaturedCampaignsByType($type, $limit);
        $count = $featured->count();

        if ($count < $limit) {
            $needed = $limit - $count;
            $excludeIds = $featured->pluck('id')->toArray();

            $additional = $this->campaignRepository->getAlphabeticalCampaignsByType($type, $needed, $excludeIds);

            return $featured->concat($additional);
        }

        return $featured;
    }



}
