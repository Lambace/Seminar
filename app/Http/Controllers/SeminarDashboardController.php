<?php
namespace App\Http\Controllers;
use App\Models\Seminar;
class SeminarDashboardController extends Controller {
  public function index(){
    $user = (object)['name'=>'Aimma','level'=>27,'hearts'=>4,'coins'=>6154,'xp'=>152,'xp_max'=>1648,'judul'=>'Sistem Informasi Penilaian Seminar PKL Berbasis Web','tempat'=>'PT Telkom Pomalaa','status'=>'Menunggu Jadwal','tanggal'=>'Jumat, 12 Des 2026 • 09.00','ruang'=>'Ruang Seminar 1'];
    $menus = [
      ['title'=>'Pengajuan Seminar','icon'=>'📝','route'=>'pengajuan.index','color'=>'#FEF3C7'],
      ['title'=>'Jadwal Seminar','icon'=>'📅','route'=>'jadwal.index','color'=>'#DBEAFE'],
      ['title'=>'Penilaian','icon'=>'⭐','route'=>'penilaian.index','color'=>'#FEF9C3'],
      ['title'=>'Hasil & Nilai','icon'=>'🏆','route'=>'hasil.index','color'=>'#DCFCE7'],
      ['title'=>'Dosen Penguji','icon'=>'👨‍🏫','route'=>'dosen.index','color'=>'#FCE7F3'],
      ['title'=>'Arsip','icon'=>'📂','route'=>'arsip.index','color'=>'#FFEDD5'],
      ['title'=>'Panduan','icon'=>'📖','route'=>'panduan.index','color'=>'#E0E7FF'],
      ['title'=>'Tips Seminar','icon'=>'💡','route'=>'panduan.index','color'=>'#CCFBF1'],
    ];
    $seminars = Seminar::take(3)->get();
    return view('home', compact('user','menus','seminars'));
  }
  public function arsip(){ return view('arsip.index'); }
  public function panduan(){ return view('panduan.index'); }
  public function profil(){ return view('profil.index'); }
}
