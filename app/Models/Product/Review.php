<?php

namespace App\Models\product;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $table="reviews";
    protected $fillable = [
        "name",
        "review",
    ];
    public $timestamps = false;
}
