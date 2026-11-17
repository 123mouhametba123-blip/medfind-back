<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReportRequest;
use App\Http\Resources\ReportResource;
use App\Models\Report;

class ReportController extends Controller
{
    // POST /api/reports
    // Un visiteur (même non connecté) peut signaler une information fausse
    public function store(ReportRequest $request)
    {
        $user = $request->user('sanctum');

        $report = Report::create([
            'user_id' => $user ? $user->id : null,
            'stock_id' => $request->stock_id,
            'reason' => $request->reason,
            'status' => Report::STATUS_OPEN,
        ]);

        $report->load(['stock.medicine', 'stock.pharmacy', 'user']);

        return (new ReportResource($report))
            ->response()
            ->setStatusCode(201);
    }
}
