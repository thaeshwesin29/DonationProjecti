<?php

namespace App\Http\Controllers;

use App\Services\campaigns;
use App\Services\categories;
use App\Services\users;
use App\Traits\HasCustomVariables;
use App\Traits\HasMessage;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    protected string $MSG_SERVICE = 'Campaigns';
    protected $user;
    protected $relModels;
    protected $dropDownData;
    protected $campaigns;
    // use HasMessage;


    public function __construct(campaigns $campaigns)
    {
        // $this->initCustomVariables();
        $this->campaigns = $campaigns;
        $this->relModels = ['category', 'user', 'approvedBy'];
        $this->dropDownData = ['category', 'charity'];
        parent::__construct($this->campaigns, false, $this->dropDownData, $this->relModels);

    }
}

