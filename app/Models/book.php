<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class book extends Model
{

protected $primaryKey = 'b_id';
    protected $fillable=[
        'name',
        'price',
        'CoverImage',
        'BookPdf',
        'author'
    ];
}
