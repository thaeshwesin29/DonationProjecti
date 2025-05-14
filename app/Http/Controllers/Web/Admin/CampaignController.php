<?php

namespace App\Http\Controllers\Web\Admin;


use App\Services\campaigns;
use App\Http\Controllers\Controller;

class CampaignController extends Controller
{
    protected $campaignService;
    protected $requestType;
    public function __construct(campaigns $campaignService)
    {
        parent::__construct($campaignService, false, []);
        $this->campaignService = $campaignService;
    }
}
