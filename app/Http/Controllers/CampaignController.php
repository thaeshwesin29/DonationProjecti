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
    use HasCustomVariables;
    use HasMessage;

    protected $user;
    protected $relModels;
    protected $dropDownData;
    protected $campaigns;

    public function __construct(campaigns $campaigns)
    {
        $this->initCustomVariables();
        $this->initCustomMessages();
        $this->campaigns = $campaigns;
        $this->relModels = ['category', 'user', 'approvedBy'];
        $this->dropDownData = ['category', 'charity'];
        parent::__construct($this->campaigns, $this->FALSE, $this->dropDownData, $this->relModels);

    }
}
