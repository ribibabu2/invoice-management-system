<?php

namespace App\Models;
use App\Models\LineItem;
use App\Models\Customer;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'customer_id',
        'tax_type',
    ];

    public function line_items()
    {
        return $this->hasMany(LineItem::class);
    }
    
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
