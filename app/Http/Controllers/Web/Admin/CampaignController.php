<?php

namespace App\Http\Controllers\Web\Admin;

use App\Services\campaigns;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Request;

class CampaignController extends Controller
{
    protected $campaignService;
    protected $relModels;
    protected $requestType;
    protected $dropdownData;
    public function __construct(campaigns $campaignService)
    {
        // $this->initCustomVariables();
        // $this->initCustomMessages();
        $this->relModels = ['user', 'category', 'approvedBy','type','status'];
        $this->dropdownData = ['category','type'];
        parent::__construct($campaignService, true, $this->dropdownData ,$this->relModels);
        $this->campaignService = $campaignService;

    }
    public function filter(Request $request)
    {
        $filters = $request->only(['type_id', 'category_id', 'start_date', 'end_date']);
        $campaigns = $this->campaignService->filterCampaigns($filters);

            return view('campaigns.index', [
            'campaigns' => $campaigns
        ]);
    }

}
