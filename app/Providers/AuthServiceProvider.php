<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User; // Certifique-se de importar seu modelo User

class AuthServiceProvider extends ServiceProvider
{
    // ... ($policies e $registerPolicies são mantidos)

    public function boot(): void
    {
        $this->registerPolicies();

        // 1. Definição do Gate 'manage-user-permissions'
        // Este Gate verifica se o usuário logado possui a flag is_admin = 1.
        Gate::define('manage-user-permissions', function (User $user) {
            // Retorna TRUE se for administrador, concedendo acesso.
            return $user->is_admin;
        });
        
        // (Opcional, mas recomendado: Gate genérico para checar permissões)
        Gate::define('access-permission', function (User $user, string $permissionCode) {
            if ($user->is_admin) {
                 return true;
            }
            return $user->permissions()->where('code', $permissionCode)->exists();
        });
    }
}