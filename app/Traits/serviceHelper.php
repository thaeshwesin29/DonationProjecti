<?php

namespace App\Traits;

use Illuminate\Http\Request;

trait serviceHelper
{
    protected function getValidatedData(Request $request)
    {
        $requestClass = $this->resolveRequestClass();
        // dd($requestClass);
        if (!$requestClass) {
            return [];
        }

        return app($requestClass)->validated();
    }

    protected function createResource(array $data)
    {
        // dd($data);
        $this->service->create($data);
    }

    protected function updateResource($id, array $data)
    {
        return $this->service->update($id, $data);
    }

    protected function destroyResource($id)
    {
        $this->service->delete($id);
    }

    protected function resolveRequestClass()
    {
        $requestClass = 'App\\Http\\Requests\\' . $this->bladeFolder . 'Request';
        return class_exists($requestClass) ? $requestClass : null;
    }
}
