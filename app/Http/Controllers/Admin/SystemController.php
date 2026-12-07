<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\SystemInfo;

class SystemController extends Controller
{
    public function index()
    {
        return view('admin.pages.system.index', [
            'checks' => SystemInfo::checks(),
            'environment' => SystemInfo::environment(),
            'packages' => SystemInfo::packages(),
        ]);
    }
}
