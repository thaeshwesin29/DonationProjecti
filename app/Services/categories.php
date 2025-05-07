<?php

namespace App\Services;

use App\Models\Role;
use App\Models\User;
use App\Contracts\roleInterface;
use Illuminate\Support\Collection;
use App\Repositories\roleRepository;

use App\Repositories\categoryRepository;

class categories extends common
{
    protected $categoryRepository;

    public function __construct(categoryRepository $categoryRepository)
    {
        parent::__construct($categoryRepository);
        $this->categoryRepository = $categoryRepository;
    }

    public function getModel(): string
    {
        return class_basename("Category::class");
    }
    // Role-specific logic, not CRUD

}
