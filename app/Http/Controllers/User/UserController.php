<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\user\requests\NewCodeRequest;
use App\Http\Requests\user\requests\ShowRequest;
use App\Http\Requests\user\requests\UserLoginRequest as RequestsUserLoginRequest;
use App\Http\Requests\user\requests\UserTrialRequest;
use App\Models\Company;
use App\Models\Module;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password_hash' => Hash::make($request->password),
            'company_id' => $request->company_id ?? null,
            'type' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Usuário registrado com sucesso!',
            'user' => $user
        ], 201);
    }

    public function login(RequestsUserLoginRequest $request)
    {

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password_hash)) {
            return response()->json([
                'success' => false,
                'message' => 'Credenciais inválidas.'
            ], 401);
        }
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json(([
            'success' => true,
            'message' => 'Login realizado com sucesso!',
            'token' => $token,
            'user' => $user
        ]), 200);
    }

    public function dashboard()
    {
        $user = auth()->user();

        return response()->json([
            'success' => true,
            'message' => 'Bem-vindo ao dashboard!',
            'user' => $user
        ], 200);
    }

    public function starttrial(UserTrialRequest $request)
    {
        $user = auth()->user();

        $entercode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $company = Company::create([
            'name' => $request->name,
            'cnpj' => $request->cnpj,
            'entercode' => $entercode,
        ]);

        $user->update([
            'company_id' => $company->id,
            'is_admin' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Período de teste iniciado com sucesso!',
            'user' => $user->refresh(),
        ], 200);
    }

    public function linkCompany(NewCodeRequest $request)
    {
        $user = auth()->user();

        $company = Company::where('entercode', $request->entercode)->first();

        if (!$company) {
            return response()->json([
                'success' => false,
                'message' => 'Código inválido ou empresa não encontrada.'
            ], 400);
        }

        $user->company_id = $company->id;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Usuário vinculado à empresa com sucesso!',
            'user' => $user->refresh(),
            'company' => $company
        ], 200);
    }

    public function show(ShowRequest $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Usuário não autenticado.'
            ], 401);
        }

        $permissionCodes = [];
        $activeModuleCodes = [];

        // 1. CHECAGEM DE ADMIN (is_admin = 1)
        if ((bool) $user->is_admin) {
            // Se for ADMIN, ele recebe TODAS as permissões de todas as tabelas.

            // A. Pega TODOS os códigos de permissão do sistema
            $permissionCodes = Permission::pluck('code')->toArray();

            // B. Pega TODOS os códigos de módulo do sistema
            $activeModuleCodes = Module::pluck('code')->toArray();
        } else {
            // 2. LÓGICA PADRÃO (Usuário Comum)

            // Carregar as permissões do usuário, incluindo o módulo (eager loading)
            $user->load(['permissions.module']);

            // Extrair a lista simples de códigos de permissão
            $permissionCodes = $user->permissions->pluck('code')->toArray();

            // Extrair a lista de módulos ativos (únicos, baseados nas permissões)
            $activeModuleCodes = $user->permissions
                ->pluck('module.code')
                ->filter()
                ->unique()
                ->values()
                ->toArray();
        }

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
