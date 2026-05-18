<?php

namespace App\Http\Controllers\modules;

use App\Http\Controllers\Controller;
use Illuminate\Container\Attributes\Auth;
use PDO;

class CondominiumController extends Controller
{
    public function registryCondominium()
    {
        $user = Auth::User();

        return response()->json([
            'success' => true,
            'user' => auth()->user(),
        ], 200);
    }
    public function show()
    {
        return response()->json([
            'success' => true,
            'user' => auth()->user(),
        ], 200);
    }
}
