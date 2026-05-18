<?php

namespace App\Http\Controllers\modules;

use App\Http\Controllers\Controller;
use Illuminate\Container\Attributes\Auth;
use PDO;

class OrdersController extends Controller
{
    public function show()
    {
        return response()->json([
            'success' => true,
            'user' => auth()->user(),
        ], 200);
    }

    public function destroy(Order $order)
{
    $this->authorize('delete', $order);

    $order->delete();

    return response()->json([
            'message' => 'Order deleted successfully',
            'success' => true,
            'user' => auth()->user(),
        ], 200);
}

}
