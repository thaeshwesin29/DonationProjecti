<?php

namespace App\Http\Controllers\Web\Admin;

use App\Services\campaigns;
use App\Http\Controllers\Controller;

class CampaignController extends Controller
{
    protected $campaignService;
    protected $relModels;
    protected $requestType;
    protected $dropdownData;
    public function __construct(campaigns $campaignService)
    {
        $this->initCustomVariables();
        $this->initCustomMessages();
        $this->relModels = ['user', 'category', 'approvedBy'];
        $this->dropdownData = ['category','user','charity',];
        parent::__construct($campaignService, false, $this->dropdownData ,$this->relModels);
        $this->campaignService = $campaignService;

    }
}
