<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Penilaian extends Model { protected $guarded=[]; public static function kriteria(){ return [
  ['key'=>'laporan','label'=>'Laporan PKL','bobot'=>20,'desc'=>'Kelengkapan, sistematika, bahasa'],
  ['key'=>'presentasi','label'=>'Presentasi','bobot'=>20,'desc'=>'Kepercayaan diri, media, waktu'],
  ['key'=>'penguasaan','label'=>'Penguasaan Materi','bobot'=>25,'desc'=>'Pemahaman materi PKL'],
  ['key'=>'tanya_jawab','label'=>'Tanya Jawab','bobot'=>20,'desc'=>'Ketepatan & logika jawaban'],
  ['key'=>'sikap','label'=>'Sikap & Etika','bobot'=>15,'desc'=>'Sopan, disiplin, tanggung jawab'],
]; } }
