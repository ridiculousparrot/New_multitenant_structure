<?php

namespace App\Http\Controllers\modules;

use App\Http\Controllers\Controller;

class ClientController extends Controller
{
    public function store()
    {

        return response()->json([
            'success' => true,
            'user' => auth()->user(),
        ], 200);
    }

    public function show()
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Usuário não autenticado.'
            ], 401);
        }

        $user->load(['permissions.module']);


        $permissionCodes = $user->permissions->pluck('code')->toArray();

        $activeModuleCodes = $user->permissions
            ->pluck('module.code')
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'company_id' => $user->company_id,
                'is_admin' => (bool) $user->is_admin,
            ],
            'permissions' => $permissionCodes,
            'active_modules' => $activeModuleCodes,
        ], 200);
    }
}
