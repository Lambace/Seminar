<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Seminar;
class PengajuanController extends Controller {
  public function index(){ $seminars = Seminar::all(); return view('pengajuan.index', compact('seminars')); }
  public function create(){ return view('pengajuan.create'); }
  public function store(Request $request){
    $request->validate(['judul'=>'required','tempat'=>'required']);
    Seminar::create(['judul'=>$request->judul,'tempat_pkl'=>$request->tempat,'mahasiswa'=>'Aimma','pembimbing'=>$request->pembimbing ?? 'Pak Budi','status'=>'Diajukan','tanggal'=>$request->tanggal ?? '2026-12-12']);
    return redirect()->route('pengajuan.index')->with('success','Pengajuan seminar berhasil dikirim!');
  }
}
