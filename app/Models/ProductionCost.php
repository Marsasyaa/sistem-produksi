<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionCost extends Model
{
    protected $fillable = [
        'work_order_id',
        'biaya_bahan_baku',
        'biaya_tenaga_kerja',
        'biaya_overhead',
        'total_biaya',
        'biaya_per_unit',
        'is_active',
    ];

    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class);
    }
}
