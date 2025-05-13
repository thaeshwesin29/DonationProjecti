<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\users;

class UserController extends Controller
{
    protected $userService;
    protected $requestType;
    public function __construct(users $userService)
    {
        parent::__construct($userService,false, model: User::class);
        $this->userService = $userService;
    }
}
