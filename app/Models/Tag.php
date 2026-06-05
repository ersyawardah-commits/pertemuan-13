<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    // TAMBAHIN INI BRO 👇
    public function products()
    {
        return $this->belongsToMany(Product::class);
    }
}