<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NecessaryFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'title',
        'external_link',
        'file_path',
        'file_type',
        'original_name',
    ];
}
