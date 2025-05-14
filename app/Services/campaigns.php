<?php

namespace App\Services;

use App\Repositories\campaignRepository;


class campaigns extends common
{
    protected $campaignRepository;

    public function __construct(campaignRepository $campaignRepository)
    {
        parent::__construct($campaignRepository);
        $this->campaignRepository = $campaignRepository;
    }

    // Role-specific logic, not CRUD

}
