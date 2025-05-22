<?php

namespace App\Http\Controllers;

use App\Services\charities;
use App\Services\categories;
use App\Services\users;
use App\Traits\HasCustomVariables;
use App\Traits\HasMessage;
use Illuminate\Http\Request;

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
        $this->relModels = ['campaigns'];
        $this->dropDownData = [];
        $this->bladeFolder = 'Charities';
        parent::__construct($this->charities, $this->FALSE, $this->dropDownData, $this->relModels);
    }

    // public function index()
    // {
    //     // dd('index');
    //     $viewData = parent::index()->getData();
    //     // dd($viewData);
    //     // dd($viewData);
    // }
}
