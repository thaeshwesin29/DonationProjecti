<?php

namespace App\Services;

use App\Models\Role;
use App\Models\User;
use App\Contracts\roleInterface;
use Illuminate\Support\Collection;
use App\Repositories\roleRepository;

use App\Repositories\charityRepository;

class charities extends common
{
    protected $charityRepository;

    public function __construct(charityRepository $charityRepository)
    {
        parent::__construct($charityRepository);
        $this->charityRepository = $charityRepository;
    }

    // Role-specific logic, not CRUD

}
