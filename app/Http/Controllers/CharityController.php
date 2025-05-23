<?php

namespace App\Http\Controllers;


use App\Services\charity;

class CharityController extends Controller
{
    // use HasCustomVariables;
    // use HasMessage;

    protected $user;
    protected $relModels;
    protected $dropDownData;
    protected $charities;

    public function __construct(charity $charities)
    {
        // $this->initCustomVariables();
        // $this->initCustomMessages();
        $this->charities = $charities;
        $this->relModels = [];
        $this->dropDownData = [];
        $this->bladeFolder = 'Charities';
        parent::__construct($this->charities, false, $this->dropDownData, $this->relModels);
    }

}
