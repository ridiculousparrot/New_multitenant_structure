<?php

namespace App\Http\Controllers\modules;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


class UserPermissionController extends Controller
{
    public function indexUsers()
    {
      
        $authUser = Auth::user();

        $companyId = $authUser->company_id; 

        if (!$companyId) {
            return response()->json(['message' => 'Usuário não associado a uma empresa.'], 403);
        }

        $users = User::where('company_id', $companyId)
            ->get(['id', 'name', 'email', 'is_admin']);

        return response()->json($users);
    }


    public function indexModulesAndPermissions()
    {
        $modules = Module::with(['permissions' => function ($query) {
            $query->select('id', 'module_id', 'code', 'description');
        }])->get(['id', 'code', 'title']);

        return response()->json($modules);
    }

    public function getUserPermissions(User $user)
    {
        if ($user->company_id !== Auth::user()->company_id) {
            return response()->json(['message' => 'Acesso não autorizado ao usuário.'], 403);
        }

        $activePermissionIds = $user->permissions()->pluck('permission_id')->toArray();

        return response()->json([
            'user_id' => $user->id,
            'active_permissions' => $activePermissionIds
        ]);
    }

    public function updatePermissions(Request $request, User $user)
    {
        $validated = $request->validate([
            'permission_ids' => 'nullable|array',
            'permission_ids.*' => 'exists:permissions,id',
        ]);

        if ($user->company_id !== Auth::user()->company_id) {
            return response()->json(['message' => 'Usuário não pertence à sua empresa.'], 403);
        }

        $user->permissions()->sync($validated['permission_ids'] ?? []);

        return response()->json(['message' => 'Permissões do usuário atualizadas com sucesso!'], 200);
    }
}
