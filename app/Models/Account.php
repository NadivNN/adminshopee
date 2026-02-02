<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    // Tambahkan baris ini agar data bisa disimpan lewat Controller
    protected $fillable = ['type', 'content'];
}
