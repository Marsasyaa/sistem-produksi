<?php

namespace App\Http\Controllers;

use App\Models\ProductionResult;
use App\Models\ProductionCost;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductionReportController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil laporan hasil produksi
        $query = ProductionResult::with('workOrder.product');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $productionResults = $query->get();

        // Mengambil hanya perhitungan biaya yang aktif
        $productionCosts = ProductionCost::with('workOrder.product')
            ->where('is_active', true)
            ->latest()
            ->get();

        return view('production_reports.index', compact(
            'productionResults',
            'productionCosts'
        ));
    }

    public function exportPdf(Request $request)
    {
        // Mengambil laporan hasil produksi
        $query = ProductionResult::with('workOrder.product');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $productionResults = $query->get();

        // Mengambil hanya perhitungan biaya yang aktif
        $productionCosts = ProductionCost::with('workOrder.product')
            ->where('is_active', true)
            ->latest()
            ->get();

        $pdf = Pdf::loadView(
            'production_reports.pdf',
            compact('productionResults', 'productionCosts')
        );

        return $pdf->download('laporan-produksi.pdf');
    }
}
