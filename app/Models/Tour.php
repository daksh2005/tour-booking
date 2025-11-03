<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    use HasFactory;

    // ✅ Allow these fields to be mass assigned (important for create() and update())
    protected $fillable = [
        'name',
        'description',
        'location',
        'price',
        'image', // ✅ Added for image upload
    ];
}
