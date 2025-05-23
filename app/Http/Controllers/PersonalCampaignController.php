<?php

namespace App\Http\Controllers;


use App\Services\personal_campaigns;
use App\Services\categories;

class PersonalCampaignController extends Controller
{
    protected $user;
    protected $relModels;
    protected $dropDownData;
    protected $campaigns;
    // use HasMessage;


    public function __construct(personal_campaigns $campaigns)
    {
        // $this->initCustomVariables();
        $this->campaigns = $campaigns;
        $this->relModels = ['category', 'user'];
        $this->dropDownData = ['category'];
        parent::__construct($this->campaigns, false, $this->dropDownData, $this->relModels);

    }
}

