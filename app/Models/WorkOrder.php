<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrder extends Model
{
    protected $fillable = [
        'nomor_wo',
        'product_id',
        'target_produksi',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function productionResults()
    {
        return $this->hasMany(ProductionResult::class);
    }

    public function materialUsages()
    {
        return $this->hasMany(MaterialUsage::class);
    }
}
