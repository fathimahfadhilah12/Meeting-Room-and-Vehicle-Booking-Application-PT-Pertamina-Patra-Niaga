<?php
namespace App\Models;
use CodeIgniter\Model;

class PeminjamanRuangModel extends Model
{
    protected $table = 'peminjaman_ruang';
    protected $allowedFields = [
        'nama', 'no_telepon', 'email', 'jumlah_kapasitas', 'tanggal_awal', 'tanggal_akhir', 
        'waktu_awal', 'waktu_akhir', 'nama_kegiatan', 'fasilitas_tambahan','status','ruangan_disetujui','reject_reason'
    ];
}
