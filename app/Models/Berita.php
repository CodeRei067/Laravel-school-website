<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
     protected $guarded = [];
     protected $fillable = ['judul', 'caption', 'gambar'];
}
