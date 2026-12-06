<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Penilaian extends Model {
  protected $guarded=[];
  protected $casts=['detail'=>'array','nilai'=>'float'];

  /**
   * Satu-satunya sumber kebenaran untuk kriteria & bobot penilaian.
   * Diambil dari config/rubrik.php agar konsisten dengan halaman Rubrik.
   */
  public static function kriteria(){
    return collect(config('rubrik.kriteria'))
      ->map(fn($item,$key)=>[
        'key'=>$key,
        'label'=>$item['label'],
        'bobot'=>$item['bobot'],
        'desc'=>$item['deskripsi'],
      ])
      ->values()
      ->all();
  }
}
