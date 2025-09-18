<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutUsSection extends Model
{
    protected $fillable = [
        'rounded_text',
        'title',
        'description',
        'button_text',
        'button_url',
        'video_url',
        'lerner_count',
        'lerner_count_text',
        'image',
        'video_image',
        'lerner_image'
    ];
}
