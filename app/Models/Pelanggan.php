<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Pelanggan extends Model {
    protected $table = 'pelanggan';
    protected $primaryKey = 'no_sambungan';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $guarded = [];
    protected $casts = ['latitude'=>'float','longitude'=>'float'];
}
