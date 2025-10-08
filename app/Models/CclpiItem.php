<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CclpiItem extends Model
{
    protected $fillable = [
        'name', 'serial_prod_no', 'description',
        'released_to','assign_personnel', 'area', 'quantity',
        'released_by', 'date', 'comments'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $table = 'cclpi_items';
}
