<?php

namespace App\Http\Controllers;

use App\Services\donations;

class DonationController extends Controller
{
    protected $user;
    protected $relModels;
    protected $dropDownData;
    protected $donations;

    public function __construct(donations $donations)
    {
        $this->donations = $donations;
        $this->relModels = ['campaign', 'user', 'type', 'checkedBy', 'status'];

        $this->dropDownData = ['category'];
        parent::__construct($this->donations, false, $this->dropDownData, $this->relModels);

        parent::__construct(
            $this->donations,
            false,
            $this->dropDownData,
            $this->relModels,
        );
    }

    public function donationsByCampaign($campaignId)
    {
        $data = app(\App\Services\campaigns::class)->findById($campaignId, ['user']);
        // dd($data);
        // Get all donations for this campaign, with donor info
        $donations = $this->service->getDonationsByCampaignId($campaignId);
        // dd($donations);

        // Count donations for tab badge (optional)
        $donationsCount = $donations->count();
        // dd($donationsCount);

        return view('campaignDetails.campaignDonation', compact('data', 'donations', 'donationsCount'));
    }

}
