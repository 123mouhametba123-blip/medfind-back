<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReportResource;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // GET /api/admin/reports?status=ouvert
    public function index(Request $request)
    {
        $status = $request->query('status');

        $query = Report::with(['user', 'stock.medicine', 'stock.pharmacy'])->latest();

        if ($status != null && $status != '') {
            $query->where('status', $status);
        }

        return ReportResource::collection($query->get());
    }

    // PATCH /api/admin/reports/{id}/resolve
    public function resolve(Report $report)
    {
        $report->update(['status' => Report::STATUS_RESOLVED]);

        return new ReportResource($report->load(['user', 'stock.medicine', 'stock.pharmacy']));
    }
}
