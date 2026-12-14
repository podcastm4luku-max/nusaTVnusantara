<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageVisit extends Model
{
    protected $fillable = [
        'visit_date',
        'path',
        'page_title',
        'views_count',
    ];

    protected $casts = [
        'visit_date' => 'date',
    ];
}
