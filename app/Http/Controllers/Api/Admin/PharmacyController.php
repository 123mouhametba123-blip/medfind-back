<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\PharmacyResource;
use App\Models\Pharmacy;
use Illuminate\Http\Request;

class PharmacyController extends Controller
{
    // GET /api/admin/pharmacies?status=pending|approved
    public function index(Request $request)
    {
        $status = $request->query('status');

        $query = Pharmacy::with('user');

        if ($status == 'pending') {
            $query->where('is_approved', false);
        }
        if ($status == 'approved') {
            $query->where('is_approved', true);
        }

        return PharmacyResource::collection($query->latest()->get());
    }

    public function approve(Pharmacy $pharmacy)
    {
        $pharmacy->update(['is_approved' => true]);

        return new PharmacyResource($pharmacy->load('user'));
    }

    public function suspend(Pharmacy $pharmacy)
    {
        $pharmacy->update(['is_approved' => false]);

        return new PharmacyResource($pharmacy->load('user'));
    }
}
