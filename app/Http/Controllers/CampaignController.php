<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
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

    use HasMessage;

    public function __construct(campaigns $campaigns)
    {
        // $this->initCustomVariables();
        $this->campaigns = $campaigns;
        $this->relModels = ['category', 'user', 'approvedBy'];

        $this->dropDownData = ['category'];
        parent::__construct($this->campaigns, false, $this->dropDownData, $this->relModels);


        parent::__construct(
            $this->campaigns,
            $this->FALSE,
            $this->dropDownData,
            $this->relModels,
        );
    }

    public function index()
    {
        $viewData = parent::index()->getData();
        // dd($viewData);
        // Pass filters to the service
        $filters = [
            'category' => request()->input('category'),
            'sort' => request()->input('sort'),
        ];

        $groupedCampaigns = $this->campaigns->getAllWithGroupedTypes($viewData, $filters);
        $viewData['allPersonalCampaigns'] = $groupedCampaigns['personal'];
        $viewData['allCharityCampaigns'] = $groupedCampaigns['charity'];

        return view($this->getBladePath(), $viewData);
    }
}

