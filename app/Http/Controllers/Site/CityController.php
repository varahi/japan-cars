<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CityController extends Controller
{
    public function setCity(Request $request)
    {
        $city = $request->input('city');
        Session::put('city', $city);

        return response()->json(['success' => true]);
    }

}
