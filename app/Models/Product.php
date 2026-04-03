<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'category_id', 'quantity', 'min_stock', 'manual_status'];

    // Lógica para definir a cor do status no Front-end
    public function getStatusColorAttribute()
    {
        if ($this->manual_status === 'ordered') return 'azul';
        if ($this->quantity <= $this->min_stock) return 'vermelho';
        return 'preto';
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}