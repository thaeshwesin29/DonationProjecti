<?php

namespace App\Services;

use App\Repositories\charityRepository;
class charity extends common
{
    protected $charity_userRepository;

    public function __construct(charityRepository $charity_userRepository)
    {
        parent::__construct($charity_userRepository);
        $this->charity_userRepository = $charity_userRepository;
    }

}
