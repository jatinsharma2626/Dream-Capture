<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function welcome(Request $request)
    {
        return view('cms.dashboard');
    }
}
