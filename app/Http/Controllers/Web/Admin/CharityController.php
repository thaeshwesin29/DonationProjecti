<?php

namespace App\Http\Controllers\Web\Admin;


use App\Services\charities;
use App\Http\Controllers\Controller;

class CharityController extends Controller
{
    protected $campaignService;
    protected $relModels;
    protected $charityService;
    protected $requestType;
    protected $dropdownData;
    public function __construct(charities $charityService)
    {
        // $this->initCustomVariables();
        // $this->initCustomMessages();
        $this->relModels = ['users', 'campaigns', 'approvedBy','status'];
        $this->dropdownData = ['status'];
        parent::__construct($charityService, false, $this->dropdownData,$this->relModels);
        $this->charityService = $charityService;
    }

}

