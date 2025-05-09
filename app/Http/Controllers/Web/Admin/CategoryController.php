<?php

namespace App\Http\Controllers\Web\Admin;

use App\Models\Category;
use App\Services\categories;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    protected $categoryService;
    protected $requestType;
    public function __construct(categories $categoryService)
    {
        parent::__construct($categoryService, model: Category::class);
        $this->categoryService = $categoryService;
    }
}
