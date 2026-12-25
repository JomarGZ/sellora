<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BackInStockSubscription extends Model
{

    protected $fillable = [
        'user_id',
        'product_item_id',
        'notified_at'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function productItem()
    {
        return $this->belongsTo(ProductItem::class);
    }
}
