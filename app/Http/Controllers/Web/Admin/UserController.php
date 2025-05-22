<?php

namespace App\Http\Controllers\Web\Admin;
use App\Traits\HasCustomVariables;
use App\Traits\HasMessage;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\users;

class UserController extends Controller
{
    // use HasCustomVariables;
    // use HasMessage;
    protected $userService;
    protected $requestType;
    protected $dropdownData;
    public function __construct(users $userService)
    {
        // $this->initCustomVariables();
        // $this->initCustomMessages();
        $this->relModels = ['roles', 'permissions'];
        $this->dropdownData = ['roles'];
        parent::__construct($userService,true,$this->dropdownData, $this->relModels);
        $this->userService = $userService;
    }
}
