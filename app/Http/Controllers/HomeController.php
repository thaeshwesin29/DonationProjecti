<?php

namespace App\Http\Controllers;

use App\Services\categories;
use App\Services\users;
use App\Traits\HasCustomVariables;
use App\Traits\HasMessage;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    use HasCustomVariables;
    use HasMessage;
    protected $user;
    protected $relModels;
    public function __construct(categories $user)
    {
        $this->initCustomVariables();
        $this->initCustomMessages();
        $this->user = $user;
        $this->relModels = ['roles', 'permissions'];
        parent::__construct($this->user, $this->FALSE, []);
    }
}
