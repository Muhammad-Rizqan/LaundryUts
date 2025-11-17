<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kostumer extends Model
{
    use HasFactory;

    protected $table = 'kostumers';
    protected $fillable = ['nama', 'telepon', 'alamat'];

    public function orders()
    {
        return $this->hasMany(Order::class, 'kostumer_id');
    }
}