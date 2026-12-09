<?php

namespace App\Models\Owner;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// StockMovement is one change to a package's stock, with its reason.
class StockMovement extends Model
{
    protected $table = 'stock_movements';

    protected $fillable = [
        'owner_id',
        'owner_package_id',
        'change',
        'stock_after',
        'reason',
        'note',
        'order_id',
        'created_by',
    ];

    protected $casts = [
        'change' => 'integer',
        'stock_after' => 'integer',
    ];

    public function ownerPackage(): BelongsTo
    {
        return $this->belongsTo(OwnerPackage::class, 'owner_package_id');
    }
}
