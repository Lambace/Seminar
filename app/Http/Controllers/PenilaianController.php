<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Seminar;
use App\Models\Penilaian;
class PenilaianController extends Controller {
  public function index(){ $seminars = Seminar::all(); return view('penilaian.index', compact('seminars')); }
  public function show($id){ $seminar = Seminar::findOrFail($id); $kriteria = Penilaian::kriteria(); return view('penilaian.show', compact('seminar','kriteria')); }
  public function store(Request $request, $id){
    // Ambil kriteria dari config/rubrik.php (satu sumber kebenaran).
    $kriteria = Penilaian::kriteria();
    $keys = array_column($kriteria, 'key');

    $rules = ['seminar_id'=>'nullable'];
    foreach ($kriteria as $k) {
      $rules[$k['key']] = 'required|numeric|min:0|max:100';
    }
    $validated = $request->validate($rules);

    $total = 0;
    foreach ($kriteria as $k) {
      $total += ($validated[$k['key']] * $k['bobot'] / 100);
    }
    $total = round($total, 2);

    $predikat = $total >= 85 ? 'A (Sangat Baik)' : ($total >= 75 ? 'B (Baik)' : ($total >= 65 ? 'C (Cukup)' : 'D (Kurang)'));
    $status = $total >= 65 ? 'LULUS' : 'TIDAK LULUS';

    DB::transaction(function () use ($id, $total, $predikat, $status, $request, $keys) {
      Penilaian::create(['seminar_id'=>$id,'dosen'=>'Pak Budi','nilai'=>$total,'predikat'=>$predikat,'status'=>$status,'detail'=>$request->only($keys)]);
      Seminar::where('id',$id)->update(['nilai'=>$total,'predikat'=>$predikat,'status'=>$status]);
    });

    return redirect()->route('hasil.index')->with('success',"Nilai tersimpan! Total: $total - $predikat - $status");
  }
}
