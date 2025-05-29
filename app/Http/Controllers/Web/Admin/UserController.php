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
    protected array $searchFields;
    public function __construct(users $userService)
    {
        // $this->initCustomVariables();
        // $this->initCustomMessages();
        $this->relModels = ['roles', 'permissions'];
        $this->dropdownData = ['role'];
        $this->searchFields = ['name', 'email'];
        parent::__construct($userService,false,$this->dropdownData, $this->relModels, $this->searchFields);
        $this->userService = $userService;
    }

}
