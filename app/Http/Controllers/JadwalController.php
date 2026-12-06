<?php
namespace App\Http\Controllers;
use App\Models\Seminar;
class JadwalController extends Controller { public function index(){ $seminars = Seminar::all(); return view('jadwal.index', compact('seminars')); } }
