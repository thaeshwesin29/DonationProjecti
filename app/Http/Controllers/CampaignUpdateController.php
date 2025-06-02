<?php

namespace App\Http\Controllers;

use App\Services\campaign_update;
use Illuminate\Support\Facades\Request;

class CampaignUpdateController extends Controller
{
    protected $campaign_update;
    protected $relModels;
    protected $dropDownData;

    public function __construct(campaign_update $campaign_update)
    {
        // dd($campaign_update);
        // dd('CampaignUpdateController initialized');
        $this->campaign_update = $campaign_update;
        $this->relModels = ['campaigns','medias', 'type'];
        $this->dropDownData = [];

        parent::__construct(
            $this->campaign_update,
            false,
            $this->dropDownData,
            $this->relModels
        );
    }


    public function showByCampaign($campaignId)
    {
        // Eager load medias with their type
        $data = \App\Models\Campaign::with(['user','medias.type'])
            ->findOrFail($campaignId);
            // dd($data);

        $updatesCount = $this->campaign_update->getUpdatesByCampaignId($campaignId)->count();

        return view('campaign_update.show', [
            'data' => $data,
            'updates' => $this->campaign_update->getUpdatesByCampaignId($campaignId),
            'updatesCount' => $updatesCount,
        ]);
    }
}
