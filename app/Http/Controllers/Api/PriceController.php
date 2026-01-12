<?php



namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PriceService;
use Illuminate\Http\Request;

class PriceController extends Controller
{
    public function calculate(Request $request, PriceService $service)
    {
        return response()->json([
            'final_price' => $service->calculate($request->all())
        ]);
    }
}
