<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Seminar;
use App\Models\Penilaian;
class PenilaianController extends Controller {
  public function index(){ $seminars = Seminar::all(); return view('penilaian.index', compact('seminars')); }
  public function show($id){ $seminar = Seminar::findOrFail($id); $kriteria = Penilaian::kriteria(); return view('penilaian.show', compact('seminar','kriteria')); }
  public function store(Request $request, $id){
    // Kriteria: Laporan 20%, Presentasi 20%, Penguasaan 25%, Tanya Jawab 20%, Sikap 15%
    $bobot = ['laporan'=>0.20,'presentasi'=>0.20,'penguasaan'=>0.25,'tanya_jawab'=>0.20,'sikap'=>0.15];
    $total = 0;
    foreach($bobot as $k=>$b){ $total += ($request->input($k,0) * $b); }
    $predikat = $total >= 85 ? 'A (Sangat Baik)' : ($total >= 75 ? 'B (Baik)' : ($total >= 65 ? 'C (Cukup)' : 'D (Kurang)'));
    $status = $total >= 65 ? 'LULUS' : 'TIDAK LULUS';
    Penilaian::create(['seminar_id'=>$id,'dosen'=>'Pak Budi','nilai'=>$total,'predikat'=>$predikat,'status'=>$status,'detail'=>json_encode($request->only(array_keys($bobot)))]);
    Seminar::where('id',$id)->update(['nilai'=>$total,'predikat'=>$predikat,'status'=>$status]);
    return redirect()->route('hasil.index')->with('success',"Nilai tersimpan! Total: $total - $predikat - $status");
  }
}
