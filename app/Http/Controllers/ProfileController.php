<?php

namespace App\Http\Controllers;

use App\Services\profiles;

class ProfileController extends Controller
{
    protected $user;
    protected $relModels;
    protected $dropDownData;


    public function __construct(profiles $user)
    {
        $this->user = $user;
        $this->relModels = [];

        $this->dropDownData = [];
        parent::__construct($this->user, false, $this->dropDownData, $this->relModels);


        parent::__construct(
            $this->user,
            false,
            $this->dropDownData,
            $this->relModels,
        );
    }
}
