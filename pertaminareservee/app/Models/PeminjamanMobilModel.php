<?php
namespace App\Models;
use CodeIgniter\Model;

class PeminjamanMobilModel extends Model
{
    protected $table = 'peminjaman_mobil';
    protected $allowedFields = [
        'nama', 'no_telepon', 'email', 'jumlah_kendaraan', 'tanggal_awal', 'tanggal_akhir', 
        'waktu_awal', 'waktu_akhir', 'lokasi_jemput', 'tujuan', 'alasan','status','kendaraan_disetujui','driver', 'created_at','reject_reason'
    ];
}