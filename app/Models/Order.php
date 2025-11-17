<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['kostumer_id', 'berat', 'total_harga', 'status', 'tanggal_penjemputan'];

    public function kostumer()
    {
        return $this->belongsTo(Kostumer::class, 'kostumer_id');
    }
}