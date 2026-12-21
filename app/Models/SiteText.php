<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteText extends Model
{
    protected $fillable = [
        'section',
        'key',
        'text_id',
        'text_en',
    ];
}
