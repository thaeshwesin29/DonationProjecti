<?php

namespace App\Traits;

use App\Models\Role;
use App\Models\Permission;
use App\Services\commonDropdown;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

trait viewHelper
{
    protected function getBladePath()
    {
        // dd($this->bladeFolder);
        return Route::currentRouteName();
    }

    public function getDataByModel($model)
    {
        $cacheKey = $this->getClassBaseName($model) . '_dropdown_data';

        // Cache the dropdown data for 60 minutes
        return Cache::remember($cacheKey, 60, function () use ($model) {
            $ddlService = app(commonDropdown::class);
            if (!$ddlService) {
                return []; // Return an empty array or default value if not set
            }
            return $ddlService->getDropdownOptions($model);
        });
    }

    public function getIndexRoute()
    {
        // dd(Route::currentRouteName());
        // dd($this->bladeFolder);
        // dd(strtolower($this->bladeFolder) . "." . $this->customVariables->INDEX);
        return strtolower($this->bladeFolder) . "." . $this->customVariables->INDEX;
    }

    public function getClassBaseName($className)
    {
        return strtolower(class_basename($className));
    }

    protected function resolveModelClass($key)
    {
        // Adjust the model namespace if your models are elsewhere
        $modelNamespace = 'App\\Models\\';
        $className = ucfirst($key); // turns 'user' into 'User'
        return $modelNamespace . $className;
    }

    protected function buildDropdownData(array $dropDownData): array
    {
        $dropdowns = [];

        foreach ($dropDownData as $modelKey) {
            $modelClass = $this->resolveModelClass($modelKey);
            if ($modelClass && class_exists($modelClass)) {
                $dropdowns[$modelKey . 'Dropdown'] = $this->getDataByModel($modelClass);
            }
        }

        return $dropdowns;
    }
}
