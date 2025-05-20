<?php

namespace App\Http\Controllers;

use App\Services\users;
use App\Traits\HasMessage;
use App\Services\campaigns;
use App\Services\categories;
use Illuminate\Http\Request;
use App\Traits\HasCustomVariables;

class HomeController extends Controller
{
    // use HasCustomVariables;
    // use HasMessage;
    protected $user;
    protected $relModels;
    protected $dropDownData;
    protected $campaigns;
    public function __construct(campaigns $campaigns)
    {
        // $this->initCustomVariables();
        // $this->initCustomMessages();
        $this->campaigns = $campaigns;
        $this->relModels = ['category', 'user', 'approvedBy'];
        $this->dropDownData = ['category'];
        parent::__construct($this->campaigns, false, $this->dropDownData, $this->relModels);
    }

    public function index()
    {
        $viewData = parent::index()->getData();

        $viewData['featuredPersonalCampaigns'] = $this->campaigns->getFeaturedCampaignsByType('8', 10);
        $viewData['featuredCharityCampaigns'] = $this->campaigns->getFeaturedCampaignsByType('9', 10);

        return view('welcome', $viewData);
    }
}

