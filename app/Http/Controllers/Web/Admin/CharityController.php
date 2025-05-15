<?php

namespace App\Http\Controllers\Web\Admin;


use App\Services\campaigns;
use App\Services\charities;
use App\Http\Controllers\Controller;

class CharityController extends Controller
{
    protected $charityService;
    protected $requestType;
    public function __construct(charities $charityService)
    {
        parent::__construct($charityService, false, []);
        $this->charityService = $charityService;
    }
}

