<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory, Auditable;

    protected $fillable = [
        'code',
        'nup',
        'name',
        'category_id',
        'jenis_bmn',
        'merek',
        'description',
        'quantity',
        'available_quantity',
        'condition',
        'location',
        'tanggal_akuisisi',
        'image',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    public function activeBorrowings()
    {
        return $this->hasMany(Borrowing::class)->where("status", "dipinjam");
    }
}
