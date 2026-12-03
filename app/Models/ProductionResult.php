<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionResult extends Model
{
    protected $fillable = [
        'work_order_id',
        'jumlah_produksi',
        'jumlah_reject',
        'catatan',
        'status',
    ];

    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class);
    }
}
