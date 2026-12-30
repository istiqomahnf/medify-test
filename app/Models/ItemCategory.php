<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ItemCategory extends Model
{
    use HasFactory;

    protected $table = 'items_category';

    protected $fillable = [
        'name',
        'category_code',
    ];

    public function items()
    {
        return $this->belongsToMany(MasterItem::class, 'category_id','id');
    }
}
