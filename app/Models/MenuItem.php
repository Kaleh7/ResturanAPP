<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = ['name', 'price'];

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function customers(): BelongsToMany
    {
        return $this->belongsToMany(Customer::class, 'cartsitems', 'item_id', 'customer_id')
            ->withPivot('qty')
            ->withTimestamps();
    }
}