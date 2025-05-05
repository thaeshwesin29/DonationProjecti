<?php

namespace App\Http\Controllers;

use App\Events\CacheInvalidated;
use App\Models\Permission;
use App\Models\Role;
use App\Traits\HasCustomVariables;
use App\Traits\HasMessage;
use App\Traits\apiResponse;
use App\Traits\serviceHelper;
use App\Traits\configFileHandler;
use App\Traits\viewHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

abstract class Controller
{
    /* Using Traits */
    use HasCustomVariables,
        HasMessage,
        apiResponse,
        serviceHelper,
        configFileHandler,
        viewHelper;

    protected $service;
    public $bladeFolder;
    protected $bladeFile;
    protected $bladePath;
    protected $requestModel;
    protected $requestName;
    protected $indexRoute;
    protected $adminPage;
    protected $ddlModel;
    protected $confService;
    protected $relModels;

    public function __construct(
        $service,
        bool $isAdminPage = false,
        array $getRelModels = []
    ) {
        // Assigning the custom variables
        $this->initCustomVariables();
        $this->initCustomMessages();
        $this->service = $service;
        $this->adminPage = $isAdminPage;
        $this->bladeFolder = $isAdminPage ? $this->ADMIN : class_basename($this->service);
        $this->relModels = $getRelModels;
    }

    /**
     * Index method with caching
     */
    public function index()
    {
        $cacheKey = $this->getClassBaseName($this->service) . '_index_data';

        // Cache the data for 60 minutes (adjust as necessary)
        $viewData = Cache::remember($cacheKey, 60, function () {
            $data = [];
            $serviceName = strtolower(class_basename($this->service));
            $data[$serviceName] = $this->service->all($this->relModels);
            if ($this->adminPage) {
                $data['roleDropdown'] = $this->getDataByModel(Role::class);
                $data['permissionDropdown'] = $this->getDataByModel(Permission::class);
            }
            return $data;
        });

        if ($this->isApiRequest()) {
            return $this->apiResponse($viewData);
        }

        return view($this->getBladePath(), $viewData);
    }

    public function create()
    {
        return view($this->getBladePath());
    }

    /**
     * Store method with cache invalidation
     */
    public function store(Request $request)
    {
        $data = $this->getValidatedData($request);
        $this->createResource($data);

        if ($this->shouldHandleConfigFile()) {
            $this->handleConfigFile($data);
        }

        // Invalidate cache after creating a resource
        $this->invalidateCache();

        return $this->generateResponse($data);
    }

    /**
     * Update method with cache invalidation
     */
    public function update(Request $request, $id)
    {
        $data = $this->getValidatedData($request);
        $updatedData = $this->updateResource($id, $data);

        // Invalidate cache after updating the resource
        $this->invalidateCache();

        return $this->generateResponse(
            $updatedData,
            201,
            $this->getMessage($this->UD_SUCC)
        );
    }

    /**
     * Destroy method with cache invalidation
     */
    public function destroy($id, $key = null)
    {
        $this->destroyResource($id);
        if ($key) {
            $this->removeConfigFileKey($key);
        }
        // Invalidate cache after destroying the resource
        $this->invalidateCache();
        return $this->generateResponse(
            [],
            200,
            $this->getMessage($this->DE_SUCC)
        );
    }

    /**
     * Invalidate cache method
     */
    protected function invalidateCache()
    {
        event(new CacheInvalidated($this->getClassBaseName($this->service)));
        // $cacheKeys = [
        //     strtolower(class_basename($this->service)) . '_index_data',
        //     strtolower(class_basename(Role::class)) . '_dropdown_data',
        //     strtolower(class_basename(Permission::class)) . '_dropdown_data',
        // ];

        // // Invalidate each cache key that needs to be refreshed
        // foreach ($cacheKeys as $key) {
        //     Cache::forget($key);
        // }
    }
}
