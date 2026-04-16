<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

#[Fillable('judul', 'deskripsi', 'tanggal', 'gambar')]
#[Guarded('id')]
class Kegiatan extends Model
{
    //
}
