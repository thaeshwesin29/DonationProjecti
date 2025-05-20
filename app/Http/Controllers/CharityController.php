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
    use HasCustomVariables;
    use HasMessage;

    protected $user;
    protected $relModels;
    protected $dropDownData;
    protected $charities;

    public function __construct(charities $charities)
    {
        $this->initCustomVariables();
        $this->initCustomMessages();
        $this->charities = $charities;
        $this->relModels = ['category', 'user'];
        $this->dropDownData = [];
        $this->bladeFolder = 'Charities';
        parent::__construct($this->charities, $this->FALSE, $this->dropDownData, $this->relModels);
    }

}
