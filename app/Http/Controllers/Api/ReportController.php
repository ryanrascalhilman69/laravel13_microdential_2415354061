<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class ReportController extends Controller
{
    // GET /api/report/{year}/{month}
    public function index($year, $month)
    {
        return response()->json([
            'year' => $year,
            'month' => $month,
            'message' => 'Report generated successfully'
        ]);
    }
}