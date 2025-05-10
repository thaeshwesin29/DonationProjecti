<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CampaignController
{
    public function viewPersonal(): View
    {
        return view('campaigns.personalCampaigns');
    }
    public function viewCharity(): View
    {
        return view('campaigns.charityCampaigns');
    }
    public function charityCauses(): View
    {
        return view('campaigns.charity');
    }
}
