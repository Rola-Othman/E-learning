<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CertificateBuilderItem extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'element_id',
        'x_position',
        'y_position',
    ];
}
