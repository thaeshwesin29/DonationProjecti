<?php

namespace App\Http\Controllers;

use App\Services\users;
use App\Models\Campaign;
use App\Traits\HasMessage;
use App\Models\CommonTable;
use App\Services\categories;
use Illuminate\Http\Request;
use App\Events\CampaignCreated;
use App\Traits\HasCustomVariables;
use App\Services\personal_campaigns;

class PersonalCampaignController extends Controller
{
    // protected string $MSG_SERVICE = 'Campaigns';
    protected $user;
    protected $relModels;
    protected $dropDownData;
    protected $campaigns;


    public function __construct(personal_campaigns $campaigns)
    {
        $this->campaigns = $campaigns;
        $this->relModels = ['category', 'user', 'approvedBy'];

        $this->dropDownData = ['category'];
        parent::__construct($this->campaigns, false, $this->dropDownData, $this->relModels);


        parent::__construct(
            $this->campaigns,
            false,
            $this->dropDownData,
            $this->relModels,
        );
    }

    public function index()
    {
        $viewData = parent::index()->getData();
        // dd($viewData);

        $sortOptions = $this->campaigns->getCommonTableData();

        // Pass filters to the service
        $filters = [
            'category' => request()->input('category'),
            'sort' => request()->input('sort'),
        ];
        // dd($filters);

        $groupedCampaigns = $this->campaigns->getAllWithGroupedTypes($viewData, $filters);
        $viewData['allPersonalCampaigns'] = $groupedCampaigns['personal'];
        $viewData['allCharityCampaigns'] = $groupedCampaigns['charity'];
        $viewData['sortOptions'] = $sortOptions;
        // dd($viewData);

        return view($this->getBladePath(), $viewData);
    }

     protected function afterStore($campaign)
    {
        event(new CampaignCreated($campaign));
    }

}
