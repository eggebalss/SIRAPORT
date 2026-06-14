<?php

namespace App\Http\Controllers\Kurikulum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Memanggil file view yang tadi kita buat di resources/views/kurikulum/dashboard.blade.php
        return view('kurikulum.dashboard');
    }
}