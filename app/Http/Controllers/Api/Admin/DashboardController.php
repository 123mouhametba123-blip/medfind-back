<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\Pharmacy;
use App\Models\Report;
use App\Models\Stock;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return response()->json([
            'patients' => User::where('role', 'patient')->count(),
            'pharmacies_approved' => Pharmacy::where('is_approved', true)->count(),
            'pharmacies_pending' => Pharmacy::where('is_approved', false)->count(),
            'medicines' => Medicine::count(),
            'stock_lines' => Stock::count(),
            'reports_open' => Report::where('status', Report::STATUS_OPEN)->count(),
        ]);
    }
}
