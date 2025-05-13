<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CampaignDetailController
{
    public function campaignStory(): View
    {
        return view('campaignDetails.campaignStory');
    }
    public function campaignUpdate(): View
    {
        return view('campaignDetails.campaignUpdate');
    }
    public function campaignDonation(): View
    {
        return view('campaignDetails.campaignDonation');
    }
    public function donateForm(): View
    {
        return view('campaignDetails.donateForm');
    }
}
