<?php

namespace App\Http\Controllers\modules;

use App\Http\Controllers\Controller;

class ProfileController extends Controller
{
    public function update()
    {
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
