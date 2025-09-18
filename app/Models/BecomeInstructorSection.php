<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BecomeInstructorSection extends Model
{
    protected $fillable = [
        'image',
        'header_title',
        'title',
        'subtitle',
        'button_text',
        'button_url',
    ];

}
