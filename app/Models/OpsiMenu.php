<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['id_menu', 'nama_opsi', 'tambahan_harga'])]
class OpsiMenu extends Model
{
    protected $table = 'opsi_menu';
    protected $primaryKey = 'id_opsi';
    public $timestamps = false;

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'id_menu', 'id_menu');
    }
}
