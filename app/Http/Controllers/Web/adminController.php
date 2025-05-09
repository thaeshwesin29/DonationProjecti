<?php

namespace App\Http\Controllers\Web;

use App\Models\User;
use App\Services\users;
use App\Traits\HasMessage;
use Illuminate\Http\Request;
use App\Services\configFiles;
use App\Traits\HasCustomVariables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;

class adminController extends Controller
{
    use HasCustomVariables;
    use HasMessage;
    protected $user;
    protected $relModels;
    public function __construct(users $user)
    {
        $this->initCustomVariables();
        $this->initCustomMessages();
        $this->user = $user;
        $this->relModels = ['roles', 'permissions'];
        parent::__construct($user, $this->TRUE, $this->relModels, model: User::class);
        /* $this->TRUE means , tell the parent controller that call is 
           coming from admin controller */
    }

    public function assignPermissions(Request $request)
    {
        $user = $this->user->findById($request->user_id);
        $this->syncOrDetach($user, $this->ROLES, $request->roles);
        // Handle sync/detach for permissions
        foreach ($user->roles as $role) {
            $this->syncOrDetach($role, $this->PERMISSIONS, $request->permissions);
        }

        $this->invalidateCache();
        // Redirect back with a success message
        return redirect()->route('admin.index')->with(
            'success',
            $this->getMessage($this->ROLE_PERM_ASSIGN)
        );
    }

    private function syncOrDetach($model, $relationship, $newIds)
    {
        if (empty($newIds)) {
            return; // If no new IDs provided, no need to do anything
        }
        // Get the current IDs from the relationship
        $currentIds = $model->{$relationship}->pluck('id')->toArray();
        // If the current IDs are different from the new ones, sync, else detach
        $this->user->syncOrDetachRelationship(
            $model,
            $relationship,
            $newIds,
            $currentIds !== $newIds  // Sync if IDs are different, otherwise detach
        );
        $this->invalidateCache();
    }


    public function deleteUser($userId)
    {
        // Start a database transaction to ensure atomicity
        // ACID
        DB::beginTransaction();

        try {
            // Find the user by ID
            $user = $this->user->findById($userId);
            $this->user->syncOrDetachRelationship($user, $this->ROLES, [], false);
            $this->user->syncOrDetachRelationship($user, $this->PERMISSIONS, [], false);
            $user->delete();
            DB::commit();
            $this->invalidateCache();
            return redirect()->route('admin.index')->with(
                'success',
                $this->getMessage($this->USER_ROLE_PERM_DEL)
            );
        } catch (\Exception $e) { // Rollback the transaction if anything goes wrong
            DB::rollBack();
            Log::error('Error deleting user: ' . $e->getMessage());
            return response()->json(['error' => $this->getMessage($this->ACT_FAIL)], 500);
        }
    }
}
