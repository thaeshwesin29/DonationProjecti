<?php

namespace App\Http\Controllers;

use App\Models\User;

use App\Services\charity;
use App\Events\CharityCreated;
use App\Notifications\CharityCreatedNotification;

class CharityController extends Controller
{

    protected ?string $notificationClass = CharityCreatedNotification::class;
    protected $user;
    protected $relModels;
    protected $dropDownData;
    protected $charities;

    public function __construct(charity $charities)
    {
        $this->charities = $charities;
        $this->relModels = ['medias'];

        $this->dropDownData = [];
        $this->bladeFolder = 'Charities';
        parent::__construct($this->charities, false, $this->dropDownData, $this->relModels);
    }

}
