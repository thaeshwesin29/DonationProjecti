<?php

namespace App\Http\Controllers;


use App\Services\charity_campaigns;

class CharityCampaignController extends Controller
{
    protected $user;
    protected $relModels;
    protected $dropDownData;
    protected $campaigns;
    // use HasMessage;


    public function __construct(charity_campaigns $campaigns)
    {
        // $this->initCustomVariables();
        $this->campaigns = $campaigns;
        $this->relModels = ['category', 'user'];
        $this->dropDownData = ['category', 'charity'];
        parent::__construct($this->campaigns, false, $this->dropDownData, $this->relModels);

    }
}

