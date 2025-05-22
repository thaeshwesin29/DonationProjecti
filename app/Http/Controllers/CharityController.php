<?php

namespace App\Http\Controllers;

use App\Services\users;
use App\Traits\HasMessage;
use App\Services\charities;
use App\Services\categories;
use Illuminate\Http\Request;
use App\Traits\HasCustomVariables;

class CharityController extends Controller
{
    protected $user;
    protected $relModels;
    protected $dropDownData;
    protected $charities;

    public function __construct(charities $charities)
    {
        $this->charities = $charities;
        $this->relModels = ['campaigns'];
        $this->dropDownData = [];
        $this->bladeFolder = 'Charities';
        parent::__construct($this->charities, false, $this->dropDownData, $this->relModels);
    }
}
