<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    use HasFactory;

    protected $table = 'templates';
    
    protected $fillable = [
        'kode_template',
        'nama_template', 
        'jenis_template', 
        'file_path'
    ];
}
