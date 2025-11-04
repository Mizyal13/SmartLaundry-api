<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    // Keterangan perubahan:
    // - Fillable agar mass assignment aman.
    protected $fillable = ['name', 'phone', 'address'];
}
