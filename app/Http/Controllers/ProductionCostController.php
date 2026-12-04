<?php

namespace App\Http\Controllers;

use App\Models\ProductionCost;
use App\Models\WorkOrder;
use Illuminate\Http\Request;

class ProductionCostController extends Controller
{
    public function index()
    {
        $productionCosts = ProductionCost::with('workOrder.product')
            ->latest()
            ->get();

        return view('production_costs.index', compact('productionCosts'));
    }

    public function create()
    {
        $workOrders = WorkOrder::whereHas('productionResults', function ($query) {
            $query->where('status', 'disetujui');
        })
        ->with('product')
        ->get();

        return view('production_costs.create', compact('workOrders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'work_order_id' => 'required|exists:work_orders,id',
            'biaya_tenaga_kerja' => 'required|numeric|min:0',
            'biaya_overhead' => 'required|numeric|min:0',
        ]);

        $workOrder = WorkOrder::with([
            'materialUsages.rawMaterial',
            'productionResults' => function ($query) {
                $query->where('status', 'disetujui');
            }
        ])->findOrFail($request->work_order_id);

        // Menghitung biaya bahan baku secara otomatis
        $biayaBahanBaku = 0;

        foreach ($workOrder->materialUsages as $usage) {
            $hargaBahan = $usage->rawMaterial->harga ?? 0;

            $biayaBahanBaku +=
                $usage->jumlah_digunakan * $hargaBahan;
        }

        // Menghitung total hasil produksi yang disetujui
        $jumlahProduksiBersih = $workOrder->productionResults->sum(
            function ($result) {
                return $result->jumlah_produksi - $result->jumlah_reject;
            }
        );

        if ($jumlahProduksiBersih <= 0) {
            return back()->withErrors([
                'work_order_id' => 'Jumlah produksi bersih harus lebih dari 0.'
            ])->withInput();
        }

        $biayaTenagaKerja = $request->biaya_tenaga_kerja;
        $biayaOverhead = $request->biaya_overhead;

        $totalBiaya =
            $biayaBahanBaku +
            $biayaTenagaKerja +
            $biayaOverhead;

        $biayaPerUnit = $totalBiaya / $jumlahProduksiBersih;

        ProductionCost::create([
            'work_order_id' => $request->work_order_id,
            'biaya_bahan_baku' => $biayaBahanBaku,
            'biaya_tenaga_kerja' => $biayaTenagaKerja,
            'biaya_overhead' => $biayaOverhead,
            'total_biaya' => $totalBiaya,
            'biaya_per_unit' => $biayaPerUnit,
        ]);

        return redirect()->route('production-costs.index')
            ->with('success', 'Biaya produksi berhasil dihitung.');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\ProductionCost;
use App\Models\WorkOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductionCostController extends Controller
{
    public function index()
    {
        $productionCosts = ProductionCost::with('workOrder.product')
            ->latest()
            ->get();

        return view('production_costs.index', compact('productionCosts'));
    }

    public function create()
    {
        $workOrders = WorkOrder::whereHas('productionResults', function ($query) {
            $query->where('status', 'disetujui');
        })
        ->with('product')
        ->get();

        return view('production_costs.create', compact('workOrders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'work_order_id' => 'required|exists:work_orders,id',
            'biaya_tenaga_kerja' => 'required|numeric|min:0',
            'biaya_overhead' => 'required|numeric|min:0',
        ]);

        $workOrder = WorkOrder::with([
            'materialUsages.rawMaterial',
            'productionResults' => function ($query) {
                $query->where('status', 'disetujui');
            }
        ])->findOrFail($request->work_order_id);

        $biayaBahanBaku = 0;

        foreach ($workOrder->materialUsages as $usage) {
            $hargaBahan = $usage->rawMaterial->harga ?? 0;

            $biayaBahanBaku +=
                $usage->jumlah_digunakan * $hargaBahan;
        }

        $jumlahProduksiBersih = $workOrder->productionResults->sum(
            function ($result) {
                return $result->jumlah_produksi - $result->jumlah_reject;
            }
        );

        if ($jumlahProduksiBersih <= 0) {
            return back()->withErrors([
                'work_order_id' => 'Jumlah produksi bersih harus lebih dari 0.'
            ])->withInput();
        }

        $biayaTenagaKerja = $request->biaya_tenaga_kerja;
        $biayaOverhead = $request->biaya_overhead;

        $totalBiaya =
            $biayaBahanBaku +
            $biayaTenagaKerja +
            $biayaOverhead;

        $biayaPerUnit = $totalBiaya / $jumlahProduksiBersih;

        DB::transaction(function () use (
            $request,
            $biayaBahanBaku,
            $biayaTenagaKerja,
            $biayaOverhead,
            $totalBiaya,
            $biayaPerUnit
        ) {
            // Menonaktifkan semua perhitungan sebelumnya
            ProductionCost::query()->update([
                'is_active' => false
            ]);

            // Menyimpan perhitungan terbaru sebagai aktif
            ProductionCost::create([
                'work_order_id' => $request->work_order_id,
                'biaya_bahan_baku' => $biayaBahanBaku,
                'biaya_tenaga_kerja' => $biayaTenagaKerja,
                'biaya_overhead' => $biayaOverhead,
                'total_biaya' => $totalBiaya,
                'biaya_per_unit' => $biayaPerUnit,
                'is_active' => true,
            ]);
        });

        return redirect()->route('production-costs.index')
            ->with('success', 'Biaya produksi berhasil dihitung.');
    }
}



