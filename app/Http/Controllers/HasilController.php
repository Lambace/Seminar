<?php
namespace App\Http\Controllers;
use App\Models\Seminar;
use App\Models\Penilaian;
class HasilController extends Controller { public function index(){ $seminars = Seminar::all(); $penilaians = Penilaian::all(); return view('hasil.index', compact('seminars','penilaians')); } }
