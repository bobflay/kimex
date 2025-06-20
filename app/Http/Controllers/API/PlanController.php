<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index(Request $request)
    {
        $plans = Plan::all();

        return response()->json([
            'status' => true,
            'datas' => $plans,
            'message' => 'list of plans',
        ]);
    }
}
