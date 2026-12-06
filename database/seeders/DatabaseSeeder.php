<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Seminar;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
  public function run(): void {
    User::create(['name'=>'Aimma','email'=>'aimma@sekolah.id','password'=>Hash::make('password')]);
    User::create(['name'=>'Pak Budi','email'=>'budi@sekolah.id','password'=>Hash::make('password')]);
    Seminar::create(['judul'=>'Sistem Informasi Penilaian Seminar PKL Berbasis Web','mahasiswa'=>'Aimma','tempat_pkl'=>'PT Telkom Pomalaa','pembimbing'=>'Pak Budi','penguji'=>'Bu Sari','tanggal'=>'2026-12-12','ruang'=>'Ruang Seminar 1','status'=>'Menunggu Jadwal']);
    Seminar::create(['judul'=>'Aplikasi Kasir Toko Berbasis Web','mahasiswa'=>'Rina','tempat_pkl'=>'Toko Sinar Jaya','pembimbing'=>'Bu Sari','penguji'=>'Pak Andi','tanggal'=>'2026-12-13','ruang'=>'Ruang Seminar 2','status'=>'Dijadwalkan']);
    Seminar::create(['judul'=>'Sistem Monitoring Magang Siswa','mahasiswa'=>'Dedi','tempat_pkl'=>'Dinas Kominfo','pembimbing'=>'Pak Andi','penguji'=>'Pak Budi','tanggal'=>'2026-12-14','ruang'=>'Ruang Seminar 1','status'=>'Diajukan']);
  }
}
