<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // ← tambahkan ini

class Product extends Model
{
    use HasFactory, SoftDeletes; // ← tambahkan SoftDeletes di sini

    protected $fillable = ['name', 'description', 'price', 'stock'];
}