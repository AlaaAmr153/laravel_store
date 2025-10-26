<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;
    protected $guarded = ['id', 'created_at', 'updated_at'];
    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function comments(){
        return $this->morphMany(Comment::class,'commentable');
    }
}
