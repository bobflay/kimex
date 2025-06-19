<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Refugee;

class RefugeeController extends Controller
{
    public function show($id)
    {
        $refugee = Refugee::where('unique_id',$id)->get()->first();
        if(!is_null($refugee))
        {
            return response()->json($refugee);
        }
    }
}
