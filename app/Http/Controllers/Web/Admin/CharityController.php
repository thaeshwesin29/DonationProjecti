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
    public function __construct(charities $charityService)
    {
        $this->initCustomVariables();
        $this->initCustomMessages();
        $this->relModels = ['users', 'campaigns', 'approvedBy','status'];
        parent::__construct($charityService, false, []);
        $this->charityService = $charityService;
    }
}

