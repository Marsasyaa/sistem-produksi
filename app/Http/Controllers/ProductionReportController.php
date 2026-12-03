<?php

namespace App\Http\Controllers;

use App\Models\ProductionResult;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductionReportController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductionResult::with('workOrder.product');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $productionResults = $query->get();

        return view('production_reports.index', compact('productionResults'));
    }

    public function exportPdf(Request $request)
    {
        $query = ProductionResult::with('workOrder.product');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $productionResults = $query->get();

        $pdf = Pdf::loadView(
            'production_reports.pdf',
            compact('productionResults')
        );

        return $pdf->download('laporan-produksi.pdf');
    }
}
